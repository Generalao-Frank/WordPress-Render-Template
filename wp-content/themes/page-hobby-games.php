<?php
/**
 * Template Name: Hobby - Online Games - jay
 * Template Post Type: page
 * Lobby Edition v4 — Character-Select Games, Attribute Radar, Quest Log, Ranked Queue Simulator
 */
get_header();

/* ---------- Dynamic quote from the WordPress editor ---------- */
$content    = get_the_content();
$first_para = '';
if ( ! empty( $content ) ) {
    $parts      = explode( '</p>', $content );
    $first_para = trim( wp_kses( $parts[0], array( 'em' => array(), 'strong' => array(), 'i' => array(), 'b' => array() ) ) );
}
$fallback_quote = 'Online gaming is more than just entertainment. It builds friendships, sharpens the mind, and teaches me the value of <em>strategy, teamwork, and perseverance.</em>';

/* ---------- EDIT HERE ---------- */
$profile = array(
    array( 'label' => 'Main Game', 'value' => 'MOBA' ),
    array( 'label' => 'Playstyle', 'value' => 'Team' ),
    array( 'label' => 'Core Value', 'value' => 'Fun' ),
);

/* Attribute radar (0–100) — placeholder values, edit to match Jay */
$attrs = array(
    array( 'name' => 'Strategy',      'val' => 88 ),
    array( 'name' => 'Teamwork',      'val' => 92 ),
    array( 'name' => 'Communication', 'val' => 84 ),
    array( 'name' => 'Resilience',    'val' => 90 ),
    array( 'name' => 'Reaction',      'val' => 80 ),
);

$img_base = get_template_directory_uri() . '/assets/images/';
$games = array(
    array(
        'id' => 'ml', 'name' => 'Mobile Legends', 'genre' => 'MOBA · Ranked Grind',
        'img' => $img_base . 'ml.jpg', 'alt' => 'Mobile Legends',
        'desc' => 'Where strategy meets community. Ranked matches teach map awareness, timing and calling the right play with your team.',
        'tags' => array( 'MOBA', 'Ranked', '5v5', 'Squad' ),
        'meta' => array( 'Focus' => 'Strategy & rotations', 'Mode' => 'Ranked grind', 'Lesson' => 'Win or learn' ),
    ),
    array(
        'id' => 'codm', 'name' => 'Call of Duty: Mobile', 'genre' => 'FPS · Team Tactics',
        'img' => $img_base . 'codm.jpg', 'alt' => 'Call of Duty Mobile',
        'desc' => 'Fast, sharp and tactical. It rewards quick reflexes, clear callouts and playing the objective together.',
        'tags' => array( 'FPS', 'Tactics', 'Squad', 'Objective' ),
        'meta' => array( 'Focus' => 'Reflexes & callouts', 'Mode' => 'Team tactics', 'Lesson' => 'Adapt fast' ),
    ),
);

/* Quest log (text kept from the original page) */
$quests = array(
    array( 'k' => 'Community',  'h' => 'Strategy meets community',
           't' => "Whether it's ranked matches or casual lobbies, online gaming is where strategy meets community. It's my way to connect with friends and unwind. It's not just about winning; it's about the shared experience, the laughs, and the bonds you build over time." ),
    array( 'k' => 'Teamwork',   'h' => 'Hindi ka pwedeng mag-isa',
           't' => "Sa online games, hindi ka pwedeng mag-isa. Kailangan mo ng teamwork at tamang communication para manalo. Natutunan ko rito kung paano makinig, mag-lead, at mag-adjust para sa ikabubuti ng buong team." ),
    array( 'k' => 'Resilience', 'h' => 'Bounce back and try again',
           't' => "There are days when you lose every match. But the real lesson is in how you bounce back and try again. Online games taught me resilience. You can't win them all, but you can always learn, adapt, and improve." ),
);

