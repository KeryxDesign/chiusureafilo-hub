<?php
add_action('wp_head', function() { ?>
<style>

/* Layout: griglia svizzera a 12 colonne, fasce orizzontali su sezioni lunghe, palette Permaline + Instrument Sans titoli. */
:root{
  --paper:#FAFAF7; --bone:#EBE8DF; --charcoal:#373A36; --graphite:#595B5E; --mist:#E6E6E3; --accent:#2F6B4A; --cta:#B84B24; --cta-dark:#963B1B; --accent-light:#79B893; --accent-dark:#235238; --alert:#B3362B; --mint:#EBE8DF; --ease:cubic-bezier(.22,1,.36,1); --ease2:cubic-bezier(.16,1,.3,1); --wait:#ECEAE3; --wait-dark:#2C2F2B; --accent-wash:#E9EFEA; --on-dark-line:rgba(250,250,247,.18); --accent-tint:rgba(47,107,74,.04);
  --font:"Inter",ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
  --font-h:"Instrument Sans","Inter",ui-sans-serif,system-ui,-apple-system,sans-serif;
  --gap:32px; --head:64px; --measure:31rem;
  --sp-sec:clamp(64px,8vw,124px);
  color-scheme:light;
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth;-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility}
body{margin:0;background:var(--paper);color:var(--charcoal);font-family:var(--font);font-size:17px;line-height:1.6;font-weight:400}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);z-index:30;background:var(--paper)}
img{display:block;max-width:100%}
h1,h2,h3,h4,p,ol,ul,figure,blockquote{margin:0;padding:0}
ol,ul{list-style:none}
a{color:inherit}
:focus-visible{outline:2px solid var(--accent);outline-offset:3px}
.wrap{max-width:1280px;margin-inline:auto;padding-left:max(20px,env(safe-area-inset-left,0px));padding-right:max(20px,env(safe-area-inset-right,0px))}
@media(min-width:900px){.wrap{padding-left:max(48px,env(safe-area-inset-left,0px));padding-right:max(48px,env(safe-area-inset-right,0px))}}

