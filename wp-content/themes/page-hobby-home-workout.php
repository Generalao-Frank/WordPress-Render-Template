<?php
/**
 * Template Name: Hobby - Home Workout - frank
 * Template Post Type: page
 * Ultra 3D Aesthetic Edition — Professional Portfolio Version
 *
 * HOW TO EDIT
 * -----------
 * 1. Everything you will want to change (text, years, numbers, photos) lives in the
 *    "CONTENT" block right below. You do not need to touch the HTML further down.
 * 2. All images go in:  /wp-content/themes/<your-theme>/assets/images/
 *    Upload a file with the exact filename listed in the CONTENT block.
 * 3. While you are logged in as admin, empty image slots appear as dashed boxes that tell
 *    you which filename to upload. Visitors never see empty slots — they are hidden.
 */
get_header();

/* =====================================================================
   CONTENT  (edit here)
   ===================================================================== */

$profile = [
  'since'     => 2019,
  'per_week'  => 4,
  'focus'     => 'Calisthenics',
  'subtitle'  => 'Bodyweight strength, endurance and the daily discipline behind it — no gym required.',
];

// Optional links. Leave '' to hide a button.
$links = [
  'Instagram' => '',
  'Strava'    => '',
];

$hero_img = 'frankworkout.jpg';

// Before / after (shown only when both images exist; admins see a placeholder)
$transform = [
  'before' => ['file' => 'transform-before.jpg', 'label' => '2019'],
  'after'  => ['file' => 'transform-after.jpg',  'label' => '2024'],
];

$timeline = [
  ['year' => '2019', 'title' => 'The Start',
   'text' => 'Started with simple jogging and push-ups. It was hard, but I kept showing up.',
   'img'  => 'workout-2019.jpg'],
  ['year' => '2020', 'title' => 'Pandemic Grind',
   'text' => 'With gyms closed, I bought resistance bands and built a full routine at home.',
   'img'  => 'workout-2020.jpg'],
  ['year' => '2022', 'title' => 'Discovering Calisthenics',
   'text' => 'Found bodyweight training. Pull-ups and dips quickly became my favorite lifts.',
   'img'  => 'workout-2022.jpg'],
  ['year' => '2024', 'title' => 'Peak Condition',
   'text' => 'Leaner, stronger and more disciplined than ever — and still progressing.',
   'img'  => 'workout-2024.jpg'],
];

// Weekly plan (SAMPLE — adjust to your real routine). 4 training days to match "4x / week".
$week = [
  ['d' => 'Mon', 'name' => 'Monday',    'focus' => 'Pull & Core',
   'items' => [['Pull-ups', '4 × max'], ['Australian rows', '3 × 12'], ['Hanging knee raises', '3 × 12'], ['Plank', '3 × 60 s']]],
  ['d' => 'Tue', 'name' => 'Tuesday',   'focus' => 'Push',
   'items' => [['Push-ups', '4 × max'], ['Dips', '3 × 10'], ['Pike push-ups', '3 × 8'], ['Diamond push-ups', '2 × 12']]],
  ['d' => 'Wed', 'name' => 'Wednesday', 'focus' => 'Rest & recovery', 'items' => []],
  ['d' => 'Thu', 'name' => 'Thursday',  'focus' => 'Legs & HIIT',
   'items' => [['Bodyweight squats', '4 × 20'], ['Lunges', '3 × 12 / leg'], ['Jump squats', '3 × 15'], ['HIIT finisher', '8 rounds · 40/20']]],
  ['d' => 'Fri', 'name' => 'Friday',    'focus' => 'Rest & recovery', 'items' => []],
  ['d' => 'Sat', 'name' => 'Saturday',  'focus' => 'Endurance',
   'items' => [['Jump rope', '10 min'], ['Shadow boxing', '5 × 3 min'], ['Core circuit', '3 rounds'], ['Cool-down stretch', '10 min']]],
  ['d' => 'Sun', 'name' => 'Sunday',    'focus' => 'Rest & recovery', 'items' => []],
];

// Exercise library — cat: push | pull | legs | core | cardio
$library = [
  ['name' => 'Pull-ups',            'cat' => 'pull',   'img' => 'pullupfrank.jpg',  'cue' => 'Start from a full hang, drive elbows down, chin over the bar, and lower with control.'],
  ['name' => 'Push-ups',            'cat' => 'push',   'img' => 'frankpush.jpg',  'cue' => 'Body in one straight line, elbows about 45° from the torso, chest to the floor.'],
  // ['name' => 'Dips',                'cat' => 'push',   'img' => 'ex-dips.jpg',    'cue' => 'Shoulders down and back, lean slightly forward, lower until the upper arms are parallel.'],
  ['name' => 'Bodyweight squats',   'cat' => 'legs',   'img' => 'squat.jpg',   'cue' => 'Feet shoulder-width, chest up, knees track over the toes, drive through the whole foot.'],
  ['name' => 'Plank',               'cat' => 'core',   'img' => 'plunkfrank.jpg',   'cue' => 'Squeeze glutes and abs, keep hips level, and breathe steadily.'],
  // ['name' => 'Hanging knee raises', 'cat' => 'core',   'img' => 'ex-knee.jpg',    'cue' => 'Avoid swinging. Curl the pelvis up and lift the knees to the chest.'],
  // ['name' => 'Jump rope',           'cat' => 'cardio', 'img' => 'ex-rope.jpg',    'cue' => 'Small jumps on the balls of the feet, with the wrists doing the work.'],
  ['name' => 'Shadow boxing',       'cat' => 'cardio', 'img' => 'shadowboxing.jpg',  'cue' => 'Stay light on your feet, rotate through the hips, and keep your guard up.'],
];
$cats = ['all' => 'All', 'push' => 'Push', 'pull' => 'Pull', 'legs' => 'Legs', 'core' => 'Core', 'cardio' => 'Cardio'];

// Progress chart (SAMPLE — replace with your real numbers)
$metric_label = 'Max pull-ups in one set';
$metric = ['2022' => 3, '2023' => 8, '2024' => 12];

// Strength benchmarks: [current, goal] (SAMPLE — replace with your real numbers)
$bench = [
  'Push-ups (one set)' => [45, 60],
  'Pull-ups (one set)' => [12, 15],
  'Dips (one set)'     => [25, 30],
  'Plank (seconds)'    => [120, 180],
];

$gallery = [
  ['file' => 'wgallery-1.jpg', 'caption' => 'Morning session',   'size' => 'wide'],
  ['file' => 'wgallery-2.jpg', 'caption' => 'Pull-up bar setup', 'size' => ''],
  ['file' => 'wgallery-3.jpg', 'caption' => 'Core day',          'size' => 'tall'],
];

