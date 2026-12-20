<?php
/**
 * Template Name: Hobby - Building Systems - frank
 * Template Post Type: page
 * Editorial Portfolio Edition (v3) — same ivory / gold / ink theme, far fewer images.
 *
 * HOW TO EDIT
 * -----------
 * 1. Everything you will want to change (text, years, skills, tools, lab data, photos)
 *    lives in the "CONTENT" block right below. You do not need to touch the HTML further down.
 * 2. This design needs only ONE photo:   frankcode.jpg   (hero).
 *    If it is not uploaded, a built-in artwork is shown instead, so the page always looks finished.
 * 3. Optional: up to 3 more photos for the "Moments" section (see $gallery). Photos that are not
 *    uploaded are simply hidden from visitors — no empty boxes, no filler pictures.
 *    Upload to: /wp-content/themes/<your-theme>/assets/images/
 *
 * WHAT'S INSIDE
 * -------------
 * Split hero · stats ledger · numbered approach pillars · dark "Systems Lab"
 * (request-flow explorer, SQL playground, find-the-bug challenge) · typographic timeline ·
 * growth chart with tooltips · bars/radar focus areas · optional photo moments with lightbox ·
 * toolbox · FAQ · share, back-to-top, section dock, skip link, SEO structured data, print styles.
 */

