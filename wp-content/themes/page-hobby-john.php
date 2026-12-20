<?php
/**
 * Template Name: Hobby Detail Page - John (Ivan)
 * Template Post Type: page
 * Interactive 3D Edition v4 — switcher, count-up stats, lightbox, progress bar
 */
get_header();

$hobby_type = isset($_GET['type']) ? sanitize_key($_GET['type']) : 'chess';
$tpl = get_template_directory_uri() . '/assets/images/';

$hobby_data = [
    'chess' => [
        'title' => 'Chess',
        'icon' => '<path d="M19,22H5V20H19V22M17,10C17,7.24 14.76,5 12,5C9.24,5 7,7.24 7,10C7,12.03 8.21,13.77 10,14.58V17H14V14.58C15.79,13.77 17,12.03 17,10M12,3C15.87,3 19,6.13 19,10C19,12.41 17.71,14.53 15.78,15.71L16,17H8L8.22,15.71C6.29,14.53 5,12.41 5,10C5,6.13 8.13,3 12,3Z"/>',
        'desc' => 'I love playing chess because it teaches me strategy, patience, and critical thinking. Every move requires careful planning and anticipating your opponent\'s next step.',
        'quote' => '"Chess is the gymnasium of the mind."',
        'fun_facts' => [['num' => '1200+', 'label' => 'ELO Rating'], ['num' => '5+', 'label' => 'Years Playing'], ['num' => 'Sicilian', 'label' => 'Fave Defense']],
        'gallery' => [
            'https://images.unsplash.com/photo-1529699211952-734e80c4d42b?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1580541832626-2a7131ee809f?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1560174038-da43ac74f01b?q=80&w=800&auto=format&fit=crop'
        ]
    ],
    'basketball' => [
        'title' => 'Basketball',
        'icon' => '<path d="M12,2A10,10 0 0,1 22,12A10,10 0 0,1 12,22A10,10 0 0,1 2,12A10,10 0 0,1 12,2M12,4A8,8 0 0,0 4,12A8,8 0 0,0 12,20A8,8 0 0,0 20,12A8,8 0 0,0 12,4M12,6A6,6 0 0,1 18,12A6,6 0 0,1 12,18A6,6 0 0,1 6,12A6,6 0 0,1 12,6M12,8A4,4 0 0,0 8,12A4,4 0 0,0 12,16A4,4 0 0,0 16,12A4,4 0 0,0 12,8M12,10A2,2 0 0,1 14,12A2,2 0 0,1 12,14A2,2 0 0,1 10,12A2,2 0 0,1 12,10Z"/>',
        'desc' => 'Hitting the court is my way to stay active and build teamwork. The fast-paced nature of the game keeps me sharp and energized.',
        'quote' => '"Talent wins games, but teamwork and intelligence win championships."',
        'fun_facts' => [['num' => 'SG', 'label' => 'Position'], ['num' => '3pts', 'label' => 'Fave Shot'], ['num' => '4x', 'label' => 'Weekly Games']],
        'gallery' => [
            'https://images.unsplash.com/photo-1546519638-68e109498ffc?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1519861531473-9200262188bf?q=80&w=800&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1504450758481-7338eba7524a?q=80&w=800&auto=format&fit=crop'
        ]
    ],
    'listening-music' => [
        'title' => 'Listening Music',
        'icon' => '<path d="M12,3V13.55C11.41,13.21 10.73,13 10,13A3,3 0 0,0 7,16A3,3 0 0,0 10,19A3,3 0 0,0 13,16V7H17V5H12V3Z"/>',
        'desc' => 'Music is my escape. It helps me focus, relax, and get into the right mindset whether I am working, studying, or just chilling.',
        'quote' => '"Where words fail, music speaks."',
        'fun_facts' => [['num' => 'OPM', 'label' => 'Fave Genre'], ['num' => 'Lo-fi', 'label' => 'Fave Vibe'], ['num' => 'Daily', 'label' => 'Listening Habit']],
        'gallery' => [$tpl . 'lstng.png', $tpl . 'lstng1.png', $tpl . 'lsng2.png']
    ],
    'singing' => [
        'title' => 'Singing',
        'icon' => '<path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12C20,12.5 19.92,12.96 19.76,13.39C19.21,12.11 17.89,11.25 16.5,11.25C15.93,11.25 15.41,11.42 15,11.71C14.59,11.42 14.07,11.25 13.5,11.25C12.11,11.25 10.79,12.11 10.24,13.39C10.08,12.96 10,12.5 10,12A2,2 0 0,1 12,10C13.11,10 14,10.89 14,12C14,13.11 13.11,14 12,14A2,2 0 0,1 10,12C10,13.66 11.34,15 13,15C14.12,15 15.16,14.32 15.75,13.38C16.34,14.32 17.38,15 18.5,15C19.66,15 20.73,14.28 21.31,13.3C19.75,18.18 15.16,22 9,22A8,8 0 0,1 4,12A8,8 0 0,1 12,4Z"/>',
        'desc' => 'Singing is how I express myself when words are not enough. Whether it is in the shower or at a karaoke night, I always give it my all.',
        'quote' => '"The only thing better than singing is more singing."',
        'fun_facts' => [['num' => 'Pop', 'label' => 'Fave Genre'], ['num' => 'Alto', 'label' => 'Vocal Range'], ['num' => 'Karaoke', 'label' => 'Fave Activity']],
        'gallery' => [$tpl . 'ivansing.png', $tpl . 'ivansing2.png', $tpl . 'ivansing1.png']
    ],
    'blogger' => [
        'title' => 'Blogger',
        'icon' => '<path d="M19,3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,3 19,3M19,19H5V5H19V19M17,17H7V15H17V17M17,13H7V11H17V13M17,9H7V7H17V9Z"/>',
        'desc' => 'Writing is my creative outlet. I love sharing my thoughts, experiences, and technical knowledge through blog posts.',
        'quote' => '"The pen is mightier than the sword."',
        'fun_facts' => [['num' => 'Tech', 'label' => 'Main Niche'], ['num' => '20+', 'label' => 'Posts Written'], ['num' => 'Weekly', 'label' => 'Writing Goal']],
        'gallery' => [$tpl . 'blog.png', $tpl . 'blog1.png', $tpl . 'blog2.png']
    ],
    'tiktoker' => [
        'title' => 'Tiktoker',
        'icon' => '<path d="M16.6 5.82s.51.5 0 0A4.278 4.278 0 0 1 15.54 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48z"/>',
        'desc' => 'Creating short-form content is fun and challenging. It allows me to be creative, entertain people, and share my personality.',
        'quote' => '"Creativity takes courage."',
        'fun_facts' => [['num' => 'Comedy', 'label' => 'Main Content'], ['num' => '50+', 'label' => 'Videos Made'], ['num' => 'Daily', 'label' => 'Scroll Habit']],
        'gallery' => [$tpl . 'tiktok.png', $tpl . 'tiktok1.png', $tpl . 'tiktok2.png']
    ]
];

