<?php
/**
 * Template Name: Hobby - Chess - frank
 * Template Post Type: page
 * Editorial Portfolio Edition (v3) — same ivory / gold / ink theme, far fewer images.
 *
 * HOW TO EDIT
 * -----------
 * 1. Everything you will want to change (text, years, ratings, openings, puzzle, photos)
 *    lives in the "CONTENT" block right below. You do not need to touch the HTML further down.
 * 2. This design needs only ONE photo:   frankchess.jpg   (hero).
 *    If it is not uploaded, a built-in chess artwork is shown instead, so the page always looks finished.
 * 3. Optional: up to 3 more photos for the "Moments" section (see $gallery). Photos that are not
 *    uploaded are simply hidden from visitors — no empty boxes, no filler pictures.
 *    Upload to: /wp-content/themes/<your-theme>/assets/images/
 *
 * WHAT'S INSIDE
 * -------------
 * Split hero · stats ledger · numbered approach pillars · dark "Chess Lab" (opening explorer with
 * 3 lines + mate-in-one puzzle) · typographic timeline · rating chart with tooltips · bars/radar
 * focus areas · optional photo moments with lightbox · player profiles · FAQ · share, back-to-top,
 * section dock, skip link, SEO structured data and print styles.
 */

add_action( 'wp_enqueue_scripts', function () {
  wp_enqueue_style(
    'fc-fonts',
    'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;1,9..144,300;1,9..144,400&family=Inter:wght@300;400;500;600&display=swap',
    [],
    null
  );
} );

get_header();

/* =====================================================================
   CONTENT  (edit here)
   ===================================================================== */

$profile = [
  'since'   => 2018,
  'rating'  => 1500,
  'opening' => 'Sicilian Defense',
];
$years_playing = max( 1, (int) date('Y') - (int) $profile['since'] );
$profile['subtitle'] = 'Strategy, patience and calculation — what ' . $years_playing . ' years at the board have taught me.';

// Optional links. Leave '' to hide a button.
$links = [
  'Lichess'   => '',
  'Chess.com' => '',
];

// The one photo this design really needs (falls back to built-in artwork if missing).
$hero_img = 'frankchess.jpg';

// Optional "Moments" photos — max 3 are used, and only the ones you have uploaded are shown.
$gallery = [
  ['file' => 'frankplay.jpg', 'caption' => 'Tournament day'],
  ['file' => 'gallery-2.jpg', 'caption' => 'Studying a position'],
  ['file' => 'gallery-3.jpg', 'caption' => 'My board setup'],
];

// Timeline (text only)
$timeline = [
  ['year' => '2018', 'title' => 'The Beginning',
   'text' => 'Introduced to chess by my father. What started as casual games at home grew into competing in school tournaments.'],
  ['year' => '2020', 'title' => 'The Online Era',
   'text' => 'During the pandemic I moved my training to Chess.com and Lichess, and built the opening repertoire I still play today.'],
  ['year' => '2022', 'title' => 'First Official Tournament',
   'text' => 'Reached the semi-finals in my first official event. I lost, but it was the most valuable lesson of my early career.'],
  ['year' => '2024', 'title' => 'Peak Rating',
   'text' => 'Reached 1500 ELO. Still a long way from master level, and still studying every day.'],
];

// Rating progression chart. Only 2024 = 1500 came from your page —
// the other values are SAMPLE numbers. Replace them with your real ratings.
$ratings = [
  '2018' => 700, '2019' => 850, '2020' => 1000, '2021' => 1150,
  '2022' => 1300, '2023' => 1420, '2024' => 1500,
];

// Focus areas (self-assessment, 0–100). Adjust to what you honestly feel.
$skills = [
  'Tactics'         => 80,
  'Openings'        => 75,
  'Strategy'        => 70,
  'Endgames'        => 65,
  'Time management' => 60,
];

// Favorite players (no photos needed — each gets an elegant chess-piece badge)
$players = [
  ['name' => 'Magnus Carlsen', 'tag' => 'Endgame mastery', 'glyph' => '♛',
   'text' => 'His ability to squeeze wins out of seemingly drawn positions is the standard I study the endgame by.'],
  ['name' => 'Mikhail Tal', 'tag' => 'Attacking genius', 'glyph' => '♞',
   'text' => 'Aggressive, creative and often chaotic. Tal reminds me that calculated risk is part of strategy.'],
];

$faqs = [
  ['q' => 'Why do you love chess?',
   'a' => 'Because it is a game of pure logic and psychology. There is no luck and no dice, so every win is earned and every loss is a lesson. It trains patience, resilience and long-term planning.'],
  ['q' => 'Who is your favorite chess player?',
   'a' => 'Magnus Carlsen, for his endgame mastery and his ability to win positions that look drawn. I also admire Mikhail Tal for his aggressive, unpredictable style.'],
  ['q' => 'What advice would you give to beginners?',
   'a' => 'Learn the fundamentals first. Do not memorize 20 moves of theory before you understand the principles behind them: control the center, develop your pieces, and keep your king safe. And always look at the whole board before you move.'],
  ['q' => 'How does chess help outside the board?',
   'a' => 'It taught me to think before acting, to stay calm under pressure, and to review my own mistakes honestly — habits that carry over to school, work and projects.'],
];

/*
 * OPENING EXPLORER lines. Each move is [from, to, label, note].
 * Squares are plain from→to (no castling / en passant needed for these short lines).
 */
$openings = [
  'najdorf' => [
    'label' => 'Najdorf',
    'name'  => 'Sicilian Defense: Najdorf',
    'eco'   => 'ECO B90 – B99',
    'desc'  => 'Black answers 1.e4 with an asymmetrical ...c5 instead of mirroring White. The result is a sharp, double-edged fight where both sides play for a win.',
    'moves' => [
      ['e2','e4','1. e4','White claims the center and opens lines for the queen and bishop.'],
      ['c7','c5','1… c5','The Sicilian. Black deliberately unbalances the position and fights for the d4 square from the side.'],
      ['g1','f3','2. Nf3','White develops a knight toward the center and prepares d4.'],
      ['d7','d6','2… d6','Supports a later …Nf6 and keeps control of the e5 square.'],
      ['d2','d4','3. d4','White opens the center, the principled way to challenge Black’s setup.'],
      ['c5','d4','3… cxd4','Black trades the c-pawn for White’s central pawn, gaining a half-open c-file.'],
      ['f3','d4','4. Nxd4','White recaptures and places a strong knight in the middle of the board.'],
      ['g8','f6','4… Nf6','Black develops with tempo by attacking the e4 pawn.'],
      ['b1','c3','5. Nc3','White defends the pawn and develops another piece.'],
      ['a7','a6','5… a6','The Najdorf. A flexible waiting move that stops Nb5 and prepares ...e5 or ...b5, a favorite of Fischer and Kasparov.'],
    ],
  ],
  'qgd' => [
    'label' => 'Queen’s Gambit',
    'name'  => 'Queen’s Gambit Declined',
    'eco'   => 'ECO D30 – D69',
    'desc'  => 'A classical, solid fight for the center. White offers a pawn to deflect Black’s center pawn, and Black declines to keep a sturdy structure.',
    'moves' => [
      ['d2','d4','1. d4','White stakes a claim in the center and opens the diagonal for the c1-bishop.'],
      ['d7','d5','1… d5','Black mirrors White and contests the center directly.'],
      ['c2','c4','2. c4','The Queen’s Gambit. White challenges the d5 pawn, trying to pull it away from the center.'],
      ['e7','e6','2… e6','Declining the gambit. Black supports d5 and keeps the center solid.'],
      ['b1','c3','3. Nc3','White adds pressure on d5 while developing a piece.'],
      ['g8','f6','3… Nf6','Black develops and adds another defender to d5.'],
      ['c1','g5','4. Bg5','White pins the knight against the queen, increasing the pressure on d5.'],
      ['f8','e7','4… Be7','Black breaks the pin by developing the bishop and prepares to castle.'],
    ],
  ],
  'italian' => [
    'label' => 'Italian Game',
    'name'  => 'Italian Game: Giuoco Piano',
    'eco'   => 'ECO C50 – C54',
    'desc'  => 'One of the oldest openings. Both sides develop quickly toward the center and the sensitive f7 / f2 squares, leading to rich, strategic play.',
    'moves' => [
      ['e2','e4','1. e4','White takes the center and opens the bishop and queen.'],
      ['e7','e5','1… e5','Black answers symmetrically and claims an equal share of the center.'],
      ['g1','f3','2. Nf3','Develops a knight while attacking the e5 pawn.'],
      ['b8','c6','2… Nc6','Defends e5 and develops a piece.'],
      ['f1','c4','3. Bc4','The Italian bishop eyes the weak f7 square.'],
      ['f8','c5','3… Bc5','The Giuoco Piano (“quiet game”). Black mirrors with an active bishop.'],
      ['c2','c3','4. c3','Prepares d4 to build a strong pawn center.'],
      ['g8','f6','4… Nf6','Black counterattacks the e4 pawn.'],
      ['d2','d4','5. d4','White strikes in the center and opens the position.'],
      ['e5','d4','5… exd4','Black captures. After 6.cxd4 the fight for the center is fully on.'],
    ],
  ],
];

/* Interactive puzzle (rank 8 at the top, uppercase = White, lowercase = Black) */
$puzzle = [
  'title'  => 'Mate in One',
  'prompt' => 'White to move. Find the checkmate — click a white piece, then the square to move it to.',
  'board'  => [
    '......k.',
    '.....ppp',
    '........',
    '........',
    '........',
    '........',
    '.....PPP',
    'R.....K.',
  ],
  'from'   => 'a1',
  'to'     => 'a8',
  'hint'   => 'Black’s king is boxed in by its own pawns. Which piece can reach the back rank?',
  'solved' => 'Ra8# is back-rank mate. The pawns on f7, g7 and h7 take away every escape square from the king.',
];

/* =====================================================================
   HELPERS
   ===================================================================== */

