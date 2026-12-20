<?php
/**
 * Template Name: Hobby - Home Workout - jay
 * Template Post Type: page
 * Athletic Pro Edition v4 — Ivory / Ink / Gold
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
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=Fraunces:ital,wght@0,300;0,400;1,300;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ===== HOME WORKOUT (JAY) — Athletic Pro v4 ===== */
.hw {
  --ivory:#F7F4EC; --paper:#FBFAF5;
  --ink:#14120E; --ink-2:#1d1a14; --ink-3:#4A443A;
  --gold:#A8874E; --gold-2:#C4A566; --gold-3:#D4BC8B;
  --line:rgba(168,135,78,.22); --muted:#7A7266;
  --serif:'Fraunces',Georgia,serif; --sans:'Inter',system-ui,sans-serif;
  --display:'Barlow Condensed','Arial Narrow',Impact,sans-serif;
  --ease:cubic-bezier(.22,.8,.2,1);
  background:var(--ivory); color:var(--ink); font-family:var(--sans);
  -webkit-font-smoothing:antialiased; overflow-x:hidden; position:relative;
}
.hw *{box-sizing:border-box}
.hw .wrap{max-width:1200px;margin:0 auto;padding:0 clamp(20px,5vw,64px);position:relative;z-index:2}
.hw .gold-text{background:linear-gradient(120deg,#8f6f3a,var(--gold),var(--gold-3));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent}
.hw .eyebrow{display:inline-flex;align-items:center;gap:10px;font:600 .72rem var(--sans);letter-spacing:.24em;text-transform:uppercase;color:var(--gold)}
.hw .eyebrow::before{content:"";width:28px;height:2px;background:var(--gold)}
.hw h2.title{font-family:var(--display);font-weight:700;text-transform:uppercase;font-size:clamp(2.4rem,6vw,4.4rem);line-height:.95;letter-spacing:-.005em;margin:14px 0 0}
section.hw-sec{padding:clamp(64px,9vw,120px) 0;position:relative}

/* scroll progress */
.hw-progress{position:fixed;top:0;left:0;height:3px;width:100%;transform-origin:0 50%;transform:scaleX(0);background:linear-gradient(90deg,var(--gold),var(--gold-3));z-index:9999}

/* ===== HERO ===== */
.hw-hero{background:var(--ink);color:var(--ivory);padding:clamp(130px,15vw,190px) 0 0;position:relative;overflow:hidden;isolation:isolate}
.hw-hero::before{content:"";position:absolute;inset:0;z-index:-1;
  background:radial-gradient(700px 420px at 85% 20%,rgba(196,165,102,.22),transparent 70%),
             radial-gradient(500px 400px at 5% 90%,rgba(196,165,102,.10),transparent 70%)}
.hw-hero .grid-bg{position:absolute;inset:0;z-index:-1;opacity:.07;
  background-image:linear-gradient(var(--gold-2) 1px,transparent 1px),linear-gradient(90deg,var(--gold-2) 1px,transparent 1px);
  background-size:64px 64px;mask-image:linear-gradient(180deg,#000 30%,transparent)}
.hw-back{position:absolute;top:clamp(92px,10vw,120px);left:clamp(20px,5vw,64px);display:inline-flex;gap:8px;align-items:center;
  font:600 .72rem var(--sans);letter-spacing:.16em;text-transform:uppercase;color:var(--gold-3);text-decoration:none;transition:.3s;z-index:5}
.hw-back:hover{color:#fff;transform:translateX(-4px)}
.hw-hero-grid{display:grid;grid-template-columns:1.25fr .75fr;gap:48px;align-items:end}
.hw-badge{display:inline-flex;align-items:center;gap:10px;padding:8px 16px;border:1px solid rgba(196,165,102,.4);border-radius:99px;
  font:600 .7rem var(--sans);letter-spacing:.2em;text-transform:uppercase;color:var(--gold-3);background:rgba(196,165,102,.08)}
.hw-badge i{width:8px;height:8px;border-radius:50%;background:var(--gold-2);box-shadow:0 0 0 0 rgba(196,165,102,.7);animation:pulse 2s infinite}
@keyframes pulse{70%{box-shadow:0 0 0 12px rgba(196,165,102,0)}100%{box-shadow:0 0 0 0 rgba(196,165,102,0)}}
.hw-hero h1{font-family:var(--display);font-weight:800;text-transform:uppercase;font-size:clamp(4rem,13vw,10.5rem);line-height:.84;letter-spacing:-.01em;margin:26px 0 24px}
.hw-hero h1 .outline{-webkit-text-stroke:2px var(--gold-2);color:transparent}
.hw-hero p.lead{font-size:1.08rem;font-weight:300;line-height:1.8;color:rgba(247,244,236,.72);max-width:520px;margin:0 0 34px}
.hw-cta{display:flex;gap:14px;flex-wrap:wrap}
.hw-btn{display:inline-flex;align-items:center;gap:10px;padding:16px 28px;border-radius:99px;border:0;cursor:pointer;
  font:700 .78rem var(--sans);letter-spacing:.16em;text-transform:uppercase;text-decoration:none;transition:transform .3s var(--ease),box-shadow .3s,background .3s,color .3s}
.hw-btn.primary{background:linear-gradient(135deg,var(--gold),var(--gold-2));color:var(--ink);box-shadow:0 10px 30px -8px rgba(196,165,102,.6)}
.hw-btn.primary:hover{transform:translateY(-3px);box-shadow:0 16px 36px -8px rgba(196,165,102,.8)}
.hw-btn.ghost{background:transparent;color:var(--ivory);border:1px solid rgba(247,244,236,.3)}
.hw-btn.ghost:hover{border-color:var(--gold-2);color:var(--gold-3);transform:translateY(-3px)}

/* hero rep card */
.rep-card{border-radius:28px;padding:30px;background:linear-gradient(160deg,rgba(255,255,255,.08),rgba(255,255,255,.02));
  border:1px solid rgba(196,165,102,.28);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);
  box-shadow:0 30px 70px -30px rgba(0,0,0,.7);text-align:center;margin-bottom:-60px;position:relative;z-index:3}
.rep-card .lbl{font:600 .68rem var(--sans);letter-spacing:.22em;text-transform:uppercase;color:var(--gold-3)}
.rep-card .count{font-family:var(--display);font-weight:800;font-size:clamp(5rem,9vw,7.5rem);line-height:1;margin:6px 0 14px;font-variant-numeric:tabular-nums}
.rep-card .count.bump{animation:bump .3s var(--ease)}
@keyframes bump{50%{transform:scale(1.12)}}
.rep-card .btns{display:flex;gap:10px;justify-content:center}
.rep-card button{flex:1;padding:14px;border-radius:14px;border:1px solid rgba(196,165,102,.35);background:rgba(196,165,102,.1);color:var(--ivory);
  font:700 .75rem var(--sans);letter-spacing:.14em;text-transform:uppercase;cursor:pointer;transition:.25s}
.rep-card button:hover{background:var(--gold-2);color:var(--ink)}
.rep-card button.add{background:var(--gold-2);color:var(--ink)}
.rep-card button.add:hover{background:var(--gold-3)}
.rep-card small{display:block;margin-top:14px;font-size:.7rem;color:rgba(247,244,236,.45)}

/* marquee */
.hw-marquee{margin-top:110px;border-top:1px solid rgba(196,165,102,.25);border-bottom:1px solid rgba(196,165,102,.25);overflow:hidden;padding:18px 0;background:rgba(0,0,0,.25)}
.hw-marquee .track{display:flex;width:max-content;animation:marq 28s linear infinite}
.hw-marquee span{font-family:var(--display);font-weight:700;font-size:1.7rem;text-transform:uppercase;letter-spacing:.06em;color:var(--gold-3);padding:0 28px;display:inline-flex;align-items:center;gap:56px;white-space:nowrap}
.hw-marquee span::after{content:"✦";color:var(--gold);font-size:1rem}
@keyframes marq{to{transform:translateX(-50%)}}

/* ===== STATS ===== */
.hw-stats{padding-top:clamp(100px,12vw,150px)}
.stat-row{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.stat{padding:30px 24px;border-radius:22px;background:var(--paper);border:1px solid var(--line);position:relative;overflow:hidden;transition:transform .4s var(--ease),box-shadow .4s,border-color .4s}
.stat:hover{transform:translateY(-6px);border-color:var(--gold-2);box-shadow:0 24px 50px -24px rgba(20,18,14,.3)}
.stat::after{content:"";position:absolute;left:0;bottom:0;height:3px;width:0;background:linear-gradient(90deg,var(--gold),var(--gold-3));transition:width .6s var(--ease)}
.stat:hover::after{width:100%}
.stat .n{font-family:var(--display);font-weight:800;font-size:clamp(2.8rem,5vw,4rem);line-height:1;display:block;font-variant-numeric:tabular-nums}
.stat .t{display:block;margin-top:10px;font:600 .7rem var(--sans);letter-spacing:.18em;text-transform:uppercase;color:var(--muted)}

/* ===== WORKOUT EXPLORER ===== */
.hw-explorer{background:var(--paper)}
.sec-head{display:flex;justify-content:space-between;align-items:end;gap:24px;flex-wrap:wrap;margin-bottom:44px}
.tabs{display:inline-flex;padding:6px;border-radius:99px;background:var(--ivory);border:1px solid var(--line);gap:4px}
.tabs button{padding:12px 26px;border-radius:99px;border:0;background:transparent;cursor:pointer;color:var(--ink-3);
  font:700 .76rem var(--sans);letter-spacing:.14em;text-transform:uppercase;transition:.3s}
.tabs button.on{background:var(--ink);color:var(--gold-3);box-shadow:0 8px 20px -8px rgba(20,18,14,.5)}
.explore{display:grid;grid-template-columns:.9fr 1.1fr;gap:32px;align-items:stretch}
.ex-media{border-radius:28px;overflow:hidden;background:var(--ink);position:relative;min-height:440px;box-shadow:0 30px 70px -30px rgba(20,18,14,.55)}
.ex-media img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transform:scale(1.06);transition:opacity .6s,transform 1.2s var(--ease)}
.ex-media img.on{opacity:.92;transform:scale(1)}
.ex-media::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 55%,rgba(20,18,14,.85))}
.ex-media .tag{position:absolute;left:24px;bottom:22px;z-index:2;color:var(--ivory)}
.ex-media .tag b{display:block;font-family:var(--display);font-weight:800;font-size:2.6rem;text-transform:uppercase;line-height:1}
.ex-media .tag em{font:600 .7rem var(--sans);font-style:normal;letter-spacing:.2em;text-transform:uppercase;color:var(--gold-3)}
.ex-list{display:flex;flex-direction:column;gap:12px}
.ex-item{display:grid;grid-template-columns:48px 1fr auto;gap:18px;align-items:center;padding:18px 22px;border-radius:18px;background:var(--ivory);border:1px solid var(--line);transition:.35s var(--ease);cursor:pointer}
.ex-item:hover{transform:translateX(6px);border-color:var(--gold-2);background:#fff}
.ex-item.done{background:var(--ink);color:var(--ivory);border-color:var(--ink)}
.ex-item .idx{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;background:var(--ink);color:var(--gold-3);font:800 1.2rem var(--display)}
.ex-item.done .idx{background:var(--gold-2);color:var(--ink)}
.ex-item h4{margin:0 0 4px;font:700 1.35rem var(--display);text-transform:uppercase;letter-spacing:.02em}
.ex-item p{margin:0;font-size:.82rem;color:var(--muted)}
.ex-item.done p{color:rgba(247,244,236,.55)}
.ex-item .sr{font:800 1.5rem var(--display);color:var(--gold);text-align:right;white-space:nowrap}
.ex-item .sr small{display:block;font:600 .6rem var(--sans);letter-spacing:.16em;color:var(--muted);text-transform:uppercase}
.ex-bar{margin-top:6px;height:6px;border-radius:6px;background:rgba(168,135,78,.2);overflow:hidden}
.ex-bar i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--gold),var(--gold-3));transition:width .6s var(--ease)}
.ex-foot{display:flex;justify-content:space-between;font:600 .7rem var(--sans);letter-spacing:.14em;text-transform:uppercase;color:var(--muted);margin-top:8px}

