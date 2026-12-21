/**
 * P2Node Signal Client — WebRTC + 媒体中继 + 直播 SFU
 * 纯 IPv6, 无 STUN/TURN
 * 支持: JSON 信令 + 二进制 relay(0x01) / live(0x02)
 */
(function (global) {
  'use strict';

  var WS_URL = (function () {
    if (location.protocol === 'https:') {
      var portPart = (location.port && location.port !== '443') ? ':' + location.port : '';
      return 'wss://' + location.hostname + portPart + '/ws';
    }
    if (location.hostname === 'localhost' || location.hostname === '127.0.0.1' || location.hostname === '[::1]') {
      return 'ws://' + location.hostname + ':8090';
    }
    return 'ws://' + location.hostname + ':8090';
  })();

  function P2NodeSignal() {
    this.ws = null;
    this.wsUrl = WS_URL;
    this.isOwner = false;
    this.visitorId = null;
    this.registeredName = '';
    this.callId = null;
    this.callType = 'audio';
    this.peerConnection = null;
    this.localStream = null;
    this.remoteStream = null;
    this.pendingCandidates = [];

    // 回调
    this.onCallIncoming = null;
    this.onCallAccepted = null;
    this.onCallRejected = null;
    this.onCallEnded = null;
    this.onCallFailed = null;
    this.onRemoteStream = null;
    this.onRelayData = null;
    this.onLiveData = null;
    this.onReplaced = null;

    // 重连
    this._shouldReconnect = false;
    this._reconnectAttempts = 0;
    this._maxReconnect = 5;
    this._replaced = false;

    // 中继 / 直播
    this._relayMode = false;
    this._relayRecorder = null;
    this._relayInterval = null;
    this._liveWatching = false;
    this._liveSource = null;
    this._liveQueue = [];
  }

  P2NodeSignal.prototype.connect = function () {
    var self = this;
    return new Promise(function (resolve, reject) {
      if (self.ws && self.ws.readyState === WebSocket.OPEN) {
        resolve();
        return;
      }
      try {
        self.ws = new WebSocket(self.wsUrl);
        self.ws.binaryType = 'arraybuffer';
      } catch (e) {
        reject(new Error('WebSocket 创建失败: ' + e.message));
        return;
      }

      self.ws.onopen = function () {
        console.log('[P2Node WS] 已连接');
        self._reconnectAttempts = 0;
        self._startHeartbeat();
        resolve();
      };

      self.ws.onerror = function (e) {
        console.error('[P2Node WS] 连接错误');
        reject(new Error('WebSocket 连接错误'));
      };

      self.ws.onclose = function (e) {
        console.log('[P2Node WS] 连接关闭, code:', e.code);
        self._stopHeartbeat();
        if (self._replaced) {
          console.log('[P2Node WS] 被新会话替换,不再重连');
          return;
        }
        if (self._shouldReconnect && !self._replaced && self._reconnectAttempts < self._maxReconnect) {
          self._reconnectAttempts++;
          var delay = Math.min(1000 * Math.pow(2, self._reconnectAttempts), 30000);
          console.log('[P2Node WS] ' + delay + 'ms 后重连...');
          setTimeout(function () {
            self.connect().then(function () {
              if (self.isOwner) {
                self._send({ type: 'register', role: 'owner', name: self.registeredName });
              } else {
                self._send({ type: 'register', role: 'visitor', visitor_id: self.visitorId, name: self.registeredName });
              }
            }).catch(function () {});
          }, delay);
        }
      };

      self.ws.onmessage = function (event) {
        if (event.data instanceof ArrayBuffer) {
          var view = new DataView(event.data);
          var tag = view.getUint8(0);
          if (tag === 0x01 && self._relayMode && self.onRelayData) {
            self.onRelayData(event.data);
          } else if (tag === 0x02 && self._liveWatching && self.onLiveData) {
            self.onLiveData(event.data);
          }
          return;
        }
        try {
          var data = JSON.parse(event.data);
          self._handleMessage(data);
        } catch (e) {
          console.error('[P2Node WS] 消息解析失败:', e);
        }
      };
    });
  };

  P2NodeSignal.prototype._send = function (obj) {
    if (this.ws && this.ws.readyState === WebSocket.OPEN) {
      this.ws.send(JSON.stringify(obj));
    }
  };

  P2NodeSignal.prototype._sendBinary = function (buffer) {
    if (this.ws && this.ws.readyState === WebSocket.OPEN) {
      this.ws.send(buffer);
    }
  };

  P2NodeSignal.prototype._startHeartbeat = function () {
    this._stopHeartbeat();
    this._lastPong = Date.now();
    var self = this;
    this._heartbeatTimer = setInterval(function () {
      if (!self.ws || self.ws.readyState !== WebSocket.OPEN) return;
      if (Date.now() - self._lastPong > 60000) {
        console.warn('[P2Node WS] 心跳超时,关闭连接');
        self.ws.close();
        return;
      }
      self._send({ type: 'ping' });
    }, 30000);
  };

  P2NodeSignal.prototype._stopHeartbeat = function () {
    if (this._heartbeatTimer) {
      clearInterval(this._heartbeatTimer);
      this._heartbeatTimer = null;
    }
  };

  P2NodeSignal.prototype._handleMessage = function (data) {
    if (data.type === 'pong') { this._lastPong = Date.now(); return; }
    console.log('[P2Node WS] 收到:', data.type);
    switch (data.type) {
      case 'connected':
        break;
      case 'registered':
        if (data.visitor_id) this.visitorId = data.visitor_id;
        break;
      case 'incoming_call':
        this.callId = data.call_id;
        this.callType = data.call_type;
        if (this.onCallIncoming) this.onCallIncoming(data);
        break;
      case 'call_accepted':
        console.log('[P2Node WS] call_accepted onCallAccepted=', typeof this.onCallAccepted);
        if (this.onCallAccepted) this.onCallAccepted(data);
        else console.warn('[P2Node WS] onCallAccepted 回调未设置!');
        break;
      case 'call_rejected':
        if (this.onCallRejected) this.onCallRejected(data);
        break;
      case 'call_ended':
        this._cleanupPeer();
        if (this.onCallEnded) this.onCallEnded(data);
        break;
      case 'call_failed':
        this._cleanupPeer();
        if (this.onCallFailed) this.onCallFailed(data);
        break;
      case 'replaced':
        console.log('[P2Node WS] 被新会话替换,本连接将退出');
        this._replaced = true;
        this._shouldReconnect = false;
        if (this.onReplaced) this.onReplaced(data);
        break;
      case 'offer':
        this._handleOffer(data);
        break;
      case 'answer':
        this._handleAnswer(data);
        break;
      case 'ice-candidate':
        this._handleIceCandidate(data);
        break;
      case 'relay_start':
        this._startRelay(data);
        break;
      case 'relay_stop':
        this._stopRelay();
        break;
      case 'live':
        this._handleLive(data);
        break;
      default:
        console.log('[P2Node WS] 未知消息:', data.type);
    }
  };

  // ===== 注册 =====
  P2NodeSignal.prototype.registerOwner = function () {
    this.isOwner = true;
    this.registeredName = '\u7ad9\u4e3b';
    this._shouldReconnect = true;
    this._replaced = false;
    this._reconnectAttempts = 0;
    var self = this;
    return this.connect().then(function () {
      self._send({ type: 'register', role: 'owner', name: '\u7ad9\u4e3b' });
      console.log('[P2Node] \u6ce8\u518c owner');
    });
  };

  P2NodeSignal.prototype.registerVisitor = function (name) {
    if (!this.visitorId) {
      this.visitorId = 'v_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);
    }
    this.registeredName = name || '\u533f\u540d\u8bbf\u5ba2';
    this._shouldReconnect = true;
    this._replaced = false;
    this._reconnectAttempts = 0;
    var self = this;
    return this.connect().then(function () {
      self._send({ type: 'register', role: 'visitor', visitor_id: self.visitorId, name: self.registeredName });
    });
  };

  // ===== 通话管理 =====
  P2NodeSignal.prototype.requestCall = function (callType, visitorName) {
    this.callType = callType || 'audio';
    this.callId = 'call_' + Date.now() + '_' + Math.random().toString(36).substr(2, 6);
    this._send({ type: 'call_request', call_id: this.callId, call_type: this.callType, visitor_name: visitorName || '\u533f\u540d\u8bbf\u5ba2' });
    return this.callId;
  };

  P2NodeSignal.prototype.acceptCall = function (callId) {
    this.callId = callId;
    this._send({ type: 'call_accept', call_id: callId });
  };

  P2NodeSignal.prototype.rejectCall = function (callId) {
    this._send({ type: 'call_reject', call_id: callId || this.callId });
  };

  P2NodeSignal.prototype.endCall = function () {
    this._stopRelay();
    this._stopLive();
    this._cleanupPeer();
    this._send({ type: 'call_end', call_id: this.callId });
  };

  P2NodeSignal.prototype._cleanupPeer = function () {
    if (this.peerConnection) {
      this.peerConnection.close();
      this.peerConnection = null;
    }
    if (this.localStream) {
      this.localStream.getTracks().forEach(function (t) { t.stop(); });
      this.localStream = null;
    }
    this.remoteStream = null;
    this.pendingCandidates = [];
  };

  // ===== WebRTC: 主叫方(owner) =====
  P2NodeSignal.prototype.setupAsCaller = function (callType) {
    var self = this;
    this.callType = callType || 'audio';
    return navigator.mediaDevices.getUserMedia({
      audio: { echoCancellation: true, noiseSuppression: true, autoGainControl: true },
      video: this.callType === 'video',
    })
      .then(function (stream) {
        self.localStream = stream;
        self._createPeer();
        stream.getTracks().forEach(function (track) {
          self.peerConnection.addTrack(track, stream);
        });
        return self.peerConnection.createOffer();
      })
      .then(function (offer) {
        return self.peerConnection.setLocalDescription(offer);
      })
      .then(function () {
        self._send({ type: 'offer', call_id: self.callId, from: 'owner', offer: self.peerConnection.localDescription });
        self._flushCandidates();
      })
      .catch(function (e) {
        console.error('[P2Node] setupAsCaller \u5931\u8d25:', e);
        throw e;
      });
  };

  // ===== WebRTC: 被叫方(visitor) =====
  P2NodeSignal.prototype._handleOffer = function (data) {
    var self = this;
    if (!window.isSecureContext) {
      var err = new Error('\u975e\u5b89\u5168\u4e0a\u4e0b\u6587\uff0c\u65e0\u6cd5\u4f7f\u7528\u6444\u50cf\u5934/\u9ea6\u514b\u98ce\u3002\u8bf7\u4f7f\u7528 HTTPS \u8bbf\u95ee\u3002');
      err.name = 'SecurityError';
      this.endCall();
      if (this.onCallFailed) this.onCallFailed({ reason: err.message, needHttps: true });
      return;
    }
    navigator.mediaDevices.getUserMedia({
      audio: { echoCancellation: true, noiseSuppression: true, autoGainControl: true },
      video: this.callType === 'video',
    })
      .then(function (stream) {
        self.localStream = stream;
        self._createPeer();
        stream.getTracks().forEach(function (track) {
          self.peerConnection.addTrack(track, stream);
        });
        return self.peerConnection.setRemoteDescription(new RTCSessionDescription(data.offer));
      })
      .then(function () {
        return self.peerConnection.createAnswer();
      })
      .then(function (answer) {
        return self.peerConnection.setLocalDescription(answer);
      })
      .then(function () {
        self._send({ type: 'answer', call_id: self.callId, from: 'visitor', answer: self.peerConnection.localDescription });
        self._flushCandidates();
      })
      .catch(function (e) {
        console.error('[P2Node] _handleOffer \u5931\u8d25:', e);
        self.endCall();
        var reason = e.message || '\u901a\u8bdd\u5931\u8d25';
        if (e.name === 'NotAllowedError') reason = '\u9ea6\u514b\u98ce/\u6444\u50cf\u5934\u6743\u9650\u88ab\u62d2\u7edd';
        else if (e.name === 'NotFoundError') reason = '\u672a\u627e\u5230\u9ea6\u514b\u98ce/\u6444\u50cf\u5934\u8bbe\u5907';
        else if (e.name === 'SecurityError') reason = '\u975e\u5b89\u5168\u4e0a\u4e0b\u6587\uff0c\u8bf7\u4f7f\u7528 HTTPS';
        if (self.onCallFailed) self.onCallFailed({ reason: reason });
      });
  };

  P2NodeSignal.prototype._handleAnswer = function (data) {
    var self = this;
    this.peerConnection.setRemoteDescription(new RTCSessionDescription(data.answer))
      .then(function () {
        self._flushCandidates();
      })
      .catch(function (e) {
        console.error('[P2Node] _handleAnswer \u5931\u8d25:', e);
      });
  };

  P2NodeSignal.prototype._handleIceCandidate = function (data) {
    if (!data.candidate) return;
    var candidate = new RTCIceCandidate(data.candidate);
    if (this.peerConnection && this.peerConnection.remoteDescription) {
      this.peerConnection.addIceCandidate(candidate).catch(function (e) {
        console.error('[P2Node] addIceCandidate \u5931\u8d25:', e);
      });
    } else {
      this.pendingCandidates.push(candidate);
    }
  };

  P2NodeSignal.prototype._flushCandidates = function () {
    var self = this;
    while (this.pendingCandidates.length > 0) {
      var c = this.pendingCandidates.shift();
      this.peerConnection.addIceCandidate(c).catch(function (e) {});
    }
  };

  P2NodeSignal.prototype._createPeer = function () {
    var self = this;
    this.peerConnection = new RTCPeerConnection({
      iceServers: [
        { urls: 'stun:stun.l.google.com:19302' },
        { urls: 'stun:stun1.l.google.com:19302' },
        { urls: 'turn:openrelay.metered.ca:80', username: 'openrelay', credential: 'openrelay' },
        { urls: 'turn:openrelay.metered.ca:443', username: 'openrelay', credential: 'openrelay' },
        { urls: 'turn:openrelay.metered.ca:443?transport=tcp', username: 'openrelay', credential: 'openrelay' },
      ],
      iceTransportPolicy: 'all',
    });

    this.peerConnection.onicecandidate = function (e) {
      if (e.candidate) {
        self._send({ type: 'ice-candidate', call_id: self.callId, from: self.isOwner ? 'owner' : 'visitor', candidate: e.candidate });
      }
    };

    this.peerConnection.ontrack = function (e) {
      if (e.streams && e.streams[0]) {
        self.remoteStream = e.streams[0];
        if (self.onRemoteStream) self.onRemoteStream(e.streams[0]);
      }
    };

    this.peerConnection.oniceconnectionstatechange = function () {
      console.log('[P2Node] ICE state:', self.peerConnection.iceConnectionState);
      if (self.peerConnection.iceConnectionState === 'failed' || self.peerConnection.iceConnectionState === 'disconnected') {
        self.endCall();
        if (self.onCallEnded) self.onCallEnded({ call_id: self.callId });
      }
    };
  };

  // ===== 媒体中继(Relay) =====
  P2NodeSignal.prototype.startRelay = function () {
    if (this._relayMode) return;
    if (!this.localStream) {
      console.error('[P2Node] relay: \u65e0\u672c\u5730\u6d41');
      return;
    }
    this._relayMode = true;
    this._send({ type: 'relay_start', call_id: this.callId });
    var self = this;
    try {
      var mime = 'video/webm;codecs=vp8,opus';
      if (!MediaRecorder.isTypeSupported(mime)) mime = 'video/webm';
      this._relayRecorder = new MediaRecorder(this.localStream, { mimeType: mime, videoBitsPerSecond: 800000 });
      this._relayRecorder.ondataavailable = function (e) {
        if (e.data && e.data.size > 0) {
          var reader = new FileReader();
          reader.onload = function () {
            var buf = new Uint8Array(reader.result);
            var tagged = new Uint8Array(1 + buf.length);
            tagged[0] = 0x01;
            tagged.set(buf, 1);
            self._sendBinary(tagged.buffer);
          };
          reader.readAsArrayBuffer(e.data);
        }
      };
      this._relayRecorder.start(200);
      console.log('[P2Node] relay \u5df2\u5f00\u59cb');
    } catch (e) {
      console.error('[P2Node] relay \u542f\u52a8\u5931\u8d25:', e);
      this._relayMode = false;
    }
  };

  P2NodeSignal.prototype._startRelay = function (data) {
    // \u670d\u52a1\u5668\u901a\u77e5\u5f00\u59cb\u4e2d\u7ee7
    if (!this.localStream) return;
    this._relayMode = true;
    var self = this;
    try {
      var mime = 'video/webm;codecs=vp8,opus';
      if (!MediaRecorder.isTypeSupported(mime)) mime = 'video/webm';
      this._relayRecorder = new MediaRecorder(this.localStream, { mimeType: mime, videoBitsPerSecond: 800000 });
      this._relayRecorder.ondataavailable = function (e) {
        if (e.data && e.data.size > 0) {
          var reader = new FileReader();
          reader.onload = function () {
            var buf = new Uint8Array(reader.result);
            var tagged = new Uint8Array(1 + buf.length);
            tagged[0] = 0x01;
            tagged.set(buf, 1);
            self._sendBinary(tagged.buffer);
          };
          reader.readAsArrayBuffer(e.data);
        }
      };
      this._relayRecorder.start(200);
    } catch (e) {
      console.error('[P2Node] relay \u542f\u52a8\u5931\u8d25:', e);
    }
  };

  P2NodeSignal.prototype._stopRelay = function () {
    this._relayMode = false;
    if (this._relayRecorder && this._relayRecorder.state !== 'inactive') {
      this._relayRecorder.stop();
    }
    this._relayRecorder = null;
    if (this._relayInterval) clearInterval(this._relayInterval);
    this._relayInterval = null;
  };

  // ===== 直播 SFU(Live) =====
  P2NodeSignal.prototype.startLive = function () {
    if (!this.localStream || !this.isOwner) {
      console.error('[P2Node] live: \u4ec5 owner \u53ef\u63a8\u6d41');
      return;
    }
    this._send({ type: 'live', action: 'start', call_id: this.callId });
    var self = this;
    try {
      var mime = 'video/webm;codecs=vp8,opus';
      if (!MediaRecorder.isTypeSupported(mime)) mime = 'video/webm';
      this._relayRecorder = new MediaRecorder(this.localStream, { mimeType: mime, videoBitsPerSecond: 800000 });
      this._relayRecorder.ondataavailable = function (e) {
        if (e.data && e.data.size > 0) {
          var reader = new FileReader();
          reader.onload = function () {
            var buf = new Uint8Array(reader.result);
            var tagged = new Uint8Array(1 + buf.length);
            tagged[0] = 0x02;
            tagged.set(buf, 1);
            self._sendBinary(tagged.buffer);
          };
          reader.readAsArrayBuffer(e.data);
        }
      };
      this._relayRecorder.start(200);
      console.log('[P2Node] live \u5df2\u5f00\u59cb');
    } catch (e) {
      console.error('[P2Node] live \u542f\u52a8\u5931\u8d25:', e);
    }
  };

  P2NodeSignal.prototype.watchLive = function (streamId) {
    this._liveWatching = true;
    this._send({ type: 'live', action: 'watch', call_id: this.callId, stream_id: streamId });
    if (this._liveSource) this._liveSource.close();
    this._liveSource = new MediaSource();
    var self = this;
    this._liveSource.addEventListener('sourceopen', function () {
      var mime = 'video/webm;codecs=vp8,opus';
      if (!MediaSource.isTypeSupported(mime)) mime = 'video/webm';
      self._liveBuffer = self._liveSource.addSourceBuffer(mime);
      self._liveBuffer.mode = 'sequence';
      self._liveQueue.forEach(function (chunk) {
        try { self._liveBuffer.appendBuffer(chunk); } catch (e) {}
      });
      self._liveQueue = [];
    });
    if (this.onLiveMediaSource) this.onLiveMediaSource(this._liveSource);
  };

  P2NodeSignal.prototype._handleLive = function (data) {
    if (data.action === 'stop') {
      this._stopLive();
      return;
    }
    // data \u6587\u672c\u4e0d\u662f\u4e8c\u8fdb\u5236\uff0c\u5b9e\u9645\u6570\u636e\u901a\u8fc7 onLiveData \u56de\u8c03
  };

  P2NodeSignal.prototype._stopLive = function () {
    this._liveWatching = false;
    if (this._liveSource) {
      if (this._liveSource.readyState === 'open') {
        try { this._liveSource.endOfStream(); } catch (e) {}
      }
      this._liveSource = null;
    }
    this._liveBuffer = null;
    this._liveQueue = [];
  };

  P2NodeSignal.prototype.disconnect = function () {
    this._shouldReconnect = false;
    this._replaced = true;
    this._stopRelay();
    this._stopLive();
    this._cleanupPeer();
    if (this.ws) {
      this.ws.close();
      this.ws = null;
    }
  };

  global.P2NodeSignal = P2NodeSignal;
})(typeof window !== 'undefined' ? window : global);