add_action( 'wp_enqueue_scripts', function () {
  wp_enqueue_style(
    'sb-fonts',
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
  'since' => 2019,
  'stack' => 'PHP / JS',
  'focus' => 'Full Stack',
];
$years_building = max( 1, (int) date('Y') - (int) $profile['since'] );
$profile['subtitle'] = 'Databases, flows and clean code — what ' . $years_building . ' years of building systems have taught me.';

// Small setup list under the hero text
$setup = [
  [ 'Editor', 'VS Code' ],
  [ 'OS',     'Windows 11' ],
  [ 'Stack',  'PHP + MySQL' ],
];

// Optional links. Leave '' to hide a button.
$links = [
  'GitHub'    => '',
  'Portfolio' => '',
];

// The one photo this design really needs (falls back to built-in artwork if missing).
$hero_img = 'frankcode.jpg';

// Optional "Moments" photos — max 3 are used, and only the ones you have uploaded are shown.
$gallery = [
  [ 'file' => 'frank-setup.jpg',    'caption' => 'My dev setup' ],
  [ 'file' => 'frank-capstone.jpg', 'caption' => 'Capstone day' ],
  [ 'file' => 'gallery-3.jpg',      'caption' => 'Debugging late night' ],
];

// Timeline (text only)
$timeline = [
  [ 'year' => '2019', 'title' => 'The Spark',
    'text' => 'Sinubukan ko lang mag HTML/CSS out of curiosity. Napadaan sa YouTube tutorials at doon nagsimula ang lahat.' ],
  [ 'year' => '2020', 'title' => 'First System',
    'text' => 'Gumawa ako ng simpleng library management system para sa school project. Sobrang basic pero proud na proud ako.' ],
  [ 'year' => '2022', 'title' => 'Full Stack Era',
    'text' => 'Nag-deep dive sa backend. Natutunan ko ang PHP, MySQL, at kung paano pag-connectin ang lahat ng API.' ],
  [ 'year' => '2024', 'title' => 'Capstone Ready',
    'text' => 'Ngayon, kaya ko nang mag-build from scratch. Ang Capstone namin ang pinakamalaking system na nagawa ko so far.' ],
];

// Growth chart. These are SAMPLE self-ratings (0–100) — replace them with your own honest numbers.
$growth = [
  '2019' => 10, '2020' => 30, '2021' => 45,
  '2022' => 62, '2023' => 72, '2024' => 82,
];

// Focus areas (self-assessment, 0–100). Adjust to what you honestly feel.
$skills = [
  'PHP'        => 80,
  'MySQL'      => 75,
  'HTML / CSS' => 80,
  'JavaScript' => 70,
  'Git'        => 65,
];

// Toolbox (no photos needed — each gets a monogram badge)
$tools = [
  [ 'mono' => 'VS',  'name' => 'VS Code',     'tag' => 'Editor',
    'text' => 'Where I write, debug and refactor PHP, JavaScript and CSS every day.' ],
  [ 'mono' => 'PHP', 'name' => 'PHP',         'tag' => 'Backend',
    'text' => 'Reliable and well-documented. My first choice for server-side logic and APIs.' ],
  [ 'mono' => 'SQL', 'name' => 'MySQL',       'tag' => 'Database',
    'text' => 'Schema design, joins and queries — the backbone of every system I build.' ],
  [ 'mono' => 'JS',  'name' => 'JavaScript',  'tag' => 'Frontend',
    'text' => 'Vanilla JS and CSS to keep pages light, and React when a project demands it.' ],
  [ 'mono' => 'Git', 'name' => 'Git',         'tag' => 'Version control',
    'text' => 'Learned early, and it has saved me more than once. Every project lives in a repo.' ],
  [ 'mono' => 'W11', 'name' => 'Windows 11',  'tag' => 'Environment',
    'text' => 'My daily environment for development, testing and documentation.' ],
];

$faqs = [
  [ 'q' => 'What\'s your favorite part of building a system?',
    'a' => 'The "Aha!" moment. When you\'ve been staring at a bug for hours and suddenly the logic clicks and everything works. Debugging is painful, but the payoff is worth it.' ],
  [ 'q' => 'What tech stack do you prefer?',
    'a' => 'For the backend, I stick to PHP and MySQL: it\'s reliable, well-documented, and gets the job done. For the frontend, I like vanilla JavaScript and CSS to keep things lightweight, and I use React when a project demands it.' ],
  [ 'q' => 'Any advice for aspiring developers?',
    'a' => 'Build things. Don\'t just watch tutorials. You can watch 100 hours of videos, but you won\'t learn until you break your own code and figure out how to fix it. Also, learn Git early. It will save you.' ],
  [ 'q' => 'How do you start a new system?',
    'a' => 'On paper first. I map the database schema, plan the user flow and sketch the UI before writing a single line of code. A clear plan makes the code almost write itself.' ],
];

/* ---------------------------------------------------------------------
   SYSTEMS LAB · 1) Request flow explorer
   Each step is [layer, title, note]. Layers: browser, router, controller, model, database, view
   --------------------------------------------------------------------- */
$layers = [
  [ 'browser',    'Browser',    'Client' ],
  [ 'router',     'Router',     'index.php' ],
  [ 'controller', 'Controller', 'Logic' ],
  [ 'model',      'Model',      'Data layer' ],
  [ 'database',   'Database',   'MySQL' ],
  [ 'view',       'View',       'HTML' ],
];

$flows = [
  'login' => [
    'label' => 'Login',
    'name'  => 'User login',
    'desc'  => 'What happens between pressing "Sign in" and seeing the dashboard. Every layer has exactly one job.',
    'steps' => [
      [ 'browser',    'POST /login',       'The user submits email and password. The browser sends them to the server over HTTPS.' ],
      [ 'router',     'Match the route',   'The front controller reads the URL and maps POST /login to AuthController@login.' ],
      [ 'controller', 'Validate input',    'The controller checks that both fields exist, trims them and rejects bad input early.' ],
      [ 'model',      'Find the user',     'User::findByEmail() builds a prepared statement. Input is bound as a parameter, never pasted into SQL.' ],
      [ 'database',   'Run the query',     'MySQL returns one row. The password is stored as a hash, never as plain text.' ],
      [ 'controller', 'Verify password',   'password_verify() compares the input with the stored hash, then a session is started.' ],
      [ 'view',       'Render dashboard',  'The view receives only the data it needs and builds the HTML response for the browser.' ],
    ],
  ],
  'form' => [
    'label' => 'Submit a form',
    'name'  => 'Submitting a form',
    'desc'  => 'A typical create action, like adding a book to a library system. Validation happens before the database is ever touched.',
    'steps' => [
      [ 'browser',    'POST /books',       'The form is sent with a CSRF token so the server knows the request came from the real page.' ],
      [ 'router',     'Match the route',   'The router sends POST /books to BookController@store.' ],
      [ 'controller', 'Validate & sanitize','Required fields, lengths and types are checked. Errors go back to the form with a clear message.' ],
      [ 'model',      'Prepare the insert', 'Book::create() prepares an INSERT with bound parameters.' ],
      [ 'database',   'Write the row',     'MySQL stores the record and returns the new ID.' ],
      [ 'controller', 'Redirect',          'After a successful write, the controller redirects (POST → redirect → GET) so a refresh never submits twice.' ],
      [ 'view',       'Show confirmation', 'The list page loads and displays a success message.' ],
    ],
  ],
  'dashboard' => [
    'label' => 'Load a dashboard',
    'name'  => 'Loading a dashboard',
    'desc'  => 'A read-only request. The interesting part is how the model gathers data so the view stays simple.',
    'steps' => [
      [ 'browser',    'GET /dashboard',    'The browser requests the page. The session cookie identifies the user.' ],
      [ 'router',     'Match the route',   'The router resolves GET /dashboard to DashboardController@index.' ],
      [ 'controller', 'Check access',      'Middleware confirms the user is logged in and allowed to see this page.' ],
      [ 'model',      'Gather the data',   'Models return totals and recent records, each from one focused query.' ],
      [ 'database',   'Run the queries',   'Indexed columns keep the queries fast even as the tables grow.' ],
      [ 'controller', 'Shape the data',    'The controller formats numbers and dates and passes a clean array to the view.' ],
      [ 'view',       'Render the page',   'The template loops over the data and outputs escaped HTML.' ],
    ],
  ],
];

/* ---------------------------------------------------------------------
   SYSTEMS LAB · 2) SQL playground (a tiny library system, like the first one I built)
   --------------------------------------------------------------------- */
$schema = [
  [ 'name' => 'users', 'cols' => [ [ 'id', 'PK' ], [ 'name', '' ], [ 'course', '' ] ] ],
  [ 'name' => 'books', 'cols' => [ [ 'id', 'PK' ], [ 'title', '' ], [ 'author', '' ], [ 'copies', '' ] ] ],
  [ 'name' => 'loans', 'cols' => [ [ 'id', 'PK' ], [ 'user_id', 'FK' ], [ 'book_id', 'FK' ], [ 'due_date', '' ], [ 'returned', '' ] ] ],
];
$data = [
  'users' => [
    [ 'id' => 1, 'name' => 'Ana',   'course' => 'BSIT' ],
    [ 'id' => 2, 'name' => 'Ben',   'course' => 'BSIT' ],
    [ 'id' => 3, 'name' => 'Carla', 'course' => 'BSCS' ],
  ],
  'books' => [
    [ 'id' => 1, 'title' => 'Clean Code',                'author' => 'R. Martin',      'copies' => 3 ],
    [ 'id' => 2, 'title' => 'The Pragmatic Programmer',  'author' => 'Hunt & Thomas',  'copies' => 2 ],
    [ 'id' => 3, 'title' => 'Database Systems',          'author' => 'Elmasri',        'copies' => 2 ],
  ],
  'loans' => [
    [ 'id' => 1, 'user_id' => 1, 'book_id' => 1, 'due_date' => '2024-03-10', 'returned' => 1 ],
    [ 'id' => 2, 'user_id' => 2, 'book_id' => 2, 'due_date' => '2024-03-12', 'returned' => 0 ],
    [ 'id' => 3, 'user_id' => 3, 'book_id' => 3, 'due_date' => '2024-03-15', 'returned' => 0 ],
    [ 'id' => 4, 'user_id' => 1, 'book_id' => 3, 'due_date' => '2024-03-20', 'returned' => 0 ],
  ],
];
$queries = [
  'active' => [
    'label' => 'Active loans',
    'note'  => 'Joins three tables to show who currently has which book, soonest due date first.',
    'sql'   => "SELECT users.name, books.title, loans.due_date\nFROM loans\nJOIN users ON users.id = loans.user_id\nJOIN books ON books.id = loans.book_id\nWHERE loans.returned = 0\nORDER BY loans.due_date;",
  ],
  'perstudent' => [
    'label' => 'Loans per student',
    'note'  => 'LEFT JOIN keeps students with no loans, and GROUP BY counts the loans for each one.',
    'sql'   => "SELECT users.name, COUNT(loans.id) AS total\nFROM users\nLEFT JOIN loans ON loans.user_id = users.id\nGROUP BY users.id\nORDER BY total DESC;",
  ],
  'available' => [
    'label' => 'Copies available',
    'note'  => 'Subtracts the copies currently out from the total copies owned.',
    'sql'   => "SELECT books.title, books.copies - COUNT(loans.id) AS available\nFROM books\nLEFT JOIN loans ON loans.book_id = books.id AND loans.returned = 0\nGROUP BY books.id;",
  ],
];

/* ---------------------------------------------------------------------
   SYSTEMS LAB · 3) Find-the-bug challenge
   --------------------------------------------------------------------- */
$debug = [
  'title'  => 'Find the Bug',
  'prompt' => 'This login code works, but one line makes it unsafe. Click the line you would fix.',
  'lines'  => [
    '$email = $_POST[\'email\'];',
    '$sql = "SELECT * FROM users WHERE email = \'$email\'";',
    '$result = $db->query($sql);',
    '$user = $result->fetch_assoc();',
    '$_SESSION[\'user_id\'] = $user[\'id\'];',
  ],
  'bug'    => 1,
  'fb'     => [
    'Reading the input is fine. The problem is what happens to it next.',
    '',
    'Running the query is fine. The danger is in how the SQL string was built.',
    'Fetching the row is fine. Look at where the query text comes from.',
    'Storing the ID in the session is fine. The bug happens earlier.',
  ],
  'fixed'  => '$stmt = $db->prepare(\'SELECT * FROM users WHERE email = ?\');',
  'hint'   => 'Look for user input being pasted straight into a SQL string.',
  'solved' => 'Line 2 is a SQL injection hole. An email like \' OR \'1\'=\'1 changes the query itself. A prepared statement sends the SQL and the data separately, so input can never become code.',
];

/* =====================================================================
   HELPERS
   ===================================================================== */

if ( ! function_exists('sb3_photo') ) {
  /** URL of an uploaded photo, or '' when the file does not exist. */
  function sb3_photo( $file ) {
    if ( ! $file ) return '';
    $path = get_template_directory() . '/assets/images/' . $file;
    return file_exists( $path ) ? get_template_directory_uri() . '/assets/images/' . rawurlencode( $file ) : '';
  }
}
if ( ! function_exists('sb3_art') ) {
  /** Built-in artwork (self-contained SVG data URI) used when the hero photo is not uploaded. */
  function sb3_art() {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1250">'
      . '<defs><linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#1b1812"/><stop offset="1" stop-color="#4a3d25"/></linearGradient>'
      . '<radialGradient id="gl" cx=".5" cy=".4" r=".65"><stop stop-color="#d8bd82" stop-opacity=".5"/><stop offset="1" stop-color="#d8bd82" stop-opacity="0"/></radialGradient></defs>'
      . '<rect width="1000" height="1250" fill="url(#bg)"/>';
    for ( $i = 1; $i < 25; $i++ ) {
      $svg .= '<path d="M' . ( $i * 50 ) . ' 0V1250" stroke="#d6bd8b" stroke-opacity=".07"/>';
    }
    for ( $i = 1; $i < 31; $i++ ) {
      $svg .= '<path d="M0 ' . ( $i * 50 ) . 'H1000" stroke="#d6bd8b" stroke-opacity=".07"/>';
    }
    $svg .= '<rect width="1000" height="1250" fill="url(#gl)"/>'
      . '<text x="500" y="760" text-anchor="middle" font-size="340" fill="#f7f0df" opacity=".95" font-family="Georgia,serif">&lt;/&gt;</text>'
      . '<path d="M90 1090H910" stroke="#c4a566" stroke-opacity=".6" stroke-width="2"/>'
      . '<text x="90" y="1150" fill="#e5d4ad" font-family="Arial,sans-serif" font-size="26" letter-spacing="10">ARCHITECTURE &amp; LOGIC</text>'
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
$hero_src      = sb3_photo( $hero_img );
$hero_is_photo = (bool) $hero_src;
if ( ! $hero_src ) $hero_src = sb3_art();

$moments = [];
foreach ( $gallery as $g ) {
  $src = sb3_photo( $g['file'] );
  if ( $src ) $moments[] = [ 'src' => $src, 'caption' => $g['caption'] ];
}
$moments      = array_slice( $moments, 0, 3 );
$show_moments = $moments || current_user_can( 'edit_pages' );

// Growth chart geometry (0–100 scale)
$years = array_keys( $growth ); $vals = array_values( $growth );
$n = count( $vals ); $cw = 600; $ch = 260; $pl = 48; $pr = 24; $pt = 24; $pb = 40;
$rmin = 0; $rmax = 100;
$pts = [];
foreach ( $vals as $i => $r ) {
  $x = $pl + ( $n > 1 ? $i * ( $cw - $pl - $pr ) / ( $n - 1 ) : 0 );
  $y = $ch - $pb - ( ( $r - $rmin ) / ( $rmax - $rmin ) ) * ( $ch - $pt - $pb );
  $pts[] = [ round( $x, 1 ), round( $y, 1 ) ];
}
$line = ''; foreach ( $pts as $i => $p ) { $line .= ( $i ? 'L' : 'M' ) . $p[0] . ' ' . $p[1] . ' '; }
$area = $n ? $line . 'L' . end( $pts )[0] . ' ' . ( $ch - $pb ) . ' L' . $pts[0][0] . ' ' . ( $ch - $pb ) . ' Z' : '';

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
$nav = [ [ 'approach', 'Approach' ], [ 'lab', 'Systems Lab' ], [ 'journey', 'Journey' ], [ 'progress', 'Growth' ] ];
if ( $moments ) $nav[] = [ 'moments', 'Moments' ];
$nav[] = [ 'toolbox', 'Toolbox' ];
$nav[] = [ 'faq', 'FAQ' ];

// Structured data for search engines
$ld = [
  '@context' => 'https://schema.org',
  '@type'    => 'WebPage',
  'name'     => get_the_title(),
  'url'      => get_permalink(),
  'about'    => [ '@type' => 'Thing', 'name' => 'Software development' ],
];
?>

<style>
html, body { overflow-x: clip; max-width: 100vw; scroll-behavior: smooth; }
@supports not (overflow: clip) { html, body { overflow-x: hidden; } }
body.lb-open { overflow: hidden; }
[hidden] { display: none !important; }

/* ===== TOKENS (theme unchanged: ivory · gold · ink) ===== */
.hobby-systems {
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
.hobby-systems *, .hobby-systems *::before, .hobby-systems *::after { box-sizing: border-box; }
.hobby-systems *:focus-visible { outline: 2px solid var(--gold); outline-offset: 3px; border-radius: 6px; }

/* Static blueprint backdrop (no parallax, no floating symbols — calmer and more professional) */
.hobby-systems::before {
  content: ""; position: fixed; inset: 0; pointer-events: none; z-index: 0;
  background:
    radial-gradient(800px 600px at 12% 0%, rgba(196,165,102,.12), transparent 70%),
    radial-gradient(700px 500px at 92% 8%, rgba(212,188,139,.10), transparent 70%),
    linear-gradient(rgba(168,135,78,.035) 1px, transparent 1px) 0 0 / 48px 48px,
    linear-gradient(90deg, rgba(168,135,78,.035) 1px, transparent 1px) 0 0 / 48px 48px;
}
.hobby-systems .container { max-width: 1200px; margin: 0 auto; padding: 0 var(--gutter); position: relative; z-index: 2; }
.hobby-systems section[id] { scroll-margin-top: 80px; }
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
.hero h1 { font-family: var(--serif); font-weight: 300; font-size: clamp(3rem, 6.4vw, 5.4rem); line-height: 1.02; letter-spacing: -.035em; margin: 0; color: var(--ink); }
.hero-sub { max-width: 520px; margin: 26px 0 0; font-size: 1.08rem; font-weight: 300; line-height: 1.75; color: var(--ink-3); }
.hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 36px; }
.setup-list { display: flex; flex-wrap: wrap; margin: 36px 0 0; padding: 0; list-style: none; width: fit-content; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
.setup-list li { padding: 14px 26px 14px 0; margin-right: 26px; border-right: 1px solid var(--line); }
.setup-list li:last-child { border-right: 0; margin-right: 0; padding-right: 0; }
.setup-list span { display: block; font-size: .66rem; font-weight: 600; letter-spacing: .18em; text-transform: uppercase; color: var(--muted); margin-bottom: 4px; }
.setup-list strong { font-family: var(--serif); font-weight: 400; font-size: 1.05rem; color: var(--ink); }
.hero-visual { position: relative; }
.hero-visual::before { content: ""; position: absolute; inset: 0; transform: translate(18px, 18px); border: 1px solid rgba(168,135,78,.45); border-radius: 28px; z-index: 0; }
.hero-photo { position: relative; z-index: 1; margin: 0; aspect-ratio: 4/5; border-radius: 28px; overflow: hidden; background: var(--ink); box-shadow: var(--shadow-2); }
.hero-photo img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 1.2s var(--ease-out); }
.hero-photo:hover img { transform: scale(1.04); }
.hero-photo.photo img { filter: grayscale(12%) contrast(1.04); }
.hero-photo figcaption { position: absolute; left: 16px; right: 16px; bottom: 16px; display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 14px; font-size: .78rem; font-weight: 500; letter-spacing: .04em; color: var(--ink); background: rgba(255,255,255,.85); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,.7); }
.hero-photo figcaption b { font-family: var(--serif); font-weight: 400; font-size: 1.1rem; color: var(--gold); }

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

/* ===== SYSTEMS LAB (dark band) ===== */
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
.lab-grid { display: grid; grid-template-columns: minmax(0, 460px) 1fr; gap: clamp(32px, 5vw, 72px); align-items: start; }
.lab .btn { color: var(--ivory); background: rgba(255,255,255,.06); border-color: rgba(212,188,139,.28); box-shadow: none; }
.lab .btn:hover:not(:disabled) { color: var(--gold-3); border-color: var(--gold-3); }
.lab .btn.primary { background: linear-gradient(135deg, #8f6f3a, var(--gold), var(--gold-2)); color: #fff; border-color: transparent; }
.board-ctrl { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; }
.lab h3 { font-family: var(--serif); font-weight: 300; font-size: clamp(1.6rem, 3vw, 2.2rem); margin: 0 0 8px; letter-spacing: -.02em; color: var(--ivory); }
.lab .eco { font-size: .76rem; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; margin: 0 0 18px; }
.lab p.desc { margin: 0 0 28px; font-weight: 300; line-height: 1.8; color: rgba(247,244,236,.72); font-size: .97rem; max-width: 640px; }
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

/* Flow diagram */
.flow { display: grid; grid-template-columns: repeat(6, 1fr); gap: 14px; margin: 0 0 32px; }
.node { position: relative; padding: 18px 8px; text-align: center; border-radius: 14px; background: rgba(255,255,255,.05); border: 1px solid rgba(212,188,139,.2); color: rgba(247,244,236,.6); font: 600 .72rem var(--sans); letter-spacing: .12em; text-transform: uppercase; transition: all .35s var(--ease-out); }
.node small { display: block; margin-top: 6px; font: 300 .74rem var(--sans); letter-spacing: 0; text-transform: none; opacity: .8; }
.node:not(:last-child)::after { content: "›"; position: absolute; right: -12px; top: 50%; transform: translateY(-52%); font-size: 1.3rem; color: var(--gold-3); opacity: .45; }
.node.seen { color: var(--gold-3); border-color: rgba(212,188,139,.5); }
.node.on { background: var(--gold); color: #fff; border-color: transparent; transform: translateY(-4px); box-shadow: 0 14px 28px -12px rgba(168,135,78,.85); }
.flow-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(28px, 5vw, 64px); align-items: start; }

/* Schema + SQL */
.schema { display: grid; gap: 14px; }
.tbl { border-radius: 14px; border: 1px solid rgba(212,188,139,.22); background: rgba(255,255,255,.04); overflow: hidden; }
.tbl h4 { margin: 0; padding: 12px 16px; font: 600 .78rem var(--sans); letter-spacing: .14em; text-transform: uppercase; color: var(--gold-3); background: rgba(212,188,139,.1); }
.tbl ul { list-style: none; margin: 0; padding: 6px 0; }
.tbl li { display: flex; justify-content: space-between; padding: 7px 16px; font: 400 .84rem ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; color: rgba(247,244,236,.82); }
.tbl li em { font: 600 .62rem var(--sans); letter-spacing: .12em; font-style: normal; color: var(--gold-3); align-self: center; }
.sql { margin: 0 0 18px; padding: 20px 22px; border-radius: 14px; background: rgba(255,255,255,.05); border: 1px solid rgba(212,188,139,.2); overflow-x: auto; font: 400 .86rem/1.8 ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; color: rgba(247,244,236,.88); white-space: pre; }
.sql .k { color: var(--gold-3); font-weight: 600; }
.res-wrap { margin-top: 20px; overflow-x: auto; border-radius: 14px; border: 1px solid rgba(212,188,139,.22); }
.res { width: 100%; border-collapse: collapse; font-size: .88rem; }
.res th { text-align: left; padding: 12px 16px; font: 600 .68rem var(--sans); letter-spacing: .14em; text-transform: uppercase; color: var(--gold-3); background: rgba(212,188,139,.1); }
.res td { padding: 12px 16px; border-top: 1px solid rgba(212,188,139,.14); color: rgba(247,244,236,.85); }
.res-empty { padding: 22px 18px; font-size: .9rem; font-weight: 300; color: rgba(247,244,236,.55); }
.res-count { margin: 12px 0 0; font-size: .78rem; color: rgba(247,244,236,.55); }

/* Code lines (debug) */
.code { display: block; border-radius: 14px; background: rgba(255,255,255,.05); border: 1px solid rgba(212,188,139,.2); padding: 10px; overflow-x: auto; }
.cl { appearance: none; display: flex; gap: 16px; align-items: baseline; width: 100%; text-align: left; cursor: pointer; padding: 10px 12px; border: 0; border-radius: 8px; background: transparent; color: rgba(247,244,236,.88); transition: background .2s; }
.cl:hover:not(:disabled) { background: rgba(212,188,139,.12); }
.cl:disabled { cursor: default; }
.cl i { flex: none; width: 1.4em; font: 400 .78rem ui-monospace, Menlo, Consolas, monospace; font-style: normal; color: rgba(247,244,236,.38); text-align: right; }
.cl code { font: 400 .86rem ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; white-space: pre; }
.cl.wrong { background: rgba(154,75,60,.2); }
.cl.fixed { background: rgba(196,165,102,.22); box-shadow: inset 3px 0 0 var(--gold); }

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
.chart .ar { fill: url(#sbArea); opacity: 0; transition: opacity 1.4s .8s; }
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

/* ===== TOOLBOX (no photos) ===== */
.tools { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.tool { padding: clamp(26px, 3vw, 34px); border-radius: 24px; background: var(--glass); border: 1px solid rgba(255,255,255,.75); box-shadow: var(--shadow-1); transition: box-shadow .4s, transform 1s var(--ease-out), opacity 1s var(--ease-out); }
.tool:hover { box-shadow: var(--shadow-2); }
.monogram { width: 60px; height: 60px; border-radius: 18px; display: grid; place-items: center; margin-bottom: 22px; font: 600 1rem var(--sans); letter-spacing: .04em; color: #fff; background: linear-gradient(135deg, #8f6f3a, var(--gold), var(--gold-2)); box-shadow: 0 14px 28px -12px rgba(168,135,78,.7), 0 1px 0 rgba(255,255,255,.4) inset; }
.tool h4 { font-family: var(--serif); font-weight: 400; font-size: 1.3rem; margin: 0 0 4px; }
.tool .tag { display: block; font-size: .68rem; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: var(--gold); margin-bottom: 12px; }
.tool p { margin: 0; font-size: .92rem; font-weight: 300; line-height: 1.75; color: var(--ink-3); }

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
.cta::before { content: "</>"; position: absolute; right: 5%; bottom: -20px; font: 300 10rem/1 var(--serif); color: var(--gold); opacity: .06; pointer-events: none; }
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
  .lab-grid, .flow-grid { grid-template-columns: 1fr; }
  .split { grid-template-columns: 1fr; }
  .split-side { position: static; }
  .progress-grid { grid-template-columns: 1fr; }
  .tools { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 768px) {
  .pillars { grid-template-columns: 1fr; gap: 36px; }
  .pillar, .pillar + .pillar { padding: 0; border-left: 0; }
  .pillar + .pillar { padding-top: 32px; border-top: 1px solid var(--line); }
  .ledger { grid-template-columns: 1fr; }
  .ledger-item + .ledger-item { border-left: 0; border-top: 1px solid var(--line); }
  .flow { grid-template-columns: repeat(3, 1fr); }
  .node:not(:last-child)::after { display: none; }
  .moments { grid-auto-rows: 220px; }
  .moments .shot, .moments.n3 .shot:nth-child(n) { grid-column: span 6; grid-row: auto; }
  .tools { grid-template-columns: 1fr; }
  .setup-list li { padding-right: 18px; margin-right: 18px; }
  .lb-prev { left: 8px; } .lb-next { right: 8px; } .lb-close { top: 12px; right: 12px; }
  .dock { bottom: 14px; max-width: calc(100vw - 84px); left: 12px; transform: translateY(120px); }
  .dock.show { transform: none; }
  .to-top { right: 12px; bottom: 14px; }
}
@media (prefers-reduced-motion: reduce) {
  .hobby-systems *, .hobby-systems *::before, .hobby-systems *::after, .dock, .lightbox, .toast, .to-top { animation: none !important; transition: none !important; }
  .reveal { opacity: 1; transform: none; }
  .chart .ln { stroke-dashoffset: 0; } .chart .ar, .chart .dot, .radar .rp { opacity: 1; } .bar i { transition: none; }
}
@media print {
  .read-progress, .dock, .to-top, .back-link, .board-ctrl, .hero-actions, .toast, .lab { display: none !important; }
  .hobby-systems { background: #fff; } .hobby-systems::before { display: none; }
  .reveal { opacity: 1 !important; transform: none !important; }
  .block { padding-top: 40px; break-inside: avoid; }
}
</style>
<noscript><style>.reveal { opacity: 1 !important; transform: none !important; }</style></noscript>

<div class="read-progress" id="readProgress" role="presentation"></div>
<script type="application/ld+json"><?php echo wp_json_encode( $ld ); ?></script>

<main class="hobby-systems" id="systems-page">
  <a class="skip-link" href="#approach">Skip to content</a>

  <div class="container">
    <a href="<?php echo esc_url( home_url('/friends/frank/') ); ?>" class="back-link">Back to Frank</a>

    <!-- HERO -->
    <header class="hero">
      <div class="hero-grid">
        <div class="hero-copy">
          <p class="eyebrow">Architecture &amp; Logic</p>
          <h1 class="reveal">Building Systems <em>&amp; Logic.</em></h1>
          <p class="hero-sub reveal"><?php echo esc_html( $profile['subtitle'] ); ?></p>
          <div class="hero-actions reveal">
            <a class="btn primary" href="#lab">Explore the Systems Lab</a>
            <a class="btn" href="#journey">My journey</a>
            <button type="button" class="btn" id="shareBtn" aria-label="Share this page">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92-1.31-2.92-2.92-2.92z"/></svg>
              Share
            </button>
          </div>
          <ul class="setup-list reveal">
            <?php foreach ( $setup as $s ) : ?>
              <li><span><?php echo esc_html( $s[0] ); ?></span><strong><?php echo esc_html( $s[1] ); ?></strong></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="hero-visual reveal">
          <figure class="hero-photo<?php echo $hero_is_photo ? ' photo' : ''; ?>">
            <img src="<?php echo esc_attr( $hero_src ); ?>" alt="<?php echo esc_attr( $hero_is_photo ? 'Frank building systems' : 'Code brackets illustration' ); ?>" decoding="async" fetchpriority="high">
            <figcaption><b>&lt;/&gt;</b> Building since <?php echo esc_html( $profile['since'] ); ?></figcaption>
          </figure>
        </div>
      </div>
    </header>

    <!-- LEDGER -->
    <div class="ledger reveal">
      <div class="ledger-item">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M11,7V13L16.2,16.1L17,14.9L12.5,12.2V7H11Z"/></svg>
        <div><span class="label">Experience</span><div class="value"><span data-count="<?php echo (int) $years_building; ?>">0</span>+ Years</div></div>
      </div>
      <div class="ledger-item">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8.7,16.6L4.1,12L8.7,7.4L7.3,6L1.3,12L7.3,18L8.7,16.6M15.3,16.6L19.9,12L15.3,7.4L16.7,6L22.7,12L16.7,18L15.3,16.6Z"/></svg>
        <div><span class="label">Main Stack</span><div class="value"><?php echo esc_html( $profile['stack'] ); ?></div></div>
      </div>
      <div class="ledger-item">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z"/></svg>
        <div><span class="label">Focus</span><div class="value"><?php echo esc_html( $profile['focus'] ); ?></div></div>
      </div>
    </div>

    <!-- QUOTE (first paragraph of the page editor, with fallback) -->
    <blockquote class="hobby-quote reveal">
      <?php if ( $quote !== '' ) : ?>
        <?php echo wp_kses( $quote, [ 'em' => [], 'strong' => [], 'i' => [], 'b' => [], 'br' => [] ] ); ?>
      <?php else : ?>
        A system is never finished. It evolves, adapts, and <em>teaches you something new every time you touch it.</em>
      <?php endif; ?>
    </blockquote>
  </div>

  <!-- APPROACH -->
  <section class="block container" id="approach">
    <div class="sec-head reveal">
      <p class="eyebrow">Approach</p>
      <h2 class="section-title">How I <em>build.</em></h2>
      <p class="section-lead">Three stages shape every system I make, from the first idea to the last bug fix.</p>
    </div>
    <div class="pillars reveal">
      <article class="pillar">
        <span class="num">01</span>
        <h3>The <em>Mindset.</em></h3>
        <div class="body">
          <?php if ( $mindset ) : foreach ( $mindset as $p ) : ?>
            <p><?php echo wp_kses( $p, [ 'em' => [], 'strong' => [], 'i' => [], 'b' => [], 'a' => [ 'href' => [] ], 'br' => [] ] ); ?></p>
          <?php endforeach; else : ?>
            <p>I enjoy building systems from the ground up — designing the architecture, connecting the dots, and watching it come alive.</p>
            <p>It requires patience, foresight, and an obsession with details. But when it finally works, the feeling is unmatched.</p>
          <?php endif; ?>
        </div>
      </article>
      <article class="pillar">
        <span class="num">02</span>
        <h3>The <em>Architecture.</em></h3>
        <div class="body">
          <p>Every system starts with a plan. I map out the database schema, plan the user flow, and sketch the UI before writing a single line of code.</p>
          <p>I believe in clean, scalable code. Using MVC patterns, proper folder structures, and documented functions ensures anyone can pick it up later.</p>
        </div>
      </article>
      <article class="pillar">
        <span class="num">03</span>
        <h3>The <em>Execution.</em></h3>
        <div class="body">
          <p>This is where the logic gets tested. Writing queries, handling forms, securing APIs, and debugging errors line by line.</p>
          <p>I love the puzzle. There's a unique satisfaction in turning a blank terminal into a fully functioning, live application.</p>
        </div>
      </article>
    </div>
  </section>

  <!-- SYSTEMS LAB -->
  <section class="lab" id="lab">
    <div class="container">
      <div class="sec-head reveal">
        <p class="eyebrow">Interactive</p>
        <h2 class="section-title">The Systems <em>Lab.</em></h2>
        <p class="section-lead">Follow a request through every layer, run real queries on a small library database, then try to spot a security bug.</p>
      </div>

      <div class="reveal">
        <div class="tabs lab-tabs" id="labTabs" role="tablist" aria-label="Systems Lab sections">
          <button type="button" role="tab" data-pane="paneFlow" aria-controls="paneFlow" aria-selected="true">Request Flow</button>
          <button type="button" role="tab" data-pane="paneQuery" aria-controls="paneQuery" aria-selected="false">SQL Playground</button>
          <button type="button" role="tab" data-pane="paneDebug" aria-controls="paneDebug" aria-selected="false">Find the Bug</button>
        </div>

        <!-- 1. Request flow -->
        <div id="paneFlow" role="tabpanel">
          <div class="tabs lab-sub" id="flowTabs" role="tablist" aria-label="Choose a request"></div>
          <div class="flow" id="flowNodes" aria-hidden="true"></div>
          <div class="flow-grid">
            <div>
              <h3 id="flName"></h3>
              <p class="desc" id="flDesc"></p>
              <div class="board-ctrl">
                <button class="btn" id="fReset" aria-label="Reset to start">⏮</button>
                <button class="btn" id="fPrev" aria-label="Previous step">◀</button>
                <button class="btn primary" id="fPlay">Play</button>
                <button class="btn" id="fNext" aria-label="Next step">▶</button>
              </div>
              <p class="kbd-hint">Tip: use <kbd>←</kbd> and <kbd>→</kbd> to step through the request.</p>
            </div>
            <div>
              <ol class="move-list" id="stepList"></ol>
              <div class="move-note" id="stepNote" aria-live="polite">Press Play or choose a step to begin.</div>
            </div>
          </div>
        </div>

        <!-- 2. SQL playground -->
        <div id="paneQuery" role="tabpanel" hidden>
          <div class="lab-grid">
            <div>
              <p class="eco">Database: library</p>
              <div class="schema" id="schemaBox"></div>
            </div>
            <div>
              <div class="tabs lab-sub" id="queryTabs" role="tablist" aria-label="Choose a query"></div>
              <p class="desc" id="qNote"></p>
              <pre class="sql" id="qSql" aria-label="SQL query"></pre>
              <div class="board-ctrl" style="margin-top:0">
                <button class="btn primary" id="qRun">Run query</button>
              </div>
              <div class="res-wrap" id="qRes" aria-live="polite"></div>
              <p class="res-count" id="qCount"></p>
            </div>
          </div>
        </div>

        <!-- 3. Find the bug -->
        <div id="paneDebug" role="tabpanel" hidden>
          <div class="lab-grid">
            <div>
              <div class="code" id="dbgCode" role="group" aria-label="Code to review"></div>
              <div class="board-ctrl">
                <button class="btn" id="dbgHint">Hint</button>
                <button class="btn primary" id="dbgReset">Reset</button>
              </div>
            </div>
            <div>
              <div class="pz-meta"><h3><?php echo esc_html( $debug['title'] ); ?></h3><span class="badge" id="dbgBadge">Unsolved</span></div>
              <p class="desc"><?php echo esc_html( $debug['prompt'] ); ?></p>
              <div class="move-note" id="dbgMsg" aria-live="polite"><?php echo esc_html( $debug['prompt'] ); ?></div>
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
        <h2 class="section-title">My dev <em>journey.</em></h2>
        <p class="section-lead" style="margin-top:18px">From a curious HTML experiment to a full capstone system — the milestones that shaped how I build.</p>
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
      <p class="section-lead">How my confidence has grown over the years, and the skills I rely on the most.</p>
    </div>
    <div class="progress-grid">
      <div class="panel reveal">
        <div class="panel-head">
          <div>
            <h3>Skill growth</h3>
            <p class="sub">Self-rated, 0–100 · hover or focus a point for details</p>
          </div>
        </div>
        <div class="chart-wrap" id="chartWrap">
          <svg class="chart" viewBox="0 0 <?php echo $cw; ?> <?php echo $ch; ?>" role="group" aria-label="Line chart of skill growth by year">
            <defs>
              <linearGradient id="sbArea" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#C4A566" stop-opacity=".35"/><stop offset="1" stop-color="#C4A566" stop-opacity="0"/>
              </linearGradient>
            </defs>
            <?php foreach ( [ 25, 50, 75 ] as $g ) :
              $gy = $ch - $pb - ( ( $g - $rmin ) / ( $rmax - $rmin ) ) * ( $ch - $pt - $pb ); ?>
              <line class="grid-line" x1="<?php echo $pl; ?>" x2="<?php echo $cw - $pr; ?>" y1="<?php echo round( $gy, 1 ); ?>" y2="<?php echo round( $gy, 1 ); ?>"/>
              <text x="<?php echo $pl - 10; ?>" y="<?php echo round( $gy, 1 ) + 4; ?>" text-anchor="end"><?php echo $g; ?></text>
            <?php endforeach; ?>
            <?php foreach ( $pts as $i => $p ) : ?>
              <text x="<?php echo $p[0]; ?>" y="<?php echo $ch - 14; ?>" text-anchor="middle"><?php echo esc_html( $years[ $i ] ); ?></text>
            <?php endforeach; ?>
            <path class="ar" d="<?php echo esc_attr( $area ); ?>"/>
            <path class="ln" pathLength="1" d="<?php echo esc_attr( trim( $line ) ); ?>"/>
            <?php foreach ( $pts as $i => $p ) :
              $delta = $i ? $vals[ $i ] - $vals[ $i - 1 ] : 0; ?>
              <circle class="dot" cx="<?php echo $p[0]; ?>" cy="<?php echo $p[1]; ?>" r="5" tabindex="0" role="img"
                data-year="<?php echo esc_attr( $years[ $i ] ); ?>" data-val="<?php echo (int) $vals[ $i ]; ?>" data-delta="<?php echo (int) $delta; ?>"
                aria-label="<?php echo esc_attr( $years[ $i ] . ': ' . $vals[ $i ] . ' out of 100' ); ?>"></circle>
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
              $q = $rpt( $i, (int) $sk_vals[ $i ] ); $l = $rpt( $i, 100, 16 );
              $anchor = $l[2] > 0.35 ? 'start' : ( $l[2] < -0.35 ? 'end' : 'middle' ); ?>
              <circle class="rd" cx="<?php echo $q[0]; ?>" cy="<?php echo $q[1]; ?>" r="4"/>
              <text x="<?php echo $l[0]; ?>" y="<?php echo $l[1] + 4; ?>" text-anchor="<?php echo $anchor; ?>"><?php echo esc_html( $sk_names[ $i ] . ' ' . (int) $sk_vals[ $i ] . '%' ); ?></text>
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
      <h2 class="section-title">Behind the <em>screen.</em></h2>
      <p class="section-lead">A few moments from late-night debugging and project days. Click a photo to enlarge.</p>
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

  <!-- TOOLBOX -->
  <section class="block container" id="toolbox">
    <div class="sec-head reveal">
      <p class="eyebrow">Toolbox</p>
      <h2 class="section-title">What I build <em>with.</em></h2>
      <p class="section-lead">The tools I reach for every day, and why they earned their place.</p>
    </div>
    <div class="tools">
      <?php foreach ( $tools as $t ) : ?>
        <article class="tool reveal">
          <div class="monogram" aria-hidden="true"><?php echo esc_html( $t['mono'] ); ?></div>
          <h4><?php echo esc_html( $t['name'] ); ?></h4>
          <span class="tag"><?php echo esc_html( $t['tag'] ); ?></span>
          <p><?php echo esc_html( $t['text'] ); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- FAQ -->
  <section class="block container" id="faq">
    <div class="split">
      <div class="split-side reveal">
        <p class="eyebrow">FAQ</p>
        <h2 class="section-title">Developer <em>thoughts.</em></h2>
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
      <h2 class="section-title">Have a system in <em>mind?</em></h2>
      <p>See my work online or get in touch. I am always happy to talk architecture, databases and clean code.</p>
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
const SB = <?php echo wp_json_encode( [
  'layers'  => $layers,
  'flows'   => $flows,
  'schema'  => $schema,
  'data'    => $data,
  'queries' => $queries,
  'debug'   => $debug,
] ); ?>;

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

  /* 5. Lab tabs */
  let stopFlow = () => {};
  const labTabs = $$('#labTabs button');
  labTabs.forEach(t => t.addEventListener('click', () => {
    labTabs.forEach(x => {
      const on = x === t;
      x.setAttribute('aria-selected', on ? 'true' : 'false');
      $('#' + x.dataset.pane).hidden = !on;
    });
    if (t.dataset.pane !== 'paneFlow') stopFlow();
  }));

  /* 6. Request flow explorer */
  const nodesEl = $('#flowNodes');
  if (nodesEl && SB.flows) {
    const keys = Object.keys(SB.flows);
    const tabsEl = $('#flowTabs'), list = $('#stepList'), note = $('#stepNote');
    const fPrev = $('#fPrev'), fNext = $('#fNext'), fReset = $('#fReset'), fPlay = $('#fPlay');
    let flow = keys[0], cur = 0, timer = null;
    const steps = () => SB.flows[flow].steps;

    const nodeMap = {};
    SB.layers.forEach(l => {
      const n = document.createElement('div');
      n.className = 'node'; n.textContent = l[1];
      const s = document.createElement('small'); s.textContent = l[2]; n.appendChild(s);
      nodesEl.appendChild(n); nodeMap[l[0]] = n;
    });

    function render() {
      const seen = new Set(steps().slice(0, cur).map(s => s[0]));
      const active = cur ? steps()[cur - 1][0] : null;
      Object.keys(nodeMap).forEach(k => {
        nodeMap[k].classList.toggle('on', k === active);
        nodeMap[k].classList.toggle('seen', k !== active && seen.has(k));
      });
      $$('button', list).forEach((el, i) => el.setAttribute('aria-current', i === cur - 1 ? 'true' : 'false'));
      note.textContent = cur ? (cur + '. ' + steps()[cur - 1][1] + ' — ' + steps()[cur - 1][2]) : 'Press Play or choose a step to begin.';
      fPrev.disabled = fReset.disabled = cur === 0; fNext.disabled = cur === steps().length;
    }
    function go(n) { cur = Math.max(0, Math.min(steps().length, n)); render(); }
    function stop() { clearInterval(timer); timer = null; fPlay.textContent = 'Play'; }
    stopFlow = stop;
    function play() {
      if (cur === steps().length) go(0);
      fPlay.textContent = 'Pause';
      timer = setInterval(() => { if (cur >= steps().length) return stop(); go(cur + 1); }, 1800);
    }
    function buildFlow() {
      const f = SB.flows[flow];
      $('#flName').textContent = f.name; $('#flDesc').textContent = f.desc;
      list.textContent = '';
      f.steps.forEach((s, i) => {
        const li = document.createElement('li'), btn = document.createElement('button');
        btn.type = 'button'; btn.textContent = (i + 1) + '. ' + s[1];
        btn.addEventListener('click', () => { stop(); go(i + 1); });
        li.appendChild(btn); list.appendChild(li);
      });
      $$('button', tabsEl).forEach(t => t.setAttribute('aria-selected', t.dataset.key === flow ? 'true' : 'false'));
      cur = 0; render();
    }
    keys.forEach(k => {
      const t = document.createElement('button');
      t.type = 'button'; t.setAttribute('role', 'tab'); t.dataset.key = k; t.textContent = SB.flows[k].label;
      t.addEventListener('click', () => { stop(); flow = k; buildFlow(); });
      tabsEl.appendChild(t);
    });
    fPlay.addEventListener('click', () => timer ? stop() : play());
    fNext.addEventListener('click', () => { stop(); go(cur + 1); });
    fPrev.addEventListener('click', () => { stop(); go(cur - 1); });
    fReset.addEventListener('click', () => { stop(); go(0); });
    $('#paneFlow').addEventListener('keydown', e => {
      if (e.target.closest('#flowTabs')) return;
      if (e.key === 'ArrowRight') { e.preventDefault(); stop(); go(cur + 1); }
      if (e.key === 'ArrowLeft')  { e.preventDefault(); stop(); go(cur - 1); }
    });
    buildFlow();
  }

  /* 7. SQL playground (queries really run against the in-memory tables) */
  const schemaBox = $('#schemaBox');
  if (schemaBox && SB.queries) {
    const D = SB.data, Q = SB.queries, qKeys = Object.keys(Q);
    const byId = (arr, id) => arr.find(x => x.id === id);
    const RUN = {
      active: () => ({
        cols: ['name', 'title', 'due_date'],
        rows: D.loans.filter(l => !l.returned)
          .sort((a, b) => a.due_date < b.due_date ? -1 : a.due_date > b.due_date ? 1 : 0)
          .map(l => [byId(D.users, l.user_id).name, byId(D.books, l.book_id).title, l.due_date])
      }),
      perstudent: () => ({
        cols: ['name', 'total'],
        rows: D.users.map(u => [u.name, D.loans.filter(l => l.user_id === u.id).length]).sort((a, b) => b[1] - a[1])
      }),
      available: () => ({
        cols: ['title', 'available'],
        rows: D.books.map(b => [b.title, b.copies - D.loans.filter(l => l.book_id === b.id && !l.returned).length])
      })
    };

    SB.schema.forEach(t => {
      const box = document.createElement('div'); box.className = 'tbl';
      const h = document.createElement('h4'); h.textContent = t.name; box.appendChild(h);
      const ul = document.createElement('ul');
      t.cols.forEach(c => {
        const li = document.createElement('li');
        const n = document.createElement('span'); n.textContent = c[0]; li.appendChild(n);
        if (c[1]) { const e = document.createElement('em'); e.textContent = c[1]; li.appendChild(e); }
        ul.appendChild(li);
      });
      box.appendChild(ul); schemaBox.appendChild(box);
    });

    const tabsEl = $('#queryTabs'), sqlEl = $('#qSql'), noteEl = $('#qNote'), resEl = $('#qRes'), countEl = $('#qCount');
    let q = qKeys[0];
    const esc = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const hl = sql => esc(sql).replace(/\b(LEFT JOIN|GROUP BY|ORDER BY|SELECT|FROM|JOIN|WHERE|COUNT|DESC|AND|ON|AS)\b/g, '<span class="k">$1</span>');

    function empty() {
      resEl.textContent = '';
      const d = document.createElement('div'); d.className = 'res-empty'; d.textContent = 'Press "Run query" to see the result.';
      resEl.appendChild(d); countEl.textContent = '';
    }
    function showQuery() {
      noteEl.textContent = Q[q].note; sqlEl.innerHTML = hl(Q[q].sql);
      $$('button', tabsEl).forEach(t => t.setAttribute('aria-selected', t.dataset.key === q ? 'true' : 'false'));
      empty();
    }
    function run() {
      const r = RUN[q](); resEl.textContent = '';
      const tb = document.createElement('table'); tb.className = 'res';
      const thead = document.createElement('thead'), hr = document.createElement('tr');
      r.cols.forEach(c => { const th = document.createElement('th'); th.textContent = c; hr.appendChild(th); });
      thead.appendChild(hr); tb.appendChild(thead);
      const tbody = document.createElement('tbody');
      r.rows.forEach(row => {
        const tr = document.createElement('tr');
        row.forEach(v => { const td = document.createElement('td'); td.textContent = v; tr.appendChild(td); });
        tbody.appendChild(tr);
      });
      tb.appendChild(tbody); resEl.appendChild(tb);
      countEl.textContent = r.rows.length + (r.rows.length === 1 ? ' row' : ' rows') + ' returned';
    }
    qKeys.forEach(k => {
      const t = document.createElement('button');
      t.type = 'button'; t.setAttribute('role', 'tab'); t.dataset.key = k; t.textContent = Q[k].label;
      t.addEventListener('click', () => { q = k; showQuery(); });
      tabsEl.appendChild(t);
    });
    $('#qRun').addEventListener('click', run);
    showQuery();
  }

  /* 8. Find-the-bug challenge */
  const codeEl = $('#dbgCode');
  if (codeEl && SB.debug) {
    const dbg = SB.debug, msg = $('#dbgMsg'), badge = $('#dbgBadge'), KEY = 'sb-debug-solved';
    let done = false; const wrong = new Set();
    const store = { get() { try { return localStorage.getItem(KEY) === '1'; } catch (e) { return false; } }, set() { try { localStorage.setItem(KEY, '1'); } catch (e) {} } };
    const mark = () => { badge.textContent = 'Solved ✓'; badge.classList.add('done'); };
    const say = (t, cls) => { msg.textContent = t; msg.className = 'move-note' + (cls ? ' ' + cls : ''); };
    function draw() {
      codeEl.textContent = '';
      dbg.lines.forEach((t, i) => {
        const b = document.createElement('button'); b.type = 'button'; b.disabled = done;
        b.className = 'cl' + (wrong.has(i) ? ' wrong' : '') + (done && i === dbg.bug ? ' fixed' : '');
        const n = document.createElement('i'); n.textContent = i + 1;
        const c = document.createElement('code'); c.textContent = (done && i === dbg.bug) ? dbg.fixed : t;
        b.appendChild(n); b.appendChild(c);
        b.setAttribute('aria-label', 'Line ' + (i + 1) + ': ' + t);
        b.addEventListener('click', () => pick(i));
        codeEl.appendChild(b);
      });
    }
    function pick(i) {
      if (done) return;
      if (i === dbg.bug) { done = true; say('✔ Found it! ' + dbg.solved, 'ok'); mark(); store.set(); }
      else { wrong.add(i); say('Not that one. ' + dbg.fb[i], 'bad'); }
      draw();
    }
    function reset() { done = false; wrong.clear(); say(dbg.prompt); draw(); }
    $('#dbgHint').addEventListener('click', () => { if (!done) say('Hint: ' + dbg.hint); });
    $('#dbgReset').addEventListener('click', reset);
    if (store.get()) mark();
    reset();
  }

  /* 9. Growth chart tooltip */
  const wrap = $('#chartWrap'), tip = $('#chartTip');
  if (wrap && tip) {
    const dots = $$('.dot', wrap);
    const show = d => {
      const delta = +d.dataset.delta, w = wrap.getBoundingClientRect(), r = d.getBoundingClientRect();
      tip.textContent = '';
      const b = document.createElement('b'); b.textContent = d.dataset.val + ' / 100';
      const s = document.createElement('span'); s.textContent = d.dataset.year;
      tip.appendChild(b); tip.appendChild(s);
      if (delta) { const e = document.createElement('em'); e.textContent = ' · +' + delta + ' vs previous year'; tip.appendChild(e); }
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