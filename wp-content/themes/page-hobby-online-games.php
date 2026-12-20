
<?php
/**
 * Template Name: Hobby - Online Games - frank
 * Template Post Type: page
 * Professional Online Games Portfolio
 *
 * GAME IMAGES:
 * Place these files inside:
 * /wp-content/themes/YOUR-THEME/assets/images/
 *
 * mlbb.jpg
 * codm1.jpg
 * witcher.jpg
 * frankplay.jpg (optional hero image)
 */

get_header();

/* =====================================================================
   CONTENT
   ===================================================================== */

$profile = [
  'since'    => 2018,
  'main'     => 'MOBA / FPS',
  'style'    => 'Competitive',
  'peak'     => 'Diamond',
  'subtitle' => 'Strategy, split-second decisions and teamwork — what years of competitive play have taught me.',
];

$links = [
  'Discord' => '',
  'Twitch'  => '',
  'YouTube' => '',
];

$hero_img = 'frankplay.jpg';

$ranks = ['Bronze', 'Silver', 'Gold', 'Platinum', 'Diamond'];
$peak_index = 4;

/* Game library using your own uploaded images */
$games = [
  [
    'name'  => 'Mobile Legends: Bang Bang',
    'genre' => 'moba',
    'image' => 'mlbb.jpg',
    'note'  => 'The competitive core of my gaming: drafting, rotations and coordinated team fights.'
  ],
  [
    'name'  => 'Call of Duty: Mobile',
    'genre' => 'fps',
    'image' => 'codm1.jpg',
    'note'  => 'Fast-paced FPS where map awareness, aim control and teamwork decide the match.'
  ],
  [
    'name'  => 'The Witcher 3: Wild Hunt',
    'genre' => 'rpg',
    'image' => 'witcher.jpg',
    'note'  => 'Open-world story and exploration — my way to slow down and unwind.'
  ],
];

$genre_labels = [
  'all'      => 'All',
  'moba'     => 'MOBA',
  'fps'      => 'FPS',
  'rpg'      => 'RPG',
  'strategy' => 'Strategy'
];

$timeline = [
  [
    'year'  => '2018',
    'title' => 'The Start',
    'text'  => 'Began with offline games and LAN parties, where I learned the basic mechanics of gaming.'
  ],
  [
    'year'  => '2020',
    'title' => 'Ranked Grind',
    'text'  => 'When the pandemic hit I moved to PC gaming and climbed from Bronze to Diamond in a popular MOBA.'
  ],
  [
    'year'  => '2022',
    'title' => 'Competitive Edge',
    'text'  => 'Joined small-scale online tournaments and realized how different playing to win is from playing for fun.'
  ],
  [
    'year'  => '2024',
    'title' => 'Casual & Chill',
    'text'  => 'Today I focus on playing with friends: less toxicity, more fun and teamwork.'
  ],
];

$transfer = [
  [
    'game' => 'Split-second decisions',
    'work' => 'Debugging under pressure',
    'text' => 'A single call can win or lose a match. Learning to decide quickly with incomplete information helps me stay calm when a bug shows up near a deadline.'
  ],
  [
    'game' => 'Reading the meta',
    'work' => 'Learning new technology',
    'text' => 'Every patch changes the game. Adapting to new strategies feels a lot like picking up a new framework or tool.'
  ],
  [
    'game' => 'Squad communication',
    'work' => 'Working with a capstone team',
    'text' => 'Coordination and trust decide matches and projects alike. I carry the same habits of clear calls and shared goals into building systems with my team.'
  ],
];

$faqs = [
  [
    'q' => 'What is your favorite genre?',
    'a' => 'MOBAs and FPS games. I love the competitive side and the high skill ceiling. I also enjoy open-world RPGs for the story and exploration.'
  ],
  [
    'q' => 'How do you deal with toxic players?',
    'a' => 'The mute button is my best friend. I focus on my own gameplay and do not let negativity affect my performance. At the end of the day, it is just a game.'
  ],
  [
    'q' => 'Any advice for beginners?',
    'a' => 'Do not rush the process. Learn the mechanics first, and do not copy pro players without understanding the “why” behind their moves. Most importantly, find a group of friends to play with — it makes the experience ten times better.'
  ],
  [
    'q' => 'How do you balance gaming with school and work?',
    'a' => 'I finish my tasks first and treat ranked sessions as time-boxed. Gaming is my reward and my way to unwind, never a replacement for responsibilities.'
  ],
];

/* =====================================================================
   HELPERS
   ===================================================================== */

if ( ! function_exists('fg_hero_media') ) {
  function fg_hero_media( $file ) {
    $path = get_template_directory() . '/assets/images/' . $file;

    if ( $file && file_exists( $path ) ) {
      return '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/' . $file ) . '" alt="Frank playing online games" loading="eager" decoding="async">';
    }

    return '<svg viewBox="0 0 640 400" role="img" aria-label="Illustration of a gaming setup" preserveAspectRatio="xMidYMid slice">
      <rect width="640" height="400" fill="#ece9e1"/>
      <rect y="300" width="640" height="100" fill="#dedacd"/>
      <rect y="296" width="640" height="6" fill="#c9c3b2"/>
      <rect x="150" y="60" width="340" height="205" rx="14" fill="#20231f"/>
      <rect x="162" y="72" width="316" height="181" rx="8" fill="#2b312c"/>
      <g stroke="#8b7448" stroke-width="3" fill="none" opacity=".95">
        <circle cx="320" cy="162" r="48"/>
        <circle cx="320" cy="162" r="4" fill="#b39a6a"/>
        <line x1="320" y1="98" x2="320" y2="130"/>
        <line x1="320" y1="194" x2="320" y2="226"/>
        <line x1="256" y1="162" x2="288" y2="162"/>
        <line x1="352" y1="162" x2="384" y2="162"/>
      </g>
      <g stroke="#d8c9a8" stroke-width="1" opacity=".18">
        <line x1="162" y1="117" x2="478" y2="117"/>
        <line x1="162" y1="162" x2="478" y2="162"/>
        <line x1="162" y1="207" x2="478" y2="207"/>
        <line x1="240" y1="72" x2="240" y2="253"/>
        <line x1="320" y1="72" x2="320" y2="253"/>
        <line x1="400" y1="72" x2="400" y2="253"/>
      </g>
      <rect x="296" y="265" width="48" height="22" fill="#20231f"/>
      <rect x="262" y="285" width="116" height="10" rx="5" fill="#20231f"/>
      <rect x="180" y="318" width="280" height="34" rx="8" fill="#fbfaf5" stroke="#c9c3b2" stroke-width="2"/>
      <g fill="#dedacd">
        <rect x="192" y="326" width="22" height="8" rx="2"/>
        <rect x="220" y="326" width="22" height="8" rx="2"/>
        <rect x="248" y="326" width="22" height="8" rx="2"/>
        <rect x="276" y="326" width="22" height="8" rx="2"/>
        <rect x="304" y="326" width="22" height="8" rx="2"/>
        <rect x="332" y="326" width="22" height="8" rx="2"/>
        <rect x="360" y="326" width="22" height="8" rx="2"/>
        <rect x="388" y="326" width="22" height="8" rx="2"/>
        <rect x="416" y="326" width="32" height="8" rx="2"/>
      </g>
      <path d="M522 306 a34 34 0 0 1 68 0" fill="none" stroke="#8b7448" stroke-width="8" stroke-linecap="round"/>
      <rect x="512" y="298" width="16" height="30" rx="7" fill="#20231f"/>
      <rect x="584" y="298" width="16" height="30" rx="7" fill="#20231f"/>
      <circle cx="80" cy="110" r="44" fill="#f6f3ea" stroke="#d8d2c1" stroke-width="2"/>
    </svg>';
  }
}