/* Radar geometry */
$cx = 150; $cy = 150; $R = 100; $n = count( $attrs );
function og_pt( $i, $n, $r, $cx, $cy ) {
    $a = deg2rad( -90 + $i * ( 360 / $n ) );
    return array( round( $cx + $r * cos( $a ), 1 ), round( $cy + $r * sin( $a ), 1 ) );
}
$poly = array();
foreach ( $attrs as $i => $a ) {
    $p = og_pt( $i, $n, $R * max( 0, min( 100, (int) $a['val'] ) ) / 100, $cx, $cy );
    $poly[] = $p[0] . ',' . $p[1];
}
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;1,9..144,300&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ===== HOBBY: ONLINE GAMES (JAY) — Lobby Edition v4 ===== */
.og-page{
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
.og-page *{box-sizing:border-box}
.og-page::before{
  content:"";position:fixed;inset:0;pointer-events:none;z-index:0;
  background:
    radial-gradient(600px 400px at 12% 6%,rgba(196,165,102,.12),transparent 70%),
    radial-gradient(520px 420px at 88% 14%,rgba(212,188,139,.12),transparent 70%),
    radial-gradient(700px 500px at 50% 100%,rgba(196,165,102,.07),transparent 70%);
}
.og-page::after{ /* faint HUD grid */
  content:"";position:fixed;inset:0;pointer-events:none;z-index:0;opacity:.5;
  background-image:linear-gradient(var(--line) 1px,transparent 1px),linear-gradient(90deg,var(--line) 1px,transparent 1px);
  background-size:64px 64px;
  mask-image:radial-gradient(ellipse at 50% 20%,#000,transparent 70%);-webkit-mask-image:radial-gradient(ellipse at 50% 20%,#000,transparent 70%);
}
.og-wrap{max-width:1160px;margin:0 auto;padding:0 clamp(20px,5vw,72px);position:relative;z-index:2}
.og-grad{font-style:italic;background:var(--gold-grad);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent}
.og-eyebrow{display:inline-flex;align-items:center;gap:12px;font-size:.72rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);margin-bottom:22px}
.og-eyebrow::before{content:"";width:34px;height:1px;background:var(--gold)}
.og-h2{font-family:var(--serif);font-weight:300;font-size:clamp(2.1rem,4.4vw,3.4rem);line-height:1.08;letter-spacing:-.02em;margin:0 0 14px}
.og-sub{font-size:1.02rem;font-weight:300;line-height:1.8;color:var(--ink-3);max-width:560px;margin:0}
.og-section{padding:clamp(60px,8vw,116px) 0}

/* XP progress + glow */
.og-xp{position:fixed;top:0;left:0;right:0;height:5px;z-index:9999;background:rgba(20,18,14,.06)}
.og-xp i{display:block;height:100%;width:100%;transform-origin:0 50%;transform:scaleX(0);background:var(--gold-grad);box-shadow:0 0 12px rgba(196,165,102,.7)}
.og-lvl{position:fixed;top:14px;right:18px;z-index:9999;padding:6px 12px;border-radius:99px;background:var(--ink);color:var(--gold-3);font:600 .64rem/1 var(--sans);letter-spacing:.18em;text-transform:uppercase;box-shadow:0 8px 20px -8px rgba(20,18,14,.5);pointer-events:none}
.og-glow{position:fixed;left:0;top:0;width:380px;height:380px;border-radius:50%;background:radial-gradient(circle,rgba(168,135,78,.13),transparent 70%);pointer-events:none;z-index:1;will-change:transform}

.og-back{position:absolute;top:clamp(90px,10vw,128px);left:clamp(20px,5vw,72px);z-index:10;display:inline-flex;align-items:center;gap:8px;font-size:.74rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);text-decoration:none;transition:color .3s,transform .3s}
.og-back:hover{color:var(--gold);transform:translateX(-4px)}

