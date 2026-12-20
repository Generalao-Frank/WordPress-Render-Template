<?php
/**
 * Template Name: Hobby - Reading - frank
 * Template Post Type: page
 * Professional Reading Portfolio
 *
 * HOW TO EDIT
 * -----------
 * 1. Everything you will want to change (books, numbers, quotes) lives in the
 *    "CONTENT" block right below. You do not need to touch the HTML further down.
 * 2. No image uploads are required. Book covers and the hero picture are generated
 *    template graphics. Optional: upload  frankread.jpg  to
 *    /wp-content/themes/<your-theme>/assets/images/  and it replaces the hero illustration.
 */
get_header();

/* =====================================================================
   CONTENT  (edit here)
   ===================================================================== */

$profile = [
  'books_year' => 50,          // "50+ this year"
  'goal'       => 60,          // SAMPLE yearly goal — change to your real target
  'minutes'    => 30,          // daily reading minutes
  'genre'      => 'Philosophy',
  'subtitle'   => 'Philosophy, psychology and a good novel to unwind — a daily habit of learning by reading.',
];

// Optional links. Leave '' to hide a button.
$links = [
  'Goodreads' => '',
  'Blog'      => '',
];

// Optional hero photo. If this file does not exist, a template illustration is shown.
$hero_img = 'frankread.jpg';

// Bookshelf. status: reading | finished | next   ·  badge optional  ·  rating 0 = hidden
// The first five books come from your original page. The last two are SAMPLES — replace them.
$books = [
  ['title' => 'The Daily Stoic',  'author' => 'Ryan Holiday',     'status' => 'finished', 'genre' => 'Philosophy', 'rating' => 0, 'badge' => 'Best of the year',
   'note' => 'A daily dose of wisdom that sets the tone for my whole day.'],
  ['title' => 'Clean Code',       'author' => 'Robert C. Martin', 'status' => 'finished', 'genre' => 'Technology', 'rating' => 0, 'badge' => '',
   'note' => 'About building systems that last — a must-read for developers.'],
  ['title' => 'Meditations',      'author' => 'Marcus Aurelius',  'status' => 'finished', 'genre' => 'Philosophy', 'rating' => 0, 'badge' => '',
   'note' => 'Stoic philosophy that keeps me grounded in stressful times.'],
  ['title' => 'Atomic Habits',    'author' => 'James Clear',      'status' => 'finished', 'genre' => 'Self-help',  'rating' => 0, 'badge' => '',
   'note' => 'Changed how I see small daily improvements and how they compound.'],
  ['title' => 'The Alchemist',    'author' => 'Paulo Coelho',     'status' => 'finished', 'genre' => 'Fiction',    'rating' => 0, 'badge' => '',
   'note' => 'The first book that showed me the power of pursuing a personal legend.'],
  ['title' => 'Man\'s Search for Meaning', 'author' => 'Viktor E. Frankl', 'status' => 'reading', 'genre' => 'Psychology', 'rating' => 0, 'badge' => '',
   'note' => 'Currently reading. (Sample entry — replace with your real book.)'],
  ['title' => 'Thinking, Fast and Slow', 'author' => 'Daniel Kahneman', 'status' => 'next', 'genre' => 'Psychology', 'rating' => 0, 'badge' => '',
   'note' => 'Up next. (Sample entry — replace with your real book.)'],
];
$status_labels = ['all' => 'All', 'reading' => 'Reading now', 'finished' => 'Finished', 'next' => 'Up next'];

// Timeline: books that changed me
$timeline = [
  ['year' => '2018', 'title' => 'The Alchemist', 'by' => 'Paulo Coelho',
   'text' => 'The first book that made me realize the power of pursuing your personal legend.'],
  ['year' => '2020', 'title' => 'Atomic Habits', 'by' => 'James Clear',
   'text' => 'Changed the way I look at small, daily improvements and how they compound over time.'],
  ['year' => '2022', 'title' => 'Meditations', 'by' => 'Marcus Aurelius',
   'text' => 'Stoic philosophy that keeps me grounded during stressful times and chaotic projects.'],
  ['year' => '2024', 'title' => 'Clean Code', 'by' => 'Robert C. Martin',
   'text' => 'Not just for coding, but for building systems that last. A must-read for developers.'],
];

// Books finished per month this year (SAMPLE — replace with your real numbers)
$monthly = ['Jan' => 4, 'Feb' => 4, 'Mar' => 5, 'Apr' => 4, 'May' => 4, 'Jun' => 5, 'Jul' => 4, 'Aug' => 4, 'Sep' => 4, 'Oct' => 4, 'Nov' => 4, 'Dec' => 4];

// Genre mix in % (SAMPLE — replace with your real split)
$genres = ['Philosophy' => 35, 'Psychology' => 25, 'Fiction' => 20, 'Self-help' => 12, 'History' => 8];

// Passages worth keeping (public-domain sources used; add your own favorites)
$passages = [
  ['text' => 'We suffer more often in imagination than in reality.', 'src' => 'Seneca, Letters to Lucilius'],
  ['text' => 'Very little is needed to make a happy life; it is all within yourself, in your way of thinking.', 'src' => 'Marcus Aurelius, Meditations'],
  ['text' => 'A reader lives a thousand lives before he dies. The man who never reads lives only one.', 'src' => 'George R. R. Martin, A Dance with Dragons'],
];

$faqs = [
  ['q' => 'How do you find time to read?',
   'a' => 'I treat it like a priority. Instead of scrolling through social media before bed, I pick up a book. Even 15–20 minutes a day adds up to dozens of books a year.'],
  ['q' => 'Physical books or e-readers?',
   'a' => 'Physical books, all the way. There is a tactile satisfaction in turning pages, underlining passages and watching the book physically progress. It also saves my eyes from screen fatigue.'],
  ['q' => 'What is the best book you have read this year?',
   'a' => 'Probably “The Daily Stoic” by Ryan Holiday. It is a daily devotional that gives me one small piece of wisdom to think about every morning, and it sets the tone for my whole day.'],
  ['q' => 'Do you take notes while reading?',
   'a' => 'Yes. I underline key passages and write short notes in the margins, then revisit them later. It is the best way I have found to absorb and actually apply what I read.'],
];

/* =====================================================================
   HELPERS
   ===================================================================== */