/* Dynamic text from the WordPress page editor */
$raw = get_the_content();

$paras = array_values(
  array_filter(
    array_map(function( $p ) {
      return trim( strip_tags( $p, '<em><strong><i><b><a><br>' ) );
    }, explode( '</p>', $raw )),
    function( $p ) {
      return $p !== '';
    }
  )
);

$quote = isset( $paras[0] ) ? $paras[0] : '';
$escape = array_slice( $paras, 1, 2);

$ladder_w = count( $ranks ) > 1
  ? round( $peak_index / ( count( $ranks ) - 1 ) * 80 )
  : 80;

?>

<style>
html, body {
  overflow-x: clip;
  max-width: 100vw;
  scroll-behavior: smooth;
}

@supports not (overflow: clip) {
  html, body { overflow-x: hidden; }
}

/* ===== HOBBY: ONLINE GAMES ===== */
.hobby-games {
  --bg:#f7f7f5;
  --surface:#ffffff;
  --ink:#20231f;
  --ink-2:#555d56;
  --muted:#70766f;
  --muted-2:#929890;
  --line:rgba(32,35,31,.12);
  --line-soft:rgba(32,35,31,.07);
  --accent:#8b7448;
  --accent-2:#b39a6a;
  --accent-soft:rgba(139,116,72,.10);
  --serif:'Fraunces',Georgia,serif;
  --sans:'Inter',system-ui,sans-serif;
  --ease:cubic-bezier(.22,.8,.2,1);
  --gutter:clamp(24px,6vw,96px);
  --shadow:0 1px 2px rgba(25,30,25,.04), 0 8px 28px rgba(25,30,25,.055);

  background:var(--bg);
  color:var(--ink);
  font-family:var(--sans);
  min-height:100vh;
  position:relative;
  -webkit-font-smoothing:antialiased;
}

.hobby-games *:focus-visible {
  outline:2px solid var(--accent);
  outline-offset:3px;
  border-radius:6px;
}

.hobby-games .container {
  max-width:1180px;
  margin:0 auto;
  padding:0 var(--gutter);
}

.hobby-games section[id] {
  scroll-margin-top:90px;
}

.read-progress {
  position:fixed;
  top:0;
  left:0;
  height:3px;
  width:0%;
  background:var(--ink);
  z-index:9999;
  transition:width .1s ease-out;
}

.back-link {
  display:inline-flex;
  align-items:center;
  gap:10px;
  margin-top:64px;
  font-size:.78rem;
  font-weight:600;
  letter-spacing:.06em;
  text-transform:uppercase;
  color:var(--ink-2);
  text-decoration:none;
  padding:11px 18px;
  border:1px solid var(--line);
  border-radius:10px;
  background:var(--surface);
  transition:all .3s var(--ease);
}

.back-link::before {
  content:"←";
  transition:transform .3s var(--ease);
}

.back-link:hover {
  color:var(--accent);
  border-color:var(--accent);
}

.back-link:hover::before {
  transform:translateX(-3px);
}

/* ===== HERO ===== */
.hero {
  display:grid;
  grid-template-columns:1.1fr .9fr;
  gap:clamp(32px,6vw,80px);
  align-items:center;
  padding:56px 0 72px;
}

.eyebrow {
  display:inline-flex;
  align-items:center;
  gap:10px;
  margin:0 0 20px;
  font-size:.72rem;
  font-weight:600;
  letter-spacing:.2em;
  text-transform:uppercase;
  color:var(--accent);
}

.eyebrow::before {
  content:"";
  width:28px;
  height:1px;
  background:var(--accent);
}

.hero h1 {
  font-family:var(--serif);
  font-weight:500;
  font-size:clamp(2.6rem,6vw,4.4rem);
  line-height:1.06;
  letter-spacing:-.03em;
  margin:0 0 20px;
}

.hero h1 em,
.section-title em {
  font-style:italic;
  color:var(--accent);
}

.hero-sub {
  margin:0 0 36px;
  max-width:520px;
  font-size:1.05rem;
  line-height:1.75;
  color:var(--ink-2);
}

.metrics {
  display:grid;
  grid-template-columns:repeat(3,auto);
  justify-content:start;
  border-top:1px solid var(--line);
  padding-top:24px;
}

.metric {
  padding-right:28px;
  margin-right:28px;
  border-right:1px solid var(--line);
}

.metric:last-child {
  border-right:0;
  margin-right:0;
  padding-right:0;
}

.metric b {
  display:block;
  font-family:var(--serif);
  font-weight:500;
  font-size:1.5rem;
  letter-spacing:-.02em;
  line-height:1.1;
}

.metric span {
  display:block;
  margin-top:6px;
  font-size:.74rem;
  font-weight:500;
  letter-spacing:.08em;
  text-transform:uppercase;
  color:var(--muted);
}

.hero-media {
  border-radius:18px;
  overflow:hidden;
  background:#ece9e1;
  box-shadow:var(--shadow);
  border:1px solid var(--line-soft);
  aspect-ratio:8/6;
}

