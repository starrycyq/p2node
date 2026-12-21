/**
 * P2Node 信令服务 + 媒体中继 + 直播 SFU
 *
 * 基于 WebSocket 的实时服务,你的电脑就是自己的中继站:
 *   - WebRTC 信令(IPv6 直连 P2P)
 *   - 媒体中继 relay(IPv4 访客/直连失败时,服务器转发二进制数据)
 *   - 直播 SFU(推流者 → 服务器 → 所有观众)
 *   - 通话记录持久化
 *
 * 启动: node server/signal-server.js
 * 端口: 8090 (SIGNAL_PORT 环境变量可改)
 */

const fs = require('fs');
const path = require('path');
const WebSocket = require('ws');

const PORT = process.env.SIGNAL_PORT || 8090;
const DATA_DIR = path.join(__dirname, '..', 'data');
const CALL_LOGS_FILE = path.join(DATA_DIR, 'call_logs.json');

if (!fs.existsSync(DATA_DIR)) fs.mkdirSync(DATA_DIR, { recursive: true });
if (!fs.existsSync(CALL_LOGS_FILE)) fs.writeFileSync(CALL_LOGS_FILE, '[]');

// ===== 客户端 =====
const clients = new Map();
let ownerSocket = null;

// ===== 通话状态 =====
const activeCalls = new Map();

// ===== 直播房间 =====
// roomId -> { broadcaster_id, broadcaster_name, title, viewers: Set<clientId>, started_at }
const liveRooms = new Map();

// ===== 工具函数 =====

function genId(prefix) {
  return prefix + '_' + Date.now() + '_' + Math.random().toString(36).substr(2, 8);
}

function appendCallLog(entry) {
  try {
    const logs = JSON.parse(fs.readFileSync(CALL_LOGS_FILE, 'utf8') || '[]');
    logs.push(entry);
    if (logs.length > 1000) logs.splice(0, logs.length - 1000);
    fs.writeFileSync(CALL_LOGS_FILE, JSON.stringify(logs, null, 2));
  } catch (e) {
    console.error('[记录] 写入失败:', e.message);
  }
}

function fmtTime(ms) {
  const d = new Date(ms);
  return d.getFullYear() + '-' +
    String(d.getMonth() + 1).padStart(2, '0') + '-' +
    String(d.getDate()).padStart(2, '0') + ' ' +
    String(d.getHours()).padStart(2, '0') + ':' +
    String(d.getMinutes()).padStart(2, '0') + ':' +
    String(d.getSeconds()).padStart(2, '0');
}

function sendJSON(ws, obj) {
  if (ws && ws.readyState === WebSocket.OPEN) { ws.send(JSON.stringify(obj)); return true; }
  return false;
}

function sendBinary(ws, data) {
  if (ws && ws.readyState === WebSocket.OPEN) { ws.send(data); return true; }
  return false;
}

function sendToOwner(message) { return sendJSON(ownerSocket, message); }

function sendToVisitor(visitorId, message) {
  for (const c of clients.values()) {
    if (c.role === 'visitor' && c.visitorId === visitorId) {
      const ok = sendJSON(c.ws, message);
      if (!ok) console.log('[路由] sendToVisitor(' + visitorId + ') ws.readyState=' + (c.ws ? c.ws.readyState : 'null') + ', 消息类型=' + message.type);
      return ok;
    }
  }
  console.log('[路由] sendToVisitor(' + visitorId + ') 未找到访客, 消息类型=' + message.type);
  return false;
}

function sendBinaryToOwner(data) { return sendBinary(ownerSocket, data); }

function sendBinaryToVisitor(visitorId, data) {
  for (const c of clients.values()) {
    if (c.role === 'visitor' && c.visitorId === visitorId) return sendBinary(c.ws, data);
  }
  return false;
}

function sendBinaryToClient(clientId, data) {
  const c = clients.get(clientId);
  return c ? sendBinary(c.ws, data) : false;
}

function sendJSONToClient(clientId, obj) {
  const c = clients.get(clientId);
  return c ? sendJSON(c.ws, obj) : false;
}