/* ===== TIMER ===== */
.hw-timer{background:var(--ink);color:var(--ivory);overflow:hidden}
.hw-timer::before{content:"";position:absolute;inset:0;background:radial-gradient(600px 400px at 80% 50%,rgba(196,165,102,.16),transparent 70%)}
.timer-grid{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}
.timer-grid p{color:rgba(247,244,236,.68);font-weight:300;line-height:1.8;max-width:440px;margin:20px 0 28px}
.cfg{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;max-width:440px}
.cfg label{display:block;padding:14px;border-radius:16px;border:1px solid rgba(196,165,102,.25);background:rgba(255,255,255,.04)}
.cfg label span{display:block;font:600 .62rem var(--sans);letter-spacing:.18em;text-transform:uppercase;color:var(--gold-3);margin-bottom:6px}
.cfg input{width:100%;background:transparent;border:0;outline:0;color:var(--ivory);font:800 1.7rem var(--display);padding:0}
.ring-box{position:relative;width:min(380px,82vw);aspect-ratio:1;margin:0 auto}
.ring-box svg{width:100%;height:100%;transform:rotate(-90deg)}
.ring-box circle{fill:none;stroke-width:10;stroke-linecap:round}
.ring-box .bg{stroke:rgba(196,165,102,.16)}
.ring-box .fg{stroke:var(--gold-2);stroke-dasharray:691;stroke-dashoffset:0;transition:stroke-dashoffset 1s linear,stroke .4s;filter:drop-shadow(0 0 10px rgba(196,165,102,.6))}
.ring-box.rest .fg{stroke:var(--ivory)}
.ring-in{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center}
.ring-in .ph{font:700 .78rem var(--sans);letter-spacing:.3em;text-transform:uppercase;color:var(--gold-3)}
.ring-in .tm{font-family:var(--display);font-weight:800;font-size:clamp(4.5rem,12vw,6.6rem);line-height:1;font-variant-numeric:tabular-nums}
.ring-in .rd{font-size:.8rem;color:rgba(247,244,236,.55)}
.ring-ctrl{display:flex;gap:12px;justify-content:center;margin-top:28px}