if ( ! function_exists('fc3_photo') ) {
  /** URL of an uploaded photo, or '' when the file does not exist. */
  function fc3_photo( $file ) {
    if ( ! $file ) return '';
    $path = get_template_directory() . '/assets/images/' . $file;
    return file_exists( $path ) ? get_template_directory_uri() . '/assets/images/' . rawurlencode( $file ) : '';
  }
}
if ( ! function_exists('fc3_art') ) {
  /** Built-in chess artwork (self-contained SVG data URI) used when the hero photo is not uploaded. */
  function fc3_art( $glyph = '♞' ) {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1250">'
      . '<defs><linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#1b1812"/><stop offset="1" stop-color="#4a3d25"/></linearGradient>'
      . '<radialGradient id="gl" cx=".5" cy=".4" r=".65"><stop stop-color="#d8bd82" stop-opacity=".55"/><stop offset="1" stop-color="#d8bd82" stop-opacity="0"/></radialGradient></defs>'
      . '<rect width="1000" height="1250" fill="url(#bg)"/>';
    for ( $r = 0; $r < 5; $r++ ) {
      for ( $c = 0; $c < 10; $c++ ) {
        if ( ( $r + $c ) % 2 ) $svg .= '<rect x="' . ( $c * 100 ) . '" y="' . ( 750 + $r * 100 ) . '" width="100" height="100" fill="#d6bd8b" opacity=".13"/>';
      }
    }
    $svg .= '<rect width="1000" height="1250" fill="url(#gl)"/>'
      . '<text x="500" y="800" text-anchor="middle" font-size="640" fill="#f7f0df" opacity=".95" font-family="Georgia,serif">' . $glyph . '</text>'
      . '<path d="M90 1090H910" stroke="#c4a566" stroke-opacity=".6" stroke-width="2"/>'
      . '<text x="90" y="1150" fill="#e5d4ad" font-family="Arial,sans-serif" font-size="26" letter-spacing="10">THE GAME OF KINGS</text>'
      . '</svg>';
    return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode( $svg );
  }
}

// Dynamic text from the WordPress page editor
$raw   = get_the_content();
$paras = array_values( array_filter( array_map( function( $p ) {
  return trim( strip_tags( $p, '<em><strong><i><b><a><br>' ) );
}, explode( '</p>', $raw ) ), function( $p ) { return $p !== ''; } ) );

$quote   = isset( $paras[0] ) ? $paras[0] : '';
$mindset = array_slice( $paras, 1, 2 );

// Hero image + optional moments
$hero_src = fc3_photo( $hero_img );
$hero_is_photo = (bool) $hero_src;
if ( ! $hero_src ) $hero_src = fc3_art();

$moments = [];
foreach ( $gallery as $g ) {
  $src = fc3_photo( $g['file'] );
  if ( $src ) $moments[] = [ 'src' => $src, 'caption' => $g['caption'] ];
}
$moments = array_slice( $moments, 0, 3 );
$show_moments = $moments || current_user_can( 'edit_pages' );

// Rating chart geometry
$years = array_keys( $ratings ); $vals = array_values( $ratings );
$n = count( $vals ); $cw = 600; $ch = 260; $pl = 48; $pr = 24; $pt = 24; $pb = 40;
$rmin = 400; $rmax = max( 1600, max( $vals ) + 100 );
$pts = [];
foreach ( $vals as $i => $r ) {
  $x = $pl + ( $n > 1 ? $i * ( $cw - $pl - $pr ) / ( $n - 1 ) : 0 );
  $y = $ch - $pb - ( ( $r - $rmin ) / ( $rmax - $rmin ) ) * ( $ch - $pt - $pb );
  $pts[] = [ round($x,1), round($y,1) ];
}
$line = ''; foreach ( $pts as $i => $p ) { $line .= ( $i ? 'L' : 'M' ) . $p[0] . ' ' . $p[1] . ' '; }
$area = $n ? $line . 'L' . end($pts)[0] . ' ' . ( $ch - $pb ) . ' L' . $pts[0][0] . ' ' . ( $ch - $pb ) . ' Z' : '';

// Skills radar geometry
$sk_names = array_keys( $skills ); $sk_vals = array_values( $skills ); $rn = count( $skills );
$rcx = 150; $rcy = 150; $rR = 100;
$rpt = function( $i, $pct, $extra = 0 ) use ( $rn, $rcx, $rcy, $rR ) {
  $a = deg2rad( -90 + $i * 360 / $rn );
  $r = $rR * $pct / 100 + $extra;
  return [ round( $rcx + $r * cos( $a ), 1 ), round( $rcy + $r * sin( $a ), 1 ), cos( $a ) ];
};
$rings = []; $rpoly = '';
if ( $rn >= 3 ) {
  foreach ( [ 25, 50, 75, 100 ] as $lv ) {
    $s = ''; for ( $i = 0; $i < $rn; $i++ ) { $q = $rpt( $i, $lv ); $s .= $q[0] . ',' . $q[1] . ' '; }
    $rings[ $lv ] = trim( $s );
  }
  for ( $i = 0; $i < $rn; $i++ ) { $q = $rpt( $i, (int) $sk_vals[ $i ] ); $rpoly .= $q[0] . ',' . $q[1] . ' '; }
  $rpoly = trim( $rpoly );
}

// Floating dock navigation (sections that exist)
$nav = [ [ 'approach', 'Approach' ], [ 'lab', 'Chess Lab' ], [ 'journey', 'Journey' ], [ 'progress', 'Growth' ] ];
if ( $moments ) $nav[] = [ 'moments', 'Moments' ];
$nav[] = [ 'players', 'Players' ];
$nav[] = [ 'faq', 'FAQ' ];

// Structured data for search engines
$ld = [
  '@context' => 'https://schema.org',
  '@type'    => 'WebPage',
  'name'     => get_the_title(),
  'url'      => get_permalink(),
  'about'    => [ '@type' => 'Thing', 'name' => 'Chess' ],
];
?>

<style>
html, body { overflow-x: clip; max-width: 100vw; scroll-behavior: smooth; }
@supports not (overflow: clip) { html, body { overflow-x: hidden; } }
body.lb-open { overflow: hidden; }
[hidden] { display: none !important; }

