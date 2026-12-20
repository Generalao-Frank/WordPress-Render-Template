<?php
/**
 * Template Name: Hobby - Listening to Music - jay
 * Template Post Type: page
 * Turntable Editorial Edition v4 — Ivory / Ink / Gold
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
// Audio files: nasa assets/images/ (kasama ng mga cover). Eksaktong pangalan ng file ang nakalagay dito.
$song_anak       = get_template_directory_uri() . '/assets/images/anak.mp3';
$song_mahal      = get_template_directory_uri() . '/assets/images/Mahalmagmahal.mp3';
$song_maghintay  = get_template_directory_uri() . '/assets/images/MAGHINTAY KA LAMANG.mp3';
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,600;1,9..144,300;1,9..144,400&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
/* ===== LISTENING TO MUSIC (JAY) — Turntable Editorial v4 ===== */
.ms{
  --ivory:#F7F4EC; --paper:#FBFAF5;
  --ink:#14120E; --ink-2:#1d1a14; --ink-3:#4A443A;
  --gold:#A8874E; --gold-2:#C4A566; --gold-3:#D4BC8B;
  --line:rgba(168,135,78,.24); --muted:#7A7266;
  --serif:'Fraunces',Georgia,serif; --sans:'Inter',system-ui,sans-serif; --mono:'JetBrains Mono',ui-monospace,monospace;
  --ease:cubic-bezier(.22,.8,.2,1);
  background:var(--ivory);color:var(--ink);font-family:var(--sans);
  -webkit-font-smoothing:antialiased;overflow-x:hidden;position:relative;padding-bottom:90px;
}
.ms *{box-sizing:border-box}
.ms .wrap{max-width:1200px;margin:0 auto;padding:0 clamp(20px,5vw,64px);position:relative;z-index:2}
.ms .gold-text{background:linear-gradient(120deg,#8f6f3a,var(--gold),var(--gold-3));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent}
.ms .tag{font:700 .68rem var(--mono);letter-spacing:.2em;text-transform:uppercase;color:var(--gold)}
.ms h2.title{font-family:var(--serif);font-weight:300;font-size:clamp(2.4rem,5.6vw,4.4rem);line-height:1.02;letter-spacing:-.03em;margin:12px 0 0}
.ms h2.title em{font-style:italic}
.ms section.sec{padding:clamp(60px,8vw,110px) 0;position:relative}
.ms-progress{position:fixed;top:0;left:0;height:3px;width:100%;transform-origin:0 50%;transform:scaleX(0);background:linear-gradient(90deg,var(--gold),var(--gold-3));z-index:9999}

/* paper texture + ambient */
.ms::before{content:"";position:absolute;inset:0;pointer-events:none;z-index:0;
  background:radial-gradient(700px 500px at 90% 0%,rgba(196,165,102,.16),transparent 70%),radial-gradient(600px 500px at 0% 40%,rgba(212,188,139,.12),transparent 70%)}

/* ===== HERO ===== */
.ms-hero{padding:clamp(130px,14vw,180px) 0 clamp(60px,8vw,100px);position:relative}
.ms-back{position:absolute;top:clamp(92px,10vw,120px);left:clamp(20px,5vw,64px);display:inline-flex;gap:8px;align-items:center;font:600 .72rem var(--sans);letter-spacing:.16em;text-transform:uppercase;color:var(--muted);text-decoration:none;transition:.3s;z-index:5}
.ms-back:hover{color:var(--gold);transform:translateX(-4px)}
.ms-hero-grid{display:grid;grid-template-columns:1fr 1fr;gap:clamp(30px,5vw,80px);align-items:center}
.ms-kicker{display:inline-flex;align-items:center;gap:12px;padding:8px 16px 8px 12px;border-radius:99px;background:var(--ink);color:var(--gold-3);font:700 .68rem var(--mono);letter-spacing:.18em;text-transform:uppercase}
.eq{display:inline-flex;gap:2px;align-items:flex-end;height:14px}
.eq i{width:3px;background:var(--gold-2);border-radius:2px;height:30%;animation:eqb 1s ease-in-out infinite;animation-play-state:paused}
.eq i:nth-child(2){animation-delay:.2s}.eq i:nth-child(3){animation-delay:.4s}.eq i:nth-child(4){animation-delay:.1s}
.playing .eq i{animation-play-state:running}
@keyframes eqb{0%,100%{height:25%}50%{height:100%}}
.ms-hero h1{font-family:var(--serif);font-weight:300;font-size:clamp(3.4rem,9vw,7.6rem);line-height:.92;letter-spacing:-.045em;margin:26px 0 22px}
.ms-hero h1 em{font-style:italic;font-weight:400}
.ms-hero p.lead{font-size:1.1rem;font-weight:300;line-height:1.85;color:var(--ink-3);max-width:480px;margin:0 0 32px}
.ms-btn{display:inline-flex;align-items:center;gap:12px;padding:15px 26px 15px 18px;border-radius:99px;border:0;cursor:pointer;font:700 .76rem var(--sans);letter-spacing:.16em;text-transform:uppercase;transition:transform .3s var(--ease),box-shadow .3s}
.ms-btn.primary{background:var(--ink);color:var(--gold-3);box-shadow:0 14px 34px -12px rgba(20,18,14,.6)}
.ms-btn.primary:hover{transform:translateY(-3px)}
.ms-btn .ic{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(135deg,var(--gold),var(--gold-2));color:var(--ink)}

/* turntable */
.deck{position:relative;aspect-ratio:1.05;border-radius:34px;padding:7%;
  background:linear-gradient(160deg,#fff,var(--paper) 55%,#efe9da);
  border:1px solid rgba(255,255,255,.9);
  box-shadow:0 1px 0 #fff inset,0 -2px 0 rgba(168,135,78,.12) inset,0 30px 60px -20px rgba(20,18,14,.3),0 60px 100px -50px rgba(20,18,14,.35)}
.deck::after{content:"";position:absolute;inset:12px;border-radius:24px;border:1px solid var(--line);pointer-events:none}
.deck .knob{position:absolute;bottom:7%;right:7%;display:flex;gap:10px;z-index:3}
.deck .knob i{width:14px;height:14px;border-radius:50%;background:var(--ink);box-shadow:0 0 0 3px var(--paper),0 0 0 4px var(--line)}
.deck .knob i.led{background:var(--line);transition:.3s}
.playing .deck .knob i.led{background:var(--gold-2);box-shadow:0 0 0 3px var(--paper),0 0 12px 3px var(--gold-2)}
.platter{position:relative;width:78%;aspect-ratio:1;border-radius:50%;margin:0;
  background:radial-gradient(circle,#2a261e 0 3%,#14120E 3.5%);
  box-shadow:0 0 0 8px var(--paper),0 0 0 9px var(--line),0 24px 50px -16px rgba(20,18,14,.6)}
.vinyl{position:absolute;inset:0;border-radius:50%;
  background:
    repeating-radial-gradient(circle,transparent 0 3px,rgba(255,255,255,.05) 3px 4px),
    conic-gradient(from 20deg,#14120E,#26221a 12%,#14120E 25%,#2a261e 40%,#14120E 55%,#26221a 70%,#14120E 85%,#2a261e);
  animation:spin 6s linear infinite;animation-play-state:paused}
.playing .vinyl{animation-play-state:running}
@keyframes spin{to{transform:rotate(360deg)}}
.vinyl::after{content:"";position:absolute;inset:0;border-radius:50%;background:conic-gradient(from 0deg,transparent,rgba(255,255,255,.14) 8%,transparent 16%,transparent 50%,rgba(255,255,255,.1) 58%,transparent 66%)}
.label{position:absolute;inset:32%;border-radius:50%;overflow:hidden;border:3px solid var(--gold-2);background:var(--gold)}
.label img{width:100%;height:100%;object-fit:cover;display:block;transition:opacity .5s}
.label::after{content:"";position:absolute;left:50%;top:50%;width:12%;height:12%;border-radius:50%;background:var(--ivory);transform:translate(-50%,-50%);box-shadow:0 0 0 2px rgba(20,18,14,.4)}
.arm{position:absolute;top:8%;right:6%;width:44%;height:8px;z-index:4;transform-origin:92% 50%;transform:rotate(-8deg);transition:transform 1.2s var(--ease)}
.arm::before{content:"";position:absolute;left:0;right:0;top:0;height:6px;border-radius:6px;background:linear-gradient(180deg,#d8d0bd,#8c8470);box-shadow:0 6px 8px -4px rgba(20,18,14,.4)}
.arm::after{content:"";position:absolute;left:-14px;top:-5px;width:22px;height:16px;border-radius:3px;background:var(--ink);transform:rotate(14deg)}
.arm .pivot{position:absolute;right:-18px;top:-14px;width:34px;height:34px;border-radius:50%;background:radial-gradient(circle at 35% 30%,#fff,var(--gold-2));box-shadow:0 4px 10px rgba(20,18,14,.35)}
.playing .arm{transform:rotate(22deg)}

/* ===== STATS ===== */
.rowstats{display:grid;grid-template-columns:repeat(3,1fr);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.rs{padding:34px 28px;display:flex;align-items:center;justify-content:space-between;gap:16px;position:relative;transition:background .4s}
.rs+.rs{border-left:1px solid var(--line)}
.rs:hover{background:rgba(255,255,255,.6)}
.rs .l{font:700 .66rem var(--mono);letter-spacing:.2em;text-transform:uppercase;color:var(--muted)}
.rs .v{font-family:var(--serif);font-weight:300;font-size:clamp(2rem,4vw,3rem);letter-spacing:-.03em;line-height:1.1;margin-top:6px}
.rs .wave{display:flex;gap:3px;align-items:center;height:34px}
.rs .wave i{width:3px;border-radius:3px;background:var(--gold-2);animation:wv 1.4s ease-in-out infinite}
.rs .wave i:nth-child(1){height:30%}.rs .wave i:nth-child(2){height:70%;animation-delay:.1s}.rs .wave i:nth-child(3){height:100%;animation-delay:.2s}.rs .wave i:nth-child(4){height:55%;animation-delay:.3s}.rs .wave i:nth-child(5){height:80%;animation-delay:.4s}
@keyframes wv{50%{transform:scaleY(.4)}}

/* ===== PLAYLIST ===== */
.pl-head{display:flex;justify-content:space-between;align-items:end;gap:20px;flex-wrap:wrap;margin-bottom:40px}
.pl-head p{max-width:380px;font-weight:300;line-height:1.8;color:var(--ink-3);margin:0}
.tracks{border-top:2px solid var(--ink)}
.trk{display:grid;grid-template-columns:56px 84px 1fr auto auto;gap:22px;align-items:center;padding:20px 12px;border-bottom:1px solid var(--line);cursor:pointer;position:relative;transition:background .35s,padding .35s var(--ease);outline:none}
.trk::before{content:"";position:absolute;left:0;top:0;bottom:0;width:0;background:linear-gradient(90deg,rgba(196,165,102,.2),transparent);transition:width .5s var(--ease)}
.trk:hover,.trk:focus-visible{padding-left:24px;background:rgba(255,255,255,.6)}
.trk:hover::before,.trk.on::before{width:100%}
.trk .no{font:700 .9rem var(--mono);color:var(--muted)}
.trk.on .no{color:var(--gold)}
.trk .cov{width:84px;height:84px;border-radius:12px;overflow:hidden;border:1px solid var(--line);box-shadow:0 14px 26px -14px rgba(20,18,14,.5);position:relative}
.trk .cov img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .8s var(--ease)}
.trk:hover .cov img{transform:scale(1.1)}
.trk .nm{position:relative}
.trk .nm small{display:block;font:700 .62rem var(--mono);letter-spacing:.2em;text-transform:uppercase;color:var(--gold);margin-bottom:6px}
.trk .nm h3{margin:0;font-family:var(--serif);font-weight:400;font-size:clamp(1.4rem,3vw,2.2rem);letter-spacing:-.025em;line-height:1.1}
.trk .st{position:relative;display:flex;align-items:center;gap:8px;font:700 .66rem var(--mono);letter-spacing:.18em;text-transform:uppercase;color:var(--muted);min-width:110px;justify-content:flex-end}
.trk.on.playing-t .st{color:var(--gold)}
.trk .heart{position:relative;width:44px;height:44px;border-radius:50%;border:1px solid var(--line);background:transparent;cursor:pointer;display:grid;place-items:center;color:var(--muted);transition:.3s}
.trk .heart:hover{border-color:var(--gold-2);color:var(--gold)}
.trk .heart.on{background:var(--ink);border-color:var(--ink);color:var(--gold-2)}
.trk .heart svg{width:18px;height:18px;fill:currentColor}
.trk .heart.pop{animation:pop .4s var(--ease)}
@keyframes pop{50%{transform:scale(1.3)}}

/* ===== MOOD MIXER ===== */
.ms-mood{background:var(--ink);color:var(--ivory);overflow:hidden;border-radius:40px;margin:0 clamp(10px,2vw,28px)}
.ms-mood::before{content:"";position:absolute;inset:0;background:radial-gradient(700px 400px at 20% 0%,rgba(196,165,102,.18),transparent 70%)}
.mood-grid{display:grid;grid-template-columns:.9fr 1.1fr;gap:clamp(30px,5vw,70px);align-items:center}
.mood-grid p{font-weight:300;line-height:1.8;color:rgba(247,244,236,.68);max-width:420px;margin:18px 0 28px}
.pills{display:flex;flex-wrap:wrap;gap:10px}
.pills button{padding:13px 22px;border-radius:99px;border:1px solid rgba(196,165,102,.4);background:transparent;color:var(--gold-3);cursor:pointer;font:700 .72rem var(--sans);letter-spacing:.16em;text-transform:uppercase;transition:.3s}
.pills button:hover{border-color:var(--gold-2)}
.pills button.on{background:var(--gold-2);color:var(--ink);border-color:var(--gold-2)}
.viz{border-radius:26px;padding:28px;border:1px solid rgba(196,165,102,.3);background:linear-gradient(160deg,rgba(255,255,255,.07),rgba(255,255,255,.02))}
.viz .bars{display:flex;align-items:flex-end;gap:5px;height:200px}
.viz .bars i{flex:1;border-radius:4px 4px 0 0;background:linear-gradient(180deg,var(--gold-3),var(--gold));height:20%;transition:height .25s ease-out}
.viz .meta{display:flex;justify-content:space-between;margin-top:18px;font:700 .68rem var(--mono);letter-spacing:.18em;text-transform:uppercase;color:var(--gold-3)}
.viz .meta b{color:var(--ivory)}
.mood-desc{margin-top:16px;font-family:var(--serif);font-style:italic;font-weight:300;font-size:1.25rem;color:var(--ivory);min-height:2.6em}

/* ===== QUOTE ===== */
.ms-quote{text-align:center}
.ms-quote .mark{font:300 9rem/0.6 var(--serif);color:var(--gold-2);opacity:.5;height:60px}
.ms-quote blockquote{margin:0 auto;max-width:920px;font:300 clamp(1.9rem,4.4vw,3.4rem)/1.25 var(--serif);letter-spacing:-.03em}
.ms-quote blockquote em{color:var(--gold)}
.ms-quote .wavefull{display:flex;justify-content:center;align-items:center;gap:4px;height:44px;margin-top:34px}
.ms-quote .wavefull i{width:3px;border-radius:3px;background:var(--gold-2);opacity:.7;animation:wv 1.6s ease-in-out infinite}

/* ===== SIDES ===== */
.sides{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.side{padding:34px 30px 30px;border-radius:22px;background:var(--paper);border:1px solid var(--line);position:relative;overflow:hidden;transition:transform .45s var(--ease),box-shadow .45s,border-color .45s}
.side:hover{transform:translateY(-8px);border-color:var(--gold-2);box-shadow:0 30px 60px -30px rgba(20,18,14,.35)}
.side .disc{position:absolute;right:-46px;top:-46px;width:130px;height:130px;border-radius:50%;background:repeating-radial-gradient(circle,var(--ink) 0 3px,#2a261e 3px 4px);opacity:.92;transition:transform 1.2s var(--ease)}
.side .disc::after{content:"";position:absolute;inset:38%;border-radius:50%;background:var(--gold-2)}
.side:hover .disc{transform:rotate(180deg)}
.side .sd{font:700 .66rem var(--mono);letter-spacing:.22em;text-transform:uppercase;color:var(--gold)}
.side h4{font-family:var(--serif);font-weight:400;font-size:1.7rem;letter-spacing:-.02em;margin:14px 0 14px;max-width:70%}
.side p{margin:0;font-weight:300;line-height:1.85;color:var(--ink-3);font-size:.98rem}

/* ===== MINI PLAYER ===== */
.mini{position:fixed;left:50%;bottom:18px;transform:translateX(-50%) translateY(140%);z-index:9990;width:min(620px,calc(100% - 28px));display:flex;align-items:center;gap:14px;padding:10px 14px 16px 10px;border-radius:99px;background:rgba(20,18,14,.94);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border:1px solid rgba(196,165,102,.4);box-shadow:0 24px 50px -14px rgba(20,18,14,.7);transition:transform .6s var(--ease)}
.mini.show{transform:translateX(-50%)}
.mini .th{width:46px;height:46px;border-radius:50%;overflow:hidden;border:2px solid var(--gold-2);flex:none;animation:spin 6s linear infinite;animation-play-state:paused}
.playing .mini .th{animation-play-state:running}
.mini .th img{width:100%;height:100%;object-fit:cover;display:block}
.mini .tx{flex:1;min-width:0;color:var(--ivory)}
.mini .tx small{display:block;font:700 .58rem var(--mono);letter-spacing:.2em;text-transform:uppercase;color:var(--gold-3)}
.mini .tx b{display:block;font:400 1.05rem var(--serif);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.mini button{flex:none;width:42px;height:42px;border-radius:50%;border:1px solid rgba(196,165,102,.4);background:transparent;color:var(--gold-3);cursor:pointer;display:grid;place-items:center;transition:.25s}
.mini button:hover{background:var(--gold-2);color:var(--ink)}
.mini button.pp{background:var(--gold-2);color:var(--ink)}
.mini button svg{width:16px;height:16px;fill:currentColor}

.mini .prog{position:absolute;left:30px;right:30px;bottom:7px;height:4px;border-radius:4px;background:rgba(196,165,102,.22);cursor:pointer}
.mini .prog::before{content:"";position:absolute;left:0;right:0;top:-8px;bottom:-8px}
.mini .prog i{display:block;height:100%;width:0;border-radius:4px;background:linear-gradient(90deg,var(--gold),var(--gold-3))}
.mini .tx small span{color:var(--ivory);opacity:.7;margin-left:6px}
.ms-note{position:fixed;left:50%;bottom:92px;transform:translateX(-50%) translateY(20px);z-index:9991;max-width:min(520px,calc(100% - 28px));padding:12px 20px;border-radius:14px;background:var(--ivory);color:var(--ink);border:1px solid var(--gold-2);box-shadow:0 20px 40px -14px rgba(20,18,14,.5);font:500 .82rem var(--sans);opacity:0;pointer-events:none;transition:.4s var(--ease)}
.ms-note.show{opacity:1;transform:translateX(-50%)}

/* reveal */
.ms-js .rv{opacity:0;transform:translateY(34px);transition:opacity .9s var(--ease),transform .9s var(--ease);transition-delay:var(--d,0ms)}
.ms-js .rv.in{opacity:1;transform:none}

/* ===== RESPONSIVE ===== */
@media(max-width:980px){
  .ms-hero-grid,.mood-grid{grid-template-columns:1fr}
  .deck{max-width:520px;margin:0 auto;width:100%}
  .sides{grid-template-columns:1fr}
  .rowstats{grid-template-columns:1fr}
  .rs+.rs{border-left:0;border-top:1px solid var(--line)}
}
@media(max-width:640px){
  .trk{grid-template-columns:36px 64px 1fr 44px;gap:14px}
  .trk .cov{width:64px;height:64px}
  .trk .st{display:none}
  .ms-mood{border-radius:28px}
}
@media(prefers-reduced-motion:reduce){
  .ms *,.ms *::before,.ms *::after{animation:none!important;transition:none!important}
  .ms-js .rv{opacity:1;transform:none}
}
</style>

<div class="ms-progress" id="msProgress"></div>

<main class="ms" id="ms">

  <!-- HERO -->
  <header class="ms-hero">
    <a href="<?php echo esc_url(home_url('/friends/jay/')); ?>" class="ms-back">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      Back to Jay
    </a>
    <div class="wrap">
      <div class="ms-hero-grid">
        <div>
          <span class="ms-kicker rv"><span class="eq"><i></i><i></i><i></i><i></i></span> On Repeat</span>
          <h1 class="rv" style="--d:80ms">Listening<br>to <em class="gold-text">Music</em><br>&amp; Melodies.</h1>
          <p class="lead rv" style="--d:160ms">Music speaks what words cannot express. Every melody brings emotions, memories, and moments that make life meaningful.</p>
          <button type="button" class="ms-btn primary rv" style="--d:240ms" id="heroPlay">
            <span class="ic"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" id="heroIc"><path d="M8 5v14l11-7z"/></svg></span>
            <span id="heroTxt">Spin My Favorites</span>
          </button>
        </div>

        <div class="deck rv" style="--d:200ms" id="deck">
          <div class="platter">
            <div class="vinyl"></div>
            <div class="label">
              <img id="lblImg" src="<?php echo esc_url($img . 'anak.jpg'); ?>" alt="Now spinning album cover">
            </div>
          </div>
          <div class="arm"><span class="pivot"></span></div>
          <div class="knob"><i></i><i class="led"></i></div>
        </div>
      </div>
    </div>
  </header>

  <!-- STATS -->
  <section class="wrap rv">
    <div class="rowstats">
      <div class="rs"><div><div class="l">Fave Genre</div><div class="v">OPM</div></div><div class="wave"><i></i><i></i><i></i><i></i><i></i></div></div>
      <div class="rs"><div><div class="l">Fave Vibe</div><div class="v">Acoustic</div></div><div class="wave"><i></i><i></i><i></i><i></i><i></i></div></div>
      <div class="rs"><div><div class="l">Fave Mood</div><div class="v">Chill</div></div><div class="wave"><i></i><i></i><i></i><i></i><i></i></div></div>
    </div>
  </section>

  <!-- PLAYLIST -->
  <section class="sec" id="playlist">
    <div class="wrap">
      <div class="pl-head rv">
        <div>
          <span class="tag">Side A · Top 3</span>
          <h2 class="title">My <em class="gold-text">Playlist</em></h2>
        </div>
        <p>The three songs I never get tired of. Tap a track to put it on the turntable, and tap the heart to keep your own favorite.</p>
      </div>

      <div class="tracks" id="tracks">
        <div class="trk rv" tabindex="0" data-i="0" data-src="<?php echo esc_url($song_anak); ?>">
          <span class="no">01</span>
          <div class="cov"><img src="<?php echo esc_url($img . 'anak.jpg'); ?>" alt="Anak Album Cover"></div>
          <div class="nm"><small>01 / Favorite Song</small><h3>Anak</h3></div>
          <span class="st"><span class="eq"><i></i><i></i><i></i><i></i></span><span class="stt">Play</span></span>
          <button type="button" class="heart" aria-label="Favorite Anak"><svg viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg></button>
        </div>
        <div class="trk rv" style="--d:80ms" tabindex="0" data-i="1" data-src="<?php echo esc_url($song_mahal); ?>">
          <span class="no">02</span>
          <div class="cov"><img src="<?php echo esc_url($img . 'mahalmagmahal.jpg'); ?>" alt="Mahal Magmahal Album Cover"></div>
          <div class="nm"><small>02 / Favorite Song</small><h3>Mahal Magmahal</h3></div>
          <span class="st"><span class="eq"><i></i><i></i><i></i><i></i></span><span class="stt">Play</span></span>
          <button type="button" class="heart" aria-label="Favorite Mahal Magmahal"><svg viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg></button>
        </div>
        <div class="trk rv" style="--d:160ms" tabindex="0" data-i="2" data-src="<?php echo esc_url($song_maghintay); ?>">
          <span class="no">03</span>
          <div class="cov"><img src="<?php echo esc_url($img . 'maghintaykalamang.jpg'); ?>" alt="Maghintay Ka Lamang Album Cover"></div>
          <div class="nm"><small>03 / Favorite Song</small><h3>Maghintay Ka Lamang</h3></div>
          <span class="st"><span class="eq"><i></i><i></i><i></i><i></i></span><span class="stt">Play</span></span>
          <button type="button" class="heart" aria-label="Favorite Maghintay Ka Lamang"><svg viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg></button>
        </div>
      </div>
    </div>
  </section>

  <!-- MOOD MIXER -->
  <section class="sec ms-mood" id="mood">
    <div class="wrap">
      <div class="mood-grid">
        <div class="rv">
          <span class="tag">Genre Mixer</span>
          <h2 class="title">What's the <em class="gold-text">vibe?</em></h2>
          <p>I listen to a bit of everything. Pick a genre and watch the sound move.</p>
          <div class="pills" id="pills">
            <button type="button" class="on" data-m="opm">OPM</button>
            <button type="button" data-m="acoustic">Acoustic</button>
            <button type="button" data-m="pop">Pop</button>
            <button type="button" data-m="rnb">R&amp;B</button>
          </div>
        </div>
        <div class="viz rv" style="--d:120ms">
          <div class="bars" id="bars"></div>
          <div class="meta"><span>Genre <b id="mName">OPM</b></span><span>Feel <b id="mFeel">Heartfelt</b></span></div>
          <div class="mood-desc" id="mDesc"></div>
        </div>
      </div>
    </div>
  </section>

  <!-- QUOTE -->
  <section class="sec ms-quote">
    <div class="wrap">
      <div class="mark rv">“</div>
      <blockquote class="rv">
        <?php if ( !empty($first_para) ) : ?>
          <?php echo $first_para; ?>
        <?php else : ?>
          Music speaks what words cannot express. Every melody brings emotions, memories, and <em>moments that make life meaningful.</em>
        <?php endif; ?>
      </blockquote>
      <div class="wavefull rv" id="wavefull" aria-hidden="true"></div>
    </div>
  </section>

  <!-- SIDES -->
  <section class="sec" style="padding-top:0">
    <div class="wrap">
      <div class="pl-head rv">
        <div>
          <span class="tag">Liner Notes</span>
          <h2 class="title">Why I <em class="gold-text">love</em> it.</h2>
        </div>
      </div>
      <div class="sides">
        <div class="side rv"><span class="disc"></span><div class="sd">Side A</div><h4>My Free-Time Reset</h4>
          <p>Listening to music is one of my favorite things to do during my free time. It helps me relax, clear my mind, and enjoy the moment. For me, music is more than just entertainment. It helps me express my emotions, improve my mood, and find inspiration in everyday life.</p></div>
        <div class="side rv" style="--d:100ms"><span class="disc"></span><div class="sd">Side B</div><h4>Different Genres</h4>
          <p>I enjoy listening to different genres, especially <strong>pop, OPM, R&amp;B, and acoustic songs</strong>. Each song has its own rhythm and message that makes listening more enjoyable.</p></div>
        <div class="side rv" style="--d:200ms"><span class="disc"></span><div class="sd">Bonus Track</div><h4>My Comfort Zone</h4>
          <p>Music speaks what words cannot express. Every melody brings emotions, memories, and moments that make life meaningful. It's my comfort zone after a long and busy day.</p></div>
      </div>
    </div>
  </section>
</main>

<!-- Mini player -->
<div class="mini" id="mini" aria-live="polite">
  <div class="th"><img id="miniImg" src="<?php echo esc_url($img . 'anak.jpg'); ?>" alt=""></div>
  <div class="tx"><small>Now Spinning <span id="mTime"></span></small><b id="miniTitle">Anak</b></div>
  <div class="prog" id="mProg" role="progressbar" aria-label="Seek"><i id="mBar"></i></div>
  <button type="button" id="mPrev" aria-label="Previous"><svg viewBox="0 0 24 24"><path d="M6 6h2v12H6zm3.500 6L18 18V6z"/></svg></button>
  <button type="button" class="pp" id="mPP" aria-label="Play or pause"><svg viewBox="0 0 24 24" id="mPPic"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg></button>
  <button type="button" id="mNext" aria-label="Next"><svg viewBox="0 0 24 24"><path d="M16 6h2v12h-2zM6 18l8.500-6L6 6z"/></svg></button>
</div>
<div class="ms-note" id="msNote" role="status"></div>

<script>
(function(){
  'use strict';
  var root=document.documentElement; root.classList.add('ms-js');
  var $=function(s,c){return (c||document).querySelector(s)};
  var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
  var ms=$('#ms');
  var reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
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
  var bar=$('#msProgress');
  function sp(){var h=root.scrollHeight-innerHeight;bar.style.transform='scaleX('+(h>0?scrollY/h:0)+')'}
  addEventListener('scroll',sp,{passive:true}); sp();

  /* Turntable + real audio */
  var T=$$('.trk').map(function(el){
    return {el:el,title:$('h3',el).textContent,img:$('img',el).src,src:el.getAttribute('data-src')||''};
  });
  var cur=0,playing=false,loaded=-1;
  var audio=new Audio(); audio.preload='none';
  var hearts=store.get('ms_hearts',{});
  var toastT;
  function toast(msg){var n=$('#msNote');n.textContent=msg;n.classList.add('show');clearTimeout(toastT);toastT=setTimeout(function(){n.classList.remove('show')},5000)}
  function fmt(s){if(!isFinite(s)||s<0)return '0:00';s=Math.floor(s);return Math.floor(s/60)+':'+('0'+(s%60)).slice(-2)}
  function render(){
    ms.classList.toggle('playing',playing);
    document.getElementById('mini').classList.toggle('playing',playing);
    var t=T[cur];
    $('#lblImg').src=t.img;$('#miniImg').src=t.img;$('#miniTitle').textContent=t.title;
    $('#heroTxt').textContent=playing?'Pause Turntable':'Spin My Favorites';
    $('#heroIc').innerHTML=playing?'<path d="M6 5h4v14H6zm8 0h4v14h-4z"/>':'<path d="M8 5v14l11-7z"/>';
    $('#mPPic').innerHTML=playing?'<path d="M6 5h4v14H6zm8 0h4v14h-4z"/>':'<path d="M8 5v14l11-7z"/>';
    T.forEach(function(x,i){
      x.el.classList.toggle('on',i===cur);
      x.el.classList.toggle('playing-t',i===cur&&playing);
      $('.stt',x.el).textContent=(i===cur&&playing)?'Spinning':'Play';
      var eq=$('.eq',x.el); eq.style.visibility=(i===cur&&playing)?'visible':'hidden';
      $('.heart',x.el).classList.toggle('on',!!hearts[i]);
    });
  }
  function loadTrack(i){
    cur=(i+T.length)%T.length;
    if(loaded!==cur){audio.src=T[cur].src;loaded=cur;$('#mBar').style.width='0%';$('#mTime').textContent=''}
  }
  function play(){
    $('#mini').classList.add('show');
    var p=audio.play();
    if(p&&p.catch)p.catch(function(){
      playing=false;render();
      toast('Hindi ma-play ang audio. I-check kung nasa assets/audio ng theme ang mp3 file at tama ang pangalan.');
    });
  }
  function select(i,autoplay){loadTrack(i);render();if(autoplay)play()}
  function toggle(){ if(audio.paused)play(); else audio.pause(); }

  audio.addEventListener('play',function(){playing=true;render()});
  audio.addEventListener('pause',function(){playing=false;render()});
  audio.addEventListener('ended',function(){select(cur+1,true)});
  audio.addEventListener('timeupdate',function(){
    if(audio.duration){
      $('#mBar').style.width=(audio.currentTime/audio.duration*100)+'%';
      $('#mTime').textContent='· '+fmt(audio.currentTime)+' / '+fmt(audio.duration);
    }
  });
  $('#mProg').addEventListener('click',function(e){
    if(!audio.duration)return;
    var r=this.getBoundingClientRect();
    audio.currentTime=audio.duration*Math.min(1,Math.max(0,(e.clientX-r.left)/r.width));
  });

  T.forEach(function(x,i){
    x.el.addEventListener('click',function(e){
      if(e.target.closest('.heart'))return;
      if(cur===i&&playing){audio.pause()}else if(cur===i&&loaded===i){play()}else select(i,true);
    });
    x.el.addEventListener('keydown',function(e){
      if(e.target!==x.el)return;
      if(e.key==='Enter'||e.key===' '){e.preventDefault();x.el.click()}
    });
    $('.heart',x.el).addEventListener('click',function(e){
      e.stopPropagation();hearts[i]=!hearts[i];store.set('ms_hearts',hearts);
      this.classList.remove('pop');void this.offsetWidth;this.classList.add('pop');render();
    });
  });
  $('#heroPlay').onclick=toggle;
  $('#mPP').onclick=toggle;
  $('#mPrev').onclick=function(){select(cur-1,true)};
  $('#mNext').onclick=function(){select(cur+1,true)};
  $('#deck').addEventListener('click',toggle);
  $('#deck').style.cursor='pointer';
  loadTrack(0);
  render();

  /* Genre mixer visualizer */
  var MOODS={
    opm:{n:'OPM',f:'Heartfelt',s:.9,d:'Songs that sound like home — warm, honest, and close to the heart.',w:[.5,.7,.9,.6,.8]},
    acoustic:{n:'Acoustic',f:'Calm',s:.55,d:'Just strings and a voice. Slow down and breathe.',w:[.3,.45,.6,.4,.5]},
    pop:{n:'Pop',f:'Bright',s:1.3,d:'Catchy, upbeat and easy to sing along to.',w:[.7,.95,.8,1,.75]},
    rnb:{n:'R&B',f:'Smooth',s:.75,d:'Smooth grooves for late evenings.',w:[.45,.8,.65,.9,.55]}
  };
  var N=28,barsEl=$('#bars'),m=MOODS.opm,t0=0;
  barsEl.innerHTML=new Array(N+1).join('<i></i>');
  var bi=$$('i',barsEl);
  var vizVisible=true;
  new IntersectionObserver(function(es){vizVisible=es[0].isIntersecting},{threshold:0}).observe(barsEl);
  (function loop(t){
    if(vizVisible&&!reduce){
      t0=t/1000*m.s;
      for(var i=0;i<N;i++){
        var w=m.w[i%m.w.length];
        var v=.5+.5*Math.sin(t0*3+i*.55)*Math.cos(t0*1.3+i*.21);
        bi[i].style.height=(12+Math.abs(v)*88*w)+'%';
      }
    }
    requestAnimationFrame(loop);
  })(0);
  if(reduce)bi.forEach(function(b,i){b.style.height=(25+(i*37)%60)+'%'});
  function setMood(k){
    m=MOODS[k];$('#mName').textContent=m.n;$('#mFeel').textContent=m.f;$('#mDesc').textContent=m.d;
    $$('#pills button').forEach(function(b){b.classList.toggle('on',b.dataset.m===k)});
  }
  $('#pills').onclick=function(e){var b=e.target.closest('button');if(b)setMood(b.dataset.m)};
  setMood('opm');

  /* Decorative wave under quote */
  var wf=$('#wavefull'),h='';
  for(var i=0;i<64;i++){var ht=10+Math.abs(Math.sin(i*.45)*Math.cos(i*.13))*90;h+='<i style="height:'+ht.toFixed(0)+'%;animation-delay:'+(i*60)+'ms"></i>'}
  wf.innerHTML=h;
})();
</script>

<?php get_footer(); ?>