/* tipografia */
h1,h2,h3,.brand b,.ft-brand b,.pq p{font-family:var(--font-h)}
h1{font-size:clamp(2.25rem,1.5rem + 3.4vw,4.15rem);line-height:1.04;letter-spacing:-.03em;font-weight:500;text-wrap:balance}
h1 sup{font-size:.42em;vertical-align:.48em;font-weight:400;margin-left:.03em;line-height:0}
h2{font-size:clamp(1.75rem,1.4rem + 1.5vw,2.5rem);line-height:1.12;letter-spacing:-.022em;font-weight:500;text-wrap:balance}
h3{font-size:1.25rem;line-height:1.25;letter-spacing:-.01em;font-weight:600}
.eyebrow{font-size:13px;letter-spacing:.06em;font-weight:600;color:var(--accent);margin-bottom:18px}
.lead{font-size:clamp(1.125rem,1.05rem + .4vw,1.3125rem);line-height:1.5;font-weight:400}
.muted{color:var(--graphite)}
.ic{flex:none;width:18px;height:18px;fill:none;stroke:var(--accent);stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
.hi{display:flex;align-items:flex-start;gap:10px}
.hi .ic{margin-top:3px}
.num .ic{margin-top:4px}
.dark .ic{stroke:var(--accent-light)}
mark{--mk:#F5E596;background:linear-gradient(to bottom,transparent 52%,var(--mk) 52%,var(--mk) 92%,transparent 92%) no-repeat left/100% 100%;color:inherit;padding:0 3px;border-radius:1px;-webkit-box-decoration-break:clone;box-decoration-break:clone}
p b{font-weight:600}
.muted b{color:var(--charcoal)}
.dark p b{color:var(--paper)}
.pq b{font-weight:500}
.cap{font-size:12px;line-height:1.4;letter-spacing:.04em;color:var(--graphite);margin-top:14px;padding-left:12px;border-left:1px solid var(--accent)}
.proto{font-size:12px;letter-spacing:.04em;color:var(--graphite);border:1px dashed var(--graphite);padding:14px 16px;border-radius:2px}

/* pulsanti: spigoli vivi 2px */
.btn{display:inline-flex;align-items:center;gap:12px;min-height:52px;padding:0 24px;border:1px solid var(--charcoal);border-radius:2px;background:var(--charcoal);color:var(--paper);font:inherit;font-size:15px;font-weight:500;letter-spacing:.01em;text-decoration:none;cursor:pointer;transition:background .2s,color .2s}
.btn::after{content:"→";font-weight:400;transition:transform .2s}
.btn:hover::after{transform:translateX(3px)}
.btn:not(.ghost):not(.light){background:var(--cta);border-color:var(--cta)}
.btn:not(.ghost):not(.light):hover{background:var(--cta-dark);border-color:var(--cta-dark);color:var(--paper)}
.btn:hover{background:var(--accent);border-color:var(--accent);color:var(--paper)}
.btn.ghost{background:transparent;color:var(--charcoal)}
.btn.ghost::after,.btn.light::after{color:var(--accent)}
.btn.ghost:hover::after{color:inherit}
.btn.light:hover::after{color:var(--accent-light)}
.btn.ghost:hover{background:var(--accent);border-color:var(--accent);color:var(--paper)}
.btn.light{background:var(--paper);color:var(--charcoal);border-color:var(--paper)}
.btn.light:hover{background:transparent;color:var(--paper)}
.tlink{font-size:15px;font-weight:500;text-decoration:none;border-bottom:1px solid var(--charcoal);padding-bottom:3px}
.tlink::after{content:" →";color:var(--accent)}
.tlink:hover{color:var(--accent);border-color:var(--accent)}

/* testata */
.top{position:sticky;top:env(safe-area-inset-top,0px);z-index:20;background:var(--paper);border-bottom:1px solid var(--mist)}
.top .wrap{display:flex;align-items:center;justify-content:space-between;gap:24px;min-height:var(--head)}
.brand{display:flex;align-items:baseline;gap:8px;text-decoration:none;white-space:nowrap}
.brand b{font-size:17px;font-weight:600;letter-spacing:-.01em}
.brand span{font-size:11px;color:var(--graphite);letter-spacing:.04em}
.nav ul{display:flex;align-items:center;gap:28px}
.nav a{font-size:14px;text-decoration:none;padding:8px 0}
.nav a:hover{color:var(--accent)}
.nav li:last-child a{background:var(--cta);color:var(--paper);padding:9px 16px;border-radius:2px;border-bottom:0;font-weight:500;transition:background .2s}
.nav li:last-child a:hover{background:var(--cta-dark);color:var(--paper)}
.menu-btn{display:none;background:none;border:1px solid var(--charcoal);border-radius:2px;font:inherit;font-size:13px;letter-spacing:.08em;text-transform:uppercase;padding:9px 14px;color:var(--charcoal);cursor:pointer}
@media(max-width:1080px){
  .menu-btn{display:block}
  .nav{position:absolute;left:0;right:0;top:100%;background:var(--paper);border-bottom:1px solid var(--mist)}
  .nav:not(.open){display:none}
  .nav ul{flex-direction:column;align-items:stretch;gap:0;padding:4px max(20px,env(safe-area-inset-right,0px)) 16px max(20px,env(safe-area-inset-left,0px))}
  .nav li+li{border-top:1px solid var(--mist)}
  .nav a{display:block;padding:14px 0;font-size:16px}
  .nav li:last-child a{background:none;color:var(--cta);padding:14px 0;border-radius:0;font-weight:600}
  .nav li:last-child a:hover{background:none;color:var(--cta-dark)}
}

/* hero */
.hero{padding-block:clamp(28px,4vw,52px) clamp(40px,5vw,64px)}
.hero-grid{display:grid;gap:28px var(--gap)}
.hero-copy{display:grid;gap:18px;max-width:38rem}
.hero-cta{display:flex;flex-wrap:wrap;align-items:center;gap:14px 20px;margin-top:6px}
@media(min-width:900px){
  .hero-grid{grid-template-columns:repeat(12,1fr);align-items:start}
  .hero-grid h1{grid-column:1/8}
  .hero-copy{grid-column:8/13}
}
.facts-wrap{margin-top:clamp(24px,4vw,48px)}
.facts-kpi{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
@media(min-width:760px){.facts-kpi{gap:20px}}
.kpi-card{background:var(--charcoal);color:var(--paper);padding:12px 10px 14px;border-radius:2px;display:grid;gap:6px;align-content:start}
.kpi-num{font-family:var(--font-h);font-size:clamp(1.35rem,3vw,2.65rem);line-height:1;font-weight:500;letter-spacing:-.03em;color:var(--paper);font-variant-numeric:tabular-nums}
.kpi-line{width:24px;height:2px;background:var(--accent-light);margin:2px 0}
.kpi-lbl{font-size:11px;line-height:1.3;color:rgba(250,250,247,.84)}
@media(min-width:760px){
  .kpi-card{padding:24px 24px 26px;gap:8px}
  .kpi-line{width:36px;margin:4px 0}
  .kpi-lbl{font-size:13.5px;line-height:1.4}
}
.facts{margin-top:16px;border-top:1px solid var(--mist);border-bottom:1px solid var(--mist);display:grid;font-size:12.5px;line-height:1.4;letter-spacing:.02em;color:var(--charcoal)}
.facts li{padding:12px 0;display:flex;align-items:center;gap:10px}
.facts svg{flex:none;width:16px;height:16px;fill:none;stroke:var(--accent);stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
.facts li+li{border-top:1px solid var(--mist)}
@media(min-width:640px){.facts{grid-template-columns:repeat(2,1fr);column-gap:var(--gap)}.facts li:nth-child(2){border-top:0}}
@media(min-width:1080px){
  .facts{grid-template-columns:repeat(4,1fr);column-gap:0}
  .facts li{padding:14px 16px;border-top:0!important;align-items:center;gap:10px}
  .facts li+li{border-left:1px solid var(--mist)}
  .facts li:first-child{padding-left:0}
}
.hero-photo{display:none;margin-top:clamp(24px,3vw,36px);width:100%}
.hero-photo img{width:100%;height:100%;object-fit:cover}
.hero-slider{margin-top:24px}
.hero-slider-track{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;-webkit-overflow-scrolling:touch;scrollbar-width:none;border-radius:2px}
.hero-slider-track::-webkit-scrollbar{display:none}
.hero-slider-track img{flex:0 0 100%;width:100%;height:auto;aspect-ratio:4/3;object-fit:cover;scroll-snap-align:start}
.hero-slider-dots{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:12px}
.hero-slider-dots button{width:8px;height:8px;padding:0;border:0;border-radius:50%;background:var(--mist);cursor:pointer;transition:background .2s,width .2s}
.hero-slider-dots button[aria-current="true"]{background:var(--accent);width:22px;border-radius:4px}
@media(min-width:760px){
  .hero-photo{display:block;aspect-ratio:16/9}
  .hero-slider{display:none}
}

/* sezioni dense 4/8 */
.sec{padding-block:var(--sp-sec);border-top:1px solid var(--mist)}
.bone{background:var(--bone)}
.mint{background:var(--mint)}
.mint .cap{color:var(--charcoal)}
.band{padding-block:clamp(40px,5vw,72px);border-top:1px solid var(--mist)}
.band .pq{border:0;padding-block:clamp(24px,3vw,40px) 0}
.prog{position:absolute;left:0;right:0;bottom:-1px;height:2px;background:var(--accent);transform:scaleX(0);transform-origin:left}
.split{display:grid;gap:36px var(--gap)}
.side h2+p{margin-top:20px}
body{counter-reset:sec}
.side-in::before,.dark-head::before{counter-increment:sec;content:counter(sec,decimal-leading-zero);display:block;width:56px;padding-top:12px;margin-bottom:20px;background:linear-gradient(currentColor,currentColor) no-repeat left top/100% 2px;transition:background-size .6s var(--ease) .15s;font-size:12px;font-weight:600;letter-spacing:.12em;color:var(--accent);font-variant-numeric:tabular-nums}
.main{display:grid;gap:28px;min-width:0}
.main>p,.main>.lead{max-width:var(--measure)}
@media(min-width:900px){
  .split{grid-template-columns:repeat(12,1fr)}
  .side{grid-column:1/5}
  .side-in{position:sticky;top:calc(var(--head) + env(safe-area-inset-top,0px) + 40px)}
  .main{grid-column:5/13}
}
.side.long h2{font-size:clamp(1.5rem,1.2rem + 1vw,2rem);line-height:1.18}
.full{margin-top:clamp(48px,6vw,88px)}

/* due schede affiancate, solo filetti */
.pair{display:grid;border-top:1px solid var(--mist);border-bottom:1px solid var(--mist)}
.pair>div{padding:28px 0;display:grid;gap:12px;align-content:start}
.pair>div+div{border-top:1px solid var(--mist)}
@media(min-width:700px){
  .pair{grid-template-columns:1fr 1fr}
  .pair>div{padding:32px 32px 36px 0}
  .pair>div+div{border-top:0;border-left:1px solid var(--mist);padding-left:32px;padding-right:0}
}

/* liste numerate */
.num{counter-reset:n;border-top:1px solid var(--mist)}
.bone .num,.bone .num li{border-color:var(--mist)}
.num li{counter-increment:n;display:grid;grid-template-columns:28px 30px 1fr;gap:0 8px;padding:22px 0;border-bottom:1px solid var(--mist)}
.num li::before{content:counter(n,decimal-leading-zero);font-size:12px;letter-spacing:.08em;color:var(--accent);font-weight:600;font-variant-numeric:tabular-nums;padding-top:5px}
.num li p{max-width:var(--measure)}
.num b{font-weight:600}
.bone .num,.bone .num li,.bone .pair{border-color:#E6E6E3}

/* foto errori */
.errs{display:grid;gap:28px var(--gap)}
@media(min-width:700px){.errs{grid-template-columns:repeat(3,1fr)}}
.err{position:relative}
.err img{width:100%;aspect-ratio:3/4;object-fit:cover;filter:grayscale(1) contrast(1.08)}
.err .tag{position:absolute;left:0;top:0;background:var(--alert);color:var(--paper);font-size:11px;font-weight:600;letter-spacing:.16em;padding:9px 12px 8px}

/* fasce orizzontali v11 (Perché succede, Non basta, Storia) */
.sec-head{display:grid;gap:14px;max-width:48rem;margin-bottom:clamp(32px,4vw,52px)}
.sec-head::before{counter-increment:sec;content:counter(sec,decimal-leading-zero);display:block;width:56px;padding-top:12px;margin-bottom:6px;background:linear-gradient(currentColor,currentColor) no-repeat left top/100% 2px;transition:background-size .6s var(--ease) .15s;font-size:12px;font-weight:600;letter-spacing:.12em;color:var(--accent);font-variant-numeric:tabular-nums}
.dark .sec-head::before{color:var(--accent-light)}
.js-reveal .sec-head:not(.in)::before{background-size:0 2px}
.cards-3,.cards-4{display:grid;gap:20px}
@media(min-width:820px){.cards-3{grid-template-columns:repeat(3,minmax(0,1fr))}}
.cards-4{grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
@media(max-width:560px){.cards-4{grid-template-columns:1fr;gap:12px}.hcard{padding:18px 20px}}
@media(min-width:960px){.cards-4{grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}}
.hcard{min-width:0;background:var(--paper);border:1px solid var(--mist);border-top:2px solid var(--accent);border-radius:2px;padding:24px;display:grid;gap:12px;align-content:start}
.hcard-num{font-size:11px;font-weight:600;letter-spacing:.1em;color:var(--accent);font-variant-numeric:tabular-nums}
.hcard-top{display:flex;align-items:center;justify-content:space-between;gap:10px}
.hcard p{font-size:15.5px;line-height:1.58}
.sec-foot-band{margin-top:clamp(28px,3.5vw,44px);padding-top:28px;border-top:1px solid var(--mist);display:grid;gap:14px;max-width:52rem}
.story-cols{display:grid;gap:32px var(--gap);align-items:stretch}
@media(min-width:860px){.story-cols{grid-template-columns:5fr 7fr;gap:48px}}
.story-cols .ph{height:100%;display:flex;flex-direction:column}
.story-cols .frame{flex:1;min-height:360px}
.story-cols .frame img{width:100%;height:100%;object-fit:cover}
.story-body{display:grid;gap:22px;align-content:center}
.story-body p{max-width:34rem}
.dark-link{display:inline-flex;align-items:center;gap:8px;justify-self:start;font-size:15px;font-weight:500;color:var(--paper);text-decoration:none;border-bottom:1px solid var(--accent-light);padding-bottom:3px;margin-top:4px}
.dark-link::after{content:" →";color:var(--accent-light);transition:transform .2s}
.dark-link:hover{color:var(--accent-light)}
.dark-link:hover::after{transform:translateX(3px)}

/* fascia scura */
.dark{background:var(--charcoal);color:var(--paper)}
.dark .eyebrow,.dark .side-in::before{color:var(--accent-light)}
.dark .cap{color:rgba(250,250,247,.74);border-color:var(--accent-light)}
.dark mark{background:rgba(121,184,147,.16);border-bottom:2px solid var(--accent-light);color:var(--paper);padding:0 .16em}
.dark :focus-visible{outline-color:var(--accent-light)}
.dark-head{display:grid;gap:16px;max-width:44rem;margin-bottom:clamp(40px,5vw,72px)}
.dark-head p{color:var(--mist)}
.tri{display:grid;gap:48px var(--gap)}
@media(min-width:820px){.tri{grid-template-columns:repeat(3,1fr)}}
.tri figure img{width:100%;aspect-ratio:4/5;object-fit:cover}
.tri .txt{display:grid;gap:10px;padding-top:20px;margin-top:20px;border-top:1px solid var(--accent-light)}
.dark-head::before{border-color:var(--accent-light);color:var(--accent-light);margin-bottom:8px}
.tri .txt p{color:var(--mist);font-size:16px}
.dark .cta{margin-top:clamp(40px,5vw,64px)}
.dark{border-top:0}
/* sezione finale Charcoal con 3 schede chiare e CTA terracotta */
.final-cta .pq{border-color:var(--on-dark-line)}
.final-cta .pq::before{background:var(--accent-light)}
.final-cta .who{border:0;gap:24px;margin-top:clamp(32px,4vw,48px)}
.final-cta .who>div{background:var(--paper);color:var(--charcoal);border:1px solid rgba(250,250,247,.16);border-radius:2px;padding:32px 28px 34px}
.final-cta .who>div+div{border-left:1px solid rgba(250,250,247,.16);border-top:1px solid rgba(250,250,247,.16)}
.final-cta .who .ic{stroke:var(--accent)}
.final-cta .who p{color:var(--charcoal)}
.final-cta .who .btn{background:var(--cta);border-color:var(--cta);color:var(--paper)}
.final-cta .who .btn:hover{background:var(--cta-dark);border-color:var(--cta-dark);color:var(--paper)}
@media(max-width:899px){.final-cta .who .btn{width:100%;justify-content:center}}

/* foto con didascalia */
.ph img{width:100%}
.ph.r32 img{aspect-ratio:3/2;object-fit:cover}

/* tabella a confronto */
.cmp{border-top:1px solid var(--charcoal)}
.cmp-head,.cmp-row{display:grid;grid-template-columns:2fr 4fr 6fr;column-gap:var(--gap)}
.cmp-head{font-size:13px;letter-spacing:.04em;font-weight:600;padding:16px 0;border-bottom:1px solid var(--mist)}
.cmp-head .senza{color:var(--graphite)}
.cmp-head .con{color:var(--accent)}
.cmp-row{padding:28px 0;border-bottom:1px solid var(--mist);align-items:start}
.cmp-row h3{font-size:1rem}
.cmp-row .senza{color:var(--graphite)}
.cmp-row .con{color:var(--charcoal);border-left:2px solid var(--accent);padding:18px 20px 18px 48px;margin-block:-18px;background:var(--accent-tint) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 18 18' fill='none' stroke='%232F6B4A' stroke-width='1.500' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3.500 9.500l3.500 3.500 7.500-8'/%3E%3C/svg%3E") no-repeat 18px 22px/18px 18px}
@media(max-width:820px){
  .cmp-head{display:none}
  .cmp-row{grid-template-columns:1fr;row-gap:16px;padding:28px 0 32px}
  .cmp-row h3{font-size:1.25rem}
  .cmp-row p::before{content:attr(data-l);display:block;font-size:12px;letter-spacing:.04em;font-weight:600;margin-bottom:6px}
  .cmp-row .con::before{color:var(--accent)}
  .cmp-row .con{margin-block:0;padding:14px 16px 16px 44px;background-position:14px 15px}
  .cmp-row .senza{padding-left:18px}
}

/* pull quote: pausa tipografica tra due filetti */
.pq{border-top:1px solid var(--mist);border-bottom:1px solid var(--mist);padding-block:clamp(48px,7vw,96px)}
.pq{position:relative}
.pq::before{content:"";position:absolute;left:0;top:-1px;width:56px;height:2px;background:var(--accent)}
.pq p{font-size:clamp(1.75rem,1.2rem + 2.4vw,2.5rem);line-height:1.18;letter-spacing:-.02em;font-weight:300;max-width:24em;text-wrap:balance}
.pq-wrap{padding-block:0;border-top:1px solid var(--mist)}
.after-pq{padding-top:clamp(32px,4vw,48px)}

/* caroselli */
.car{margin-top:clamp(56px,7vw,96px);padding-top:28px;border-top:1px solid var(--charcoal)}
.car-head{display:grid;gap:16px var(--gap);align-items:end;margin-bottom:28px}
.car-head p{max-width:var(--measure);color:var(--graphite);margin-top:8px}
.car-ctl{display:flex;align-items:center;gap:18px}
.car-ctl button{width:44px;height:44px;border:1px solid var(--charcoal);border-radius:2px;background:transparent;color:var(--charcoal);font:inherit;font-size:18px;cursor:pointer;transition:background .2s,color .2s}
.car-ctl button{line-height:1}
.car-ctl button:hover{background:var(--accent);border-color:var(--accent);color:var(--paper)}
.car-ctl output{font-size:12px;letter-spacing:.12em;font-variant-numeric:tabular-nums;color:var(--graphite);min-width:5.5em}
@media(min-width:760px){.car-head{grid-template-columns:1fr auto}}
.track{display:flex;gap:var(--gap);overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;-webkit-overflow-scrolling:touch}
.track::-webkit-scrollbar{display:none}
.track>*{flex:0 0 82%;scroll-snap-align:start;min-width:0}
@media(min-width:700px){.track>*{flex-basis:calc((100% - var(--gap))/2)}}
@media(min-width:1080px){.track>*{flex-basis:calc((100% - 2*var(--gap))/3)}}
.zoom{display:block;width:100%;padding:0;border:0;background:none;cursor:zoom-in}
.zoom img{width:100%;aspect-ratio:3/4;object-fit:cover}
.riv .zoom img{aspect-ratio:4/5}
.track.quotes>*{flex-basis:100%}
@media(min-width:1080px){.track.quotes>*{flex-basis:calc((100% - var(--gap))/2)}}
.q{display:grid;gap:28px;align-content:space-between;padding:8px 0 4px}
.q blockquote{font-size:clamp(1.25rem,1.1rem + .7vw,1.625rem);line-height:1.35;font-weight:300;letter-spacing:-.01em;max-width:26em}
.q footer{display:flex;align-items:center;gap:14px;font-size:14px}
.q footer img{width:48px;height:48px;object-fit:cover;object-position:50% 20%;filter:grayscale(1);border-radius:2px}
.q footer b{font-weight:600;display:block}
.q footer span{color:var(--graphite)}

/* catalogo 3 colonne */
.cat{display:grid;gap:48px var(--gap)}
@media(min-width:820px){.cat{grid-template-columns:repeat(3,1fr)}}
.cat img{width:100%;aspect-ratio:3/4;object-fit:cover}
.cat .txt{display:grid;gap:10px;margin-top:20px;padding-top:18px;border-top:1px solid var(--charcoal)}
.cat .txt p{font-size:16px}

/* chiusura: 3 colonne con filetti verticali */
.who{display:grid;border-top:1px solid var(--charcoal);border-bottom:1px solid var(--mist)}
.who>div{display:grid;grid-template-rows:auto 1fr auto;gap:16px;padding:32px 0 36px}
.who>div+div{border-top:1px solid var(--mist)}
.who p{font-size:16px}
.who .btn{justify-self:start;margin-top:12px}
.who>div,.res>*{position:relative}
.who>div::before,.res>a::before{content:"";position:absolute;left:0;top:-1px;width:0;height:2px;background:var(--accent);transition:width .35s ease}
.who>div:hover::before,.who>div:focus-within::before,.res>a:hover::before,.res>a:focus-visible::before{width:100%}
.res h3,.res .go{transition:color .2s}
.zoom img{transition:opacity .25s}
.zoom:hover img{opacity:.88}
@media(min-width:900px){
  .who{grid-template-columns:repeat(3,1fr)}
  .who>div{padding:36px 32px 40px}
  .who>div:first-child{padding-left:0}
  .who>div:last-child{padding-right:0}
  .who>div+div{border-top:0;border-left:1px solid var(--mist)}
}

/* risorse */
.res{display:grid;border-top:1px solid var(--charcoal)}
.res>*{display:grid;grid-template-rows:auto auto 1fr auto;gap:14px;padding:28px 0 32px;text-decoration:none;border-bottom:1px solid var(--mist)}
/* v10: mockup nelle schede Risorse, tutti 16:10 per tenere allineate le tre colonne */
.rm{display:block;aspect-ratio:16/10;margin:0 0 10px;border:1px solid var(--mist);border-radius:4px;overflow:hidden;position:relative;background:var(--paper)}
/* v11: facade YouTube leggera + foto reale Blog */
.rm-yt{position:relative;padding:0;border:1px solid var(--mist);background:#151614;cursor:pointer;width:100%}
.rm-yt img{width:100%;height:100%;object-fit:cover;transition:transform .5s var(--ease),opacity .3s}
.rm-yt:hover img{transform:scale(1.04);opacity:.9}
.rm-yt .yt-play{position:absolute;right:14px;bottom:14px;width:48px;height:48px;border-radius:50%;background:rgba(55,58,54,.88);border:1px solid rgba(250,250,247,.7);display:grid;place-items:center;transition:background .2s,transform .2s}
.rm-yt:hover .yt-play{background:var(--cta);border-color:var(--cta);transform:scale(1.06)}
.rm-yt .yt-play svg{width:20px;height:20px;fill:var(--paper);margin-left:3px}
.rm-yt iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.rm-mag{background:var(--wait)}
.rm-mag img{position:absolute;top:8%;left:50%;translate:-50% 0;display:block;height:84%;width:auto;box-shadow:0 1px 1px rgba(55,58,54,.12),0 5px 10px rgba(55,58,54,.12),0 18px 28px -10px rgba(55,58,54,.26);transition:transform .45s var(--ease),box-shadow .45s var(--ease)}
.res a:hover .rm-mag img{transform:translateY(-5px);box-shadow:0 1px 1px rgba(55,58,54,.12),0 9px 16px rgba(55,58,54,.13),0 28px 36px -12px rgba(55,58,54,.28)}
.rm-blog{background:var(--wait);position:relative}
.rm-blog img{width:100%;height:100%;object-fit:cover;filter:saturate(.72) brightness(.86)}
.rm-blog .soon{position:absolute;left:14px;bottom:14px;background:var(--paper);color:var(--charcoal);border-color:var(--charcoal)}
.res-card{display:grid;grid-template-rows:auto auto 1fr auto;gap:14px}
.res-card .go{text-decoration:none;justify-self:start}
.res-card .go::after{content:" →";color:var(--accent);display:inline-block;transition:transform .2s}
.res-card .go:hover{color:var(--accent)}
.res-card .go:hover::after{transform:translateX(4px)}
.res p{font-size:16px;color:var(--graphite)}
.res .go{font-size:15px;font-weight:500;color:var(--charcoal)}
.res a .go::after{content:" →";color:var(--accent)}
.res a:hover h3,.res a:hover .go{color:var(--accent)}
.res .soon{font-size:11px;letter-spacing:.14em;text-transform:uppercase;font-weight:600;color:var(--graphite);border:1px solid var(--graphite);border-radius:2px;padding:6px 10px;justify-self:start}
.res .off h3{color:var(--graphite)}
.res .off .ic{stroke:var(--graphite)}
@media(min-width:820px){
  .res{grid-template-columns:repeat(3,1fr)}
  .rm{aspect-ratio:auto;height:clamp(170px,15.4vw,222px)}
  .res>*{padding:32px 32px 36px}
  .res>*:first-child{padding-left:0}
  .res>*:last-child{padding-right:0}
  .res>*+*{border-left:1px solid var(--mist)}
}

/* footer definitivo dell'hub: tre fasce su Charcoal */
.ft{--f2:rgba(250,250,247,.74);--fl:rgba(250,250,247,.16);background:var(--charcoal);color:var(--paper);font-size:15px;line-height:1.55}
.ft :focus-visible{outline-color:var(--accent-light)}
.ft a{text-decoration:none;transition:color .2s}
.ft a:hover{color:var(--accent-light)}
.ft ul{list-style:none;margin:0;padding:0}
.ft-a{display:grid;gap:28px;padding-block:clamp(48px,6vw,80px) clamp(36px,4vw,56px);border-bottom:1px solid var(--fl)}
.ft-brand{display:flex;align-items:baseline;gap:8px;flex-wrap:wrap;margin:0 0 20px}
.ft-brand b{font-size:20px;font-weight:600;letter-spacing:-.01em}
.ft-brand span{font-size:12px;letter-spacing:.04em;color:var(--f2)}
.ft-own{margin:0;max-width:34rem;color:var(--f2)}
.ft-pay{margin:16px 0 0;font-size:clamp(1.25rem,1.1rem + .7vw,1.625rem);font-weight:300;line-height:1.3;letter-spacing:-.01em;max-width:30rem}
.ft-ext{justify-self:start;align-self:start;font-weight:500;border-bottom:1px solid var(--accent-light);padding:10px 0 4px}
.ft-ext span{color:var(--accent-light);margin-left:.2em;display:inline-block;transition:transform .2s}
.ft-ext:hover span{transform:translate(2px,-2px)}
.ft-b{display:grid;border-bottom:1px solid var(--fl)}
.ft-b>*{padding-block:32px}
.ft-b>*+*{border-top:1px solid var(--fl)}
.ft h3{margin:0 0 18px;font-size:11px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:var(--accent-light)}
.ft-b li{padding:5px 0}
.ft-b nav a{display:inline-block;padding:3px 0}
.ft-tag{margin-left:8px;font-size:10px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--f2);border:1px solid var(--fl);border-radius:2px;padding:2px 6px;vertical-align:1px}
.ft-sub{margin:20px 0 6px;font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:var(--f2)}
.ft-soon{color:var(--f2)}
.ft-ct li{display:flex;gap:12px;align-items:flex-start;padding:7px 0}
.ft-ct .ic{stroke:var(--accent-light);margin-top:3px}
.ft-ct a{display:inline-block;padding:3px 0}
.ft-ct li{padding:4px 0}
.ft-ct small{display:block;font-size:12px;color:var(--f2)}
.ft-soc{display:flex;gap:8px;margin:18px 0 0 -11px}
.ft-soc a{display:grid;place-items:center;width:44px;height:44px}
.ft-soc svg{width:22px;height:22px;fill:none;stroke:var(--accent-light);stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round;transition:stroke .2s,transform .2s}
.ft-soc a:hover svg{stroke:var(--paper);transform:translateY(-1px)}
.ft-c{display:grid;gap:14px;padding-block:28px 36px;font-size:12px;line-height:1.7;color:var(--f2)}
.ft-c p{margin:0}
.ft-co span{display:block}
.ft-leg{display:flex;flex-wrap:wrap;gap:6px 24px}
.ft-leg a{color:var(--paper);border-bottom:1px solid var(--fl);padding:6px 0 2px}
@media(min-width:820px){
  .ft-a{grid-template-columns:1fr auto;align-items:end}
  .ft-ext{justify-self:end;align-self:end}
  .ft-b{grid-template-columns:repeat(3,1fr)}
  .ft-b>*{padding:40px 32px 44px}
  .ft-b>*:first-child{padding-left:0}
  .ft-b>*:last-child{padding-right:0}
  .ft-b>*+*{border-top:0;border-left:1px solid var(--fl)}
  .ft-c{grid-template-columns:1fr auto;align-items:center;gap:10px 32px}
  .ft-co span{display:inline}
  .ft-co span+span::before{content:" · "}
  .ft-copy{grid-column:1/-1}
}
/* footer */
.foot{border-top:1px solid var(--mist);padding-block:clamp(56px,6vw,88px) 40px;font-size:15px}
.foot-top{display:grid;gap:28px var(--gap)}
.foot-top .claim{font-size:clamp(1.25rem,1.1rem + .7vw,1.625rem);font-weight:300;line-height:1.3;letter-spacing:-.01em}
@media(min-width:900px){.foot-top{grid-template-columns:repeat(12,1fr)}.foot-top>div:first-child{grid-column:1/6}.foot-top>div:last-child{grid-column:7/13}}
.foot-top>div{display:grid;gap:20px;align-content:start;justify-items:start}
.legal{margin-top:56px;padding-top:20px;border-top:1px solid var(--mist);font-size:12px;line-height:1.7;color:var(--graphite);display:grid;gap:8px}
.legal a{text-decoration:none;border-bottom:1px solid var(--mist)}

/* lightbox e avviso prototipo */
dialog.lb{border:0;padding:0;background:transparent;max-width:min(92vw,1100px);max-height:92vh}
dialog.lb::backdrop{background:rgba(55,58,54,.92)}
dialog.lb img{max-height:86vh;width:auto;margin-inline:auto}
dialog.lb button{position:fixed;top:calc(16px + env(safe-area-inset-top,0px));right:calc(16px + env(safe-area-inset-right,0px));width:44px;height:44px;border:1px solid var(--paper);border-radius:2px;background:transparent;color:var(--paper);font-size:18px;cursor:pointer}
.toast{position:fixed;left:50%;bottom:calc(20px + env(safe-area-inset-bottom,0px));transform:translateX(-50%);background:var(--charcoal);color:var(--paper);font-size:13px;line-height:1.4;padding:12px 16px;border-radius:2px;max-width:calc(100% - 32px);z-index:40;opacity:0;pointer-events:none;transition:opacity .2s}
.toast.on{opacity:1}
/* v6: reveal, linea di matita, micro-interazioni. Senza JS o con reduced-motion tutto resta visibile. */
.js-reveal .rv{opacity:0;transform:translateY(14px);transition:opacity .55s var(--ease),transform .55s var(--ease)}
.js-reveal .rv.in{opacity:1;transform:none}
.js-reveal .side-in:not(.in)::before,.js-reveal .dark-head:not(.in)::before{background-size:0 2px}
.pq::before{transform-origin:left;transition:transform .6s var(--ease) .15s}
.js-reveal .pq:not(.in)::before{transform:scaleX(0)}
.zoom,.tri figure,.err,.hero-photo{overflow:hidden}
.zoom img,.tri figure img,.frame img,.err img,.hero-photo img{transition:transform .6s ease}
.zoom:hover img{opacity:1}
.zoom:hover img,.tri figure:hover img,.frame:hover img,.err:hover img,.hero-photo:hover img{transform:scale(1.03)}
.cmp-row{transition:background-color .25s}
.cmp-row:hover{background-color:rgba(47,107,74,.035)}
/* v8: reveal fotografico a taglio, parallax, evidenziazioni tracciate, micro-interazioni */
.frame{overflow:hidden}
/* v9: entrata morbida delle foto, solo quando sono caricate e in vista */
.hero-photo,.err,.tri figure,.frame,.zoom{background:var(--wait);overflow:hidden}
.dark .tri figure,.dark .frame{background:var(--wait-dark)}
.js-img :is(.err,.tri figure,.frame,.zoom) img{opacity:0;transform:scale(1.04);filter:blur(4px);transition:opacity .75s var(--ease),transform 1s var(--ease),filter .75s ease}
.js-img :is(.err,.tri figure,.frame,.zoom) img.is-loaded-visible{opacity:1;transform:scale(1);filter:blur(0)}
.js-img figure.err img{filter:grayscale(1) contrast(1.08) blur(4px)}
.js-img figure.err img.is-loaded-visible{filter:grayscale(1) contrast(1.08) blur(0)}
.js-img :is(.err,.tri figure,.frame,.zoom):hover img.is-loaded-visible{transform:scale(1.03)}
.js-img.js-par .par img{transform:scale(1.12)}
.js-img.js-par .par img.is-loaded-visible{transform:scale(1.08)}
.js-img.js-par .par:hover img.is-loaded-visible{transform:scale(1.1)}
.js-reveal mark.mk{background-size:0% 100%;transition:background-size .7s ease .2s}
.js-reveal mark.mk.in{background-size:100% 100%}
.cnt{font-variant-numeric:tabular-nums}
.who>div,.res>a{transition:transform .25s ease}
.who>div:hover,.res>a:hover{transform:translateY(-2px)}
.who>div:hover .btn::after{transform:translateX(4px)}
.res a .go::after{content:"→";display:inline-block;margin-left:.35em;transition:transform .2s}
.res a:hover .go::after{transform:translateX(4px)}
.car-ctl button{transition:background .2s,color .2s,transform .12s}
.car-ctl button:active{transform:scale(.95)}
@keyframes lbIn{from{opacity:0;transform:scale(.96)}to{opacity:1;transform:scale(1)}}
@keyframes lbOut{from{opacity:1;transform:scale(1)}to{opacity:0;transform:scale(.96)}}
@keyframes lbFade{from{opacity:0}to{opacity:1}}
@keyframes lbFadeOut{from{opacity:1}to{opacity:0}}
dialog.lb[open]{animation:lbIn .25s ease}
dialog.lb[open]::backdrop{animation:lbFade .25s ease}
dialog.lb.closing{animation:lbOut .25s ease forwards}
dialog.lb.closing::backdrop{animation:lbFadeOut .25s ease forwards}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*,*::before,*::after{transition:none!important;animation:none!important}.who>div:hover,.res>a:hover,.car-ctl button:active{transform:none}.zoom:hover img,.tri figure:hover img,.cat figure:hover img,.err:hover img,.hero-photo:hover img{transform:none}}

/* === Mobile Typography, Tap Targets >= 44px & WCAG AA (2026-12-09) === */
.skip-link{position:absolute;left:-9999px;top:0;z-index:100;background:var(--charcoal);color:var(--paper);padding:12px 18px;font-size:15px;font-weight:600;text-decoration:none}
.skip-link:focus{left:12px;top:12px;outline:2px solid var(--accent-light);outline-offset:2px}
.brand{min-height:44px;align-items:center}
.brand span{font-size:13px}
.menu-btn{min-height:44px;min-width:44px;font-size:14px}
.tlink,.dark-link,.go{min-height:44px;display:inline-flex;align-items:center;border-bottom:0;text-decoration:underline;text-underline-offset:5px}
.eyebrow{font-size:14px}
.cap,.proto,.facts,.car-ctl output,.ft-brand span,.ft-ct small,.ft-c,.legal{font-size:14px}
.kpi-lbl,.err .tag,.hcard-num,.res .soon,.ft h3{font-size:13px}
.ft-tag{font-size:12px}
.q footer{font-size:14.5px}
.hero-slider-dots{gap:4px}
.hero-slider-dots button{position:relative;width:44px;height:44px;background:transparent!important;border:0;padding:0;display:inline-flex;align-items:center;justify-content:center}
.hero-slider-dots button::after{content:"";width:10px;height:10px;border-radius:999px;background:rgba(55,58,54,.28);transition:width .25s,background .25s}
.hero-slider-dots button[aria-current="true"]::after{width:24px;background:var(--accent)}
.ft-ext{min-height:44px;display:inline-flex;align-items:center;padding:8px 0}
.ft-b li{padding:0}
.ft-b a,.ft-leg a,.ft-ct a{display:inline-flex;align-items:center;min-height:44px;padding:4px 0}

/* === Visual Semantics: Red for Negative Examples / Errors vs Green for Approved Solution === */
.err{border:1px solid rgba(179,54,43,.34);border-top:3px solid var(--alert);border-radius:2px;background:rgba(179,54,43,.035)}
.err .tag{z-index:2;background:var(--alert);color:#FAFAF7;font-weight:700}
.err .cap{border-left:2px solid var(--alert);color:#6E2019;font-weight:500}
.pair>div{border-top:2px solid var(--alert);padding-top:16px}
.pair .ic{stroke:var(--alert)}
.cmp-head .senza{color:var(--alert)}
.cmp-row .senza{
  color:var(--charcoal);
  border-left:3px solid var(--alert);
  padding:16px 18px 16px 44px;
  background:rgba(179,54,43,.055) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 18 18' fill='none' stroke='%23B3362B' stroke-width='1.75' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M4.5 4.5l9 9M13.5 4.5l-9 9'/%3E%3C/svg%3E") no-repeat 14px 19px/17px 17px;
  border-radius:0 2px 2px 0;
}
.cmp-row .senza::before{color:var(--alert)!important}
@media(min-width:760px){
  .cmp-row .senza{margin-block:-16px}
}

.cards-3>*{border-top:3px solid var(--alert)!important}
.cards-3 .ic{stroke:var(--alert)!important}
.cards-3 .hcard-num{color:var(--alert)!important}

/* === Richer DRD Editorial Highlighter (<mark>) === */
mark{background:linear-gradient(to bottom,transparent 14%,#F6E27F 14%,#F6E27F 94%,transparent 94%) no-repeat left/100% 100%!important;color:#373A36!important;padding:0 4px!important;border-radius:2px!important}
.dark mark{background:#F6E27F!important;color:#373A36!important;border-bottom:0!important;padding:1px 6px!important;border-radius:2px!important}

/* === Uniform Editorial Testimonial Cards with Top Headline (A, B & Subpages) === */
.q,.qcard{
  position:relative;
  background:var(--paper)!important;
  color:var(--charcoal)!important;
  border:1px solid var(--mist)!important;
  border-top:3px solid var(--accent)!important;
  border-radius:2px;
  box-shadow:0 6px 20px rgba(55,58,54,.06);
  transition:transform .25s var(--ease),box-shadow .25s var(--ease);
  overflow:hidden;
}
.q::before,.qcard::before{
  content:"«";
  position:absolute;
  top:4px;
  right:16px;
  font-family:var(--font-h);
  font-size:66px;
  line-height:1;
  font-weight:700;
  color:rgba(47,107,74,.11);
  pointer-events:none;
}
.q-head{
  font-family:var(--font-h);
  font-size:1.08rem;
  line-height:1.25;
  font-weight:600;
  color:var(--accent-dark);
  letter-spacing:-.01em;
  margin-bottom:10px;
  padding-right:34px;
}
.q footer img{width:46px!important;height:46px!important;border-radius:999px;object-fit:cover;border:2px solid var(--accent);padding:1px;background:var(--paper)}
.q:hover,.qcard:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(55,58,54,.11)}


/* === Final CTA .who: dark charcoal cards + outline white buttons filling orange on hover === */
.final-cta .who{display:grid;gap:18px;grid-template-columns:1fr}
@media(min-width:860px){.final-cta .who{grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}}
.final-cta .who>div{background:rgba(250,250,247,.06)!important;border:1px solid rgba(250,250,247,.18)!important;border-top:2px solid var(--accent-light)!important;border-radius:2px;padding:28px 24px 30px!important;display:flex;flex-direction:column;gap:14px}
.final-cta .who h3{color:var(--paper)!important}
.final-cta .who p,.final-cta .who p b{color:rgba(250,250,247,.88)!important}
.final-cta .who .btn.outline-dark{margin-top:auto;align-self:flex-start;background:transparent!important;border:1px solid rgba(250,250,247,.6)!important;color:var(--paper)!important}
.final-cta .who .btn.outline-dark::after{color:var(--paper)!important}
.final-cta .who .btn.outline-dark:hover{background:var(--cta)!important;border-color:var(--cta)!important;color:var(--paper)!important}

/* === Header chiaro + fix MENU mobile + Hero sub + KPI 2x2 mobile / 4 desktop === */
.menu-btn{white-space:nowrap!important;flex-shrink:0!important;padding:9px 14px!important;min-width:fit-content!important}
.hero-sub{font-size:15.5px;line-height:1.58;margin-top:12px}
.facts-kpi,.kpi{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:14px!important}
@media(min-width:760px){.facts-kpi,.kpi{grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:20px!important}}

/* === Mobile horizontal swipe carousels (from Version A, excluding .who) === */
.swipe-hint{display:none}
@media(max-width:759px){
  .swipe-hint{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:var(--accent);letter-spacing:.03em;margin-bottom:10px}
  .dark .swipe-hint{color:var(--accent-light)}
  .errs,.pair,.cards-3,.cards-4,.tri,.cmp,.cat,.res{display:grid!important;grid-auto-flow:column!important;grid-template-columns:none!important;grid-auto-columns:84%!important;gap:14px!important;overflow-x:auto!important;scroll-snap-type:x mandatory!important;-webkit-overflow-scrolling:touch;padding-bottom:10px!important;margin-inline:-20px!important;padding-inline:20px!important}
  .errs>*,.pair>*,.cards-3>*,.cards-4>*,.tri>*,.cmp>*,.cat>*,.res>*{scroll-snap-align:start}
  .cards-3>*,.cards-4>*,.pair>*{background:var(--paper);border:1px solid var(--mist);border-top:2px solid var(--accent);border-radius:2px;padding:18px}
  .dark .cards-3>*,.dark .cards-4>*{background:rgba(250,250,247,.06);border-color:rgba(250,250,247,.16);border-top-color:var(--accent-light)}
}

</style>
<?php }, 20);
get_header();
?>


<!-- HERO -->
<section class="hero">
  <div class="wrap">
    <div class="hero-grid">
      <h1>Chiusure A FiLO<sup>®</sup> progettate da esperti del cantiere a secco</h1>
      <div class="hero-copy">
        <p class="lead">Botole d'ispezione, sportelli e ante per gli impianti, chiusure per gli spazi residui, porte filo muro per il cartongesso. COMPASSiN® le progetta e le produce su misura, perché prima le ha posate per <b>25 anni</b>. Per interni ad alta finitura.</p>
        <p class="muted hero-sub">Il filo muro è un processo costruttivo: prima di produrre leggiamo progetto e cantiere, e alla fine resta solo una linea di matita. Lavoriamo direttamente con chi progetta e con chi costruisce.</p>
        <div class="hero-cta">
          <a class="btn" href="<?php echo esc_url(home_url('/contatti/')); ?>">Parla con un esperto del cantiere</a>
          <a class="tlink" href="<?php echo esc_url(home_url('/cosa-risolvi/')); ?>">Scopri cosa puoi risolvere</a>
        </div>
      </div>
    </div>
    <figure class="hero-photo"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-1.jpg" alt="Interni ad alta finitura con chiusure filo muro su misura per impianti, spazi residui e passaggi." width="1672" height="941" fetchpriority="high"></figure>
    <div class="hero-slider" data-hslider aria-label="Galleria chiusure filo muro">
      <div class="hero-slider-track">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/hero-m-1.jpg" alt="Chiusure filo muro in un interno ad alta finitura: vista 1." width="1200" height="900" fetchpriority="high">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/hero-m-2.jpg" alt="Chiusure filo muro in un interno ad alta finitura: vista 2." width="1200" height="900" loading="lazy">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/hero-m-3.jpg" alt="Chiusure filo muro in un interno ad alta finitura: vista 3." width="1200" height="900" loading="lazy">
      </div>
      <div class="hero-slider-dots" role="tablist" aria-label="Seleziona foto">
        <button type="button" aria-label="Foto 1 di 3" aria-current="true"></button>
        <button type="button" aria-label="Foto 2 di 3"></button>
        <button type="button" aria-label="Foto 3 di 3"></button>
      </div>
    </div>
    <div class="facts-wrap">
      <div class="facts-kpi" aria-label="Numeri verificabili">
        <div class="kpi-card">
          <span class="kpi-num"><span class="cnt" data-to="6">6</span></span>
          <span class="kpi-line" aria-hidden="true"></span>
          <span class="kpi-lbl">brevetti depositati</span>
        </div>
        <div class="kpi-card">
          <span class="kpi-num">5,0</span>
          <span class="kpi-line" aria-hidden="true"></span>
          <span class="kpi-lbl">su Google, con <span class="cnt" data-to="99">99</span> recensioni</span>
        </div>
        <div class="kpi-card">
          <span class="kpi-num"><span class="cnt" data-to="1500">1.500</span>+</span>
          <span class="kpi-line" aria-hidden="true"></span>
          <span class="kpi-lbl">professionisti supportati in 3 anni</span>
        </div>
        <div class="kpi-card">
          <span class="kpi-num"><span class="cnt" data-to="2000">2.000</span></span>
          <span class="kpi-line" aria-hidden="true"></span>
          <span class="kpi-lbl">progetti seguiti ogni anno</span>
        </div>
      </div>
      <ul class="facts">
        <li><svg viewBox="0 0 18 18" aria-hidden="true"><path d="M2.5 15.5v-13l13 13z"/><path d="M5.5 12.5v-3.2l3.2 3.2z"/></svg><span>Progettate da chi le posava</span></li>
        <li><svg viewBox="0 0 18 18" aria-hidden="true"><path d="M9 4.5C7.5 3.4 5.2 3 2.5 3v10.5c2.7 0 5 .4 6.5 1.5 1.500-1.100 3.800-1.500 6.500-1.500V3C12.800 3 10.500 3.400 9 4.500z"/><path d="M9 4.500V15"/></svg><span>Seminari presso le Fondazioni degli Ordini degli Architetti</span></li>
        <li><svg viewBox="0 0 18 18" aria-hidden="true"><path d="M2.5 3.5h13v9h-7l-3.500 3v-3h-2.500z"/><path d="M5.500 6.700h7M5.500 9.300h4.500"/></svg><span>Parli direttamente con chi progetta e produce</span></li>
        <li><svg viewBox="0 0 18 18" aria-hidden="true"><circle cx="9" cy="9" r="6.500"/><path d="M9 5.200V9l2.600 1.700"/></svg><span>Il supporto tecnico risponde in tempo reale</span></li>
      </ul>
    </div>
  </div>
</section>

<!-- IL PROBLEMA -->
<section class="sec bone">
  <div class="wrap">
    <div class="split">
      <div class="side"><div class="side-in">
        <p class="eyebrow">Il problema</p>
        <h2>Il filo muro non perdona</h2>
      </div></div>
      <div class="main">
        <p class="lead"><b><em>Quando funziona, non si vede. Quando non funziona, è l'unica cosa che si vede.</em></b> <mark>Ma i problemi cominciano molto prima.</mark></p>
        <p class="swipe-hint" aria-hidden="true">Scorri per vedere tutto →</p>
<div class="pair">
          <div>
            <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 12.5a6 6 0 0112 0"/><path d="M1.5 12.5h15v2h-15z"/><path d="M9 6.5V4"/></svg>In cantiere</h3>
            <p>Si corre, <b>si lavora due volte</b>, si cercano stratagemmi. Si perdono tempo e ogni vantaggio che il filo muro dovrebbe dare, e nascono discussioni. Il filo muro diventa un problema da gestire, <em>non un aiuto</em>.</p>
          </div>
          <div>
            <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M1.5 9s2.800-5 7.500-5 7.500 5 7.500 5-2.800 5-7.500 5-7.500-5-7.500-5z"/><circle cx="9" cy="9" r="2.200"/></svg>A lavori finiti</h3>
            <p>Emergono limiti estetici e funzionali, subito o con il tempo: <b>crepe, linee sfalsate, chiusure che non si aprono come dovrebbero</b>. Il filo muro diventa il punto su cui si ferma lo sguardo, e che può aprire contestazioni e rifacimenti.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="full">
      <p class="swipe-hint" aria-hidden="true">Scorri per vedere tutto →</p>
<div class="errs">
        <figure class="err"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-2.jpg" alt="Crepe sull'angolo di una chiusura filo muro." loading="lazy"><span class="tag">✕ DA EVITARE</span></figure>
        <figure class="err"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-3.jpg" alt="Fuga scura a vista lungo il bordo di una chiusura." loading="lazy"><span class="tag">✕ DA EVITARE</span></figure>
        <figure class="err"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-4.jpg" alt="Botola a soffitto con il bordo che si apre." loading="lazy"><span class="tag">✕ DA EVITARE</span></figure>
      </div>
      <p class="cap">Errore reale di cantiere: cosa succede senza metodo.</p>
    </div>
  </div>
</section>

<!-- PERCHÉ SUCCEDE -->
<section class="sec">
  <div class="wrap">
    <div class="sec-head">
      <h2>Perché succede</h2>
      <p class="lead">Una posa a regola d'arte è la condizione di partenza di ogni lavoro ben fatto, e la diamo per scontata. Detto questo, le cause sono <b>quasi sempre tre</b>.</p>
    </div>
    <p class="swipe-hint" aria-hidden="true">Scorri per vedere tutto →</p>
<div class="cards-3">
      <div class="hcard">
        <div class="hcard-top"><span class="hcard-num">01</span><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><circle cx="9" cy="9" r="6.5"/><path d="M9 5.200V9l2.600 1.700"/></svg></div>
        <h3>Il momento sbagliato.</h3>
        <p>Se il filo muro si decide quando le pareti sono già chiuse, <b>non si progetta più: si adatta</b>. È la causa che porta a sbagliare di più.</p>
      </div>
      <div class="hcard">
        <div class="hcard-top"><span class="hcard-num">02</span><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2.500 2.500h8v8h-8z"/><circle cx="12" cy="12" r="3.500"/></svg></div>
        <h3>La chiusura sbagliata per quella situazione.</h3>
        <p>Se la tipologia non corrisponde a quello che c'è da chiudere, <em>per esempio una botola dove serviva un'anta tecnica</em>, <b>si forza tutto il resto</b>.</p>
      </div>
      <div class="hcard">
        <div class="hcard-top"><span class="hcard-num">03</span><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><circle cx="9" cy="3.500" r="1.500"/><path d="M8.300 4.800L4.500 15.500M9.700 4.800l3.800 10.700M5.800 11.500c2 1.400 4.400 1.400 6.400 0"/></svg></div>
        <h3>Una chiusura senza tecnica.</h3>
        <p>Se dietro la chiusura non c'è ricerca, la posa diventa una lotta, e nemmeno il posatore più bravo può sempre rimediare.</p>
      </div>
    </div>
    <div class="sec-foot-band">
      <p>Succede spesso: <b>i limiti di una chiusura vengono trasmessi come conoscenza tecnica</b>. Si insegna come aggirarli, ci si organizza per gestirli, si accetta che facciano parte del lavoro. A un certo punto <em>nessuno si chiede più perché esistano</em>.</p>
      <p>Le Chiusure A FiLO® nascono proprio per questo: <mark>con la chiusura giusta, nel momento giusto, quegli accorgimenti non servono.</mark></p>
    </div>
  </div>
</section>

<!-- NON BASTA UNA BUONA CHIUSURA -->
<section class="sec mint">
  <div class="wrap">
    <div class="sec-head">
      <h2>Non basta una buona chiusura</h2>
      <p class="lead">Il filo muro è una tecnologia costruttiva: conta come è progettata la chiusura, <b>al millimetro</b>. <em>Ma da sola non basta.</em> Il filo muro funziona quando quattro cose stanno insieme:</p>
    </div>
    <p class="swipe-hint" aria-hidden="true">Scorri per vedere tutto →</p>
<div class="cards-4">
      <div class="hcard">
        <div class="hcard-top"><span class="hcard-num">01</span><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2.500 2.500v13M5 5h6M7.500 9h7M5 13h4.500"/></svg></div>
        <p><b>Il momento giusto</b>, deciso con il progetto e con il cronoprogramma del cantiere;</p>
      </div>
      <div class="hcard">
        <div class="hcard-top"><span class="hcard-num">02</span><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2 6.500h14v5H2z"/><path d="M5 6.500v2M8 6.500v3M11 6.500v2M14 6.500v2"/></svg></div>
        <p><b>La chiusura giusta</b> per quella situazione, <em>non la più vicina a catalogo</em>;</p>
      </div>
      <div class="hcard">
        <div class="hcard-top"><span class="hcard-num">03</span><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2.500 2.500h13v13h-13z"/><path d="M6 6h6v6H6z"/></svg></div>
        <p><b>Una chiusura progettata da chi la posa</b>, pensata per entrare nella costruzione senza lavorazioni in più;</p>
      </div>
      <div class="hcard">
        <div class="hcard-top"><span class="hcard-num">04</span><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><circle cx="7" cy="6" r="2.500"/><path d="M2.500 15c0-2.500 2-4.500 4.500-4.500s4.500 2 4.500 4.500M12.500 7.500L14 9l2.500-3"/></svg></div>
        <p><b>Qualcuno che conosce il cantiere</b> e ti segue dalla prima idea all'ultima regolazione.</p>
      </div>
    </div>
    <div class="sec-foot-band" data-logo-slot="metodo-inline">
      <p><mark>Questo insieme ha un nome: <b>Metodo A FiLO</b>.</mark> Niente richiami, cantiere che non aspetta, nessuna scelta da fare da solo.</p>
    </div>
  </div>
</section>

<!-- QUELLO CHE TROVI SOLO QUI: fascia scura -->
<section class="sec dark">
  <div class="wrap">
    <div class="dark-head">
      <h2>Quello che trovi solo qui</h2>
      <p class="lead">Non serve dirlo: si vede nel dettaglio.</p>
    </div>
    <p class="swipe-hint" aria-hidden="true">Scorri per vedere tutto →</p>
<div class="tri">
      <div>
        <figure><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-5.jpg" alt="Il sistema in posa: una mano avvita il telaio a soffitto." loading="lazy"></figure>
        <div class="txt">
          <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2.500 2.500H8V8H2.500zM10 2.500h5.500V8H10zM2.500 10H8v5.500H2.500zM10 10h5.500v5.500H10z"/></svg>Progettate da chi le posava.</h3>
          <p>Ogni Chiusura A FiLO nasce dalla stessa esperienza di cantiere e fa parte dello stesso sistema. Situazioni diverse, soluzioni diverse, ma una logica comune: chi posa sa già cosa aspettarsi, chi progetta sa già cosa può risolvere e che risultato otterrà. <b><em>Conosci una Chiusura A FiLO, e le conosci tutte.</em></b></p>
        </div>
      </div>
      <div data-logo-slot="tecnologia">
        <figure><img style="object-position:50% 0" src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-6.jpg" alt="Dettaglio del telaio in alluminio con il meccanismo di chiusura." loading="lazy"></figure>
        <div class="txt">
          <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M9 2l5.500 2v4.500c0 3.500-2.300 6-5.500 7.500-3.200-1.500-5.500-4-5.500-7.500V4z"/><path d="M6.500 8.800l1.800 1.800 3.200-3.400"/></svg>Tecnologia nostra, dentro ogni chiusura.</h3>
          <p><b>Sei brevetti depositati</b> e una regola che vale per ogni pezzo che progettiamo: <b>il risultato lo decide il pezzo, non l’aggiustamento in cantiere</b>. Telai, ante e meccanismi nascono da quello che abbiamo visto posando: il lavoro che prima faceva il posatore <em>l’abbiamo spostato dentro il pezzo</em>.</p>
        </div>
      </div>
      <div>
        <figure><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-7.jpg" alt="Ante filo muro sotto un soffitto in legno: resta solo la linea." loading="lazy"></figure>
        <div class="txt">
          <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 12l.6-2.600L11 2l2 2-7.400 7.400z"/><path d="M2.500 15.500h13"/></svg>La linea di matita.</h3>
          <p>Alla fine resta solo questa: <b>uno scuretto sottile e costante su tutto il perimetro</b>, che resta tale nel tempo, apertura dopo apertura.</p>
        </div>
      </div>
    </div>
    <p class="cta"><a class="btn light" href="<?php echo esc_url(home_url('/a-filo-lab/')); ?>">Scopri come lavoriamo</a></p>
  </div>
</section>

<!-- IL METODO A FILO -->
<section class="sec">
  <div class="wrap">
    <div class="split">
      <div class="side long"><div class="side-in" data-logo-slot="metodo">
        <p class="eyebrow">Il Metodo A FiLO</p>
        <h2><em>Non è il progetto che si adatta al filo muro.</em> È il filo muro che si adatta al progetto.</h2>
      </div></div>
      <div class="main">
        <p class="lead">E in cantiere non serve stravolgere nulla: serve <b>la sequenza giusta</b>.</p>
        <p>Noi nasciamo dal secco, per il secco. Il filo muro nasce per la costruzione a secco e funziona al meglio con lei. Condividono la stessa logica: <b>si progetta prima, si coordina con precisione, non si improvvisa</b>. <mark>Le chiusure entrano mentre si costruisce</mark>: si fissano alla struttura, si chiudono con le lastre: impianti, spazi residui e passaggi sono risolti dentro la costruzione, <em>non dopo</em>.</p>
        <p><b>Se puoi scegliere, scegli il secco.</b> Quando bisogna convivere con la muratura, il filo muro funziona anche lì.</p>
        <figure class="ph r32"><div class="frame"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-8.jpg" alt="Cantiere a secco con il vano di un passaggio in costruzione." loading="lazy"></div><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
      </div>
    </div>

    <div class="full cmp">
      <div class="cmp-head"><span></span><span class="senza">Senza il Metodo A FiLO</span><span class="con">Con il Metodo A FiLO</span></div>
      <div class="cmp-row">
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M9 2.500l7 12.500H2z"/><path d="M9 7.500V11M9 13v.1"/></svg>Rischio</h3>
        <p class="senza" data-l="Senza il Metodo A FiLO">Crepe, rifacimenti, contestazioni.</p>
        <p class="con" data-l="Con il Metodo A FiLO">Chiusure progettate da chi le posava e scelte con te, sul tuo progetto e sul tuo cantiere: il rischio di sbagliare si riduce <b>prima ancora di produrre</b>.</p>
      </div>
      <div class="cmp-row">
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M10 2L4 10h4.500L8 16l6-8H9.500z"/></svg>Velocità</h3>
        <p class="senza" data-l="Senza il Metodo A FiLO"><b>Un cantiere fermo</b> ad aspettare la chiusura, o costretto a tornare indietro.</p>
        <p class="con" data-l="Con il Metodo A FiLO">La chiusura arriva quando serve, né prima né dopo: la produzione segue il cronoprogramma, di norma in <b>5 giorni lavorativi</b> dalla conferma dell'ordine, salvo personalizzazioni particolari. In emergenza, FAST LINE su richiesta.</p>
      </div>
      <div class="cmp-row">
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><circle cx="9" cy="9" r="6.500"/><path d="M6 9.200l2.100 2.100L12 7"/></svg>Facilità</h3>
        <p class="senza" data-l="Senza il Metodo A FiLO"><b>Scegliere da solo, su un catalogo</b>, e assumerti il rischio della scelta.</p>
        <p class="con" data-l="Con il Metodo A FiLO"><b>Non scegli da solo:</b> leggiamo progetto, cronoprogramma e stato di fatto, progettiamo con te le chiusure su misura e ti seguiamo fino alla posa. Il supporto tecnico risponde in tempo reale e, se serve, Mentory porta un tecnico in cantiere.</p>
      </div>
      <div class="cmp-row">
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M15 9a6 6 0 11-1.800-4.300"/><path d="M15 2.500v3h-3"/></svg>Se qualcosa va storto</h3>
        <p class="senza" data-l="Senza il Metodo A FiLO"><b>La discussione su chi ha sbagliato.</b></p>
        <p class="con" data-l="Con il Metodo A FiLO">Se c'è un errore, <em>nostro o tuo</em>, <b>il supporto valuta come ripristinare il risultato.</b></p>
      </div>
    </div>

    </div>
</section>
<section class="band mint">
  <div class="wrap">
    <div class="pq"><p>Nel filo muro, <b>il supporto vale più del prodotto</b>.</p></div>
    <p class="after-pq"><a class="btn" href="<?php echo esc_url(home_url('/contatti/')); ?>">Parla con un esperto del cantiere</a></p>
  </div>
</section>

<!-- DAL SECCO, PER IL SECCO -->
<section class="sec dark">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Dal secco, per il secco</p>
      <h2>Il filo muro lo abbiamo posato, prima di produrlo</h2>
    </div>
    <div class="story-cols">
      <figure><div class="frame"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-9-1.jpg" alt="Foto storica: un posatore avvita una parete curva in cartongesso con aperture vetrate." loading="lazy" style="aspect-ratio:4/5;object-fit:cover"></div><figcaption class="cap">Foto storica</figcaption></figure>
      <div class="story-body">
        <p class="lead">Gheorghe Cazan e la sua squadra hanno lavorato <b>25 anni</b> nel cantiere a secco, in negozi, uffici e appartamenti di alto livello. Il filo muro lo hanno posato, ne hanno vissuto i limiti e <b>hanno deciso di riprogettarlo</b>.</p>
        <p>Oggi COMPASSiN® la guidano Gheorghe ed Ecaterina Cazan, architetto: <b><em>il cantiere e il progetto allo stesso tavolo</em></b>. Da questo incontro nasce il metodo, perché la chiusura giusta risolve molto, ma non tutto: serve anche decidere quando e come entra in cantiere.</p>
        <p><mark>Per te significa parlare con qualcuno che conosce sia il tuo disegno sia il tuo cantiere.</mark></p>
        <p><a class="dark-link" href="https://www.compassin.it/chi-siamo/" target="_blank" rel="noopener">Chi siamo e dove produciamo</a></p>
      </div>
    </div>
  </div>
</section>

<!-- LA PROVA È IN CANTIERE -->
<section class="sec">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Lavori, riviste, testimonianze</p>
      <h2>La prova è in cantiere</h2>
    </div>

    <div class="car" data-car>
      <div class="car-head">
        <div><h3>Lavori finiti</h3><p>Interni reali, a lavori conclusi: del filo muro <b>resta solo una linea</b>.</p></div>
        <div class="car-ctl"><button type="button" data-prev aria-label="Foto precedente">←</button><output>01 / 06</output><button type="button" data-next aria-label="Foto successiva">→</button></div>
      </div>
      <div class="track" tabindex="0" aria-label="Lavori finiti">
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-10.jpg" alt="Cucina con anta filo muro a tutta altezza." loading="lazy"></button><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-11.jpg" alt="Botola microforata a soffitto accanto a un taglio di luce." loading="lazy"></button><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-12.jpg" alt="Ante filo muro bianche in un ingresso con parquet a spina." loading="lazy"></button><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-13.jpg" alt="Porta filo muro verde su parete con carta da parati." loading="lazy"></button><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-14-jpg.jpg" alt="Zona pranzo con porta filo muro e cucina." loading="lazy"></button><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-15.jpg" alt="Bagno con soffitto e tagli di luce." loading="lazy"></button><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
      </div>
    </div>

    <div class="car riv" data-car>
      <div class="car-head">
        <div><h3>Pubblicati su</h3><p>Su Casa&amp;Clima, Modulo, Il Bagno, Tutto Casa e altre riviste di settore: articoli tecnici scritti da noi e casi studio realizzati con architetti e imprese.</p></div>
        <div class="car-ctl"><button type="button" data-prev aria-label="Rivista precedente">←</button><output>01 / 13</output><button type="button" data-next aria-label="Rivista successiva">→</button></div>
      </div>
      <div class="track" tabindex="0" aria-label="Pubblicati su">
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-casa-clima-il-corridoio-come-infrastruttura.jpg" alt="Articolo su Casa&amp;Clima, il corridoio come infrastruttura." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-modulo-post.jpg" alt="Articolo su Modulo, la linea che non si vede." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-copertina-e-spread-di-il-bagno-348.25.jpg" alt="Articolo su Il Bagno, copertina e pagina aperta." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-tutto-casa-architettura-e-porte-a-filo.jpg" alt="Articolo su Tutto Casa, architettura e porte a filo." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-economia-magazine-sul-marmo-carrara.jpg" alt="Articolo su Economia Magazine." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-casa-clima-su-alluminio-satinato.jpg" alt="Articolo su Casa&amp;Clima, come integrare gli impianti." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-modulo-post1.jpg" alt="Articolo su Modulo, ventilazione meccanica controllata." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-il-bagno-oggi-e-domani-su-alluminio-satinato.jpg" alt="Articolo su Il Bagno oggi e domani." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-quattro-pagine-tuttocasa-su-marmo-carrara.jpg" alt="Articolo su Tutto Casa, quattro pagine." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-microspazio-maxi-comfort-su-marmo.jpg" alt="Articolo su Casa&amp;Clima, microspazio maxi comfort." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-doppia-pagina-su-alluminio-satinato.jpg" alt="Articolo su doppia pagina, impianti da chiudere." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-riviste-di-architettura-su-marmo-carrara.jpg" alt="Articolo su Casa&amp;Clima, VMC." loading="lazy"></button></figure>
        <figure><button class="zoom" aria-label="Ingrandisci immagine" type="button"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/r-servizio-editoriale-casa-clima-su-alluminio-satinato.jpg" alt="Articolo su Casa&amp;Clima, servizio editoriale." loading="lazy"></button></figure>
      </div>
    </div>

    <div class="car" data-car>
      <div class="car-head">
        <div><h3>Cosa dicono i professionisti del cantiere</h3></div>
        <div class="car-ctl"><button type="button" data-prev aria-label="Testimonianza precedente">←</button><output>01 / 07</output><button type="button" data-next aria-label="Testimonianza successiva">→</button></div>
      </div>
      <div class="track quotes" tabindex="0" aria-label="Testimonianze">
        <figure class="q"><p class="q-head">Risultati che durano, zero richiami</p><blockquote>«Da quando collaboriamo con COMPASSiN® abbiamo avuto <b>risultati che durano nel tempo e non siamo mai stati richiamati.</b>»</blockquote><footer><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/t-nereo.jpg" alt="Anthony Nereo, NE.MA Interni" loading="lazy"><div><b>Anthony Nereo</b><span>NE.MA Interni</span></div></footer></figure>
        <figure class="q"><p class="q-head">Risultato finale senza contestazioni</p><blockquote>«Ho raggiunto la soddisfazione personale di realizzare ciò che avevo in mente e la soddisfazione del cliente, che ha sempre apprezzato <b>il risultato finale senza contestazioni.</b>»</blockquote><footer><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/t-spinelli.jpg" alt="Arch. Franco Spinelli, 2af Architetti Associati" loading="lazy"><div><b>Arch. Franco Spinelli</b><span>2af Architetti Associati</span></div></footer></figure>
        <figure class="q"><p class="q-head">Sa sempre cosa proporre ai suoi clienti</p><blockquote>«Ora so sempre come preparare <b>preventivi attendibili</b> per i miei clienti.»</blockquote><footer><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/t-luca-moriggi.jpg" alt="Luca Moriggi, LB Costruzioni" loading="lazy"><div><b>Luca Moriggi</b><span>LB Costruzioni</span></div></footer></figure>
        <figure class="q"><p class="q-head">Nessun limite compositivo</p><blockquote>«Con l'aiuto del tecnico di riferimento non ci sono stati <b>mai limiti alle possibilità compositive.</b>»</blockquote><footer><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/t-de-lorenzo.jpg" alt="Arch. Alberto De Lorenzo" loading="lazy"><div><b>Arch. Alberto De Lorenzo</b></div></footer></figure>
        <figure class="q"><p class="q-head">Non un catalogo: supporto tecnico vero</p><blockquote>«Il valore aggiunto di COMPASSiN è <b>proprio il supporto tecnico.</b> Non è solo un catalogo o una scheda tecnica.»</blockquote><footer><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/t-alessia-rubino.jpg" alt="Arch. Alessia Rubino" loading="lazy"><div><b>Arch. Alessia Rubino</b></div></footer></figure>
        <figure class="q"><p class="q-head">Mandi una foto su WhatsApp e risolvi</p><blockquote>«Ti puoi confrontare anche su WhatsApp: <b>mandi una foto e arrivi velocemente a risolvere il problema.</b>»</blockquote><footer><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/t-paolo-ravasio-record.jpg" alt="Paolo Ravasio, Record sas" loading="lazy"><div><b>Paolo Ravasio</b><span>Record sas</span></div></footer></figure>
        <figure class="q"><p class="q-head">Parli con chi ne capisce, zero errori</p><blockquote>«È bello poter parlare con qualcuno che ne capisce, anziché mandare e-mail o compilare moduli. <b>In questo modo non si sbaglia niente.</b>»</blockquote><footer><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/t-pietro-damiani.jpg" alt="Geom. Pietro Damiani, Res Contract srl" loading="lazy"><div><b>Geom. Pietro Damiani</b><span>Res Contract srl</span></div></footer></figure>
      </div>
      <!-- Slot futuro: widget compatto Trustindex Google -->
    </div>
  </div>
</section>

<!-- LA GRAMMATICA DEL FILO MURO -->
<section class="sec mint">
  <div class="wrap">
    <div class="split">
      <div class="side"><div class="side-in" data-logo-slot="grammatica">
        <p class="eyebrow">Grammatica del filo muro</p>
        <h2>Non esiste la chiusura universale</h2>
      </div></div>
      <div class="main">
        <p class="lead">Botola, sportello, porta: le parole sono sempre le stesse, le situazioni no. Un impianto da raggiungere per la manutenzione, un accesso da usare ogni giorno, uno spazio di risulta da trasformare in funzione: ognuna chiede la sua chiusura. <b>Con una parola generica si arriva quasi sempre a una scelta generica.</b></p>
        <p>Per togliere questa ambiguità <mark>abbiamo dato un ordine al filo muro: la <b>Grammatica del filo muro</b>.</mark> Nomi, funzioni e categorie chiare, per capire cosa il filo muro può risolvere in ogni progetto e in ogni cantiere, e decidere con consapevolezza <em>invece che per approssimazione</em>.</p>
      </div>
    </div>
    <div class="full">
      <p class="swipe-hint" aria-hidden="true">Scorri per vedere tutto →</p>
<div class="cat">
        <div>
          <figure><div class="frame"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-16.jpg" alt="Botola filo muro a soffitto accanto a un taglio di luce." loading="lazy"></div><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
          <div class="txt"><h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2.500 4h13v10h-13z"/><path d="M5 7h8M5 9h8M5 11h8"/></svg>Impianti.</h3><p>Non esiste «l'impianto»: ci sono VMC e condizionatori canalizzati nel controsoffitto, grandi impianti a parete, collettori, centralini, valvole e scatole di derivazione. Ognuno ha la sua chiusura. Botola, anta tecnica o sportello: nessuna vale per tutti.</p></div>
        </div>
        <div>
          <figure><div class="frame"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-17.jpg" alt="Ante filo muro a tutta altezza accanto a una cucina." loading="lazy"></div><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
          <div class="txt"><h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2.500 15.500v-4h4.300V7.200h4.300V2.900h4.400v12.600z"/></svg>Spazi residui.</h3><p>Nicchie, sottoscala, ripostigli in quota: <b>da spazi di risulta a spazi utili</b>, definiti mentre si costruisce.</p></div>
        </div>
        <div>
          <figure><div class="frame"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-18.jpg" alt="Porta filo muro rivestita con la stessa carta da parati della parete." loading="lazy"></div><figcaption class="cap">Foto reale di cantiere, non render.</figcaption></figure>
          <div class="txt"><h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M4.500 15.500v-13h9v13M2.500 15.500h13M11 9v.1"/></svg>Passaggi tra ambienti.</h3><p>Porte filo muro su misura per pareti in cartongesso, anche a tutta altezza. <em>Il passaggio resta, la cornice sparisce.</em></p></div>
        </div>
      </div>
      <p style="margin-top:40px"><a class="btn ghost" href="<?php echo esc_url(home_url('/cosa-risolvi/')); ?>">Scopri cosa puoi risolvere</a></p>
    </div>
  </div>
</section>

<!-- HAI UN PROGETTO O UN CANTIERE -->
<section class="sec dark final-cta">
  <div class="wrap">
    <div class="split">
      <div class="side"><div class="side-in">
        <h2>Hai un progetto o un cantiere in cui vuoi il filo muro?</h2>
      </div></div>
      <div class="main">
        <p class="lead"><b>Non devi già sapere cosa serve:</b> parli con chi progetta e produce. Porti pianta, foto o cronoprogramma e un esperto di cantiere ti ricontatta per il primo confronto tecnico.</p>
      </div>
    </div>
    <div class="full pq"><p>Scegliere la chiusura non è una questione di budget: <b>è una questione di quanto ti costa sbagliare.</b></p></div>
    <div class="who">
      <div>
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2.5 2.5h13v13h-13z"/><path d="M2.5 8h6M11.500 2.500v6M8.500 15.500v-4"/></svg>Se progetti</h3>
        <p>Porti pianta e cantiere. Progettiamo insieme le chiusure su misura e coordiniamo impresa e impiantisti. <b>Il filo muro resta al servizio del tuo progetto</b>, non il contrario.</p>
        <a class="btn outline-dark" href="<?php echo esc_url(home_url('/contatti/?chi=progettista')); ?>">Porta il tuo progetto</a>
      </div>
      <div>
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M2.5 4h13v10h-13z"/><path d="M2.5 7.300h13M2.500 10.700h13M7 4v3.300M11.500 7.300v3.400M7 10.700V14"/></svg>Se costruisci</h3>
        <p>Mandi i dati del cantiere: facciamo diagnosi, definiamo cosa serve e quando per rispettare il progetto. Quando serve, un tecnico risponde: <b>il cantiere non si ferma</b>.</p>
        <a class="btn outline-dark" href="<?php echo esc_url(home_url('/contatti/?chi=impresa')); ?>">Porta il tuo cantiere</a>
      </div>
      <div>
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><circle cx="9" cy="3.500" r="1.500"/><circle cx="3.500" cy="14" r="1.500"/><circle cx="14.500" cy="14" r="1.500"/><path d="M9 5v4M9 9l-4.400 3.900M9 9l4.400 3.900"/></svg>Se coordini cantieri complessi</h3>
        <p><b>Un solo interlocutore</b> dal progetto alla fine lavori per impianti, passaggi e spazi residui. Progettista, impresa e impiantisti allineati: <b>meno fornitori, meno errori</b>.</p>
        <a class="btn outline-dark" href="<?php echo esc_url(home_url('/contatti/?chi=general-contractor')); ?>">Parliamo del tuo cantiere</a>
      </div>
    </div>
  </div>
</section>

<!-- RISORSE -->
<section class="sec">
  <div class="wrap">
    <div class="sec-head">
      <h2>Risorse sul filo muro</h2>
    </div>
    <p class="swipe-hint" aria-hidden="true">Scorri per vedere tutto →</p>
<div class="res">
      <div class="res-card">
        <button type="button" class="rm rm-yt" data-yt="DKvUfMU_jYI" aria-label="Riproduci video: Il filo muro non è solo per le porte"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/youtube-thumb.jpg" alt="Anteprima video: Il filo muro non è solo per le porte" width="480" height="360" loading="lazy"><span class="yt-play" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span></button>
        <p class="yt-note" style="font-size:13px;line-height:1.45;color:var(--graphite);margin-top:8px">Cliccando su Play il video viene caricato da YouTube (Google), che può installare cookie e raccogliere dati. Maggiori informazioni nella <a href="<?php echo esc_url(home_url('/cookie-policy/')); ?>" style="color:var(--accent-dark);text-decoration:underline">cookie policy</a>.</p>
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><rect x="2" y="4" width="14" height="10" rx="2"/><path d="M7.500 6.800l4 2.200-4 2.200z"/></svg>Il filo muro non è solo per le porte</h3>
        <p>Impianti, spazi residui, passaggi tra ambienti: perché oggi <b>il filo muro si decide in progetto</b>, non alla fine.</p>
        <a class="go" href="https://www.youtube.com/@AFILOdiCOMPASSiN" target="_blank" rel="noopener">Guarda tutti i video</a>
      </div>
      <a href="https://ambientecontinuo.com" target="_blank" rel="noopener">
        <span class="rm rm-mag"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/ambi16-cover.jpg" alt="La copertina di AMBiENTECONTiNUO 16." width="800" height="1161" loading="lazy"></span>
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M9 4.500C7.500 3.400 5.200 3 2.500 3v10.500c2.700 0 5 .4 6.500 1.500 1.500-1.100 3.800-1.500 6.500-1.500V3c-2.700 0-5 .4-6.500 1.500z"/><path d="M9 4.500V15"/></svg>AMBiENTECONTiNUO</h3>
        <p>Il magazine su tecnica ed estetica del filo muro. Metodo, cantieri reali e strumenti: <b>non per parlare di noi, ma di come si lavora bene</b>.</p>
        <span class="go">Scopri AMBiENTECONTiNUO</span>
      </a>
      <a class="res-card" href="<?php echo esc_url(home_url('/blog/')); ?>">
        <span class="rm rm-blog"><img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/f-8.jpg" alt="Cantiere a secco in costruzione" loading="lazy"></span>
        <h3 class="hi"><svg class="ic" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 15l.8-3.300L12.500 3 15 5.500l-8.700 8.700z"/><path d="M10.800 4.700l2.500 2.500"/></svg>Blog</h3>
        <p>Articoli tecnici e <b>risposte alle domande reali</b> che arrivano ogni giorno da progetto e cantiere.</p>
        <span class="go">Vai al blog</span>
      </a>
    </div>
  </div>
</section>

<section class="pq-wrap bone">
  <div class="wrap"><div class="pq" style="border-top:0"><p>Veloci, su misura, niente intoppi.</p></div></div>
</section>


<dialog id="lb" aria-label="Immagine ingrandita"><img src="" alt=""></dialog>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script>
(function(){
  var pad=function(n){return (n<10?'0':'')+n};
  var mb=document.getElementById('menu-btn'),menu=document.getElementById('menu');
  // link interni: nel prototipo dicono dove portano
  var toast=document.getElementById('toast'),tt;
  if(toast){
    document.addEventListener('click',function(e){
      var a=e.target.closest('[data-go]');if(!a)return;
      e.preventDefault();if(menu)menu.classList.remove('open');if(mb)mb.setAttribute('aria-expanded','false');
      toast.textContent='Prototipo: questo link porta a '+a.getAttribute('data-go')+'.';
      toast.classList.add('on');clearTimeout(tt);tt=setTimeout(function(){toast.classList.remove('on')},2600);
    });
  }
  // slider mobile Hero (3 foto 4:3)
  var hs=document.querySelector('[data-hslider]');
  if(hs){
    var htr=hs.querySelector('.hero-slider-track'),hdots=[].slice.call(hs.querySelectorAll('.hero-slider-dots button'));
    var setDot=function(i){hdots.forEach(function(b,j){b.setAttribute('aria-current',j===i?'true':'false')})};
    hdots.forEach(function(b,i){b.addEventListener('click',function(){htr.scrollTo({left:i*htr.clientWidth,behavior:'smooth'});setDot(i)})});
    htr.addEventListener('scroll',function(){var i=Math.round(htr.scrollLeft/(htr.clientWidth||1));setDot(Math.max(0,Math.min(hdots.length-1,i)))},{passive:true});
  }
  // caroselli con frecce e contatore
  document.querySelectorAll('[data-car]').forEach(function(c){
    var t=c.querySelector('.track'),out=c.querySelector('output'),n=t.children.length;
    var step=function(){var a=t.children[0],b=t.children[1];return b?b.offsetLeft-a.offsetLeft:a.offsetWidth};
    var upd=function(){var max=t.scrollWidth-t.clientWidth;var i=max>0?Math.round(t.scrollLeft/max*(n-1)):0;out.textContent=pad(i+1)+' / '+pad(n)};
    c.querySelector('[data-prev]').addEventListener('click',function(){t.scrollBy({left:-step(),behavior:'smooth'})});
    c.querySelector('[data-next]').addEventListener('click',function(){t.scrollBy({left:step(),behavior:'smooth'})});
    t.addEventListener('scroll',upd,{passive:true});upd();
  });
  // lightbox su foto e riviste
  var lb=document.getElementById('lb'),li=lb?lb.querySelector('img'):null;
  if(lb&&li){
    document.querySelectorAll('.zoom').forEach(function(b){b.addEventListener('click',function(){
      var im=b.querySelector('img');if(!im)return;li.src=im.src;li.alt=im.alt;
      if(lb.showModal)lb.showModal();else lb.setAttribute('open','');
    })});
    var closeLb=function(){
      if(!lb.open||lb.classList.contains('closing'))return;
      if(rm){lb.close();return}
      lb.classList.add('closing');setTimeout(function(){lb.classList.remove('closing');lb.close()},240);
    };
    lb.addEventListener('click',function(e){if(e.target!==li)closeLb()});
    lb.addEventListener('cancel',function(e){e.preventDefault();closeLb()});
  }
  // barra di progresso lettura
  var prog=document.getElementById('prog');
  if(prog){
    var onS=function(){var m=document.documentElement.scrollHeight-window.innerHeight;prog.style.transform='scaleX('+(m>0?Math.min(1,window.scrollY/m):0)+')'};
    window.addEventListener('scroll',onS,{passive:true});window.addEventListener('resize',onS);onS();
  }
  // facade YouTube leggera (carica iframe solo al click)
  document.querySelectorAll('[data-yt]').forEach(function(btn){
    btn.addEventListener('click',function(){
      var id=btn.getAttribute('data-yt');
      btn.innerHTML='<iframe src="https://www.youtube-nocookie.com/embed/'+id+'?autoplay=1&rel=0" title="Il filo muro non è solo per le porte" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
    },{once:true});
  });
  // scroll-reveal: attivo solo con IntersectionObserver e senza reduced-motion
  var rm=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(!rm&&'IntersectionObserver' in window){
    var els=[].slice.call(document.querySelectorAll('.side-in,.sec-head,.main>*,.dark-head,.tri>div,.cat>div,.res>*,.pq,.car,.errs>figure,.cmp,.band .after-pq,.hcard,.story-cols>*'));
    document.querySelectorAll('.tri,.cat,.res,.errs,.cards-3,.cards-4').forEach(function(g){[].forEach.call(g.children,function(c,i){c.style.transitionDelay=(i*70)+'ms'})});
    els.forEach(function(e){e.classList.add('rv')});
    // foto: entrano solo quando sono caricate E in vista (esclusa hero per LCP istantaneo)
    window.__imgReady=true;
    var ims=[].slice.call(document.querySelectorAll('.err img,.tri figure img,.frame img,.zoom img'));
    var go=function(im){if(im.__done||!(im.__vis&&im.__ld))return;im.__done=true;im.classList.add('is-loaded-visible');setTimeout(function(){im.style.transitionDelay=''},1500)};
    var ld=function(im){im.__ld=true;go(im)};
    var seen=function(im){if(im.__vis)return;im.__vis=true;go(im);setTimeout(function(){ld(im)},2500)};
    ims.forEach(function(im){im.decoding='async';if(im.complete&&im.naturalWidth>0){im.__ld=true}else{im.addEventListener('load',function(){ld(im)});im.addEventListener('error',function(){ld(im)})}});
    [].forEach.call(document.querySelectorAll('.errs,.tri,.cat,.track:not(.quotes)'),function(g){[].forEach.call(g.querySelectorAll('img'),function(im,i){if(i<3)im.style.transitionDelay=(i*90)+'ms'})});
    var iio=new IntersectionObserver(function(en){en.forEach(function(x){if(x.isIntersecting){seen(x.target);iio.unobserve(x.target)}})},{rootMargin:'0px 0px -4% 0px',threshold:.01});
    ims.forEach(function(im){iio.observe(im)});
    var hi=document.querySelector('.hero-photo img');if(hi)seen(hi);
    var isweep=function(){var h=window.innerHeight,w=window.innerWidth;ims.forEach(function(im){if(im.__vis)return;var r=im.getBoundingClientRect();if(r.top<h&&r.bottom>0&&r.left<w&&r.right>0)seen(im)})};
    window.addEventListener('scroll',isweep,{passive:true});
    [].forEach.call(document.querySelectorAll('.track'),function(t){t.addEventListener('scroll',isweep,{passive:true})});
    setTimeout(isweep,700);
    [].forEach.call(document.querySelectorAll('mark'),function(e){e.classList.add('mk');els.push(e)});
    var show=function(e){e.classList.add('in');if(e.matches('.who>div,.res>*'))setTimeout(function(){e.style.transitionDelay='';e.classList.remove('rv')},1100)};
    var io=new IntersectionObserver(function(en){en.forEach(function(x){if(x.isIntersecting){show(x.target);io.unobserve(x.target)}})},{rootMargin:'0px 0px 80px 0px',threshold:.01});
    document.documentElement.classList.add('js-reveal');
    els.forEach(function(e){io.observe(e)});
    // rete di sicurezza: tutto ciò che è sopra il bordo basso dello schermo si mostra comunque
    var sweep=function(){var h=window.innerHeight;els.forEach(function(e){if(!e.classList.contains('in')&&e.getBoundingClientRect().top<h)show(e)})};
    window.addEventListener('scroll',sweep,{passive:true});setTimeout(sweep,600);
    // micro-parallax, solo desktop
    if(window.matchMedia('(min-width:1024px)').matches){
      var pf=[].slice.call(document.querySelectorAll('.hero-photo,.frame'));
      pf.forEach(function(f){f.classList.add('par')});
      document.documentElement.classList.add('js-par');
      var tick=false;
      var par=function(){tick=false;var h=window.innerHeight;pf.forEach(function(f){var r=f.getBoundingClientRect();if(r.bottom<0||r.top>h)return;var t=((r.top+r.height/2)-h/2)/(h/2+r.height/2);f.firstElementChild.style.translate='0 '+(Math.max(-1,Math.min(1,t))*-16).toFixed(1)+'px'})};
      window.addEventListener('scroll',function(){if(!tick){tick=true;requestAnimationFrame(par)}},{passive:true});par();
    }
    // count-up sui numeri della trustbar, una sola volta
    var facts=document.querySelector('.facts-wrap');
    if(facts){
      var fmt=function(n){return String(n).replace(/\B(?=(\d{3})+(?!\d))/g,'.')};
      var cio=new IntersectionObserver(function(en){
        if(!en[0].isIntersecting)return;cio.disconnect();
        [].forEach.call(facts.querySelectorAll('.cnt'),function(c){
          var fin=c.textContent,to=+c.getAttribute('data-to'),t0=null;
          var st=function(t){if(t0===null)t0=t;var k=Math.min(1,(t-t0)/800);c.textContent=k<1?fmt(Math.round(to*(1-Math.pow(1-k,3)))):fin;if(k<1)requestAnimationFrame(st)};
          requestAnimationFrame(st);
        });
      },{threshold:.2});
      cio.observe(facts);
    }
  }
})();
</script>
<?php get_footer(); ?>