/* ===== WEEK PLANNER ===== */
.week{display:grid;grid-template-columns:repeat(7,1fr);gap:12px}
.day{padding:22px 14px;border-radius:20px;text-align:center;background:var(--paper);border:1px solid var(--line);cursor:pointer;transition:.35s var(--ease);position:relative;user-select:none}
.day:hover{transform:translateY(-6px);border-color:var(--gold-2)}
.day .d{font:700 .7rem var(--sans);letter-spacing:.2em;text-transform:uppercase;color:var(--muted)}
.day .w{font:800 1.25rem var(--display);text-transform:uppercase;margin:14px 0 14px;line-height:1.1;min-height:2.2em;display:flex;align-items:center;justify-content:center}
.day .chk{width:30px;height:30px;border-radius:50%;border:2px solid var(--line);margin:0 auto;display:grid;place-items:center;transition:.3s;color:transparent}
.day.rest{background:transparent;border-style:dashed;cursor:default}
.day.rest .w{color:var(--muted)}
.day.rest .chk{display:none}
.day.done{background:var(--ink);border-color:var(--ink);color:var(--ivory)}
.day.done .chk{background:var(--gold-2);border-color:var(--gold-2);color:var(--ink)}
.day.today::before{content:"TODAY";position:absolute;top:-10px;left:50%;transform:translateX(-50%);padding:3px 10px;border-radius:99px;background:var(--gold);color:#fff;font:700 .58rem var(--sans);letter-spacing:.16em}
.week-sum{margin-top:26px;display:flex;align-items:center;gap:18px}
.week-sum .bar{flex:1;height:8px;border-radius:8px;background:rgba(168,135,78,.2);overflow:hidden}
.week-sum .bar i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--gold),var(--gold-3));transition:width .6s var(--ease)}
.week-sum b{font:800 1.4rem var(--display)}

