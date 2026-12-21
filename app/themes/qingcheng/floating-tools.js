/* ============================================================
   QingCheng 主题 · 悬浮工具交互逻辑 (Floating Tools Script)
   功能:联系面板开关 + 回到顶部按钮显隐 + Lucide 图标渲染
        + 联系模块接入（语音/视频呼叫 + 留言）
   依赖:floating-tools.html + floating-tools.css
        + /modules/_core/realtime/static/signal.js（动态加载）
   ============================================================ */

(function () {
  var trigger = document.getElementById('qc-contact-trigger');
  var panel = document.getElementById('qc-contact-panel');
  var backdrop = document.getElementById('qc-contact-backdrop');
  var closeBtn = document.getElementById('qc-contact-close');
  var backToTop = document.getElementById('qc-back-to-top');

  // 通话状态锁:通话中禁止关闭面板
  var callActive = false;

  function openPanel() {
    if (!panel || !backdrop) return;
    panel.removeAttribute('hidden');
    backdrop.removeAttribute('hidden');
    panel.classList.add('is-open');
    backdrop.classList.add('is-open');
    panel.setAttribute('aria-hidden', 'false');
    backdrop.setAttribute('aria-hidden', 'false');
  }
  function closePanel() {
    if (callActive) return; // 通话中禁止关闭
    if (!panel || !backdrop) return;
    panel.classList.remove('is-open');
    backdrop.classList.remove('is-open');
    panel.setAttribute('aria-hidden', 'true');
    backdrop.setAttribute('aria-hidden', 'true');
    var hidePanel = function () {
      if (!panel.classList.contains('is-open')) panel.setAttribute('hidden', '');
      if (!backdrop.classList.contains('is-open')) backdrop.setAttribute('hidden', '');
      panel.removeEventListener('transitionend', hidePanel);
    };
    panel.addEventListener('transitionend', hidePanel);
  }

  // 页面即将离开时强制隐藏面板，防止导航切换时闪现
  window.addEventListener('beforeunload', function () {
    if (panel) panel.setAttribute('hidden', '');
    if (backdrop) backdrop.setAttribute('hidden', '');
  });

  if (trigger) trigger.addEventListener('click', openPanel);
  if (closeBtn) closeBtn.addEventListener('click', closePanel);
  if (backdrop) backdrop.addEventListener('click', closePanel);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closePanel();
  });

  if (backToTop) {
    var onScroll = function () {
      if (window.scrollY > 320) {
        backToTop.classList.add('is-visible');
      } else {
        backToTop.classList.remove('is-visible');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    onScroll();
  }

  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }

  // ===== 浮动通话指示器(通话中面板关闭时显示) =====
  var callIndicator = null;
  function createCallIndicator() {
    if (callIndicator) return;
    callIndicator = document.createElement('div');
    callIndicator.id = 'qc-call-indicator';
    callIndicator.className = 'qc-call-indicator';
    callIndicator.innerHTML =
      '<span class="qc-call-indicator-dot"></span>' +
      '<span class="qc-call-indicator-text">通话中</span>' +
      '<button type="button" class="qc-call-indicator-hangup" title="挂断">' +
      '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>' +
      '</button>';
    document.body.appendChild(callIndicator);
    callIndicator.querySelector('.qc-call-indicator-hangup').addEventListener('click', function(e) {
      e.stopPropagation();
      endCall();
    });
    callIndicator.addEventListener('click', function() {
      openPanel(); // 点击回到面板
    });
  }
  function showCallIndicator() {
    createCallIndicator();
    callIndicator.classList.add('is-visible');
  }
  function hideCallIndicator() {
    if (callIndicator) callIndicator.classList.remove('is-visible');
  }

  // ===== 联系模块接入（语音/视频呼叫 + 留言） =====
  var signalScript = document.createElement('script');
  signalScript.src = '/modules/_core/realtime/static/signal.js';
  signalScript.onload = initContact;
  signalScript.onerror = function () {
    console.error('[P2Node] signal.js 加载失败,联系功能不可用');
  };
  document.head.appendChild(signalScript);

  function initContact() {
    if (typeof P2NodeSignal === 'undefined') {
      console.error('[P2Node] P2NodeSignal 类未定义,联系功能不可用');
      return;
    }

    var signal = null;
    var callTimeout = null;
    var statusEl = null;
    var currentCallType = 'audio';
    var videoContainer = null;

    function showVideoContainer() {
      if (videoContainer) return;
      videoContainer = document.createElement('div');
      videoContainer.style.cssText = 'position:fixed;inset:0;z-index:9999;background:#000;';
      videoContainer.innerHTML =
        '<video id="qc-remote-video" autoplay playsinline style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;"></video>' +
        '<video id="qc-local-video" autoplay playsinline muted style="position:absolute;top:16px;right:16px;width:120px;height:160px;object-fit:cover;border-radius:8px;border:2px solid rgba(255,255,255,0.3);background:#222;"></video>' +
        '<div style="position:absolute;top:0;left:0;right:0;padding:16px 20px;background:linear-gradient(to bottom,rgba(0,0,0,0.6),transparent);">' +
        '<span style="color:white;font-size:14px;font-weight:500;" id="qc-video-status">通话中...</span>' +
        '</div>' +
        '<button type="button" id="qc-video-hangup" style="position:absolute;bottom:32px;left:50%;transform:translateX(-50%);padding:12px 32px;background:#ef4444;color:white;border:none;border-radius:24px;font-size:14px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:8px;">' +
        '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>' +
        '挂断</button>';
      document.body.appendChild(videoContainer);
      var hangupBtn = document.getElementById('qc-video-hangup');
      if (hangupBtn) hangupBtn.addEventListener('click', endCall);
    }

    function hideVideoContainer() {
      if (videoContainer) {
        var localVideo = document.getElementById('qc-local-video');
        var remoteVideo = document.getElementById('qc-remote-video');
        if (localVideo) localVideo.srcObject = null;
        if (remoteVideo) remoteVideo.srcObject = null;
        videoContainer.remove();
        videoContainer = null;
      }
    }

    function bindVideoStreams() {
      if (currentCallType !== 'video') return;
      showVideoContainer();
      var localVideo = document.getElementById('qc-local-video');
      if (localVideo && signal && signal.localStream) {
        localVideo.srcObject = signal.localStream;
      }
      signal.onRemoteStream = function (stream) {
        var remoteVideo = document.getElementById('qc-remote-video');
        if (remoteVideo) remoteVideo.srcObject = stream;
      };
      if (signal.remoteStream) {
        var remoteVideo = document.getElementById('qc-remote-video');
        if (remoteVideo) remoteVideo.srcObject = signal.remoteStream;
      }
    }

    function showCallStatus(text, isActive) {
      console.log('[P2Node] showCallStatus:', text, 'isActive:', isActive);
      // 确保面板和状态容器存在
      if (!panel) { console.warn('[P2Node] panel 不存在,无法显示通话状态'); return; }
      if (!statusEl) {
        statusEl = document.createElement('div');
        statusEl.id = 'qc-call-status';
        statusEl.style.cssText = 'padding:12px 16px;text-align:center;font-size:13px;';
        // 插入到面板内部，在 .qc-contact-panel-inner 末尾
        var inner = panel.querySelector('.qc-contact-panel-inner');
        if (inner) {
          inner.appendChild(statusEl);
        } else {
          console.warn('[P2Node] .qc-contact-panel-inner 不存在');
          return;
        }
      }
      var color = isActive ? '#10b981' : 'var(--qc-muted-foreground)';
      var html = '<div style="color:' + color + ';margin-bottom:' + (isActive ? '8px' : '0') + ';">' + text + '</div>';
      if (isActive) {
        html += '<button type="button" id="qc-hangup-btn" style="width:100%;padding:8px;background:#ef4444;color:white;border:none;border-radius:6px;font-size:13px;cursor:pointer;">挂断</button>';
      }
      statusEl.innerHTML = html;
      statusEl.style.display = 'block';
      if (isActive) {
        var hangupBtn = document.getElementById('qc-hangup-btn');
        if (hangupBtn) hangupBtn.addEventListener('click', endCall);
      }
    }

    function hideCallStatus() {
      if (statusEl) statusEl.style.display = 'none';
    }

    function closeCall() {
      callActive = false;
      hideCallIndicator();
      if (callTimeout) { clearTimeout(callTimeout); callTimeout = null; }
      if (signal) {
        signal.disconnect();
        signal = null;
      }
      hideVideoContainer();
      hideCallStatus();
    }

    function endCall() {
      console.log('[P2Node] endCall 被调用');
      if (signal) {
        signal.endCall();
        signal.disconnect();
        signal = null;
      }
      callActive = false;
      hideCallIndicator();
      if (callTimeout) { clearTimeout(callTimeout); callTimeout = null; }
      hideVideoContainer();
      hideCallStatus();
    }

    // 通话按钮:语音 / 视频
    var callButtons = document.querySelectorAll('.qc-contact-action');
    callButtons.forEach(function (btn) {
      btn.addEventListener('click', async function (e) {
        e.preventDefault();
        if (signal) {
          alert('已有通话正在进行,请先结束');
          return;
        }
        var type = btn.getAttribute('data-type') === 'video' ? 'video' : 'audio';
        currentCallType = type;
        var nameInput = document.getElementById('qc-contact-name');
        var visitorName = (nameInput && nameInput.value.trim()) || '匿名访客';

        signal = new P2NodeSignal();
        signal.onCallRejected = function () {
          console.log('[P2Node] onCallRejected 触发');
          callActive = false;
          hideCallIndicator();
          showCallStatus('对方未接听', false);
          closeCall();
          setTimeout(hideCallStatus, 3000);
        };
        signal.onCallEnded = function () {
          console.log('[P2Node] onCallEnded 触发');
          callActive = false;
          hideCallIndicator();
          showCallStatus('通话已结束', false);
          closeCall();
          setTimeout(hideCallStatus, 3000);
        };
        signal.onCallAccepted = function (data) {
          console.log('[P2Node] onCallAccepted 触发, data:', JSON.stringify(data));
          if (callTimeout) { clearTimeout(callTimeout); callTimeout = null; }
          callActive = true;
          showCallIndicator();
          openPanel(); // 确保面板打开
          if (currentCallType === 'video') {
            bindVideoStreams();
          } else {
            showCallStatus('通话中...', true);
          }
        };
        signal.onCallFailed = function (data) {
          console.log('[P2Node] onCallFailed 触发:', JSON.stringify(data));
          callActive = false;
          hideCallIndicator();
          var reason = data.reason || '通话失败';
          // 翻译常见失败原因
          if (reason.includes('不在线')) reason = '站主不在线,请稍后再试';
          else if (reason.includes('忙')) reason = '站主正在通话中,请稍后再试';
          showCallStatus(reason, false);
          closeCall();
          setTimeout(hideCallStatus, 3000);
        };

        showCallStatus('正在连接...', false);
        try {
          await signal.registerVisitor(visitorName);
          callActive = true; // 开始呼叫就算 active
          signal.requestCall(type, visitorName);
          showCallStatus('正在等待接听...', false);
          openPanel(); // 确保面板打开
          callTimeout = setTimeout(function () {
            console.log('[P2Node] 呼叫超时(30s)');
            callActive = false;
            hideCallIndicator();
            showCallStatus('无人接听', false);
            closeCall();
            setTimeout(hideCallStatus, 3000);
          }, 30000);
        } catch (err) {
          console.error('[P2Node] 连接失败:', err);
          callActive = false;
          hideCallIndicator();
          showCallStatus('连接失败,请确认信令服务已启动', false);
          closeCall();
          setTimeout(hideCallStatus, 3000);
        }
      });
    });

    // 留言表单
    var form = document.querySelector('.qc-contact-form');
    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var nameEl = document.getElementById('qc-contact-name');
        var contactEl = document.getElementById('qc-contact-contact');
        var messageEl = document.getElementById('qc-contact-message');
        var hpEl = form.querySelector('input[name="website"]');
        var name = nameEl ? nameEl.value.trim() : '';
        var contact = contactEl ? contactEl.value.trim() : '';
        var message = messageEl ? messageEl.value.trim() : '';
        var hp = hpEl ? hpEl.value : '';

        if (!name) { alert('请填写称呼'); return; }
        if (!message) { alert('请填写留言内容'); return; }

        var submitBtn = form.querySelector('.qc-form-submit');
        var originalText = submitBtn ? submitBtn.textContent : '';
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.textContent = '寄出中...';
        }

        fetch('/api/messages', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            name: name,
            email: contact,
            content: message,
            website: hp
          })
        })
          .then(function (res) { return res.json(); })
          .then(function (data) {
            if (data.success) {
              alert('留言已收到,会尽快回复');
              form.reset();
            } else {
              alert(data.error || '提交失败');
            }
          })
          .catch(function () {
            alert('网络错误,请重试');
          })
          .finally(function () {
            if (submitBtn) {
              submitBtn.disabled = false;
              submitBtn.textContent = originalText || '寄出留言';
            }
          });
      });
    }
  }
})();