if (!isset($hobby_data[$hobby_type])) { $hobby_type = 'chess'; }
$data = $hobby_data[$hobby_type];

// Prev / next hobby (wraps around)
$keys = array_keys($hobby_data);
$pos  = array_search($hobby_type, $keys, true);
$prev = $keys[($pos - 1 + count($keys)) % count($keys)];
$next = $keys[($pos + 1) % count($keys)];
$page_url = get_permalink();
$hobby_url = function ($k) use ($page_url) { return esc_url(add_query_arg('type', $k, $page_url)); };
?>

<style>
/* ===== HOBBY PAGE — Interactive 3D Edition v4 ===== */
.hobby-page {
  --ivory:#F7F4EC; --paper:#FBFAF5; --ink:#14120E; --ink-3:#4A443A;
  --gold:#A8874E; --gold-2:#C4A566; --gold-3:#D4BC8B; --muted:#7A7266;
  --serif:'Fraunces',Georgia,serif; --sans:'Inter',system-ui,sans-serif;
  --ease:cubic-bezier(.22,.8,.2,1); --ease-out:cubic-bezier(.16,1,.3,1);
  --shadow-1: 0 1px 0 rgba(255,255,255,.9) inset, 0 -1px 0 rgba(168,135,78,.06) inset, 0 2px 4px rgba(20,18,14,.04), 0 8px 24px -8px rgba(20,18,14,.12), 0 20px 40px -20px rgba(20,18,14,.18);
  --shadow-2: 0 1px 0 rgba(255,255,255,.95) inset, 0 -1px 0 rgba(168,135,78,.1) inset, 0 4px 8px rgba(20,18,14,.06), 0 16px 40px -10px rgba(20,18,14,.18), 0 40px 80px -40px rgba(20,18,14,.24);
  background: var(--ivory); color: var(--ink); font-family: var(--sans);
  -webkit-font-smoothing: antialiased; overflow-x: clip; position: relative; min-height: 100vh;
}
.hobby-page a:focus-visible, .hobby-page button:focus-visible, .hobby-lb button:focus-visible {
  outline: 2px solid var(--gold); outline-offset: 3px; border-radius: 12px;
}
.hobby-page::before {
  content: ""; position: fixed; inset: 0; pointer-events: none; z-index: 0;
  background:
    radial-gradient(600px 400px at 15% 5%, rgba(196,165,102,.10), transparent 70%),
    radial-gradient(500px 400px at 85% 10%, rgba(212,188,139,.10), transparent 70%),
    radial-gradient(700px 500px at 50% 100%, rgba(196,165,102,.06), transparent 70%);
}
.hobby-page .container { max-width: 1100px; margin: 0 auto; padding: 0 clamp(24px, 6vw, 96px); position: relative; z-index: 2; }

/* Scroll progress */
.hobby-progress { position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 9999; transform-origin: 0 50%; transform: scaleX(0);
  background: linear-gradient(90deg, var(--gold), var(--gold-2), var(--gold-3)); }

/* Cursor glow + orbs */
.cursor-glow { position: fixed; width: 400px; height: 400px; border-radius: 50%; top: 0; left: 0;
  background: radial-gradient(circle, rgba(168,135,78,.12), transparent 70%); pointer-events: none; z-index: 1; will-change: transform; }
.hobby-orb { position: absolute; border-radius: 50%; pointer-events: none; z-index: 1; filter: blur(2px);
  background: radial-gradient(circle at 35% 30%, rgba(255,255,255,.45), rgba(196,165,102,.35) 40%, transparent 72%);
  animation: floatOrb 22s infinite ease-in-out;
  translate: calc(var(--px,0) * var(--depth,30) * 1px) calc(var(--py,0) * var(--depth,30) * 1px + var(--sy,0) * var(--sdepth,-.08) * 1px); }
.hobby-orb.o1{width:300px;height:300px;top:10%;right:10%;--depth:-40;--sdepth:-.14}
.hobby-orb.o2{width:160px;height:160px;bottom:20%;right:25%;--depth:60;--sdepth:-.06;animation-delay:6s}
.hobby-orb.o3{width:200px;height:200px;top:40%;left:5%;--depth:-20;--sdepth:-.1;animation-delay:12s}
@keyframes floatOrb { 0%,100%{transform:translate(0,0) scale(1);opacity:.35} 50%{transform:translate(30px,-40px) scale(1.15);opacity:.65} }

/* Tilt + glare */
.hobby-page [data-tilt]{position:relative;transform-style:preserve-3d}
.hobby-page [data-tilt]::after{ content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:2;
  background:radial-gradient(420px circle at var(--mx,50%) var(--my,50%),rgba(255,255,255,.6),transparent 60%); opacity:0;transition:opacity .5s var(--ease); }
.hobby-page [data-tilt]:hover::after{opacity:.65}
.hobby-tilt [data-tilt]{ transition-property:box-shadow,background,border-color,color,opacity !important; will-change:transform; }

/* Hero */
.hobby-hero { padding: clamp(160px, 18vw, 240px) 0 clamp(64px, 8vw, 110px); text-align: center; position: relative; }
.hobby-hero .container { translate: 0 calc(var(--sy,0) * .1px); opacity: calc(1 - var(--sy,0) * .0006); }
.back-link { position: absolute; top: clamp(100px, 12vw, 140px); left: clamp(24px, 6vw, 96px); z-index: 10;
  display: inline-flex; align-items: center; gap: 8px; font-size: .78rem; font-weight: 600; letter-spacing: .08em;
  color: var(--muted); text-decoration: none; transition: color .3s, transform .3s; }
.back-link:hover { color: var(--gold); transform: translateX(-4px); }
.hobby-icon-large { width: 150px; height: 150px; margin: 0 auto 48px; display: grid; place-items: center; border-radius: 36px; color: var(--gold);
  background: linear-gradient(160deg, rgba(255,255,255,.95), rgba(247,244,236,.7)); border: 1px solid rgba(255,255,255,.9);
  box-shadow: var(--shadow-2), inset 0 0 40px rgba(196,165,102,.15); position: relative; transform-style: preserve-3d; animation: floatIcon 6s ease-in-out infinite; }