.hero-media img,
.hero-media svg {
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

.pull-quote {
  margin:0 auto 96px;
  max-width:820px;
  padding:8px 0 8px 28px;
  border-left:3px solid var(--accent);
  font-family:var(--serif);
  font-style:italic;
  font-weight:400;
  font-size:clamp(1.25rem,2.4vw,1.7rem);
  line-height:1.55;
  color:var(--ink);
}

.pull-quote em { color:var(--accent); }

/* ===== SECTIONS ===== */
.block { margin-bottom:96px; }

.section-head {
  max-width:640px;
  margin:0 0 36px;
}

.section-title {
  font-family:var(--serif);
  font-weight:500;
  font-size:clamp(1.8rem,3.4vw,2.5rem);
  letter-spacing:-.02em;
  line-height:1.15;
  margin:0 0 12px;
}

.section-lead {
  margin:0;
  font-size:1rem;
  line-height:1.75;
  color:var(--ink-2);
}

.pillars {
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:20px;
}

.pillar {
  padding:32px 28px;
  border-radius:16px;
  background:var(--surface);
  border:1px solid var(--line-soft);
  box-shadow:var(--shadow);
}

.pillar .num {
  display:block;
  font-family:var(--serif);
  font-size:.95rem;
  color:var(--accent);
  margin-bottom:14px;
  letter-spacing:.08em;
}

.pillar h3 {
  font-family:var(--serif);
  font-weight:500;
  font-size:1.5rem;
  margin:0 0 14px;
  letter-spacing:-.01em;
}

.pillar h3 em {
  font-style:italic;
  color:var(--accent);
}

.pillar-body {
  font-size:.95rem;
  line-height:1.8;
  color:var(--ink-2);
}

.pillar-body p { margin:0 0 14px; }
.pillar-body p:last-child { margin:0; }

.btn {
  appearance:none;
  cursor:pointer;
  font:600 .82rem var(--sans);
  letter-spacing:.03em;
  padding:12px 20px;
  border-radius:10px;
  color:var(--ink);
  background:var(--surface);
  border:1px solid var(--line);
  transition:all .25s var(--ease);
  text-decoration:none;
  display:inline-flex;
  align-items:center;
  gap:8px;
}

.btn:hover:not(:disabled) {
  border-color:var(--accent);
  color:var(--accent);
}

.btn:disabled {
  opacity:.45;
  cursor:default;
}

.btn.primary {
  background:var(--ink);
  color:#fff;
  border-color:var(--ink);
}

.btn.primary:hover:not(:disabled) {
  background:#394139;
  border-color:#394139;
  color:#fff;
}

/* ===== RANK LADDER ===== */
.ladder {
  padding:clamp(32px,5vw,52px) clamp(20px,4vw,48px);
  border-radius:18px;
  background:var(--surface);
  border:1px solid var(--line-soft);
  box-shadow:var(--shadow);
}

.ladder-track {
  position:relative;
  display:grid;
  grid-auto-flow:column;
  grid-auto-columns:1fr;
  margin-bottom:28px;
}

.ladder-track::before,
.ladder-fill {
  content:"";
  position:absolute;
  top:27px;
  left:10%;
  right:10%;
  height:3px;
  border-radius:3px;
  background:var(--accent-soft);
}

.ladder-fill {
  right:auto;
  width:0;
  background:var(--accent);
  transition:width 1.8s var(--ease);
}

.in .ladder-fill { width:var(--w); }

.rank {
  position:relative;
  z-index:1;
  text-align:center;
}

.rank .gem {
  width:56px;
  height:56px;
  margin:0 auto 14px;
  display:grid;
  place-items:center;
  border-radius:50%;
  background:var(--surface);
  border:2px solid var(--line);
  color:var(--muted-2);
  transition:all .5s var(--ease);
}

.rank .gem svg {
  width:24px;
  height:24px;
}

.rank .nm {
  font-family:var(--serif);
  font-size:1rem;
  color:var(--muted);
}

.rank.reached .gem {
  border-color:var(--accent);
  color:var(--accent);
}

.rank.reached .nm { color:var(--ink); }

.rank.peak .gem {
  background:var(--ink);
  border-color:var(--ink);
  color:#fff;
  transform:scale(1.12);
}

.rank .peak-tag {
  display:none;
  margin-top:8px;
  font-size:.64rem;
  font-weight:600;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--accent);
}

.rank.peak .peak-tag { display:block; }

.ladder-note {
  margin:0;
  text-align:center;
  font-size:.85rem;
  color:var(--muted);
}

/* ===== GAME LIBRARY ===== */
.filters {
  display:flex;
  flex-wrap:wrap;
  gap:8px;
  margin-bottom:28px;
}

.filters button {
  appearance:none;
  cursor:pointer;
  font:500 .85rem var(--sans);
  padding:9px 16px;
  border-radius:999px;
  color:var(--ink-2);
  background:var(--surface);
  border:1px solid var(--line);
  transition:all .25s;
}

.filters button:hover {
  border-color:var(--accent);
  color:var(--accent);
}

.filters button[aria-pressed="true"] {
  background:var(--ink);
  border-color:var(--ink);
  color:#fff;
}

.lib-grid {
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:20px;
}

.game-card {
  padding:12px 12px 26px;
  border-radius:16px;
  background:var(--surface);
  border:1px solid var(--line-soft);
  box-shadow:var(--shadow);
  transition:transform .3s var(--ease);
}

.game-card:hover { transform:translateY(-3px); }

.game-card[hidden] { display:none !important; }

.game-art {
  position:relative;
  aspect-ratio:16/10;
  border-radius:10px;
  overflow:hidden;
  margin-bottom:20px;
  background:#ece9e1;
}

/* UPDATED: Display your actual game images */
.game-art img {
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
  border-radius:10px;
}

.game-art .genre-tag {
  position:absolute;
  left:12px;
  top:12px;
  font-size:.64rem;
  font-weight:600;
  letter-spacing:.14em;
  text-transform:uppercase;
  padding:5px 10px;
  border-radius:999px;
  background:rgba(247,247,245,.92);
  color:var(--ink);
}

.game-card .body { padding:0 12px; }

.game-card h3 {
  font-family:var(--serif);
  font-weight:500;
  font-size:1.2rem;
  margin:0 0 8px;
  line-height:1.3;
}

.game-card p {
  margin:0;
  font-size:.9rem;
  line-height:1.7;
  color:var(--ink-2);
}

/* ===== REFLEX LAB ===== */
.lab {
  padding:clamp(24px,4vw,40px);
  border-radius:18px;
  background:var(--surface);
  border:1px solid var(--line-soft);
  box-shadow:var(--shadow);
}

.tabs {
  display:inline-flex;
  gap:4px;
  padding:4px;
  margin-bottom:28px;
  border-radius:12px;
  background:var(--accent-soft);
}

.tab {
  appearance:none;
  cursor:pointer;
  padding:10px 20px;
  border-radius:9px;
  border:0;
  font:600 .82rem var(--sans);
  color:var(--ink-2);
  background:transparent;
  transition:all .25s;
}

.tab:hover { color:var(--accent); }

.tab[aria-selected="true"] {
  background:var(--ink);
  color:#fff;
}

.lab-body {
  display:grid;
  grid-template-columns:1.5fr 1fr;
  gap:28px;
  align-items:stretch;
}

.rx-pad {
  appearance:none;
  cursor:pointer;
  width:100%;
  min-height:320px;
  border-radius:14px;
  border:1px solid var(--line);
  font-family:var(--serif);
  font-size:clamp(1.5rem,3.5vw,2.3rem);
  font-weight:500;
  letter-spacing:-.01em;
  color:var(--ink);
  background:var(--bg);
  transition:background .15s,color .15s;
  display:grid;
  place-content:center;
  gap:10px;
  text-align:center;
  padding:24px;
  user-select:none;
  touch-action:manipulation;
}

