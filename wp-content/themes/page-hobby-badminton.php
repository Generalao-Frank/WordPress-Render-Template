<?php
/**
 * Template Name: Hobby - Badminton - jay
 * Template Post Type: page
 * Court Edition v4 — Interactive Shot Arsenal, Reflex Challenge, Bento Gallery + Lightbox
 */
get_header();

/* ---------- Dynamic quote from the WordPress editor ---------- */
$content    = get_the_content();
$first_para = '';
if ( ! empty( $content ) ) {
    $parts      = explode( '</p>', $content );
    $first_para = trim( wp_kses( $parts[0], array( 'em' => array(), 'strong' => array(), 'i' => array(), 'b' => array() ) ) );
}
$fallback_quote = 'Badminton is more than just a game. It is about speed, discipline, and the determination to give every <em>shot your best.</em>';

/* ---------- EDIT HERE: player profile ---------- */
$profile = array(
    array( 'label' => 'Playing Style',    'value' => 'Explosive' ),
    array( 'label' => 'Signature Shot',   'value' => 'Jump Smash' ),
    array( 'label' => 'Endurance Level',  'value' => 'High' ),
);

/* EDIT HERE: skill levels (0–100) */
$skills = array(
    array( 'name' => 'Smash Power',      'val' => 92 ),
    array( 'name' => 'Footwork',         'val' => 88 ),
    array( 'name' => 'Stamina',          'val' => 90 ),
    array( 'name' => 'Court Awareness',  'val' => 85 ),
    array( 'name' => 'Composure',        'val' => 82 ),
);

/* EDIT HERE: shot arsenal (path = trajectory on the court, viewBox 600x280) */
$shots = array(
    array(
        'id' => 'smash', 'name' => 'Jump Smash', 'tag' => 'The finisher',
        'path' => 'M130 140 Q320 112 480 86',
        'desc' => 'Launched from the air for a steep, downward angle. It is the shot that ends rallies — power built from timing, core strength and a clean snap of the wrist.',
        'meta' => array( 'Tempo' => 'Explosive', 'Angle' => 'Steep', 'Goal' => 'Finish the point' ),
    ),
    array(
        'id' => 'drop', 'name' => 'Drop Shot', 'tag' => 'The deception',
        'path' => 'M95 160 Q210 70 335 124',
        'desc' => 'Same preparation as a smash, but softly played so the shuttle dies just over the net. It pulls the opponent forward and breaks their rhythm.',
        'meta' => array( 'Tempo' => 'Soft', 'Angle' => 'Shallow', 'Goal' => 'Disrupt rhythm' ),
    ),
    array(
        'id' => 'clear', 'name' => 'Clear', 'tag' => 'The reset',
        'path' => 'M100 140 Q330 20 550 150',
        'desc' => 'A high, deep shot to the back of the court. It buys time, resets the rally and drags the opponent away from the net.',
        'meta' => array( 'Tempo' => 'Controlled', 'Angle' => 'High arc', 'Goal' => 'Gain time' ),
    ),
    array(
        'id' => 'kill', 'name' => 'Net Kill', 'tag' => 'The ambush',
        'path' => 'M270 70 Q305 120 365 214',
        'desc' => 'A quick, sharp push at the net when the lift comes up loose. It is all reflexes — see it early, commit fast, finish clean.',
        'meta' => array( 'Tempo' => 'Instant', 'Angle' => 'Sharp down', 'Goal' => 'Punish weak lifts' ),
    ),
);

/* EDIT HERE: gallery */
$img_base = get_template_directory_uri() . '/assets/images/';
$gallery  = array(
    array( 'src' => $img_base . 'bd1.jpg',          'alt' => 'Badminton in action',        'cap' => 'With the IT Team' ),
    array( 'src' => $img_base . 'jaybadminton.jpg', 'alt' => 'Jay playing badminton',      'cap' => 'Game face' ),
    array( 'src' => $img_base . 'bd2.jpg',          'alt' => 'Badminton rally',            'cap' => 'With the IT Team' ),
);

/* EDIT HERE: story pillars */
$pillars = array(
    array( 'k' => 'Discipline', 'h' => 'A sport that sharpens body and mind',
           't' => "Badminton has become more than just a sport to me — it's a discipline that sharpens both the body and the mind. Every session on the court is a test of explosive power, agile footwork, and cardiovascular endurance, pushing me to perform at my highest level." ),
    array( 'k' => 'Strategy',   'h' => 'Anticipate, control, dictate',
           't' => "What sets badminton apart is its strategic depth. It's not just about speed — it's about court awareness, shot selection, and reading your opponent's next move before they even make it. Great players don't just react; they anticipate, control the tempo, and dictate the flow of every rally." ),
    array( 'k' => 'Composure',  'h' => 'Calm under pressure',
           't' => "Under pressure, badminton teaches composure. Whether I'm down match point or in the middle of a long rally, the sport forces me to stay focused, breathe through the tension, and execute with precision when it matters most. That mental resilience carries over into every part of my life." ),
    array( 'k' => 'Precision',  'h' => 'Every point is earned',
           't' => "Every rally is a small battle, and every point is earned through discipline and execution. From a powerful jump smash to a delicate drop shot, every move has a purpose — and that's what makes badminton truly beautiful. It's a sport that never stops challenging me, and that's exactly why I keep coming back." ),
);
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;1,9..144,300&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ===== HOBBY: BADMINTON — Court Edition v4 ===== */
.bd-page{
  --ivory:#F7F4EC; --paper:#FBFAF5; --ink:#14120E; --ink-2:#2A261E; --ink-3:#4A443A;
  --gold:#A8874E; --gold-2:#C4A566; --gold-3:#D4BC8B; --muted:#7A7266;
  --line:rgba(168,135,78,.18);
  --serif:'Fraunces',Georgia,serif; --sans:'Inter',system-ui,sans-serif;
  --ease:cubic-bezier(.22,.8,.2,1); --out:cubic-bezier(.16,1,.3,1);
  --sh-1:0 1px 0 rgba(255,255,255,.9) inset,0 2px 4px rgba(20,18,14,.04),0 10px 28px -10px rgba(20,18,14,.14),0 24px 48px -24px rgba(20,18,14,.18);
  --sh-2:0 1px 0 rgba(255,255,255,.95) inset,0 4px 8px rgba(20,18,14,.06),0 18px 44px -12px rgba(20,18,14,.2),0 44px 80px -40px rgba(20,18,14,.26);
  --gold-grad:linear-gradient(135deg,#8f6f3a,var(--gold),var(--gold-2),var(--gold-3));
  background:var(--ivory);color:var(--ink);font-family:var(--sans);
  -webkit-font-smoothing:antialiased;overflow-x:hidden;position:relative;min-height:100vh;
}
.bd-page *{box-sizing:border-box}
.bd-page::before{
  content:"";position:fixed;inset:0;pointer-events:none;z-index:0;
  background:
    radial-gradient(600px 400px at 12% 6%,rgba(196,165,102,.12),transparent 70%),
    radial-gradient(520px 420px at 88% 14%,rgba(212,188,139,.12),transparent 70%),
    radial-gradient(700px 500px at 50% 100%,rgba(196,165,102,.07),transparent 70%);
}
.bd-page img{max-width:100%}
.bd-wrap{max-width:1160px;margin:0 auto;padding:0 clamp(20px,5vw,72px);position:relative;z-index:2}
.bd-grad{font-style:italic;background:var(--gold-grad);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent}
.bd-eyebrow{display:inline-flex;align-items:center;gap:12px;font-size:.72rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);margin-bottom:22px}
.bd-eyebrow::before{content:"";width:34px;height:1px;background:var(--gold)}
.bd-h2{font-family:var(--serif);font-weight:300;font-size:clamp(2.1rem,4.4vw,3.4rem);line-height:1.08;letter-spacing:-.02em;margin:0 0 14px}
.bd-sub{font-size:1.02rem;font-weight:300;line-height:1.8;color:var(--ink-3);max-width:560px;margin:0}
.bd-section{padding:clamp(64px,8vw,120px) 0}