if ( ! function_exists('fr_hero_media') ) {
  /** Hero picture: your photo if uploaded, otherwise a built-in template illustration. */
  function fr_hero_media( $file ) {
    $path = get_template_directory() . '/assets/images/' . $file;
    if ( $file && file_exists( $path ) ) {
      return '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/' . $file ) . '" alt="Frank reading a book" loading="eager" decoding="async">';
    }
    return '<svg viewBox="0 0 640 400" role="img" aria-label="Illustration of a bookshelf and an open book" preserveAspectRatio="xMidYMid slice">
      <rect width="640" height="400" fill="#ece9e1"/>
      <rect x="0" y="292" width="640" height="108" fill="#dedacd"/>
      <rect x="0" y="288" width="640" height="6" fill="#c9c3b2"/>
      <circle cx="520" cy="96" r="54" fill="#f6f3ea"/>
      <circle cx="520" cy="96" r="54" fill="none" stroke="#d8d2c1" stroke-width="2"/>
      <g>
        <rect x="70"  y="128" width="34" height="160" rx="3" fill="#23302b"/>
        <rect x="108" y="150" width="30" height="138" rx="3" fill="#8b7448"/>
        <rect x="142" y="118" width="38" height="170" rx="3" fill="#28323f"/>
        <rect x="184" y="160" width="28" height="128" rx="3" fill="#4a2b2f"/>
        <rect x="216" y="138" width="34" height="150" rx="3" fill="#2f2f2c"/>
        <rect x="254" y="170" width="30" height="118" rx="3" fill="#b39a6a"/>
        <g transform="rotate(14 330 288)"><rect x="312" y="150" width="32" height="138" rx="3" fill="#4a3d27"/></g>
      </g>
      <g stroke="#f1ece0" stroke-width="2" opacity=".55">
        <line x1="76" y1="150" x2="98" y2="150"/><line x1="148" y1="140" x2="174" y2="140"/><line x1="222" y1="160" x2="244" y2="160"/>
      </g>
      <g>
        <path d="M388 330 C 430 312, 470 312, 512 330 L 512 356 C 470 338, 430 338, 388 356 Z" fill="#fbfaf5" stroke="#c9c3b2" stroke-width="2"/>
        <path d="M512 330 C 554 312, 594 312, 636 330 L 636 356 C 594 338, 554 338, 512 356 Z" fill="#f4f1e8" stroke="#c9c3b2" stroke-width="2"/>
        <g stroke="#cfc8b6" stroke-width="2" stroke-linecap="round">
          <path d="M404 334 C 430 324, 470 324, 498 334"/><path d="M404 342 C 430 332, 470 332, 498 342"/>
          <path d="M526 334 C 554 324, 594 324, 620 334"/><path d="M526 342 C 554 332, 594 332, 620 342"/>
        </g>
      </g>
    </svg>';
  }
}
if ( ! function_exists('fr_cover') ) {
  /** Generated book cover (no image upload needed). */
  function fr_cover( $b, $i ) {
    return '<div class="cover cv' . ( $i % 5 ) . '" role="img" aria-label="' . esc_attr( $b['title'] . ' by ' . $b['author'] ) . '"><span class="ct-title">' . esc_html( $b['title'] ) . '</span><span class="ct-author">' . esc_html( $b['author'] ) . '</span></div>';
  }
}

// Dynamic text from the WordPress page editor
$raw   = get_the_content();
$paras = array_values( array_filter( array_map( function( $p ) {
  return trim( strip_tags( $p, '<em><strong><i><b><a><br>' ) );
}, explode( '</p>', $raw ) ), function( $p ) { return $p !== ''; } ) );
$quote  = isset( $paras[0] ) ? $paras[0] : '';
$escape = array_slice( $paras, 1, 2 );

$goal_pct = $profile['goal'] > 0 ? min( 1, $profile['books_year'] / $profile['goal'] ) : 0;
$mmax = max( 1, max( $monthly ) );
?>

<style>
html, body { overflow-x: clip; max-width: 100vw; scroll-behavior: smooth; }
@supports not (overflow: clip) { html, body { overflow-x: hidden; } }

/* ===== HOBBY: READING — Professional Edition ===== */
.hobby-reading {
  --bg:#f7f7f5; --surface:#ffffff; --ink:#20231f; --ink-2:#555d56; --muted:#70766f; --muted-2:#929890;
  --line:rgba(32,35,31,.12); --line-soft:rgba(32,35,31,.07);
  --accent:#8b7448; --accent-2:#b39a6a; --accent-soft:rgba(139,116,72,.10);
  --serif:'Fraunces',Georgia,serif; --sans:'Inter',system-ui,sans-serif;
  --ease:cubic-bezier(.22,.8,.2,1);
  --gutter:clamp(24px,6vw,96px);
  --shadow:0 1px 2px rgba(25,30,25,.04), 0 8px 28px rgba(25,30,25,.055);

  background: var(--bg); color: var(--ink); font-family: var(--sans);
  min-height: 100vh; position: relative; -webkit-font-smoothing: antialiased;
}
.hobby-reading *:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; border-radius: 6px; }
.hobby-reading .container { max-width: 1180px; margin: 0 auto; padding: 0 var(--gutter); }
.hobby-reading section[id] { scroll-margin-top: 90px; }
.sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }

/* Reading Progress */
.read-progress { position: fixed; top: 0; left: 0; height: 3px; width: 0%; background: var(--ink); z-index: 9999; transition: width .1s ease-out; }

/* Back Button */
.back-link { display: inline-flex; align-items: center; gap: 10px; margin-top: 64px; font-size: .78rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-2); text-decoration: none; padding: 11px 18px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface); transition: all .3s var(--ease); }
.back-link::before { content: "←"; transition: transform .3s var(--ease); }
.back-link:hover { color: var(--accent); border-color: var(--accent); }
.back-link:hover::before { transform: translateX(-3px); }