.rx-pad small {
  font-family:var(--sans);
  font-size:.85rem;
  font-weight:400;
  color:var(--muted);
  letter-spacing:0;
}

.rx-pad[data-state="wait"] {
  background:var(--ink);
  color:#fff;
  border-color:var(--ink);
}

.rx-pad[data-state="wait"] small { color:rgba(255,255,255,.65); }

.rx-pad[data-state="go"] {
  background:var(--accent-2);
  color:var(--ink);
  border-color:var(--accent-2);
}

.rx-pad[data-state="go"] small { color:rgba(32,35,31,.7); }

.rx-pad[data-state="soon"] { background:var(--accent-soft); }

.stats-col {
  display:grid;
  gap:12px;
  align-content:start;
}

.mini {
  padding:18px 20px;
  border-radius:12px;
  background:var(--bg);
  border:1px solid var(--line-soft);
}

.mini .k {
  display:block;
  font-size:.7rem;
  font-weight:600;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--muted);
  margin-bottom:6px;
}

.mini .v {
  font-family:var(--serif);
  font-size:1.8rem;
  font-weight:500;
  letter-spacing:-.02em;
  font-variant-numeric:tabular-nums;
}

.mini .v small {
  font-family:var(--sans);
  font-size:.8rem;
  font-weight:400;
  color:var(--muted);
  margin-left:4px;
}

.verdict {
  padding:14px 18px;
  border-radius:12px;
  background:var(--accent-soft);
  border-left:3px solid var(--accent);
  font-size:.9rem;
  line-height:1.6;
  color:var(--ink-2);
  min-height:3.2em;
}

.arena {
  position:relative;
  min-height:320px;
  border-radius:14px;
  overflow:hidden;
  background-color:var(--bg);
  background-image:
    linear-gradient(var(--line-soft) 1px,transparent 1px),
    linear-gradient(90deg,var(--line-soft) 1px,transparent 1px);
  background-size:32px 32px;
  border:1px solid var(--line);
  touch-action:manipulation;
  user-select:none;
  cursor:crosshair;
}

.arena-overlay {
  position:absolute;
  inset:0;
  display:grid;
  place-content:center;
  gap:14px;
  text-align:center;
  padding:24px;
  background:rgba(247,247,245,.9);
  z-index:3;
}

.arena-overlay h4 {
  margin:0;
  font-family:var(--serif);
  font-weight:500;
  font-size:1.7rem;
}

.arena-overlay p {
  margin:0;
  font-size:.9rem;
  color:var(--ink-2);
}

.arena-overlay[hidden] { display:none; }

.target {
  position:absolute;
  width:46px;
  height:46px;
  margin:-23px 0 0 -23px;
  padding:0;
  border:0;
  border-radius:50%;
  cursor:crosshair;
  background:radial-gradient(circle,#fff 0 14%,var(--accent) 15% 38%,#fff 39% 58%,var(--ink) 59% 100%);
  box-shadow:0 6px 14px rgba(20,25,20,.25);
  animation:pop .15s var(--ease);
  z-index:2;
}

@keyframes pop {
  from { transform:scale(.5); opacity:0; }
  to { transform:scale(1); opacity:1; }
}

.aim-hud {
  display:flex;
  justify-content:space-between;
  margin-bottom:12px;
  font-size:.8rem;
  color:var(--muted);
  font-variant-numeric:tabular-nums;
}

.lab-note {
  margin:24px 0 0;
  font-size:.8rem;
  color:var(--muted-2);
}

/* ===== TIMELINE ===== */
.tl {
  position:relative;
  max-width:760px;
  margin-left:6px;
  border-left:1px solid var(--line);
}

.tl-item {
  position:relative;
  display:grid;
  grid-template-columns:96px 1fr;
  gap:12px;
  padding:0 0 40px 36px;
}

.tl-item:last-child { padding-bottom:0; }

.tl-item::before {
  content:"";
  position:absolute;
  left:-6px;
  top:10px;
  width:11px;
  height:11px;
  border-radius:50%;
  background:var(--bg);
  border:2px solid var(--accent);
}

.tl-year {
  font-family:var(--serif);
  font-size:1.6rem;
  font-weight:500;
  color:var(--accent);
  line-height:1.2;
}

.tl-item h3 {
  font-family:var(--serif);
  font-weight:500;
  font-size:1.3rem;
  margin:2px 0 8px;
}

.tl-item p {
  margin:0;
  font-size:.95rem;
  line-height:1.75;
  color:var(--ink-2);
  max-width:560px;
}

/* ===== SKILLS TRANSFER ===== */
.transfer {
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:20px;
}

.tf-card {
  padding:32px 28px;
  border-radius:16px;
  background:var(--surface);
  border:1px solid var(--line-soft);
  box-shadow:var(--shadow);
}

.tf-card .from {
  display:block;
  font-size:.7rem;
  font-weight:600;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--muted);
  margin-bottom:6px;
}

.tf-card .from-v {
  font-family:var(--serif);
  font-size:1.1rem;
  color:var(--ink-2);
  margin-bottom:14px;
}

.tf-card .arrow {
  display:block;
  color:var(--accent);
  font-size:1.3rem;
  margin-bottom:14px;
}

.tf-card .to {
  display:block;
  font-family:var(--serif);
  font-weight:500;
  font-size:1.4rem;
  letter-spacing:-.01em;
  margin-bottom:14px;
  color:var(--accent);
}

.tf-card p {
  margin:0;
  font-size:.9rem;
  line-height:1.75;
  color:var(--ink-2);
}

/* ===== FAQ ===== */
.faq-section { max-width:800px; }

details.faq {
  border-radius:14px;
  background:var(--surface);
  border:1px solid var(--line-soft);
  margin-bottom:12px;
  overflow:hidden;
}

details.faq[open] { box-shadow:var(--shadow); }

details.faq summary {
  padding:20px 26px;
  cursor:pointer;
  font-family:var(--serif);
  font-size:1.1rem;
  font-weight:500;
  color:var(--ink);
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:16px;
  list-style:none;
}

details.faq summary::-webkit-details-marker { display:none; }

details.faq summary::after {
  content:"+";
  font-family:var(--sans);
  font-size:1.4rem;
  font-weight:300;
  color:var(--accent);
  transition:transform .3s var(--ease);
  flex:none;
}

details.faq[open] summary::after { transform:rotate(45deg); }

.faq-body {
  padding:0 26px 24px;
  font-size:.95rem;
  line-height:1.8;
  color:var(--ink-2);
}

.faq-body p { margin:0; }

