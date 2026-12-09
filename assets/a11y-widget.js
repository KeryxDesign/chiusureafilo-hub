(function(){
  if (document.getElementById('a11y-toggle-btn')) return;

  var KEY = 'caf_a11y_prefs_v1';
  var prefs = { scale: 1, contrast: false, links: false, motion: false };
  try {
    var saved = JSON.parse(localStorage.getItem(KEY) || '{}');
    if (saved && typeof saved === 'object') {
      prefs.scale = [1, 1.15, 1.3].indexOf(saved.scale) >= 0 ? saved.scale : 1;
      prefs.contrast = !!saved.contrast;
      prefs.links = !!saved.links;
      prefs.motion = !!saved.motion;
    }
  } catch (e) {}

  var style = document.createElement('style');
  style.textContent =
    '.a11y-fab{position:fixed;left:max(16px,env(safe-area-inset-left,0px));bottom:max(16px,env(safe-area-inset-bottom,0px));z-index:90;width:48px;height:48px;border-radius:999px;border:2px solid #FAFAF7;background:#2F6B4A;color:#FAFAF7;display:grid;place-items:center;cursor:pointer;box-shadow:0 6px 20px rgba(0,0,0,.22);transition:transform .18s,background .18s}' +
    '.a11y-fab:hover{background:#235238;transform:translateY(-1px)}' +
    '.a11y-fab:focus-visible{outline:3px solid #B84B24;outline-offset:3px}' +
    '.a11y-panel{position:fixed;left:max(16px,env(safe-area-inset-left,0px));bottom:max(74px,calc(env(safe-area-inset-bottom,0px) + 74px));z-index:91;width:min(320px,calc(100vw - 32px));background:#FAFAF7;color:#373A36;border:1px solid #373A36;border-top:3px solid #2F6B4A;border-radius:4px;padding:18px;box-shadow:0 16px 40px rgba(0,0,0,.24);font-family:var(--font,system-ui,sans-serif);font-size:15px;line-height:1.4;display:none}' +
    '.a11y-panel.open{display:block}' +
    '.a11y-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid #E6E6E3}' +
    '.a11y-head b{font-size:16px;font-weight:600;color:#232622}' +
    '.a11y-close{min-width:44px;min-height:44px;margin:-10px -10px -10px 0;background:none;border:0;color:#373A36;font-size:22px;cursor:pointer;display:grid;place-items:center}' +
    '.a11y-list{display:grid;gap:10px}' +
    '.a11y-row{display:flex;align-items:center;justify-content:space-between;gap:10px;min-height:44px;padding:8px 12px;background:#F4F3EE;border:1px solid #E6E6E3;border-radius:2px;cursor:pointer;font:inherit;font-size:14.5px;font-weight:500;color:#373A36;text-align:left;width:100%}' +
    '.a11y-row[aria-pressed="true"]{background:#EEF3F0;border-color:#2F6B4A;color:#235238;font-weight:600}' +
    '.a11y-pill{font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:3px 8px;border-radius:2px;background:#E6E6E3;color:#373A36}' +
    '.a11y-row[aria-pressed="true"] .a11y-pill{background:#2F6B4A;color:#FAFAF7}' +
    '.a11y-reset{margin-top:6px;min-height:44px;width:100%;background:transparent;border:1px solid #373A36;border-radius:2px;font:inherit;font-size:14px;font-weight:500;color:#373A36;cursor:pointer}' +
    'html.a11y-scale-115{font-size:115%}' +
    'html.a11y-scale-115 body{font-size:19.5px}' +
    'html.a11y-scale-130{font-size:130%}' +
    'html.a11y-scale-130 body{font-size:22px}' +
    'html.a11y-contrast body,html.a11y-contrast .bone,html.a11y-contrast .mint,html.a11y-contrast .top,html.a11y-contrast .sol-card,html.a11y-contrast .card-box,html.a11y-contrast .qcard,html.a11y-contrast .chan-card,html.a11y-contrast .form-box{background:#FFFFFF!important;color:#000000!important;border-color:#000000!important}' +
    'html.a11y-contrast .muted,html.a11y-contrast .cap,html.a11y-contrast .sol-desc,html.a11y-contrast .card-box p{color:#111111!important}' +
    'html.a11y-contrast .dark,html.a11y-contrast .ft,html.a11y-contrast .kpi-card{background:#000000!important;color:#FFFFFF!important}' +
    'html.a11y-contrast .btn:not(.ghost):not(.light){background:#000000!important;color:#FFFFFF!important;border-color:#000000!important}' +
    'html.a11y-contrast mark{background:#FFE600!important;color:#000000!important}' +
    'html.a11y-links a{text-decoration:underline!important;text-underline-offset:4px!important;text-decoration-thickness:2px!important}' +
    'html.a11y-motion *,html.a11y-motion *::before,html.a11y-motion *::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important}';
  document.head.appendChild(style);

  var btn = document.createElement('button');
  btn.id = 'a11y-toggle-btn';
  btn.type = 'button';
  btn.className = 'a11y-fab';
  btn.setAttribute('aria-label', 'Opzioni di accessibilità');
  btn.setAttribute('aria-expanded', 'false');
  btn.setAttribute('aria-controls', 'a11y-panel');
  btn.innerHTML = '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="4.5" r="2"/><path d="M4.5 9.5h15"/><path d="M12 9.5v5.5"/><path d="M12 15l-3.5 5.5"/><path d="M12 15l3.5 5.5"/></svg>';

  var panel = document.createElement('div');
  panel.id = 'a11y-panel';
  panel.className = 'a11y-panel';
  panel.setAttribute('role', 'dialog');
  panel.setAttribute('aria-label', 'Strumenti di accessibilità');
  panel.innerHTML =
    '<div class="a11y-head"><b>Accessibilità</b><button type="button" class="a11y-close" aria-label="Chiudi pannello accessibilità">&times;</button></div>' +
    '<div class="a11y-list">' +
      '<button type="button" class="a11y-row" data-a11y="scale" aria-pressed="false"><span>Dimensione testo</span><span class="a11y-pill" data-val="scale">100%</span></button>' +
      '<button type="button" class="a11y-row" data-a11y="contrast" aria-pressed="false"><span>Alto contrasto</span><span class="a11y-pill" data-val="contrast">OFF</span></button>' +
      '<button type="button" class="a11y-row" data-a11y="links" aria-pressed="false"><span>Evidenzia link</span><span class="a11y-pill" data-val="links">OFF</span></button>' +
      '<button type="button" class="a11y-row" data-a11y="motion" aria-pressed="false"><span>Ferma animazioni</span><span class="a11y-pill" data-val="motion">OFF</span></button>' +
    '</div>' +
    '<button type="button" class="a11y-reset" data-a11y="reset">Ripristina predefiniti</button>';

  document.body.appendChild(btn);
  document.body.appendChild(panel);

  function apply() {
    var r = document.documentElement;
    r.classList.remove('a11y-scale-115', 'a11y-scale-130');
    if (prefs.scale === 1.15) r.classList.add('a11y-scale-115');
    if (prefs.scale === 1.3) r.classList.add('a11y-scale-130');
    r.classList.toggle('a11y-contrast', prefs.contrast);
    r.classList.toggle('a11y-links', prefs.links);
    r.classList.toggle('a11y-motion', prefs.motion);

    var bScale = panel.querySelector('[data-a11y="scale"]');
    bScale.setAttribute('aria-pressed', prefs.scale > 1 ? 'true' : 'false');
    panel.querySelector('[data-val="scale"]').textContent = Math.round(prefs.scale * 100) + '%';

    ['contrast', 'links', 'motion'].forEach(function(k){
      var el = panel.querySelector('[data-a11y="' + k + '"]');
      el.setAttribute('aria-pressed', prefs[k] ? 'true' : 'false');
      panel.querySelector('[data-val="' + k + '"]').textContent = prefs[k] ? 'ON' : 'OFF';
    });

    try { localStorage.setItem(KEY, JSON.stringify(prefs)); } catch (e) {}
  }

  function setOpen(open) {
    panel.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) panel.querySelector('[data-a11y="scale"]').focus();
  }

  btn.addEventListener('click', function(){ setOpen(!panel.classList.contains('open')); });
  panel.querySelector('.a11y-close').addEventListener('click', function(){ setOpen(false); btn.focus(); });
  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape' && panel.classList.contains('open')) { setOpen(false); btn.focus(); }
  });

  panel.addEventListener('click', function(e){
    var t = e.target.closest('[data-a11y]');
    if (!t) return;
    var act = t.getAttribute('data-a11y');
    if (act === 'scale') prefs.scale = prefs.scale === 1 ? 1.15 : (prefs.scale === 1.15 ? 1.3 : 1);
    else if (act === 'contrast') prefs.contrast = !prefs.contrast;
    else if (act === 'links') prefs.links = !prefs.links;
    else if (act === 'motion') prefs.motion = !prefs.motion;
    else if (act === 'reset') prefs = { scale: 1, contrast: false, links: false, motion: false };
    apply();
  });

  apply();

  // Preview-only Version A / B quick switcher (bottom-right)
  var host = location.hostname || '';
  if (host.indexOf('github.io') >= 0 || host === '127.0.0.1' || host === 'localhost') {
    var path = location.pathname || '/';
    var isIntegrale = path.indexOf('/v-integrale/') >= 0;
    var basePrefix = path.indexOf('/chiusureafilo-hub/') >= 0 ? '/chiusureafilo-hub/' : '/';
    var rel = path.replace(basePrefix, '').replace(/^v-integrale\//, '');
    // Pages that have both versions: Home ('', 'index.html'), cosa-risolvi/, contatti/
    var hasMirror = (rel === '' || rel === 'index.html' || rel.indexOf('cosa-risolvi') === 0 || rel.indexOf('contatti') === 0 || rel.indexOf('a-filo-lab') === 0);
    var urlA = basePrefix + (hasMirror ? rel : '');
    var urlB = basePrefix + 'v-integrale/' + (hasMirror ? rel : '');

    var abStyle = document.createElement('style');
    abStyle.textContent =
      '.ab-switch{position:fixed;right:max(16px,env(safe-area-inset-right,0px));bottom:max(16px,env(safe-area-inset-bottom,0px));z-index:90;display:inline-flex;align-items:center;gap:4px;padding:4px;background:#373A36;border:2px solid #FAFAF7;border-radius:999px;box-shadow:0 6px 20px rgba(0,0,0,.24);font-family:var(--font,system-ui,sans-serif)}' +
      '.ab-switch a{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:0 12px;border-radius:999px;font-size:13px;font-weight:600;letter-spacing:.01em;text-decoration:none;color:rgba(250,250,247,.82);transition:background .18s,color .18s;white-space:nowrap}' +
      '.ab-switch a:hover{color:#FAFAF7}' +
      '.ab-switch a[aria-current="page"]{background:#2F6B4A;color:#FAFAF7}' +
      '.ab-switch a:focus-visible{outline:2px solid #79B893;outline-offset:2px}';
    document.head.appendChild(abStyle);

    var nav = document.createElement('nav');
    nav.className = 'ab-switch';
    nav.setAttribute('aria-label', 'Confronta versione sito');
    nav.innerHTML =
      '<a href="' + urlA + '" data-ab-link="A"' + (!isIntegrale ? ' aria-current="page"' : '') + '>A · Sintetica</a>' +
      '<a href="' + urlB + '" data-ab-link="B"' + (isIntegrale ? ' aria-current="page"' : '') + '>B · Integrale</a>';
    document.body.appendChild(nav);

    var SCROLL_KEY = 'caf_ab_scroll_v1';

    // Save current section index + offset inside section before switching
    nav.addEventListener('click', function(e){
      var a = e.target.closest('a[data-ab-link]');
      if (!a || a.getAttribute('aria-current') === 'page') return;
      try {
        var secs = Array.prototype.slice.call(document.querySelectorAll('main section, footer.ft'));
        var y = window.scrollY || 0;
        var bestIdx = 0, bestOff = 0;
        for (var i = 0; i < secs.length; i++) {
          var rect = secs[i].getBoundingClientRect();
          var topAbs = rect.top + y;
          if (topAbs <= y + 90) {
            bestIdx = i;
            bestOff = Math.max(0, y - topAbs);
          } else {
            break;
          }
        }
        var h = secs[bestIdx] ? Math.max(1, secs[bestIdx].offsetHeight) : 1;
        sessionStorage.setItem(SCROLL_KEY, JSON.stringify({
          idx: bestIdx,
          ratio: Math.min(0.95, bestOff / h),
          ts: Date.now()
        }));
      } catch (err) {}
    });

    // Restore exact section immediately after switch
    try {
      var raw = sessionStorage.getItem(SCROLL_KEY);
      if (raw) {
        sessionStorage.removeItem(SCROLL_KEY);
        var st = JSON.parse(raw);
        if (st && (Date.now() - st.ts) < 15000) {
          var restore = function() {
            var secs = document.querySelectorAll('main section, footer.ft');
            var el = secs[st.idx];
            if (el) {
              var targetY = el.getBoundingClientRect().top + (window.scrollY || 0) + Math.round(el.offsetHeight * (st.ratio || 0));
              window.scrollTo({ top: Math.max(0, targetY), behavior: 'instant' });
            }
          };
          restore();
          requestAnimationFrame(restore);
          window.addEventListener('load', restore, { once: true });
        }
      }
    } catch (err) {}
  }

  // Universal tap-to-zoom lightbox (event delegation + figure click support)
  var lbStyle = document.createElement('style');
  lbStyle.textContent =
    'main img:not(.no-zoom){cursor:zoom-in}' +
    'main figure.err,main .tri figure,main .cat .frame,main .sol-card figure,main .media-full,main .gallery-strip figure,main .gallery-3 figure{cursor:zoom-in}' +
    '.caf-lb{position:fixed;inset:0;z-index:200;background:rgba(20,22,20,.95);display:none;flex-direction:column;align-items:center;justify-content:center;padding:20px;gap:14px}' +
    '.caf-lb.open{display:flex}' +
    '.caf-lb img{max-width:96vw;max-height:82vh;object-fit:contain;border-radius:2px;box-shadow:0 20px 60px rgba(0,0,0,.55)}' +
    '.caf-lb p{color:rgba(250,250,247,.9);font-family:var(--font,system-ui,sans-serif);font-size:15px;line-height:1.45;text-align:center;max-width:640px;margin:0}' +
    '.caf-lb-close{position:fixed;top:max(14px,env(safe-area-inset-top,0px));right:max(14px,env(safe-area-inset-right,0px));width:48px;height:48px;border-radius:999px;border:1px solid rgba(250,250,247,.4);background:rgba(55,58,54,.9);color:#FAFAF7;font-size:28px;line-height:1;cursor:pointer;display:grid;place-items:center}';
  document.head.appendChild(lbStyle);

  var lb = document.createElement('div');
  lb.className = 'caf-lb';
  lb.setAttribute('role', 'dialog');
  lb.setAttribute('aria-modal', 'true');
  lb.setAttribute('aria-label', 'Immagine ingrandita');
  lb.innerHTML = '<button type="button" class="caf-lb-close" aria-label="Chiudi immagine">&times;</button><img alt=""><p></p>';
  document.body.appendChild(lb);

  var lbImg = lb.querySelector('img');
  var lbCap = lb.querySelector('p');
  var lbClose = lb.querySelector('.caf-lb-close');

  function closeLb() { lb.classList.remove('open'); }
  function openLb(src, alt) {
    if (!src) return;
    lbImg.src = src;
    lbImg.alt = alt || '';
    lbCap.textContent = alt || '';
    lbCap.style.display = alt ? 'block' : 'none';
    lb.classList.add('open');
    lbClose.focus();
  }

  lbClose.addEventListener('click', closeLb);
  lb.addEventListener('click', function(e){ if (e.target === lb) closeLb(); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && lb.classList.contains('open')) closeLb(); });

  document.addEventListener('click', function(e){
    if (lb.classList.contains('open')) return;
    var el = e.target;
    if (!el || !el.closest || !el.closest('main')) return;
    if (el.closest('a') || el.closest('button.zoom') || el.closest('.logos') || el.closest('.caf-lb')) return;
    var img = el.tagName === 'IMG' ? el : (el.closest('figure') ? el.closest('figure').querySelector('img') : null);
    if (!img || img.closest('a') || img.closest('button.zoom') || img.closest('.logos')) return;
    var rect = img.getBoundingClientRect();
    if (rect.width < 80 && rect.height < 80) return;
    var src = img.currentSrc || img.getAttribute('src') || img.getAttribute('data-src');
    var cap = img.getAttribute('alt') || (img.closest('figure') && img.closest('figure').querySelector('figcaption') ? img.closest('figure').querySelector('figcaption').textContent.trim() : '');
    if (src) {
      e.preventDefault();
      openLb(src, cap);
    }
  });
})();