/* progress + cursor */
.bd-progress{position:fixed;top:0;left:0;height:3px;width:100%;transform-origin:0 50%;transform:scaleX(0);background:var(--gold-grad);z-index:9999;box-shadow:0 0 12px rgba(196,165,102,.7)}
.bd-glow{position:fixed;width:380px;height:380px;border-radius:50%;background:radial-gradient(circle,rgba(168,135,78,.13),transparent 70%);pointer-events:none;z-index:1;left:0;top:0;will-change:transform}

/* back link */
.bd-back{position:absolute;top:clamp(90px,10vw,128px);left:clamp(20px,5vw,72px);z-index:10;display:inline-flex;align-items:center;gap:8px;font-size:.74rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);text-decoration:none;transition:color .3s,transform .3s}
.bd-back:hover{color:var(--gold);transform:translateX(-4px)}

/* HERO */
.bd-hero{padding:clamp(150px,16vw,220px) 0 clamp(50px,7vw,90px);position:relative}
.bd-hero-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(32px,5vw,72px);align-items:center}
.bd-hero h1{font-family:var(--serif);font-weight:300;font-size:clamp(3rem,6.6vw,5.8rem);line-height:1.02;letter-spacing:-.035em;margin:0 0 26px}
.bd-hero .desc{font-size:1.1rem;font-weight:300;line-height:1.85;color:var(--ink-3);max-width:560px;margin:0 0 34px}
.bd-cta{display:flex;flex-wrap:wrap;gap:14px}
.bd-btn{display:inline-flex;align-items:center;gap:10px;padding:15px 28px;border-radius:999px;font:600 .78rem/1 var(--sans);letter-spacing:.14em;text-transform:uppercase;text-decoration:none;cursor:pointer;border:1px solid transparent;transition:transform .35s var(--out),box-shadow .35s var(--ease),background .3s,color .3s}
.bd-btn.primary{background:var(--ink);color:var(--ivory);box-shadow:0 14px 30px -12px rgba(20,18,14,.5)}
.bd-btn.primary:hover{transform:translateY(-3px);box-shadow:0 20px 36px -12px rgba(20,18,14,.55);background:#2a2418}
.bd-btn.ghost{background:rgba(255,255,255,.6);color:var(--ink);border-color:var(--line);backdrop-filter:blur(8px)}
.bd-btn.ghost:hover{transform:translateY(-3px);border-color:var(--gold);color:var(--gold)}
.bd-btn:focus-visible,.bd-tab:focus-visible,.bd-lb button:focus-visible{outline:2px solid var(--gold);outline-offset:3px}

.bd-court-card{position:relative;padding:18px;border-radius:30px;background:linear-gradient(160deg,rgba(255,255,255,.95),rgba(247,244,236,.7));border:1px solid rgba(255,255,255,.9);box-shadow:var(--sh-2);transform-style:preserve-3d;animation:bdFloat 7s ease-in-out infinite}
@keyframes bdFloat{0%,100%{translate:0 0}50%{translate:0 -12px}}
.bd-court-card svg.court{display:block;width:100%;height:auto;border-radius:18px}
.bd-badge{position:absolute;top:-26px;right:-18px;width:88px;height:88px;border-radius:24px;display:grid;place-items:center;color:var(--gold);background:linear-gradient(160deg,#fff,var(--ivory));box-shadow:var(--sh-2);border:1px solid rgba(255,255,255,.9);transform:translateZ(50px) rotate(8deg)}
.bd-badge svg{width:46px;height:46px;filter:drop-shadow(0 4px 10px rgba(168,135,78,.4))}
.bd-court-tag{position:absolute;left:30px;bottom:-16px;padding:10px 18px;border-radius:999px;background:var(--ink);color:var(--ivory);font-size:.68rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;box-shadow:0 12px 24px -10px rgba(20,18,14,.5)}
.bd-court-tag b{color:var(--gold-3);font-weight:600}

/* MARQUEE */
.bd-marquee{overflow:hidden;border-block:1px solid var(--line);background:rgba(255,255,255,.45);backdrop-filter:blur(6px);position:relative;z-index:2}
.bd-track{display:flex;gap:48px;width:max-content;padding:20px 0;animation:bdMarq 36s linear infinite}
.bd-marquee:hover .bd-track{animation-play-state:paused}
.bd-track span{font-family:var(--serif);font-weight:300;font-size:1.5rem;color:var(--ink-2);white-space:nowrap;display:inline-flex;align-items:center;gap:48px}
.bd-track span::after{content:"◆";font-size:.6rem;color:var(--gold-2)}
@keyframes bdMarq{to{transform:translateX(-50%)}}

/* PROFILE */
.bd-profile-grid{display:grid;grid-template-columns:1fr 1.15fr;gap:clamp(28px,4vw,56px);align-items:start}
.bd-stats{display:grid;gap:16px}
.bd-stat{padding:26px 28px;border-radius:20px;background:linear-gradient(180deg,rgba(255,255,255,.92),rgba(247,244,236,.65));border:1px solid rgba(255,255,255,.8);box-shadow:var(--sh-1);display:flex;justify-content:space-between;align-items:center;gap:16px;transition:box-shadow .4s var(--ease)}
.bd-stat:hover{box-shadow:var(--sh-2)}
.bd-stat .label{font-size:.7rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--muted)}
.bd-stat .num{font-family:var(--serif);font-size:clamp(1.6rem,2.6vw,2.2rem);font-weight:400;color:var(--ink);text-align:right}
.bd-skills{padding:clamp(28px,4vw,44px);border-radius:26px;background:linear-gradient(180deg,rgba(255,255,255,.78),rgba(247,244,236,.55));border:1px solid rgba(255,255,255,.75);box-shadow:var(--sh-1);backdrop-filter:blur(12px)}
.bd-skills h3{font-family:var(--serif);font-weight:300;font-size:1.6rem;margin:0 0 24px}
.bd-skill{margin-bottom:20px}
.bd-skill:last-child{margin-bottom:0}
.bd-skill-top{display:flex;justify-content:space-between;font-size:.82rem;font-weight:500;letter-spacing:.04em;margin-bottom:9px;color:var(--ink-2)}
.bd-skill-top b{font-variant-numeric:tabular-nums;color:var(--gold);font-weight:600}
.bd-bar{height:8px;border-radius:99px;background:rgba(168,135,78,.14);overflow:hidden}
.bd-bar i{display:block;height:100%;width:0;border-radius:99px;background:var(--gold-grad);box-shadow:0 0 10px rgba(196,165,102,.6);transition:width 1.4s var(--out)}

/* ARSENAL */
.bd-arsenal-head{display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;margin-bottom:36px}
.bd-arsenal{display:grid;grid-template-columns:1.25fr .75fr;gap:20px;align-items:stretch}
.bd-arena{padding:16px;border-radius:26px;background:linear-gradient(160deg,rgba(255,255,255,.95),rgba(247,244,236,.7));border:1px solid rgba(255,255,255,.9);box-shadow:var(--sh-2)}
.bd-arena svg{display:block;width:100%;height:auto;border-radius:16px}
.bd-info{padding:30px;border-radius:26px;background:linear-gradient(135deg,#14120E,#1c1812);color:var(--ivory);box-shadow:0 30px 70px -24px rgba(20,18,14,.5);display:flex;flex-direction:column;position:relative;overflow:hidden}
.bd-info::before{content:"";position:absolute;top:-30%;right:-30%;width:80%;height:80%;background:radial-gradient(circle,rgba(196,165,102,.2),transparent 70%);pointer-events:none}
.bd-tabs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:26px;position:relative;z-index:1}
.bd-tab{padding:9px 15px;border-radius:999px;border:1px solid rgba(212,188,139,.28);background:transparent;color:var(--gold-3);font:500 .74rem/1 var(--sans);letter-spacing:.06em;cursor:pointer;transition:background .3s,color .3s,border-color .3s,transform .3s var(--out)}
.bd-tab:hover{transform:translateY(-2px);border-color:var(--gold-2)}
.bd-tab[aria-selected="true"]{background:var(--gold-grad);color:#14120E;border-color:transparent;font-weight:600}
.bd-panel{position:relative;z-index:1;flex:1}
.bd-panel[hidden]{display:none}
.bd-panel .tag{font-size:.7rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--gold-2)}
.bd-panel h3{font-family:var(--serif);font-weight:300;font-size:2.1rem;line-height:1.1;margin:10px 0 14px}
.bd-panel p{font-size:.98rem;font-weight:300;line-height:1.8;color:rgba(247,244,236,.78);margin:0 0 22px}
.bd-meta{display:grid;gap:0;border-top:1px solid rgba(212,188,139,.2)}
.bd-meta div{display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid rgba(212,188,139,.2);font-size:.82rem}
.bd-meta span{color:rgba(247,244,236,.55);letter-spacing:.1em;text-transform:uppercase;font-size:.68rem;font-weight:600}
.bd-replay{margin-top:22px;align-self:flex-start;position:relative;z-index:1;background:transparent;border:1px solid rgba(212,188,139,.35);color:var(--gold-3);padding:11px 20px;border-radius:999px;font:600 .72rem/1 var(--sans);letter-spacing:.14em;text-transform:uppercase;cursor:pointer;transition:background .3s,color .3s}
.bd-replay:hover{background:var(--gold-3);color:#14120E}
.ripple{transform-box:fill-box;transform-origin:center}
.ripple.go{animation:bdRip .9s var(--out)}
@keyframes bdRip{from{opacity:.9;transform:scale(.3)}to{opacity:0;transform:scale(2.6)}}

/* QUOTE */
.bd-quote{padding:clamp(52px,7vw,92px) clamp(24px,5vw,72px);border-radius:34px;text-align:center;position:relative;overflow:hidden;background:linear-gradient(135deg,#14120E,#1a1712);box-shadow:0 30px 80px -20px rgba(20,18,14,.45);transform:perspective(1400px) rotateX(calc(var(--p,0)*3deg)) scale(calc(1 - var(--p,0)*var(--p,0)*.02))}
.bd-quote::before{content:"“";position:absolute;top:-30px;left:40px;font-family:var(--serif);font-size:15rem;line-height:1;color:rgba(196,165,102,.12)}
.bd-quote::after{content:"";position:absolute;top:50%;left:50%;width:80%;height:80%;transform:translate(-50%,-50%);background:radial-gradient(circle,rgba(196,165,102,.14),transparent 70%);pointer-events:none}
.bd-quote blockquote{position:relative;z-index:2;margin:0;font-family:var(--serif);font-weight:300;font-size:clamp(1.7rem,3.8vw,2.9rem);line-height:1.32;letter-spacing:-.02em;color:var(--ivory)}
.bd-quote blockquote em{font-style:italic;color:var(--gold-3)}
.bd-quote cite{position:relative;z-index:2;display:block;margin-top:26px;font-style:normal;font-size:.72rem;font-weight:600;letter-spacing:.22em;text-transform:uppercase;color:var(--gold-2)}

/* GALLERY (bento) */
.bd-gal{display:grid;grid-template-columns:1.2fr 1fr;grid-template-rows:repeat(2,minmax(220px,1fr));gap:18px;height:clamp(460px,52vw,640px)}
.bd-shot{position:relative;border-radius:22px;overflow:hidden;background:linear-gradient(135deg,var(--paper),#efe9d9);border:1px solid rgba(255,255,255,.8);box-shadow:var(--sh-1);cursor:zoom-in;padding:0;display:block;width:100%;height:100%;font:inherit;transition:box-shadow .5s var(--ease)}
.bd-shot:first-child{grid-row:span 2}
.bd-shot:hover{box-shadow:var(--sh-2)}
.bd-shot img{width:100%;height:100%;object-fit:cover;display:block;filter:grayscale(25%);transition:transform 1.1s var(--out),filter .8s}
.bd-shot:hover img{transform:scale(1.06);filter:grayscale(0)}
.bd-shot::after{content:"";position:absolute;inset:10px;border:1px solid rgba(255,255,255,.35);border-radius:14px;pointer-events:none}
.bd-shot figcaption,.bd-shot .cap{position:absolute;left:22px;bottom:20px;z-index:2;padding:8px 14px;border-radius:99px;background:rgba(20,18,14,.7);backdrop-filter:blur(8px);color:var(--ivory);font-size:.68rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;transform:translateY(8px);opacity:0;transition:.5s var(--out)}
.bd-shot:hover .cap{transform:none;opacity:1}
.bd-shot.is-missing img{display:none}
.bd-shot.is-missing::before{content:"Add photo";position:absolute;inset:0;display:grid;place-items:center;font-family:var(--serif);font-size:1.4rem;color:var(--gold)}

/* LIGHTBOX */
.bd-lb{position:fixed;inset:0;z-index:10000;display:grid;place-items:center;background:rgba(20,18,14,.9);backdrop-filter:blur(10px);opacity:0;visibility:hidden;transition:opacity .35s,visibility .35s}
.bd-lb.open{opacity:1;visibility:visible}
.bd-lb img{max-width:88vw;max-height:82vh;border-radius:18px;box-shadow:0 40px 100px rgba(0,0,0,.6);transform:scale(.96);transition:transform .5s var(--out)}
.bd-lb.open img{transform:none}
.bd-lb .lb-cap{position:absolute;bottom:28px;left:0;right:0;text-align:center;color:var(--gold-3);font-size:.74rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase}
.bd-lb button{position:absolute;width:48px;height:48px;border-radius:50%;border:1px solid rgba(212,188,139,.4);background:rgba(255,255,255,.06);color:var(--ivory);font-size:1.3rem;cursor:pointer;display:grid;place-items:center;transition:background .3s}
.bd-lb button:hover{background:rgba(196,165,102,.4)}
.bd-lb .x{top:24px;right:24px}.bd-lb .pv{left:24px}.bd-lb .nx{right:24px}

/* STORY */
.bd-story{display:grid;grid-template-columns:.8fr 1.2fr;gap:clamp(28px,5vw,80px);align-items:start}
.bd-story-side{position:sticky;top:120px}
.bd-pillars{display:grid;gap:18px}
.bd-pillar{position:relative;padding:34px 34px 34px 92px;border-radius:24px;background:linear-gradient(180deg,rgba(255,255,255,.8),rgba(247,244,236,.55));border:1px solid rgba(255,255,255,.75);box-shadow:var(--sh-1);backdrop-filter:blur(10px);transition:box-shadow .4s var(--ease)}
.bd-pillar:hover{box-shadow:var(--sh-2)}
.bd-pillar .n{position:absolute;left:30px;top:30px;font-family:var(--serif);font-size:2.4rem;font-weight:300;line-height:1;background:var(--gold-grad);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent}
.bd-pillar .k{font-size:.68rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--gold)}
.bd-pillar h3{font-family:var(--serif);font-weight:400;font-size:1.45rem;margin:6px 0 12px;letter-spacing:-.01em}
.bd-pillar p{margin:0;font-size:1rem;font-weight:300;line-height:1.85;color:var(--ink-3)}

/* REFLEX */
.bd-reflex{display:grid;grid-template-columns:1fr 1fr;gap:clamp(24px,4vw,56px);align-items:center;padding:clamp(32px,5vw,60px);border-radius:32px;background:linear-gradient(180deg,rgba(255,255,255,.82),rgba(247,244,236,.55));border:1px solid rgba(255,255,255,.8);box-shadow:var(--sh-2)}
.bd-pad{position:relative;aspect-ratio:16/10;border-radius:24px;border:none;cursor:pointer;color:var(--ivory);font:300 clamp(1.3rem,2.4vw,1.8rem)/1.3 var(--serif);text-align:center;padding:24px;background:linear-gradient(135deg,#14120E,#1c1812);box-shadow:0 24px 50px -18px rgba(20,18,14,.55);transition:background .25s,transform .3s var(--out),color .25s;display:grid;place-items:center;width:100%;user-select:none}
.bd-pad:hover{transform:translateY(-3px)}
.bd-pad.wait{background:linear-gradient(135deg,#3a2f1d,#2a2418)}
.bd-pad.go{background:var(--gold-grad);color:#14120E;font-weight:500}
.bd-pad small{display:block;margin-top:10px;font:500 .7rem/1 var(--sans);letter-spacing:.18em;text-transform:uppercase;opacity:.7}
.bd-best{display:flex;gap:28px;margin-top:26px}
.bd-best div b{display:block;font-family:var(--serif);font-size:2rem;font-weight:400;font-variant-numeric:tabular-nums}
.bd-best div span{font-size:.68rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--muted)}

/* FOOT CTA */
.bd-foot{text-align:center;padding:clamp(70px,9vw,130px) 0}
.bd-foot h2{font-family:var(--serif);font-weight:300;font-size:clamp(2.2rem,5vw,4rem);letter-spacing:-.03em;line-height:1.08;margin:0 0 30px}

/* REVEAL */
.bd-js .rv{opacity:0;translate:0 40px;transition:opacity 1s var(--out) var(--d,0ms),translate 1s var(--out) var(--d,0ms)}
.bd-js .rv.in{opacity:1;translate:0 0}

/* RESPONSIVE */
@media (max-width:960px){
  .bd-hero-grid,.bd-profile-grid,.bd-arsenal,.bd-story,.bd-reflex{grid-template-columns:1fr}
  .bd-story-side{position:static}
  .bd-court-card{max-width:560px;margin:28px auto 0}
}
@media (max-width:700px){
  .bd-back{top:84px}
  .bd-gal{grid-template-columns:1fr;grid-template-rows:none;height:auto}
  .bd-shot,.bd-shot:first-child{grid-row:auto;aspect-ratio:4/3}
  .bd-pillar{padding:26px 24px 26px 24px}
  .bd-pillar .n{position:static;display:block;margin-bottom:8px}
  .bd-badge{right:-6px;top:-30px;width:70px;height:70px}
  .bd-glow{display:none}
}
@media (prefers-reduced-motion:reduce){
  .bd-page *,.bd-page *::before,.bd-page *::after{animation:none!important;transition:none!important}
  .bd-js .rv{opacity:1;translate:none}
  .bd-quote{transform:none}.bd-glow{display:none}
  .bd-bar i{transition:none}
}
</style>

<div class="bd-progress" id="bdProgress"></div>
<div class="bd-glow" id="bdGlow" aria-hidden="true"></div>

<main class="bd-page">
  <a href="<?php echo esc_url( home_url( '/friends/jay/' ) ); ?>" class="bd-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    Back to Jay
  </a>

  <!-- ================= HERO ================= -->
  <section class="bd-hero">
    <div class="bd-wrap">
      <div class="bd-hero-grid">
        <div>
          <div class="bd-eyebrow rv">Hobby · Badminton</div>
          <h1 class="rv" style="--d:80ms">Badminton <span class="bd-grad">&amp; Precision.</span></h1>
          <p class="desc rv" style="--d:160ms">
            Badminton is a sport of speed, strategy, and relentless discipline. Every rally demands sharp reflexes, precise footwork, and the mental composure to execute under pressure — qualities that define both a great athlete and a great competitor.
          </p>
          <div class="bd-cta rv" style="--d:240ms">
            <a href="#arsenal" class="bd-btn primary">Explore the arsenal
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="#reflex" class="bd-btn ghost">Test your reflex</a>
          </div>
        </div>

        <div class="bd-court-card rv" data-tilt="7" style="--d:200ms" aria-hidden="true">
          <div class="bd-badge">
            <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <ellipse cx="24" cy="21" rx="13" ry="17" transform="rotate(35 24 21)"/>
              <path d="M13 10 L35 30"/><path d="M17 5 L39 25"/><path d="M9 16 L31 36"/><path d="M12 28 L29 7"/><path d="M19 36 L36 15"/>
              <path d="M34 33 L39 39"/><path d="M39 39 L54 55"/><path d="M36 42 L51 58"/><path d="M39 39 L36 42"/><path d="M51 58 L54 55"/>
              <path d="M47 8 L55 3 L59 9 L51 14 Z"/><path d="M47 8 L44 16"/><path d="M55 3 L52 12"/><path d="M59 9 L52 15"/><path d="M44 16 Q48 20 52 15"/>
            </svg>
          </div>
          <svg class="court" viewBox="0 0 600 280" xmlns="http://www.w3.org/2000/svg">
            <defs>
              <linearGradient id="bdCourtA" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#1c1812"/><stop offset="1" stop-color="#14120E"/></linearGradient>
              <radialGradient id="bdSpot" cx=".5" cy=".5" r=".6"><stop offset="0" stop-color="#C4A566" stop-opacity=".25"/><stop offset="1" stop-color="#C4A566" stop-opacity="0"/></radialGradient>
              <path id="bdRally" d="M70 150 Q185 30 300 140 T530 130 T300 150 T70 150"/>
            </defs>
            <rect width="600" height="280" fill="url(#bdCourtA)"/>
            <rect width="600" height="280" fill="url(#bdSpot)"/>
            <g fill="none" stroke="#D4BC8B" stroke-opacity=".75" stroke-width="1.6">
              <rect x="20" y="20" width="560" height="240"/>
              <line x1="20" y1="39" x2="580" y2="39"/><line x1="20" y1="241" x2="580" y2="241"/>
              <line x1="217" y1="20" x2="217" y2="260"/><line x1="383" y1="20" x2="383" y2="260"/>
              <line x1="52" y1="20" x2="52" y2="260"/><line x1="548" y1="20" x2="548" y2="260"/>
              <line x1="20" y1="140" x2="217" y2="140"/><line x1="383" y1="140" x2="580" y2="140"/>
            </g>
            <line x1="300" y1="14" x2="300" y2="266" stroke="#F7F4EC" stroke-width="3" stroke-dasharray="3 5" stroke-opacity=".8"/>
            <use href="#bdRally" fill="none" stroke="#C4A566" stroke-opacity=".35" stroke-width="1.4" stroke-dasharray="4 7"/>
            <g>
              <circle r="14" fill="#C4A566" fill-opacity=".25"/>
              <circle r="6" fill="#F7F4EC" stroke="#C4A566" stroke-width="2"/>
              <animateMotion dur="7s" repeatCount="indefinite" rotate="auto"><mpath href="#bdRally"/></animateMotion>
            </g>
          </svg>
          <div class="bd-court-tag">Live rally · <b>Court view</b></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= MARQUEE ================= -->
  <div class="bd-marquee" aria-hidden="true">
    <div class="bd-track">
      <?php for ( $i = 0; $i < 2; $i++ ) : foreach ( array( 'Jump Smash', 'Drop Shot', 'Net Kill', 'Deep Clear', 'Footwork', 'Deception', 'Endurance', 'Composure' ) as $w ) : ?>
        <span><?php echo esc_html( $w ); ?></span>
      <?php endforeach; endfor; ?>
    </div>
  </div>

  <!-- ================= PROFILE ================= -->
  <section class="bd-section">
    <div class="bd-wrap">
      <div class="bd-profile-grid">
        <div>
          <div class="bd-eyebrow rv">Player Profile</div>
          <h2 class="bd-h2 rv">Built for <span class="bd-grad">speed.</span></h2>
          <p class="bd-sub rv" style="margin-bottom:30px">The numbers behind the game — style, signature weapon and the engine that keeps every rally alive.</p>
          <div class="bd-stats">
            <?php foreach ( $profile as $i => $s ) : ?>
              <div class="bd-stat rv" data-tilt="3" style="--d:<?php echo (int) ( $i * 90 ); ?>ms">
                <span class="label"><?php echo esc_html( $s['label'] ); ?></span>
                <span class="num"><?php echo esc_html( $s['value'] ); ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="bd-skills rv" style="--d:120ms">
          <h3>Skill Matrix</h3>
          <?php foreach ( $skills as $s ) : $v = max( 0, min( 100, (int) $s['val'] ) ); ?>
            <div class="bd-skill">
              <div class="bd-skill-top"><span><?php echo esc_html( $s['name'] ); ?></span><b data-count="<?php echo $v; ?>">0</b></div>
              <div class="bd-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $v; ?>" aria-label="<?php echo esc_attr( $s['name'] ); ?>"><i data-w="<?php echo $v; ?>"></i></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SHOT ARSENAL ================= -->
  <section class="bd-section" id="arsenal" style="padding-top:0">
    <div class="bd-wrap">
      <div class="bd-arsenal-head">
        <div>
          <div class="bd-eyebrow rv">Interactive</div>
          <h2 class="bd-h2 rv" style="margin:0">The shot <span class="bd-grad">arsenal.</span></h2>
        </div>
        <p class="bd-sub rv">Pick a shot and watch its flight path across the court.</p>
      </div>

      <div class="bd-arsenal">
        <div class="bd-arena rv" data-tilt="3">
          <svg viewBox="0 0 600 280" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Badminton court showing the selected shot trajectory" id="bdArena">
            <defs>
              <linearGradient id="bdCourtB" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FBFAF5"/><stop offset="1" stop-color="#EFE8D6"/></linearGradient>
            </defs>
            <rect width="600" height="280" fill="url(#bdCourtB)"/>
            <rect x="20" y="20" width="560" height="240" fill="rgba(196,165,102,.08)"/>
            <g fill="none" stroke="#A8874E" stroke-opacity=".6" stroke-width="1.6">
              <rect x="20" y="20" width="560" height="240"/>
              <line x1="20" y1="39" x2="580" y2="39"/><line x1="20" y1="241" x2="580" y2="241"/>
              <line x1="217" y1="20" x2="217" y2="260"/><line x1="383" y1="20" x2="383" y2="260"/>
              <line x1="52" y1="20" x2="52" y2="260"/><line x1="548" y1="20" x2="548" y2="260"/>
              <line x1="20" y1="140" x2="217" y2="140"/><line x1="383" y1="140" x2="580" y2="140"/>
            </g>
            <line x1="300" y1="14" x2="300" y2="266" stroke="#14120E" stroke-width="3" stroke-dasharray="3 5" stroke-opacity=".7"/>
            <path id="bdTrail" d="M0 0" fill="none" stroke="#A8874E" stroke-width="3" stroke-linecap="round"/>
            <circle id="bdStart" r="7" fill="#14120E"/>
            <circle id="bdRipple" class="ripple" r="16" fill="none" stroke="#A8874E" stroke-width="2" opacity="0"/>
            <circle id="bdLand" r="6" fill="#A8874E" opacity="0"/>
            <g id="bdShuttle"><circle r="13" fill="#C4A566" fill-opacity=".3"/><circle r="6" fill="#14120E" stroke="#F7F4EC" stroke-width="2"/></g>
          </svg>
        </div>

        <div class="bd-info rv" style="--d:100ms">
          <div class="bd-tabs" role="tablist" aria-label="Badminton shots">
            <?php foreach ( $shots as $i => $s ) : ?>
              <button class="bd-tab" role="tab" id="tab-<?php echo esc_attr( $s['id'] ); ?>" aria-controls="panel-<?php echo esc_attr( $s['id'] ); ?>" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" data-path="<?php echo esc_attr( $s['path'] ); ?>" tabindex="<?php echo $i === 0 ? '0' : '-1'; ?>"><?php echo esc_html( $s['name'] ); ?></button>
            <?php endforeach; ?>
          </div>
          <?php foreach ( $shots as $i => $s ) : ?>
            <div class="bd-panel" role="tabpanel" id="panel-<?php echo esc_attr( $s['id'] ); ?>" aria-labelledby="tab-<?php echo esc_attr( $s['id'] ); ?>" <?php echo $i === 0 ? '' : 'hidden'; ?>>
              <div class="tag"><?php echo esc_html( $s['tag'] ); ?></div>
              <h3><?php echo esc_html( $s['name'] ); ?></h3>
              <p><?php echo esc_html( $s['desc'] ); ?></p>
              <div class="bd-meta">
                <?php foreach ( $s['meta'] as $k => $v ) : ?>
                  <div><span><?php echo esc_html( $k ); ?></span><strong><?php echo esc_html( $v ); ?></strong></div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
          <button class="bd-replay" id="bdReplay" type="button">↻ Replay shot</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= QUOTE ================= -->
  <section style="padding-bottom:clamp(64px,8vw,110px)">
    <div class="bd-wrap">
      <div class="bd-quote rv" data-scroll3d>
        <blockquote>
          <?php echo ! empty( $first_para ) ? $first_para : $fallback_quote; // already sanitized with wp_kses ?>
        </blockquote>
        <cite>— Jay</cite>
      </div>
    </div>
  </section>

  <!-- ================= GALLERY ================= -->
  <section class="bd-section" style="padding-top:0">
    <div class="bd-wrap">
      <div class="bd-eyebrow rv">Gallery</div>
      <h2 class="bd-h2 rv" style="margin-bottom:34px">Moments on the <span class="bd-grad">court.</span></h2>
      <div class="bd-gal">
        <?php foreach ( $gallery as $i => $g ) : ?>
          <button type="button" class="bd-shot rv" data-i="<?php echo (int) $i; ?>" data-tilt="4" style="--d:<?php echo (int) ( $i * 100 ); ?>ms" aria-label="Open photo: <?php echo esc_attr( $g['cap'] ); ?>">
            <img src="<?php echo esc_url( $g['src'] ); ?>" alt="<?php echo esc_attr( $g['alt'] ); ?>" loading="lazy" onerror="this.closest('.bd-shot').classList.add('is-missing')">
            <span class="cap"><?php echo esc_html( $g['cap'] ); ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= STORY ================= -->
  <section class="bd-section" style="padding-top:0">
    <div class="bd-wrap">
      <div class="bd-story">
        <div class="bd-story-side">
          <div class="bd-eyebrow rv">The Story</div>
          <h2 class="bd-h2 rv">Why I <span class="bd-grad">love</span> it.</h2>
          <p class="bd-sub rv">Four things this sport keeps teaching me, rally after rally.</p>
        </div>
        <div class="bd-pillars">
          <?php foreach ( $pillars as $i => $p ) : ?>
            <article class="bd-pillar rv" style="--d:<?php echo (int) ( $i * 60 ); ?>ms">
              <span class="n">0<?php echo (int) ( $i + 1 ); ?></span>
              <div class="k"><?php echo esc_html( $p['k'] ); ?></div>
              <h3><?php echo esc_html( $p['h'] ); ?></h3>
              <p><?php echo esc_html( $p['t'] ); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= REFLEX CHALLENGE ================= -->
  <section class="bd-section" id="reflex" style="padding-top:0">
    <div class="bd-wrap">
      <div class="bd-reflex rv">
        <div>
          <div class="bd-eyebrow">Challenge</div>
          <h2 class="bd-h2">Test your <span class="bd-grad">reflex.</span></h2>
          <p class="bd-sub">Great net play is about reaction time. Press start, wait for the gold flash, then tap as fast as you can.</p>
          <div class="bd-best">
            <div><b id="bdLast">—</b><span>Last (ms)</span></div>
            <div><b id="bdBest">—</b><span>Best (ms)</span></div>
          </div>
        </div>
        <button type="button" class="bd-pad" id="bdPad" aria-live="polite"><span id="bdPadText">Tap to start<small>Reaction test</small></span></button>
      </div>
    </div>
  </section>

  <!-- ================= FOOTER CTA ================= -->
  <section class="bd-foot">
    <div class="bd-wrap">
      <h2 class="rv">See you <span class="bd-grad">on court.</span></h2>
      <a href="<?php echo esc_url( home_url( '/friends/jay/' ) ); ?>" class="bd-btn primary rv" style="--d:100ms">← Back to Jay's profile</a>
    </div>
  </section>

  <!-- LIGHTBOX -->
  <div class="bd-lb" id="bdLb" role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button type="button" class="x" aria-label="Close">✕</button>
    <button type="button" class="pv" aria-label="Previous photo">←</button>
    <img id="bdLbImg" src="" alt="">
    <button type="button" class="nx" aria-label="Next photo">→</button>
    <div class="lb-cap" id="bdLbCap"></div>
  </div>
</main>

<script>
(function () {
  'use strict';
  var root = document.documentElement;
  root.classList.add('bd-js');

  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var rich   = matchMedia('(hover: hover) and (pointer: fine)').matches && matchMedia('(min-width: 769px)').matches && !reduce;
  var $  = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var lerp = function (a, b, t) { return a + (b - a) * t; };
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };

  /* 1. Reveal + skill bars + counters */
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      var el = e.target;
      el.classList.add('in');
      $$('.bd-bar i', el).forEach(function (b) { b.style.width = b.getAttribute('data-w') + '%'; });
      $$('[data-count]', el).forEach(function (n) {
        var to = +n.getAttribute('data-count'), t0 = null;
        function step(t) {
          if (t0 === null) t0 = t;
          var p = reduce ? 1 : clamp((t - t0) / 1400, 0, 1);
          n.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))) + '%';
          if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });
      io.unobserve(el);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });
  $$('.rv').forEach(function (el) { io.observe(el); });

  /* 2. Scroll progress + scroll-linked 3D */
  var bar = $('#bdProgress'), s3d = $$('[data-scroll3d]'), ticking = false;
  function onScroll() {
    if (ticking) return; ticking = true;
    requestAnimationFrame(function () {
      var h = root.scrollHeight - innerHeight;
      bar.style.transform = 'scaleX(' + (h > 0 ? clamp(scrollY / h, 0, 1) : 0).toFixed(4) + ')';
      if (!reduce) s3d.forEach(function (el) {
        var r = el.getBoundingClientRect();
        if (r.bottom < -200 || r.top > innerHeight + 200) return;
        el.style.setProperty('--p', clamp((r.top + r.height / 2 - innerHeight / 2) / innerHeight, -1, 1).toFixed(3));
      });
      ticking = false;
    });
  }
  addEventListener('scroll', onScroll, { passive: true });
  addEventListener('resize', onScroll);
  onScroll();

  /* 3. Cursor glow */
  if (rich) {
    var glow = $('#bdGlow'), gx = innerWidth / 2, gy = innerHeight / 2, mx = gx, my = gy;
    document.addEventListener('pointermove', function (e) { mx = e.clientX; my = e.clientY; });
    (function loop() {
      gx = lerp(gx, mx, 0.08); gy = lerp(gy, my, 0.08);
      glow.style.transform = 'translate3d(' + (gx - 190).toFixed(1) + 'px,' + (gy - 190).toFixed(1) + 'px,0)';
      requestAnimationFrame(loop);
    })();
  }

  /* 4. 3D tilt (uses `transform`; reveal uses `translate`, so they never clash) */
  if (rich) {
    $$('[data-tilt]').forEach(function (el) {
      var max = parseFloat(el.getAttribute('data-tilt')) || 5;
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect(), px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
        el.style.transition = 'transform .12s linear, box-shadow .4s, opacity 1s, translate 1s';
        el.style.transform = 'perspective(1000px) rotateX(' + (-(py - .5) * max * 2).toFixed(2) + 'deg) rotateY(' + ((px - .5) * max * 2).toFixed(2) + 'deg) translateY(-4px)';
      });
      el.addEventListener('pointerleave', function () {
        el.style.transition = 'transform .6s cubic-bezier(.16,1,.3,1), box-shadow .4s, opacity 1s, translate 1s';
        el.style.transform = '';
      });
    });
  }

  /* 5. Shot arsenal */
  var trail = $('#bdTrail'), shuttle = $('#bdShuttle'), startDot = $('#bdStart'), land = $('#bdLand'), ripple = $('#bdRipple');
  var tabs = $$('.bd-tab'), anim = 0;

  function play(d) {
    cancelAnimationFrame(anim);
    trail.setAttribute('d', d);
    var len = trail.getTotalLength(), p0 = trail.getPointAtLength(0), pe = trail.getPointAtLength(len);
    startDot.setAttribute('cx', p0.x); startDot.setAttribute('cy', p0.y);
    land.setAttribute('opacity', 0); ripple.classList.remove('go');
    trail.style.strokeDasharray = len; trail.style.strokeDashoffset = len;
    if (reduce) {
      trail.style.strokeDashoffset = 0;
      shuttle.setAttribute('transform', 'translate(' + pe.x + ',' + pe.y + ')');
      land.setAttribute('cx', pe.x); land.setAttribute('cy', pe.y); land.setAttribute('opacity', 1);
      return;
    }
    var t0 = null, dur = 1200;
    function step(t) {
      if (t0 === null) t0 = t;
      var k = clamp((t - t0) / dur, 0, 1), e = 1 - Math.pow(1 - k, 2.2), pt = trail.getPointAtLength(len * e);
      trail.style.strokeDashoffset = len * (1 - e);
      shuttle.setAttribute('transform', 'translate(' + pt.x + ',' + pt.y + ')');
      if (k < 1) { anim = requestAnimationFrame(step); }
      else {
        land.setAttribute('cx', pe.x); land.setAttribute('cy', pe.y); land.setAttribute('opacity', 1);
        ripple.setAttribute('cx', pe.x); ripple.setAttribute('cy', pe.y);
        void ripple.getBoundingClientRect(); ripple.classList.add('go');
      }
    }
    anim = requestAnimationFrame(step);
  }
  function select(tab) {
    tabs.forEach(function (t) {
      var on = t === tab;
      t.setAttribute('aria-selected', on);
      t.tabIndex = on ? 0 : -1;
      var panel = document.getElementById(t.getAttribute('aria-controls'));
      if (panel) panel.hidden = !on;
    });
    play(tab.getAttribute('data-path'));
  }
  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { select(t); });
    t.addEventListener('keydown', function (e) {
      var n = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : null;
      if (n === null) return;
      e.preventDefault();
      var nt = tabs[(n + tabs.length) % tabs.length]; nt.focus(); select(nt);
    });
  });
  $('#bdReplay').addEventListener('click', function () {
    var cur = tabs.filter(function (t) { return t.getAttribute('aria-selected') === 'true'; })[0] || tabs[0];
    play(cur.getAttribute('data-path'));
  });
  var arena = $('#bdArena');
  if (arena && tabs.length) {
    var aio = new IntersectionObserver(function (en) {
      if (en[0].isIntersecting) { select(tabs.filter(function (t) { return t.getAttribute('aria-selected') === 'true'; })[0] || tabs[0]); aio.disconnect(); }
    }, { threshold: 0.4 });
    aio.observe(arena);
  }

  /* 6. Lightbox */
  var shots = $$('.bd-shot'), lb = $('#bdLb'), lbImg = $('#bdLbImg'), lbCap = $('#bdLbCap'), idx = 0, lastFocus = null;
  function show(i) {
    idx = (i + shots.length) % shots.length;
    var img = $('img', shots[idx]);
    lbImg.src = img.currentSrc || img.src; lbImg.alt = img.alt;
    lbCap.textContent = $('.cap', shots[idx]).textContent;
  }
  function open(i) { lastFocus = document.activeElement; show(i); lb.classList.add('open'); $('.x', lb).focus(); document.body.style.overflow = 'hidden'; }
  function close() { lb.classList.remove('open'); document.body.style.overflow = ''; if (lastFocus) lastFocus.focus(); }
  shots.forEach(function (s, i) { s.addEventListener('click', function () { if (!s.classList.contains('is-missing')) open(i); }); });
  $('.x', lb).addEventListener('click', close);
  $('.pv', lb).addEventListener('click', function () { show(idx - 1); });
  $('.nx', lb).addEventListener('click', function () { show(idx + 1); });
  lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') show(idx - 1);
    if (e.key === 'ArrowRight') show(idx + 1);
  });

  /* 7. Reflex challenge */
  var pad = $('#bdPad'), padText = $('#bdPadText'), lastEl = $('#bdLast'), bestEl = $('#bdBest');
  var state = 'idle', timer = 0, t0 = 0, best = null;
  try { var sv = parseInt(localStorage.getItem('bdBest'), 10); if (sv) { best = sv; bestEl.textContent = sv; } } catch (e) {}
  function rate(ms) { return ms < 220 ? 'Elite reflexes' : ms < 300 ? 'Court-ready' : ms < 400 ? 'Warm up a bit' : 'Keep practicing'; }
  pad.addEventListener('click', function () {
    if (state === 'idle') {
      state = 'wait'; pad.className = 'bd-pad wait';
      padText.innerHTML = 'Wait for gold…<small>Don’t tap yet</small>';
      timer = setTimeout(function () { state = 'go'; pad.className = 'bd-pad go'; padText.innerHTML = 'TAP!<small>Now</small>'; t0 = performance.now(); }, 1200 + Math.random() * 2400);
    } else if (state === 'wait') {
      clearTimeout(timer); state = 'idle'; pad.className = 'bd-pad';
      padText.innerHTML = 'Too early!<small>Tap to try again</small>';
    } else if (state === 'go') {
      var ms = Math.round(performance.now() - t0);
      state = 'idle'; pad.className = 'bd-pad';
      lastEl.textContent = ms;
      if (best === null || ms < best) { best = ms; bestEl.textContent = ms; try { localStorage.setItem('bdBest', ms); } catch (e) {} }
      padText.innerHTML = ms + ' ms<small>' + rate(ms) + ' · tap to retry</small>';
    }
  });
})();
</script>

<?php get_footer(); ?>