$faqs = [
  ['q' => 'How do you stay motivated?',
   'a' => 'Motivation is fleeting, but discipline lasts. I do not wait to feel like training — I set a schedule and treat it as a non-negotiable appointment with myself.'],
  ['q' => 'What is your favorite exercise?',
   'a' => 'Pull-ups. They are the ultimate test of upper-body strength and grip, and there is something primal about pulling your own body weight. It never gets easier — you just get stronger.'],
  ['q' => 'What advice would you give to beginners?',
   'a' => 'Start small. Do not try 100 push-ups on day one. Choose consistency over intensity: ten minutes every day beats one hour once a week. And track your progress, because seeing improvement is the best motivation.'],
  ['q' => 'Do you need equipment to start?',
   'a' => 'No. Push-ups, squats, planks and core work need nothing but floor space. A pull-up bar and resistance bands are the only two things I would add as you progress.'],
];

/* =====================================================================
   HELPERS
   ===================================================================== */

if ( ! function_exists('fw_img_url') ) {
  function fw_img_url( $file ) {
    if ( ! $file ) return '';
    $path = get_template_directory() . '/assets/images/' . $file;
    return file_exists( $path ) ? get_template_directory_uri() . '/assets/images/' . $file : '';
  }
}
if ( ! function_exists('fw_media') ) {
  /** Renders an image, or (admins only) a dashed placeholder telling you which file to upload. */
  function fw_media( $file, $alt, $ratio = '4-3', $extra = '' ) {
    $src = fw_img_url( $file );
    if ( $src ) {
      return '<figure class="media r-' . esc_attr($ratio) . ' ' . esc_attr($extra) . '"><img src="' . esc_url($src) . '" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async"></figure>';
    }
    if ( current_user_can('edit_pages') ) {
      return '<figure class="media r-' . esc_attr($ratio) . ' ' . esc_attr($extra) . '"><div class="slot-empty"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 7v2.99s-1.99.01-2 0V7h-3s.01-1.99 0-2h3V2h2v3h3v2h-3zm-3 4V8h-3V5H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-8h-3zM5 19l3-4 2 3 3-4 4 5H5z"/></svg><span>Admin only — upload<br><strong>' . esc_html($file) . '</strong></span></div></figure>';
    }
    return '';
  }
}

// Dynamic text from the WordPress page editor
$raw   = get_the_content();
$paras = array_values( array_filter( array_map( function( $p ) {
  return trim( strip_tags( $p, '<em><strong><i><b><a><br>' ) );
}, explode( '</p>', $raw ) ), function( $p ) { return $p !== ''; } ) );
$quote   = isset( $paras[0] ) ? $paras[0] : '';
$mindset = array_slice( $paras, 1, 2 );

// Progress chart geometry
$years = array_keys( $metric ); $vals = array_values( $metric );
$n = count( $vals ); $cw = 600; $ch = 260; $pl = 48; $pr = 24; $pt = 24; $pb = 40;
$ymax = max( 5, (int) ( ceil( max( $vals ) / 4 ) * 4 + 4 ) );
$pts = [];
foreach ( $vals as $i => $r ) {
  $x = $pl + ( $n > 1 ? $i * ( $cw - $pl - $pr ) / ( $n - 1 ) : ( $cw - $pl - $pr ) / 2 );
  $y = $ch - $pb - ( $r / $ymax ) * ( $ch - $pt - $pb );
  $pts[] = [ round($x,1), round($y,1) ];
}
$line = ''; foreach ( $pts as $i => $p ) { $line .= ( $i ? 'L' : 'M' ) . $p[0] . ' ' . $p[1] . ' '; }
$area = $n ? $line . 'L' . end($pts)[0] . ' ' . ( $ch - $pb ) . ' L' . $pts[0][0] . ' ' . ( $ch - $pb ) . ' Z' : '';

// Before / after availability
$b_src = fw_img_url( $transform['before']['file'] ); $a_src = fw_img_url( $transform['after']['file'] );
$show_compare = ( $b_src && $a_src ) || current_user_can('edit_pages');
?>

<style>
/* =========================================================
   FRANK — HOME WORKOUT | Editorial performance portfolio
   Palette preserved: ivory, charcoal, antique gold.
   ========================================================= */
.hobby-workout{
 --ivory:#F7F4EC;--paper:#FBFAF5;--ink:#14120E;--ink-2:#29251F;
 --ink-3:#4A443A;--gold:#A8874E;--gold-2:#C4A566;--gold-3:#D4BC8B;
 --line:rgba(168,135,78,.2);--muted:#7A7266;--serif:'Fraunces',Georgia,serif;
 --sans:'Inter',system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
 color:var(--ink);background:var(--ivory);font-family:var(--sans);
 min-height:100vh;position:relative;isolation:isolate;overflow:clip;
 -webkit-font-smoothing:antialiased;
}
.hobby-workout *{box-sizing:border-box}
.hobby-workout a{color:inherit}
.hobby-workout button,.hobby-workout input{font:inherit}
.hobby-workout button:focus-visible,.hobby-workout a:focus-visible,.hobby-workout input:focus-visible,
.hobby-workout summary:focus-visible{outline:3px solid var(--gold-2);outline-offset:3px}
html{scroll-behavior:smooth}
.read-progress{position:fixed;z-index:10001;top:0;left:0;height:3px;width:0;background:linear-gradient(90deg,var(--gold),var(--gold-3));}
.workout-bg,.cursor-glow,.floating-fitness{display:none!important}
.hobby-workout .container{width:min(1240px,calc(100% - 64px));margin-inline:auto;position:relative;z-index:1}
.hobby-workout section[id]{scroll-margin-top:100px}
/* Back to Frank — visible, button-like link above the hero */
.hobby-workout .back-link{
 display:inline-flex!important;align-items:center;gap:10px;
 position:relative;z-index:20;width:max-content;max-width:100%;
 margin:10px 0 0;padding:11px 17px;
 border:1px solid rgba(168,135,78,.38);border-radius:4px;
 background:var(--paper);color:var(--ink)!important;
 text-decoration:none!important;font-size:.72rem;font-weight:800;
 letter-spacing:.12em;text-transform:uppercase;line-height:1.2;
 box-shadow:0 5px 18px rgba(20,18,14,.06);
 transition:background .2s,border-color .2s,color .2s,transform .2s;
 margin-top: 100px;
}
.hobby-workout .back-link:before{content:"←";font-size:1.15rem;line-height:1;color:var(--gold)}
.hobby-workout .back-link:hover{
 background:var(--ink);border-color:var(--ink);color:var(--paper)!important;
 transform:translateY(-2px)
}
.hobby-workout .back-link:hover:before{color:var(--gold-2)}
/* Header / hero */
.hobby-hero{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(380px,.95fr);align-items:center;
 gap:clamp(36px,6vw,90px);padding:clamp(30px,5vw,64px) 0 76px;text-align:left}
.hobby-hero .icon-wrapper{display:none}
.hero-text{grid-column:1;grid-row:1;max-width:650px}
.hero-text .kicker{display:inline-flex;align-items:center;gap:10px;margin:0 0 22px;color:var(--gold);
 font-size:.7rem;font-weight:800;letter-spacing:.2em;text-transform:uppercase}