function sendToPeer(callId, message, fromRole) {
  const call = activeCalls.get(callId);
  if (!call) return false;
  return fromRole === 'owner' ? sendToVisitor(call.visitor_id, message) : sendToOwner(message);
}

// 解析二进制消息头: [type:1][id_len:2][id:utf8][media_data...]
function parseBinaryHeader(data) {
  if (data.length < 3) return null;
  const type = data[0];
  const idLen = data.readUInt16BE(1);
  if (data.length < 3 + idLen) return null;
  return {
    type,
    id: data.toString('utf8', 3, 3 + idLen),
    mediaData: data.slice(3 + idLen),
  };
}

// ===== 二进制消息处理 =====
function handleBinary(clientId, data) {
  const header = parseBinaryHeader(data);
  if (!header) return;
  const client = clients.get(clientId);
  if (!client) return;

  if (header.type === 0x01) {
    // P2P 媒体中继:转发给通话对方
    const call = activeCalls.get(header.id);
    if (!call) return;
    if (client.role === 'owner') {
      sendBinaryToVisitor(call.visitor_id, header.mediaData);
    } else {
      sendBinaryToOwner(header.mediaData);
    }
  } else if (header.type === 0x02) {
    // 直播:转发给所有观众(除了推流者自己)
    const room = liveRooms.get(header.id);
    if (!room) return;
    for (const viewerId of room.viewers) {
      if (viewerId !== clientId) sendBinaryToClient(viewerId, header.mediaData);
    }
  }
}

// ===== WebSocket 服务器 =====

const wss = new WebSocket.Server({ port: PORT });