/* ===== CTA ===== */
.cta {
  padding:clamp(40px,6vw,64px) clamp(24px,5vw,56px);
  border-radius:18px;
  background:var(--ink);
  color:#fff;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:28px;
  flex-wrap:wrap;
}

.cta h2 {
  font-family:var(--serif);
  font-weight:500;
  font-size:clamp(1.6rem,3vw,2.2rem);
  margin:0 0 8px;
  letter-spacing:-.02em;
}

.cta h2 em {
  font-style:italic;
  color:var(--accent-2);
}

.cta p {
  margin:0;
  max-width:480px;
  line-height:1.7;
  color:rgba(255,255,255,.72);
}

.cta-row {
  display:flex;
  gap:12px;
  flex-wrap:wrap;
}

.cta .btn {
  background:transparent;
  color:#fff;
  border-color:rgba(255,255,255,.35);
}

.cta .btn:hover {
  border-color:#fff;
  color:#fff;
}

.cta .btn.primary {
  background:#fff;
  color:var(--ink);
  border-color:#fff;
}

.cta .btn.primary:hover {
  background:var(--bg);
  color:var(--ink);
}

.page-end { padding-bottom:140px; }

/* ===== FLOATING NAV ===== */
.dock {
  position:fixed;
  left:50%;
  bottom:20px;
  transform:translateX(-50%) translateY(100px);
  z-index:900;
  display:flex;
  gap:2px;
  padding:5px;
  max-width:calc(100vw - 24px);
  overflow-x:auto;
  border-radius:999px;
  background:rgba(255,255,255,.96);
  border:1px solid var(--line);
  box-shadow:0 8px 30px rgba(20,25,20,.12);
  opacity:0;
  transition:transform .45s var(--ease),opacity .45s;
  scrollbar-width:none;
}

.dock::-webkit-scrollbar { display:none; }

.dock.show {
  transform:translateX(-50%);
  opacity:1;
}

.dock a {
  flex:none;
  padding:9px 15px;
  border-radius:999px;
  font-size:.78rem;
  font-weight:500;
  color:var(--ink-2);
  text-decoration:none;
  transition:all .25s;
}

.dock a:hover { color:var(--accent); }

.dock a.active {
  background:var(--ink);
  color:#fff;
}

.reveal {
  opacity:0;
  transform:translateY(14px);
  transition:opacity .55s ease,transform .55s ease;
}

.reveal.in {
  opacity:1;
  transform:none;
}

/* ===== RESPONSIVE ===== */
@media (max-width:1024px) {
  .pillars,
  .transfer {
    grid-template-columns:1fr;
  }

  .lib-grid {
    grid-template-columns:1fr 1fr;
  }

  .lab-body {
    grid-template-columns:1fr;
  }
}

@media (max-width:860px) {
  .hero {
    grid-template-columns:1fr;
    padding-top:40px;
  }

  .hero-media { order:-1; }
}

@media (max-width:768px) {
  .back-link { margin-top:28px; }
  .block { margin-bottom:64px; }

  .lib-grid { grid-template-columns:1fr; }

  .metric {
    padding-right:16px;
    margin-right:16px;
  }

  .metric b { font-size:1.15rem; }

  .tl-item {
    grid-template-columns:1fr;
    gap:2px;
    padding-left:26px;
  }

  .rank .gem {
    width:44px;
    height:44px;
  }

  .rank .gem svg {
    width:20px;
    height:20px;
  }

  .ladder-track::before,
  .ladder-fill {
    top:21px;
  }

  .rank .nm { font-size:.8rem; }

  details.faq summary {
    padding:18px 20px;
    font-size:1.02rem;
  }

  .faq-body { padding:0 20px 22px; }

  .cta {
    flex-direction:column;
    align-items:flex-start;
  }
}

@media (prefers-reduced-motion:reduce) {
  .hobby-games *,
  .hobby-games *::before,
  .hobby-games *::after {
    animation:none !important;
    transition:none !important;
    scroll-behavior:auto !important;
  }

  .reveal {
    opacity:1;
    transform:none;
  }

  .ladder-fill { width:var(--w); }
}
</style>

<div class="read-progress" id="readProgress" role="presentation"></div>

