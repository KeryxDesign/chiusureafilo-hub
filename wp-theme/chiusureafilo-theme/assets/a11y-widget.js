(function(){
  if (window.__cafHubUiInit) return;
  window.__cafHubUiInit = true;

  var style = document.createElement('style');
  style.textContent =
    /* Discreet fixed WhatsApp button (bottom-right, simple wa.me link, zero external chat scripts) */
    '.wa-fab{position:fixed;right:max(14px,env(safe-area-inset-right,0px));bottom:max(14px,env(safe-area-inset-bottom,0px));z-index:90;width:48px;height:48px;border-radius:999px;border:2px solid #FAFAF7;background:#25D366;color:#FFFFFF;display:grid;place-items:center;text-decoration:none;box-shadow:0 6px 18px rgba(0,0,0,.22);transition:transform .18s,background .18s}' +
    '.wa-fab:hover{background:#1EBE5B;transform:translateY(-2px);color:#FFFFFF}' +
    '.wa-fab:focus-visible{outline:3px solid #2F6B4A;outline-offset:3px}' +
    '.wa-fab svg{width:24px;height:24px;fill:currentColor}' +
    '@media(max-width:759px){.ft{padding-bottom:64px}}' +
    /* Universal tap-to-zoom lightbox */
    'main img:not(.no-zoom):not(.sol-brand-logo){cursor:zoom-in}' +
    'main figure.err,main .tri figure,main .cat .frame,main .sol-card figure,main .media-full,main .gallery-strip figure,main .gallery-3 figure{cursor:zoom-in}' +
    '.caf-lb{position:fixed;inset:0;z-index:200;background:rgba(20,22,20,.95);display:none;flex-direction:column;align-items:center;justify-content:center;padding:20px;gap:14px}' +
    '.caf-lb.open{display:flex}' +
    '.caf-lb img{max-width:96vw;max-height:82vh;object-fit:contain;border-radius:2px;box-shadow:0 20px 60px rgba(0,0,0,.55)}' +
    '.caf-lb p{color:rgba(250,250,247,.9);font-family:var(--font,system-ui,sans-serif);font-size:15px;line-height:1.45;text-align:center;max-width:640px;margin:0}' +
    '.caf-lb-close{position:fixed;top:max(14px,env(safe-area-inset-top,0px));right:max(14px,env(safe-area-inset-right,0px));width:48px;height:48px;border-radius:999px;border:1px solid rgba(250,250,247,.4);background:rgba(55,58,54,.9);color:#FAFAF7;font-size:28px;line-height:1;cursor:pointer;display:grid;place-items:center}';
  document.head.appendChild(style);

  // WhatsApp fixed button (simple wa.me link + GA4 click event)
  var wa = document.createElement('a');
  wa.id = 'wa-fab-btn';
  wa.className = 'wa-fab';
  wa.href = 'https://wa.me/393755718600?text=Ciao%2C%20vi%20scrivo%20dal%20sito%20chiusureafilo.it';
  wa.target = '_blank';
  wa.rel = 'noopener';
  wa.setAttribute('aria-label', 'Scrivici su WhatsApp (+39 375 571 8600)');
  wa.setAttribute('title', 'Scrivici su WhatsApp');
  wa.setAttribute('data-ga-event', 'whatsapp_click');
  wa.innerHTML = '<svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16.01 3.2c-7.07 0-12.8 5.73-12.8 12.8 0 2.26.59 4.46 1.71 6.4L3.1 28.8l6.58-1.73a12.75 12.75 0 0 0 6.33 1.68h.01c7.06 0 12.79-5.73 12.79-12.8 0-3.42-1.33-6.64-3.75-9.05a12.7 12.7 0 0 0-9.05-3.7zm0 23.38h-.01a10.6 10.6 0 0 1-5.4-1.48l-.39-.23-3.9 1.02 1.04-3.8-.25-.4a10.56 10.56 0 0 1-1.62-5.64c0-5.85 4.76-10.61 10.62-10.61 2.84 0 5.5 1.1 7.51 3.11a10.55 10.55 0 0 1 3.11 7.51c0 5.85-4.76 10.61-10.61 10.61zm5.82-7.95c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.89-1.78-2.21-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66s1.15 3.09 1.31 3.3c.16.21 2.26 3.45 5.47 4.84.76.33 1.36.53 1.82.68.77.24 1.46.21 2.01.13.61-.09 1.89-.77 2.15-1.52.27-.74.27-1.38.19-1.52-.08-.13-.29-.21-.61-.37z"/></svg>';
  wa.addEventListener('click', function(){
    if (typeof window.gtag === 'function') {
      window.gtag('event', 'whatsapp_click', { event_category: 'contact', event_label: location.pathname });
    }
    if (Array.isArray(window.dataLayer)) {
      window.dataLayer.push({ event: 'whatsapp_click', page_path: location.pathname });
    }
  });
  document.body.appendChild(wa);

  // Universal tap-to-zoom lightbox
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
    if (el.closest('a') || el.closest('button.zoom') || el.closest('.logos') || el.closest('.sol-brand') || el.closest('.caf-lb')) return;
    var img = el.tagName === 'IMG' ? el : (el.closest('figure') ? el.closest('figure').querySelector('img') : null);
    if (!img || img.classList.contains('no-zoom') || img.classList.contains('sol-brand-logo') || img.closest('a') || img.closest('button.zoom') || img.closest('.logos')) return;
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
