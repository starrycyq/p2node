/**
 * P2Node 信令服务 + 媒体中继 + 直播 SFU 自动化测试
 *
 * 测试覆盖:
 * 1-13. 原有信令流程(连接/注册/呼叫/接听/offer/answer/ICE/挂断/记录/拒接/离线/owner替换)
 * 14.   二进制 P2P 中继(relay: 0x01)
 * 15.   直播推流 + 多观众拉流(live: 0x02)
 */

const WebSocket = require('ws');
const fs = require('fs');
const path = require('path');

const URL = 'ws://localhost:8090';
const CALL_LOGS = path.join(__dirname, '..', 'data', 'call_logs.json');

function waitForMessage(ws, predicate, timeout = 3000) {
    return new Promise((resolve, reject) => {
        const timer = setTimeout(() => reject(new Error('等待消息超时')), timeout);
        const handler = (raw, isBinary) => {
            if (isBinary) return; // 跳过二进制
            try {
                const data = JSON.parse(raw);
                if (!predicate || predicate(data)) {
                    clearTimeout(timer);
                    ws.off('message', handler);
                    resolve(data);
                }
            } catch (e) {}
        };
        ws.on('message', handler);
    });
}

// 等待二进制消息
function waitForBinary(ws, timeout = 3000) {
    return new Promise((resolve, reject) => {
        const timer = setTimeout(() => reject(new Error('等待二进制消息超时')), timeout);
        const handler = (raw, isBinary) => {
            if (isBinary) {
                clearTimeout(timer);
                ws.off('message', handler);
                resolve(raw);
            }
        };
        ws.on('message', handler);
    });
}

function sendJSON(ws, obj) {
    ws.send(JSON.stringify(obj));
}

// 构建二进制消息: [type:1][id_len:2(BE)][id:utf8][data...]
function buildBinary(type, id, data) {
    const idBuf = Buffer.from(id, 'utf8');
    const header = Buffer.alloc(3 + idBuf.length);
    header[0] = type;
    header.writeUInt16BE(idBuf.length, 1);
    idBuf.copy(header, 3);
    return Buffer.concat([header, data || Buffer.alloc(0)]);
}

function sleep(ms) {
    return new Promise(r => setTimeout(r, ms));
}

