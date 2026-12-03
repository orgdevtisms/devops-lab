<?php
$cfg = require __DIR__ . '/config.php';
$cameras = $cfg['cameras'];
?>
<!doctype html>
<html lang="pt-br" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Monitoramento por Câmeras • Prefeitura de Montes Claros</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root{
      --teal:#4FAFB8; --teal-d:#3a97a1; --teal-l:#d9f0f3;
      --purple:#3A3187; --sun:#FFD11A;
      --bg:#f6f7f9; --ink:#2c2c3e;
    }
    body{background:var(--bg); color:var(--ink); font-family:"Segoe UI",system-ui,-apple-system,Roboto,sans-serif}

    /* faixa superior (estilo portal) */
    .strip{font-size:.72rem; letter-spacing:.6px; text-transform:uppercase; color:var(--purple); font-weight:600}
    .strip a{color:inherit; text-decoration:none}

    /* hero: foto da cidade com céu azul-claro, como no portal */
    .hero{
      position:relative; min-height:250px; overflow:hidden; display:flex; flex-direction:column;
      background:
        linear-gradient(180deg, rgba(176,232,246,.96) 0%, rgba(176,232,246,.70) 38%, rgba(176,232,246,.10) 70%, rgba(58,49,135,.25) 100%),
        url('assets/cidade.jpg') center 62%/cover no-repeat;
    }
    .hero-logo{max-width:92%; height:auto; width:560px; filter:drop-shadow(0 2px 6px rgba(255,255,255,.55));
      animation:fadeDown .9s cubic-bezier(.2,.8,.2,1) both}
    @keyframes fadeDown{from{opacity:0; transform:translateY(-14px)}to{opacity:1; transform:none}}
    .pill{
      background:#fff; border-radius:999px; padding:.55rem 1.2rem; box-shadow:0 3px 14px rgba(58,49,135,.25);
      display:inline-flex; align-items:center; gap:.7rem; color:#555; font-size:1.02rem; max-width:92%;
      animation:fadeUp 1s .2s cubic-bezier(.2,.8,.2,1) both;
    }
    .pill i{color:var(--purple)}
    .pill b{color:var(--purple)}
    @keyframes fadeUp{from{opacity:0; transform:translateY(14px)}to{opacity:1; transform:none}}

    /* barra de navegação turquesa */
    .nav-pm{background:var(--teal); box-shadow:0 3px 8px rgba(0,0,0,.18); z-index:1030}
    .nav-pm .item{
      color:#fff; font-weight:700; font-size:.86rem; text-transform:uppercase; letter-spacing:.3px;
      padding:.95rem .9rem; background:none; border:0; display:inline-flex; align-items:center; gap:.45rem;
      transition:background .2s;
    }
    .nav-pm button.item:hover,.nav-pm button.item.active{background:var(--teal-d)}
    .nav-pm .clock{font-variant-numeric:tabular-nums; font-weight:700; font-size:1.15rem; line-height:1}
    .nav-pm small{opacity:.9; font-size:.72rem}
    .live-tag{display:inline-flex; align-items:center; gap:.45rem}
    .live-tag .dot{background:#fff; animation:pulseW 1.6s infinite}
    @keyframes pulseW{0%{box-shadow:0 0 0 0 rgba(255,255,255,.8)}70%{box-shadow:0 0 0 9px rgba(255,255,255,0)}100%{box-shadow:0 0 0 0 rgba(255,255,255,0)}}

    /* cartões */
    .cam-card{
      background:#fff; border-radius:8px; overflow:hidden; display:flex; flex-direction:column;
      box-shadow:0 2px 8px rgba(0,0,0,.18); border-top:4px solid var(--teal);
      transition:transform .3s cubic-bezier(.2,.8,.2,1), box-shadow .3s, border-color .3s;
      opacity:0; transform:translateY(24px); animation:rise .8s .15s forwards;
    }
    .cam-col:nth-child(2) .cam-card{animation-delay:.35s}
    @keyframes rise{to{opacity:1; transform:none}}
    .cam-card:hover{transform:translateY(-4px); box-shadow:0 12px 28px rgba(58,49,135,.25); border-top-color:var(--purple)}
    .cam-head{display:flex; align-items:center; gap:.6rem; padding:.75rem 1rem; background:#fff; border-bottom:1px solid #e8ebef}
    .cam-name{font-weight:700; margin:0; font-size:1.05rem; color:var(--purple)}
    .cam-name i{color:var(--teal)}
    .cam-sub{font-size:.75rem; color:#7b8190}

    .cam-view{position:relative; background:#05060f; flex:1}
    .cam-view video{width:100%; aspect-ratio:16/9; object-fit:cover; display:block; background:#05060f}
    .cam-card:fullscreen{border-radius:0; border-top-width:0}
    .cam-card:fullscreen .cam-view video{height:100%; aspect-ratio:auto; object-fit:contain; position:absolute; inset:0}
    .scan{position:absolute; inset:0; z-index:1; pointer-events:none; opacity:.06;
      background:repeating-linear-gradient(0deg,#fff 0 1px,transparent 1px 3px)}

    .cam-foot{
      position:absolute; left:0; right:0; bottom:0; z-index:3; display:flex; align-items:center; gap:.5rem; padding:.7rem .9rem;
      background:linear-gradient(0deg,rgba(20,18,60,.85),transparent); color:#fff;
      opacity:0; transform:translateY(8px); transition:.3s;
    }
    .cam-card:hover .cam-foot,.cam-card:fullscreen .cam-foot{opacity:1; transform:none}
    .stats{font-size:.72rem; opacity:.95; font-variant-numeric:tabular-nums}
    .tool{
      width:36px; height:36px; display:grid; place-items:center; border-radius:8px; border:0;
      background:var(--teal); color:#fff; transition:.2s; cursor:pointer;
    }
    .tool:hover{background:var(--purple); transform:scale(1.08)}

    /* selo de status */
    .badge-live{
      display:inline-flex; align-items:center; gap:.4rem; padding:.28rem .7rem; border-radius:999px;
      font-size:.7rem; font-weight:800; letter-spacing:1px; background:var(--teal-l); color:var(--purple);
    }
    .dot{width:9px; height:9px; border-radius:50%; background:#999; display:inline-block}
    .st-live{background:#ffe9ec; color:#c0182f}
    .st-live .dot{background:#e5233b; animation:pulse 1.4s infinite}
    .st-wait .dot{background:var(--sun); animation:pulseY 1s infinite}
    .st-wait{background:#fff6d1; color:#7a6200}
    .st-off{background:#eceef1; color:#666}
    @keyframes pulse{0%{box-shadow:0 0 0 0 rgba(229,35,59,.6)}70%{box-shadow:0 0 0 9px rgba(229,35,59,0)}100%{box-shadow:0 0 0 0 rgba(229,35,59,0)}}
    @keyframes pulseY{0%{box-shadow:0 0 0 0 rgba(255,209,26,.8)}70%{box-shadow:0 0 0 9px rgba(255,209,26,0)}100%{box-shadow:0 0 0 0 rgba(255,209,26,0)}}

    /* overlay de carregamento/erro */
    .overlay{
      position:absolute; inset:0; z-index:2; display:flex; flex-direction:column; align-items:center; justify-content:center;
      gap:.7rem; text-align:center; color:#fff; background:rgba(20,18,60,.88); transition:opacity .4s;
    }
    .overlay.hide{opacity:0; pointer-events:none}
    .overlay .spinner-border{color:var(--teal)}

    /* modo foco */
    @media (min-width:992px){
      .focus-mode .cam-col.is-main{flex:0 0 auto; width:100%}
      .focus-mode .cam-col.is-side{flex:0 0 auto; width:50%; margin-inline:auto}
    }
    .toast-pm{background:var(--purple)}
    .toast-container{z-index:2000}

    /* rodapé */
    .foot-pm{background:var(--purple); color:#fff; font-size:.82rem}
    .foot-pm .bar{height:4px; background:linear-gradient(90deg,var(--teal),var(--sun))}
  </style>
</head>
<body>

<!-- faixa superior -->
<div class="strip">
  <div class="container-xxl py-2 d-flex justify-content-between">
    <span><i class="bi bi-camera-video me-1"></i>Portal Montes Claros • Sistema de Câmeras</span>
    <span class="d-none d-sm-inline"><i class="bi bi-shield-lock me-1"></i>Acesso restrito</span>
  </div>
</div>

<!-- hero -->
<header class="hero">
  <div class="container-xxl flex-grow-1 d-flex flex-column align-items-center justify-content-end text-center pb-4 pt-1 gap-4">
    <img class="hero-logo" src="assets/logo.png" alt="Prefeitura de Montes Claros — Cidade Inteligente e Inclusiva">
    <div class="pill">
      <i class="bi bi-camera-video-fill"></i>
      <span><b>Monitoramento por câmeras</b> • <?= count($cameras) ?> câmeras ao vivo</span>
      <i class="bi bi-broadcast"></i>
    </div>
  </div>
</header>

<!-- barra de navegação -->
<nav class="nav-pm sticky-top">
  <div class="container-xxl d-flex flex-wrap align-items-center justify-content-center justify-content-md-between">
    <div class="d-flex flex-wrap justify-content-center">
      <span class="item live-tag"><span class="dot"></span>Ao vivo</span>
      <button class="item" id="btnLayout" title="Alternar layout"><i class="bi bi-layout-sidebar-inset"></i><span class="d-none d-sm-inline">Layout</span></button>
      <button class="item" id="btnReload" title="Reconectar todas"><i class="bi bi-arrow-repeat"></i><span class="d-none d-sm-inline">Reconectar</span></button>
      <button class="item" id="btnFull" title="Tela cheia"><i class="bi bi-arrows-fullscreen"></i><span class="d-none d-sm-inline">Tela cheia</span></button>
    </div>
    <div class="text-end text-white py-2 d-none d-md-block">
      <div class="clock" id="clock">--:--:--</div>
      <small id="date">--</small>
    </div>
  </div>
</nav>

<main class="container-xxl py-4">
  <div class="row g-4" id="grid">
    <?php $i = 0; foreach ($cameras as $id => $c): $i++; ?>
    <div class="col-12 col-lg-6 cam-col <?= $i === 1 ? 'is-main' : 'is-side' ?>">
      <div class="cam-card" id="card-<?= htmlspecialchars($id) ?>" data-cam="<?= htmlspecialchars($id) ?>">
        <div class="cam-head">
          <div class="me-auto">
            <p class="cam-name"><i class="bi bi-camera-reels me-2"></i><?= htmlspecialchars($c['titulo']) ?></p>
            <div class="cam-sub"><?= htmlspecialchars($c['local']) ?></div>
          </div>
          <span class="badge-live st-wait" data-role="status"><span class="dot"></span><span data-role="status-txt">CONECTANDO</span></span>
        </div>

        <div class="cam-view">
          <video autoplay muted playsinline></video>
          <div class="scan"></div>

          <div class="overlay" data-role="overlay">
            <div class="spinner-border" role="status"></div>
            <div data-role="msg">Conectando à câmera…</div>
          </div>

          <div class="cam-foot">
            <span class="stats me-auto" data-role="stats">—</span>
            <button class="tool" data-act="mode" title="Alternar WebRTC / HLS"><i class="bi bi-arrow-left-right"></i></button>
            <button class="tool" data-act="mute" title="Som"><i class="bi bi-volume-mute"></i></button>
            <button class="tool" data-act="snap" title="Capturar imagem"><i class="bi bi-camera"></i></button>
            <button class="tool" data-act="pip" title="Picture-in-Picture"><i class="bi bi-pip"></i></button>
            <button class="tool" data-act="full" title="Tela cheia"><i class="bi bi-fullscreen"></i></button>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</main>

<footer class="foot-pm mt-4">
  <div class="bar"></div>
  <div class="container-xxl py-3 text-center">
    Prefeitura de Montes Claros — Cidade Inteligente e Inclusiva • Acesso restrito a pessoal autorizado
  </div>
</footer>

<div class="toast-container position-fixed bottom-0 end-0 p-3"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/hls.js@1.5.17/dist/hls.min.js"></script>
<script>
(() => {
  const WHEP = id => `whep.php?cam=${encodeURIComponent(id)}`;

  /* ---------- relógio ---------- */
  const clock = document.getElementById('clock'), dateEl = document.getElementById('date');
  const tick = () => {
    const d = new Date();
    clock.textContent = d.toLocaleTimeString('pt-BR');
    dateEl.textContent = d.toLocaleDateString('pt-BR', {weekday:'long', day:'2-digit', month:'long', year:'numeric'});
  };
  tick(); setInterval(tick, 1000);

  /* ---------- toast ---------- */
  function toast(msg, icon='bi-info-circle') {
    const wrap = document.querySelector('.toast-container');
    const el = document.createElement('div');
    el.className = 'toast align-items-center text-white border-0 toast-pm';
    el.innerHTML = `<div class="d-flex"><div class="toast-body"><i class="bi ${icon} me-2"></i>${msg}</div>
      <button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
    wrap.appendChild(el);
    const t = new bootstrap.Toast(el, {delay: 2800}); t.show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
  }

  /* ---------- player: WebRTC (principal) com reserva HLS ---------- */
  const HLS_URL = (id, p='index.m3u8') => `hls.php?cam=${encodeURIComponent(id)}&p=${encodeURIComponent(p)}`;
  const FORCED = new URLSearchParams(location.search).get('modo');   // ?modo=hls ou ?modo=webrtc
  const WEBRTC_FAILS_BEFORE_HLS = 2;
  const HLS_FAILS_BEFORE_WEBRTC = 3;

  class CamPlayer {
    constructor(card) {
      this.card = card; this.id = card.dataset.cam;
      this.video = card.querySelector('video');
      this.overlay = card.querySelector('[data-role=overlay]');
      this.msg = card.querySelector('[data-role=msg]');
      this.stBadge = card.querySelector('[data-role=status]');
      this.stTxt = card.querySelector('[data-role=status-txt]');
      this.stats = card.querySelector('[data-role=stats]');
      this.pc = null; this.hls = null; this.retry = null; this.statTimer = null;
      this.pref = FORCED === 'hls' || FORCED === 'webrtc' ? FORCED : 'auto';   // auto | webrtc | hls
      this.mode = (this.pref === 'hls' || !window.RTCPeerConnection) ? 'hls' : 'webrtc';
      this.fails = 0;
      this.bindTools();
      this.start();
    }
    setStatus(kind, txt) { this.stBadge.className = 'badge-live st-' + kind; this.stTxt.textContent = txt; }
    start() { this.stop(true); this.mode === 'hls' ? this.startHls() : this.startWebrtc(); }

    /* ---- WebRTC / WHEP ---- */
    async startWebrtc() {
      this.setStatus('wait', 'CONECTANDO');
      this.msg.textContent = 'Conectando à câmera (WebRTC)…';
      this.overlay.classList.remove('hide');
      try {
        const pc = this.pc = new RTCPeerConnection({iceServers: []});
        pc.addTransceiver('video', {direction: 'recvonly'});
        pc.addTransceiver('audio', {direction: 'recvonly'});
        pc.ontrack = ev => { if (this.video.srcObject !== ev.streams[0]) this.video.srcObject = ev.streams[0]; };
        pc.onconnectionstatechange = () => {
          if (['failed','disconnected','closed'].includes(pc.connectionState)) this.fail('Conexão perdida');
        };
        const offer = await pc.createOffer();
        await pc.setLocalDescription(offer);
        await new Promise(res => {
          if (pc.iceGatheringState === 'complete') return res();
          const t = setTimeout(res, 2000);
          pc.addEventListener('icegatheringstatechange', () => {
            if (pc.iceGatheringState === 'complete') { clearTimeout(t); res(); }
          });
        });
        const r = await fetch(WHEP(this.id), {
          method: 'POST', headers: {'Content-Type': 'application/sdp'}, body: pc.localDescription.sdp
        });
        if (!r.ok) throw new Error(r.status === 404 ? 'Câmera offline' : `Erro ${r.status}`);
        let ans = await r.text();
        const at = ans.indexOf('v=');                       // ignora lixo antes do SDP (BOM, avisos)
        if (at < 0) throw new Error('Resposta inválida de whep.php: ' + ans.slice(0, 90).replace(/\s+/g, ' '));
        await pc.setRemoteDescription({type: 'answer', sdp: ans.slice(at)});
        this.video.onplaying = () => this.live('AO VIVO');
        this.video.play().catch(() => {});
        // se em 8s não chegar vídeo, trata como falha (ex.: UDP 8189 bloqueado)
        this.watchdog = setTimeout(() => { if (this.video.paused || !this.video.videoWidth) this.fail('Sem vídeo (WebRTC)'); }, 8000);
      } catch (e) { this.fail(e.message || 'Falha ao conectar'); }
    }

    /* ---- HLS (reserva) ---- */
    startHls() {
      this.setStatus('wait', 'CONECTANDO HLS');
      this.msg.textContent = 'Conectando à câmera (HLS)…';
      this.overlay.classList.remove('hide');
      const url = HLS_URL(this.id);
      this.video.onplaying = () => this.live('AO VIVO · HLS');
      if (window.Hls && Hls.isSupported()) {
        const h = this.hls = new Hls({
          lowLatencyMode: false, liveSyncDurationCount: 3, liveMaxLatencyDurationCount: 6,
          maxLiveSyncPlaybackRate: 1.5, manifestLoadingMaxRetry: 1, levelLoadingMaxRetry: 2, enableWorker: true
        });
        h.on(Hls.Events.ERROR, (_, d) => { if (d.fatal) this.fail('Falha no HLS (' + d.details + ')'); });
        h.loadSource(url); h.attachMedia(this.video);
        h.on(Hls.Events.MANIFEST_PARSED, () => this.video.play().catch(() => {}));
      } else if (this.video.canPlayType('application/vnd.apple.mpegurl')) {   // Safari / iOS
        this.video.src = url;
        this.video.onerror = () => this.fail('Falha no HLS');
        this.video.play().catch(() => {});
      } else this.fail('Navegador sem suporte a HLS');
    }

    live(txt) {
      this.fails = 0; clearTimeout(this.watchdog);
      this.overlay.classList.add('hide'); this.setStatus('live', txt);
      this.watchStats();
    }

    fail(reason) {
      if (this.retry) return;
      this.stop(true);
      this.fails++;
      // decisão de modo (somente em "auto")
      if (this.pref === 'auto') {
        if (this.mode === 'webrtc' && this.fails >= WEBRTC_FAILS_BEFORE_HLS) {
          this.mode = 'hls'; this.fails = 0; toast(`${this.id}: usando modo reserva HLS`, 'bi-life-preserver');
          return this.start();
        }
        if (this.mode === 'hls' && this.fails >= HLS_FAILS_BEFORE_WEBRTC && window.RTCPeerConnection) {
          this.mode = 'webrtc'; this.fails = 0;
        }
      }
      const wait = Math.min(2 + this.fails * 2, 15);
      this.setStatus('off', 'OFFLINE');
      this.overlay.classList.remove('hide');
      this.msg.innerHTML = `<i class="bi bi-wifi-off fs-3 d-block"></i>${reason}<br><small class="opacity-75">Nova tentativa em ${wait}s…</small>`;
      this.retry = setTimeout(() => { this.retry = null; this.start(); }, wait * 1000);
    }

    stop(keepRetry) {
      if (!keepRetry && this.retry) { clearTimeout(this.retry); this.retry = null; }
      clearTimeout(this.watchdog); clearInterval(this.statTimer);
      if (this.pc) { this.pc.onconnectionstatechange = null; this.pc.close(); this.pc = null; }
      if (this.hls) { this.hls.destroy(); this.hls = null; }
      this.video.onerror = null;
      this.video.srcObject = null; this.video.removeAttribute('src'); this.video.load();
    }

    watchStats() {
      clearInterval(this.statTimer);
      let lastBytes = 0, lastT = 0;
      this.statTimer = setInterval(async () => {
        const res = this.video.videoWidth ? `${this.video.videoWidth}×${this.video.videoHeight}` : '—';
        if (this.mode === 'hls') {
          const lat = this.hls && this.hls.latency ? ` • atraso ${this.hls.latency.toFixed(1)}s` : '';
          const q = this.video.getVideoPlaybackQuality?.();
          this.stats.textContent = `${res} • HLS${lat}${q ? ` • ${q.droppedVideoFrames} perdidos` : ''}`;
          return;
        }
        if (!this.pc) return;
        const rep = await this.pc.getStats();
        rep.forEach(s => {
          if (s.type === 'inbound-rtp' && s.kind === 'video') {
            const kbps = lastT ? Math.round((s.bytesReceived - lastBytes) * 8 / (s.timestamp - lastT)) : 0;
            lastBytes = s.bytesReceived; lastT = s.timestamp;
            this.stats.textContent = `${res} • ${Math.round(s.framesPerSecond || 0)} fps • ${kbps} kbps • WebRTC`;
          }
        });
      }, 1000);
    }

    switchMode() {                       // alternância manual (fixa o modo escolhido)
      this.mode = this.mode === 'hls' ? 'webrtc' : 'hls';
      this.pref = this.mode; this.fails = 0; this.stop();
      toast(`${this.id}: modo ${this.mode === 'hls' ? 'HLS' : 'WebRTC'}`, 'bi-arrow-left-right');
      this.start();
    }

    bindTools() {
      this.card.querySelectorAll('[data-act]').forEach(b => b.addEventListener('click', () => {
        const act = b.dataset.act;
        if (act === 'mode') this.switchMode();
        else if (act === 'mute') {
          this.video.muted = !this.video.muted;
          b.innerHTML = `<i class="bi ${this.video.muted ? 'bi-volume-mute' : 'bi-volume-up'}"></i>`;
        } else if (act === 'full') {
          document.fullscreenElement ? document.exitFullscreen() : this.card.requestFullscreen();
        } else if (act === 'pip') {
          document.pictureInPictureElement ? document.exitPictureInPicture()
            : this.video.requestPictureInPicture?.().catch(() => toast('PiP indisponível', 'bi-exclamation-triangle'));
        } else if (act === 'snap') this.snapshot();
      }));
      this.video.addEventListener('dblclick', () => this.card.querySelector('[data-act=full]').click());
    }
    snapshot() {
      if (!this.video.videoWidth) return toast('Aguarde o vídeo iniciar', 'bi-hourglass-split');
      const c = document.createElement('canvas');
      c.width = this.video.videoWidth; c.height = this.video.videoHeight;
      const g = c.getContext('2d'); g.drawImage(this.video, 0, 0);
      g.font = `${Math.round(c.height/36)}px sans-serif`; g.fillStyle = 'rgba(255,255,255,.9)';
      g.shadowColor = '#000'; g.shadowBlur = 4;
      g.fillText(`${this.id.toUpperCase()}  ${new Date().toLocaleString('pt-BR')}`, 16, c.height - 16);
      const a = document.createElement('a');
      a.download = `${this.id}_${new Date().toISOString().replace(/[:.]/g, '-')}.png`;
      a.href = c.toDataURL('image/png'); a.click();
      toast('Imagem salva', 'bi-check-circle');
    }
  }

  const players = [...document.querySelectorAll('.cam-card')].map(c => new CamPlayer(c));

  /* ---------- controles globais ---------- */
  document.getElementById('btnReload').onclick = () => { players.forEach(p => { p.pref = FORCED === 'hls' || FORCED === 'webrtc' ? FORCED : 'auto'; p.mode = (p.pref === 'hls' || !window.RTCPeerConnection) ? 'hls' : 'webrtc'; p.fails = 0; p.stop(); p.start(); }); toast('Reconectando câmeras…', 'bi-arrow-repeat'); };
  document.getElementById('btnFull').onclick = () => document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen();
  const grid = document.getElementById('grid'), btnL = document.getElementById('btnLayout');
  btnL.onclick = () => { grid.classList.toggle('focus-mode'); btnL.classList.toggle('active'); };

  /* pausa o consumo quando a aba fica oculta; retoma ao voltar */
  document.addEventListener('visibilitychange', () => {
    players.forEach(p => document.hidden ? p.stop() : p.start());
  });
  window.addEventListener('beforeunload', () => players.forEach(p => p.stop()));
})();
</script>
</body>
</html>