/* buttons */
.og-btn{display:inline-flex;align-items:center;gap:10px;padding:15px 28px;border-radius:999px;font:600 .78rem/1 var(--sans);letter-spacing:.14em;text-transform:uppercase;text-decoration:none;cursor:pointer;border:1px solid transparent;transition:transform .35s var(--out),box-shadow .35s var(--ease),background .3s,color .3s}
.og-btn.primary{background:var(--ink);color:var(--ivory);box-shadow:0 14px 30px -12px rgba(20,18,14,.5)}
.og-btn.primary:hover{transform:translateY(-3px);background:#2a2418;box-shadow:0 20px 36px -12px rgba(20,18,14,.55)}
.og-btn.ghost{background:rgba(255,255,255,.6);color:var(--ink);border-color:var(--line);backdrop-filter:blur(8px)}
.og-btn.ghost:hover{transform:translateY(-3px);border-color:var(--gold);color:var(--gold)}
.og-btn:focus-visible,.og-pick:focus-visible,.og-q:focus-visible{outline:2px solid var(--gold);outline-offset:3px}

/* HERO */
.og-hero{padding:clamp(150px,16vw,220px) 0 clamp(50px,7vw,90px)}
.og-hero-grid{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(32px,5vw,72px);align-items:center}
.og-hero h1{font-family:var(--serif);font-weight:300;font-size:clamp(2.8rem,6vw,5.4rem);line-height:1.03;letter-spacing:-.035em;margin:0 0 26px}
.og-hero .desc{font-size:1.1rem;font-weight:300;line-height:1.85;color:var(--ink-3);max-width:540px;margin:0 0 34px}
.og-cta{display:flex;flex-wrap:wrap;gap:14px}

/* player card */
.og-card{position:relative;border-radius:30px;padding:26px;color:var(--ivory);background:linear-gradient(135deg,#14120E,#1c1812);box-shadow:0 40px 90px -30px rgba(20,18,14,.55);overflow:hidden;animation:ogFloat 7s ease-in-out infinite;transform-style:preserve-3d}
@keyframes ogFloat{0%,100%{translate:0 0}50%{translate:0 -12px}}
.og-card::before{content:"";position:absolute;top:-30%;right:-25%;width:80%;height:80%;background:radial-gradient(circle,rgba(196,165,102,.25),transparent 70%)}
.og-card::after{content:"";position:absolute;inset:12px;border:1px solid rgba(212,188,139,.16);border-radius:20px;pointer-events:none}
.og-card-top{display:flex;justify-content:space-between;align-items:center;position:relative;z-index:1;margin-bottom:26px}
.og-status{display:inline-flex;align-items:center;gap:8px;font-size:.66rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--gold-3)}
.og-status i{width:8px;height:8px;border-radius:50%;background:#C4A566;box-shadow:0 0 0 0 rgba(196,165,102,.7);animation:ogPulse 1.8s infinite}
@keyframes ogPulse{70%{box-shadow:0 0 0 10px rgba(196,165,102,0)}100%{box-shadow:0 0 0 0 rgba(196,165,102,0)}}
.og-pad-ico{width:64px;height:64px;border-radius:18px;display:grid;place-items:center;color:var(--gold-2);background:rgba(255,255,255,.05);border:1px solid rgba(212,188,139,.25)}
.og-pad-ico svg{width:34px;height:34px;fill:currentColor;filter:drop-shadow(0 4px 10px rgba(196,165,102,.5))}
.og-card h3{position:relative;z-index:1;font-family:var(--serif);font-weight:300;font-size:2rem;margin:0 0 4px}
.og-card .role{position:relative;z-index:1;font-size:.7rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--gold-2);margin-bottom:24px}
.og-mini{position:relative;z-index:1;display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.og-mini div{padding:14px 12px;border-radius:14px;background:rgba(255,255,255,.05);border:1px solid rgba(212,188,139,.18);text-align:center}
.og-mini b{display:block;font-family:var(--serif);font-weight:400;font-size:1.25rem;color:var(--ivory)}
.og-mini span{display:block;margin-top:6px;font-size:.6rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:rgba(247,244,236,.5)}
.og-feed{position:relative;z-index:1;margin-top:20px;padding-top:16px;border-top:1px solid rgba(212,188,139,.2);font-size:.8rem;color:rgba(247,244,236,.7);min-height:2.6em;transition:opacity .4s}

/* MARQUEE */
.og-marquee{overflow:hidden;border-block:1px solid var(--line);background:rgba(255,255,255,.45);backdrop-filter:blur(6px);position:relative;z-index:2}
.og-track{display:flex;gap:48px;width:max-content;padding:20px 0;animation:ogMarq 38s linear infinite}
.og-marquee:hover .og-track{animation-play-state:paused}
.og-track span{font-family:var(--serif);font-weight:300;font-size:1.5rem;color:var(--ink-2);white-space:nowrap;display:inline-flex;align-items:center;gap:48px}
.og-track span::after{content:"◆";font-size:.6rem;color:var(--gold-2)}
@keyframes ogMarq{to{transform:translateX(-50%)}}

/* PROFILE / RADAR */
.og-prof{display:grid;grid-template-columns:1fr 1fr;gap:clamp(28px,4vw,56px);align-items:center}
.og-stats{display:grid;gap:16px;margin-top:30px}
.og-stat{padding:24px 28px;border-radius:20px;background:linear-gradient(180deg,rgba(255,255,255,.92),rgba(247,244,236,.65));border:1px solid rgba(255,255,255,.8);box-shadow:var(--sh-1);display:flex;justify-content:space-between;align-items:center;gap:16px;transition:box-shadow .4s var(--ease)}
.og-stat:hover{box-shadow:var(--sh-2)}
.og-stat .label{font-size:.7rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--muted)}
.og-stat .num{font-family:var(--serif);font-size:clamp(1.6rem,2.6vw,2.2rem);color:var(--ink)}
.og-radar{padding:clamp(20px,3vw,34px);border-radius:28px;background:linear-gradient(180deg,rgba(255,255,255,.8),rgba(247,244,236,.55));border:1px solid rgba(255,255,255,.8);box-shadow:var(--sh-1);backdrop-filter:blur(10px)}
.og-radar svg{display:block;width:100%;max-width:420px;margin:0 auto;overflow:visible}
.og-radar .ring{fill:none;stroke:var(--line);stroke-width:1}
.og-radar .axis{stroke:var(--line);stroke-width:1}
.og-radar .area{fill:rgba(196,165,102,.28);stroke:var(--gold);stroke-width:2.2;stroke-linejoin:round;transform-origin:150px 150px;transform:scale(.02);opacity:0;transition:transform 1.3s var(--out),opacity .6s}
.og-radar.in .area{transform:scale(1);opacity:1}
.og-radar .dot{fill:var(--ink);stroke:var(--ivory);stroke-width:2}
.og-radar text{font:600 9.5px var(--sans);letter-spacing:.1em;text-transform:uppercase;fill:var(--ink-3)}
.og-legend{display:flex;flex-wrap:wrap;gap:8px 18px;justify-content:center;margin-top:14px;font-size:.78rem;color:var(--ink-3)}
.og-legend b{color:var(--gold);font-weight:600;margin-left:4px}

/* CHARACTER SELECT */
.og-sel-head{display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;margin-bottom:34px}
.og-sel{display:grid;grid-template-columns:.8fr 1.2fr;gap:20px;align-items:stretch}
.og-picks{display:grid;gap:14px;align-content:start}
.og-pick{display:flex;align-items:center;gap:16px;text-align:left;width:100%;padding:14px;border-radius:20px;background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.65));border:1px solid rgba(255,255,255,.8);box-shadow:var(--sh-1);cursor:pointer;font:inherit;color:inherit;transition:transform .4s var(--out),box-shadow .4s var(--ease),border-color .3s}
.og-pick:hover{transform:translateX(6px)}
.og-pick[aria-selected="true"]{border-color:var(--gold);box-shadow:var(--sh-2),0 0 0 3px rgba(196,165,102,.2)}
.og-pick .th{flex:none;width:72px;height:72px;border-radius:14px;overflow:hidden;background:var(--paper);border:1px solid var(--line);position:relative}
.og-pick .th img{width:100%;height:100%;object-fit:cover;display:block}
.og-pick b{display:block;font-family:var(--serif);font-weight:400;font-size:1.15rem;line-height:1.2}
.og-pick small{display:block;margin-top:5px;font-size:.64rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--gold)}
.og-pick .tick{margin-left:auto;width:26px;height:26px;border-radius:50%;border:1px solid var(--line);display:grid;place-items:center;color:transparent;font-size:.8rem;transition:.3s}
.og-pick[aria-selected="true"] .tick{background:var(--gold-grad);color:#14120E;border-color:transparent}
.og-stage{border-radius:28px;overflow:hidden;background:linear-gradient(135deg,#14120E,#1c1812);box-shadow:0 30px 70px -26px rgba(20,18,14,.5);color:var(--ivory);display:grid;grid-template-columns:1fr 1fr;position:relative}
.og-stage[hidden],.og-gp[hidden]{display:none}
.og-gp{display:contents}
.og-shot{position:relative;min-height:340px;background:var(--paper);margin:14px;border-radius:18px;overflow:hidden;display:grid;place-items:center}
.og-shot img{width:100%;height:100%;object-fit:contain;display:block;padding:8px;filter:grayscale(20%);transition:filter .6s,transform 1s var(--out)}
.og-stage:hover .og-shot img{filter:none;transform:scale(1.03)}
.og-shot.is-missing img,.og-pick .th.is-missing img{display:none}
.og-shot.is-missing::before,.og-pick .th.is-missing::before{content:"Add image";font-family:var(--serif);color:var(--gold);font-size:1.1rem}
.og-pick .th.is-missing::before{font-size:.7rem;position:absolute;inset:0;display:grid;place-items:center}
.og-info{padding:30px 28px 30px 12px;display:flex;flex-direction:column;position:relative;z-index:1}
.og-info .tag{font-size:.68rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--gold-2)}
.og-info h3{font-family:var(--serif);font-weight:300;font-size:1.9rem;line-height:1.1;margin:10px 0 14px}
.og-info p{font-size:.95rem;font-weight:300;line-height:1.75;color:rgba(247,244,236,.78);margin:0 0 18px}
.og-tags{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
.og-tags span{padding:6px 12px;border-radius:99px;border:1px solid rgba(212,188,139,.3);font-size:.68rem;font-weight:600;letter-spacing:.1em;color:var(--gold-3)}
.og-meta{margin-top:auto;border-top:1px solid rgba(212,188,139,.2)}
.og-meta div{display:flex;justify-content:space-between;gap:12px;padding:11px 0;border-bottom:1px solid rgba(212,188,139,.2);font-size:.8rem}
.og-meta span{color:rgba(247,244,236,.55);letter-spacing:.1em;text-transform:uppercase;font-size:.66rem;font-weight:600}
.og-meta strong{font-weight:500;text-align:right}

/* QUOTE */
.og-quote{padding:clamp(52px,7vw,92px) clamp(24px,5vw,72px);border-radius:34px;text-align:center;position:relative;overflow:hidden;background:linear-gradient(135deg,#14120E,#1a1712);box-shadow:0 30px 80px -20px rgba(20,18,14,.45);transform:perspective(1400px) rotateX(calc(var(--p,0)*3deg)) scale(calc(1 - var(--p,0)*var(--p,0)*.02))}
.og-quote::before{content:"“";position:absolute;top:-30px;left:40px;font-family:var(--serif);font-size:15rem;line-height:1;color:rgba(196,165,102,.12)}
.og-quote::after{content:"";position:absolute;top:50%;left:50%;width:80%;height:80%;transform:translate(-50%,-50%);background:radial-gradient(circle,rgba(196,165,102,.14),transparent 70%);pointer-events:none}
.og-quote blockquote{position:relative;z-index:2;margin:0;font-family:var(--serif);font-weight:300;font-size:clamp(1.7rem,3.8vw,2.8rem);line-height:1.32;letter-spacing:-.02em;color:var(--ivory)}
.og-quote blockquote em{font-style:italic;color:var(--gold-3)}
.og-quote cite{position:relative;z-index:2;display:block;margin-top:26px;font-style:normal;font-size:.72rem;font-weight:600;letter-spacing:.22em;text-transform:uppercase;color:var(--gold-2)}

/* QUEST LOG */
.og-quest-head{display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;margin-bottom:34px}
.og-prog{min-width:230px}
.og-prog-top{display:flex;justify-content:space-between;font-size:.7rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--muted);margin-bottom:9px}
.og-prog-top b{color:var(--gold)}
.og-prog .bar{height:8px;border-radius:99px;background:rgba(168,135,78,.15);overflow:hidden}
.og-prog .bar i{display:block;height:100%;width:0;border-radius:99px;background:var(--gold-grad);box-shadow:0 0 10px rgba(196,165,102,.6);transition:width .8s var(--out)}
.og-quests{display:grid;gap:16px}
.og-q{position:relative;text-align:left;width:100%;font:inherit;color:inherit;cursor:pointer;padding:30px 32px 30px 96px;border-radius:24px;background:linear-gradient(180deg,rgba(255,255,255,.8),rgba(247,244,236,.55));border:1px solid rgba(255,255,255,.75);box-shadow:var(--sh-1);backdrop-filter:blur(10px);transition:box-shadow .4s var(--ease),border-color .4s}
.og-q:hover{box-shadow:var(--sh-2)}
.og-q .badge{position:absolute;left:28px;top:28px;width:48px;height:48px;border-radius:14px;display:grid;place-items:center;border:1px dashed var(--gold-2);color:var(--gold-2);font-size:1.1rem;transition:.5s var(--out)}
.og-q .k{font-size:.68rem;font-weight:600;letter-spacing:.2em;text-transform:uppercase;color:var(--gold)}
.og-q h3{font-family:var(--serif);font-weight:400;font-size:1.45rem;margin:6px 0 0;letter-spacing:-.01em;display:flex;justify-content:space-between;align-items:center;gap:16px}
.og-q h3 span{font-size:1.2rem;color:var(--gold);transition:transform .4s var(--out)}
.og-q .body{display:grid;grid-template-rows:0fr;transition:grid-template-rows .55s var(--out)}
.og-q .body>div{overflow:hidden}
.og-q p{margin:14px 0 0;font-size:1rem;font-weight:300;line-height:1.85;color:var(--ink-3)}
.og-q[aria-expanded="true"] .body{grid-template-rows:1fr}
.og-q[aria-expanded="true"] h3 span{transform:rotate(45deg)}
.og-q.done{border-color:rgba(168,135,78,.4)}
.og-q.done .badge{background:var(--gold-grad);border:1px solid transparent;color:#14120E;box-shadow:0 8px 20px -8px rgba(168,135,78,.8)}

/* QUEUE SIM */
.og-queue{display:grid;grid-template-columns:1fr 1fr;gap:clamp(24px,4vw,56px);align-items:center;padding:clamp(30px,5vw,60px);border-radius:32px;background:linear-gradient(180deg,rgba(255,255,255,.82),rgba(247,244,236,.55));border:1px solid rgba(255,255,255,.8);box-shadow:var(--sh-2)}
.og-score{display:flex;gap:28px;margin-top:26px}
.og-score div b{display:block;font-family:var(--serif);font-size:2rem;font-weight:400;font-variant-numeric:tabular-nums}
.og-score div span{font-size:.66rem;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--muted)}
.og-lobby{border-radius:26px;padding:26px;background:linear-gradient(135deg,#14120E,#1c1812);color:var(--ivory);box-shadow:0 26px 60px -22px rgba(20,18,14,.55);position:relative;overflow:hidden}
.og-lobby::before{content:"";position:absolute;top:-30%;right:-20%;width:70%;height:70%;background:radial-gradient(circle,rgba(196,165,102,.22),transparent 70%)}
.og-slots{position:relative;display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:22px}
.og-slot{aspect-ratio:1;border-radius:16px;border:1px dashed rgba(212,188,139,.35);display:grid;place-items:center;font:600 .62rem/1 var(--sans);letter-spacing:.12em;text-transform:uppercase;color:rgba(247,244,236,.4);transition:.5s var(--out)}
.og-slot.on{border:1px solid var(--gold-2);background:rgba(196,165,102,.15);color:var(--gold-3);transform:translateY(-4px)}
.og-slot.me.on{background:var(--gold-grad);color:#14120E;border-color:transparent}
.og-msg{position:relative;font-family:var(--serif);font-weight:300;font-size:1.5rem;line-height:1.25;min-height:2.6em;margin-bottom:6px}
.og-msg small{display:block;margin-top:8px;font:400 .82rem/1.6 var(--sans);color:rgba(247,244,236,.65)}
.og-qbar{position:relative;height:6px;border-radius:99px;background:rgba(255,255,255,.1);overflow:hidden;margin:18px 0 22px}
.og-qbar i{display:block;height:100%;width:0;background:var(--gold-grad)}
.og-go{position:relative;width:100%;padding:16px;border:none;border-radius:99px;background:var(--gold-grad);color:#14120E;font:700 .78rem/1 var(--sans);letter-spacing:.16em;text-transform:uppercase;cursor:pointer;transition:transform .3s var(--out),opacity .3s}
.og-go:hover{transform:translateY(-2px)}
.og-go:disabled{opacity:.55;cursor:wait;transform:none}
.og-go:focus-visible{outline:2px solid var(--gold-3);outline-offset:3px}

/* FOOT */
.og-foot{text-align:center;padding:clamp(70px,9vw,130px) 0}
.og-foot h2{font-family:var(--serif);font-weight:300;font-size:clamp(2.2rem,5vw,4rem);letter-spacing:-.03em;line-height:1.08;margin:0 0 30px}

/* REVEAL */
.og-js .rv{opacity:0;translate:0 40px;transition:opacity 1s var(--out) var(--d,0ms),translate 1s var(--out) var(--d,0ms)}
.og-js .rv.in{opacity:1;translate:0 0}

@media (max-width:960px){
  .og-hero-grid,.og-prof,.og-sel,.og-queue{grid-template-columns:1fr}
  .og-card{max-width:520px;margin:20px auto 0}
  .og-stage{grid-template-columns:1fr}
  .og-info{padding:6px 26px 28px}
}
@media (max-width:700px){
  .og-back{top:84px}
  .og-q{padding:26px 22px}
  .og-q .badge{position:static;margin-bottom:12px}
  .og-glow,.og-lvl{display:none}
  .og-shot{min-height:260px}
}
@media (prefers-reduced-motion:reduce){
  .og-page *,.og-page *::before,.og-page *::after{animation:none!important;transition:none!important}
  .og-js .rv{opacity:1;translate:none}
  .og-quote{transform:none}.og-glow{display:none}
  .og-radar .area{transform:none;opacity:1}
}
</style>

<div class="og-xp"><i id="ogXp"></i></div>
<div class="og-lvl" id="ogLvl" aria-hidden="true">LVL 1</div>
<div class="og-glow" id="ogGlow" aria-hidden="true"></div>

<main class="og-page">
  <a href="<?php echo esc_url( home_url( '/friends/jay/' ) ); ?>" class="og-back">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    Back to Jay
  </a>

  <!-- ================= HERO ================= -->
  <section class="og-hero">
    <div class="og-wrap">
      <div class="og-hero-grid">
        <div>
          <div class="og-eyebrow rv">Hobby · Online Games</div>
          <h1 class="rv" style="--d:80ms">Online Games <span class="og-grad">&amp; Competition.</span></h1>
          <p class="desc rv" style="--d:160ms">Online gaming is more than just entertainment. It builds friendships, sharpens the mind, and teaches me the value of strategy, teamwork, and perseverance.</p>
          <div class="og-cta rv" style="--d:240ms">
            <a href="#games" class="og-btn primary">Choose a game
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="#queue" class="og-btn ghost">Find a match</a>
          </div>
        </div>

        <div class="og-card rv" data-tilt="6" style="--d:200ms" aria-hidden="true">
          <div class="og-card-top">
            <span class="og-status"><i></i> Online</span>
            <div class="og-pad-ico">
              <svg viewBox="0 0 24 24"><path d="M7.97,16L5,19C4.67,19.3 4.23,19.5 3.75,19.5A1.75,1.75 0 0,1 2,17.75V17.5L3,10.12C3.21,7.81 5.14,6 7.5,6H16.5C18.86,6 20.79,7.81 21,10.12L22,17.5V17.75A1.75,1.75 0 0,1 20.25,19.5C19.77,19.5 19.33,19.3 19,19L16.03,16H7.97M7,9V11H5V12H7V14H8V12H10V11H8V9H7M16.5,9A1,1 0 0,0 15.5,10A1,1 0 0,0 16.5,11A1,1 0 0,0 17.5,10A1,1 0 0,0 16.5,9M14.5,12A1,1 0 0,0 13.5,13A1,1 0 0,0 14.5,14A1,1 0 0,0 15.5,13A1,1 0 0,0 14.5,12Z"/></svg>
            </div>
          </div>
          <h3>Player One</h3>
          <div class="role">Squad · Team player</div>
          <div class="og-mini">
            <?php foreach ( $profile as $s ) : ?>
              <div><b><?php echo esc_html( $s['value'] ); ?></b><span><?php echo esc_html( $s['label'] ); ?></span></div>
            <?php endforeach; ?>
          </div>
          <div class="og-feed" id="ogFeed">Looking for squad…</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= MARQUEE ================= -->
  <div class="og-marquee" aria-hidden="true">
    <div class="og-track">
      <?php for ( $i = 0; $i < 2; $i++ ) : foreach ( array( 'Ranked Grind', 'Squad Up', 'Team Tactics', 'Good Game', 'Strategy', 'Communication', 'Resilience', 'Level Up' ) as $w ) : ?>
        <span><?php echo esc_html( $w ); ?></span>
      <?php endforeach; endfor; ?>
    </div>
  </div>

  <!-- ================= PROFILE + RADAR ================= -->
  <section class="og-section">
    <div class="og-wrap">
      <div class="og-prof">
        <div>
          <div class="og-eyebrow rv">Player Stats</div>
          <h2 class="og-h2 rv">More than <span class="og-grad">a game.</span></h2>
          <p class="og-sub rv">Every match builds the skills that matter beyond the screen.</p>
          <div class="og-stats">
            <?php foreach ( $profile as $i => $s ) : ?>
              <div class="og-stat rv" style="--d:<?php echo (int) ( $i * 90 ); ?>ms">
                <span class="label"><?php echo esc_html( $s['label'] ); ?></span>
                <span class="num"><?php echo esc_html( $s['value'] ); ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="og-radar rv" id="ogRadar" style="--d:120ms">
          <svg viewBox="-30 -10 360 320" role="img" aria-label="Attribute radar chart">
            <?php foreach ( array( 25, 50, 75, 100 ) as $pct ) :
                $pts = array();
                for ( $i = 0; $i < $n; $i++ ) { $p = og_pt( $i, $n, $R * $pct / 100, $cx, $cy ); $pts[] = $p[0] . ',' . $p[1]; } ?>
              <polygon class="ring" points="<?php echo esc_attr( implode( ' ', $pts ) ); ?>"/>
            <?php endforeach; ?>
            <?php for ( $i = 0; $i < $n; $i++ ) : $p = og_pt( $i, $n, $R, $cx, $cy ); ?>
              <line class="axis" x1="<?php echo $cx; ?>" y1="<?php echo $cy; ?>" x2="<?php echo $p[0]; ?>" y2="<?php echo $p[1]; ?>"/>
            <?php endfor; ?>
            <polygon class="area" points="<?php echo esc_attr( implode( ' ', $poly ) ); ?>"/>
            <?php foreach ( $attrs as $i => $a ) :
                $p = og_pt( $i, $n, $R * max( 0, min( 100, (int) $a['val'] ) ) / 100, $cx, $cy );
                $l = og_pt( $i, $n, $R + 22, $cx, $cy );
                $anchor = $l[0] < $cx - 5 ? 'end' : ( $l[0] > $cx + 5 ? 'start' : 'middle' ); ?>
              <circle class="dot" cx="<?php echo $p[0]; ?>" cy="<?php echo $p[1]; ?>" r="4"/>
              <text x="<?php echo $l[0]; ?>" y="<?php echo $l[1] + 3; ?>" text-anchor="<?php echo $anchor; ?>"><?php echo esc_html( $a['name'] ); ?></text>
            <?php endforeach; ?>
          </svg>
          <div class="og-legend">
            <?php foreach ( $attrs as $a ) : ?>
              <span><?php echo esc_html( $a['name'] ); ?><b><?php echo (int) $a['val']; ?></b></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CHARACTER SELECT ================= -->
  <section class="og-section" id="games" style="padding-top:0">
    <div class="og-wrap">
      <div class="og-sel-head">
        <div>
          <div class="og-eyebrow rv">Game Select</div>
          <h2 class="og-h2 rv" style="margin:0">Choose your <span class="og-grad">game.</span></h2>
        </div>
        <p class="og-sub rv">Select a title to see how I play and what it teaches me.</p>
      </div>

      <div class="og-sel">
        <div class="og-picks rv" role="tablist" aria-label="Games">
          <?php foreach ( $games as $i => $g ) : ?>
            <button type="button" class="og-pick" role="tab" id="pick-<?php echo esc_attr( $g['id'] ); ?>" aria-controls="gp-<?php echo esc_attr( $g['id'] ); ?>" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" tabindex="<?php echo $i === 0 ? '0' : '-1'; ?>">
              <span class="th"><img src="<?php echo esc_url( $g['img'] ); ?>" alt="" loading="lazy" onerror="this.parentNode.classList.add('is-missing')"></span>
              <span><b><?php echo esc_html( $g['name'] ); ?></b><small><?php echo esc_html( $g['genre'] ); ?></small></span>
              <span class="tick" aria-hidden="true">✓</span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="og-stage rv" data-tilt="3" style="--d:100ms">
          <?php foreach ( $games as $i => $g ) : ?>
            <div class="og-gp" id="gp-<?php echo esc_attr( $g['id'] ); ?>" role="tabpanel" aria-labelledby="pick-<?php echo esc_attr( $g['id'] ); ?>" <?php echo $i === 0 ? '' : 'hidden'; ?>>
              <div class="og-shot"><img src="<?php echo esc_url( $g['img'] ); ?>" alt="<?php echo esc_attr( $g['alt'] ); ?>" loading="lazy" onerror="this.parentNode.classList.add('is-missing')"></div>
              <div class="og-info">
                <div class="tag"><?php echo esc_html( $g['genre'] ); ?></div>
                <h3><?php echo esc_html( $g['name'] ); ?></h3>
                <p><?php echo esc_html( $g['desc'] ); ?></p>
                <div class="og-tags"><?php foreach ( $g['tags'] as $t ) : ?><span><?php echo esc_html( $t ); ?></span><?php endforeach; ?></div>
                <div class="og-meta">
                  <?php foreach ( $g['meta'] as $k => $v ) : ?>
                    <div><span><?php echo esc_html( $k ); ?></span><strong><?php echo esc_html( $v ); ?></strong></div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= QUOTE ================= -->
  <section style="padding-bottom:clamp(64px,8vw,110px)">
    <div class="og-wrap">
      <div class="og-quote rv" data-scroll3d>
        <blockquote><?php echo ! empty( $first_para ) ? $first_para : $fallback_quote; // sanitized with wp_kses ?></blockquote>
        <cite>— Jay</cite>
      </div>
    </div>
  </section>

  <!-- ================= QUEST LOG ================= -->
  <section class="og-section" style="padding-top:0">
    <div class="og-wrap">
      <div class="og-quest-head">
        <div>
          <div class="og-eyebrow rv">Quest Log</div>
          <h2 class="og-h2 rv" style="margin:0">Why I <span class="og-grad">love</span> it.</h2>
        </div>
        <div class="og-prog rv">
          <div class="og-prog-top"><span>Lessons unlocked</span><b id="ogCount">0 / <?php echo count( $quests ); ?></b></div>
          <div class="bar"><i id="ogBar"></i></div>
        </div>
      </div>
      <div class="og-quests">
        <?php foreach ( $quests as $i => $q ) : ?>
          <button type="button" class="og-q rv" style="--d:<?php echo (int) ( $i * 80 ); ?>ms" aria-expanded="false" aria-controls="q-<?php echo (int) $i; ?>">
            <span class="badge" aria-hidden="true">★</span>
            <span class="k"><?php echo esc_html( $q['k'] ); ?></span>
            <h3><?php echo esc_html( $q['h'] ); ?><span aria-hidden="true">+</span></h3>
            <span class="body" id="q-<?php echo (int) $i; ?>"><div><p><?php echo esc_html( $q['t'] ); ?></p></div></span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ================= RANKED QUEUE ================= -->
  <section class="og-section" id="queue" style="padding-top:0">
    <div class="og-wrap">
      <div class="og-queue rv">
        <div>
          <div class="og-eyebrow">Interactive</div>
          <h2 class="og-h2">Ranked <span class="og-grad">queue.</span></h2>
          <p class="og-sub">Find a match and see what happens. Win or lose, the lesson is the same — bounce back and try again.</p>
          <div class="og-score">
            <div><b id="ogW">0</b><span>Wins</span></div>
            <div><b id="ogL">0</b><span>Losses</span></div>
            <div><b id="ogS">0</b><span>Streak</span></div>
          </div>
        </div>
        <div class="og-lobby">
          <div class="og-slots" id="ogSlots" aria-hidden="true">
            <div class="og-slot me">You</div><div class="og-slot">P2</div><div class="og-slot">P3</div><div class="og-slot">P4</div><div class="og-slot">P5</div>
          </div>
          <div class="og-msg" id="ogMsg" aria-live="polite">Ready to queue?<small>Press the button to find a squad.</small></div>
          <div class="og-qbar"><i id="ogQBar"></i></div>
          <button type="button" class="og-go" id="ogGo">Find match</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FOOTER CTA ================= -->
  <section class="og-foot">
    <div class="og-wrap">
      <h2 class="rv">Good game, <span class="og-grad">see you online.</span></h2>
      <a href="<?php echo esc_url( home_url( '/friends/jay/' ) ); ?>" class="og-btn primary rv" style="--d:100ms">← Back to Jay's profile</a>
    </div>
  </section>
</main>

<script>
(function () {
  'use strict';
  var root = document.documentElement;
  root.classList.add('og-js');

  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var rich   = matchMedia('(hover: hover) and (pointer: fine)').matches && matchMedia('(min-width: 769px)').matches && !reduce;
  var $  = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var lerp = function (a, b, t) { return a + (b - a) * t; };
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };

  /* 1. Reveal */
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      e.target.classList.add('in');
      io.unobserve(e.target);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });
  $$('.rv').forEach(function (el) { io.observe(el); });

  /* 2. XP bar + level + scroll 3D */
  var xp = $('#ogXp'), lvl = $('#ogLvl'), s3d = $$('[data-scroll3d]'), ticking = false;
  function onScroll() {
    if (ticking) return; ticking = true;
    requestAnimationFrame(function () {
      var h = root.scrollHeight - innerHeight, p = h > 0 ? clamp(scrollY / h, 0, 1) : 0;
      xp.style.transform = 'scaleX(' + p.toFixed(4) + ')';
      lvl.textContent = 'LVL ' + (1 + Math.floor(p * 9)) + (p > .98 ? ' · MAX' : '');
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

  /* 3. Radar reveal */
  var radar = $('#ogRadar');
  if (radar) {
    var rio = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { radar.classList.add('in'); rio.disconnect(); } }, { threshold: 0.3 });
    rio.observe(radar);
  }

  /* 4. Cursor glow + tilt */
  if (rich) {
    var glow = $('#ogGlow'), gx = innerWidth / 2, gy = innerHeight / 2, mx = gx, my = gy;
    document.addEventListener('pointermove', function (e) { mx = e.clientX; my = e.clientY; });
    (function loop() {
      gx = lerp(gx, mx, 0.08); gy = lerp(gy, my, 0.08);
      glow.style.transform = 'translate3d(' + (gx - 190).toFixed(1) + 'px,' + (gy - 190).toFixed(1) + 'px,0)';
      requestAnimationFrame(loop);
    })();
    $$('[data-tilt]').forEach(function (el) {
      var max = parseFloat(el.getAttribute('data-tilt')) || 5;
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect(), px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
        el.style.transition = 'transform .12s linear, opacity 1s, translate 1s';
        el.style.transform = 'perspective(1000px) rotateX(' + (-(py - .5) * max * 2).toFixed(2) + 'deg) rotateY(' + ((px - .5) * max * 2).toFixed(2) + 'deg) translateY(-4px)';
      });
      el.addEventListener('pointerleave', function () {
        el.style.transition = 'transform .6s cubic-bezier(.16,1,.3,1), opacity 1s, translate 1s';
        el.style.transform = '';
      });
    });
  }

  /* 5. Hero card status feed */
  var feed = $('#ogFeed');
  if (feed && !reduce) {
    var msgs = ['Looking for squad…', 'Squad found · 5/5', 'Strategy locked in', 'Comms on · Ready', 'GG · Queue again?'], mi = 0;
    setInterval(function () {
      feed.style.opacity = 0;
      setTimeout(function () { mi = (mi + 1) % msgs.length; feed.textContent = msgs[mi]; feed.style.opacity = 1; }, 400);
    }, 3200);
  }

  /* 6. Game select */
  var picks = $$('.og-pick');
  function selectGame(btn) {
    picks.forEach(function (p) {
      var on = p === btn;
      p.setAttribute('aria-selected', on); p.tabIndex = on ? 0 : -1;
      var panel = document.getElementById(p.getAttribute('aria-controls'));
      if (panel) panel.hidden = !on;
    });
  }
  picks.forEach(function (p, i) {
    p.addEventListener('click', function () { selectGame(p); });
    p.addEventListener('keydown', function (e) {
      var n = (e.key === 'ArrowDown' || e.key === 'ArrowRight') ? i + 1 : (e.key === 'ArrowUp' || e.key === 'ArrowLeft') ? i - 1 : null;
      if (n === null) return;
      e.preventDefault();
      var t = picks[(n + picks.length) % picks.length]; t.focus(); selectGame(t);
    });
  });

  /* 7. Quest log */
  var quests = $$('.og-q'), seen = {};
  quests.forEach(function (q, i) {
    q.addEventListener('click', function () {
      var open = q.getAttribute('aria-expanded') === 'true';
      q.setAttribute('aria-expanded', !open);
      if (!open && !seen[i]) {
        seen[i] = true; q.classList.add('done');
        var c = Object.keys(seen).length;
        $('#ogCount').textContent = c + ' / ' + quests.length;
        $('#ogBar').style.width = (c / quests.length * 100) + '%';
      }
    });
  });

  /* 8. Ranked queue simulator */
  var go = $('#ogGo'), msg = $('#ogMsg'), qbar = $('#ogQBar'), slots = $$('#ogSlots .og-slot');
  var W = 0, L = 0, S = 0, busy = false, timers = [];
  function setMsg(h, s) { msg.innerHTML = h + '<small>' + s + '</small>'; }
  function later(fn, ms) { timers.push(setTimeout(fn, ms)); }
  go.addEventListener('click', function () {
    if (busy) return; busy = true; go.disabled = true; go.textContent = 'Searching…';
    slots.forEach(function (s) { s.classList.remove('on'); });
    slots[0].classList.add('on');
    setMsg('Finding squad…', 'Matching players of similar rank.');
    qbar.style.transition = 'none'; qbar.style.width = '0';
    void qbar.offsetWidth;
    qbar.style.transition = reduce ? 'none' : 'width 4.6s linear'; qbar.style.width = '100%';
    var gap = reduce ? 0 : 700;
    for (var i = 1; i < 5; i++) (function (k) { later(function () { slots[k].classList.add('on'); }, 500 + k * gap); })(i);
    later(function () { setMsg('Match found!', 'Squad assembled. Communication on — let’s go.'); go.textContent = 'In match…'; }, reduce ? 50 : 3700);
    later(function () {
      var win = Math.random() < 0.55;
      if (win) { W++; S++; setMsg('Victory!', 'Teamwork and good calls paid off. Streak: ' + S + '.'); }
      else { L++; S = 0; setMsg('Defeat.', 'You can’t win them all — learn, adapt, and queue again.'); }
      $('#ogW').textContent = W; $('#ogL').textContent = L; $('#ogS').textContent = S;
      go.disabled = false; go.textContent = win ? 'Play again' : 'Bounce back'; busy = false;
    }, reduce ? 100 : 5000);
  });
})();
</script>

<?php get_footer(); ?>