.hobby-icon-large::before { content: ""; position: absolute; inset: 12px; border-radius: 24px; border: 1px solid rgba(168,135,78,.15); pointer-events: none; }
.hobby-icon-large svg { width: 72px; height: 72px; fill: currentColor; filter: drop-shadow(0 6px 16px rgba(168,135,78,.4)); }
@keyframes floatIcon { 0%,100%{transform:translateY(0) rotateX(0) rotateY(0)} 50%{transform:translateY(-15px) rotateX(8deg) rotateY(-8deg)} }
.hobby-hero h1 { font-family: var(--serif); font-weight: 300; font-size: clamp(3rem, 7vw, 6rem); line-height: 1.05; letter-spacing: -.03em; margin: 0 0 24px; }
.hobby-hero h1 em, .hobby-content-section h2 em { font-style: italic; background: linear-gradient(135deg, #8f6f3a, var(--gold), var(--gold-2), var(--gold-3));
  -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent; }
.hobby-hero .desc { font-size: 1.15rem; font-weight: 300; line-height: 1.85; color: var(--ink-3); max-width: 650px; margin: 0 auto; }

/* Hobby switcher (sticky) */
.hobby-switch { position: sticky; top: 84px; z-index: 40; padding: 0 0 clamp(48px, 6vw, 80px); display: flex; justify-content: center; pointer-events: none; }
.hobby-switch nav { pointer-events: auto; display: flex; gap: 4px; padding: 6px; max-width: calc(100vw - 32px); overflow-x: auto; scrollbar-width: none;
  border-radius: 999px; background: rgba(251,250,245,.78); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
  border: 1px solid rgba(255,255,255,.8); box-shadow: var(--shadow-1); }
.hobby-switch nav::-webkit-scrollbar { display: none; }
.hobby-switch a { flex: none; padding: 10px 18px; border-radius: 999px; font-size: .84rem; font-weight: 500; color: var(--ink-3);
  text-decoration: none; transition: background .3s var(--ease), color .3s, box-shadow .3s; }
.hobby-switch a:hover { color: var(--ink); background: rgba(168,135,78,.1); }
.hobby-switch a[aria-current="page"] { color: #fff; background: linear-gradient(135deg, #8f6f3a, var(--gold-2)); box-shadow: 0 6px 16px -6px rgba(143,111,58,.6); }

/* Stats */
.hobby-stats { padding: 0 0 clamp(80px, 10vw, 120px); }
.stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; max-width: 800px; margin: 0 auto; }
.stat-box { position: relative; text-align: center; padding: 32px 20px; border-radius: 20px;
  background: linear-gradient(180deg, rgba(255,255,255,.9), rgba(247,244,236,.65)); border: 1px solid rgba(255,255,255,.7);
  box-shadow: var(--shadow-1); transition: box-shadow .4s var(--ease); transform-style: preserve-3d; }
.stat-box:hover { box-shadow: var(--shadow-2); }
.stat-box .num { font-family: var(--serif); font-size: clamp(2.2rem, 4vw, 3rem); display: block; line-height: 1; font-variant-numeric: tabular-nums; }
.stat-box .label { font-size: .8rem; font-weight: 500; letter-spacing: .06em; color: var(--muted); margin-top: 12px; display: block; }

/* Quote */
.hobby-quote-section { padding: 0 0 clamp(80px, 10vw, 140px); }
.hobby-quote-box { padding: clamp(48px, 6vw, 80px) clamp(24px, 4vw, 60px); border-radius: 32px; text-align: center; position: relative; overflow: hidden;
  background: linear-gradient(135deg, #14120E, #1a1712); box-shadow: 0 1px 0 rgba(255,255,255,.05) inset, 0 30px 80px -20px rgba(20,18,14,.4);
  transform: perspective(1400px) rotateX(calc(var(--p,0) * 3deg)) scale(calc(1 - var(--p,0) * var(--p,0) * .02)); will-change: transform; }
.hobby-quote-box::before { content: ""; position: absolute; top: 50%; left: 50%; width: 80%; height: 80%; transform: translate(-50%,-50%); pointer-events: none;
  background: radial-gradient(circle, rgba(196,165,102,.15), transparent 70%); }
.hobby-quote-box blockquote { position: relative; z-index: 2; font-family: var(--serif); font-weight: 300; font-size: clamp(1.8rem, 4vw, 3rem);
  line-height: 1.3; letter-spacing: -.02em; margin: 0; color: var(--ivory); }

/* Gallery (buttons open lightbox) */
.hobby-gallery { padding: 0 0 clamp(100px, 12vw, 160px); }
.gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.gallery-item { position: relative; aspect-ratio: 4/5; border-radius: 20px; overflow: hidden; padding: 0; cursor: zoom-in; font: inherit;
  background: var(--paper); border: 1px solid rgba(255,255,255,.8); box-shadow: var(--shadow-1); transition: box-shadow .5s var(--ease); }
.gallery-item::before { content: ""; position: absolute; inset: 10px; border: 1px solid rgba(168,135,78,.15); border-radius: 12px; pointer-events: none; z-index: 2; transition: border-color .4s; }
.gallery-item:hover { box-shadow: var(--shadow-2); }
.gallery-item:hover::before { border-color: rgba(168,135,78,.4); }
.gallery-item img { width: 100%; height: 100%; object-fit: cover; display: block; filter: grayscale(30%);
  transition: transform 1s var(--ease-out), filter .8s; translate: calc(var(--nx,0) * 8px) calc(var(--ny,0) * 8px); }
.gallery-item:hover img { transform: scale(1.05); filter: grayscale(0); }
.gallery-item .zoom { position: absolute; right: 18px; bottom: 18px; z-index: 3; width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center;
  background: rgba(255,255,255,.9); color: var(--gold); box-shadow: var(--shadow-1); opacity: 0; transform: translateY(8px); transition: opacity .3s, transform .3s var(--ease-out); }
.gallery-item:hover .zoom, .gallery-item:focus-visible .zoom { opacity: 1; transform: none; }
.gallery-item.broken { display: grid; place-items: center; color: var(--muted); font-size: .85rem; }

/* Content panel */
.hobby-content-section { padding: 0 0 clamp(80px, 10vw, 120px); }
.glass-panel { padding: clamp(40px, 6vw, 64px); border-radius: 24px; position: relative; backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
  background: linear-gradient(180deg, rgba(255,255,255,.75), rgba(247,244,236,.55)); border: 1px solid rgba(255,255,255,.7); box-shadow: var(--shadow-1);
  transform: perspective(1400px) rotateX(calc(var(--p,0) * 3deg)) scale(calc(1 - var(--p,0) * var(--p,0) * .02)); will-change: transform; }
.glass-panel::before { content: ""; position: absolute; left: 0; top: 40px; bottom: 40px; width: 3px; border-radius: 3px;
  background: linear-gradient(180deg, var(--gold), var(--gold-2)); box-shadow: 0 0 12px rgba(196,165,102,.6); }
.hobby-content-section h2 { font-family: var(--serif); font-weight: 300; font-size: clamp(2.2rem, 4vw, 3.2rem); line-height: 1.1; letter-spacing: -.02em; margin: 0 0 32px; padding-left: clamp(16px, 3vw, 32px); }
.hobby-content-section p { font-size: 1.1rem; font-weight: 300; line-height: 1.9; color: var(--ink-3); margin: 0 0 24px; padding-left: clamp(16px, 3vw, 32px); max-width: 68ch; }
.hobby-content-section p:last-child { margin-bottom: 0; }

/* Prev / next hobby */
.hobby-pager { padding: 0 0 clamp(100px, 12vw, 160px); }
.pager-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.pager-card { display: flex; flex-direction: column; gap: 6px; padding: 28px 32px; border-radius: 20px; text-decoration: none; color: var(--ink);
  background: linear-gradient(180deg, rgba(255,255,255,.9), rgba(247,244,236,.65)); border: 1px solid rgba(255,255,255,.7); box-shadow: var(--shadow-1);
  transition: transform .4s var(--ease-out), box-shadow .4s var(--ease); }
.pager-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-2); }
.pager-card small { font-size: .8rem; color: var(--muted); }
.pager-card strong { font-family: var(--serif); font-weight: 300; font-size: 1.7rem; letter-spacing: -.02em; }
.pager-card.next { text-align: right; }

