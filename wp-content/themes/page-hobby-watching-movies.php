<?php
/**
 * Template Name: Hobby - Watching Movies - jay
 * Template Post Type: page
 * Cinematic Pro Edition v4 — Ivory / Ink / Gold
 */
get_header();

// Dynamic Quote mula sa WordPress Editor
$content = get_the_content();
$first_para = '';
if ( !empty($content) ) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>');
}
$img = get_template_directory_uri() . '/assets/images/';
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Fraunces:ital,wght@0,300;0,400;1,300;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ===== WATCHING MOVIES (JAY) — Cinematic Pro v4 ===== */
.mv{
  --ivory:#F7F4EC; --paper:#FBFAF5;
  --ink:#14120E; --ink-2:#1d1a14; --ink-3:#4A443A;
  --gold:#A8874E; --gold-2:#C4A566; --gold-3:#D4BC8B;
  --line:rgba(168,135,78,.22); --muted:#7A7266;
  --serif:'Fraunces',Georgia,serif; --sans:'Inter',system-ui,sans-serif;
  --cine:'Bebas Neue','Arial Narrow',Impact,sans-serif;
  --ease:cubic-bezier(.22,.8,.2,1);
  background:var(--ivory);color:var(--ink);font-family:var(--sans);
  -webkit-font-smoothing:antialiased;overflow-x:hidden;position:relative;
}
.mv *{box-sizing:border-box}
.mv .wrap{max-width:1200px;margin:0 auto;padding:0 clamp(20px,5vw,64px);position:relative;z-index:2}
.mv .gold-text{background:linear-gradient(120deg,#8f6f3a,var(--gold),var(--gold-3));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent}
.mv .eyebrow{display:inline-flex;align-items:center;gap:10px;font:600 .72rem var(--sans);letter-spacing:.24em;text-transform:uppercase;color:var(--gold)}
.mv .eyebrow::before{content:"";width:28px;height:2px;background:var(--gold)}
.mv h2.title{font-family:var(--cine);font-weight:400;font-size:clamp(2.8rem,7vw,5.4rem);line-height:.95;letter-spacing:.02em;margin:14px 0 0}
.mv section.sec{padding:clamp(64px,9vw,120px) 0;position:relative}

.mv-progress{position:fixed;top:0;left:0;height:3px;width:100%;transform-origin:0 50%;transform:scaleX(0);background:linear-gradient(90deg,var(--gold),var(--gold-3));z-index:9999}

/* ===== HERO ===== */
.mv-hero{background:var(--ink);color:var(--ivory);padding:clamp(140px,16vw,200px) 0 clamp(90px,10vw,140px);position:relative;overflow:hidden;isolation:isolate;text-align:center}
.mv-hero .beam{position:absolute;top:-10%;left:50%;width:140%;height:120%;transform:translateX(-50%);z-index:-1;
  background:conic-gradient(from 180deg at 50% 0%,transparent 160deg,rgba(212,188,139,.20) 175deg,rgba(212,188,139,.04) 180deg,rgba(212,188,139,.20) 185deg,transparent 200deg);
  filter:blur(18px);animation:flicker 6s infinite}
@keyframes flicker{0%,100%{opacity:.9}45%{opacity:.7}50%{opacity:1}55%{opacity:.75}}
.mv-hero::before{content:"";position:absolute;inset:0;z-index:-1;background:radial-gradient(700px 400px at 50% 0%,rgba(196,165,102,.18),transparent 70%)}
.mv-hero .grain{position:absolute;inset:-50%;z-index:-1;opacity:.07;pointer-events:none;animation:grain 1s steps(6) infinite;
  background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>")}
@keyframes grain{0%{transform:translate(0,0)}20%{transform:translate(-3%,2%)}40%{transform:translate(2%,-3%)}60%{transform:translate(-2%,-1%)}80%{transform:translate(3%,3%)}100%{transform:translate(0,0)}}
/* film perforations */
.mv-hero .perf{position:absolute;top:0;bottom:0;width:34px;z-index:1;opacity:.5;
  background:repeating-linear-gradient(180deg,transparent 0 14px,rgba(196,165,102,.55) 14px 34px,transparent 34px 48px);
  -webkit-mask:linear-gradient(90deg,#000 0 14px,transparent 14px);mask:linear-gradient(90deg,#000 0 14px,transparent 14px);background-size:14px 48px;background-repeat:repeat-y;background-position:10px 0}
.mv-hero .perf.l{left:0}.mv-hero .perf.r{right:0;transform:scaleX(-1)}
.mv-back{position:absolute;top:clamp(92px,10vw,120px);left:clamp(56px,6vw,96px);display:inline-flex;gap:8px;align-items:center;font:600 .72rem var(--sans);letter-spacing:.16em;text-transform:uppercase;color:var(--gold-3);text-decoration:none;transition:.3s;z-index:5}
.mv-back:hover{color:#fff;transform:translateX(-4px)}
.mv-badge{display:inline-flex;align-items:center;gap:10px;padding:8px 18px;border:1px solid rgba(196,165,102,.4);border-radius:4px;font:600 .7rem var(--sans);letter-spacing:.28em;text-transform:uppercase;color:var(--gold-3);background:rgba(196,165,102,.08)}
.mv-badge i{width:8px;height:8px;border-radius:50%;background:#d9534f;box-shadow:0 0 10px #d9534f;animation:rec 1.4s infinite}
@keyframes rec{50%{opacity:.25}}
.mv-hero h1{font-family:var(--cine);font-weight:400;font-size:clamp(4.2rem,14vw,11.5rem);line-height:.86;letter-spacing:.03em;margin:28px 0 8px;text-transform:uppercase}
.mv-hero h1 .out{-webkit-text-stroke:2px var(--gold-2);color:transparent}
.mv-hero h1 em{display:block;font:italic 300 clamp(1.8rem,4.6vw,3.4rem)/1.1 var(--serif);letter-spacing:-.02em;text-transform:none;margin-top:14px;
  background:linear-gradient(120deg,var(--gold-2),var(--gold-3));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.mv-hero p.lead{font-size:1.08rem;font-weight:300;line-height:1.85;color:rgba(247,244,236,.72);max-width:620px;margin:26px auto 36px}
.mv-cta{display:flex;gap:14px;flex-wrap:wrap;justify-content:center}
.mv-btn{display:inline-flex;align-items:center;gap:10px;padding:16px 28px;border-radius:4px;border:0;cursor:pointer;font:700 .78rem var(--sans);letter-spacing:.18em;text-transform:uppercase;text-decoration:none;transition:transform .3s var(--ease),box-shadow .3s,background .3s,color .3s}
.mv-btn.primary{background:linear-gradient(135deg,var(--gold),var(--gold-2));color:var(--ink);box-shadow:0 10px 30px -8px rgba(196,165,102,.6)}
.mv-btn.primary:hover{transform:translateY(-3px);box-shadow:0 16px 36px -8px rgba(196,165,102,.8)}
.mv-btn.ghost{background:transparent;color:var(--ivory);border:1px solid rgba(247,244,236,.3)}
.mv-btn.ghost:hover{border-color:var(--gold-2);color:var(--gold-3);transform:translateY(-3px)}

/* marquee */
.mv-marquee{background:var(--ink-2);border-top:1px solid rgba(196,165,102,.25);border-bottom:1px solid rgba(196,165,102,.25);overflow:hidden;padding:16px 0}
.mv-marquee .track{display:flex;width:max-content;animation:marq 30s linear infinite}
.mv-marquee span{font-family:var(--cine);font-size:1.7rem;letter-spacing:.12em;color:var(--gold-3);padding:0 28px;display:inline-flex;align-items:center;gap:56px;white-space:nowrap}
.mv-marquee span::after{content:"🎬";font-size:1rem;filter:grayscale(1) sepia(1) saturate(3) hue-rotate(5deg)}
@keyframes marq{to{transform:translateX(-50%)}}

/* ===== TICKET STUBS ===== */
.stubs{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.stub{position:relative;padding:34px 28px 30px 34px;background:var(--paper);border:1px solid var(--line);
  -webkit-mask:radial-gradient(circle 11px at 0 50%,transparent 98%,#000) left/51% 100% no-repeat,radial-gradient(circle 11px at 100% 50%,transparent 98%,#000) right/51% 100% no-repeat;
  mask:radial-gradient(circle 11px at 0 50%,transparent 98%,#000) left/51% 100% no-repeat,radial-gradient(circle 11px at 100% 50%,transparent 98%,#000) right/51% 100% no-repeat;
  border-radius:14px;transition:transform .4s var(--ease),background .4s}
.stub:hover{transform:translateY(-6px) rotate(-.6deg);background:#fff}
.stub::after{content:"";position:absolute;right:92px;top:16px;bottom:16px;border-right:2px dashed var(--line)}
.stub .lab{font:600 .66rem var(--sans);letter-spacing:.22em;text-transform:uppercase;color:var(--muted)}
.stub .val{font-family:var(--cine);font-size:clamp(2.6rem,4.4vw,3.6rem);line-height:1;margin-top:8px;letter-spacing:.02em}
.stub .adm{position:absolute;right:16px;top:50%;transform:translateY(-50%) rotate(90deg);font:700 .62rem var(--sans);letter-spacing:.3em;color:var(--gold)}

/* ===== NOW SHOWING ===== */
.mv-now{background:var(--ink);color:var(--ivory);overflow:hidden}
.mv-now::before{content:"";position:absolute;inset:0;background:radial-gradient(700px 400px at 50% 0%,rgba(196,165,102,.14),transparent 70%)}
.now-head{display:flex;justify-content:space-between;align-items:end;gap:24px;flex-wrap:wrap;margin-bottom:46px}
.chips{display:flex;gap:8px;flex-wrap:wrap}
.chips button{padding:11px 22px;border-radius:99px;border:1px solid rgba(196,165,102,.35);background:transparent;color:var(--gold-3);cursor:pointer;font:700 .72rem var(--sans);letter-spacing:.16em;text-transform:uppercase;transition:.3s}
.chips button.on,.chips button:hover{background:var(--gold-2);color:var(--ink);border-color:var(--gold-2)}
.posters{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
.poster{position:relative;border-radius:10px;cursor:pointer;transition:transform .5s var(--ease),opacity .4s,filter .4s;transform-style:preserve-3d;outline:none}
.poster.hide{display:none}
.poster .frame{position:relative;aspect-ratio:2/3;border-radius:10px;overflow:hidden;border:1px solid rgba(196,165,102,.35);box-shadow:0 30px 60px -28px rgba(0,0,0,.8);background:#000}
.poster img{width:100%;height:100%;object-fit:cover;display:block;transition:transform 1s var(--ease),filter .6s;filter:saturate(.85) contrast(1.05)}
.poster:hover img,.poster:focus-visible img{transform:scale(1.07);filter:saturate(1.05) contrast(1.05)}
.poster .frame::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 45%,rgba(20,18,14,.95));}
.poster .meta{position:absolute;left:0;right:0;bottom:0;padding:22px;z-index:2}
.poster .meta small{display:block;font:600 .64rem var(--sans);letter-spacing:.22em;text-transform:uppercase;color:var(--gold-3);margin-bottom:6px}
.poster .meta h3{margin:0;font-family:var(--cine);font-weight:400;font-size:2.2rem;letter-spacing:.04em;line-height:1}
.poster .yr{position:absolute;top:16px;right:16px;z-index:2;padding:5px 12px;border-radius:4px;background:rgba(20,18,14,.7);backdrop-filter:blur(6px);font:700 .68rem var(--sans);letter-spacing:.14em;color:var(--gold-3);border:1px solid rgba(196,165,102,.3)}
.poster .watched{position:absolute;top:16px;left:16px;z-index:2;width:34px;height:34px;border-radius:50%;display:none;place-items:center;background:var(--gold-2);color:var(--ink)}
.poster.seen .watched{display:grid}
.poster .stars-mini{margin-top:8px;color:var(--gold-2);letter-spacing:.2em;font-size:.9rem;min-height:1.2em}
.poster .hint{position:absolute;inset:0;z-index:3;display:grid;place-items:center;opacity:0;transition:opacity .4s;background:rgba(20,18,14,.45)}
.poster:hover .hint,.poster:focus-visible .hint{opacity:1}
.poster .hint span{padding:12px 22px;border:1px solid var(--gold-2);border-radius:99px;color:var(--gold-3);font:700 .7rem var(--sans);letter-spacing:.2em;text-transform:uppercase;background:rgba(20,18,14,.6)}

/* ===== PICKER ===== */
.picker{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}
.picker p{font-weight:300;line-height:1.85;color:var(--ink-3);max-width:460px;margin:20px 0 28px}
.reel{border-radius:24px;background:var(--ink);color:var(--ivory);padding:34px;text-align:center;position:relative;overflow:hidden;box-shadow:0 30px 70px -30px rgba(20,18,14,.6);border:1px solid rgba(196,165,102,.3)}
.reel::before{content:"";position:absolute;inset:0;background:radial-gradient(400px 260px at 50% 0%,rgba(196,165,102,.2),transparent 70%)}
.reel .lab{position:relative;font:600 .68rem var(--sans);letter-spacing:.26em;text-transform:uppercase;color:var(--gold-3)}
.reel .win{position:relative;margin:18px 0 26px;height:104px;border-top:1px solid rgba(196,165,102,.3);border-bottom:1px solid rgba(196,165,102,.3);display:grid;place-items:center;overflow:hidden}
.reel .win b{font-family:var(--cine);font-weight:400;font-size:clamp(2.4rem,5vw,3.6rem);letter-spacing:.05em;line-height:1;transition:transform .08s}
.reel .win b.spin{filter:blur(2px);transform:translateY(4px)}
.reel .mv-btn{position:relative}

/* ===== SCREEN (quote) ===== */
.mv-screen{background:var(--ink);color:var(--ivory);padding:clamp(70px,9vw,120px) 0;position:relative;overflow:hidden}
.mv-screen::before,.mv-screen::after{content:"";position:absolute;left:0;right:0;height:clamp(28px,4vw,56px);background:#000;z-index:3}
.mv-screen::before{top:0}.mv-screen::after{bottom:0}
.mv-screen .glow{position:absolute;inset:0;background:radial-gradient(600px 320px at 50% 50%,rgba(196,165,102,.18),transparent 70%)}
.mv-screen blockquote{position:relative;margin:0 auto;max-width:900px;text-align:center;font:300 clamp(1.8rem,4vw,3.1rem)/1.3 var(--serif);letter-spacing:-.02em}
.mv-screen blockquote em{color:var(--gold-2)}
.mv-screen .sub{position:relative;text-align:center;margin-top:26px;font:600 .72rem var(--sans);letter-spacing:.24em;text-transform:uppercase;color:var(--gold-3)}

/* ===== SCENES (why) ===== */
.scenes{display:grid;grid-template-columns:.8fr 1.2fr;gap:56px;align-items:start}
.scene-list{display:grid;gap:18px}
.scene{padding:30px 32px 30px 96px;border-radius:18px;background:var(--paper);border:1px solid var(--line);position:relative;transition:.4s var(--ease)}
.scene:hover{transform:translateX(8px);border-color:var(--gold-2);box-shadow:0 24px 50px -28px rgba(20,18,14,.35)}
.scene .no{position:absolute;left:28px;top:50%;transform:translateY(-50%);width:48px;text-align:center;font-family:var(--cine);font-size:2.6rem;line-height:1;color:var(--gold)}
.scene .no small{display:block;font:700 .55rem var(--sans);letter-spacing:.2em;color:var(--muted);margin-bottom:4px}
.scene h4{margin:0 0 10px;font-family:var(--cine);font-weight:400;font-size:1.8rem;letter-spacing:.04em}
.scene p{margin:0;font-weight:300;line-height:1.85;color:var(--ink-3)}

/* ===== MODAL (ticket) ===== */
.mv-modal{position:fixed;inset:0;z-index:99999;display:none;place-items:center;padding:20px;background:rgba(10,9,7,.82);backdrop-filter:blur(8px)}
.mv-modal.open{display:grid;animation:fade .3s}
@keyframes fade{from{opacity:0}}
.tix{width:min(860px,100%);max-height:92vh;overflow:auto;display:grid;grid-template-columns:.8fr 1.2fr;border-radius:20px;background:var(--ivory);border:1px solid var(--gold-2);box-shadow:0 40px 100px -20px rgba(0,0,0,.8);animation:pop .45s var(--ease)}
@keyframes pop{from{transform:translateY(30px) scale(.96);opacity:0}}
.tix img{width:100%;height:100%;object-fit:cover;display:block;min-height:320px}
.tix .body{padding:36px 34px;position:relative}
.tix .x{position:absolute;top:14px;right:14px;width:38px;height:38px;border-radius:50%;border:1px solid var(--line);background:transparent;cursor:pointer;font-size:1.1rem;color:var(--ink)}
.tix .x:hover{background:var(--ink);color:var(--gold-3)}
.tix small{font:600 .68rem var(--sans);letter-spacing:.24em;text-transform:uppercase;color:var(--gold)}
.tix h3{font-family:var(--cine);font-weight:400;font-size:clamp(2.6rem,5vw,3.8rem);line-height:.95;margin:10px 0 6px;letter-spacing:.03em}
.tix .yrg{color:var(--muted);font-size:.9rem;margin-bottom:24px}
.tix .rl{font:600 .66rem var(--sans);letter-spacing:.22em;text-transform:uppercase;color:var(--muted);margin-bottom:8px}
.stars{display:flex;gap:6px;margin-bottom:24px}
.stars button{background:none;border:0;cursor:pointer;font-size:2rem;line-height:1;color:rgba(168,135,78,.3);transition:.2s;padding:0}
.stars button.on{color:var(--gold)}
.stars button:hover{transform:scale(1.2)}
.tix .mv-btn.seen{width:100%;justify-content:center;border:1px solid var(--ink);background:transparent;color:var(--ink)}
.tix .mv-btn.seen.on{background:var(--ink);color:var(--gold-3)}

/* ===== LIGHTS DOWN ===== */
.mv-lights{position:fixed;right:22px;bottom:22px;z-index:9990;display:inline-flex;align-items:center;gap:10px;padding:13px 20px;border-radius:99px;border:1px solid var(--gold-2);background:var(--ink);color:var(--gold-3);cursor:pointer;font:700 .7rem var(--sans);letter-spacing:.18em;text-transform:uppercase;box-shadow:0 14px 34px -10px rgba(20,18,14,.6);transition:.3s}
.mv-lights:hover{transform:translateY(-3px)}
.mv-dim{position:fixed;inset:0;z-index:9980;pointer-events:none;opacity:0;transition:opacity .8s;
  background:radial-gradient(circle 300px at var(--cx,50%) var(--cy,50%),transparent 0,rgba(10,9,7,.93) 100%)}
.mv-dim.on{opacity:1}

/* reveal */
.mv-js .rv{opacity:0;transform:translateY(36px);transition:opacity .9s var(--ease),transform .9s var(--ease);transition-delay:var(--d,0ms)}
.mv-js .rv.in{opacity:1;transform:none}

/* ===== RESPONSIVE ===== */
@media(max-width:980px){
  .posters{grid-template-columns:repeat(2,1fr)}
  .picker,.scenes{grid-template-columns:1fr}
  .stubs{grid-template-columns:1fr}
  .tix{grid-template-columns:1fr}
  .tix img{max-height:300px}
  .mv-hero .perf{display:none}
  .mv-back{left:clamp(20px,5vw,64px)}
}
@media(max-width:600px){
  .posters{grid-template-columns:1fr}
  .scene{padding:26px 24px 26px 24px}
  .scene .no{position:static;transform:none;text-align:left;margin-bottom:10px;width:auto}
  .mv-lights span{display:none}
}
@media(prefers-reduced-motion:reduce){
  .mv *,.mv *::before,.mv *::after{animation:none!important;transition:none!important}
  .mv-js .rv{opacity:1;transform:none}
}
</style>

<div class="mv-progress" id="mvProgress"></div>
<div class="mv-dim" id="mvDim"></div>
<button type="button" class="mv-lights" id="mvLights" aria-pressed="false">
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18h6M10 22h4M12 2a7 7 0 00-4 12.7c.6.5 1 1.2 1 2V17h6v-.3c0-.8.4-1.5 1-2A7 7 0 0012 2z"/></svg>
  <span id="mvLightsTxt">Lights Down</span>
</button>

<main class="mv">

  <!-- HERO -->
  <header class="mv-hero">
    <div class="beam"></div><div class="grain"></div>
    <div class="perf l"></div><div class="perf r"></div>
    <a href="<?php echo esc_url(home_url('/friends/jay/')); ?>" class="mv-back">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      Back to Jay
    </a>
    <div class="wrap">
      <span class="mv-badge rv"><i></i> Now Showing</span>
      <h1 class="rv" style="--d:80ms">Watching<br><span class="out">Movies</span><em>&amp; Stories.</em></h1>
      <p class="lead rv" style="--d:160ms">Every movie opens a window to a different world, filled with stories, emotions, and experiences that inspire my imagination.</p>
      <div class="mv-cta rv" style="--d:240ms">
        <a href="#now" class="mv-btn primary">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> My Picks
        </a>
        <a href="#picker" class="mv-btn ghost">Movie Night Picker</a>
      </div>
    </div>
  </header>

  <div class="mv-marquee" aria-hidden="true">
    <div class="track">
      <?php for ($i = 0; $i < 2; $i++) : ?>
        <span>Action</span><span>Adventure</span><span>Comedy</span><span>Drama</span><span>Plot Twists</span><span>Cinematography</span><span>Great Stories</span>
      <?php endfor; ?>
    </div>
  </div>

  <!-- TICKET STUBS -->
  <section class="sec">
    <div class="wrap">
      <div class="stubs">
        <div class="stub rv"><div class="lab">Fave Genre</div><div class="val">Action</div><span class="adm">ADMIT ONE</span></div>
        <div class="stub rv" style="--d:100ms"><div class="lab">Fave Setting</div><div class="val">Cinema</div><span class="adm">ADMIT ONE</span></div>
        <div class="stub rv" style="--d:200ms"><div class="lab">Core Value</div><div class="val">Story</div><span class="adm">ADMIT ONE</span></div>
      </div>
    </div>
  </section>

  <!-- NOW SHOWING -->
  <section class="sec mv-now" id="now">
    <div class="wrap">
      <div class="now-head rv">
        <div>
          <span class="eyebrow">Jay's Favorites</span>
          <h2 class="title">Now <span class="gold-text">Showing</span></h2>
        </div>
        <div class="chips" id="chips">
          <button type="button" class="on" data-g="all">All</button>
          <button type="button" data-g="action">Action</button>
          <button type="button" data-g="comedy">Comedy</button>
        </div>
      </div>

      <div class="posters" id="posters">
        <div class="poster rv" tabindex="0" role="button" data-id="rush" data-g="action comedy">
          <div class="frame">
            <img src="<?php echo esc_url($img . 'rushhour.jpg'); ?>" alt="Rush Hour Movie Poster">
            <span class="yr">1998</span><span class="watched">✓</span>
            <div class="hint"><span>View Ticket</span></div>
            <div class="meta"><small>Action &amp; Comedy</small><h3>Rush Hour</h3><div class="stars-mini"></div></div>
          </div>
        </div>
        <div class="poster rv" style="--d:100ms" tabindex="0" role="button" data-id="wick" data-g="action">
          <div class="frame">
            <img src="<?php echo esc_url($img . 'johnwick.jpg'); ?>" alt="John Wick Movie Poster">
            <span class="yr">2014</span><span class="watched">✓</span>
            <div class="hint"><span>View Ticket</span></div>
            <div class="meta"><small>Action Movie</small><h3>John Wick</h3><div class="stars-mini"></div></div>
          </div>
        </div>
        <div class="poster rv" style="--d:200ms" tabindex="0" role="button" data-id="bean" data-g="comedy">
          <div class="frame">
            <img src="<?php echo esc_url($img . 'mrbeansholiday.jpg'); ?>" alt="Mr. Bean's Holiday Movie Poster">
            <span class="yr">2007</span><span class="watched">✓</span>
            <div class="hint"><span>View Ticket</span></div>
            <div class="meta"><small>Comedy Movie</small><h3>Mr. Bean's Holiday</h3><div class="stars-mini"></div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PICKER -->
  <section class="sec" id="picker">
    <div class="wrap">
      <div class="picker">
        <div class="rv">
          <span class="eyebrow">Movie Night</span>
          <h2 class="title">What are we <span class="gold-text">watching?</span></h2>
          <p>Can't decide? Spin the reel and let it choose one of my favorites for tonight.</p>
        </div>
        <div class="reel rv" style="--d:120ms">
          <div class="lab">Tonight's Feature</div>
          <div class="win"><b id="reelTxt">?</b></div>
          <button type="button" class="mv-btn primary" id="spin">Spin the Reel</button>
        </div>
      </div>
    </div>
  </section>

  <!-- SCREEN / QUOTE -->
  <section class="mv-screen">
    <div class="glow"></div>
    <div class="wrap">
      <blockquote class="rv">
        <?php if ( !empty($first_para) ) : ?>
          <?php echo $first_para; ?>
        <?php else : ?>
          Every movie opens a window to a different world, filled with stories, emotions, and <em>experiences that inspire my imagination.</em>
        <?php endif; ?>
      </blockquote>
      <div class="sub rv">— Roll Credits —</div>
    </div>
  </section>

  <!-- SCENES -->
  <section class="sec">
    <div class="wrap">
      <div class="scenes">
        <div class="rv">
          <span class="eyebrow">The Why</span>
          <h2 class="title">Why I <span class="gold-text">love</span> it.</h2>
        </div>
        <div class="scene-list">
          <div class="scene rv">
            <div class="no"><small>SCENE</small>01</div>
            <h4>Escape &amp; Relax</h4>
            <p>Watching movies is one of the things I enjoy during my free time. It allows me to relax, enjoy different stories, and explore different worlds through the screen. For me, movies are not only a source of entertainment. They also inspire my imagination and give me a chance to escape from everyday stress.</p>
          </div>
          <div class="scene rv" style="--d:100ms">
            <div class="no"><small>SCENE</small>02</div>
            <h4>Every Genre</h4>
            <p>I enjoy different movie genres, especially <strong>action, adventure, comedy, and drama</strong>. Each movie gives me a different experience and sometimes teaches valuable lessons about life and human nature.</p>
          </div>
          <div class="scene rv" style="--d:200ms">
            <div class="no"><small>SCENE</small>03</div>
            <h4>The Story Matters</h4>
            <p>A great movie isn't just about visuals or action. It's about the story, the characters, and how they make you feel. I love analyzing plot twists, appreciating good cinematography, and discovering hidden meanings in the films I watch.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<!-- Ticket modal -->
<div class="mv-modal" id="mvModal" aria-hidden="true">
  <div class="tix" role="dialog" aria-modal="true" aria-labelledby="tixTitle">
    <img id="tixImg" src="" alt="">
    <div class="body">
      <button type="button" class="x" id="tixClose" aria-label="Close">✕</button>
      <small id="tixGenre"></small>
      <h3 id="tixTitle"></h3>
      <div class="yrg" id="tixYr"></div>
      <div class="rl">My Rating</div>
      <div class="stars" id="tixStars"></div>
      <button type="button" class="mv-btn seen" id="tixSeen">Mark as Watched</button>
    </div>
  </div>
</div>

<script>
(function(){
  'use strict';
  var root=document.documentElement; root.classList.add('mv-js');
  var $=function(s,c){return (c||document).querySelector(s)};
  var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
  var store={
    get:function(k,d){try{var v=localStorage.getItem(k);return v?JSON.parse(v):d}catch(e){return d}},
    set:function(k,v){try{localStorage.setItem(k,JSON.stringify(v))}catch(e){}}
  };

  /* Reveal */
  var io=new IntersectionObserver(function(es){
    es.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target);} });
  },{threshold:.12,rootMargin:'0px 0px -40px 0px'});
  $$('.rv').forEach(function(el){io.observe(el)});

  /* Scroll progress */
  var bar=$('#mvProgress');
  function sp(){var h=root.scrollHeight-innerHeight;bar.style.transform='scaleX('+(h>0?scrollY/h:0)+')'}
  addEventListener('scroll',sp,{passive:true}); sp();

  /* Movie data */
  var M={
    rush:{t:'Rush Hour',g:'Action & Comedy',y:'1998',i:$('[data-id=rush] img').src},
    wick:{t:'John Wick',g:'Action Movie',y:'2014',i:$('[data-id=wick] img').src},
    bean:{t:"Mr. Bean's Holiday",g:'Comedy Movie',y:'2007',i:$('[data-id=bean] img').src}
  };
  var S=store.get('mv_state',{}); // {id:{r:0-5,seen:bool}}
  function paintCards(){
    $$('.poster').forEach(function(p){
      var s=S[p.dataset.id]||{};
      p.classList.toggle('seen',!!s.seen);
      $('.stars-mini',p).textContent=s.r?new Array(s.r+1).join('★'):'';
    });
  }
  paintCards();

  /* Genre filter */
  $('#chips').onclick=function(e){
    var b=e.target.closest('button');if(!b)return;
    $$('#chips button').forEach(function(x){x.classList.toggle('on',x===b)});
    $$('.poster').forEach(function(p){
      p.classList.toggle('hide',b.dataset.g!=='all'&&p.dataset.g.indexOf(b.dataset.g)<0);
    });
  };

  /* Modal */
  var modal=$('#mvModal'),cur=null,lastFocus=null;
  var starsEl=$('#tixStars');
  starsEl.innerHTML=[1,2,3,4,5].map(function(n){return '<button type="button" data-n="'+n+'" aria-label="'+n+' star">★</button>'}).join('');
  function paintModal(){
    var s=S[cur]||{};
    $$('button',starsEl).forEach(function(b){b.classList.toggle('on',+b.dataset.n<=(s.r||0))});
    var sb=$('#tixSeen');sb.classList.toggle('on',!!s.seen);sb.textContent=s.seen?'✓ Watched':'Mark as Watched';
  }
  function open(id){
    cur=id;var m=M[id];lastFocus=document.activeElement;
    $('#tixImg').src=m.i;$('#tixImg').alt=m.t+' poster';
    $('#tixGenre').textContent=m.g;$('#tixTitle').textContent=m.t;$('#tixYr').textContent=m.y;
    paintModal();modal.classList.add('open');modal.setAttribute('aria-hidden','false');$('#tixClose').focus();
  }
  function close(){modal.classList.remove('open');modal.setAttribute('aria-hidden','true');if(lastFocus)lastFocus.focus()}
  $$('.poster').forEach(function(p){
    p.addEventListener('click',function(){open(p.dataset.id)});
    p.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' '){e.preventDefault();open(p.dataset.id)}});
  });
  $('#tixClose').onclick=close;
  modal.addEventListener('click',function(e){if(e.target===modal)close()});
  addEventListener('keydown',function(e){if(e.key==='Escape'&&modal.classList.contains('open'))close()});
  starsEl.onclick=function(e){
    var b=e.target.closest('button');if(!b)return;
    var n=+b.dataset.n;S[cur]=S[cur]||{};S[cur].r=(S[cur].r===n?0:n);
    if(S[cur].r)S[cur].seen=true;
    store.set('mv_state',S);paintModal();paintCards();
  };
  $('#tixSeen').onclick=function(){
    S[cur]=S[cur]||{};S[cur].seen=!S[cur].seen;store.set('mv_state',S);paintModal();paintCards();
  };

  /* Reel picker */
  var names=Object.keys(M).map(function(k){return M[k].t}),spinning=false;
  $('#spin').onclick=function(){
    if(spinning)return;spinning=true;
    var t=$('#reelTxt'),n=0,total=22+Math.floor(Math.random()*8),delay=55;
    t.classList.add('spin');
    (function step(){
      t.textContent=names[n%names.length];n++;
      if(n<total){delay+=n>14?18:2;setTimeout(step,delay)}
      else{t.classList.remove('spin');spinning=false}
    })();
  };

  /* Lights down (spotlight follows cursor/touch) */
  var dim=$('#mvDim'),btn=$('#mvLights'),on=false;
  function move(x,y){dim.style.setProperty('--cx',x+'px');dim.style.setProperty('--cy',y+'px')}
  addEventListener('pointermove',function(e){if(on)move(e.clientX,e.clientY)});
  btn.onclick=function(){
    on=!on;dim.classList.toggle('on',on);btn.setAttribute('aria-pressed',on);
    $('#mvLightsTxt').textContent=on?'Lights Up':'Lights Down';
    if(on)move(innerWidth/2,innerHeight/2);
  };
})();
</script>

<?php get_footer(); ?>