/* ===== HERO ===== */
.hero { display: grid; grid-template-columns: 1.1fr .9fr; gap: clamp(32px, 6vw, 80px); align-items: center; padding: 56px 0 72px; }
.eyebrow { display: inline-flex; align-items: center; gap: 10px; margin: 0 0 20px; font-size: .72rem; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; color: var(--accent); }
.eyebrow::before { content: ""; width: 28px; height: 1px; background: var(--accent); }
.hero h1 { font-family: var(--serif); font-weight: 500; font-size: clamp(2.6rem, 6vw, 4.4rem); line-height: 1.06; letter-spacing: -.03em; margin: 0 0 20px; }
.hero h1 em, .section-title em { font-style: italic; color: var(--accent); }
.hero-sub { margin: 0 0 36px; max-width: 520px; font-size: 1.05rem; line-height: 1.75; color: var(--ink-2); }
.metrics { display: grid; grid-template-columns: repeat(3, auto); justify-content: start; gap: 0; border-top: 1px solid var(--line); padding-top: 24px; }
.metric { padding-right: 28px; margin-right: 28px; border-right: 1px solid var(--line); }
.metric:last-child { border-right: 0; margin-right: 0; padding-right: 0; }
.metric b { display: block; font-family: var(--serif); font-weight: 500; font-size: 1.6rem; letter-spacing: -.02em; line-height: 1.1; }
.metric span { display: block; margin-top: 6px; font-size: .74rem; font-weight: 500; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
.hero-media { border-radius: 18px; overflow: hidden; background: #ece9e1; box-shadow: var(--shadow); border: 1px solid var(--line-soft); aspect-ratio: 8/6; }
.hero-media img, .hero-media svg { width: 100%; height: 100%; object-fit: cover; display: block; }

/* Quote */
.pull-quote { margin: 0 auto 96px; max-width: 820px; padding: 8px 0 8px 28px; border-left: 3px solid var(--accent); font-family: var(--serif); font-style: italic; font-weight: 400; font-size: clamp(1.25rem, 2.4vw, 1.7rem); line-height: 1.55; color: var(--ink); }
.pull-quote em { color: var(--accent); }

/* ===== SECTIONS ===== */
.block { margin-bottom: 96px; }
.section-head { max-width: 640px; margin: 0 0 36px; }
.section-title { font-family: var(--serif); font-weight: 500; font-size: clamp(1.8rem, 3.4vw, 2.5rem); letter-spacing: -.02em; line-height: 1.15; margin: 0 0 12px; }
.section-lead { margin: 0; font-size: 1rem; line-height: 1.75; color: var(--ink-2); }

/* Why I read */
.pillars { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.pillar { padding: 32px 28px; border-radius: 16px; background: var(--surface); border: 1px solid var(--line-soft); box-shadow: var(--shadow); }
.pillar .num { display: block; font-family: var(--serif); font-size: .95rem; color: var(--accent); margin-bottom: 14px; letter-spacing: .08em; }
.pillar h3 { font-family: var(--serif); font-weight: 500; font-size: 1.5rem; margin: 0 0 14px; letter-spacing: -.01em; }
.pillar h3 em { font-style: italic; color: var(--accent); }
.pillar-body { font-size: .95rem; line-height: 1.8; color: var(--ink-2); }
.pillar-body p { margin: 0 0 14px; } .pillar-body p:last-child { margin: 0; }

/* Buttons */
.btn { appearance: none; cursor: pointer; font: 600 .82rem var(--sans); letter-spacing: .03em; padding: 12px 20px; border-radius: 10px; color: var(--ink); background: var(--surface); border: 1px solid var(--line); transition: all .25s var(--ease); text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
.btn:hover:not(:disabled) { border-color: var(--accent); color: var(--accent); }
.btn:disabled { opacity: .45; cursor: default; }
.btn.primary { background: var(--ink); color: #fff; border-color: var(--ink); }
.btn.primary:hover:not(:disabled) { background: #394139; border-color: #394139; color: #fff; }

/* ===== BOOKSHELF ===== */
.library-tools { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 28px; }
.filters { display: flex; flex-wrap: wrap; gap: 8px; }
.filters button { appearance: none; cursor: pointer; font: 500 .85rem var(--sans); padding: 9px 16px; border-radius: 999px; color: var(--ink-2); background: var(--surface); border: 1px solid var(--line); transition: all .25s; }
.filters button:hover { border-color: var(--accent); color: var(--accent); }
.filters button[aria-pressed="true"] { background: var(--ink); border-color: var(--ink); color: #fff; }
.search-wrap { display: flex; align-items: center; gap: 14px; }
.library-search input { width: 260px; max-width: 100%; padding: 11px 16px; border: 1px solid var(--line); border-radius: 10px; background: var(--surface); color: var(--ink); font: .9rem var(--sans); }
.library-count { margin: 0; color: var(--muted); font-size: .85rem; white-space: nowrap; }
.shelf { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
.book { display: flex; flex-direction: column; padding: 22px 20px 24px; border-radius: 16px; background: var(--surface); border: 1px solid var(--line-soft); box-shadow: var(--shadow); transition: transform .3s var(--ease), box-shadow .3s; }
.book:hover { transform: translateY(-3px); }
.book[hidden] { display: none !important; }
.cover { position: relative; aspect-ratio: 2/3; width: 70%; margin: 0 auto 20px; border-radius: 4px 8px 8px 4px; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; padding: 20px 14px 16px 22px; color: #f1ece0; box-shadow: 0 10px 22px rgba(20,18,14,.16); background-image: repeating-linear-gradient(135deg, rgba(255,255,255,.035) 0 2px, transparent 2px 12px); }
.cover::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 8px; background: linear-gradient(90deg, rgba(0,0,0,.28), rgba(255,255,255,.14) 70%, transparent); }
.cover::after { content: ""; position: absolute; left: 22px; right: 14px; top: 12px; height: 2px; background: rgba(241,236,224,.5); }
.cv0 { background-color: #23302b; } .cv1 { background-color: #28323f; } .cv2 { background-color: #4a2b2f; } .cv3 { background-color: #2f2f2c; } .cv4 { background-color: #4a3d27; }
.ct-title { margin-top: 12px; font-family: var(--serif); font-weight: 500; font-size: clamp(.95rem, 1.5vw, 1.2rem); line-height: 1.25; letter-spacing: -.01em; }
.ct-author { font-size: .6rem; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: rgba(241,236,224,.75); border-top: 1px solid rgba(241,236,224,.3); padding-top: 10px; }
.book h4 { font-family: var(--serif); font-weight: 500; font-size: 1.1rem; margin: 0 0 2px; line-height: 1.3; }
.book .by { font-size: .82rem; color: var(--muted); margin-bottom: 12px; }
.meta { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
.tag { font-size: .66rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; padding: 5px 10px; border-radius: 999px; background: var(--accent-soft); color: var(--accent); }
.tag.status-reading { background: var(--accent); color: #fff; }
.tag.badge { background: var(--ink); color: #fff; }
.book p { margin: 0; font-size: .86rem; line-height: 1.65; color: var(--ink-2); }
.stars { color: var(--accent); letter-spacing: 2px; font-size: .9rem; margin-bottom: 8px; }

/* ===== TIMELINE (vertical) ===== */
.tl { position: relative; max-width: 760px; margin-left: 6px; border-left: 1px solid var(--line); }
.tl-item { position: relative; display: grid; grid-template-columns: 96px 1fr; gap: 12px; padding: 0 0 40px 36px; }
.tl-item:last-child { padding-bottom: 0; }
.tl-item::before { content: ""; position: absolute; left: -6px; top: 10px; width: 11px; height: 11px; border-radius: 50%; background: var(--bg); border: 2px solid var(--accent); }
.tl-year { font-family: var(--serif); font-size: 1.6rem; font-weight: 500; color: var(--accent); line-height: 1.2; }
.tl-item h3 { font-family: var(--serif); font-weight: 500; font-size: 1.3rem; margin: 2px 0 2px; }
.tl-by { display: block; font-size: .82rem; color: var(--muted); margin-bottom: 10px; }
.tl-item p { margin: 0; font-size: .95rem; line-height: 1.75; color: var(--ink-2); max-width: 560px; }

/* ===== PROGRESS ===== */
.progress-grid { display: grid; grid-template-columns: 1fr 1.3fr; gap: 20px; }
.panel { padding: clamp(26px, 4vw, 36px); border-radius: 16px; background: var(--surface); border: 1px solid var(--line-soft); box-shadow: var(--shadow); }
.panel h3 { font-family: var(--serif); font-weight: 500; font-size: 1.35rem; margin: 0 0 6px; letter-spacing: -.01em; }
.panel .sub { margin: 0 0 24px; font-size: .85rem; color: var(--muted); }
.goal-ring { position: relative; width: 180px; margin: 0 auto 28px; }
.goal-ring svg { width: 100%; height: auto; display: block; transform: rotate(-90deg); }
.goal-ring circle { fill: none; stroke-width: 12; }
.goal-ring .trk { stroke: var(--accent-soft); }
.goal-ring .prg { stroke: var(--accent); stroke-linecap: round; stroke-dasharray: 565.49; stroke-dashoffset: 565.49; transition: stroke-dashoffset 1.8s var(--ease); }
.goal-center { position: absolute; inset: 0; display: grid; place-content: center; text-align: center; }
.goal-center b { font-family: var(--serif); font-weight: 500; font-size: 2.6rem; line-height: 1; letter-spacing: -.03em; }
.goal-center span { font-size: .7rem; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; color: var(--muted); margin-top: 6px; }
.panel h3.mini { font-size: 1.05rem; margin-bottom: 16px; }
.skill { margin-bottom: 16px; } .skill:last-child { margin-bottom: 0; }
.skill-top { display: flex; justify-content: space-between; font-size: .88rem; margin-bottom: 8px; color: var(--ink-2); }
.skill-top b { font-weight: 600; color: var(--ink); }
.bar { height: 6px; border-radius: 99px; background: var(--accent-soft); overflow: hidden; }
.bar i { display: block; height: 100%; width: 0; border-radius: inherit; background: var(--accent); transition: width 1.2s var(--ease); }
.mbars { display: grid; grid-template-columns: repeat(12, 1fr); gap: 8px; align-items: end; height: 240px; }
.mcol { display: flex; flex-direction: column; justify-content: flex-end; align-items: center; height: 100%; gap: 8px; }
.mcol .v { font-size: .74rem; color: var(--muted); font-variant-numeric: tabular-nums; }
.mcol .col { width: 100%; max-width: 26px; height: 0; border-radius: 6px 6px 2px 2px; background: var(--accent); opacity: .85; transition: height 1.1s var(--ease); }
.mcol:hover .col { opacity: 1; }
.mcol .m { font-size: .68rem; color: var(--muted); letter-spacing: .04em; }
.chart-wrap { height: 100%; display: flex; flex-direction: column; }
.chart-wrap .mbars { flex: 1; }

/* ===== PASSAGES ===== */
.passage { position: relative; max-width: 820px; padding: clamp(36px, 5vw, 60px) clamp(28px, 5vw, 64px); border-radius: 18px; background: var(--surface); border: 1px solid var(--line-soft); box-shadow: var(--shadow); overflow: hidden; }
.passage::before { content: "“"; position: absolute; top: -24px; left: 22px; font-family: var(--serif); font-size: 9rem; line-height: 1; color: var(--accent); opacity: .14; pointer-events: none; }
.passage blockquote { position: relative; margin: 0; font-family: var(--serif); font-style: italic; font-weight: 400; font-size: clamp(1.3rem, 2.6vw, 1.8rem); line-height: 1.5; letter-spacing: -.01em; min-height: 5.5em; transition: opacity .3s; }
.passage cite { display: block; margin-top: 20px; font-style: normal; font-size: .76rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; color: var(--accent); transition: opacity .3s; }
.passage.fade blockquote, .passage.fade cite { opacity: 0; }
.passage-ctrl { display: flex; align-items: center; gap: 12px; margin-top: 28px; flex-wrap: wrap; }
.dots { display: flex; gap: 8px; margin: 0 6px; }
.dots button { appearance: none; width: 9px; height: 9px; padding: 0; border-radius: 50%; border: 0; background: var(--line); cursor: pointer; transition: all .3s; }
.dots button[aria-current="true"] { background: var(--accent); width: 24px; border-radius: 99px; }

/* ===== READING TIMER ===== */
.rtimer { display: grid; grid-template-columns: minmax(0, 280px) 1fr; gap: clamp(28px, 5vw, 64px); align-items: center; padding: clamp(28px, 4vw, 44px); border-radius: 18px; background: var(--surface); border: 1px solid var(--line-soft); box-shadow: var(--shadow); }
.ring-wrap { position: relative; max-width: 260px; margin: 0 auto; width: 100%; }
.ring { width: 100%; height: auto; display: block; transform: rotate(-90deg); }
.ring circle { fill: none; stroke-width: 9; }
.ring .trk { stroke: var(--accent-soft); }
.ring .prg { stroke: var(--accent); stroke-linecap: round; stroke-dasharray: 565.49; stroke-dashoffset: 565.49; transition: stroke-dashoffset 1s linear; }
.ring-center { position: absolute; inset: 0; display: grid; place-content: center; text-align: center; }
.ring-time { font-family: var(--serif); font-weight: 500; font-size: clamp(2.4rem, 7vw, 3.2rem); letter-spacing: -.03em; line-height: 1; font-variant-numeric: tabular-nums; }
.ring-phase { margin-top: 10px; font-size: .72rem; font-weight: 600; letter-spacing: .18em; text-transform: uppercase; color: var(--accent); }
.rt-panel h3 { font-family: var(--serif); font-weight: 500; font-size: 1.6rem; margin: 0 0 8px; letter-spacing: -.01em; }
.rt-panel > p { margin: 0 0 22px; line-height: 1.7; color: var(--ink-2); font-size: .95rem; }
.presets { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
.presets button { appearance: none; cursor: pointer; font: 500 .85rem var(--sans); padding: 9px 16px; border-radius: 10px; color: var(--ink-2); background: var(--surface); border: 1px solid var(--line); transition: all .25s; }
.presets button:hover { border-color: var(--accent); color: var(--accent); }
.presets button[aria-pressed="true"] { background: var(--ink); border-color: var(--ink); color: #fff; }
.rt-ctrl { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
.sound { display: inline-flex; align-items: center; gap: 8px; margin-left: auto; font-size: .82rem; color: var(--ink-2); cursor: pointer; }
.sound input { accent-color: var(--accent); width: 16px; height: 16px; }
.rt-msg { margin-top: 18px; min-height: 1.5em; font-size: .9rem; color: var(--accent); font-weight: 500; }

/* ===== FAQ ===== */
.faq-section { max-width: 800px; }
details.faq { border-radius: 14px; background: var(--surface); border: 1px solid var(--line-soft); margin-bottom: 12px; overflow: hidden; }
details.faq[open] { box-shadow: var(--shadow); }
details.faq summary { padding: 20px 26px; cursor: pointer; font-family: var(--serif); font-size: 1.1rem; font-weight: 500; color: var(--ink); display: flex; justify-content: space-between; align-items: center; gap: 16px; list-style: none; }
details.faq summary::-webkit-details-marker { display: none; }
details.faq summary::after { content: "+"; font-family: var(--sans); font-size: 1.4rem; font-weight: 300; color: var(--accent); transition: transform .3s var(--ease); flex: none; }
details.faq[open] summary::after { transform: rotate(45deg); }
.faq-body { padding: 0 26px 24px; font-size: .95rem; line-height: 1.8; color: var(--ink-2); }
.faq-body p { margin: 0; }

/* ===== CTA ===== */
.cta { padding: clamp(40px, 6vw, 64px) clamp(24px, 5vw, 56px); border-radius: 18px; background: var(--ink); color: #fff; display: flex; align-items: center; justify-content: space-between; gap: 28px; flex-wrap: wrap; }
.cta h2 { font-family: var(--serif); font-weight: 500; font-size: clamp(1.6rem, 3vw, 2.2rem); margin: 0 0 8px; letter-spacing: -.02em; }
.cta h2 em { font-style: italic; color: var(--accent-2); }
.cta p { margin: 0; max-width: 480px; line-height: 1.7; color: rgba(255,255,255,.72); }
.cta-row { display: flex; gap: 12px; flex-wrap: wrap; }
.cta .btn { background: transparent; color: #fff; border-color: rgba(255,255,255,.35); }
.cta .btn:hover { border-color: #fff; color: #fff; }
.cta .btn.primary { background: #fff; color: var(--ink); border-color: #fff; }
.cta .btn.primary:hover { background: var(--bg); color: var(--ink); }
.page-end { padding-bottom: 140px; }

/* ===== FLOATING NAV ===== */
.dock { position: fixed; left: 50%; bottom: 20px; transform: translateX(-50%) translateY(100px); z-index: 900; display: flex; gap: 2px; padding: 5px; max-width: calc(100vw - 24px); overflow-x: auto; border-radius: 999px; background: rgba(255,255,255,.96); border: 1px solid var(--line); box-shadow: 0 8px 30px rgba(20,25,20,.12); opacity: 0; transition: transform .45s var(--ease), opacity .45s; scrollbar-width: none; }
.dock::-webkit-scrollbar { display: none; }
.dock.show { transform: translateX(-50%); opacity: 1; }
.dock a { flex: none; padding: 9px 15px; border-radius: 999px; font-size: .78rem; font-weight: 500; color: var(--ink-2); text-decoration: none; transition: all .25s; }
.dock a:hover { color: var(--accent); }
.dock a.active { background: var(--ink); color: #fff; }

/* Reveal */
.reveal { opacity: 0; transform: translateY(14px); transition: opacity .55s ease, transform .55s ease; }
.reveal.in { opacity: 1; transform: none; }

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
  .shelf { grid-template-columns: repeat(2, 1fr); }
  .pillars { grid-template-columns: 1fr; }
  .progress-grid { grid-template-columns: 1fr; }
  .rtimer { grid-template-columns: 1fr; }
}
@media (max-width: 860px) {
  .hero { grid-template-columns: 1fr; padding-top: 40px; }
  .hero-media { order: -1; }
}
@media (max-width: 768px) {
  .back-link { margin-top: 28px; }
  .block { margin-bottom: 64px; }
  .shelf { grid-template-columns: 1fr; }
  .cover { width: 52%; }
  .metrics { grid-template-columns: repeat(3, auto); }
  .metric { padding-right: 16px; margin-right: 16px; }
  .metric b { font-size: 1.3rem; }
  .tl-item { grid-template-columns: 1fr; gap: 2px; padding-left: 26px; }
  .mbars { gap: 4px; height: 200px; }
  .library-search input { width: 100%; }
  .search-wrap { width: 100%; justify-content: space-between; }
  .library-search { flex: 1; }
  .sound { margin-left: 0; }
  .cta { flex-direction: column; align-items: flex-start; }
}
@media (prefers-reduced-motion: reduce) {
  .hobby-reading *, .hobby-reading *::before, .hobby-reading *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
  .reveal { opacity: 1; transform: none; }
}
</style>

<!-- Reading Progress Bar -->
<div class="read-progress" id="readProgress" role="presentation"></div>

<main class="hobby-reading">
  <div class="container">
    <a href="<?php echo esc_url( home_url('/friends/frank/') ); ?>" class="back-link">Back to Frank</a>

    <!-- HERO -->
    <section class="hero">
      <div>
        <p class="eyebrow">Hobby · Reading</p>
        <h1>Reading <em>&amp; Learning.</em></h1>
        <p class="hero-sub"><?php echo esc_html( $profile['subtitle'] ); ?></p>
        <div class="metrics">
          <div class="metric"><b><?php echo (int) $profile['books_year']; ?>+</b><span>Books this year</span></div>
          <div class="metric"><b><?php echo (int) $profile['minutes']; ?> min</b><span>Daily habit</span></div>
          <div class="metric"><b><?php echo esc_html( $profile['genre'] ); ?></b><span>Favorite genre</span></div>
        </div>
      </div>
      <div class="hero-media"><?php echo fr_hero_media( $hero_img ); ?></div>
    </section>

    <!-- QUOTE (first paragraph of the page editor, with fallback) -->
    <blockquote class="pull-quote reveal">
      <?php if ( $quote !== '' ) : ?>
        <?php echo wp_kses( $quote, [ 'em' => [], 'strong' => [], 'i' => [], 'b' => [], 'br' => [] ] ); ?>
      <?php else : ?>
        “A reader lives a thousand lives before he dies. <em>The man who never reads lives only one.</em>”
      <?php endif; ?>
    </blockquote>

    <!-- WHY I READ -->
    <section class="block" id="approach">
      <div class="section-head reveal">
        <h2 class="section-title">Why I <em>read.</em></h2>
        <p class="section-lead">Three ideas behind my reading life, from what I choose to how I make it stick.</p>
      </div>
      <div class="pillars">
        <article class="pillar reveal">
          <span class="num">01</span>
          <h3>The <em>Escape.</em></h3>
          <div class="pillar-body">
            <?php if ( $escape ) : foreach ( $escape as $p ) : ?>
              <p><?php echo wp_kses( $p, [ 'em' => [], 'strong' => [], 'i' => [], 'b' => [], 'a' => [ 'href' => [] ], 'br' => [] ] ); ?></p>
            <?php endforeach; else : ?>
              <p>Reading is my quiet escape and my greatest teacher. From fiction to technical books, every page is a doorway to something new.</p>
              <p>It lets me step outside my own perspective and see the world through someone else’s eyes.</p>
            <?php endif; ?>
          </div>
        </article>
        <article class="pillar reveal">
          <span class="num">02</span>
          <h3>The <em>Focus.</em></h3>
          <div class="pillar-body">
            <p>I lean towards <strong>philosophy</strong> and psychology: books that challenge how I think and how I see reality.</p>
            <p>I also enjoy a good novel to unwind. It is a balance between expanding the mind and letting it wander.</p>
          </div>
        </article>
        <article class="pillar reveal">
          <span class="num">03</span>
          <h3>The <em>Habit.</em></h3>
          <div class="pillar-body">
            <p>I aim for at least <?php echo (int) $profile['minutes']; ?> minutes of reading every day, usually before sleep with a warm cup of tea.</p>
            <p>It is not about how fast you read, but how deeply you absorb and apply what you have learned.</p>
          </div>
        </article>
      </div>
    </section>

    <!-- BOOKSHELF -->
    <section class="block" id="shelf">
      <div class="section-head reveal">
        <h2 class="section-title">The <em>bookshelf.</em></h2>
        <p class="section-lead">What I have finished, what I am reading now, and what is waiting on the nightstand.</p>
      </div>
      <div class="library-tools reveal">
        <div class="filters" role="group" aria-label="Filter books by status">
          <?php foreach ( $status_labels as $key => $label ) : ?>
            <button type="button" data-filter="<?php echo esc_attr( $key ); ?>" aria-pressed="<?php echo $key === 'all' ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
          <?php endforeach; ?>
        </div>
        <div class="search-wrap">
          <label class="library-search">
            <span class="sr-only">Search books by title, author or genre</span>
            <input type="search" id="bookSearch" placeholder="Search title, author, genre" autocomplete="off">
          </label>
          <p class="library-count" id="bookCount" aria-live="polite"><?php echo count( $books ); ?> books</p>
        </div>
      </div>
      <div class="shelf reveal">
        <?php foreach ( $books as $i => $b ) : ?>
          <article class="book" data-status="<?php echo esc_attr( $b['status'] ); ?>">
            <?php echo fr_cover( $b, $i ); ?>
            <h4><?php echo esc_html( $b['title'] ); ?></h4>
            <div class="by"><?php echo esc_html( $b['author'] ); ?></div>
            <div class="meta">
              <span class="tag"><?php echo esc_html( $b['genre'] ); ?></span>
              <?php if ( $b['status'] === 'reading' ) : ?><span class="tag status-reading">Reading now</span>
              <?php elseif ( $b['status'] === 'next' ) : ?><span class="tag">Up next</span><?php endif; ?>
              <?php if ( ! empty( $b['badge'] ) ) : ?><span class="tag badge"><?php echo esc_html( $b['badge'] ); ?></span><?php endif; ?>
            </div>
            <?php if ( ! empty( $b['rating'] ) ) : ?>
              <div class="stars" aria-label="<?php echo (int) $b['rating']; ?> out of 5"><?php echo str_repeat( '★', (int) $b['rating'] ) . str_repeat( '☆', 5 - (int) $b['rating'] ); ?></div>
            <?php endif; ?>
            <p><?php echo esc_html( $b['note'] ); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- JOURNEY -->
    <section class="block" id="journey">
      <div class="section-head reveal">
        <h2 class="section-title">Books that <em>changed me.</em></h2>
        <p class="section-lead">Four books, four years, four shifts in how I think.</p>
      </div>
      <div class="tl reveal">
        <?php foreach ( $timeline as $t ) : ?>
          <article class="tl-item">
            <div class="tl-year"><?php echo esc_html( $t['year'] ); ?></div>
            <div>
              <h3><?php echo esc_html( $t['title'] ); ?></h3>
              <span class="tl-by"><?php echo esc_html( $t['by'] ); ?></span>
              <p><?php echo esc_html( $t['text'] ); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- PROGRESS -->
    <section class="block" id="progress">
      <div class="section-head reveal">
        <h2 class="section-title">Reading <em>progress.</em></h2>
        <p class="section-lead">Where I stand on this year’s goal, and how the books are spread across the months.</p>
      </div>
      <div class="progress-grid">
        <div class="panel reveal">
          <h3>Yearly goal</h3>
          <p class="sub"><?php echo (int) $profile['books_year']; ?> of <?php echo (int) $profile['goal']; ?> books</p>
          <div class="goal-ring">
            <svg viewBox="0 0 200 200" role="img" aria-label="<?php echo (int) round( $goal_pct * 100 ); ?> percent of yearly reading goal">
              <circle class="trk" cx="100" cy="100" r="90"/>
              <circle class="prg" cx="100" cy="100" r="90" data-pct="<?php echo esc_attr( $goal_pct ); ?>"/>
            </svg>
            <div class="goal-center"><b><span data-count="<?php echo (int) round( $goal_pct * 100 ); ?>">0</span>%</b><span>of goal</span></div>
          </div>
          <h3 class="mini">Genre mix</h3>
          <?php foreach ( $genres as $name => $pct ) : ?>
            <div class="skill">
              <div class="skill-top"><span><?php echo esc_html( $name ); ?></span><b><?php echo (int) $pct; ?>%</b></div>
              <div class="bar"><i data-w="<?php echo (int) $pct; ?>"></i></div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="panel reveal">
          <div class="chart-wrap">
            <h3>Books per month</h3>
            <p class="sub">Finished this year</p>
            <div class="mbars" role="img" aria-label="Books finished per month">
              <?php foreach ( $monthly as $m => $v ) : ?>
                <div class="mcol"><span class="v"><?php echo (int) $v; ?></span><div class="col" data-h="<?php echo round( $v / $mmax * 100 ); ?>" title="<?php echo esc_attr( $m . ': ' . $v . ' books' ); ?>"></div><span class="m"><?php echo esc_html( $m ); ?></span></div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- PASSAGES -->
    <section class="block" id="passages">
      <div class="section-head reveal">
        <h2 class="section-title">Passages worth <em>keeping.</em></h2>
        <p class="section-lead">Lines I return to when I need perspective.</p>
      </div>
      <div class="passage reveal" id="passage">
        <blockquote id="pText" aria-live="polite"></blockquote>
        <cite id="pSrc"></cite>
        <div class="passage-ctrl">
          <button class="btn" id="pPrev" type="button" aria-label="Previous passage">←</button>
          <div class="dots" id="pDots"></div>
          <button class="btn" id="pNext" type="button" aria-label="Next passage">→</button>
          <button class="btn" id="pCopy" type="button">Copy</button>
        </div>
      </div>
    </section>

    <!-- READING TIMER -->
    <section class="block" id="timer">
      <div class="section-head reveal">
        <h2 class="section-title">The <?php echo (int) $profile['minutes']; ?>-minute <em>challenge.</em></h2>
        <p class="section-lead">The timer I use to protect my daily reading time. Phone away, book open, until the chime.</p>
      </div>
      <div class="rtimer reveal" id="rtBox">
        <div class="ring-wrap">
          <svg class="ring" viewBox="0 0 200 200" aria-hidden="true">
            <circle class="trk" cx="100" cy="100" r="90"/>
            <circle class="prg" id="rtRing" cx="100" cy="100" r="90"/>
          </svg>
          <div class="ring-center">
            <div class="ring-time" id="rtTime"><?php echo str_pad( (int) $profile['minutes'], 2, '0', STR_PAD_LEFT ); ?>:00</div>
            <div class="ring-phase" id="rtPhase">Ready</div>
          </div>
        </div>
        <div class="rt-panel">
          <h3>Start a reading session</h3>
          <p>Pick a length, press start and read without interruptions. A soft chime marks the end of your session.</p>
          <div class="presets" role="group" aria-label="Session length">
            <?php foreach ( array_unique( [ 15, (int) $profile['minutes'], 45 ] ) as $m ) : ?>
              <button type="button" data-min="<?php echo (int) $m; ?>" aria-pressed="<?php echo (int) $m === (int) $profile['minutes'] ? 'true' : 'false'; ?>"><?php echo (int) $m; ?> min</button>
            <?php endforeach; ?>
          </div>
          <div class="rt-ctrl">
            <button class="btn primary" id="rtStart" type="button">Start</button>
            <button class="btn" id="rtReset" type="button">Reset</button>
            <label class="sound"><input type="checkbox" id="rtSound" checked> Chime at the end</label>
          </div>
          <div class="rt-msg" id="rtMsg" aria-live="polite"></div>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="block faq-section" id="faq">
      <div class="section-head reveal">
        <h2 class="section-title">Reader’s <em>thoughts.</em></h2>
      </div>
      <div class="reveal">
        <?php foreach ( $faqs as $i => $f ) : ?>
          <details class="faq"<?php echo $i === 0 ? ' open' : ''; ?>>
            <summary><?php echo esc_html( $f['q'] ); ?></summary>
            <div class="faq-body"><p><?php echo esc_html( $f['a'] ); ?></p></div>
          </details>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- CTA (only shows if you filled in $links) -->
    <?php $active_links = array_filter( $links ); if ( $active_links ) : ?>
    <section class="block page-end">
      <div class="cta reveal">
        <div>
          <h2>Got a book <em>for me?</em></h2>
          <p>I am always looking for the next great read. Send me a recommendation, or follow along to see what I pick up next.</p>
        </div>
        <div class="cta-row">
          <?php $first = true; foreach ( $active_links as $label => $url ) : ?>
            <a class="btn<?php echo $first ? ' primary' : ''; ?>" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a>
          <?php $first = false; endforeach; ?>
        </div>
      </div>
    </section>
    <?php else : ?>
      <div class="page-end"></div>
    <?php endif; ?>
  </div>

  <!-- Floating section nav -->
  <nav class="dock" id="dock" aria-label="Page sections">
    <a href="#approach">Why</a>
    <a href="#shelf">Shelf</a>
    <a href="#journey">Journey</a>
    <a href="#progress">Progress</a>
    <a href="#passages">Passages</a>
    <a href="#timer">Timer</a>
    <a href="#faq">FAQ</a>
  </nav>
</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const C = 2 * Math.PI * 90;
  const $ = id => document.getElementById(id);

  /* 1. Reveal + counters + bars + goal ring + monthly columns */
  function runCounter(el) {
    const to = +el.dataset.count; if (reduceMotion) { el.textContent = to; return; }
    const t0 = performance.now(), dur = 1200;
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
    node.querySelectorAll('.mcol .col').forEach((c, i) => setTimeout(() => c.style.height = c.dataset.h + '%', reduceMotion ? 0 : i * 50));
    node.querySelectorAll('.goal-ring .prg').forEach(r => r.style.strokeDashoffset = C * (1 - parseFloat(r.dataset.pct)));
  }
  const reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduceMotion) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry, i) => {
        if (entry.isIntersecting) { setTimeout(() => onReveal(entry.target), i * 80); observer.unobserve(entry.target); }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(r => observer.observe(r));
  } else { reveals.forEach(onReveal); }

  /* 2. Reading progress + floating nav visibility */
  const progressBar = $('readProgress'), dock = $('dock');
  let ticking = false;
  window.addEventListener('scroll', () => {
    if (ticking) return;
    requestAnimationFrame(() => {
      const st = document.documentElement.scrollTop || document.body.scrollTop;
      const sh = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      if (progressBar && sh > 0) progressBar.style.width = (st / sh * 100) + '%';
      if (dock) dock.classList.toggle('show', st > 600);
      ticking = false;
    });
    ticking = true;
  }, { passive: true });

  /* 3. Nav scroll-spy */
  const dockLinks = [...document.querySelectorAll('.dock a')];
  if ('IntersectionObserver' in window && dockLinks.length) {
    const spy = new IntersectionObserver((entries) => {
      entries.forEach(en => { if (en.isIntersecting) dockLinks.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + en.target.id)); });
    }, { rootMargin: '-40% 0px -55% 0px' });
    dockLinks.forEach(a => { const s = document.querySelector(a.getAttribute('href')); if (s) spy.observe(s); });
  }

  /* 4. Bookshelf filters + live search */
  const fBtns = [...document.querySelectorAll('.filters button')];
  const bookCards = [...document.querySelectorAll('.book')];
  const bookSearch = $('bookSearch'), bookCount = $('bookCount');
  let activeFilter = 'all';
  function updateBooks() {
    const q = (bookSearch ? bookSearch.value : '').trim().toLowerCase();
    let visible = 0;
    bookCards.forEach(card => {
      const okStatus = activeFilter === 'all' || card.dataset.status === activeFilter;
      const okText = !q || card.textContent.toLowerCase().includes(q);
      card.hidden = !(okStatus && okText);
      if (!card.hidden) visible++;
    });
    if (bookCount) bookCount.textContent = visible + (visible === 1 ? ' book' : ' books');
  }
  fBtns.forEach(b => b.addEventListener('click', () => {
    activeFilter = b.dataset.filter;
    fBtns.forEach(x => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
    updateBooks();
  }));
  if (bookSearch) bookSearch.addEventListener('input', updateBooks);
  updateBooks();

  /* 5. Passages carousel */
  const PASSAGES = <?php echo wp_json_encode( $passages ); ?>;
  const pBox = $('passage');
  if (pBox && PASSAGES.length) {
    const pText = $('pText'), pSrc = $('pSrc'), pDots = $('pDots'), pCopy = $('pCopy');
    let pi = 0;
    PASSAGES.forEach((_, i) => {
      const d = document.createElement('button'); d.type = 'button'; d.setAttribute('aria-label', 'Passage ' + (i + 1));
      d.addEventListener('click', () => show(i)); pDots.appendChild(d);
    });
    function paint() {
      pText.textContent = '\u201C' + PASSAGES[pi].text + '\u201D'; pSrc.textContent = PASSAGES[pi].src;
      [...pDots.children].forEach((d, k) => d.setAttribute('aria-current', k === pi ? 'true' : 'false'));
      pBox.classList.remove('fade');
    }
    function show(i) {
      pi = (i + PASSAGES.length) % PASSAGES.length;
      if (reduceMotion) return paint();
      pBox.classList.add('fade'); setTimeout(paint, 250);
    }
    $('pPrev').addEventListener('click', () => show(pi - 1));
    $('pNext').addEventListener('click', () => show(pi + 1));
    pCopy.addEventListener('click', () => {
      const txt = '\u201C' + PASSAGES[pi].text + '\u201D \u2014 ' + PASSAGES[pi].src;
      const done = () => { pCopy.textContent = 'Copied'; setTimeout(() => pCopy.textContent = 'Copy', 1600); };
      if (navigator.clipboard) navigator.clipboard.writeText(txt).then(done, () => {});
    });
    paint();
  }

  /* 6. Reading timer */
  const rtRing = $('rtRing');
  if (rtRing) {
    const elTime = $('rtTime'), elPhase = $('rtPhase'), elMsg = $('rtMsg'), btnStart = $('rtStart'), btnReset = $('rtReset'), snd = $('rtSound');
    const presets = [...document.querySelectorAll('.presets button')];
    let mins = <?php echo (int) $profile['minutes']; ?>, total = mins * 60, left = total, timer = null, state = 'idle', actx = null;
    const fmt = s => String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
    function chime() {
      if (!snd.checked) return;
      try {
        actx = actx || new (window.AudioContext || window.webkitAudioContext)();
        [660, 880, 1100].forEach((f, i) => {
          const o = actx.createOscillator(), g = actx.createGain(), t = actx.currentTime + i * 0.28;
          o.frequency.value = f; o.type = 'sine'; o.connect(g); g.connect(actx.destination);
          g.gain.setValueAtTime(0.0001, t); g.gain.exponentialRampToValueAtTime(0.25, t + 0.03); g.gain.exponentialRampToValueAtTime(0.0001, t + 0.6);
          o.start(t); o.stop(t + 0.65);
        });
      } catch (e) {}
    }
    function draw() {
      elTime.textContent = fmt(left);
      rtRing.style.strokeDashoffset = C * (left / total);
      elPhase.textContent = { idle: 'Ready', run: 'Reading', pause: 'Paused', done: 'Complete' }[state];
    }
    function stop() { clearInterval(timer); timer = null; }
    function reset() { stop(); state = 'idle'; total = mins * 60; left = total; btnStart.textContent = 'Start'; elMsg.textContent = ''; draw(); rtRing.style.strokeDashoffset = C; }
    btnStart.addEventListener('click', () => {
      if (timer) { stop(); state = 'pause'; btnStart.textContent = 'Resume'; draw(); return; }
      if (state === 'done') reset();
      state = 'run'; btnStart.textContent = 'Pause'; elMsg.textContent = 'Enjoy your book.'; draw();
      timer = setInterval(() => {
        left--;
        if (left <= 0) { left = 0; stop(); state = 'done'; btnStart.textContent = 'Start again'; elMsg.textContent = 'Session complete. That is ' + mins + ' minutes invested in yourself.'; chime(); if (navigator.vibrate) navigator.vibrate(250); }
        draw();
      }, 1000);
    });
    btnReset.addEventListener('click', reset);
    presets.forEach(b => b.addEventListener('click', () => {
      if (timer) return; mins = +b.dataset.min; presets.forEach(x => x.setAttribute('aria-pressed', x === b ? 'true' : 'false')); reset();
    }));
    reset();
  }
});
</script>

<?php get_footer(); ?>