<main class="hobby-games">
  <div class="container">

    <a href="<?php echo esc_url( home_url('/friends/frank/') ); ?>" class="back-link">Back to Frank</a>

    <!-- HERO -->
    <section class="hero">
      <div>
        <p class="eyebrow">Hobby · Online Games</p>
        <h1>Online Games <em>&amp; Competition.</em></h1>

        <p class="hero-sub">
          <?php echo esc_html( $profile['subtitle'] ); ?>
        </p>

        <div class="metrics">
          <div class="metric">
            <b><?php echo (int) $profile['since']; ?></b>
            <span>Playing since</span>
          </div>

          <div class="metric">
            <b><?php echo esc_html( $profile['main'] ); ?></b>
            <span>Main genres</span>
          </div>

          <div class="metric">
            <b><?php echo esc_html( $profile['peak'] ); ?></b>
            <span>Peak rank</span>
          </div>
        </div>
      </div>

      <div class="hero-media">
        <?php echo fg_hero_media( $hero_img ); ?>
      </div>
    </section>

    <!-- QUOTE -->
    <blockquote class="pull-quote reveal">
      <?php if ( $quote !== '' ) : ?>

        <?php echo wp_kses( $quote, [
          'em' => [],
          'strong' => [],
          'i' => [],
          'b' => [],
          'br' => []
        ] ); ?>

      <?php else : ?>

        “Online games taught me teamwork, quick thinking, and how to <em>stay calm under pressure.</em>”

      <?php endif; ?>
    </blockquote>

    <!-- APPROACH -->
    <section class="block" id="approach">
      <div class="section-head reveal">
        <h2 class="section-title">How I <em>play.</em></h2>
        <p class="section-lead">
          Gaming is where I unwind, and also where I sharpen the skills I use every day.
        </p>
      </div>

      <div class="pillars">

        <article class="pillar reveal">
          <span class="num">01</span>
          <h3>The <em>Escape.</em></h3>

          <div class="pillar-body">
            <?php if ( $escape ) : foreach ( $escape as $p ) : ?>

              <p>
                <?php echo wp_kses( $p, [
                  'em' => [],
                  'strong' => [],
                  'i' => [],
                  'b' => [],
                  'a' => [ 'href' => [] ],
                  'br' => []
                ] ); ?>
              </p>

            <?php endforeach; else : ?>

              <p>
                Whether it is ranked matches or casual lobbies, online gaming is where strategy meets community. It is my way to unwind after a long day of coding.
              </p>

              <p>
                It is not just about pressing buttons: it is about reading the map, predicting enemy movements and syncing with your team.
              </p>

            <?php endif; ?>
          </div>
        </article>

        <article class="pillar reveal">
          <span class="num">02</span>
          <h3>The <em>Strategy.</em></h3>

          <div class="pillar-body">
            <p>
              Every game is a puzzle. Whether it is a MOBA, an FPS or a strategy game, you analyze the meta, adapt to your opponent’s playstyle and execute a plan.
            </p>

            <p>
              It sharpens my decision-making. In-game, a split-second call can win or lose the match — just like in real-life development.
            </p>
          </div>
        </article>

        <article class="pillar reveal">
          <span class="num">03</span>
          <h3>The <em>Teamwork.</em></h3>

          <div class="pillar-body">
            <p>
              Communication is key. Playing in a squad teaches you how to lead, how to follow, and how to keep morale high even when you are losing.
            </p>

            <p>
              It is the same principle I apply when building systems with my capstone team: coordination and trust are everything.
            </p>
          </div>
        </article>

      </div>
    </section>

    <!-- RANK LADDER -->
    <section class="block" id="ladder">
      <div class="section-head reveal">
        <h2 class="section-title">Rank <em>ladder.</em></h2>

        <p class="section-lead">
          The climb from <?php echo esc_html( $ranks[0] ); ?> to <?php echo esc_html( $ranks[$peak_index] ); ?>, one ranked match at a time.
        </p>
      </div>

      <div class="ladder reveal">
        <div class="ladder-track" style="--w:<?php echo (int) $ladder_w; ?>%;">
          <span class="ladder-fill" aria-hidden="true"></span>

          <?php foreach ( $ranks as $i => $r ) : ?>

            <div class="rank<?php echo $i <= $peak_index ? ' reached' : ''; ?><?php echo $i === $peak_index ? ' peak' : ''; ?>">

              <div class="gem" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor">
                  <path d="M6,2L2,8L12,22L22,8L18,2H6M6.5,8L8.5,4H15.5L17.5,8L12,17.5L6.5,8Z"/>
                </svg>
              </div>

              <div class="nm"><?php echo esc_html( $r ); ?></div>
              <div class="peak-tag">Peak rank</div>

            </div>

          <?php endforeach; ?>

        </div>

        <p class="ladder-note">
          Rank names differ between games. This ladder follows my main competitive title.
        </p>
      </div>
    </section>

    <!-- GAME LIBRARY -->
    <section class="block" id="library">

      <div class="section-head reveal">
        <h2 class="section-title">Game <em>library.</em></h2>
        <p class="section-lead">
          The genres I keep coming back to, and why.
        </p>
      </div>

      <div class="filters reveal" role="group" aria-label="Filter games by genre">

        <?php foreach ( $genre_labels as $key => $label ) : ?>

          <button
            type="button"
            data-filter="<?php echo esc_attr( $key ); ?>"
            aria-pressed="<?php echo $key === 'all' ? 'true' : 'false'; ?>"
          >
            <?php echo esc_html( $label ); ?>
          </button>

        <?php endforeach; ?>

      </div>

      <div class="lib-grid reveal">

        <?php foreach ( $games as $g ) : ?>

          <article class="game-card" data-genre="<?php echo esc_attr( $g['genre'] ); ?>">

            <div class="game-art">

              <!-- YOUR CUSTOM GAME IMAGE -->
              <img
                src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/' . $g['image'] ); ?>"
                alt="<?php echo esc_attr( $g['name'] ); ?>"
                loading="lazy"
                decoding="async"
              >

              <span class="genre-tag">
                <?php echo esc_html( $genre_labels[$g['genre']] ?? '' ); ?>
              </span>

            </div>

            <div class="body">
              <h3><?php echo esc_html( $g['name'] ); ?></h3>
              <p><?php echo esc_html( $g['note'] ); ?></p>
            </div>

          </article>

        <?php endforeach; ?>

      </div>
    </section>

    <!-- REFLEX LAB -->
    <section class="block" id="reflex">
      <div class="section-head reveal">
        <h2 class="section-title">Reflex <em>lab.</em></h2>
        <p class="section-lead">
          Think you can keep up? Try the same kind of drills gamers use to warm up.
        </p>
      </div>

      <div class="lab reveal">

        <div class="tabs" role="tablist" aria-label="Reflex tests">
          <button class="tab" role="tab" id="tab-rx" aria-controls="pane-rx" aria-selected="true">
            Reaction time
          </button>

          <button class="tab" role="tab" id="tab-aim" aria-controls="pane-aim" aria-selected="false" tabindex="-1">
            Aim trainer
          </button>
        </div>

        <!-- Reaction test -->
        <div id="pane-rx" role="tabpanel" aria-labelledby="tab-rx">

          <div class="lab-body">

            <button class="rx-pad" id="rxPad" type="button" data-state="idle">
              <span id="rxMain">Click to start</span>
              <small id="rxSub">When the pad turns gold, click as fast as you can.</small>
            </button>

            <div class="stats-col">
              <div class="mini">
                <span class="k">Last</span>
                <span class="v" id="rxLast">—</span>
              </div>

              <div class="mini">
                <span class="k">Best</span>
                <span class="v" id="rxBest">—</span>
              </div>

              <div class="mini">
                <span class="k">Average</span>
                <span class="v" id="rxAvg">—</span>
              </div>

              <div class="verdict" id="rxVerdict" aria-live="polite">
                Play a few rounds to get your average.
              </div>
            </div>

          </div>
        </div>

        <!-- Aim trainer -->
        <div id="pane-aim" role="tabpanel" aria-labelledby="tab-aim" hidden>

          <div class="lab-body">

            <div>
              <div class="aim-hud">
                <span>Targets: <b id="aimLeft">15</b> left</span>
                <span>Misses: <b id="aimMiss">0</b></span>
                <span>Time: <b id="aimTime">0.0</b>s</span>
              </div>

              <div class="arena" id="arena">

                <div class="arena-overlay" id="aimOverlay">
                  <h4 id="aimTitle">Aim Trainer</h4>

                  <p id="aimText">
                    Hit 15 targets as fast and as accurately as you can.
                  </p>

                  <div>
                    <button class="btn primary" id="aimStart" type="button">
                      Start
                    </button>
                  </div>
                </div>

              </div>
            </div>

            <div class="stats-col">

              <div class="mini">
                <span class="k">Last run</span>
                <span class="v" id="aimLast">—</span>
              </div>

              <div class="mini">
                <span class="k">Best run</span>
                <span class="v" id="aimBest">—</span>
              </div>

              <div class="mini">
                <span class="k">Accuracy</span>
                <span class="v" id="aimAcc">—</span>
              </div>

              <div class="verdict" id="aimVerdict" aria-live="polite">
                Accuracy counts as much as speed.
              </div>

            </div>

          </div>
        </div>

        <p class="lab-note">
          Results depend on your device and screen refresh rate, so treat them as a fun benchmark. Scores reset when you leave the page.
        </p>

      </div>
    </section>

    <!-- JOURNEY -->
    <section class="block" id="journey">

      <div class="section-head reveal">
        <h2 class="section-title">Gaming <em>milestones.</em></h2>
        <p class="section-lead">From LAN parties to ranked ladders.</p>
      </div>

      <div class="tl reveal">

        <?php foreach ( $timeline as $t ) : ?>

          <article class="tl-item">

            <div class="tl-year">
              <?php echo esc_html( $t['year'] ); ?>
            </div>

            <div>
              <h3><?php echo esc_html( $t['title'] ); ?></h3>
              <p><?php echo esc_html( $t['text'] ); ?></p>
            </div>

          </article>

        <?php endforeach; ?>

      </div>
    </section>

    <!-- SKILLS TRANSFER -->
    <section class="block" id="skills">

      <div class="section-head reveal">
        <h2 class="section-title">From game to <em>workplace.</em></h2>
        <p class="section-lead">The habits I build in-game show up in how I work.</p>
      </div>

      <div class="transfer">

        <?php foreach ( $transfer as $t ) : ?>

          <article class="tf-card reveal">

            <span class="from">In the game</span>

            <div class="from-v">
              <?php echo esc_html( $t['game'] ); ?>
            </div>

            <span class="arrow" aria-hidden="true">↓</span>

            <span class="from">In my work</span>

            <span class="to">
              <?php echo esc_html( $t['work'] ); ?>
            </span>

            <p><?php echo esc_html( $t['text'] ); ?></p>

          </article>

        <?php endforeach; ?>

      </div>
    </section>

    <!-- FAQ -->
    <section class="block faq-section" id="faq">

      <div class="section-head reveal">
        <h2 class="section-title">Gamer’s <em>thoughts.</em></h2>
      </div>

      <div class="reveal">

        <?php foreach ( $faqs as $i => $f ) : ?>

          <details class="faq"<?php echo $i === 0 ? ' open' : ''; ?>>

            <summary>
              <?php echo esc_html( $f['q'] ); ?>
            </summary>

            <div class="faq-body">
              <p><?php echo esc_html( $f['a'] ); ?></p>
            </div>

          </details>

        <?php endforeach; ?>

      </div>
    </section>

    <!-- CTA -->
    <?php
      $active_links = array_filter( $links );

      if ( $active_links ) :
    ?>

      <section class="block page-end">

        <div class="cta reveal">

          <div>
            <h2>Queue up <em>together?</em></h2>

            <p>
              Always happy to squad up, swap strategies or talk about the latest meta. Find me here.
            </p>
          </div>

          <div class="cta-row">

            <?php
              $first = true;

              foreach ( $active_links as $label => $url ) :
            ?>

              <a
                class="btn<?php echo $first ? ' primary' : ''; ?>"
                href="<?php echo esc_url( $url ); ?>"
                target="_blank"
                rel="noopener"
              >
                <?php echo esc_html( $label ); ?>
              </a>

            <?php
                $first = false;
              endforeach;
            ?>

          </div>

        </div>

      </section>

    <?php else : ?>

      <div class="page-end"></div>

    <?php endif; ?>

  </div>

  <!-- Floating section nav -->
  <nav class="dock" id="dock" aria-label="Page sections">

    <a href="#approach">Approach</a>
    <a href="#ladder">Ladder</a>
    <a href="#library">Library</a>
    <a href="#reflex">Reflex</a>
    <a href="#journey">Journey</a>
    <a href="#skills">Skills</a>
    <a href="#faq">FAQ</a>

  </nav>