/* ===== PROGRESSION ===== */
.hw-prog{background:var(--paper)}
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:0;position:relative;counter-reset:s}
.steps::before{content:"";position:absolute;top:34px;left:6%;right:6%;height:2px;background:linear-gradient(90deg,var(--gold),var(--gold-3));opacity:.5}
.step{padding:0 18px;text-align:center;position:relative}
.step .dot{width:68px;height:68px;margin:0 auto 22px;border-radius:50%;display:grid;place-items:center;background:var(--ink);color:var(--gold-3);font:800 1.7rem var(--display);border:4px solid var(--paper);box-shadow:0 0 0 1px var(--gold-2);position:relative;z-index:2;transition:.4s var(--ease)}
.step:hover .dot{transform:scale(1.12);background:var(--gold-2);color:var(--ink)}
.step h4{font:700 1.4rem var(--display);text-transform:uppercase;margin:0 0 8px}
.step p{font-size:.88rem;line-height:1.7;color:var(--ink-3);font-weight:300;margin:0}

/* ===== QUOTE ===== */
.hw-quote{background:var(--ink);color:var(--ivory);text-align:center;overflow:hidden}
.hw-quote::before{content:"“";position:absolute;top:-60px;left:50%;transform:translateX(-50%);font:300 26rem/1 var(--serif);color:rgba(196,165,102,.1)}
.hw-quote blockquote{position:relative;margin:0 auto;max-width:900px;font:300 clamp(1.8rem,4vw,3.1rem)/1.3 var(--serif);letter-spacing:-.02em}
.hw-quote blockquote em{color:var(--gold-2)}

/* ===== STORY ===== */
.story{display:grid;grid-template-columns:.8fr 1.2fr;gap:56px;align-items:start}
.story-cards{display:grid;gap:18px}
.s-card{padding:30px 32px;border-radius:22px;background:var(--paper);border:1px solid var(--line);position:relative;transition:.4s var(--ease)}
.s-card:hover{transform:translateX(8px);border-color:var(--gold-2);box-shadow:0 24px 50px -28px rgba(20,18,14,.35)}
.s-card::before{content:"";position:absolute;left:0;top:28px;bottom:28px;width:3px;border-radius:3px;background:linear-gradient(180deg,var(--gold),var(--gold-3))}
.s-card h4{margin:0 0 10px;font:700 1.5rem var(--display);text-transform:uppercase}
.s-card p{margin:0;font-weight:300;line-height:1.85;color:var(--ink-3);font-size:1rem}