/* Lightbox */
.hobby-lb { position: fixed; inset: 0; z-index: 10000; display: grid; place-items: center; background: rgba(20,18,14,.88);
  backdrop-filter: blur(10px); opacity: 0; visibility: hidden; transition: opacity .35s var(--ease), visibility .35s; }
.hobby-lb.open { opacity: 1; visibility: visible; }
.hobby-lb img { max-width: min(92vw, 1000px); max-height: 82vh; border-radius: 16px; box-shadow: 0 40px 100px rgba(0,0,0,.5);
  transform: scale(.96); transition: transform .45s var(--ease-out), opacity .25s; }
.hobby-lb.open img { transform: none; }
.hobby-lb img.swap { opacity: 0; }
.hobby-lb button { position: absolute; display: grid; place-items: center; width: 48px; height: 48px; border-radius: 50%; border: 1px solid rgba(255,255,255,.2);
  background: rgba(255,255,255,.08); color: #fff; cursor: pointer; transition: background .3s, transform .3s; }
.hobby-lb button:hover { background: rgba(196,165,102,.4); transform: scale(1.08); }
.hobby-lb .lb-close { top: 24px; right: 24px; } .hobby-lb .lb-prev { left: 24px; top: 50%; margin-top: -24px; } .hobby-lb .lb-next { right: 24px; top: 50%; margin-top: -24px; }
.hobby-lb .lb-count { position: absolute; bottom: 28px; left: 0; right: 0; text-align: center; color: rgba(255,255,255,.75); font-size: .85rem; letter-spacing: .08em; }

/* ===== v5 additions ===== */
.hobby-progress,.hobby-lb,.hobby-rail,.hobby-toast,.hobby-ring{--gold:#A8874E;--gold-2:#C4A566;--gold-3:#D4BC8B;--ink:#14120E;--ivory:#F7F4EC;--sans:'Inter',system-ui,sans-serif;--ease:cubic-bezier(.22,.8,.2,1);--ease-out:cubic-bezier(.16,1,.3,1)}
.hobby-page section[id]{scroll-margin-top:80px}
.hobby-page .back-link{transition:translate .35s var(--ease-out),color .3s,transform .3s}

/* Cursor ring */
.hobby-ring{position:fixed;top:0;left:0;width:36px;height:36px;margin:-18px 0 0 -18px;border-radius:50%;border:1.5px solid var(--gold);pointer-events:none;z-index:10001;opacity:0;
  transition:width .3s var(--ease),height .3s var(--ease),margin .3s var(--ease),background .3s,opacity .3s}
.hobby-ring.on{opacity:.9}
.hobby-ring.hot{width:64px;height:64px;margin:-32px 0 0 -32px;background:rgba(196,165,102,.16)}
.hobby-ring i{position:absolute;left:50%;top:50%;width:4px;height:4px;margin:-2px;border-radius:50%;background:var(--gold)}

/* Hero title: word-by-word rise */
.hobby-js .hobby-hero h1.split .ch{display:inline-block;opacity:0;transform:translateY(.45em) rotateX(-50deg);filter:blur(8px);transform-origin:50% 100%}
.hobby-js .hobby-hero h1.split.in .ch{opacity:1;transform:none;filter:none;
  transition:opacity .9s var(--ease-out) calc(var(--i)*110ms + 250ms),transform 1s var(--ease-out) calc(var(--i)*110ms + 250ms),filter .9s var(--ease-out) calc(var(--i)*110ms + 250ms)}
.hobby-hero h1.split em{background:none;-webkit-text-fill-color:currentColor;color:inherit}
.hobby-hero h1.split em .ch{background:linear-gradient(135deg,#8f6f3a,var(--gold),var(--gold-2),var(--gold-3));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent}

/* Quote: words light up as you scroll */
.hobby-quote-box blockquote .w{opacity:.22;transition:opacity .5s var(--ease)}
.hobby-quote-box blockquote .w.on{opacity:1}

/* Section rail */
.hobby-rail{position:fixed;right:22px;top:50%;transform:translateY(-50%);z-index:60;display:flex;flex-direction:column;gap:16px}
.hobby-rail a{position:relative;width:10px;height:10px;border-radius:50%;border:1.5px solid var(--gold);transition:background .3s,transform .3s var(--ease-out)}
.hobby-rail a::after{content:"";position:absolute;inset:-8px}
.hobby-rail a.on{background:var(--gold);transform:scale(1.35)}
.hobby-rail a:focus-visible{outline:2px solid var(--gold);outline-offset:4px}
.hobby-rail a span{position:absolute;right:24px;top:50%;transform:translate(6px,-50%);padding:5px 11px;border-radius:8px;background:var(--ink);color:var(--ivory);font:500 .75rem var(--sans);white-space:nowrap;opacity:0;pointer-events:none;transition:opacity .25s,transform .25s var(--ease-out)}
.hobby-rail a:hover span,.hobby-rail a:focus-visible span{opacity:1;transform:translate(0,-50%)}
@media(max-width:1100px){.hobby-rail{display:none}}

/* Actions */
.hobby-actions{padding:0 0 clamp(48px,6vw,72px)}
.actions-row{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:14px}
.act-btn{display:inline-flex;align-items:center;gap:10px;padding:14px 26px;border-radius:999px;font:500 .95rem var(--sans);color:var(--ink);cursor:pointer;
  background:linear-gradient(180deg,rgba(255,255,255,.95),rgba(247,244,236,.7));border:1px solid rgba(168,135,78,.25);box-shadow:var(--shadow-1);
  transition:translate .35s var(--ease-out),box-shadow .3s,background .3s,color .3s,border-color .3s}
.act-btn:hover{box-shadow:var(--shadow-2);border-color:rgba(168,135,78,.5)}
.act-btn svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2;transition:fill .3s,transform .4s var(--ease-out)}
.act-btn[aria-pressed="true"]{color:#fff;border-color:transparent;background:linear-gradient(135deg,#8f6f3a,var(--gold-2))}
.act-btn[aria-pressed="true"] svg{fill:currentColor;transform:scale(1.15)}
.actions-hint{width:100%;text-align:center;margin:6px 0 0;font-size:.82rem;color:var(--muted)}
@media(hover:none){.actions-hint{display:none}}
.hobby-spark{position:fixed;width:7px;height:7px;margin:-3.5px;border-radius:50%;background:#C4A566;pointer-events:none;z-index:10002}
.hobby-toast{position:fixed;left:50%;bottom:28px;z-index:10003;padding:12px 22px;border-radius:999px;background:var(--ink);color:var(--ivory);font:500 .88rem var(--sans);
  box-shadow:0 16px 40px -10px rgba(20,18,14,.5);opacity:0;transform:translate(-50%,16px);pointer-events:none;transition:opacity .3s,transform .4s var(--ease-out)}
.hobby-toast.show{opacity:1;transform:translate(-50%,0)}
.hobby-leaving .hobby-page{opacity:0;transition:opacity .26s var(--ease)}

/* Lightbox: filmstrip + zoom */
.hobby-lb>img{max-height:66vh;cursor:zoom-in}
.hobby-lb.open img.zoom{transform:scale(2);cursor:zoom-out}
.hobby-lb .lb-count{top:32px;bottom:auto;left:32px;right:auto;text-align:left}
.lb-thumbs{position:absolute;bottom:24px;left:0;right:0;display:flex;justify-content:center;gap:10px}
.hobby-lb .lb-thumbs button{position:relative;width:60px;height:60px;border-radius:12px;overflow:hidden;padding:0;opacity:.5;border:2px solid transparent;transition:opacity .3s,border-color .3s,transform .3s}
.hobby-lb .lb-thumbs button.on{opacity:1;border-color:var(--gold-2)}
.hobby-lb .lb-thumbs img{max-width:none;max-height:none;width:100%;height:100%;object-fit:cover;border-radius:0;box-shadow:none;transform:none;cursor:pointer}

/* Reveal */
.hobby-js .reveal { opacity: 0; transform-origin: 50% 100%; }
.hobby-js .reveal.in { opacity: 1; animation: revealIn 1.15s var(--ease-out) var(--d,0ms) backwards; }
@keyframes revealIn { from { opacity: 0; translate: 0 46px; rotate: 1 0 0 14deg; scale: .96; } to { opacity: 1; translate: 0 0; rotate: 1 0 0 0deg; scale: 1; } }

@media (max-width: 900px) { .gallery-grid, .stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 768px) {
  .cursor-glow, .hobby-orb { display: none; }
  .back-link { top: 90px; }
  .gallery-grid, .stats-grid, .pager-grid { grid-template-columns: 1fr; }
  .glass-panel::before { display: none; }
  .hobby-content-section h2, .hobby-content-section p { padding-left: 0; }
  .hobby-switch { top: 70px; }
  .gallery-item .zoom { opacity: 1; transform: none; }
  .hobby-lb .lb-prev { left: 10px; } .hobby-lb .lb-next { right: 10px; }
}
@media (prefers-reduced-motion: reduce) {
  .hobby-page *, .hobby-page *::before, .hobby-page *::after, .hobby-lb, .hobby-lb * { animation: none !important; transition: none !important; }
  .hobby-js .reveal { opacity: 1; }
  .hobby-quote-box, .glass-panel { transform: none; }
  .hobby-orb, .cursor-glow { display: none; }
}
</style>

<div class="hobby-progress" id="hobbyProgress" aria-hidden="true"></div>
<div class="cursor-glow" id="hobbyCursorGlow" aria-hidden="true"></div>
<div class="hobby-ring" id="hobbyRing" aria-hidden="true"><i></i></div>
<div class="hobby-toast" id="hobbyToast" role="status" aria-live="polite"></div>
<nav class="hobby-rail" aria-label="Page sections">
  <a href="#top"><span>Intro</span></a><a href="#stats"><span>Numbers</span></a><a href="#quote"><span>Quote</span></a><a href="#gallery"><span>Photos</span></a><a href="#story"><span>Story</span></a>
</nav>

<main class="hobby-page">
  <a href="<?php echo esc_url(home_url('/friends/john/')); ?>" class="back-link" data-magnet>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    Back to Ivan
  </a>

  <section class="hobby-hero" id="top">
    <div class="hobby-orb o1"></div><div class="hobby-orb o2"></div><div class="hobby-orb o3"></div>
    <div class="container">
      <div class="hobby-icon-large reveal" data-tilt="8">
        <svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $data['icon']; ?></svg>
      </div>
      <h1 class="reveal">
        <?php
          $title_parts = explode(' ', $data['title']);
          echo esc_html($title_parts[0]);
          if (isset($title_parts[1])) echo ' <em>' . esc_html($title_parts[1]) . '</em>';
        ?>
      </h1>
      <p class="desc reveal"><?php echo esc_html($data['desc']); ?></p>
    </div>
  </section>

  <!-- Hobby switcher -->
  <div class="hobby-switch">
    <nav aria-label="Switch hobby">
      <?php foreach ($hobby_data as $k => $h) : ?>
        <a href="<?php echo $hobby_url($k); ?>"<?php if ($k === $hobby_type) echo ' aria-current="page"'; ?>><?php echo esc_html($h['title']); ?></a>
      <?php endforeach; ?>
    </nav>
  </div>

  <section class="hobby-stats" id="stats">
    <div class="container">
      <div class="stats-grid">
        <?php foreach ($data['fun_facts'] as $index => $fact) : ?>
          <div class="stat-box reveal" data-tilt="5" style="transition-delay: <?php echo (int) ($index * 100); ?>ms;">
            <span class="num" data-count><?php echo esc_html($fact['num']); ?></span>
            <span class="label"><?php echo esc_html($fact['label']); ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="hobby-quote-section" id="quote">
    <div class="container">
      <div class="hobby-quote-box reveal" data-scroll3d>
        <blockquote><?php echo esc_html($data['quote']); ?></blockquote>
      </div>
    </div>
  </section>

  <section class="hobby-gallery" id="gallery">
    <div class="container">
      <div class="gallery-grid">
        <?php foreach ($data['gallery'] as $index => $img_url) : ?>
          <button type="button" class="gallery-item reveal" data-tilt="6" data-index="<?php echo (int) $index; ?>"
                  aria-label="Open photo <?php echo (int) ($index + 1); ?> of <?php echo count($data['gallery']); ?>"
                  style="transition-delay: <?php echo (int) ($index * 100); ?>ms;">
            <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($data['title']); ?> photo <?php echo (int) ($index + 1); ?>" loading="lazy">
            <span class="zoom" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="hobby-content-section" id="story">
    <div class="container">
      <div class="glass-panel reveal" data-scroll3d>
        <h2>Why I <em>love</em> it.</h2>
        <p>This hobby is more than just something I do during my free time; it has become one of the things I genuinely enjoy. It gives me a chance to step away from my daily responsibilities, relax, and clear my mind, especially after spending hours working on technical tasks and projects. Whether I spend time doing it with friends or on my own, it helps me feel refreshed and enjoy the moment.</p>
        <p>Through this hobby, I have learned to be patient, stay dedicated, and appreciate the value of having time for myself. It reminds me that life is not always about work, deadlines, and responsibilities. Sometimes, taking a break and doing something you enjoy is just as important for maintaining a healthy and balanced life.</p>
      </div>
    </div>
  </section>

  <section class="hobby-actions">
    <div class="container">
      <div class="actions-row reveal">
        <button type="button" class="act-btn" id="hobbyLike" aria-pressed="false" data-magnet>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg><span>Appreciate this</span>
        </button>
        <button type="button" class="act-btn" id="hobbyShare" data-magnet>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12v7a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-7M16 6l-4-4-4 4M12 2v13"/></svg><span>Share</span>
        </button>
        <p class="actions-hint">Tip: press the left or right arrow key to switch hobbies.</p>
      </div>
    </div>
  </section>

  <!-- Prev / next hobby -->
  <section class="hobby-pager">
    <div class="container">
      <div class="pager-grid">
        <a class="pager-card reveal" href="<?php echo $hobby_url($prev); ?>"><small>Previous hobby</small><strong><?php echo esc_html($hobby_data[$prev]['title']); ?></strong></a>
        <a class="pager-card next reveal" href="<?php echo $hobby_url($next); ?>"><small>Next hobby</small><strong><?php echo esc_html($hobby_data[$next]['title']); ?></strong></a>
      </div>
    </div>
  </section>
</main>

<!-- Lightbox -->
<div class="hobby-lb" id="hobbyLb" role="dialog" aria-modal="true" aria-label="Photo viewer" aria-hidden="true">
  <button type="button" class="lb-close" aria-label="Close"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
  <button type="button" class="lb-prev" aria-label="Previous photo"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button>
  <img src="" alt="">
  <button type="button" class="lb-next" aria-label="Next photo"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg></button>
  <div class="lb-count" aria-live="polite"></div>
  <div class="lb-thumbs"></div>
</div>

<script>
(function () {
  'use strict';
  var root = document.documentElement;
  root.classList.add('hobby-js');

  var reduce  = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var rich    = matchMedia('(hover: hover) and (pointer: fine)').matches && matchMedia('(min-width: 769px)').matches && !reduce;
  if (rich) root.classList.add('hobby-tilt');

  var $  = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var lerp  = function (a, b, t) { return a + (b - a) * t; };
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };

  /* 1. Count-up for stats like "1200+", "5+", "4x" */
  function countUp(el) {
    var m = el.textContent.trim().match(/^(\d+)(.*)$/);
    if (!m || reduce) return;
    var end = parseInt(m[1], 10), suffix = m[2], t0 = null, dur = 1400;
    (function step(t) {
      if (t0 === null) t0 = t;
      var k = clamp((t - t0) / dur, 0, 1), e = 1 - Math.pow(1 - k, 4);
      el.textContent = Math.round(end * e) + suffix;
      if (k < 1) requestAnimationFrame(step);
    })(performance.now());
  }

  /* 2. Reveal */
  var io = new IntersectionObserver(function (entries) {
    entries.filter(function (e) { return e.isIntersecting; }).forEach(function (entry, i) {
      var el = entry.target;
      el.style.setProperty('--d', (reduce ? 0 : i * 90) + 'ms');
      el.classList.add('in');
      var n = $('[data-count]', el);
      if (n) setTimeout(function () { countUp(n); }, reduce ? 0 : i * 90 + 250);
      io.unobserve(el);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });
  $$('.reveal').forEach(function (el) { io.observe(el); });

  /* 3. Scroll: progress bar, hero parallax, scroll-linked 3D */
  var fillQuote = function () {};
  var hero = $('.hobby-hero'), bar = $('#hobbyProgress'), s3d = $$('[data-scroll3d]'), ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () {
      var y = window.scrollY || root.scrollTop, vh = innerHeight;
      var max = root.scrollHeight - vh; fillQuote(vh);
      bar.style.transform = 'scaleX(' + (max > 0 ? clamp(y / max, 0, 1) : 0).toFixed(4) + ')';
      if (!reduce) {
        if (hero && y < vh * 1.3) hero.style.setProperty('--sy', y.toFixed(1));
        s3d.forEach(function (el) {
          var r = el.getBoundingClientRect();
          if (r.bottom < -200 || r.top > vh + 200) return;
          el.style.setProperty('--p', clamp((r.top + r.height / 2 - vh / 2) / vh, -1, 1).toFixed(3));
        });
      }
      ticking = false;
    });
  }
  addEventListener('scroll', onScroll, { passive: true });
  addEventListener('resize', onScroll);
  onScroll();

  /* 4. Cursor glow + hero parallax */
  if (rich) {
    var glow = $('#hobbyCursorGlow');
    var gx = innerWidth / 2, gy = innerHeight / 2, mx = gx, my = gy, tx = 0, ty = 0, cx = 0, cy = 0;
    document.addEventListener('pointermove', function (e) { mx = e.clientX; my = e.clientY; });
    if (hero) {
      hero.addEventListener('pointermove', function (e) {
        var r = hero.getBoundingClientRect();
        tx = (e.clientX - r.left) / r.width - 0.5; ty = (e.clientY - r.top) / r.height - 0.5;
      });
      hero.addEventListener('pointerleave', function () { tx = 0; ty = 0; });
    }
    (function loop() {
      gx = lerp(gx, mx, 0.08); gy = lerp(gy, my, 0.08);
      glow.style.transform = 'translate3d(' + (gx - 200).toFixed(1) + 'px,' + (gy - 200).toFixed(1) + 'px,0)';
      cx = lerp(cx, tx, 0.06); cy = lerp(cy, ty, 0.06);
      if (hero && (Math.abs(cx - tx) > 0.0005 || Math.abs(cy - ty) > 0.0005)) {
        hero.style.setProperty('--px', cx.toFixed(4)); hero.style.setProperty('--py', cy.toFixed(4));
      }
      requestAnimationFrame(loop);
    })();
  }

  /* 5. 3D tilt + glare */
  if (rich) {
    $$('[data-tilt]').forEach(function (el) {
      var max = parseFloat(el.getAttribute('data-tilt')) || 5;
      var rx = 0, ry = 0, l = 0, trx = 0, tryy = 0, tl = 0, raf = 0;
      function frame() {
        rx = lerp(rx, trx, 0.14); ry = lerp(ry, tryy, 0.14); l = lerp(l, tl, 0.14);
        el.style.transform = 'perspective(1000px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) translateY(' + (-l).toFixed(2) + 'px)';
        if (Math.abs(rx - trx) + Math.abs(ry - tryy) + Math.abs(l - tl) > 0.01) raf = requestAnimationFrame(frame);
        else { raf = 0; if (tl === 0) el.style.transform = ''; }
      }
      function kick() { if (!raf) raf = requestAnimationFrame(frame); }
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect(), px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
        tryy = (px - 0.5) * max * 2; trx = -(py - 0.5) * max * 2; tl = 4;
        el.style.setProperty('--mx', (px * 100).toFixed(1) + '%'); el.style.setProperty('--my', (py * 100).toFixed(1) + '%');
        el.style.setProperty('--nx', (px - 0.5).toFixed(3)); el.style.setProperty('--ny', (py - 0.5).toFixed(3));
        kick();
      });
      el.addEventListener('pointerleave', function () {
        trx = 0; tryy = 0; tl = 0; el.style.setProperty('--nx', 0); el.style.setProperty('--ny', 0); kick();
      });
    });
  }

  /* 6. Gallery: fallback for missing images + lightbox */
  var items = $$('.gallery-item');
  items.forEach(function (btn) {
    var img = $('img', btn);
    img.addEventListener('error', function () { btn.classList.add('broken'); btn.textContent = 'Photo unavailable'; btn.disabled = true; });
  });

  var lb = $('#hobbyLb'), lbImg = $('img', lb), lbCount = $('.lb-count', lb), cur = 0, opener = null;
  var srcs = items.map(function (b) { var i = $('img', b); return i ? { src: i.currentSrc || i.src, alt: i.alt } : null; });

  function show(i, instant) {
    cur = (i + srcs.length) % srcs.length;
    var s = srcs[cur]; if (!s) return;
    function apply() { lbImg.src = s.src; lbImg.alt = s.alt; lbImg.classList.remove('swap'); }
    lbCount.textContent = (cur + 1) + ' / ' + srcs.length;
    updateThumbs(); lbImg.classList.remove('zoom'); lbImg.style.transformOrigin = '';
    if (instant || reduce) apply(); else { lbImg.classList.add('swap'); setTimeout(apply, 160); }
  }
  function open(i) {
    opener = document.activeElement; show(i, true);
    lb.classList.add('open'); lb.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden';
    $('.lb-close', lb).focus();
  }
  function close() {
    lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true'); document.body.style.overflow = '';
    if (opener) opener.focus();
  }
  items.forEach(function (btn) { btn.addEventListener('click', function () { open(parseInt(btn.getAttribute('data-index'), 10) || 0); }); });
  $('.lb-close', lb).addEventListener('click', close);
  $('.lb-prev', lb).addEventListener('click', function () { show(cur - 1); });
  $('.lb-next', lb).addEventListener('click', function () { show(cur + 1); });
  lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowLeft') show(cur - 1);
    else if (e.key === 'ArrowRight') show(cur + 1);
    else if (e.key === 'Tab') { // keep focus inside the viewer
      var f = $$('button', lb), first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
  var sx = 0; // swipe on touch devices
  lb.addEventListener('touchstart', function (e) { sx = e.changedTouches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', function (e) {
    var dx = e.changedTouches[0].clientX - sx;
    if (Math.abs(dx) > 50) show(cur + (dx < 0 ? 1 : -1));
  }, { passive: true });

  /* 7. Hero title split + quote scroll-fill */
  var h1 = $('.hobby-hero h1'), wi = 0;
  function splitWords(node) {
    Array.prototype.slice.call(node.childNodes).forEach(function (n) {
      if (n.nodeType === 3) {
        var f = document.createDocumentFragment();
        n.textContent.split(/(\s+)/).forEach(function (t) {
          if (!t) return;
          if (/^\s+$/.test(t)) { f.appendChild(document.createTextNode(' ')); return; }
          var sp = document.createElement('span'); sp.className = 'ch'; sp.style.setProperty('--i', wi++); sp.textContent = t; f.appendChild(sp);
        });
        n.parentNode.replaceChild(f, n);
      } else if (n.nodeType === 1) splitWords(n);
    });
  }
  if (h1 && !reduce) { h1.setAttribute('aria-label', h1.textContent.replace(/\s+/g, ' ').trim()); splitWords(h1); h1.classList.add('split'); }

  var qb = $('.hobby-quote-box blockquote'), qw = [];
  if (qb && !reduce) {
    var txt = qb.textContent.trim(); qb.setAttribute('aria-label', txt); qb.textContent = '';
    txt.split(/\s+/).forEach(function (w, i, a) {
      var sp = document.createElement('span'); sp.className = 'w'; sp.textContent = w; qb.appendChild(sp); qw.push(sp);
      if (i < a.length - 1) qb.appendChild(document.createTextNode(' '));
    });
    fillQuote = function (vh) {
      var r = qb.getBoundingClientRect(), n = Math.round(clamp((vh * 0.8 - r.top) / (vh * 0.4), 0, 1) * qw.length);
      qw.forEach(function (sp, i) { sp.classList.toggle('on', i < n); });
    };
    fillQuote(innerHeight);
  }

  /* 8. Cursor ring + magnetic buttons */
  if (rich) {
    var ring = $('#hobbyRing'), rX = -100, rY = -100, tX = -100, tY = -100;
    document.addEventListener('pointermove', function (e) {
      tX = e.clientX; tY = e.clientY; ring.classList.add('on');
      ring.classList.toggle('hot', !!(e.target.closest && e.target.closest('a,button,[data-tilt]')));
    });
    root.addEventListener('mouseleave', function () { ring.classList.remove('on'); });
    (function loop() {
      rX = lerp(rX, tX, 0.2); rY = lerp(rY, tY, 0.2);
      ring.style.transform = 'translate3d(' + rX.toFixed(1) + 'px,' + rY.toFixed(1) + 'px,0)';
      requestAnimationFrame(loop);
    })();
    $$('[data-magnet]').forEach(function (el) {
      el.addEventListener('pointermove', function (e) {
        var r = el.getBoundingClientRect();
        el.style.translate = ((e.clientX - r.left - r.width / 2) * 0.25).toFixed(1) + 'px ' + ((e.clientY - r.top - r.height / 2) * 0.35).toFixed(1) + 'px';
      });
      el.addEventListener('pointerleave', function () { el.style.translate = ''; });
    });
  }

  /* 9. Section rail with scroll-spy */
  var dots = $$('.hobby-rail a');
  var spy = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (e.isIntersecting) dots.forEach(function (d) { d.classList.toggle('on', d.getAttribute('href') === '#' + e.target.id); });
    });
  }, { rootMargin: '-45% 0px -50% 0px' });
  dots.forEach(function (d) {
    var t = document.getElementById(d.getAttribute('href').slice(1));
    if (t) spy.observe(t);
    d.addEventListener('click', function (e) {
      if (!t) return; e.preventDefault(); t.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
    });
  });

  /* 10. Appreciate, share, toast */
  var tEl = $('#hobbyToast'), tt;
  function toast(m) { tEl.textContent = m; tEl.classList.add('show'); clearTimeout(tt); tt = setTimeout(function () { tEl.classList.remove('show'); }, 2200); }
  function burst(el) {
    if (reduce) return;
    var r = el.getBoundingClientRect(), x0 = r.left + r.width / 2, y0 = r.top + r.height / 2;
    for (var i = 0; i < 16; i++) {
      var sp = document.createElement('i'); sp.className = 'hobby-spark'; sp.style.left = x0 + 'px'; sp.style.top = y0 + 'px'; document.body.appendChild(sp);
      var a = Math.PI * 2 * i / 16 + Math.random() * 0.4, d = 50 + Math.random() * 60;
      sp.animate([{ transform: 'translate(0,0) scale(1)', opacity: 1 }, { transform: 'translate(' + Math.cos(a) * d + 'px,' + Math.sin(a) * d + 'px) scale(0)', opacity: 0 }],
        { duration: 700 + Math.random() * 300, easing: 'cubic-bezier(.16,1,.3,1)' }).onfinish = (function (n) { return function () { n.remove(); }; })(sp);
    }
  }
  var like = $('#hobbyLike'), lkey = 'hobby-liked:' + location.search + location.pathname, liked = false;
  try { liked = localStorage.getItem(lkey) === '1'; } catch (e) {}
  function paint() { like.setAttribute('aria-pressed', liked); $('span', like).textContent = liked ? 'Appreciated' : 'Appreciate this'; }
  paint();
  like.addEventListener('click', function () {
    liked = !liked; try { localStorage.setItem(lkey, liked ? '1' : '0'); } catch (e) {}
    paint(); if (liked) { burst(like); toast('Thanks for the appreciation'); }
  });
  $('#hobbyShare').addEventListener('click', function () {
    if (!rich && navigator.share) { navigator.share({ title: document.title, url: location.href }).catch(function () {}); return; }
    if (navigator.clipboard) navigator.clipboard.writeText(location.href).then(function () { toast('Link copied'); }, function () { toast('Copy the link from the address bar'); });
    else toast('Copy the link from the address bar');
  });

  /* 11. Smooth page transitions + arrow-key hobby switching */
  function go(href) { if (reduce) { location.href = href; return; } root.classList.add('hobby-leaving'); setTimeout(function () { location.href = href; }, 260); }
  $$('.hobby-switch a, .pager-card').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button) return;
      e.preventDefault(); if (!a.getAttribute('aria-current')) go(a.href);
    });
  });
  document.addEventListener('keydown', function (e) {
    if (lb.classList.contains('open') || e.altKey || e.ctrlKey || e.metaKey) return;
    var t = e.target; if (t && (/INPUT|TEXTAREA|SELECT/.test(t.tagName) || t.isContentEditable)) return;
    var a = e.key === 'ArrowLeft' ? $('.pager-card:not(.next)') : e.key === 'ArrowRight' ? $('.pager-card.next') : null;
    if (a) go(a.href);
  });
  window.addEventListener('pageshow', function () { root.classList.remove('hobby-leaving'); });

  /* 12. Lightbox filmstrip + click-to-zoom */
  var thumbsEl = $('.lb-thumbs', lb);
  srcs.forEach(function (s, i) {
    if (!s) return;
    var b = document.createElement('button'), im = document.createElement('img');
    b.type = 'button'; b.setAttribute('aria-label', 'Show photo ' + (i + 1)); im.src = s.src; im.alt = '';
    b.appendChild(im); b.addEventListener('click', function () { show(i); }); thumbsEl.appendChild(b);
  });
  function updateThumbs() { $$('button', thumbsEl).forEach(function (b, i) { b.classList.toggle('on', i === cur); }); }
  lbImg.addEventListener('click', function () { lbImg.classList.toggle('zoom'); });
  lbImg.addEventListener('pointermove', function (e) {
    if (!lbImg.classList.contains('zoom')) return;
    var r = lbImg.getBoundingClientRect();
    lbImg.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
  });

  /* 13. Keep the active hobby pill in view on small screens */
  var active = $('.hobby-switch [aria-current="page"]');
  if (active) active.scrollIntoView({ inline: 'center', block: 'nearest' });
})();
</script>

<?php get_footer(); ?>