/* ===== TOKENS (theme unchanged: ivory · gold · ink) ===== */
.hobby-chess {
  --ivory:#F7F4EC; --paper:#FBFAF5;
  --ink:#14120E; --ink-3:#4A443A;
  --gold:#A8874E; --gold-2:#C4A566; --gold-3:#D4BC8B;
  --line:rgba(168,135,78,.18); --line-2:rgba(168,135,78,.09);
  --muted:#7A7266; --muted-2:#9A9284;
  --serif:'Fraunces',Georgia,serif; --sans:'Inter',system-ui,sans-serif;
  --ease:cubic-bezier(.22,.8,.2,1); --ease-out:cubic-bezier(.16,1,.3,1);
  --gutter:clamp(24px,6vw,96px);
  --shadow-1: 0 1px 0 rgba(255,255,255,.9) inset, 0 2px 4px rgba(20,18,14,.04), 0 8px 24px -8px rgba(20,18,14,.12), 0 20px 40px -20px rgba(20,18,14,.16);
  --shadow-2: 0 1px 0 rgba(255,255,255,.95) inset, 0 4px 8px rgba(20,18,14,.06), 0 16px 40px -10px rgba(20,18,14,.18), 0 40px 80px -40px rgba(20,18,14,.26);
  --glass: linear-gradient(180deg, rgba(255,255,255,.92), rgba(247,244,236,.7));
  --gold-text: linear-gradient(135deg, #8f6f3a, var(--gold), var(--gold-2));
  --bad:#9A4B3C;

  background: var(--ivory); color: var(--ink); font-family: var(--sans);
  min-height: 100vh; position: relative; -webkit-font-smoothing: antialiased;
}
.hobby-chess *, .hobby-chess *::before, .hobby-chess *::after { box-sizing: border-box; }
.hobby-chess *:focus-visible { outline: 2px solid var(--gold); outline-offset: 3px; border-radius: 6px; }

/* Static ambient backdrop (no parallax, no floating symbols — calmer and more professional) */
.hobby-chess::before {
  content: ""; position: fixed; inset: 0; pointer-events: none; z-index: 0;
  background:
    radial-gradient(800px 600px at 12% 0%, rgba(196,165,102,.12), transparent 70%),
    radial-gradient(700px 500px at 92% 8%, rgba(212,188,139,.10), transparent 70%),
    linear-gradient(45deg, rgba(168,135,78,.028) 25%, transparent 25%) 0 0 / 96px 96px,
    linear-gradient(-45deg, rgba(168,135,78,.028) 25%, transparent 25%) 0 0 / 96px 96px;
}
.hobby-chess .container { max-width: 1200px; margin: 0 auto; padding: 0 var(--gutter); position: relative; z-index: 2; }
.hobby-chess section[id] { scroll-margin-top: 80px; }
.block { padding: clamp(64px, 9vw, 112px) 0 0; }

.read-progress { position: fixed; top: 0; left: 0; height: 3px; width: 0; z-index: 9999; transition: width .1s ease-out; background: linear-gradient(90deg, #8f6f3a, #A8874E, #C4A566, #D4BC8B); box-shadow: 0 0 12px rgba(196,165,102,.6); }
.skip-link { position: absolute; left: 16px; top: -60px; z-index: 10001; padding: 12px 18px; border-radius: 10px; background: var(--ink); color: #fff; font: 600 .8rem var(--sans); text-decoration: none; transition: top .2s; }
.skip-link:focus { top: 16px; }

/* ===== SHARED: headings, buttons, tabs ===== */
.eyebrow { display: inline-flex; align-items: center; gap: 14px; margin: 0 0 16px; font-size: .7rem; font-weight: 600; letter-spacing: .22em; text-transform: uppercase; color: var(--gold); }
.eyebrow::before { content: ""; width: 32px; height: 1px; background: var(--gold); }
.section-title { font-family: var(--serif); font-weight: 300; font-size: clamp(2rem, 4vw, 3.2rem); line-height: 1.1; letter-spacing: -.025em; margin: 0; color: var(--ink); }
.section-title em, .hero h1 em, .pillar h3 em { font-style: italic; background: var(--gold-text); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent; }
.section-lead { margin: 0; font-size: 1rem; font-weight: 300; line-height: 1.75; color: var(--ink-3); }
.sec-head { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 64px; align-items: end; margin-bottom: clamp(36px, 5vw, 60px); }
.sec-head .eyebrow { grid-column: 1 / -1; margin: 0; }

.btn {
  appearance: none; cursor: pointer; font: 600 .74rem var(--sans); letter-spacing: .12em; text-transform: uppercase;
  padding: 13px 20px; border-radius: 12px; color: var(--ink); background: linear-gradient(180deg, rgba(255,255,255,.95), rgba(247,244,236,.7));
  border: 1px solid rgba(168,135,78,.28); box-shadow: 0 1px 0 rgba(255,255,255,.95) inset, 0 4px 12px -4px rgba(20,18,14,.12);
  transition: all .3s var(--ease-out); text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
}
.btn:hover:not(:disabled) { color: var(--gold); transform: translateY(-2px); border-color: rgba(168,135,78,.55); }
.btn:disabled { opacity: .4; cursor: default; }
.btn.primary { background: linear-gradient(135deg, #8f6f3a, var(--gold), var(--gold-2)); color: #fff; border-color: transparent; }
.btn.primary:hover:not(:disabled) { color: #fff; box-shadow: 0 10px 24px -8px rgba(168,135,78,.6); }
.btn svg { width: 14px; height: 14px; fill: currentColor; }

.tabs { display: inline-flex; flex-wrap: wrap; gap: 4px; padding: 5px; border-radius: 14px; background: rgba(168,135,78,.09); border: 1px solid var(--line); }
.tabs button { appearance: none; cursor: pointer; border: 0; background: transparent; font: 600 .74rem var(--sans); letter-spacing: .08em; text-transform: uppercase; color: var(--ink-3); padding: 10px 16px; border-radius: 10px; transition: all .25s; }
.tabs button:hover { color: var(--gold); }
.tabs button[aria-selected="true"], .tabs button[aria-pressed="true"] { background: #fff; color: var(--gold); box-shadow: 0 4px 12px -4px rgba(20,18,14,.18); }

/* ===== HERO ===== */
.back-link { display: inline-flex; align-items: center; gap: 12px; margin-top: 140px; padding: 12px 20px; font-size: .74rem; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; color: var(--ink); text-decoration: none; background: linear-gradient(180deg, rgba(255,255,255,.9), rgba(247,244,236,.7)); border: 1px solid rgba(168,135,78,.2); border-radius: 12px; box-shadow: 0 1px 0 rgba(255,255,255,.95) inset, 0 4px 12px -4px rgba(20,18,14,.1); transition: all .4s var(--ease-out); }
.back-link::before { content: "←"; font-size: 1.05rem; transition: transform .4s var(--ease); }
.back-link:hover { color: var(--gold); transform: translateX(-4px); border-color: rgba(168,135,78,.45); }
.back-link:hover::before { transform: translateX(-4px); }

.hero { padding: clamp(40px, 6vw, 72px) 0 0; }
.hero-grid { display: grid; grid-template-columns: 1.15fr .85fr; gap: clamp(36px, 6vw, 96px); align-items: center; }
.hero h1 { font-family: var(--serif); font-weight: 300; font-size: clamp(3.1rem, 6.6vw, 5.6rem); line-height: 1.02; letter-spacing: -.035em; margin: 0; color: var(--ink); }
.hero-sub { max-width: 520px; margin: 26px 0 0; font-size: 1.08rem; font-weight: 300; line-height: 1.75; color: var(--ink-3); }
.hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 36px; }
.hero-visual { position: relative; }
.hero-visual::before { content: ""; position: absolute; inset: 0; transform: translate(18px, 18px); border: 1px solid rgba(168,135,78,.45); border-radius: 28px; z-index: 0; }
.hero-photo { position: relative; z-index: 1; margin: 0; aspect-ratio: 4/5; border-radius: 28px; overflow: hidden; background: var(--ink); box-shadow: var(--shadow-2); }
.hero-photo img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 1.2s var(--ease-out); }
.hero-photo:hover img { transform: scale(1.04); }
.hero-photo.photo img { filter: grayscale(12%) contrast(1.04); }
.hero-photo figcaption { position: absolute; left: 16px; right: 16px; bottom: 16px; display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 14px; font-size: .78rem; font-weight: 500; letter-spacing: .04em; color: var(--ink); background: rgba(255,255,255,.85); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,.7); }
.hero-photo figcaption b { font-family: var(--serif); font-weight: 400; font-size: 1.15rem; color: var(--gold); }

/* ===== LEDGER (stats) ===== */
.ledger { display: grid; grid-template-columns: repeat(3, 1fr); margin-top: clamp(56px, 8vw, 96px); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
.ledger-item { padding: 32px 28px; display: flex; align-items: center; gap: 20px; }
.ledger-item + .ledger-item { border-left: 1px solid var(--line); }
.ledger-item svg { width: 36px; height: 36px; flex: none; color: var(--gold); }
.ledger-item .label { display: block; margin-bottom: 6px; font-size: .68rem; font-weight: 600; letter-spacing: .18em; text-transform: uppercase; color: var(--muted); }
.ledger-item .value { font-family: var(--serif); font-size: 1.7rem; font-weight: 300; color: var(--ink); letter-spacing: -.01em; }

/* Quote */
.hobby-quote { font-family: var(--serif); font-weight: 300; font-size: clamp(1.4rem, 3vw, 2.2rem); line-height: 1.5; letter-spacing: -.01em; text-align: center; margin: clamp(64px, 9vw, 112px) auto 0; max-width: 880px; padding: 0 20px; color: var(--ink); position: relative; }
.hobby-quote::before { content: "“"; display: block; font-size: 4.5rem; line-height: .6; color: var(--gold-2); margin-bottom: 8px; }
.hobby-quote em { color: var(--gold); font-style: italic; }

/* ===== APPROACH PILLARS ===== */
.pillars { display: grid; grid-template-columns: repeat(3, 1fr); }
.pillar { padding: 8px clamp(20px, 3vw, 40px) 8px 0; }
.pillar + .pillar { padding-left: clamp(20px, 3vw, 40px); border-left: 1px solid var(--line); }
.pillar .num { display: block; font-family: var(--serif); font-style: italic; font-size: 3.2rem; line-height: 1; font-weight: 300; color: var(--gold-3); margin-bottom: 20px; }
.pillar h3 { font-family: var(--serif); font-weight: 300; font-size: 1.7rem; letter-spacing: -.02em; margin: 0 0 16px; color: var(--ink); }
.pillar .body { font-size: .95rem; font-weight: 300; line-height: 1.85; color: var(--ink-3); }
.pillar .body p { margin: 0 0 14px; } .pillar .body p:last-child { margin: 0; }

/* ===== CHESS LAB (dark band) ===== */
.lab { margin-top: clamp(72px, 10vw, 128px); padding: clamp(72px, 9vw, 120px) 0; background: var(--ink); color: var(--ivory); position: relative; overflow: hidden; }
.lab::before { content: ""; position: absolute; inset: 0; pointer-events: none; background: radial-gradient(700px 500px at 88% 0%, rgba(196,165,102,.22), transparent 70%), radial-gradient(600px 500px at 0% 100%, rgba(196,165,102,.10), transparent 70%); }
.lab .section-title { color: var(--ivory); }
.lab .section-lead { color: rgba(247,244,236,.68); }
.lab .eyebrow, .lab .eco { color: var(--gold-3); }
.lab .eyebrow::before { background: var(--gold-3); }
.lab .tabs { background: rgba(255,255,255,.06); border-color: rgba(212,188,139,.2); }
.lab .tabs button { color: rgba(247,244,236,.7); }
.lab .tabs button:hover { color: var(--gold-3); }
.lab .tabs button[aria-selected="true"] { background: var(--gold); color: #fff; box-shadow: 0 6px 16px -6px rgba(168,135,78,.7); }
.lab-tabs { margin-bottom: 36px; }
.lab-sub { margin-bottom: 28px; }
.lab-grid { display: grid; grid-template-columns: minmax(0, 520px) 1fr; gap: clamp(32px, 5vw, 72px); align-items: start; }
.board-wrap { container-type: inline-size; }
.board { display: grid; grid-template-columns: repeat(8, 1fr); aspect-ratio: 1; border-radius: 12px; overflow: hidden; border: 1px solid rgba(212,188,139,.4); box-shadow: 0 30px 60px -20px rgba(0,0,0,.6); }
.sq { display: grid; place-items: center; font-size: 2rem; font-size: 9.5cqw; line-height: 1; position: relative; transition: background .35s; user-select: none; }
.sq.l { background: #F1E7CF; } .sq.d { background: #C4A566; }
.sq.hl.l { background: #E8D08F; } .sq.hl.d { background: #B89440; }
.sq.sel { box-shadow: inset 0 0 0 3px var(--gold); } .sq.sel.d { box-shadow: inset 0 0 0 3px #fff; }
.sq[role="button"] { cursor: pointer; } .sq[role="button"]:hover { filter: brightness(1.07); }
.sq:focus-visible { outline-offset: -3px; }
.sq .co { position: absolute; font: 600 .56rem var(--sans); font-style: normal; line-height: 1; pointer-events: none; }
.sq .co.rk { top: 4px; left: 5px; } .sq .co.fl { bottom: 4px; right: 5px; }
.sq.l .co { color: #A8874E; } .sq.d .co { color: #F7F4EC; }
.sq .pc { transition: transform .3s var(--ease-out); }
.sq .pc.w { color: #FFFDF7; text-shadow: 0 0 1px #14120E, 0 0 2px #14120E, 0 1px 3px rgba(20,18,14,.5); }
.sq .pc.b { color: #14120E; text-shadow: 0 1px 0 rgba(255,255,255,.25); }
.sq.hl .pc, .sq.sel .pc { transform: scale(1.1); }
.board-ctrl { display: flex; gap: 10px; justify-content: center; margin-top: 20px; flex-wrap: wrap; }
.lab .btn { color: var(--ivory); background: rgba(255,255,255,.06); border-color: rgba(212,188,139,.28); box-shadow: none; }
.lab .btn:hover:not(:disabled) { color: var(--gold-3); border-color: var(--gold-3); }
.lab .btn.primary { background: linear-gradient(135deg, #8f6f3a, var(--gold), var(--gold-2)); color: #fff; border-color: transparent; }
.lab h3 { font-family: var(--serif); font-weight: 300; font-size: clamp(1.6rem, 3vw, 2.2rem); margin: 0 0 8px; letter-spacing: -.02em; color: var(--ivory); }
.lab .eco { font-size: .76rem; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; margin: 0 0 18px; }
.lab p.desc { margin: 0 0 28px; font-weight: 300; line-height: 1.8; color: rgba(247,244,236,.72); font-size: .97rem; }
.move-list { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 22px; padding: 0; list-style: none; }
.move-list button { appearance: none; cursor: pointer; font: 500 .85rem var(--sans); padding: 8px 14px; border-radius: 10px; color: rgba(247,244,236,.78); background: rgba(255,255,255,.05); border: 1px solid rgba(212,188,139,.2); transition: all .25s; }
.move-list button:hover { border-color: var(--gold-3); color: var(--gold-3); }
.move-list button[aria-current="true"] { background: var(--gold); border-color: var(--gold); color: #fff; box-shadow: 0 6px 16px -6px rgba(168,135,78,.7); }
.move-note { min-height: 3.4em; padding: 16px 18px; border-radius: 14px; background: rgba(255,255,255,.05); border-left: 3px solid var(--gold); font-size: .93rem; font-weight: 300; line-height: 1.65; color: rgba(247,244,236,.82); transition: background .3s, border-color .3s; }
.move-note.ok { background: rgba(196,165,102,.2); color: var(--ivory); font-weight: 400; }
.move-note.bad { background: rgba(154,75,60,.18); border-left-color: #c8705f; }
.kbd-hint { margin: 16px 0 0; font-size: .76rem; color: rgba(247,244,236,.5); }
.kbd-hint kbd { font: 600 .7rem var(--sans); padding: 2px 7px; border-radius: 6px; background: rgba(255,255,255,.08); border: 1px solid rgba(212,188,139,.25); color: var(--gold-3); }
.pz-meta { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; flex-wrap: wrap; }
.pz-meta h3 { margin: 0; }
.badge { display: inline-flex; padding: 6px 12px; border-radius: 999px; font-size: .66rem; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; color: var(--gold-3); background: rgba(212,188,139,.1); border: 1px solid rgba(212,188,139,.3); }
.badge.done { background: var(--gold); color: #fff; border-color: transparent; }

/* ===== SPLIT LAYOUT (journey, faq) ===== */
.split { display: grid; grid-template-columns: minmax(0, 340px) 1fr; gap: clamp(36px, 6vw, 88px); align-items: start; }
.split-side { position: sticky; top: 110px; }
.split-side .section-title { margin-bottom: 18px; }

/* ===== TIMELINE (text only) ===== */
.tl { position: relative; border-left: 1px solid var(--line); margin-left: 6px; }
.tl-item { position: relative; padding: 0 0 clamp(36px, 5vw, 56px) clamp(28px, 4vw, 44px); }
.tl-item:last-child { padding-bottom: 0; }
.tl-item::before { content: ""; position: absolute; left: -7px; top: 14px; width: 13px; height: 13px; border-radius: 50%; background: var(--ivory); border: 2px solid var(--gold); box-shadow: 0 0 0 6px rgba(168,135,78,.12); }
.tl-item:last-child::before { background: var(--gold); }
.tl-year { display: block; font-family: var(--serif); font-style: italic; font-weight: 300; font-size: clamp(2.2rem, 4vw, 3rem); line-height: 1.1; color: var(--gold); margin-bottom: 6px; }
.tl-item h4 { font-family: var(--serif); font-weight: 400; font-size: 1.3rem; margin: 0 0 10px; color: var(--ink); }
.tl-item p { margin: 0; max-width: 560px; font-size: .95rem; font-weight: 300; line-height: 1.8; color: var(--ink-3); }

/* ===== PROGRESS (chart + skills) ===== */
.progress-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px; }
.panel { padding: clamp(28px, 4vw, 40px); border-radius: 24px; background: var(--glass); border: 1px solid rgba(255,255,255,.75); box-shadow: var(--shadow-1); position: relative; }
.panel-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; margin-bottom: 24px; }
.panel h3 { font-family: var(--serif); font-weight: 300; font-size: 1.5rem; margin: 0 0 6px; letter-spacing: -.02em; }
.panel .sub { margin: 0; font-size: .85rem; color: var(--muted); font-weight: 300; }
.panel .tabs button { padding: 8px 12px; }
.chart-wrap { position: relative; }
.chart { width: 100%; height: auto; display: block; overflow: visible; }
.chart .grid-line { stroke: var(--line); stroke-width: 1; }
.chart text { font: 400 11px var(--sans); fill: var(--muted); }
.chart .ln { fill: none; stroke: var(--gold); stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 1; stroke-dashoffset: 1; transition: stroke-dashoffset 2s var(--ease-out); filter: drop-shadow(0 4px 6px rgba(168,135,78,.35)); }
.chart .ar { fill: url(#fcArea); opacity: 0; transition: opacity 1.4s .8s; }
.chart .dot { fill: #fff; stroke: var(--gold); stroke-width: 2.5; opacity: 0; transition: opacity .5s 1.6s, fill .2s; cursor: pointer; }
.chart .dot:hover, .chart .dot:focus-visible, .chart .dot.on { fill: var(--gold); outline: none; }
.in .chart .ln { stroke-dashoffset: 0; } .in .chart .ar, .in .chart .dot { opacity: 1; }
.chart-tip { position: absolute; z-index: 5; pointer-events: none; transform: translate(-50%, calc(-100% - 14px)); padding: 10px 14px; border-radius: 12px; background: var(--ink); color: #fff; font-size: .78rem; line-height: 1.4; white-space: nowrap; box-shadow: 0 12px 24px -8px rgba(20,18,14,.4); opacity: 0; transition: opacity .2s; }
.chart-tip.show { opacity: 1; }
.chart-tip b { display: block; font-family: var(--serif); font-weight: 400; font-size: 1.05rem; color: var(--gold-3); }
.chart-tip em { font-style: normal; color: var(--gold-3); }
.skill { margin-bottom: 20px; } .skill:last-child { margin-bottom: 0; }
.skill-top { display: flex; justify-content: space-between; font-size: .88rem; margin-bottom: 8px; color: var(--ink-3); }
.skill-top b { font-family: var(--serif); font-weight: 400; color: var(--ink); }
.bar { height: 8px; border-radius: 99px; background: rgba(168,135,78,.12); overflow: hidden; box-shadow: 0 1px 2px rgba(20,18,14,.08) inset; }
.bar i { display: block; height: 100%; width: 0; border-radius: inherit; background: linear-gradient(90deg, #8f6f3a, var(--gold), var(--gold-2)); box-shadow: 0 0 10px rgba(196,165,102,.5); transition: width 1.4s var(--ease-out); }
.radar { width: 100%; height: auto; display: block; overflow: visible; }
.radar .rg { fill: none; stroke: var(--line); stroke-width: 1; } .radar .ax { stroke: var(--line); stroke-width: 1; }
.radar .rp { fill: rgba(196,165,102,.28); stroke: var(--gold); stroke-width: 2.5; stroke-linejoin: round; opacity: 0; transition: opacity 1s .2s; filter: drop-shadow(0 4px 8px rgba(168,135,78,.3)); }
.radar .rd { fill: #fff; stroke: var(--gold); stroke-width: 2; }
.radar text { font: 400 11px var(--sans); fill: var(--ink-3); }
.in .radar .rp { opacity: 1; }

/* ===== MOMENTS (optional photos) ===== */
.moments { display: grid; grid-template-columns: repeat(6, 1fr); grid-auto-rows: 260px; gap: 16px; }
.moments.n1 .shot { grid-column: span 6; } .moments.n2 .shot { grid-column: span 3; }
.moments.n3 .shot:nth-child(1) { grid-column: span 4; grid-row: span 2; } .moments.n3 .shot:nth-child(n+2) { grid-column: span 2; }
.shot { position: relative; margin: 0; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow-1); background: rgba(168,135,78,.06); }
.shot button { appearance: none; border: 0; padding: 0; background: none; width: 100%; height: 100%; cursor: zoom-in; display: block; }
.shot img { width: 100%; height: 100%; object-fit: cover; display: block; filter: grayscale(15%) contrast(1.04); transition: filter .6s, transform .8s var(--ease-out); }
.shot:hover img { filter: none; transform: scale(1.05); }
.shot figcaption { position: absolute; left: 12px; bottom: 12px; padding: 9px 14px; border-radius: 12px; font-size: .76rem; color: var(--ink); background: rgba(255,255,255,.85); backdrop-filter: blur(8px); pointer-events: none; }
.admin-note { margin: 0; padding: 28px; text-align: center; border: 2px dashed rgba(168,135,78,.45); border-radius: 20px; color: var(--gold); font-size: .85rem; line-height: 1.7; }
.admin-note strong { color: var(--ink); }
.lightbox { position: fixed; inset: 0; z-index: 10000; display: none; align-items: center; justify-content: center; padding: 24px; background: rgba(20,18,14,.9); backdrop-filter: blur(10px); }
.lightbox.open { display: flex; }
.lightbox figure { margin: 0; max-width: min(1100px, 100%); text-align: center; }
.lightbox img { max-width: 100%; max-height: 76vh; border-radius: 14px; box-shadow: 0 30px 80px -20px rgba(0,0,0,.6); }
.lightbox figcaption { margin-top: 16px; font-family: var(--serif); font-style: italic; color: var(--gold-3); font-size: 1.1rem; }
.lb-count { display: block; margin-top: 6px; font: 600 .7rem var(--sans); font-style: normal; letter-spacing: .18em; color: rgba(255,255,255,.55); }
.lb-btn { position: absolute; appearance: none; cursor: pointer; width: 48px; height: 48px; border-radius: 50%; border: 1px solid rgba(212,188,139,.4); background: rgba(255,255,255,.08); color: #fff; font-size: 1.3rem; transition: background .3s; }
.lb-btn:hover { background: rgba(196,165,102,.4); }
.lb-close { top: 24px; right: 24px; } .lb-prev { left: 24px; top: 50%; } .lb-next { right: 24px; top: 50%; }

/* ===== PLAYERS (no photos) ===== */
.players { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
.player { padding: clamp(28px, 4vw, 40px); border-radius: 24px; background: var(--glass); border: 1px solid rgba(255,255,255,.75); box-shadow: var(--shadow-1); display: grid; grid-template-columns: 84px 1fr; gap: 24px; align-items: start; transition: box-shadow .4s, transform 1s var(--ease-out), opacity 1s var(--ease-out); }
.player:hover { box-shadow: var(--shadow-2); }
.monogram { width: 84px; height: 84px; border-radius: 24px; display: grid; place-items: center; font-size: 2.6rem; line-height: 1; color: #fff; background: linear-gradient(135deg, #8f6f3a, var(--gold), var(--gold-2)); box-shadow: 0 14px 28px -12px rgba(168,135,78,.7), 0 1px 0 rgba(255,255,255,.4) inset; }
.player h4 { font-family: var(--serif); font-weight: 400; font-size: 1.4rem; margin: 0 0 4px; }
.player .tag { display: block; font-size: .7rem; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: var(--gold); margin-bottom: 12px; }
.player p { margin: 0; font-size: .92rem; font-weight: 300; line-height: 1.75; color: var(--ink-3); }

/* ===== FAQ ===== */
details.glass-accordion { border-bottom: 1px solid var(--line); }
details.glass-accordion:first-child { border-top: 1px solid var(--line); }
details.glass-accordion summary { padding: 26px 4px; cursor: pointer; font-family: var(--serif); font-size: 1.25rem; font-weight: 300; color: var(--ink); display: flex; justify-content: space-between; align-items: center; gap: 16px; list-style: none; transition: color .3s; }
details.glass-accordion summary:hover { color: var(--gold); }
details.glass-accordion summary::-webkit-details-marker { display: none; }
details.glass-accordion summary::after { content: "+"; font-family: var(--sans); font-size: 1.6rem; font-weight: 300; color: var(--gold); transition: transform .4s var(--ease); flex: none; }
details.glass-accordion[open] summary::after { transform: rotate(45deg); }
.accordion-body { padding: 0 4px 28px; max-width: 640px; font-size: .96rem; font-weight: 300; line-height: 1.85; color: var(--ink-3); }
.accordion-body p { margin: 0; }

/* ===== CTA ===== */
.cta { text-align: center; padding: clamp(48px, 7vw, 80px) 24px; border-radius: 32px; background: var(--glass); border: 1px solid rgba(255,255,255,.75); box-shadow: var(--shadow-2); position: relative; overflow: hidden; }
.cta::before { content: "\265E\FE0E"; position: absolute; right: 5%; bottom: -30px; font-size: 14rem; line-height: 1; color: var(--gold); opacity: .06; pointer-events: none; }
.cta .section-title { margin-bottom: 16px; }
.cta p { max-width: 520px; margin: 0 auto 28px; font-weight: 300; line-height: 1.7; color: var(--ink-3); }
.cta-row { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
.page-end { height: 140px; }

/* ===== DOCK / TO-TOP / TOAST ===== */
.dock { position: fixed; left: 50%; bottom: 22px; transform: translateX(-50%) translateY(120px); z-index: 900; display: flex; gap: 4px; padding: 6px; max-width: calc(100vw - 100px); overflow-x: auto; border-radius: 999px; background: rgba(255,255,255,.8); backdrop-filter: blur(14px); border: 1px solid rgba(168,135,78,.25); box-shadow: var(--shadow-2); opacity: 0; transition: transform .6s var(--ease-out), opacity .6s; scrollbar-width: none; }
.dock::-webkit-scrollbar { display: none; }
.dock.show { transform: translateX(-50%); opacity: 1; }
.dock a { flex: none; padding: 10px 16px; border-radius: 999px; font-size: .72rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--ink-3); text-decoration: none; transition: all .3s; }
.dock a:hover { color: var(--gold); }
.dock a.active { background: var(--gold); color: #fff; box-shadow: 0 6px 14px -6px rgba(168,135,78,.7); }
.to-top { position: fixed; right: 22px; bottom: 22px; z-index: 900; width: 48px; height: 48px; border-radius: 50%; appearance: none; cursor: pointer; display: grid; place-items: center; color: var(--gold); background: rgba(255,255,255,.85); backdrop-filter: blur(14px); border: 1px solid rgba(168,135,78,.25); box-shadow: var(--shadow-2); transform: translateY(100px); opacity: 0; transition: transform .6s var(--ease-out), opacity .6s, color .3s; }
.to-top.show { transform: none; opacity: 1; } .to-top:hover { color: var(--ink); }
.to-top svg { width: 18px; height: 18px; fill: currentColor; }
.toast { position: fixed; left: 50%; top: 24px; z-index: 10002; transform: translate(-50%, -80px); padding: 12px 20px; border-radius: 12px; background: var(--ink); color: #fff; font: 500 .82rem var(--sans); box-shadow: 0 16px 32px -12px rgba(20,18,14,.45); transition: transform .4s var(--ease-out); }
.toast.show { transform: translate(-50%, 0); }

.reveal { opacity: 0; transform: translateY(28px); transition: opacity 1s var(--ease-out), transform 1s var(--ease-out); }
.reveal.in { opacity: 1; transform: none; }

/* ✅ RESPONSIVE */
@media (max-width: 1024px) {
  .hero-grid { grid-template-columns: 1fr; }
  .hero-visual { max-width: 460px; width: calc(100% - 18px); }
  .sec-head { grid-template-columns: 1fr; }
  .lab-grid { grid-template-columns: 1fr; }
  .board-wrap { max-width: 520px; margin: 0 auto; width: 100%; }
  .split { grid-template-columns: 1fr; }
  .split-side { position: static; }
  .progress-grid, .players { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
  .pillars { grid-template-columns: 1fr; gap: 36px; }
  .pillar, .pillar + .pillar { padding: 0; border-left: 0; }
  .pillar + .pillar { padding-top: 32px; border-top: 1px solid var(--line); }
  .ledger { grid-template-columns: 1fr; }
  .ledger-item + .ledger-item { border-left: 0; border-top: 1px solid var(--line); }
  .moments { grid-auto-rows: 220px; }
  .moments .shot, .moments.n3 .shot:nth-child(n) { grid-column: span 6; grid-row: auto; }
  .player { grid-template-columns: 1fr; }
  .lb-prev { left: 8px; } .lb-next { right: 8px; } .lb-close { top: 12px; right: 12px; }
  .dock { bottom: 14px; max-width: calc(100vw - 84px); left: 12px; transform: translateY(120px); }
  .dock.show { transform: none; }
  .to-top { right: 12px; bottom: 14px; }
}
@media (prefers-reduced-motion: reduce) {
  .hobby-chess *, .hobby-chess *::before, .hobby-chess *::after, .dock, .lightbox, .toast, .to-top { animation: none !important; transition: none !important; }
  .reveal { opacity: 1; transform: none; }
  .chart .ln { stroke-dashoffset: 0; } .chart .ar, .chart .dot, .radar .rp { opacity: 1; } .bar i { transition: none; }
}
@media print {
  .read-progress, .dock, .to-top, .back-link, .board-ctrl, .hero-actions, .toast, .lab { display: none !important; }
  .hobby-chess { background: #fff; } .hobby-chess::before { display: none; }
  .reveal { opacity: 1 !important; transform: none !important; }
  .block { padding-top: 40px; break-inside: avoid; }
}
</style>
<noscript><style>.reveal { opacity: 1 !important; transform: none !important; }</style></noscript>

<div class="read-progress" id="readProgress" role="presentation"></div>
<script type="application/ld+json"><?php echo wp_json_encode( $ld ); ?></script>

<main class="hobby-chess" id="chess-page">
  <a class="skip-link" href="#approach">Skip to content</a>

  <div class="container">
    <a href="<?php echo esc_url( home_url('/friends/frank/') ); ?>" class="back-link">Back to Frank</a>

    <!-- HERO -->
    <header class="hero">
      <div class="hero-grid">
        <div class="hero-copy">
          <p class="eyebrow">The Game of Kings</p>
          <h1 class="reveal">Chess <em>&amp; Strategy.</em></h1>
          <p class="hero-sub reveal"><?php echo esc_html( $profile['subtitle'] ); ?></p>
          <div class="hero-actions reveal">
            <a class="btn primary" href="#lab">Play in the Chess Lab</a>
            <a class="btn" href="#journey">My journey</a>
            <button type="button" class="btn" id="shareBtn" aria-label="Share this page">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92-1.31-2.92-2.92-2.92z"/></svg>
              Share
            </button>
          </div>
        </div>

        <div class="hero-visual reveal">
          <figure class="hero-photo<?php echo $hero_is_photo ? ' photo' : ''; ?>">
            <img src="<?php echo esc_attr( $hero_src ); ?>" alt="<?php echo esc_attr( $hero_is_photo ? 'Frank playing chess' : 'Chess knight illustration' ); ?>" decoding="async" fetchpriority="high">
            <figcaption><b>♞</b> Playing since <?php echo esc_html( $profile['since'] ); ?></figcaption>
          </figure>
        </div>
      </div>
    </header>

    <!-- LEDGER -->
    <div class="ledger reveal">
      <div class="ledger-item">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M11,19.93C7.05,19.44 4,16.08 4,12C4,11.38 4.08,10.79 4.21,10.21L9,15V16A2,2 0 0,0 11,18M17.9,17.39C17.64,16.58 16.9,16 16,16H15V13A1,1 0 0,0 14,12H8V10H10A1,1 0 0,0 11,9V7H13A2,2 0 0,0 15,5V4.59C17.93,5.77 20,8.64 20,12C20,14.08 19.2,15.97 17.9,17.39Z"/></svg>
        <div><span class="label">Experience</span><div class="value"><span data-count="<?php echo (int) $years_playing; ?>">0</span>+ Years</div></div>
      </div>
      <div class="ledger-item">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12,3L2,12H5V20H19V12H22L12,3M12,8.75A2.25,2.25 0 0,1 14.25,11A2.25,2.25 0 0,1 12,13.25A2.25,2.25 0 0,1 9.75,11A2.25,2.25 0 0,1 12,8.75M12,15C13.5,15 16.5,15.75 16.5,17.25V18H7.5V17.25C7.5,15.75 10.5,15 12,15Z"/></svg>
        <div><span class="label">Favorite Opening</span><div class="value"><?php echo esc_html( $profile['opening'] ); ?></div></div>
      </div>
      <div class="ledger-item">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z"/></svg>
        <div><span class="label">Current Rating</span><div class="value"><span data-count="<?php echo (int) $profile['rating']; ?>">0</span> ELO</div></div>
      </div>
    </div>

    <!-- QUOTE (first paragraph of the page editor, with fallback) -->
    <blockquote class="hobby-quote reveal">
      <?php if ( $quote !== '' ) : ?>
        <?php echo wp_kses( $quote, [ 'em' => [], 'strong' => [], 'i' => [], 'b' => [], 'br' => [] ] ); ?>
      <?php else : ?>
        In chess, every move is a commitment. You learn patience, foresight, and the art of <em>looking before you leap.</em>
      <?php endif; ?>
    </blockquote>
  </div>

  <!-- APPROACH -->
  <section class="block container" id="approach">
    <div class="sec-head reveal">
      <p class="eyebrow">Approach</p>
      <h2 class="section-title">How I <em>play.</em></h2>
      <p class="section-lead">Three ideas shape the way I approach every game, from the first move to the last.</p>
    </div>
    <div class="pillars reveal">
      <article class="pillar">
        <span class="num">01</span>
        <h3>The <em>Mindset.</em></h3>
        <div class="body">
          <?php if ( $mindset ) : foreach ( $mindset as $p ) : ?>
            <p><?php echo wp_kses( $p, [ 'em' => [], 'strong' => [], 'i' => [], 'b' => [], 'a' => [ 'href' => [] ], 'br' => [] ] ); ?></p>
          <?php endforeach; else : ?>
            <p>Chess taught me that the best moves are rarely the most obvious ones. It is a game of silence, calculation and nerve — and of staying calm when the position turns against you.</p>
          <?php endif; ?>
        </div>
      </article>
      <article class="pillar">
        <span class="num">02</span>
        <h3>The <em>Opening.</em></h3>
        <div class="body"><p>I almost always begin with the <strong>Sicilian Defense</strong>. It is aggressive and unbalanced, and it forces my opponent to fight on my terms from the very first moves.</p></div>
      </article>
      <article class="pillar">
        <span class="num">03</span>
        <h3>The <em>Endgame.</em></h3>
        <div class="body"><p>This is where the real game begins. The board is nearly empty and the pieces are few, but the tension is at its peak. Endgames reward absolute precision.</p></div>
      </article>
    </div>
  </section>

  <!-- CHESS LAB -->
  <section class="lab" id="lab">
    <div class="container">
      <div class="sec-head reveal">
        <p class="eyebrow">Interactive</p>
        <h2 class="section-title">The Chess <em>Lab.</em></h2>
        <p class="section-lead">Step through my favorite line and two classics, then test your own tactics with a quick puzzle.</p>
      </div>

      <div class="reveal">
        <div class="tabs lab-tabs" id="labTabs" role="tablist" aria-label="Chess Lab sections">
          <button type="button" role="tab" data-pane="paneOpen" aria-controls="paneOpen" aria-selected="true">Opening Explorer</button>
          <button type="button" role="tab" data-pane="panePuzzle" aria-controls="panePuzzle" aria-selected="false">Tactics Puzzle</button>
        </div>

        <!-- Opening explorer -->
        <div id="paneOpen" role="tabpanel">
          <div class="tabs lab-sub" id="openTabs" role="tablist" aria-label="Choose an opening"></div>
          <div class="lab-grid">
            <div class="board-wrap">
              <div class="board" id="board" role="img" aria-label="Interactive chess board"></div>
              <div class="board-ctrl">
                <button class="btn" id="bReset" aria-label="Reset to start">⏮</button>
                <button class="btn" id="bPrev" aria-label="Previous move">◀</button>
                <button class="btn primary" id="bPlay">Play</button>
                <button class="btn" id="bNext" aria-label="Next move">▶</button>
                <button class="btn" id="bFlip" aria-label="Flip the board" aria-pressed="false">⇅ Flip</button>
              </div>
            </div>
            <div>
              <h3 id="opName"></h3>
              <p class="eco" id="opEco"></p>
              <p class="desc" id="opDesc"></p>
              <ol class="move-list" id="moveList"></ol>
              <div class="move-note" id="moveNote" aria-live="polite">Press Play or choose a move to begin.</div>
              <p class="kbd-hint">Tip: use <kbd>←</kbd> and <kbd>→</kbd> to step through the moves.</p>
            </div>
          </div>
        </div>

        <!-- Puzzle -->
        <div id="panePuzzle" role="tabpanel" hidden>
          <div class="lab-grid">
            <div class="board-wrap">
              <div class="board" id="pzBoard" role="group" aria-label="Puzzle board"></div>
              <div class="board-ctrl">
                <button class="btn" id="pzHint">Hint</button>
                <button class="btn primary" id="pzReset">Reset</button>
              </div>
            </div>
            <div>
              <div class="pz-meta"><h3><?php echo esc_html( $puzzle['title'] ); ?></h3><span class="badge" id="pzBadge">Unsolved</span></div>
              <p class="desc"><?php echo esc_html( $puzzle['prompt'] ); ?></p>
              <div class="move-note" id="pzMsg" aria-live="polite"><?php echo esc_html( $puzzle['prompt'] ); ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- JOURNEY -->
  <section class="block container" id="journey">
    <div class="split">
      <div class="split-side reveal">
        <p class="eyebrow">Journey</p>
        <h2 class="section-title">My chess <em>journey.</em></h2>
        <p class="section-lead" style="margin-top:18px">From casual games at home to official tournaments — the milestones that shaped how I play.</p>
      </div>
      <div class="tl">
        <?php foreach ( $timeline as $t ) : ?>
          <article class="tl-item reveal">
            <span class="tl-year"><?php echo esc_html( $t['year'] ); ?></span>
            <h4><?php echo esc_html( $t['title'] ); ?></h4>
            <p><?php echo esc_html( $t['text'] ); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- PROGRESS -->
  <section class="block container" id="progress">
    <div class="sec-head reveal">
      <p class="eyebrow">Progress</p>
      <h2 class="section-title">Growth &amp; <em>focus.</em></h2>
      <p class="section-lead">How my rating has developed, and the areas of my game I work on the most.</p>
    </div>
    <div class="progress-grid">
      <div class="panel reveal">
        <div class="panel-head">
          <div>
            <h3>Rating progression</h3>
            <p class="sub">Peak rating: <?php echo esc_html( $profile['rating'] ); ?> ELO · hover or focus a point for details</p>
          </div>
        </div>
        <div class="chart-wrap" id="chartWrap">
          <svg class="chart" viewBox="0 0 <?php echo $cw; ?> <?php echo $ch; ?>" role="group" aria-label="Line chart of chess rating by year">
            <defs>
              <linearGradient id="fcArea" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#C4A566" stop-opacity=".35"/><stop offset="1" stop-color="#C4A566" stop-opacity="0"/>
              </linearGradient>
            </defs>
            <?php foreach ( [ 600, 1000, 1400 ] as $g ) :
              $gy = $ch - $pb - ( ( $g - $rmin ) / ( $rmax - $rmin ) ) * ( $ch - $pt - $pb ); ?>
              <line class="grid-line" x1="<?php echo $pl; ?>" x2="<?php echo $cw - $pr; ?>" y1="<?php echo round($gy,1); ?>" y2="<?php echo round($gy,1); ?>"/>
              <text x="<?php echo $pl - 10; ?>" y="<?php echo round($gy,1) + 4; ?>" text-anchor="end"><?php echo $g; ?></text>
            <?php endforeach; ?>
            <?php foreach ( $pts as $i => $p ) : ?>
              <text x="<?php echo $p[0]; ?>" y="<?php echo $ch - 14; ?>" text-anchor="middle"><?php echo esc_html( $years[$i] ); ?></text>
            <?php endforeach; ?>
            <path class="ar" d="<?php echo esc_attr( $area ); ?>"/>
            <path class="ln" pathLength="1" d="<?php echo esc_attr( trim( $line ) ); ?>"/>
            <?php foreach ( $pts as $i => $p ) :
              $delta = $i ? $vals[$i] - $vals[$i-1] : 0; ?>
              <circle class="dot" cx="<?php echo $p[0]; ?>" cy="<?php echo $p[1]; ?>" r="5" tabindex="0" role="img"
                data-year="<?php echo esc_attr( $years[$i] ); ?>" data-val="<?php echo (int) $vals[$i]; ?>" data-delta="<?php echo (int) $delta; ?>"
                aria-label="<?php echo esc_attr( $years[$i] . ': ' . $vals[$i] . ' ELO' ); ?>"></circle>
            <?php endforeach; ?>
          </svg>
          <div class="chart-tip" id="chartTip" role="presentation"></div>
        </div>
      </div>

      <div class="panel reveal">
        <div class="panel-head">
          <div>
            <h3>Focus areas</h3>
            <p class="sub">Self-assessment of my current strengths</p>
          </div>
          <?php if ( $rpoly ) : ?>
          <div class="tabs" role="group" aria-label="Choose view">
            <button type="button" id="viewBars" aria-pressed="true">Bars</button>
            <button type="button" id="viewRadar" aria-pressed="false">Radar</button>
          </div>
          <?php endif; ?>
        </div>

        <div id="skillBars">
          <?php foreach ( $skills as $name => $pct ) : ?>
            <div class="skill">
              <div class="skill-top"><span><?php echo esc_html( $name ); ?></span><b><?php echo (int) $pct; ?>%</b></div>
              <div class="bar"><i data-w="<?php echo (int) $pct; ?>"></i></div>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if ( $rpoly ) : ?>
        <div id="skillRadar" hidden>
          <svg class="radar" viewBox="-50 -10 400 320" role="img" aria-label="Radar chart of focus areas">
            <?php foreach ( $rings as $lv => $s ) : ?><polygon class="rg" points="<?php echo esc_attr( $s ); ?>"/><?php endforeach; ?>
            <?php for ( $i = 0; $i < $rn; $i++ ) : $q = $rpt( $i, 100 ); ?>
              <line class="ax" x1="<?php echo $rcx; ?>" y1="<?php echo $rcy; ?>" x2="<?php echo $q[0]; ?>" y2="<?php echo $q[1]; ?>"/>
            <?php endfor; ?>
            <polygon class="rp" points="<?php echo esc_attr( $rpoly ); ?>"/>
            <?php for ( $i = 0; $i < $rn; $i++ ) :
              $q = $rpt( $i, (int) $sk_vals[$i] ); $l = $rpt( $i, 100, 16 );
              $anchor = $l[2] > 0.35 ? 'start' : ( $l[2] < -0.35 ? 'end' : 'middle' ); ?>
              <circle class="rd" cx="<?php echo $q[0]; ?>" cy="<?php echo $q[1]; ?>" r="4"/>
              <text x="<?php echo $l[0]; ?>" y="<?php echo $l[1] + 4; ?>" text-anchor="<?php echo $anchor; ?>"><?php echo esc_html( $sk_names[$i] . ' ' . (int) $sk_vals[$i] . '%' ); ?></text>
            <?php endfor; ?>
          </svg>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- MOMENTS (optional photos — hidden from visitors when none are uploaded) -->
  <?php if ( $show_moments ) : ?>
  <section class="block container" id="moments">
    <div class="sec-head reveal">
      <p class="eyebrow">Moments</p>
      <h2 class="section-title">From the <em>board.</em></h2>
      <p class="section-lead">A few moments from tournaments and practice. Click a photo to enlarge.</p>
    </div>
    <?php if ( $moments ) : ?>
      <div class="moments n<?php echo count( $moments ); ?> reveal">
        <?php foreach ( $moments as $m ) : ?>
          <figure class="shot">
            <button type="button" data-lightbox data-src="<?php echo esc_attr( $m['src'] ); ?>" data-caption="<?php echo esc_attr( $m['caption'] ); ?>" aria-label="Enlarge: <?php echo esc_attr( $m['caption'] ); ?>">
              <img src="<?php echo esc_attr( $m['src'] ); ?>" alt="<?php echo esc_attr( $m['caption'] ); ?>" loading="lazy" decoding="async">
            </button>
            <figcaption><?php echo esc_html( $m['caption'] ); ?></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <p class="admin-note reveal"><strong>Admin only — optional section.</strong><br>Upload up to 3 photos to show them here: <?php echo esc_html( implode( ', ', array_column( $gallery, 'file' ) ) ); ?><br>Visitors will not see this section until at least one photo exists.</p>
    <?php endif; ?>
  </section>
  <?php endif; ?>

  <!-- PLAYERS -->
  <section class="block container" id="players">
    <div class="sec-head reveal">
      <p class="eyebrow">Inspiration</p>
      <h2 class="section-title">Players I <em>study.</em></h2>
      <p class="section-lead">Two very different styles that keep teaching me something new.</p>
    </div>
    <div class="players">
      <?php foreach ( $players as $p ) : ?>
        <article class="player reveal">
          <div class="monogram" aria-hidden="true"><?php echo esc_html( $p['glyph'] ); ?></div>
          <div>
            <h4><?php echo esc_html( $p['name'] ); ?></h4>
            <span class="tag"><?php echo esc_html( $p['tag'] ); ?></span>
            <p><?php echo esc_html( $p['text'] ); ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- FAQ -->
  <section class="block container" id="faq">
    <div class="split">
      <div class="split-side reveal">
        <p class="eyebrow">FAQ</p>
        <h2 class="section-title">Chess <em>thoughts.</em></h2>
      </div>
      <div class="reveal">
        <?php foreach ( $faqs as $i => $f ) : ?>
          <details class="glass-accordion"<?php echo $i === 0 ? ' open' : ''; ?>>
            <summary><?php echo esc_html( $f['q'] ); ?></summary>
            <div class="accordion-body"><p><?php echo esc_html( $f['a'] ); ?></p></div>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA (only shows if you filled in $links) -->
  <?php $active_links = array_filter( $links ); if ( $active_links ) : ?>
  <section class="block container">
    <div class="cta reveal">
      <h2 class="section-title">Up for a <em>game?</em></h2>
      <p>Find me online and challenge me to a match. I am always happy to play and to talk strategy.</p>
      <div class="cta-row">
        <?php foreach ( $active_links as $label => $url ) : ?>
          <a class="btn primary" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>
  <div class="page-end"></div>

  <nav class="dock" id="dock" aria-label="Page sections">
    <?php foreach ( $nav as $item ) : ?>
      <a href="#<?php echo esc_attr( $item[0] ); ?>"><?php echo esc_html( $item[1] ); ?></a>
    <?php endforeach; ?>
  </nav>

  <button type="button" class="to-top" id="toTop" aria-label="Back to top">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.41 15.41 12 10.83l4.59 4.58L18 14l-6-6-6 6z"/></svg>
  </button>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button class="lb-btn lb-close" id="lbClose" aria-label="Close">✕</button>
    <button class="lb-btn lb-prev" id="lbPrev" aria-label="Previous photo">‹</button>
    <figure><img id="lbImg" src="" alt=""><figcaption><span id="lbCap"></span><span class="lb-count" id="lbCount"></span></figcaption></figure>
    <button class="lb-btn lb-next" id="lbNext" aria-label="Next photo">›</button>
  </div>
</main>

<script>
const FC = <?php echo wp_json_encode( [ 'openings' => $openings, 'puzzle' => $puzzle ] ); ?>;

document.addEventListener("DOMContentLoaded", function () {
  const $  = (s, c) => (c || document).querySelector(s);
  const $$ = (s, c) => [...(c || document).querySelectorAll(s)];
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 1. Reveal + counters + skill bars */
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
    $$('[data-count]', node).forEach(runCounter);
    $$('.bar i', node).forEach(b => b.style.width = b.dataset.w + '%');
  }
  const reveals = $$('.reveal');
  if ('IntersectionObserver' in window && !reduceMotion) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry, i) => {
        if (entry.isIntersecting) { setTimeout(() => onReveal(entry.target), i * 90); observer.unobserve(entry.target); }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -60px 0px' });
    reveals.forEach(r => observer.observe(r));
  } else { reveals.forEach(onReveal); }

  /* 2. Reading progress + dock + back-to-top */
  const progressBar = $('#readProgress'), dock = $('#dock'), toTop = $('#toTop');
  let ticking = false;
  window.addEventListener('scroll', () => {
    if (ticking) return;
    requestAnimationFrame(() => {
      const st = document.documentElement.scrollTop || document.body.scrollTop;
      const sh = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      if (progressBar && sh > 0) progressBar.style.width = (st / sh * 100) + '%';
      if (dock) dock.classList.toggle('show', st > 700);
      if (toTop) toTop.classList.toggle('show', st > 700);
      ticking = false;
    });
    ticking = true;
  }, { passive: true });
  if (toTop) toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));

  /* 3. Dock scroll-spy */
  const dockLinks = $$('.dock a');
  if ('IntersectionObserver' in window && dockLinks.length) {
    const spy = new IntersectionObserver((entries) => {
      entries.forEach(en => {
        if (en.isIntersecting) {
          dockLinks.forEach(a => {
            const on = a.getAttribute('href') === '#' + en.target.id;
            a.classList.toggle('active', on);
            if (on) a.scrollIntoView({ block: 'nearest', inline: 'center' });
          });
        }
      });
    }, { rootMargin: '-40% 0px -55% 0px' });
    dockLinks.forEach(a => { const s = $(a.getAttribute('href')); if (s) spy.observe(s); });
  }

  /* 4. Toast + share */
  const toast = $('#toast');
  function showToast(t) {
    toast.textContent = t; toast.classList.add('show');
    clearTimeout(showToast.t); showToast.t = setTimeout(() => toast.classList.remove('show'), 2200);
  }
  const shareBtn = $('#shareBtn');
  if (shareBtn) shareBtn.addEventListener('click', async () => {
    const data = { title: document.title, url: location.href.split('#')[0] };
    try {
      if (navigator.share) { await navigator.share(data); return; }
      await navigator.clipboard.writeText(data.url); showToast('Link copied to clipboard');
    } catch (e) { if (e.name !== 'AbortError') showToast('Copy the link from your address bar'); }
  });

  /* 5. Shared chess board renderer */
  const files = 'abcdefgh';
  const GLYPH = { k:'\u265A', q:'\u265B', r:'\u265C', b:'\u265D', n:'\u265E', p:'\u265F\uFE0E' };
  const PNAME = { k:'king', q:'queen', r:'rook', b:'bishop', n:'knight', p:'pawn' };
  const START = ['rnbqkbnr','pppppppp','........','........','........','........','PPPPPPPP','RNBQKBNR'];
  const sqIdx = s => [8 - +s[1], files.indexOf(s[0])];

  function drawBoard(el, b, o) {
    o = o || {};
    const hl = o.hl || [], flip = !!o.flip, sel = o.sel || null, onSq = o.onSq || null;
    const active = document.activeElement;
    const focused = active && el.contains(active) ? active.dataset.sq : null;
    el.textContent = '';
    for (let dr = 0; dr < 8; dr++) for (let dc = 0; dc < 8; dc++) {
      const r = flip ? 7 - dr : dr, c = flip ? 7 - dc : dc, name = files[c] + (8 - r), p = b[r][c];
      const sq = document.createElement('div');
      sq.className = 'sq ' + ((r + c) % 2 ? 'd' : 'l') + (hl.includes(name) ? ' hl' : '') + (sel === name ? ' sel' : '');
      sq.dataset.sq = name;
      if (dc === 0) { const k = document.createElement('i'); k.className = 'co rk'; k.textContent = 8 - r; sq.appendChild(k); }
      if (dr === 7) { const k = document.createElement('i'); k.className = 'co fl'; k.textContent = files[c]; sq.appendChild(k); }
      if (p !== '.') {
        const s = document.createElement('span');
        s.className = 'pc ' + (p === p.toUpperCase() ? 'w' : 'b');
        s.textContent = GLYPH[p.toLowerCase()]; s.setAttribute('aria-hidden', 'true');
        sq.appendChild(s);
      }
      if (onSq) {
        sq.tabIndex = 0; sq.setAttribute('role', 'button');
        sq.setAttribute('aria-label', name + (p !== '.' ? ', ' + (p === p.toUpperCase() ? 'white ' : 'black ') + PNAME[p.toLowerCase()] : ', empty') + (sel === name ? ', selected' : ''));
        sq.addEventListener('click', () => onSq(name));
        sq.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); onSq(name); } });
      }
      el.appendChild(sq);
    }
    if (focused) { const f = el.querySelector('[data-sq="' + focused + '"]'); if (f) f.focus(); }
  }

  /* 6. Lab tabs (Opening Explorer / Puzzle) */
  let stopExplorer = () => {};
  const labTabs = $$('#labTabs button');
  labTabs.forEach(t => t.addEventListener('click', () => {
    labTabs.forEach(x => {
      const on = x === t;
      x.setAttribute('aria-selected', on ? 'true' : 'false');
      $('#' + x.dataset.pane).hidden = !on;
    });
    if (t.dataset.pane !== 'paneOpen') stopExplorer();
  }));

  /* 7. Opening Explorer */
  const boardEl = $('#board');
  if (boardEl && FC.openings) {
    const keys = Object.keys(FC.openings);
    const tabsEl = $('#openTabs'), list = $('#moveList'), note = $('#moveNote');
    const bPrev = $('#bPrev'), bNext = $('#bNext'), bReset = $('#bReset'), bPlay = $('#bPlay'), bFlip = $('#bFlip');
    let line = keys[0], cur = 0, timer = null, flip = false;
    const moves = () => FC.openings[line].moves;

    function position(n) {
      const b = START.map(r => r.split(''));
      for (let i = 0; i < n; i++) {
        const [r1, c1] = sqIdx(moves()[i][0]), [r2, c2] = sqIdx(moves()[i][1]);
        b[r2][c2] = b[r1][c1]; b[r1][c1] = '.';
      }
      return b;
    }
    function render() {
      const last = cur ? [moves()[cur - 1][0], moves()[cur - 1][1]] : [];
      drawBoard(boardEl, position(cur), { hl: last, flip });
      $$('button', list).forEach((el, i) => el.setAttribute('aria-current', i === cur - 1 ? 'true' : 'false'));
      note.textContent = cur ? moves()[cur - 1][2] + ' — ' + moves()[cur - 1][3] : 'Starting position. Press Play or choose a move to begin.';
      bPrev.disabled = bReset.disabled = cur === 0; bNext.disabled = cur === moves().length;
    }
    function go(n) { cur = Math.max(0, Math.min(moves().length, n)); render(); }
    function stop() { clearInterval(timer); timer = null; bPlay.textContent = 'Play'; }
    stopExplorer = stop;
    function play() {
      if (cur === moves().length) go(0);
      bPlay.textContent = 'Pause';
      timer = setInterval(() => { if (cur >= moves().length) return stop(); go(cur + 1); }, 1600);
    }
    function buildLine() {
      const o = FC.openings[line];
      $('#opName').textContent = o.name; $('#opEco').textContent = o.eco; $('#opDesc').textContent = o.desc;
      list.textContent = '';
      o.moves.forEach((m, i) => {
        const li = document.createElement('li'), btn = document.createElement('button');
        btn.type = 'button'; btn.textContent = m[2];
        btn.addEventListener('click', () => { stop(); go(i + 1); });
        li.appendChild(btn); list.appendChild(li);
      });
      $$('button', tabsEl).forEach(t => t.setAttribute('aria-selected', t.dataset.key === line ? 'true' : 'false'));
      cur = 0; render();
    }
    keys.forEach(k => {
      const t = document.createElement('button');
      t.type = 'button'; t.setAttribute('role', 'tab'); t.dataset.key = k; t.textContent = FC.openings[k].label;
      t.addEventListener('click', () => { stop(); line = k; buildLine(); });
      tabsEl.appendChild(t);
    });
    bPlay.addEventListener('click', () => timer ? stop() : play());
    bNext.addEventListener('click', () => { stop(); go(cur + 1); });
    bPrev.addEventListener('click', () => { stop(); go(cur - 1); });
    bReset.addEventListener('click', () => { stop(); go(0); });
    bFlip.addEventListener('click', () => { flip = !flip; bFlip.setAttribute('aria-pressed', flip); render(); });
    $('#paneOpen').addEventListener('keydown', e => {
      if (e.target.closest('#openTabs')) return;
      if (e.key === 'ArrowRight') { e.preventDefault(); stop(); go(cur + 1); }
      if (e.key === 'ArrowLeft')  { e.preventDefault(); stop(); go(cur - 1); }
    });
    buildLine();
  }

  /* 8. Mate-in-one puzzle */
  const pzEl = $('#pzBoard');
  if (pzEl && FC.puzzle) {
    const pz = FC.puzzle, msg = $('#pzMsg'), badge = $('#pzBadge'), KEY = 'fc-chess-puzzle-solved';
    let b, sel = null, done = false, hint = [];
    const store = { get() { try { return localStorage.getItem(KEY) === '1'; } catch (e) { return false; } }, set() { try { localStorage.setItem(KEY, '1'); } catch (e) {} } };
    const mark = () => { badge.textContent = 'Solved ✓'; badge.classList.add('done'); };
    const say = (t, cls) => { msg.textContent = t; msg.className = 'move-note' + (cls ? ' ' + cls : ''); };
    const isWhite = p => p !== '.' && p === p.toUpperCase();
    function draw() { drawBoard(pzEl, b, { sel, hl: hint, onSq: done ? null : click }); }
    function click(name) {
      const [r, c] = sqIdx(name), p = b[r][c];
      if (!sel) {
        if (isWhite(p)) { sel = name; hint = []; draw(); } else say('Select one of your white pieces first.');
        return;
      }
      if (name === sel) { sel = null; draw(); return; }
      if (isWhite(p)) { sel = name; draw(); return; }
      if (sel === pz.from && name === pz.to) {
        const [r1, c1] = sqIdx(sel);
        b[r][c] = b[r1][c1]; b[r1][c1] = '.';
        done = true; sel = null; hint = [pz.from, pz.to];
        say('✔ Correct! ' + pz.solved, 'ok'); mark(); store.set(); draw();
      } else {
        sel = null; say('Not quite — that move does not give checkmate. Try again.', 'bad'); draw();
      }
    }
    function reset() { b = pz.board.map(r => r.split('')); sel = null; done = false; hint = []; say(pz.prompt); draw(); }
    $('#pzHint').addEventListener('click', () => { if (done) return; hint = [pz.from]; sel = null; say('Hint: ' + pz.hint); draw(); });
    $('#pzReset').addEventListener('click', reset);
    if (store.get()) mark();
    reset();
  }

  /* 9. Rating chart tooltip */
  const wrap = $('#chartWrap'), tip = $('#chartTip');
  if (wrap && tip) {
    const dots = $$('.dot', wrap);
    const show = d => {
      const delta = +d.dataset.delta, w = wrap.getBoundingClientRect(), r = d.getBoundingClientRect();
      tip.textContent = '';
      const b = document.createElement('b'); b.textContent = d.dataset.val + ' ELO';
      const s = document.createElement('span'); s.textContent = d.dataset.year;
      tip.appendChild(b); tip.appendChild(s);
      if (delta) { const e = document.createElement('em'); e.textContent = ' · ' + (delta > 0 ? '+' : '') + delta + ' vs previous year'; tip.appendChild(e); }
      tip.style.left = (r.left - w.left + r.width / 2) + 'px';
      tip.style.top  = (r.top - w.top) + 'px';
      tip.classList.add('show'); dots.forEach(x => x.classList.toggle('on', x === d));
    };
    const hide = () => { tip.classList.remove('show'); dots.forEach(x => x.classList.remove('on')); };
    dots.forEach(d => {
      d.addEventListener('mouseenter', () => show(d)); d.addEventListener('focus', () => show(d));
      d.addEventListener('mouseleave', hide); d.addEventListener('blur', hide);
      d.addEventListener('touchstart', () => show(d), { passive: true });
    });
    wrap.addEventListener('mouseleave', hide);
  }

  /* 10. Skills: bars / radar toggle */
  const vBars = $('#viewBars'), vRadar = $('#viewRadar'), pBars = $('#skillBars'), pRadar = $('#skillRadar');
  if (vBars && vRadar && pBars && pRadar) {
    const setView = radar => {
      pBars.hidden = radar; pRadar.hidden = !radar;
      vBars.setAttribute('aria-pressed', !radar); vRadar.setAttribute('aria-pressed', radar);
    };
    vBars.addEventListener('click', () => setView(false));
    vRadar.addEventListener('click', () => setView(true));
  }

  /* 11. Lightbox (swipe, counter, focus trap, scroll lock) */
  const items = $$('[data-lightbox]'), lb = $('#lightbox');
  if (lb && items.length) {
    const img = $('#lbImg'), cap = $('#lbCap'), count = $('#lbCount');
    const btns = [$('#lbClose'), $('#lbPrev'), $('#lbNext')];
    let idx = 0, opener = null, x0 = null;
    const single = items.length < 2;
    $('#lbPrev').hidden = $('#lbNext').hidden = single;
    const show = i => {
      idx = (i + items.length) % items.length;
      img.src = items[idx].dataset.src; img.alt = cap.textContent = items[idx].dataset.caption;
      count.textContent = single ? '' : (idx + 1) + ' / ' + items.length;
    };
    const open = i => { opener = document.activeElement; show(i); lb.classList.add('open'); document.body.classList.add('lb-open'); $('#lbClose').focus(); };
    const close = () => { lb.classList.remove('open'); document.body.classList.remove('lb-open'); if (opener) opener.focus(); };
    items.forEach((el, i) => el.addEventListener('click', () => open(i)));
    $('#lbClose').addEventListener('click', close);
    $('#lbPrev').addEventListener('click', () => show(idx - 1));
    $('#lbNext').addEventListener('click', () => show(idx + 1));
    lb.addEventListener('click', e => { if (e.target === lb) close(); });
    lb.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', e => {
      if (x0 === null || single) return;
      const dx = e.changedTouches[0].clientX - x0; x0 = null;
      if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
    });
    document.addEventListener('keydown', e => {
      if (!lb.classList.contains('open')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft' && !single) show(idx - 1);
      if (e.key === 'ArrowRight' && !single) show(idx + 1);
      if (e.key === 'Tab') {
        const vis = btns.filter(b => !b.hidden), first = vis[0], last = vis[vis.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
  }
});
</script>

<?php get_footer(); ?>