/* reveal */
.hw-js .rv{opacity:0;transform:translateY(36px);transition:opacity .9s var(--ease),transform .9s var(--ease);transition-delay:var(--d,0ms)}
.hw-js .rv.in{opacity:1;transform:none}

/* ===== RESPONSIVE ===== */
@media(max-width:980px){
  .hw-hero-grid,.explore,.timer-grid,.story{grid-template-columns:1fr}
  .rep-card{margin-bottom:-60px}
  .stat-row{grid-template-columns:repeat(2,1fr)}
  .week{grid-template-columns:repeat(4,1fr)}
  .steps{grid-template-columns:repeat(2,1fr);row-gap:40px}
  .steps::before{display:none}
  .ex-media{min-height:300px}
}
@media(max-width:560px){
  .week{grid-template-columns:repeat(2,1fr)}
  .steps{grid-template-columns:1fr}
  .cfg{grid-template-columns:1fr 1fr 1fr}
  .tabs button{padding:10px 16px}
  .ex-item{grid-template-columns:40px 1fr;}
  .ex-item .sr{grid-column:2;text-align:left}
}
@media(prefers-reduced-motion:reduce){
  .hw *,.hw *::before,.hw *::after{animation:none!important;transition:none!important}
  .hw-js .rv{opacity:1;transform:none}
}
</style>

<div class="hw-progress" id="hwProgress"></div>