wss.on('connection', (ws, req) => {
  const clientId = genId('client');
  const ip = req.socket.remoteAddress;
  console.log('[连接] ' + clientId + ' (' + ip + ')');

  clients.set(clientId, { ws, role: null, visitorId: null, name: null });
  sendJSON(ws, { type: 'connected', client_id: clientId });

  ws.on('message', (raw, isBinary) => {
    // ===== 二进制消息:媒体中继/直播 =====
    if (isBinary) {
      handleBinary(clientId, raw);
      return;
    }

    // ===== JSON 信令 =====
    let msg;
    try { msg = JSON.parse(raw); } catch (e) { return; }

    const client = clients.get(clientId);
    if (!client) return;

    console.log('[消息] ' + (client.role || '未注册') + ' -> ' + msg.type);

    switch (msg.type) {

      // ===== 注册 =====
      case 'register': {
        client.role = msg.role || 'visitor';
        client.name = msg.name || '匿名访客';

        if (client.role === 'owner') {
          if (ownerSocket && ownerSocket !== ws && ownerSocket.readyState === WebSocket.OPEN) {
            sendJSON(ownerSocket, { type: 'replaced' });
            try { ownerSocket.close(); } catch (e) {}
          }
          ownerSocket = ws;
          client.visitorId = 'owner';
        } else {
          client.visitorId = msg.visitor_id || genId('v');
        }

        sendJSON(ws, { type: 'registered', role: client.role, visitor_id: client.visitorId });
        console.log('[注册] ' + client.role + ': ' + client.name + ' (' + client.visitorId + ')');
        break;
      }

      // ===== 通话信令 =====
      case 'call_request': {
        if (client.role !== 'visitor') return;
        const callId = msg.call_id || genId('call');
        const call = {
          call_id: callId, visitor_id: client.visitorId,
          visitor_name: client.name, call_type: msg.call_type || 'audio',
          status: 'ringing', started_at: new Date().toISOString(),
        };
        activeCalls.set(callId, call);

        const sent = sendToOwner({
          type: 'incoming_call', call_id: callId,
          visitor_id: client.visitorId, visitor_name: client.name, call_type: call.call_type,
        });
        appendCallLog({
          event: 'call_request',
          call_id: callId,
          call_type: call.call_type,
          visitor_name: client.name,
          visitor_id: client.visitorId,
          started_at: fmtTime(Date.now()),
          timestamp: Date.now(),
        });

        if (!sent) {
          sendJSON(ws, { type: 'call_failed', call_id: callId, reason: '站主不在线' });
          activeCalls.delete(callId);
        }
        break;
      }

      case 'call_accept': {
        if (client.role !== 'owner') return;
        const call = activeCalls.get(msg.call_id);
        if (!call) { sendJSON(ws, { type: 'call_failed', call_id: msg.call_id, reason: '通话不存在' }); return; }
        call.status = 'active';
        call.accepted_at = new Date().toISOString();
        console.log('[通话] call_accept: call_id=' + msg.call_id + ', visitor_id=' + call.visitor_id + ', 当前访客数=' + clients.size);
        const ok = sendToVisitor(call.visitor_id, { type: 'call_accepted', call_id: msg.call_id });
        console.log('[通话] sendToVisitor 结果: ' + (ok ? '成功' : '失败'));
        appendCallLog({
          event: 'call_accept',
          call_id: msg.call_id,
          call_type: call.call_type,
          visitor_name: call.visitor_name,
          accepted_at: fmtTime(Date.now()),
          timestamp: Date.now(),
        });
        break;
      }

      case 'call_reject': {
        if (client.role !== 'owner') return;
        const call = activeCalls.get(msg.call_id);
        if (!call) return;
        sendToVisitor(call.visitor_id, { type: 'call_rejected', call_id: msg.call_id });
        appendCallLog({
          event: 'call_reject',
          call_id: msg.call_id,
          call_type: call.call_type,
          visitor_name: call.visitor_name,
          ended_at: fmtTime(Date.now()),
          timestamp: Date.now(),
        });
        activeCalls.delete(msg.call_id);
        break;
      }

      case 'call_end': {
        const call = activeCalls.get(msg.call_id);
        if (!call) return;
        call.status = 'ended';
        call.ended_at = new Date().toISOString();
        const fromRole = msg.from === 'owner' ? 'owner' : 'visitor';
        sendToPeer(msg.call_id, { type: 'call_ended', call_id: msg.call_id, from: msg.from }, fromRole);
        appendCallLog({
          event: 'call_end',
          call_id: msg.call_id,
          call_type: call.call_type,
          visitor_name: call.visitor_name,
          ended_at: fmtTime(Date.now()),
          ended_by: msg.from || client.role,
          timestamp: Date.now(),
        });
        activeCalls.delete(msg.call_id);
        break;
      }

      // ===== WebRTC 信令转发 =====
      case 'offer':
      case 'answer':
      case 'ice-candidate': {
        const fromRole = msg.from === 'owner' ? 'owner' : 'visitor';
        const forward = { type: msg.type, call_id: msg.call_id, from: msg.from };
        if (msg.offer) forward.offer = msg.offer;
        if (msg.answer) forward.answer = msg.answer;
        if (msg.candidate) forward.candidate = msg.candidate;
        sendToPeer(msg.call_id, forward, fromRole);
        break;
      }

      // ===== 直播信令 =====
      case 'live_start': {
        const roomId = msg.room_id || genId('live');
        const room = {
          room_id: roomId,
          broadcaster_id: clientId,
          broadcaster_name: client.name || '匿名',
          title: msg.title || '直播',
          viewers: new Set(),
          started_at: new Date().toISOString(),
        };
        liveRooms.set(roomId, room);
        sendJSON(ws, { type: 'live_started', room_id: roomId, viewers: 0 });
        console.log('[直播] ' + client.name + ' 开播: ' + roomId);
        break;
      }

      case 'live_stop': {
        const room = liveRooms.get(msg.room_id);
        if (!room || room.broadcaster_id !== clientId) return;
        for (const viewerId of room.viewers) {
          sendJSONToClient(viewerId, { type: 'live_ended', room_id: msg.room_id });
        }
        liveRooms.delete(msg.room_id);
        console.log('[直播] 结束: ' + msg.room_id);
        break;
      }

      case 'live_watch': {
        const room = liveRooms.get(msg.room_id);
        if (!room) { sendJSON(ws, { type: 'live_error', reason: '房间不存在' }); return; }
        room.viewers.add(clientId);
        sendJSON(ws, {
          type: 'live_watching', room_id: msg.room_id,
          title: room.title, broadcaster: room.broadcaster_name, viewers: room.viewers.size,
        });
        console.log('[直播] ' + client.name + ' 加入观看: ' + msg.room_id + ' (共' + room.viewers.size + '人)');
        break;
      }

      case 'live_unwatch': {
        const room = liveRooms.get(msg.room_id);
        if (!room) return;
        room.viewers.delete(clientId);
        console.log('[直播] ' + client.name + ' 离开: ' + msg.room_id + ' (剩余' + room.viewers.size + '人)');
        break;
      }

      // ===== 心跳 =====
      case 'ping': {
        sendJSON(ws, { type: 'pong' });
        break;
      }

      default:
        console.log('[消息] 未知类型: ' + msg.type);
    }
  });

  ws.on('close', () => {
    const client = clients.get(clientId);
    if (!client) return;

    console.log('[断开] ' + (client.role || '未注册') + ': ' + (client.name || clientId));

    // 站主下线
    if (client.role === 'owner' && ownerSocket === ws) {
      ownerSocket = null;
      for (const [callId, call] of activeCalls) {
        if (call.status === 'active' || call.status === 'ringing') {
          sendToVisitor(call.visitor_id, { type: 'call_ended', call_id: callId, from: 'owner', reason: 'owner_offline' });
          appendCallLog({
            event: 'call_end', call_id: callId, call_type: call.call_type, visitor_name: call.visitor_name,
            ended_at: fmtTime(Date.now()), ended_by: 'owner', reason: 'owner_offline', timestamp: Date.now(),
          });
          activeCalls.delete(callId);
        }
      }
    }

    // 访客下线
    if (client.role === 'visitor') {
      for (const [callId, call] of activeCalls) {
        if (call.visitor_id === client.visitorId) {
          if (call.status === 'active') {
            sendToOwner({ type: 'call_ended', call_id: callId, from: client.visitorId, reason: 'visitor_offline' });
            appendCallLog({
              event: 'call_end', call_id: callId, call_type: call.call_type, visitor_name: call.visitor_name,
              ended_at: fmtTime(Date.now()), ended_by: 'visitor', reason: 'visitor_offline', timestamp: Date.now(),
            });
          }
          activeCalls.delete(callId);
        }
      }
      // 从所有直播房间移除
      for (const [roomId, room] of liveRooms) {
        if (room.viewers.has(clientId)) room.viewers.delete(clientId);
        if (room.broadcaster_id === clientId) {
          for (const vId of room.viewers) sendJSONToClient(vId, { type: 'live_ended', room_id: roomId, reason: 'broadcaster_offline' });
          liveRooms.delete(roomId);
        }
      }
    }

    clients.delete(clientId);
  });

  ws.on('error', (err) => console.error('[错误] ' + clientId + ': ' + err.message));
});

// ===== 心跳:定期检查连接,关闭死连接 =====
setInterval(() => {
  for (const [clientId, client] of clients) {
    if (client.ws.readyState === WebSocket.CLOSED || client.ws.readyState === WebSocket.CLOSING) {
      clients.delete(clientId);
    }
  }
}, 30000);

// ===== 全局异常捕获(防止进程崩溃) =====
process.on('uncaughtException', (err) => {
  console.error('[信令服务] 未捕获异常:', err.message, err.stack);
});
process.on('unhandledRejection', (err) => {
  console.error('[信令服务] 未处理Promise拒绝:', err);
});

console.log('==================================================');
console.log(' P2Node 信令 + 媒体中继 + 直播 SFU');
console.log('==================================================');
console.log(' 端口:       ' + PORT);
console.log(' 通话记录:   ' + CALL_LOGS_FILE);
console.log(' 按 Ctrl+C 停止');
console.log('==================================================');
console.log('');
console.log('等待客户端连接...');
console.log('');