async function main() {
    console.log('========== 信令 + 中继 + 直播 测试 ==========\n');

    fs.writeFileSync(CALL_LOGS, '[]');

    // ===== 1. 连接 =====
    console.log('[1] 连接 WebSocket...');
    const ownerWs = new WebSocket(URL);
    const visitorWs = new WebSocket(URL);

    await Promise.all([
        waitForMessage(ownerWs, d => d.type === 'connected'),
        waitForMessage(visitorWs, d => d.type === 'connected'),
    ]);
    console.log('  ✓ 双方已连接');

    // ===== 2. 注册 =====
    console.log('[2] 注册角色...');
    sendJSON(ownerWs, { type: 'register', role: 'owner', name: '站主' });
    sendJSON(visitorWs, { type: 'register', role: 'visitor', name: '测试访客' });

    const ownerReg = await waitForMessage(ownerWs, d => d.type === 'registered');
    const visitorReg = await waitForMessage(visitorWs, d => d.type === 'registered');
    console.log('  ✓ 站主已注册:', ownerReg);
    console.log('  ✓ 访客已注册,visitor_id:', visitorReg.visitor_id);

    const visitorId = visitorReg.visitor_id;

    // ===== 3. 访客呼叫 =====
    console.log('[3] 访客发起呼叫...');
    const callId = 'call_test_' + Date.now();
    sendJSON(visitorWs, { type: 'call_request', call_id: callId, call_type: 'audio' });

    const incomingCall = await waitForMessage(ownerWs, d => d.type === 'incoming_call');
    console.log('  ✓ 站主收到来电:', incomingCall);

    if (incomingCall.call_id !== callId) throw new Error('call_id 不匹配');
    if (incomingCall.visitor_name !== '测试访客') throw new Error('visitor_name 不匹配');
    if (incomingCall.call_type !== 'audio') throw new Error('call_type 不匹配');

    // ===== 4. 站主接听 =====
    console.log('[4] 站主接听...');
    sendJSON(ownerWs, { type: 'call_accept', call_id: callId });

    const acceptedMsg = await waitForMessage(visitorWs, d => d.type === 'call_accepted');
    console.log('  ✓ 访客收到接听通知:', acceptedMsg);

    // ===== 5. WebRTC offer 转发 =====
    console.log('[5] 站主发 offer...');
    const fakeOffer = { type: 'offer', sdp: 'fake-sdp-offer-' + Date.now() };
    sendJSON(ownerWs, { type: 'offer', call_id: callId, offer: fakeOffer, from: 'owner' });

    const offerMsg = await waitForMessage(visitorWs, d => d.type === 'offer');
    console.log('  ✓ 访客收到 offer:', offerMsg);
    if (JSON.stringify(offerMsg.offer) !== JSON.stringify(fakeOffer)) throw new Error('offer 内容不匹配');

    // ===== 6. WebRTC answer 转发 =====
    console.log('[6] 访客发 answer...');
    const fakeAnswer = { type: 'answer', sdp: 'fake-sdp-answer-' + Date.now() };
    sendJSON(visitorWs, { type: 'answer', call_id: callId, answer: fakeAnswer, from: visitorId });

    const answerMsg = await waitForMessage(ownerWs, d => d.type === 'answer');
    console.log('  ✓ 站主收到 answer:', answerMsg);

    // ===== 7. ICE candidate 转发 =====
    console.log('[7] 访客发 ICE candidate...');
    const fakeCandidate = { candidate: 'fake-candidate-' + Date.now() };
    sendJSON(visitorWs, { type: 'ice-candidate', call_id: callId, candidate: fakeCandidate, from: visitorId });

    const candidateMsg = await waitForMessage(ownerWs, d => d.type === 'ice-candidate');
    console.log('  ✓ 站主收到 ICE candidate:', candidateMsg);

    // ===== 8. 站主挂断 =====
    console.log('[8] 站主挂断...');
    sendJSON(ownerWs, { type: 'call_end', call_id: callId, from: 'owner' });

    const endedMsg = await waitForMessage(visitorWs, d => d.type === 'call_ended');
    console.log('  ✓ 访客收到挂断通知:', endedMsg);
    if (endedMsg.from !== 'owner') throw new Error('ended_by 不匹配');

    await sleep(500);

    // ===== 9. 验证通话记录 =====
    console.log('[9] 验证通话记录...');
    const logs = JSON.parse(fs.readFileSync(CALL_LOGS, 'utf8'));
    console.log('  日志条数:', logs.length);
    console.log('  日志事件:', logs.map(l => l.event).join(', '));

    const hasRequest = logs.some(l => l.event === 'call_request');
    const hasAccept = logs.some(l => l.event === 'call_accept');
    const hasEnd = logs.some(l => l.event === 'call_end');
    if (!hasRequest || !hasAccept || !hasEnd) {
        throw new Error('通话记录不完整: 缺少 call_request/accept/end');
    }
    console.log('  ✓ 通话记录完整(call_request + call_accept + call_end)');

    // ===== 10. 测试拒接流程 =====
    console.log('[10] 测试拒接流程...');
    const callId2 = 'call_test2_' + Date.now();
    sendJSON(visitorWs, { type: 'call_request', call_id: callId2, call_type: 'video' });
    await waitForMessage(ownerWs, d => d.type === 'incoming_call');

    sendJSON(ownerWs, { type: 'call_reject', call_id: callId2 });
    const rejectedMsg = await waitForMessage(visitorWs, d => d.type === 'call_rejected');
    console.log('  ✓ 访客收到拒接通知:', rejectedMsg);

    // ===== 11. 测试站主不在线 =====
    console.log('[11] 测试站主离线场景...');
    ownerWs.close();
    await sleep(500);

    const callId3 = 'call_test3_' + Date.now();
    sendJSON(visitorWs, { type: 'call_request', call_id: callId3, call_type: 'audio' });
    const failedMsg = await waitForMessage(visitorWs, d => d.type === 'call_failed');
    console.log('  ✓ 访客收到失败通知:', failedMsg);
    if (!failedMsg.reason.includes('不在线')) throw new Error('失败原因不对');

    // ===== 12. 测试通话中访客离线 =====
    console.log('[12] 测试通话中访客离线...');
    const ownerWs2 = new WebSocket(URL);
    await waitForMessage(ownerWs2, d => d.type === 'connected');
    sendJSON(ownerWs2, { type: 'register', role: 'owner', name: '站主2' });
    await waitForMessage(ownerWs2, d => d.type === 'registered');

    const visitorWs2 = new WebSocket(URL);
    await waitForMessage(visitorWs2, d => d.type === 'connected');
    sendJSON(visitorWs2, { type: 'register', role: 'visitor', name: '访客2' });
    const visitor2Reg = await waitForMessage(visitorWs2, d => d.type === 'registered');

    const callId4 = 'call_test4_' + Date.now();
    sendJSON(visitorWs2, { type: 'call_request', call_id: callId4, call_type: 'audio' });
    await waitForMessage(ownerWs2, d => d.type === 'incoming_call');
    sendJSON(ownerWs2, { type: 'call_accept', call_id: callId4 });
    await waitForMessage(visitorWs2, d => d.type === 'call_accepted');

    visitorWs2.close();
    const endedByOffline = await waitForMessage(ownerWs2, d => d.type === 'call_ended', 5000);
    console.log('  ✓ 站主收到访客离线通知:', endedByOffline);
    if (endedByOffline.reason !== 'visitor_offline') throw new Error('离线原因不对');

    // ===== 13. 测试 owner 替换 =====
    console.log('[13] 测试 owner 替换通知...');
    const ownerWs3 = new WebSocket(URL);
    await waitForMessage(ownerWs3, d => d.type === 'connected');
    const replacedPromise = waitForMessage(ownerWs2, d => d.type === 'replaced', 3000);
    sendJSON(ownerWs3, { type: 'register', role: 'owner', name: '站主3' });
    const replacedMsg = await replacedPromise;
    console.log('  ✓ 旧 owner 收到 replaced 通知:', replacedMsg);
    await waitForMessage(ownerWs3, d => d.type === 'registered');
    console.log('  ✓ 新 owner 注册成功');

    // ================================================================
    // ===== 14. 二进制 P2P 中继 (relay: 0x01) =====
    // ================================================================
    console.log('\n[14] 测试二进制 P2P 中继 (relay)...');

    // 建立通话
    const relayCallId = 'relay_call_' + Date.now();
    const relayVisitor = new WebSocket(URL);
    await waitForMessage(relayVisitor, d => d.type === 'connected');
    sendJSON(relayVisitor, { type: 'register', role: 'visitor', name: '中继访客' });
    const relayVisReg = await waitForMessage(relayVisitor, d => d.type === 'registered');

    sendJSON(relayVisitor, { type: 'call_request', call_id: relayCallId, call_type: 'video' });
    await waitForMessage(ownerWs3, d => d.type === 'incoming_call');
    sendJSON(ownerWs3, { type: 'call_accept', call_id: relayCallId });
    await waitForMessage(relayVisitor, d => d.type === 'call_accepted');
    console.log('  ✓ 通话已建立');

    // 访客发送二进制 relay 数据(0x01)
    const relayData = Buffer.from('RELAY_TEST_DATA_' + Date.now());
    const relayPacket = buildBinary(0x01, relayCallId, relayData);

    // 站主同时等待二进制消息
    const ownerBinaryPromise = waitForBinary(ownerWs3, 3000);
    relayVisitor.send(relayPacket);
    console.log('  → 访客已发送 relay 数据');

    const ownerReceived = await ownerBinaryPromise;
    console.log('  ✓ 站主收到 relay 数据:', ownerReceived.length, 'bytes');
    if (!ownerReceived.equals(relayData)) throw new Error('relay 数据不匹配');

    // 站主发 relay 给访客
    const ownerRelayData = Buffer.from('OWNER_RELAY_' + Date.now());
    const ownerRelayPacket = buildBinary(0x01, relayCallId, ownerRelayData);

    const visitorBinaryPromise = waitForBinary(relayVisitor, 3000);
    ownerWs3.send(ownerRelayPacket);
    console.log('  → 站主已发送 relay 数据');

    const visitorReceived = await visitorBinaryPromise;
    console.log('  ✓ 访客收到 relay 数据:', visitorReceived.length, 'bytes');
    if (!visitorReceived.equals(ownerRelayData)) throw new Error('relay 数据不匹配');

    // 挂断
    sendJSON(ownerWs3, { type: 'call_end', call_id: relayCallId, from: 'owner' });
    await waitForMessage(relayVisitor, d => d.type === 'call_ended');
    relayVisitor.close();

    console.log('  ✓ P2P 中继测试通过');

    // ================================================================
    // ===== 15. 直播推流 + 多观众拉流 (live: 0x02) =====
    // ================================================================
    console.log('\n[15] 测试直播 推流 + 多观众拉流...');

    const liveRoomId = 'live_' + Date.now();

    // 创建直播(owner 作为推流者)
    sendJSON(ownerWs3, { type: 'live_start', room_id: liveRoomId, title: '测试直播' });
    const liveStarted = await waitForMessage(ownerWs3, d => d.type === 'live_started');
    console.log('  ✓ 直播已创建:', liveStarted.room_id);

    // 3 个观众加入
    const viewers = [];
    const viewerDataPromises = [];
    for (let i = 0; i < 3; i++) {
        const vWs = new WebSocket(URL);
        await waitForMessage(vWs, d => d.type === 'connected');
        sendJSON(vWs, { type: 'register', role: 'visitor', name: '观众' + (i + 1) });
        await waitForMessage(vWs, d => d.type === 'registered');
        sendJSON(vWs, { type: 'live_watch', room_id: liveRoomId });
        const watching = await waitForMessage(vWs, d => d.type === 'live_watching');
        console.log(`  ✓ 观众${i + 1} 加入,当前${watching.viewers}人`);
        viewerDataPromises.push(waitForBinary(vWs, 3000));
        viewers.push(vWs);
    }

    await sleep(200);

    // 推流者发送二进制数据
    const liveData = Buffer.from('LIVE_STREAM_DATA_' + Date.now());
    const livePacket = buildBinary(0x02, liveRoomId, liveData);
    ownerWs3.send(livePacket);
    console.log('  → 推流者已发送直播数据');

    // 所有观众收到数据
    const results = await Promise.all(viewerDataPromises);
    for (let i = 0; i < results.length; i++) {
        console.log(`  ✓ 观众${i + 1} 收到直播数据: ${results[i].length} bytes`);
        if (!results[i].equals(liveData)) throw new Error(`观众${i + 1} 数据不匹配`);
    }

    // 观众离开
    for (const vWs of viewers) {
        sendJSON(vWs, { type: 'live_unwatch', room_id: liveRoomId });
        vWs.close();
    }
    console.log('  ✓ 观众已全部离开');

    // 结束直播
    sendJSON(ownerWs3, { type: 'live_stop', room_id: liveRoomId });
    console.log('  ✓ 直播已结束');

    console.log('  ✓ 直播测试通过');

    // ===== 关闭所有连接 =====
    ownerWs3.close();
    visitorWs.close();
    await sleep(500);

    console.log('\n========== 测试结果 ==========');
    console.log('✓ 全部 15 项测试通过 (13 信令 + 1 relay + 1 live)');
    console.log('\n通话记录文件:', CALL_LOGS);
    console.log('通话记录条数:', JSON.parse(fs.readFileSync(CALL_LOGS, 'utf8')).length);

    process.exit(0);
}

main().catch(e => {
    console.error('\n✗ 测试失败:', e.message);
    console.error(e.stack);
    process.exit(1);
});