<main class="hw">

  <!-- HERO -->
  <header class="hw-hero">
    <div class="grid-bg"></div>
    <a href="<?php echo esc_url(home_url('/friends/jay/')); ?>" class="hw-back">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      Back to Jay
    </a>
    <div class="wrap">
      <div class="hw-hero-grid">
        <div>
          <span class="hw-badge rv"><i></i> No Gym · No Excuses</span>
          <h1 class="rv" style="--d:80ms">Home<br><span class="outline">Workout</span><br><span class="gold-text">Discipline.</span></h1>
          <p class="lead rv" style="--d:160ms">Progress takes patience and dedication. Every workout is a step toward becoming a stronger, healthier version of myself.</p>
          <div class="hw-cta rv" style="--d:240ms">
            <a href="#timer" class="hw-btn primary">Start Timer
              <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
            </a>
            <a href="#workouts" class="hw-btn ghost">View Workouts</a>
          </div>
        </div>

        <div class="rep-card rv" style="--d:300ms">
          <span class="lbl">Rep Counter</span>
          <div class="count" id="repCount">0</div>
          <div class="btns">
            <button type="button" id="repReset">Reset</button>
            <button type="button" id="repAdd" class="add">+ Rep</button>
          </div>
          <small>Try it — tap +1 rep or press the spacebar</small>
        </div>
      </div>
    </div>

    <div class="hw-marquee" aria-hidden="true">
      <div class="track">
        <?php for ($i = 0; $i < 2; $i++) : ?>
          <span>Push-ups</span><span>Pull-ups</span><span>Squats</span><span>Planks</span><span>HIIT</span><span>Jump Rope</span><span>Shadow Boxing</span><span>Core</span>
        <?php endfor; ?>
      </div>
    </div>
  </header>

  <!-- STATS -->
  <section class="hw-sec hw-stats">
    <div class="wrap">
      <div class="stat-row">
        <div class="stat rv"><span class="n"><span data-count="4">0</span>x</span><span class="t">Weekly Routine</span></div>
        <div class="stat rv" style="--d:80ms"><span class="n">Calis</span><span class="t">Main Style</span></div>
        <div class="stat rv" style="--d:160ms"><span class="n">Abs</span><span class="t">Main Goal</span></div>
        <div class="stat rv" style="--d:240ms"><span class="n"><span data-count="0">0</span></span><span class="t">Equipment Needed</span></div>
      </div>
    </div>
  </section>

  <!-- WORKOUT EXPLORER -->
  <section class="hw-sec hw-explorer" id="workouts">
    <div class="wrap">
      <div class="sec-head rv">
        <div>
          <span class="eyebrow">My Routine</span>
          <h2 class="title">Top 3 <span class="gold-text">Workouts</span></h2>
        </div>
        <div class="tabs" id="tabs" role="tablist">
          <button type="button" class="on" data-k="abs">Abs</button>
          <button type="button" data-k="chest">Chest</button>
          <button type="button" data-k="back">Back</button>
        </div>
      </div>

      <div class="explore rv">
        <div class="ex-media">
          <img class="on" data-k="abs"   src="<?php echo esc_url($img . 'abshomeworkout.jpg'); ?>"   alt="Abs Home Workout">
          <img data-k="chest" src="<?php echo esc_url($img . 'chesshomeworkout.jpg'); ?>" alt="Chest Home Workout">
          <img data-k="back"  src="<?php echo esc_url($img . 'backhomeworkout.jpg'); ?>"  alt="Back Home Workout">
          <div class="tag"><em id="exSub">Core · Daily Grind</em><b id="exName">Abs Workout</b></div>
        </div>
        <div>
          <div class="ex-list" id="exList"></div>
          <div class="ex-bar"><i id="exBar"></i></div>
          <div class="ex-foot"><span id="exTxt">0 / 4 done</span><span>Tap an exercise to mark done</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- INTERVAL TIMER -->
  <section class="hw-sec hw-timer" id="timer">
    <div class="wrap">
      <div class="timer-grid">
        <div class="rv">
          <span class="eyebrow">HIIT Interval Timer</span>
          <h2 class="title">Work. Rest. <span class="gold-text">Repeat.</span></h2>
          <p>Set your own work and rest time, then go. The same timer I use for my HIIT, jump rope, and core circuits.</p>
          <div class="cfg">
            <label><span>Work (s)</span><input type="number" id="cWork" value="40" min="5" max="300"></label>
            <label><span>Rest (s)</span><input type="number" id="cRest" value="20" min="0" max="300"></label>
            <label><span>Rounds</span><input type="number" id="cRounds" value="8" min="1" max="30"></label>
          </div>
        </div>
        <div class="rv" style="--d:120ms">
          <div class="ring-box" id="ringBox">
            <svg viewBox="0 0 240 240"><circle class="bg" cx="120" cy="120" r="110"/><circle class="fg" id="ringFg" cx="120" cy="120" r="110"/></svg>
            <div class="ring-in">
              <span class="ph" id="tPhase">Ready</span>
              <span class="tm" id="tTime">00:40</span>
              <span class="rd" id="tRound">Round 0 / 8</span>
            </div>
          </div>
          <div class="ring-ctrl">
            <button type="button" class="hw-btn primary" id="tStart">Start</button>
            <button type="button" class="hw-btn ghost" id="tReset">Reset</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- WEEK PLANNER -->
  <section class="hw-sec">
    <div class="wrap">
      <div class="sec-head rv">
        <div>
          <span class="eyebrow">Weekly Split</span>
          <h2 class="title">4x a week. <span class="gold-text">Zero skips.</span></h2>
        </div>
      </div>
      <div class="week rv" id="week"></div>
      <div class="week-sum rv"><div class="bar"><i id="weekBar"></i></div><b id="weekTxt">0 / 4</b></div>
    </div>
  </section>

  <!-- PROGRESSION -->
  <section class="hw-sec hw-prog">
    <div class="wrap">
      <div class="sec-head rv">
        <div>
          <span class="eyebrow">Progressive Overload</span>
          <h2 class="title">How I <span class="gold-text">level up.</span></h2>
        </div>
      </div>
      <div class="steps">
        <div class="step rv"><div class="dot">1</div><h4>Add Reps</h4><p>Same exercise, a few more reps every week.</p></div>
        <div class="step rv" style="--d:100ms"><div class="dot">2</div><h4>Slow Tempo</h4><p>3 seconds down. More time under tension, more muscle.</p></div>
        <div class="step rv" style="--d:200ms"><div class="dot">3</div><h4>Harder Variation</h4><p>Diamond, decline, archer — a tougher version once it gets easy.</p></div>
        <div class="step rv" style="--d:300ms"><div class="dot">4</div><h4>Stay Consistent</h4><p>4x a week. Showing up matters more than the perfect plan.</p></div>
      </div>
    </div>
  </section>

  <!-- QUOTE -->
  <section class="hw-sec hw-quote">
    <div class="wrap">
      <blockquote class="rv">
        <?php if ( !empty($first_para) ) : ?>
          <?php echo $first_para; ?>
        <?php else : ?>
          Progress takes patience and dedication. Every workout is a step toward becoming a <em>stronger, healthier version of myself.</em>
        <?php endif; ?>
      </blockquote>
    </div>
  </section>

  <!-- STORY -->
  <section class="hw-sec">
    <div class="wrap">
      <div class="story">
        <div class="rv">
          <span class="eyebrow">The Why</span>
          <h2 class="title">Why I <span class="gold-text">love</span> it.</h2>
        </div>
        <div class="story-cards">
          <div class="s-card rv">
            <h4>Discipline, no audience</h4>
            <p>Working out at home taught me that discipline is built in the small, quiet moments. No audience, just progress. It's not about the perfect equipment or the biggest space. It's about showing up for yourself every day.</p>
          </div>
          <div class="s-card rv" style="--d:100ms">
            <h4>Pure calisthenics</h4>
            <p>I focus on pure <strong>calisthenics</strong> — push-ups, pull-ups, squats, and core exercises to build my dream abs. No fancy equipment needed. The trick is progressive overload: adding reps, slowing down the tempo, and staying consistent 4x a week.</p>
          </div>
          <div class="s-card rv" style="--d:200ms">
            <h4>Strong and healthy</h4>
            <p>My goal isn't just to look good, but to feel strong and healthy. Cardiovascular health is just as important as building muscle. I mix in jump rope, shadow boxing, and high-intensity interval training (HIIT) to keep my heart rate up and my body guessing.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