.hero-text .kicker:before{content:"";width:28px;height:1px;background:var(--gold)}
.hobby-hero h1{margin:0;font:400 clamp(3.4rem,7vw,6.7rem)/.98 var(--serif);letter-spacing:-.055em;color:var(--ink);max-width:720px}
.hobby-hero h1 em,.section-title em,.content-card h2 em{font-weight:400;color:var(--gold);font-style:italic}
.hero-sub{max-width:510px;margin:26px 0 0;color:var(--ink-3);font-size:1.04rem;line-height:1.8}
.hero-chips{display:flex;flex-wrap:wrap;gap:10px;margin-top:32px}
.chip{display:inline-flex;gap:8px;align-items:center;padding:10px 14px;border:1px solid var(--line);
 border-radius:5px;background:rgba(255,255,255,.48);font-size:.78rem;color:var(--muted)}
.chip b{font-weight:750;color:var(--ink)}
.hero-image-frame{grid-column:2;grid-row:1;position:relative;margin:0;overflow:hidden;border-radius:4px;
 background:#e9e2d4;box-shadow:22px 22px 0 rgba(168,135,78,.12)}
.hero-image-frame:before{content:"";position:absolute;z-index:2;inset:14px;border:1px solid rgba(255,255,255,.45);pointer-events:none}
.hero-image-frame .media{border-radius:0}
.hero-image-frame img{width:100%;height:clamp(340px,43vw,560px);object-fit:cover;display:block;filter:saturate(.82)}
/* Media */
.media{position:relative;margin:0;overflow:hidden;border-radius:3px;background:#e9e2d4}
.media img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .65s cubic-bezier(.2,.7,.2,1)}
.r-4-3{aspect-ratio:4/3}.r-16-10{aspect-ratio:16/10}.r-1-1{aspect-ratio:1/1}.r-3-4{aspect-ratio:3/4}
.slot-empty{position:absolute;inset:0;display:grid;place-content:center;justify-items:center;gap:10px;padding:16px;
 text-align:center;color:var(--gold);font-size:.76rem;line-height:1.5;border:1px dashed var(--gold);background:#f1ecdf}
.slot-empty svg{width:28px;height:28px}.slot-empty strong{color:var(--ink);word-break:break-all}
/* Pull quote and brand ribbon */
.hobby-quote{max-width:920px;margin:0 auto 76px;padding:30px 34px;border-top:1px solid var(--line);border-bottom:1px solid var(--line);
 text-align:center;font:italic 400 clamp(1.35rem,2.6vw,2.15rem)/1.5 var(--serif);color:var(--ink-2)}
.hobby-quote em{color:var(--gold)}
.marquee-section{margin:0 0 100px;padding:17px 0;background:var(--ink);overflow:hidden}
.marquee-track{display:flex;gap:42px;width:max-content;white-space:nowrap;animation:marquee 34s linear infinite}
.marquee-track span{font:italic 1rem var(--serif);color:var(--gold-3);display:inline-flex;align-items:center;gap:42px}
.marquee-track span:after{content:"✳";font-style:normal;font-size:.7rem;color:var(--gold)}
@keyframes marquee{to{transform:translateX(-50%)}}
/* Sections */
.block{margin:0 0 clamp(84px,10vw,136px)}
.section-head{max-width:680px;margin:0 0 38px}
.section-title{margin:0 0 13px;font:400 clamp(2.4rem,4.5vw,4rem)/1.04 var(--serif);letter-spacing:-.04em;color:var(--ink)}
.section-lead{margin:0;color:var(--muted);font-size:.96rem;line-height:1.8;max-width:590px}
.content-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.content-card{min-height:250px;padding:32px;background:var(--paper);border:1px solid var(--line);border-radius:4px;position:relative}
.content-card:before{content:"";position:absolute;top:0;left:0;width:42px;height:3px;background:var(--gold)}
.content-card h2{font:400 1.75rem var(--serif);margin:0 0 18px}
.hobby-content{font-size:.9rem;line-height:1.85;color:var(--ink-3)}
.hobby-content p{margin:0 0 14px}.hobby-content p:last-child{margin:0}
/* Buttons */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:13px 19px;border:1px solid var(--line);
 border-radius:3px;background:transparent;color:var(--ink);text-decoration:none;text-transform:uppercase;
 letter-spacing:.1em;font-size:.7rem;font-weight:800;cursor:pointer;transition:all .2s}
.btn:hover:not(:disabled){border-color:var(--gold);color:var(--gold);transform:translateY(-2px)}
.btn.primary{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.btn.primary:hover:not(:disabled){background:var(--gold);border-color:var(--gold);color:#fff}
.btn:disabled{opacity:.4;cursor:not-allowed}
/* Planner */
.planner{padding:clamp(22px,4vw,42px);background:var(--paper);border:1px solid var(--line);border-radius:4px}
.tabs{display:flex;gap:8px;overflow-x:auto;padding:2px 2px 16px;margin-bottom:26px;border-bottom:1px solid var(--line);scrollbar-width:thin}
.tab{flex:1 0 76px;padding:13px 15px;border:1px solid var(--line);border-radius:3px;background:transparent;color:var(--muted);
 font-size:.75rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;cursor:pointer;position:relative}
.tab:hover,.tab[aria-selected=true]{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.tab.rest:not([aria-selected=true]){opacity:.6}.tab .today{display:none;position:absolute;top:-8px;right:4px;padding:3px 6px;
 background:var(--gold);color:#fff;border-radius:2px;font-size:.55rem}.tab.is-today .today{display:block}
.panel-day h3{font:400 2rem var(--serif);margin:0 0 5px}.panel-day .focus{margin:0 0 22px;color:var(--gold);
 font-size:.7rem;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
.ex-list{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.ex-list li{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:17px 18px;background:#f5f1e8;border:1px solid rgba(168,135,78,.13)}
.ex-list li span{font:400 1.08rem var(--serif)}.ex-list li b{font-size:.8rem;color:var(--gold);white-space:nowrap}
.rest-note{padding:22px;background:#f1ecdf;border-left:3px solid var(--gold);color:var(--ink-3);line-height:1.8}
/* Timer */
.timer{display:grid;grid-template-columns:minmax(260px,.85fr) 1.15fr;gap:clamp(28px,6vw,76px);align-items:center;
 padding:clamp(24px,4vw,52px);background:var(--ink);color:var(--paper);border-radius:4px}
.ring-wrap{width:min(100%,330px);margin:auto;position:relative}.ring{width:100%;display:block;transform:rotate(-90deg)}
.ring circle{fill:none;stroke-width:7}.ring .trk{stroke:rgba(255,255,255,.13)}
.ring .prg{stroke:var(--gold-2);stroke-linecap:round;stroke-dasharray:565.49;stroke-dashoffset:0;transition:stroke-dashoffset .8s linear}
.timer[data-phase=rest] .ring .prg{stroke:#aaa18f}.ring-center{position:absolute;inset:0;display:grid;align-content:center;justify-items:center}
.ring-time{font:400 clamp(3rem,6vw,4.5rem)/1 var(--serif);font-variant-numeric:tabular-nums}
.ring-phase{margin-top:12px;color:var(--gold-2);font-size:.7rem;font-weight:800;letter-spacing:.2em;text-transform:uppercase}
.ring-round{margin-top:6px;color:#c2b9a9;font-size:.8rem}
.timer-panel h3{font:400 2rem var(--serif);margin:0 0 9px}.timer-panel>p{color:#c2b9a9;line-height:1.75;font-size:.9rem;margin:0 0 24px}
.presets{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px}
.presets button{padding:9px 12px;border:1px solid rgba(255,255,255,.2);border-radius:3px;background:transparent;color:#eee5d5;font-size:.75rem;cursor:pointer}
.presets button:hover{border-color:var(--gold-2);color:var(--gold-2)}
.fields{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px}
.field label{display:block;margin-bottom:8px;color:#c2b9a9;font-size:.65rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.field input{width:100%;padding:12px;border:1px solid rgba(255,255,255,.22);border-radius:3px;background:#25221c;color:#fff;font-size:1rem}
.field input:disabled{opacity:.5}.timer-total{color:#c2b9a9;font-size:.8rem;margin-bottom:18px}
.timer-ctrl{display:flex;align-items:center;flex-wrap:wrap;gap:10px}.timer .btn.primary{background:var(--gold);border-color:var(--gold)}
.timer .btn:not(.primary){border-color:rgba(255,255,255,.3);color:#fff}.sound{display:flex;align-items:center;gap:8px;margin-left:auto;color:#d7cebf;font-size:.8rem}
.sound input{accent-color:var(--gold)}
/* Exercise library */
.filters{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px}
.filters button{padding:10px 15px;border:1px solid var(--line);border-radius:3px;background:transparent;color:var(--muted);
 font-size:.7rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;cursor:pointer}
.filters button[aria-pressed=true],.filters button:hover{background:var(--ink);border-color:var(--ink);color:#fff}
.library-tools{display:flex;gap:12px;align-items:center;justify-content:space-between;margin:0 0 24px}
.exercise-search{width:min(360px,100%);padding:13px 15px;border:1px solid var(--line);border-radius:3px;background:var(--paper);color:var(--ink)}
.library-count{font-size:.78rem;color:var(--muted)}
.lib-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
.ex-card{padding:12px 12px 22px;background:var(--paper);border:1px solid var(--line);border-radius:4px;transition:transform .25s,border-color .25s}
.ex-card:hover{transform:translateY(-4px);border-color:var(--gold)}
.ex-card .media{margin-bottom:17px}.ex-card:hover .media img{transform:scale(1.04)}
.ex-card .body{padding:0 7px}.ex-card h4{font:400 1.2rem var(--serif);margin:0 0 5px}
.ex-card .cat{display:block;margin-bottom:10px;color:var(--gold);font-size:.65rem;font-weight:800;letter-spacing:.13em;text-transform:uppercase}
.ex-card p{font-size:.82rem;line-height:1.7;color:var(--muted);margin:0}
.ex-card[hidden]{display:none!important}
/* Journey timeline */
.horizontal-scroll{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;overflow-x:auto;padding:2px 2px 12px}
.timeline-card{min-width:0;padding:12px;background:var(--paper);border:1px solid var(--line);border-radius:4px}
.timeline-card .media{margin-bottom:17px}.timeline-card:hover .media img{transform:scale(1.04)}
.timeline-body{padding:0 7px 12px}.timeline-year{display:block;margin-bottom:7px;color:var(--gold);font:italic 1.8rem var(--serif)}
.timeline-card h4{font:400 1.15rem var(--serif);margin:0 0 8px}.timeline-card p{font-size:.82rem;line-height:1.7;color:var(--muted);margin:0}
/* Results */
.compare-wrap{margin-bottom:38px}.compare{position:relative;max-width:540px;margin:auto;aspect-ratio:4/5;overflow:hidden;background:#e9e2d4;border:1px solid var(--line)}
.cmp-layer{position:absolute;inset:0}.cmp-layer img{width:100%;height:100%;object-fit:cover;pointer-events:none}
.cmp-tag{position:absolute;top:14px;padding:8px 12px;background:rgba(20,18,14,.8);color:#fff;font-size:.65rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;z-index:3}
.cmp-tag.l{left:14px}.cmp-tag.r{right:14px}.cmp-handle{position:absolute;top:0;bottom:0;left:50%;width:2px;background:#fff;z-index:4;pointer-events:none}
.cmp-handle:after{content:"↔";position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:42px;height:42px;display:grid;place-items:center;
 border-radius:50%;background:var(--gold);color:#fff;box-shadow:0 4px 18px #0005}
.cmp-range{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:ew-resize;z-index:5;margin:0}
.progress-grid{display:grid;grid-template-columns:1.2fr .8fr;gap:16px}
.panel{padding:clamp(24px,3.5vw,38px);background:var(--paper);border:1px solid var(--line);border-radius:4px;min-width:0}
.panel h3{font:400 1.6rem var(--serif);margin:0 0 6px}.panel .sub{margin:0 0 24px;color:var(--muted);font-size:.8rem}
.chart{width:100%;height:auto;display:block;overflow:visible}.chart .grid-line{stroke:var(--line);stroke-width:1}
.chart text{font:11px var(--sans);fill:var(--muted)}.chart .ln{fill:none;stroke:var(--gold);stroke-width:3;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:1;stroke-dashoffset:1;transition:stroke-dashoffset 1.5s}
.chart .ar{fill:url(#fwArea);opacity:0;transition:opacity 1s .4s}.chart .dot{fill:var(--paper);stroke:var(--gold);stroke-width:2.5;opacity:0;transition:opacity .5s .8s}
.in .chart .ln{stroke-dashoffset:0}.in .chart .ar,.in .chart .dot{opacity:1}
.skill{margin-bottom:19px}.skill:last-child{margin:0}.skill-top{display:flex;justify-content:space-between;gap:12px;margin-bottom:8px;color:var(--ink-3);font-size:.8rem}
.skill-top b{color:var(--ink);font-weight:750}.bar{height:7px;background:#e9e2d4;overflow:hidden}.bar i{display:block;width:0;height:100%;background:linear-gradient(90deg,var(--gold),var(--gold-2));transition:width 1.2s}
/* Gallery */
.gallery{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));grid-auto-rows:190px;gap:12px}
.shot{position:relative;margin:0;overflow:hidden;background:#e9e2d4;border-radius:3px}
.shot.wide{grid-column:span 2}.shot.tall{grid-row:span 2}
.shot button{width:100%;height:100%;padding:0;border:0;background:none;cursor:zoom-in}
.shot img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .6s}
.shot:hover img{transform:scale(1.06)}
.shot figcaption{position:absolute;left:10px;bottom:10px;padding:8px 12px;background:rgba(20,18,14,.82);color:#fff;font-size:.72rem;pointer-events:none}
.lightbox{position:fixed;inset:0;z-index:10000;display:none;align-items:center;justify-content:center;padding:24px;background:rgba(15,14,12,.94)}
.lightbox.open{display:flex}.lightbox figure{margin:0;max-width:min(1100px,100%);text-align:center}
.lightbox img{max-width:100%;max-height:78vh;border-radius:3px}.lightbox figcaption{margin-top:14px;color:var(--gold-3);font:italic 1.1rem var(--serif)}
.lb-btn{position:absolute;width:46px;height:46px;border:1px solid rgba(212,188,139,.4);border-radius:50%;background:#ffffff12;color:#fff;font-size:1.35rem;cursor:pointer}
.lb-btn:hover{background:var(--gold)}.lb-close{top:22px;right:22px}.lb-prev{left:22px;top:50%}.lb-next{right:22px;top:50%}
/* FAQ / stats / CTA */
.faq-section{max-width:850px;margin-inline:auto}
details.glass-accordion{margin-bottom:10px;background:var(--paper);border:1px solid var(--line);border-radius:3px}
details.glass-accordion summary{display:flex;justify-content:space-between;gap:15px;align-items:center;padding:21px 24px;cursor:pointer;list-style:none;font:400 1.18rem var(--serif)}
details.glass-accordion summary::-webkit-details-marker{display:none}
details.glass-accordion summary:after{content:"+";color:var(--gold);font:300 1.4rem var(--sans)}
details.glass-accordion[open] summary:after{content:"−"}
.accordion-body{padding:0 24px 23px;color:var(--muted);font-size:.88rem;line-height:1.8}
.accordion-body p{margin:0}
.hobby-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.stat-box{padding:30px 20px;text-align:center;background:var(--paper);border:1px solid var(--line);border-radius:3px}
.stat-box .stat-icon{width:35px;height:35px;margin:0 auto 15px;color:var(--gold)}
.stat-box .label{display:block;margin-bottom:8px;color:var(--muted);font-size:.65rem;font-weight:800;letter-spacing:.15em;text-transform:uppercase}
.stat-box .value{font:400 1.4rem var(--serif);color:var(--ink)}
.cta{padding:clamp(38px,6vw,72px);text-align:center;background:var(--ink);color:var(--paper);border-radius:4px}
.cta .section-title{color:var(--paper)}.cta p{max-width:540px;margin:0 auto 24px;color:#c2b9a9;line-height:1.8}
.cta-row{display:flex;justify-content:center;flex-wrap:wrap;gap:10px}.cta .btn.primary{background:var(--gold);border-color:var(--gold)}
.page-end{padding-bottom:60px}
/* Floating navigation */
.dock{position:fixed;z-index:900;left:50%;bottom:18px;transform:translate(-50%,130%);display:flex;gap:3px;max-width:calc(100vw - 24px);
 padding:6px;overflow-x:auto;border:1px solid rgba(168,135,78,.3);border-radius:5px;background:rgba(251,250,245,.94);
 box-shadow:0 12px 35px #14120e20;backdrop-filter:blur(12px);opacity:0;transition:transform .35s,opacity .35s;scrollbar-width:none}
.dock::-webkit-scrollbar{display:none}.dock.show{transform:translate(-50%,0);opacity:1}
.dock a{flex:none;padding:10px 13px;text-decoration:none;color:var(--muted);font-size:.64rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.dock a:hover,.dock a.active{background:var(--ink);color:#fff;border-radius:3px}
.reveal{opacity:0;transform:translateY(18px);transition:opacity .65s ease,transform .65s ease}
.reveal.in{opacity:1;transform:none}
@media(max-width:1050px){
 .hobby-workout .container{width:min(100% - 44px,900px)}
 .hobby-hero{grid-template-columns:1fr  .85fr;gap:35px}
 .lib-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .horizontal-scroll{grid-template-columns:repeat(4,270px)}
}
@media(max-width:760px){
 .hobby-workout .container{width:calc(100% - 36px)}
 .hobby-hero{grid-template-columns:1fr;gap:30px;padding:30px 0 55px}
 .hero-text,.hero-image-frame{grid-column:1;grid-row:auto}
 .hobby-hero h1{font-size:clamp(3.2rem,13vw,5rem)}
 .hero-image-frame img{height:clamp(260px,75vw,430px)}
 .hobby-quote{margin-bottom:58px;padding:24px 10px}
 .marquee-section{margin-bottom:72px}
 .content-grid,.progress-grid{grid-template-columns:1fr}
 .content-card{min-height:0;padding:26px}
 .ex-list{grid-template-columns:1fr}
 .timer{grid-template-columns:1fr;gap:22px}
 .ring-wrap{max-width:250px}
 .fields{grid-template-columns:repeat(3,minmax(0,1fr))}
 .horizontal-scroll{grid-template-columns:repeat(4,260px)}
 .gallery{grid-template-columns:repeat(2,minmax(0,1fr));grid-auto-rows:150px;gap:9px}
 .hobby-stats{grid-template-columns:1fr}
 .library-tools{align-items:stretch;flex-direction:column}
 .exercise-search{width:100%}
 .sound{margin-left:0}
 .lb-prev{left:8px}.lb-next{right:8px}.lb-close{top:10px;right:10px}
 .dock a{padding:10px 11px}
}
@media(max-width:420px){
 .lib-grid{grid-template-columns:1fr}
 .fields{gap:7px}.field input{padding:10px 7px}
 .chip{font-size:.7rem;padding:8px 10px}
 .gallery{grid-auto-rows:125px}
}
@media(prefers-reduced-motion:reduce){
 .hobby-workout *, .hobby-workout *:before,.hobby-workout *:after,.dock,.lightbox{animation:none!important;transition:none!important;scroll-behavior:auto!important}
 .reveal{opacity:1;transform:none}.marquee-track{animation:none}
 .chart .ln{stroke-dashoffset:0}.chart .ar,.chart .dot{opacity:1}.bar i{transition:none}
}
</style>

<div class="read-progress" id="readProgress" role="presentation"></div>
<main class="hobby-workout" id="top">
  <div class="container">
    <a href="<?php echo esc_url( home_url('/friends/frank/') ); ?>" class="back-link">Back to Frank</a>

    <section class="hobby-hero">
      <div class="hero-text">
        <p class="kicker">A personal practice · Est. <?php echo esc_html( $profile['since'] ); ?></p>
        <h1 class="reveal">Home Workout <em>&amp; Discipline.</em></h1>
        <p class="hero-sub reveal"><?php echo esc_html( $profile['subtitle'] ); ?></p>
        <div class="hero-chips reveal">
          <span class="chip">Training since <b><?php echo esc_html( $profile['since'] ); ?></b></span>
          <span class="chip">Frequency <b><?php echo (int) $profile['per_week']; ?>x / week</b></span>
          <span class="chip">Focus <b><?php echo esc_html( $profile['focus'] ); ?></b></span>
        </div>
      </div>
      <div class="hero-image-frame reveal">
        <?php echo fw_media( $hero_img, 'Frank working out at home', '4-3' ); ?>
      </div>
    </section>

    <blockquote class="hobby-quote reveal">
      <?php if ( $quote !== '' ) : ?>
        <?php echo wp_kses( $quote, [ 'em' => [], 'strong' => [], 'i' => [], 'b' => [], 'br' => [] ] ); ?>
      <?php else : ?>
        “The body achieves what the mind believes. No gym, no excuse — <em>just consistency and grit.</em>”
      <?php endif; ?>
    </blockquote>
  </div>

  <div class="marquee-section" aria-hidden="true"><div class="marquee-track">
    <?php for ( $i = 0; $i < 2; $i++ ) : foreach ( [ 'Calisthenics', 'Endurance', 'Consistency', 'Strength', 'Discipline', 'No Excuses' ] as $m ) : ?>
      <span><?php echo esc_html( $m ); ?></span>
    <?php endforeach; endfor; ?>
  </div></div>

  <div class="container">
    <section class="block" id="approach">
      <div class="section-head reveal"><h2 class="section-title">The <em>method.</em></h2>
        <p class="section-lead">A sustainable approach built around bodyweight strength, consistency and recovery.</p></div>
      <div class="content-grid">
        <article class="content-card reveal"><h2>The <em>Mindset.</em></h2><div class="hobby-content">
          <?php if ( $mindset ) : foreach ( $mindset as $p ) : ?>
            <p><?php echo wp_kses( $p, [ 'em' => [], 'strong' => [], 'i' => [], 'b' => [], 'a' => [ 'href' => [] ], 'br' => [] ] ); ?></p>
          <?php endforeach; else : ?><p>Working out at home taught me that discipline is built in small, quiet moments. No audience — just progress.</p><p>It is about showing up for yourself, even when no one is watching.</p><?php endif; ?>
        </div></article>
        <article class="content-card reveal"><h2>The <em>Routine.</em></h2><div class="hobby-content">
          <p>I focus on pure <strong>calisthenics</strong>: push-ups, pull-ups, squats and core work. No fancy equipment needed.</p>
          <p>The key is progressive overload — adding reps, slowing the tempo and staying consistent <?php echo (int) $profile['per_week']; ?> times a week.</p>
        </div></article>
        <article class="content-card reveal"><h2>The <em>Endurance.</em></h2><div class="hobby-content">
          <p>It is not about how much you lift, but how long you can sustain the effort. Cardiovascular health matters just as much as strength.</p>
          <p>I mix in jump rope, shadow boxing and HIIT to keep my heart rate up and my body adapting.</p>
        </div></article>
      </div>
    </section>

    <section class="block" id="plan">
      <div class="section-head reveal"><h2 class="section-title">Weekly <em>training plan.</em></h2>
        <p class="section-lead">Select a day to explore the workout split, including dedicated recovery days.</p></div>
      <div class="planner reveal">
        <div class="tabs" role="tablist" aria-label="Days of the week">
          <?php foreach ( $week as $i => $d ) : ?>
            <button class="tab<?php echo $d['items'] ? '' : ' rest'; ?>" role="tab" id="tab-<?php echo $i; ?>" aria-controls="day-<?php echo $i; ?>" aria-selected="false" data-day="<?php echo $i; ?>" tabindex="-1"><?php echo esc_html( $d['d'] ); ?><span class="today">Today</span></button>
          <?php endforeach; ?>
        </div>
        <?php foreach ( $week as $i => $d ) : ?>
          <div class="panel-day" role="tabpanel" id="day-<?php echo $i; ?>" aria-labelledby="tab-<?php echo $i; ?>" hidden>
            <h3><?php echo esc_html( $d['name'] ); ?></h3><p class="focus"><?php echo esc_html( $d['focus'] ); ?></p>
            <?php if ( $d['items'] ) : ?><ul class="ex-list"><?php foreach ( $d['items'] as $it ) : ?><li><span><?php echo esc_html( $it[0] ); ?></span><b><?php echo esc_html( $it[1] ); ?></b></li><?php endforeach; ?></ul>
            <?php else : ?><div class="rest-note">Recovery is part of the program. Sleep well, stretch lightly and let your muscles rebuild so the next session is stronger.</div><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="block" id="timer">
      <div class="section-head reveal"><h2 class="section-title">Interval <em>timer.</em></h2>
        <p class="section-lead">A configurable work-and-rest timer for HIIT, circuits and focused training blocks.</p></div>
      <div class="timer reveal" id="timerBox" data-phase="idle">
        <div class="ring-wrap"><svg class="ring" viewBox="0 0 200 200" aria-hidden="true"><circle class="trk" cx="100" cy="100" r="90"/><circle class="prg" id="ringPrg" cx="100" cy="100" r="90"/></svg>
          <div class="ring-center"><div class="ring-time" id="tTime">00:40</div><div class="ring-phase" id="tPhase">Ready</div><div class="ring-round" id="tRound">Round 1 / 8</div></div>
        </div>
        <div class="timer-panel"><h3>Configure your session</h3><p>Choose a preset or enter your own work interval, recovery time and number of rounds.</p>
          <div class="presets" role="group" aria-label="Timer presets"><button type="button" data-w="20" data-r="10" data-n="8">Tabata 20/10 × 8</button><button type="button" data-w="40" data-r="20" data-n="8">Endurance 40/20 × 8</button><button type="button" data-w="30" data-r="30" data-n="6">Beginner 30/30 × 6</button></div>
          <div class="fields"><div class="field"><label for="tWork">Work (sec)</label><input id="tWork" type="number" min="5" max="600" value="40" inputmode="numeric"></div><div class="field"><label for="tRest">Rest (sec)</label><input id="tRest" type="number" min="0" max="600" value="20" inputmode="numeric"></div><div class="field"><label for="tRounds">Rounds</label><input id="tRounds" type="number" min="1" max="50" value="8" inputmode="numeric"></div></div>
          <div class="timer-total" id="tTotal" aria-live="polite"></div><div class="timer-ctrl"><button class="btn primary" id="tStart" type="button">Start</button><button class="btn" id="tReset" type="button">Reset</button><label class="sound"><input type="checkbox" id="tSound" checked> Sound cues</label></div>
        </div>
      </div>
    </section>

    <section class="block" id="library">
      <div class="section-head reveal"><h2 class="section-title">Exercise <em>library.</em></h2><p class="section-lead">Browse the key movements and practical form cues behind the routine.</p></div>
      <div class="filters reveal" role="group" aria-label="Filter exercises">
        <?php foreach ( $cats as $key => $label ) : ?><button type="button" data-filter="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo $key === 'all' ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button><?php endforeach; ?>
      </div>
      <div class="library-tools reveal"><input class="exercise-search" id="exerciseSearch" type="search" placeholder="Search exercises..." aria-label="Search exercises"><span class="library-count" id="libraryCount" aria-live="polite"><?php echo count($library); ?> exercises</span></div>
      <div class="lib-grid reveal">
        <?php foreach ( $library as $ex ) : ?><article class="ex-card" data-cat="<?php echo esc_attr( $ex['cat'] ); ?>">
          <?php echo fw_media( $ex['img'], $ex['name'], '4-3' ); ?><div class="body"><h4><?php echo esc_html( $ex['name'] ); ?></h4><span class="cat"><?php echo esc_html( $cats[ $ex['cat'] ] ); ?></span><p><?php echo esc_html( $ex['cue'] ); ?></p></div>
        </article><?php endforeach; ?>
      </div>
    </section>

   

    

    <section class="block faq-section" id="faq"><div class="section-head reveal"><h2 class="section-title">Frequently asked <em>questions.</em></h2></div><div class="reveal">
      <?php foreach ( $faqs as $i => $f ) : ?><details class="glass-accordion"<?php echo $i === 0 ? ' open' : ''; ?>><summary><?php echo esc_html( $f['q'] ); ?></summary><div class="accordion-body"><p><?php echo esc_html( $f['a'] ); ?></p></div></details><?php endforeach; ?>
    </div></section>

    <section class="block hobby-stats reveal">
      <div class="stat-box"><svg class="stat-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 0-4 12.74V17a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-2.26A7 7 0 0 0 12 2Zm-3 19h6v-2H9v2Z"/></svg><span class="label">Training focus</span><div class="value"><?php echo esc_html( $profile['focus'] ); ?></div></div>
      <div class="stat-box"><svg class="stat-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Zm0 16H5V5h14v14Z"/></svg><span class="label">Weekly frequency</span><div class="value"><span data-count="<?php echo (int) $profile['per_week']; ?>">0</span>x / week</div></div>
      <div class="stat-box"><svg class="stat-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m16 6 2.3 2.3-4.9 4.9-4-4L2 16.6 3.4 18l6-6 4 4 6.3-6.3L22 12V6z"/></svg><span class="label">Years training</span><div class="value"><span data-count="<?php echo max( 1, (int) date('Y') - (int) $profile['since'] ); ?>">0</span>+ years</div></div>
    </section>

    <?php $active_links = array_filter( $links ); if ( $active_links ) : ?><section class="block page-end"><div class="cta reveal">
      <h2 class="section-title">Train <em>together?</em></h2><p>Follow my progress or send a challenge. I am always up for sharing routines and keeping each other accountable.</p>
      <div class="cta-row"><?php foreach ( $active_links as $label => $url ) : ?><a class="btn primary" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a><?php endforeach; ?></div>
    </div></section><?php else : ?><div class="page-end"></div><?php endif; ?>
  </div>

  <nav class="dock" id="dock" aria-label="Page sections">
    <a href="#approach">Method</a><a href="#plan">Plan</a><a href="#timer">Timer</a><a href="#library">Exercises</a><a href="#journey">Journey</a><a href="#results">Progress</a><a href="#gallery">Journal</a><a href="#faq">FAQ</a>
  </nav>
  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button class="lb-btn lb-close" id="lbClose" aria-label="Close">✕</button><button class="lb-btn lb-prev" id="lbPrev" aria-label="Previous photo">‹</button>
    <figure><img id="lbImg" src="" alt=""><figcaption id="lbCap"></figcaption></figure><button class="lb-btn lb-next" id="lbNext" aria-label="Next photo">›</button>
  </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isDesktop = window.matchMedia('(min-width: 769px)').matches;

  /* 1. Reveal + counters + bars */
  function runCounter(el) {
    const to = +el.dataset.count; if (reduceMotion) { el.textContent = to; return; }
    const t0 = performance.now(), dur = 1400;
    (function tick(t) {
      const p = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(to * e);
      if (p < 1) requestAnimationFrame(tick);
    })(t0);
  }
  function onReveal(node) {
    node.classList.add('in');
    node.querySelectorAll('[data-count]').forEach(runCounter);
    node.querySelectorAll('.bar i').forEach(b => b.style.width = b.dataset.w + '%');
  }
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduceMotion) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry, i) => {
        if (entry.isIntersecting) { setTimeout(() => onReveal(entry.target), i * 100); observer.unobserve(entry.target); }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });
    reveals.forEach(r => observer.observe(r));
  } else { reveals.forEach(onReveal); }

  /* 2. Reading progress + dock visibility */
  const progressBar = document.getElementById('readProgress');
  const dock = document.getElementById('dock');
  let ticking = false;
  window.addEventListener('scroll', () => {
    if (ticking) return;
    requestAnimationFrame(() => {
      const st = document.documentElement.scrollTop || document.body.scrollTop;
      const sh = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      if (progressBar && sh > 0) progressBar.style.width = (st / sh * 100) + '%';
      if (dock) dock.classList.toggle('show', st > 700);
      ticking = false;
    });
    ticking = true;
  }, { passive: true });

  /* 3. Dock scroll-spy */
  const dockLinks = [...document.querySelectorAll('.dock a')];
  if ('IntersectionObserver' in window && dockLinks.length) {
    const spy = new IntersectionObserver((entries) => {
      entries.forEach(en => { if (en.isIntersecting) dockLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + en.target.id)); });
    }, { rootMargin: '-40% 0px -55% 0px' });
    dockLinks.forEach(a => { const s = document.querySelector(a.getAttribute('href')); if (s) spy.observe(s); });
  }

  /* 4. Cursor glow + parallax background */
  const cursorGlow = document.getElementById('cursorGlow');
  const workoutBg = document.getElementById('workoutBg');
  if (isDesktop && !reduceMotion) {
    document.addEventListener('mousemove', (e) => {
      if (cursorGlow) { cursorGlow.style.left = e.clientX + 'px'; cursorGlow.style.top = e.clientY + 'px'; }
      if (workoutBg) {
        const cx = (e.clientX / window.innerWidth - 0.5) * 2, cy = (e.clientY / window.innerHeight - 0.5) * 2;
        workoutBg.style.transform = `translate(${cx * 20}px, ${cy * 20}px)`;
      }
    }, { passive: true });
  }

  /* 5. 3D tilt */
  if (isDesktop && !reduceMotion) {
    document.querySelectorAll('[data-tilt]').forEach(card => {
      card.addEventListener('mousemove', e => {
        const r = card.getBoundingClientRect();
        const px = (e.clientX - r.left) / r.width - 0.5, py = (e.clientY - r.top) / r.height - 0.5;
        card.style.transform = `perspective(1000px) rotateY(${px * 5}deg) rotateX(${-py * 5}deg) translateY(-4px)`;
      });
      card.addEventListener('mouseleave', () => { card.style.transform = ''; });
    });
  }

  /* 6. Weekly planner tabs (opens on today) */
  const tabs = [...document.querySelectorAll('.tab')];
  if (tabs.length) {
    const panels = tabs.map(t => document.getElementById(t.getAttribute('aria-controls')));
    function selectTab(i, focus) {
      tabs.forEach((t, k) => { const on = k === i; t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1; panels[k].hidden = !on; });
      if (focus) tabs[i].focus();
    }
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => selectTab(i));
      t.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight') { e.preventDefault(); selectTab((i + 1) % tabs.length, true); }
        if (e.key === 'ArrowLeft')  { e.preventDefault(); selectTab((i - 1 + tabs.length) % tabs.length, true); }
      });
    });
    const today = (new Date().getDay() + 6) % 7; // Monday = 0
    tabs[today].classList.add('is-today');
    selectTab(today);
  }

  /* 7. Interval timer */
  const box = document.getElementById('timerBox');
  if (box) {
    const $ = id => document.getElementById(id);
    const inW = $('tWork'), inR = $('tRest'), inN = $('tRounds');
    const elTime = $('tTime'), elPhase = $('tPhase'), elRound = $('tRound'), elTotal = $('tTotal');
    const btnStart = $('tStart'), btnReset = $('tReset'), ring = $('ringPrg'), sound = $('tSound');
    const C = 2 * Math.PI * 90;
    let S = { phase: 'idle', round: 1, left: 0, total: 0, id: null, W: 40, R: 20, N: 8 };
    let actx = null;

    const clamp = (v, a, b, d) => { v = parseInt(v, 10); return isNaN(v) ? d : Math.min(b, Math.max(a, v)); };
    const fmt = s => String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
    function readInputs() { S.W = clamp(inW.value, 5, 600, 40); S.R = clamp(inR.value, 0, 600, 20); S.N = clamp(inN.value, 1, 50, 8); }
    function beep(freq, dur) {
      if (!sound.checked) return;
      try {
        actx = actx || new (window.AudioContext || window.webkitAudioContext)();
        const o = actx.createOscillator(), g = actx.createGain();
        o.frequency.value = freq; o.type = 'sine'; o.connect(g); g.connect(actx.destination);
        g.gain.setValueAtTime(0.0001, actx.currentTime);
        g.gain.exponentialRampToValueAtTime(0.25, actx.currentTime + 0.02);
        g.gain.exponentialRampToValueAtTime(0.0001, actx.currentTime + dur);
        o.start(); o.stop(actx.currentTime + dur + 0.02);
      } catch (e) {}
    }
    function totals() {
      readInputs();
      const secs = S.W * S.N + S.R * (S.N - 1);
      elTotal.textContent = 'Total session: ' + Math.floor(secs / 60) + ' min ' + (secs % 60) + ' sec';
    }
    function draw() {
      box.dataset.phase = S.phase;
      elTime.textContent = fmt(S.left);
      elRound.textContent = 'Round ' + S.round + ' / ' + S.N;
      elPhase.textContent = { idle: 'Ready', work: 'Work', rest: 'Rest', done: 'Complete' }[S.phase];
      ring.style.strokeDasharray = C;
      ring.style.strokeDashoffset = S.total ? C * (1 - S.left / S.total) : 0;
      if (S.phase === 'done') ring.style.strokeDashoffset = 0;
    }
    function enter(phase) {
      S.phase = phase;
      if (phase === 'work') { S.left = S.total = S.W; beep(880, .25); }
      if (phase === 'rest') { S.left = S.total = S.R; beep(440, .25); }
      if (phase === 'done') { S.left = 0; S.total = 1; beep(1200, .6); if (navigator.vibrate) navigator.vibrate(300); stop(); btnStart.textContent = 'Start again'; }
      draw();
    }
    function tick() {
      S.left--;
      if (S.left > 0 && S.left <= 3) beep(660, .08);
      if (S.left <= 0) {
        if (S.phase === 'work') {
          if (S.round >= S.N) return enter('done');
          if (S.R > 0) return enter('rest');
          S.round++; return enter('work');
        }
        if (S.phase === 'rest') { S.round++; return enter('work'); }
      }
      draw();
    }
    function stop() { clearInterval(S.id); S.id = null; }
    function setInputs(dis) { [inW, inR, inN].forEach(i => i.disabled = dis); }
    function reset() {
      stop(); readInputs(); S.phase = 'idle'; S.round = 1; S.left = S.W; S.total = S.W;
      setInputs(false); btnStart.textContent = 'Start'; totals(); draw(); ring.style.strokeDashoffset = 0;
    }
    btnStart.addEventListener('click', () => {
      if (S.id) { stop(); btnStart.textContent = 'Resume'; return; }
      if (S.phase === 'idle' || S.phase === 'done') { readInputs(); S.round = 1; setInputs(true); enter('work'); }
      btnStart.textContent = 'Pause';
      S.id = setInterval(tick, 1000);
    });
    btnReset.addEventListener('click', reset);
    [inW, inR, inN].forEach(i => i.addEventListener('input', () => { if (!S.id && (S.phase === 'idle' || S.phase === 'done')) reset(); }));
    document.querySelectorAll('.presets button').forEach(b => b.addEventListener('click', () => {
      if (S.id) return;
      inW.value = b.dataset.w; inR.value = b.dataset.r; inN.value = b.dataset.n; reset();
    }));
    reset();
  }

  /* 8. Exercise library filter */
  const fBtns = [...document.querySelectorAll('.filters button')];
  const cards = [...document.querySelectorAll('.ex-card')];
  fBtns.forEach(b => b.addEventListener('click', () => {
    fBtns.forEach(x => x.setAttribute('aria-pressed', x === b));
    cards.forEach(c => c.hidden = !(b.dataset.filter === 'all' || c.dataset.cat === b.dataset.filter));
  }));

  /* 9. Before / after slider */
  const range = document.getElementById('cmpRange');
  if (range) {
    const before = document.getElementById('cmpBefore'), handle = document.getElementById('cmpHandle');
    const apply = () => { const v = +range.value; before.style.clipPath = `inset(0 ${100 - v}% 0 0)`; handle.style.left = v + '%'; };
    range.addEventListener('input', apply); apply();
  }

  /* 10. Gallery lightbox */
  const items = [...document.querySelectorAll('[data-lightbox]')];
  const lb = document.getElementById('lightbox');
  if (lb && items.length) {
    const img = document.getElementById('lbImg'), cap = document.getElementById('lbCap');
    let idx = 0, opener = null;
    const show = i => { idx = (i + items.length) % items.length; img.src = items[idx].dataset.src; img.alt = cap.textContent = items[idx].dataset.caption; };
    const open = i => { opener = document.activeElement; show(i); lb.classList.add('open'); document.getElementById('lbClose').focus(); };
    const close = () => { lb.classList.remove('open'); if (opener) opener.focus(); };
    items.forEach((el, i) => el.addEventListener('click', () => open(i)));
    document.getElementById('lbClose').addEventListener('click', close);
    document.getElementById('lbPrev').addEventListener('click', () => show(idx - 1));
    document.getElementById('lbNext').addEventListener('click', () => show(idx + 1));
    lb.addEventListener('click', e => { if (e.target === lb) close(); });
    document.addEventListener('keydown', e => {
      if (!lb.classList.contains('open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') show(idx - 1);
      if (e.key === 'ArrowRight') show(idx + 1);
    });
  }
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
  const search = document.getElementById('exerciseSearch');
  const count = document.getElementById('libraryCount');
  const cards = [...document.querySelectorAll('.ex-card')];
  const filters = [...document.querySelectorAll('.filters button')];
  let activeCategory = 'all';
  function updateLibrary() {
    const q = (search?.value || '').trim().toLowerCase();
    let visible = 0;
    cards.forEach(card => {
      const matchesCategory = activeCategory === 'all' || card.dataset.cat === activeCategory;
      const matchesText = !q || card.textContent.toLowerCase().includes(q);
      card.hidden = !(matchesCategory && matchesText);
      if (!card.hidden) visible++;
    });
    if (count) count.textContent = visible + (visible === 1 ? ' exercise' : ' exercises');
  }
  filters.forEach(button => button.addEventListener('click', () => {
    activeCategory = button.dataset.filter;
    updateLibrary();
  }));
  search?.addEventListener('input', updateLibrary);
  updateLibrary();
});
</script>

<?php get_footer(); ?>