</main>

<script>
document.addEventListener("DOMContentLoaded", function () {

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $ = id => document.getElementById(id);

  /* 1. Reveal */
  const reveals = document.querySelectorAll('.reveal');

  if ('IntersectionObserver' in window && !reduceMotion) {

    const observer = new IntersectionObserver((entries) => {

      entries.forEach((entry, i) => {

        if (entry.isIntersecting) {

          setTimeout(() => {
            entry.target.classList.add('in');
          }, i * 80);

          observer.unobserve(entry.target);
        }

      });

    }, {
      threshold:0.1,
      rootMargin:'0px 0px -40px 0px'
    });

    reveals.forEach(r => observer.observe(r));

  } else {

    reveals.forEach(r => r.classList.add('in'));

  }

  /* 2. Reading progress + floating nav */
  const progressBar = $('readProgress');
  const dock = $('dock');

  let ticking = false;

  window.addEventListener('scroll', () => {

    if (ticking) return;

    requestAnimationFrame(() => {

      const st = document.documentElement.scrollTop || document.body.scrollTop;

      const sh = document.documentElement.scrollHeight - document.documentElement.clientHeight;

      if (progressBar && sh > 0) {
        progressBar.style.width = (st / sh * 100) + '%';
      }

      if (dock) {
        dock.classList.toggle('show', st > 600);
      }

      ticking = false;

    });

    ticking = true;

  }, { passive:true });

  /* 3. Nav scroll-spy */
  const dockLinks = [...document.querySelectorAll('.dock a')];

  if ('IntersectionObserver' in window && dockLinks.length) {

    const spy = new IntersectionObserver((entries) => {

      entries.forEach(en => {

        if (en.isIntersecting) {

          dockLinks.forEach(a => {

            a.classList.toggle(
              'active',
              a.getAttribute('href') === '#' + en.target.id
            );

          });

        }

      });

    }, {
      rootMargin:'-40% 0px -55% 0px'
    });

    dockLinks.forEach(a => {

      const s = document.querySelector(a.getAttribute('href'));

      if (s) spy.observe(s);

    });

  }

  /* 4. Game library filter */
  const fBtns = [...document.querySelectorAll('.filters button')];
  const cards = [...document.querySelectorAll('.game-card')];

  fBtns.forEach(b => {

    b.addEventListener('click', () => {

      fBtns.forEach(x => {
        x.setAttribute('aria-pressed', x === b ? 'true' : 'false');
      });

      cards.forEach(c => {

        c.hidden = !(
          b.dataset.filter === 'all' ||
          c.dataset.genre === b.dataset.filter
        );

      });

    });

  });

  /* 5. Reflex lab tabs */
  const tabRx = $('tab-rx');
  const tabAim = $('tab-aim');
  const paneRx = $('pane-rx');
  const paneAim = $('pane-aim');

  function selectTab(which) {

    const rx = which === 'rx';

    tabRx.setAttribute('aria-selected', rx ? 'true' : 'false');
    tabAim.setAttribute('aria-selected', rx ? 'false' : 'true');

    tabRx.tabIndex = rx ? 0 : -1;
    tabAim.tabIndex = rx ? -1 : 0;

    paneRx.hidden = !rx;
    paneAim.hidden = rx;

    if (rx) aimAbort();

  }

  tabRx.addEventListener('click', () => selectTab('rx'));
  tabAim.addEventListener('click', () => selectTab('aim'));

  [tabRx, tabAim].forEach(t => {

    t.addEventListener('keydown', e => {

      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {

        const go = t === tabRx ? 'aim' : 'rx';

        selectTab(go);

        (go === 'rx' ? tabRx : tabAim).focus();

      }

    });

  });

  /* 6. Reaction test */
  const rxPad = $('rxPad');
  const rxMain = $('rxMain');
  const rxSub = $('rxSub');

  const rxLast = $('rxLast');
  const rxBest = $('rxBest');
  const rxAvg = $('rxAvg');
  const rxVerdict = $('rxVerdict');

  let rxState = 'idle';
  let rxTimer = null;
  let rxStart = 0;
  let rxTimes = [];

  const ms = v => v + '<small>ms</small>';

  function rxSet(state, main, sub) {

    rxState = state;
    rxPad.dataset.state = state;
    rxMain.textContent = main;
    rxSub.textContent = sub;

  }

  function rxVerdictFor(avg) {

    if (avg < 200) {
      return 'Lightning fast — that is esports-level reaction time.';
    }

    if (avg < 250) {
      return 'Very quick. You would hold your own in a competitive lobby.';
    }

    if (avg < 300) {
      return 'Solid, around the typical range for most players.';
    }

    return 'A bit slow this time. Warm up and try a few more rounds.';

  }

  function rxBeginWait() {

    rxSet('wait', 'Wait for gold…', 'Do not click yet.');

    rxTimer = setTimeout(() => {

      rxSet('go', 'CLICK!', '');

      rxStart = performance.now();

    }, 1500 + Math.random() * 2500);

  }

  function rxPress() {

    if (rxState === 'idle' || rxState === 'result' || rxState === 'soon') {
      return rxBeginWait();
    }

    if (rxState === 'wait') {

      clearTimeout(rxTimer);

      return rxSet('soon', 'Too soon!', 'Click to try again.');

    }

    if (rxState === 'go') {

      const t = Math.round(performance.now() - rxStart);

      rxTimes.push(t);

      const best = Math.min(...rxTimes);

      const avg = Math.round(
        rxTimes.reduce((a, b) => a + b, 0) / rxTimes.length
      );

      rxLast.innerHTML = ms(t);
      rxBest.innerHTML = ms(best);
      rxAvg.innerHTML = ms(avg);

      rxVerdict.textContent = rxVerdictFor(avg);

      rxSet('result', t + ' ms', 'Click to play again.');

    }

  }

  rxPad.addEventListener('pointerdown', (e) => {
    e.preventDefault();
    rxPress();
  });

  rxPad.addEventListener('keydown', (e) => {

    if (e.key === ' ' || e.key === 'Enter') {

      e.preventDefault();
      rxPress();

    }

  });

  rxPad.addEventListener('click', e => e.preventDefault());

  /* 7. Aim trainer */
  const arena = $('arena');
  const overlay = $('aimOverlay');
  const aimStart = $('aimStart');

  const aLeft = $('aimLeft');
  const aMiss = $('aimMiss');
  const aTime = $('aimTime');

  const aLast = $('aimLast');
  const aBest = $('aimBest');
  const aAcc = $('aimAcc');
  const aVerdict = $('aimVerdict');

  const TOTAL = 15;

  let aim = {
    on:false,
    left:TOTAL,
    miss:0,
    t0:0,
    raf:0,
    bestT:null
  };

  let targetEl = null;

  function spawn() {

    if (targetEl) targetEl.remove();

    const r = arena.getBoundingClientRect();
    const edge = 40;

    const x = edge + Math.random() * Math.max(10, r.width - edge * 2);
    const y = edge + Math.random() * Math.max(10, r.height - edge * 2);

    targetEl = document.createElement('button');

    targetEl.type = 'button';
    targetEl.className = 'target';

    targetEl.setAttribute('aria-label', 'Target');

    targetEl.style.left = x + 'px';
    targetEl.style.top = y + 'px';

    targetEl.addEventListener('pointerdown', (e) => {

      e.preventDefault();
      e.stopPropagation();

      hit();

    });

    arena.appendChild(targetEl);

  }

  function loop() {

    if (!aim.on) return;

    aTime.textContent = (
      (performance.now() - aim.t0) / 1000
    ).toFixed(1);

    aim.raf = requestAnimationFrame(loop);

  }

  function hit() {

    if (!aim.on) return;

    aim.left--;

    aLeft.textContent = aim.left;

    if (aim.left <= 0) return finish();

    spawn();

  }

  function finish() {

    aim.on = false;

    cancelAnimationFrame(aim.raf);

    if (targetEl) {

      targetEl.remove();
      targetEl = null;

    }

    const t = (performance.now() - aim.t0) / 1000;

    const acc = Math.round(
      TOTAL / (TOTAL + aim.miss) * 100
    );

    aTime.textContent = t.toFixed(1);

    aLast.innerHTML = t.toFixed(2) + '<small>s</small>';

    if (aim.bestT === null || t < aim.bestT) {
      aim.bestT = t;
    }

    aBest.innerHTML = aim.bestT.toFixed(2) + '<small>s</small>';

    aAcc.innerHTML = acc + '<small>%</small>';

    const per = t / TOTAL;

    aVerdict.textContent =
      per < 0.6
        ? 'Sharp. Fast and clean flicks.'
        : per < 0.9
          ? 'Good pace. Try to keep accuracy above 90%.'
          : 'Steady. Speed comes with practice, so keep your eyes ahead of the cursor.';

    $('aimTitle').textContent = t.toFixed(2) + ' seconds';

    $('aimText').textContent =
      'Accuracy ' + acc + '% · ' +
      aim.miss + ' miss' +
      (aim.miss === 1 ? '' : 'es');

    aimStart.textContent = 'Play again';

    overlay.hidden = false;

  }

  function aimAbort() {

    if (!aim.on) return;

    aim.on = false;

    cancelAnimationFrame(aim.raf);

    if (targetEl) {

      targetEl.remove();
      targetEl = null;

    }

    $('aimTitle').textContent = 'Aim Trainer';

    $('aimText').textContent =
      'Hit 15 targets as fast and as accurately as you can.';

    aimStart.textContent = 'Start';

    overlay.hidden = false;

  }

  aimStart.addEventListener('click', () => {

    aim = {
      on:true,
      left:TOTAL,
      miss:0,
      t0:performance.now(),
      raf:0,
      bestT:aim.bestT
    };

    aLeft.textContent = TOTAL;
    aMiss.textContent = 0;
    aTime.textContent = '0.0';

    overlay.hidden = true;

    spawn();
    loop();

  });

  arena.addEventListener('pointerdown', (e) => {

    if (!aim.on || e.target.closest('.arena-overlay')) return;

    aim.miss++;

    aMiss.textContent = aim.miss;

  });

});
</script>

<?php get_footer(); ?>