(function(){
  'use strict';
  var root=document.documentElement; root.classList.add('hw-js');
  var $=function(s,c){return (c||document).querySelector(s)};
  var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
  var store={
    get:function(k,d){try{var v=localStorage.getItem(k);return v?JSON.parse(v):d}catch(e){return d}},
    set:function(k,v){try{localStorage.setItem(k,JSON.stringify(v))}catch(e){}}
  };

  /* Reveal */
  var io=new IntersectionObserver(function(es){
    es.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target);
      $$('[data-count]',e.target).forEach(countUp); }});
  },{threshold:.12,rootMargin:'0px 0px -40px 0px'});
  $$('.rv').forEach(function(el){io.observe(el)});

  function countUp(el){
    var to=+el.dataset.count,t0=null;
    (function f(t){ if(!t0)t0=t; var p=Math.min((t-t0)/1100,1);
      el.textContent=Math.round(to*(1-Math.pow(1-p,3))); if(p<1)requestAnimationFrame(f);})(performance.now());
  }

  /* Scroll progress */
  var bar=$('#hwProgress');
  function sp(){var h=root.scrollHeight-innerHeight;bar.style.transform='scaleX('+(h>0?scrollY/h:0)+')'}
  addEventListener('scroll',sp,{passive:true}); sp();

  /* Rep counter */
  var rc=$('#repCount'),reps=0;
  function setReps(n){reps=n;rc.textContent=n;rc.classList.remove('bump');void rc.offsetWidth;rc.classList.add('bump')}
  $('#repAdd').onclick=function(){setReps(reps+1)};
  $('#repReset').onclick=function(){setReps(0)};
  addEventListener('keydown',function(e){
    var t=e.target.tagName; if(e.code==='Space'&&t!=='INPUT'&&t!=='BUTTON'&&t!=='TEXTAREA'){
      var r=$('.rep-card').getBoundingClientRect(); if(r.bottom>0&&r.top<innerHeight){e.preventDefault();setReps(reps+1)}}
  });

  /* Workout explorer */
  var DATA={
    abs:{name:'Abs Workout',sub:'Core · Daily Grind',ex:[
      ['Plank','3 sets · hold strong','3×45s'],['Leg Raises','Slow and controlled','3×15'],
      ['Bicycle Crunch','No rushing','3×20'],['Mountain Climbers','Keep the pace high','3×30s']]},
    chest:{name:'Chest Workout',sub:'Push · Strength',ex:[
      ['Push-ups','Chest to the floor','4×15'],['Diamond Push-ups','Triceps + inner chest','3×12'],
      ['Decline Push-ups','Feet elevated','3×12'],['Pike Push-ups','Shoulders','3×10']]},
    back:{name:'Back Workout',sub:'Pull · Posture',ex:[
      ['Pull-ups','Full range of motion','4×8'],['Inverted Rows','Under a sturdy table','3×12'],
      ['Superman Hold','Squeeze the glutes','3×15'],['Reverse Snow Angels','For posture','3×15']]}
  };
  var cur='abs', done=store.get('hw_done',{});
  var list=$('#exList');
  function renderEx(){
    var d=DATA[cur], dn=done[cur]||[];
    $('#exName').textContent=d.name; $('#exSub').textContent=d.sub;
    list.innerHTML=d.ex.map(function(x,i){
      return '<div class="ex-item'+(dn.indexOf(i)>-1?' done':'')+'" data-i="'+i+'"><div class="idx">'+(i+1)+'</div>'+
        '<div><h4>'+x[0]+'</h4><p>'+x[1]+'</p></div><div class="sr">'+x[2]+'<small>Sets × Reps</small></div></div>';
    }).join('');
    $('#exBar').style.width=(dn.length/d.ex.length*100)+'%';
    $('#exTxt').textContent=dn.length+' / '+d.ex.length+' done';
    $$('.ex-media img').forEach(function(im){im.classList.toggle('on',im.dataset.k===cur)});
    $$('#tabs button').forEach(function(b){b.classList.toggle('on',b.dataset.k===cur)});
  }
  $('#tabs').onclick=function(e){var b=e.target.closest('button');if(!b)return;cur=b.dataset.k;renderEx()};
  list.onclick=function(e){
    var it=e.target.closest('.ex-item');if(!it)return;
    var i=+it.dataset.i,a=done[cur]||[],p=a.indexOf(i);
    p>-1?a.splice(p,1):a.push(i); done[cur]=a; store.set('hw_done',done); renderEx();
  };
  renderEx();

  /* Interval timer */
  var C=2*Math.PI*110, fg=$('#ringFg'), box=$('#ringBox');
  fg.style.strokeDasharray=C; fg.style.strokeDashoffset=0;
  var st={run:false,phase:'work',left:0,round:1,total:0,iv:null};
  function cfg(){return{w:Math.max(5,+$('#cWork').value||40),r:Math.max(0,+$('#cRest').value||0),n:Math.max(1,+$('#cRounds').value||8)}}
  function fmt(s){return ('0'+Math.floor(s/60)).slice(-2)+':'+('0'+(s%60)).slice(-2)}
  function paint(){
    var c=cfg();
    $('#tTime').textContent=fmt(st.left);
    $('#tRound').textContent='Round '+(st.run||st.left<c.w?st.round:0)+' / '+c.n;
    $('#tPhase').textContent=st.run?(st.phase==='work'?'Work':'Rest'):(st.done?'Done!':'Ready');
    box.classList.toggle('rest',st.phase==='rest');
    fg.style.strokeDashoffset=st.total?C*(1-st.left/st.total):0;
  }
  function begin(ph){var c=cfg();st.phase=ph;st.total=ph==='work'?c.w:c.r;st.left=st.total;paint()}
  function tick(){
    var c=cfg(); st.left--;
    if(st.left<0){
      if(st.phase==='work'&&c.r>0){begin('rest');if(navigator.vibrate)navigator.vibrate(120);return}
      if(st.round>=c.n){clearInterval(st.iv);st.run=false;st.done=true;st.left=0;$('#tStart').textContent='Start';paint();if(navigator.vibrate)navigator.vibrate([200,100,200]);return}
      st.round++;begin('work');if(navigator.vibrate)navigator.vibrate(120);return;
    }
    paint();
  }
  function reset(){clearInterval(st.iv);st.run=false;st.done=false;st.round=1;begin('work');$('#tStart').textContent='Start';paint()}
  $('#tStart').onclick=function(){
    if(st.run){clearInterval(st.iv);st.run=false;this.textContent='Resume';paint();return}
    if(st.done)reset();
    st.run=true;this.textContent='Pause';paint();st.iv=setInterval(tick,1000);
  };
  $('#tReset').onclick=reset;
  ['cWork','cRest','cRounds'].forEach(function(id){$('#'+id).addEventListener('change',function(){if(!st.run)reset()})});
  reset();

  /* Week planner */
  var PLAN=[['Mon','Abs'],['Tue','Chest'],['Wed',null],['Thu','Back'],['Fri',null],['Sat','HIIT'],['Sun',null]];
  var wk=store.get('hw_week',{}), today=(new Date().getDay()+6)%7, wEl=$('#week');
  function renderWeek(){
    var n=0,t=0;
    wEl.innerHTML=PLAN.map(function(p,i){
      var rest=!p[1],on=!!wk[i]; if(!rest){t++;if(on)n++}
      return '<div class="day'+(rest?' rest':'')+(on?' done':'')+(i===today?' today':'')+'" data-i="'+i+'">'+
        '<div class="d">'+p[0]+'</div><div class="w">'+(p[1]||'Rest')+'</div>'+
        '<div class="chk"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg></div></div>';
    }).join('');
    $('#weekBar').style.width=(n/t*100)+'%'; $('#weekTxt').textContent=n+' / '+t;
  }
  wEl.onclick=function(e){
    var d=e.target.closest('.day');if(!d||d.classList.contains('rest'))return;
    var i=d.dataset.i; wk[i]=!wk[i]; store.set('hw_week',wk); renderWeek();
  };
  renderWeek();
})();
</script>

<?php get_footer(); ?>