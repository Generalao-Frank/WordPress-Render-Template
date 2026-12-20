<?php
/**
 * Template Name: Hobby Detail Page - kim
 * Template Post Type: page
 * Ivory & Gold — arch hero, floating hobby dock, bento gallery. Colors and type match "Friend Profile - Kim".
 */
get_header();

global $post;
$slug = $post->post_name;
$tpl  = get_template_directory_uri() . '/assets/images/';

/* ---------- DATA ---------- */
$hobby_data = [
    'watching-drama' => [
        'title' => 'Watching Drama',
        'icon'  => '<path d="M21,3H3C1.89,3 1,3.89 1,5V17A2,2 0 0,0 3,19H8V21H16V19H21A2,2 0 0,0 23,17V5C23,3.89 22.1,3 21,3M21,17H3V5H21M16,11L9,15V7"/>',
        'desc'  => 'Immersion in stories, cultures, and emotions. Whether it\'s a gripping K-Drama or a thrilling Western series, it\'s my way to unwind and explore different worlds.',
        'quote' => 'Every series is a new perspective waiting to be discovered.',
        'tags'  => ['K-Drama', 'Romance', 'Slow burn', 'Western series'],
        'fun_facts' => [['num' => '50+', 'label' => 'Series Finished'], ['num' => '1K+', 'label' => 'Hours Watched'], ['num' => '4', 'label' => 'Fave Genres']],
        'gallery' => [$tpl . 'thekissingbooth.jpg', $tpl . 'mylovelyrunner.jpg', $tpl . 'proposal.jpg']
    ],
    'singing' => [
        'title' => 'Singing',
        'icon'  => '<path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12C20,12.5 19.92,12.96 19.76,13.39C19.21,12.11 17.89,11.25 16.5,11.25C15.93,11.25 15.41,11.42 15,11.71C14.59,11.42 14.07,11.25 13.5,11.25C12.11,11.25 10.79,12.11 10.24,13.39C10.08,12.96 10,12.5 10,12A2,2 0 0,1 12,10C13.11,10 14,10.89 14,12C14,13.11 13.11,14 12,14A2,2 0 0,1 10,12C10,13.66 11.34,15 13,15C14.12,15 15.16,14.32 15.75,13.38C16.34,14.32 17.38,15 18.5,15C19.66,15 20.73,14.28 21.31,13.3C19.75,18.18 15.16,22 9,22A8,8 0 0,1 4,12A8,8 0 0,1 12,4Z"/>',
        'desc'  => 'Music is the language of the soul. Singing allows me to express emotions that words alone cannot capture.',
        'quote' => 'Where words fail, music speaks.',
        'tags'  => ['Ballads', 'Open mic', 'Harmony', 'Acoustic'],
        'fun_facts' => [['num' => '100+', 'label' => 'Songs Mastered'], ['num' => '5', 'label' => 'Vocal Ranges'], ['num' => '3', 'label' => 'Open Mic Nights']],
        'gallery' => [$tpl . 'kimS.png', $tpl . 'kimS1.png', $tpl . 'kimS2.png']
    ],
    'dancing' => [
        'title' => 'Dancing',
        'icon'  => '<path d="M12,2A3,3 0 0,1 15,5A3,3 0 0,1 12,8A3,3 0 0,1 9,5A3,3 0 0,1 12,2M9,9H15A2,2 0 0,1 17,11V14L15,14V22H13V18H11V22H9V14L7,14V11A2,2 0 0,1 9,9M5,14A2,2 0 0,1 7,16V17H5V14M19,14A2,2 0 0,0 17,16V17H19V14Z"/>',
        'desc'  => 'Movement is freedom. Dancing keeps me active, sharpens my coordination, and brings pure joy after a long day of coding.',
        'quote' => 'Dance is the hidden language of the soul.',
        'tags'  => ['Choreography', 'Pop', 'Freestyle', 'Stage'],
        'fun_facts' => [['num' => '8', 'label' => 'Dance Styles'], ['num' => '200+', 'label' => 'Hours Practiced'], ['num' => '12', 'label' => 'Performances']],
        'gallery' => [$tpl . 'dance.jpg', $tpl . 'dance3.jpg', $tpl . 'dance2.jpg']
    ],
    'online-games-kim' => [
        'title' => 'Online Games',
        'icon'  => '<path d="M7.97,16L5,19C4.67,19.3 4.23,19.5 3.75,19.5A1.75,1.75 0 0,1 2,17.75V17.5L3,10.12C3.21,7.81 5.14,6 7.5,6H16.5C18.86,6 20.79,7.81 21,10.12L22,17.5V17.75A1.75,1.75 0 0,1 20.25,19.5C19.77,19.5 19.33,19.3 19,19L16.03,16H7.97M7,9V11H5V12H7V14H8V12H10V11H8V9H7M16.5,9A1,1 0 0,0 15.5,10A1,1 0 0,0 16.5,11A1,1 0 0,0 17.5,10A1,1 0 0,0 16.5,9M14.5,12A1,1 0 0,0 13.5,13A1,1 0 0,0 14.5,14A1,1 0 0,0 15.5,13A1,1 0 0,0 14.5,12Z"/>',
        'desc'  => 'Strategic thinking meets fun. Playing online games with friends helps me build teamwork, quick reflexes, and problem-solving skills.',
        'quote' => 'The best stories are the ones we play.',
        'tags'  => ['Team play', 'Strategy', 'Ranked', 'With friends'],
        'fun_facts' => [['num' => 'Diamond', 'label' => 'Peak Rank'], ['num' => '20+', 'label' => 'Games Played'], ['num' => '500+', 'label' => 'Matches Won']],
        'gallery' => [$tpl . 'kimO.png', $tpl . 'kimO1.png', $tpl . 'kimO2.png']
    ],
    'reading-books' => [
        'title' => 'Reading Books',
        'icon'  => '<path d="M21,5C19.89,4.65 18.67,4.5 17.5,4.5C15.55,4.5 13.45,4.9 12,6C10.55,4.9 8.45,4.5 6.5,4.5C4.55,4.5 2.45,4.9 1,6V20.65C1,20.9 1.25,21.15 1.5,21.15C1.6,21.15 1.65,21.1 1.75,21.1C3.1,20.45 5.05,20 6.5,20C8.45,20 10.55,20.4 12,21.5C13.45,20.4 15.55,20 17.5,20C19.15,20 20.8,20.3 22.25,21.05C22.35,21.1 22.4,21.1 22.5,21.1C22.75,21.1 23,20.85 23,20.6V6C22.4,5.55 21.75,5.25 21,5M21,18.5C19.9,18.15 18.7,18 17.5,18C15.8,18 14.1,18.35 12.5,19V8C14.1,7.35 15.8,7 17.5,7C18.7,7 19.9,7.15 21,7.5V18.5Z"/>',
        'desc'  => 'Books are portals to endless knowledge. Reading expands my vocabulary, improves focus, and fuels my imagination.',
        'quote' => 'A reader lives a thousand lives before he dies.',
        'tags'  => ['Fiction', 'Self-growth', 'Cozy nights', 'Notes & highlights'],
        'fun_facts' => [['num' => '30+', 'label' => 'Books Read'], ['num' => '5', 'label' => 'Fave Authors'], ['num' => '2', 'label' => 'Reading Goals']],
        'gallery' => [$tpl . 'kimR.png', $tpl . 'kimR1.png', $tpl . 'kimR2.png']
    ]
];

$hobby_type = isset($hobby_data[$slug]) ? $slug : 'reading-books';
$data = $hobby_data[$hobby_type];

/* Link each hobby to its own WordPress page (found by slug, wherever it sits in the page tree) */
$hobby_links = [];
foreach (array_keys($hobby_data) as $k) {
    if ($k === $hobby_type) { $hobby_links[$k] = get_permalink($post->ID); continue; }
    $found = get_posts(['name' => $k, 'post_type' => 'page', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids']);
    if ($found) { $hobby_links[$k] = get_permalink($found[0]); }
}
$nav_keys = array_keys($hobby_links);
$pos  = array_search($hobby_type, $nav_keys, true);
$prev = $nav_keys[($pos - 1 + count($nav_keys)) % count($nav_keys)];
$next = $nav_keys[($pos + 1) % count($nav_keys)];
$hobby_url = function ($k) use ($hobby_links) { return esc_url($hobby_links[$k]); };
$hero_img  = $data['gallery'][0];

/* Title: first word plain, the rest in gold italic (same treatment as the profile page) */
$title_parts = explode(' ', $data['title'], 2);
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;1,9..144,300;1,9..144,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ===================== IVORY & GOLD — matches Friend Profile ===================== */
.hp{
  --ivory:#F7F4EC; --paper:#FBFAF5; --ink:#14120E; --ink-2:#2E2A22; --ink-3:#4A443A;
  --gold:#A8874E; --gold-dk:#8f6f3a; --gold-2:#C4A566; --gold-3:#D4BC8B; --muted:#7A7266;
  --line:rgba(168,135,78,.18);
  --surface:rgba(255,255,255,.72); --surface-solid:#FBFAF5;
  --serif:'Fraunces',Georgia,serif; --sans:'Inter',system-ui,sans-serif;
  --ease:cubic-bezier(.22,.8,.2,1); --ease-out:cubic-bezier(.16,1,.3,1);
  --shadow:0 1px 0 rgba(255,255,255,.9) inset,0 -1px 0 rgba(168,135,78,.06) inset,0 2px 4px rgba(20,18,14,.04),0 8px 24px -8px rgba(20,18,14,.12),0 20px 40px -20px rgba(20,18,14,.18);
  --shadow-2:0 1px 0 rgba(255,255,255,.95) inset,0 -1px 0 rgba(168,135,78,.1) inset,0 4px 8px rgba(20,18,14,.06),0 16px 40px -10px rgba(20,18,14,.18),0 40px 80px -40px rgba(20,18,14,.24);
  --gold-grad:linear-gradient(135deg,#8f6f3a,var(--gold),var(--gold-2),var(--gold-3));
  background:var(--ivory); color:var(--ink); font-family:var(--sans); -webkit-font-smoothing:antialiased;
  position:relative; overflow-x:clip; min-height:100vh;
}
.hp *{box-sizing:border-box}
.hp::before{content:"";position:fixed;inset:0;pointer-events:none;z-index:0;
  background:radial-gradient(600px 400px at 15% 5%,rgba(196,165,102,.10),transparent 70%),radial-gradient(500px 400px at 85% 10%,rgba(212,188,139,.10),transparent 70%),radial-gradient(700px 500px at 50% 100%,rgba(196,165,102,.06),transparent 70%)}
.hp a:focus-visible,.hp button:focus-visible{outline:2px solid var(--gold);outline-offset:3px;border-radius:14px}
.hp .wrap{max-width:1180px;margin:0 auto;padding:0 clamp(20px,5vw,64px);position:relative;z-index:2}
.hp ::-webkit-scrollbar{width:8px}.hp ::-webkit-scrollbar-track{background:var(--ivory)}.hp ::-webkit-scrollbar-thumb{background:var(--gold);border-radius:10px}

/* Progress + cursor glow + orbs */
.hp-progress{position:fixed;top:0;left:0;right:0;height:3px;z-index:9999;transform-origin:0 50%;transform:scaleX(0);background:linear-gradient(90deg,#8f6f3a,var(--gold),var(--gold-2),var(--gold-3));box-shadow:0 0 12px rgba(196,165,102,.6)}
.hp-glow{position:fixed;top:0;left:0;width:420px;height:420px;border-radius:50%;background:radial-gradient(circle,rgba(168,135,78,.12),transparent 70%);pointer-events:none;z-index:1;will-change:transform}
.hp-orb{position:absolute;border-radius:50%;pointer-events:none;z-index:1;filter:blur(2px);background:radial-gradient(circle at 35% 30%,rgba(255,255,255,.45),rgba(196,165,102,.35) 40%,transparent 72%);animation:floatOrb 22s infinite ease-in-out}
.hp-orb.o1{width:260px;height:260px;top:12%;right:8%}
.hp-orb.o2{width:140px;height:140px;bottom:14%;right:38%;animation-delay:6s}
.hp-orb.o3{width:180px;height:180px;top:46%;left:2%;animation-delay:12s}
@keyframes floatOrb{0%,100%{transform:translate(0,0) scale(1);opacity:.35}50%{transform:translate(30px,-40px) scale(1.15);opacity:.65}}

/* ---------- Hero ---------- */
.hp-hero{position:relative;overflow:hidden;padding:clamp(140px,14vw,190px) 0 clamp(70px,8vw,110px)}
.hp-hero .grid{display:grid;grid-template-columns:1.05fr .95fr;align-items:center;gap:clamp(32px,6vw,90px)}
.hp-back{display:inline-flex;align-items:center;gap:12px;font-weight:600;font-size:.76rem;letter-spacing:.14em;text-transform:uppercase;color:var(--ink);text-decoration:none;padding:13px 20px;border-radius:12px;
  background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.7));border:1px solid rgba(168,135,78,.2);box-shadow:0 1px 0 rgba(255,255,255,.95) inset,0 4px 12px -4px rgba(20,18,14,.1);transition:all .4s var(--ease-out)}
.hp-back::before{content:"←";font-size:1.1rem;transition:transform .4s var(--ease)}
.hp-back:hover{color:var(--gold);transform:translateY(-2px);border-color:rgba(168,135,78,.45);box-shadow:0 1px 0 rgba(255,255,255,.95) inset,0 8px 20px -6px rgba(168,135,78,.3)}
.hp-back:hover::before{transform:translateX(-4px)}
.hp-hero h1{font-family:var(--serif);font-weight:300;font-size:clamp(3rem,7vw,6rem);line-height:1.05;letter-spacing:-.03em;margin:34px 0 24px;color:var(--ink);text-shadow:0 1px 0 rgba(255,255,255,.7),0 2px 8px rgba(20,18,14,.05)}
.hp em{font-style:italic;background:var(--gold-grad);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent}
.hp-hero .desc{font-size:1.1rem;font-weight:300;line-height:1.85;color:var(--ink-3);max-width:52ch;margin:0 0 28px}
.hp-chips{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 36px;padding:0;list-style:none}
.hp-chips li{padding:8px 16px;border-radius:999px;font-size:.85rem;font-weight:500;color:var(--gold-dk);background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.6));border:1px solid rgba(168,135,78,.25);box-shadow:0 1px 0 rgba(255,255,255,.9) inset,0 6px 16px -8px rgba(168,135,78,.25)}
.hp-cta{display:flex;flex-wrap:wrap;gap:20px;align-items:center}
.hp-btn{position:relative;display:inline-flex;align-items:center;gap:12px;overflow:hidden;padding:16px 32px;border-radius:12px;font:600 .76rem var(--sans);letter-spacing:.14em;text-transform:uppercase;text-decoration:none;cursor:pointer;transition:transform .4s var(--ease-out),box-shadow .4s var(--ease)}
.hp-btn.fill{background:linear-gradient(135deg,#14120E,#2E2A22);color:#fff!important;border:0;box-shadow:0 1px 0 rgba(255,255,255,.15) inset,0 -1px 0 rgba(0,0,0,.3) inset,0 10px 24px -8px rgba(20,18,14,.4)}
.hp-btn.fill span,.hp-btn.fill{z-index:1}
.hp-btn.fill::before{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(135deg,var(--gold),var(--gold-2));opacity:0;transition:opacity .4s var(--ease)}
.hp-btn.fill:hover::before{opacity:1}
.hp-btn.fill:hover{transform:translateY(-2px);box-shadow:0 1px 0 rgba(255,255,255,.3) inset,0 16px 36px -10px rgba(168,135,78,.4)}
.hp-btn.ghost{color:var(--ink);background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.7));border:1px solid rgba(168,135,78,.2);box-shadow:0 1px 0 rgba(255,255,255,.95) inset,0 4px 12px -4px rgba(20,18,14,.1);padding:15px 26px}
.hp-btn.ghost:hover{color:var(--gold);transform:translateY(-2px);border-color:rgba(168,135,78,.45)}

/* Arch portrait with rotating ring */
.hp-arch-wrap{position:relative;justify-self:center;width:min(100%,430px);aspect-ratio:4/5.2;transform:translate3d(calc(var(--px,0)*14px),calc(var(--py,0)*10px),0);transition:transform .25s ease-out}
.hp-arch{position:absolute;inset:0;border-radius:999px 999px 36px 36px;overflow:hidden;box-shadow:0 40px 80px -30px rgba(20,18,14,.4),0 0 0 8px rgba(255,255,255,.7),0 0 0 9px var(--line);background:linear-gradient(160deg,var(--gold-3),var(--gold-2))}
.hp-arch img{width:100%;height:100%;object-fit:cover;display:block;filter:grayscale(20%);transition:filter .8s,transform .8s var(--ease-out)}
.hp-arch:hover img{filter:grayscale(0);transform:scale(1.03)}
.hp-arch::after{content:"";position:absolute;inset:12px;border:1px solid rgba(255,255,255,.35);border-radius:999px 999px 26px 26px;pointer-events:none}
.hp-ring{position:absolute;right:-64px;bottom:34px;width:150px;height:150px;border-radius:50%;background:var(--surface-solid);box-shadow:var(--shadow-2);display:grid;place-items:center}
.hp-ring svg.txt{position:absolute;inset:0;width:100%;height:100%;animation:spin 22s linear infinite;fill:var(--gold-dk);font:600 11.5px var(--sans);letter-spacing:.16em}
.hp-ring .ico{width:54px;height:54px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(135deg,var(--gold),var(--gold-2));color:#fff;box-shadow:0 6px 16px -4px rgba(168,135,78,.5)}
.hp-ring .ico svg{width:28px;height:28px;fill:currentColor}
@keyframes spin{to{transform:rotate(360deg)}}
.hp-sparkle{position:absolute;left:-22px;top:18%;width:54px;height:54px;color:var(--gold-2);animation:twinkle 4s ease-in-out infinite;filter:drop-shadow(0 4px 10px rgba(168,135,78,.4))}
@keyframes twinkle{0%,100%{transform:scale(1) rotate(0)}50%{transform:scale(1.25) rotate(20deg)}}

/* ---------- Stats ---------- */
.hp-stats{padding:0 0 clamp(70px,9vw,120px)}
.hp-band{display:grid;grid-template-columns:repeat(3,1fr);border-radius:32px;background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.65));border:1px solid rgba(255,255,255,.7);box-shadow:var(--shadow)}
.hp-stat{padding:clamp(28px,4vw,48px) 20px;text-align:center;position:relative}
.hp-stat+.hp-stat::before{content:"";position:absolute;left:0;top:24%;bottom:24%;width:1px;background:var(--line)}
.hp-stat .num{display:block;font-family:var(--serif);font-weight:300;font-size:clamp(2.4rem,5vw,4rem);line-height:1;color:var(--gold-dk);font-variant-numeric:tabular-nums}
.hp-stat .label{display:block;margin-top:12px;font-size:.8rem;font-weight:500;letter-spacing:.06em;color:var(--muted)}

/* ---------- Quote (dark slab, like the profile) ---------- */
.hp-quote{padding:0 0 clamp(80px,10vw,130px)}
.hp-quote .box{position:relative;padding:clamp(56px,8vw,110px) clamp(24px,6vw,90px);border-radius:48px 48px 48px 200px;overflow:hidden;
  background:linear-gradient(135deg,#14120E,#1a1712);box-shadow:0 1px 0 rgba(255,255,255,.05) inset,0 -1px 0 rgba(0,0,0,.4) inset,0 30px 80px -20px rgba(20,18,14,.4)}
.hp-quote .box::before{content:"";position:absolute;top:50%;left:50%;width:80%;height:80%;transform:translate(-50%,-50%);pointer-events:none;background:radial-gradient(circle,rgba(196,165,102,.15),transparent 70%)}
.hp-quote .mark{position:absolute;top:-20px;left:30px;font-family:var(--serif);font-size:15rem;line-height:1;color:var(--gold-2);opacity:.22;pointer-events:none}
.hp-quote blockquote{position:relative;margin:0;max-width:20ch;font-family:var(--serif);font-weight:300;font-size:clamp(2.2rem,5vw,4rem);line-height:1.15;letter-spacing:-.02em;color:var(--ivory)}
.hp-quote blockquote .w{opacity:.22;transition:opacity .5s var(--ease)}
.hp-quote blockquote .w.on{opacity:1}

/* ---------- Gallery (bento) ---------- */
.hp-gallery{padding:0 0 clamp(80px,10vw,130px)}
.hp-bento{display:grid;grid-template-columns:1.1fr 1fr;grid-template-rows:repeat(2,minmax(240px,32vw));gap:18px}
.hp-shot{position:relative;padding:0;border:1px solid rgba(255,255,255,.8);cursor:zoom-in;overflow:hidden;background:linear-gradient(160deg,var(--gold-3),var(--gold-2));box-shadow:var(--shadow);font:inherit;color:var(--gold-dk);transition:transform .5s var(--ease-out),box-shadow .5s var(--ease)}
.hp-shot:hover{transform:translateY(-6px);box-shadow:var(--shadow-2)}
.hp-shot:nth-child(1){grid-row:span 2;border-radius:999px 999px 40px 40px}
.hp-shot:nth-child(2){border-radius:40px}
.hp-shot:nth-child(3){border-radius:140px 40px 140px 40px}
.hp-shot img{width:100%;height:100%;object-fit:cover;display:block;filter:grayscale(30%);transition:transform 1s var(--ease-out),filter .8s}
.hp-shot:hover img{transform:scale(1.05);filter:grayscale(0)}
.hp-shot .zoom{position:absolute;right:20px;bottom:20px;width:44px;height:44px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.92);color:var(--gold);box-shadow:var(--shadow);opacity:0;transform:scale(.8);transition:opacity .3s,transform .3s var(--ease-out)}
.hp-shot:hover .zoom,.hp-shot:focus-visible .zoom{opacity:1;transform:none}
.hp-shot .zoom svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2}
.hp-shot.broken{display:grid;place-items:center;font-size:.9rem}

/* ---------- Story ---------- */
.hp-story{padding:0 0 clamp(70px,9vw,110px)}
.hp-story .grid{display:grid;grid-template-columns:.8fr 1.2fr;gap:clamp(28px,6vw,90px);align-items:start}
.hp-story h2{position:sticky;top:130px;margin:0;font-family:var(--serif);font-weight:300;font-size:clamp(2.4rem,5vw,4rem);line-height:1.08;letter-spacing:-.02em;color:var(--ink);text-shadow:0 1px 0 rgba(255,255,255,.7)}
.hp-story .body{position:relative;padding:clamp(28px,4vw,52px);border-radius:24px;background:linear-gradient(180deg,rgba(255,255,255,.75),rgba(247,244,236,.55));border:1px solid rgba(255,255,255,.7);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);box-shadow:var(--shadow)}
.hp-story .body::before{content:"";position:absolute;left:0;top:32px;bottom:32px;width:2px;border-radius:2px;background:linear-gradient(180deg,var(--gold),var(--gold-2));box-shadow:0 0 10px rgba(196,165,102,.5)}
.hp-story p{margin:0 0 22px;padding-left:16px;font-size:1.05rem;font-weight:300;line-height:1.9;color:var(--ink-3);max-width:62ch}
.hp-story p:last-child{margin-bottom:0}

/* ---------- Actions + pager ---------- */
.hp-actions{padding:0 0 clamp(50px,6vw,80px)}
.hp-actions .row{display:flex;flex-wrap:wrap;justify-content:center;gap:14px}
.hp-act{display:inline-flex;align-items:center;gap:10px;padding:14px 26px;border-radius:999px;font:500 .95rem var(--sans);cursor:pointer;color:var(--ink);background:linear-gradient(180deg,rgba(255,255,255,.95),rgba(247,244,236,.7));border:1px solid rgba(168,135,78,.25);box-shadow:var(--shadow);transition:transform .3s var(--ease-out),box-shadow .3s,color .3s,border-color .3s}
.hp-act:hover{transform:translateY(-3px);box-shadow:var(--shadow-2);border-color:rgba(168,135,78,.5)}
.hp-act svg{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:2;transition:transform .4s var(--ease-out)}
.hp-act[aria-pressed="true"]{color:#fff;border-color:transparent;background:linear-gradient(135deg,#8f6f3a,var(--gold-2))}
.hp-act[aria-pressed="true"] svg{fill:currentColor;transform:scale(1.2)}
.hp-pager{padding:0 0 clamp(140px,14vw,190px)}
.hp-pager .grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.hp-pg{display:flex;flex-direction:column;gap:6px;padding:28px 34px;text-decoration:none;color:var(--ink);background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.65));border:1px solid rgba(255,255,255,.7);box-shadow:var(--shadow);transition:transform .4s var(--ease-out),box-shadow .4s var(--ease)}
.hp-pg:first-child{border-radius:999px 36px 36px 999px;padding-left:44px}
.hp-pg.next{border-radius:36px 999px 999px 36px;padding-right:44px;text-align:right}
.hp-pg:hover{transform:translateY(-4px);box-shadow:var(--shadow-2)}
.hp-pg small{color:var(--muted);font-size:.8rem}
.hp-pg strong{font-family:var(--serif);font-weight:300;font-size:1.7rem;letter-spacing:-.02em}

/* ---------- Floating hobby dock ---------- */
.hp-dock{position:fixed;left:50%;bottom:20px;transform:translateX(-50%);z-index:70;display:flex;gap:4px;padding:7px;max-width:calc(100vw - 24px);border-radius:999px;
  background:rgba(251,250,245,.8);backdrop-filter:blur(18px) saturate(1.4);-webkit-backdrop-filter:blur(18px) saturate(1.4);border:1px solid rgba(255,255,255,.8);box-shadow:var(--shadow-2)}
.hp-dock a{display:flex;align-items:center;height:46px;padding:0 14px;border-radius:999px;color:var(--ink-3);text-decoration:none;font-size:.86rem;font-weight:500;white-space:nowrap;transition:background .35s var(--ease),color .35s,padding .35s var(--ease)}
.hp-dock a svg{width:22px;height:22px;fill:currentColor;flex:none}
.hp-dock a span{max-width:0;overflow:hidden;opacity:0;transition:max-width .4s var(--ease),opacity .3s,margin .4s}
.hp-dock a:hover{color:var(--ink);background:rgba(168,135,78,.12)}
.hp-dock a[aria-current="page"]{color:#fff;background:linear-gradient(135deg,#8f6f3a,var(--gold-2));box-shadow:0 6px 16px -6px rgba(143,111,58,.6);padding:0 18px}
.hp-dock a[aria-current="page"] span{max-width:160px;opacity:1;margin-left:10px}

/* ---------- Lightbox ---------- */
.hp-lb{position:fixed;inset:0;z-index:10000;display:grid;place-items:center;background:rgba(20,18,14,.9);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);opacity:0;visibility:hidden;transition:opacity .35s var(--ease),visibility .35s}
.hp-lb.open{opacity:1;visibility:visible}
.hp-lb>img{max-width:min(90vw,980px);max-height:68vh;border-radius:28px;box-shadow:0 40px 100px rgba(0,0,0,.55);transform:scale(.96);transition:transform .45s var(--ease-out),opacity .25s;cursor:zoom-in}
.hp-lb.open>img{transform:none}
.hp-lb>img.swap{opacity:0}
.hp-lb.open>img.zoom{transform:scale(2);cursor:zoom-out}
.hp-lb button{position:absolute;display:grid;place-items:center;width:48px;height:48px;border-radius:50%;border:1px solid rgba(255,255,255,.2);background:rgba(255,255,255,.08);color:#fff;cursor:pointer;transition:background .3s,transform .3s}
.hp-lb button:hover{background:rgba(196,165,102,.45);transform:scale(1.08)}
.hp-lb .lb-close{top:24px;right:24px}.hp-lb .lb-prev{left:24px;top:50%;margin-top:-24px}.hp-lb .lb-next{right:24px;top:50%;margin-top:-24px}
.hp-lb .lb-count{position:absolute;top:34px;left:32px;color:rgba(255,255,255,.75);font-size:.85rem;letter-spacing:.08em}
.hp-lb .lb-thumbs{position:absolute;bottom:26px;left:0;right:0;display:flex;justify-content:center;gap:10px}
.hp-lb .lb-thumbs button{position:relative;width:62px;height:62px;border-radius:50%;overflow:hidden;padding:0;opacity:.5;border:2px solid transparent}
.hp-lb .lb-thumbs button.on{opacity:1;border-color:var(--gold-2)}
.hp-lb .lb-thumbs img{width:100%;height:100%;object-fit:cover}

/* ---------- Toast, hearts, reveal ---------- */
.hp-toast{position:fixed;left:50%;bottom:92px;z-index:10003;padding:12px 22px;border-radius:999px;background:var(--ink);color:var(--ivory);font:500 .88rem var(--sans);box-shadow:0 16px 40px -10px rgba(20,18,14,.5);opacity:0;transform:translate(-50%,14px);pointer-events:none;transition:opacity .3s,transform .4s var(--ease-out)}
.hp-toast.show{opacity:1;transform:translate(-50%,0)}
.hp-heart{position:fixed;z-index:10002;pointer-events:none;width:22px;height:22px;margin:-11px;color:var(--gold-2)}
.hp-heart svg{width:100%;height:100%;fill:currentColor}
.hp-js [data-r]{opacity:0;transform:scale(.97);transition:opacity .9s var(--ease-out),transform .9s var(--ease-out)}
.hp-js [data-r].in{opacity:1;transform:none}
.hp-leaving .hp{opacity:0;transition:opacity .26s var(--ease)}

/* ---------- Responsive ---------- */
@media(max-width:900px){
  .hp-hero .grid,.hp-story .grid{grid-template-columns:1fr}
  .hp-arch-wrap{order:-1;width:min(78%,340px);margin-bottom:16px}
  .hp-ring{right:-26px;width:120px;height:120px}
  .hp-story h2{position:static}
  .hp-bento{grid-template-columns:1fr 1fr;grid-template-rows:auto}
  .hp-shot:nth-child(1){grid-row:auto;grid-column:span 2;aspect-ratio:4/4.4}
  .hp-shot:nth-child(2),.hp-shot:nth-child(3){aspect-ratio:1/1.1}
  .hp-orb,.hp-glow{display:none}
}
@media(max-width:620px){
  .hp-band{grid-template-columns:1fr;border-radius:28px}
  .hp-stat+.hp-stat::before{left:20%;right:20%;top:0;bottom:auto;width:auto;height:1px}
  .hp-pager .grid{grid-template-columns:1fr}
  .hp-story .body::before{display:none}.hp-story p{padding-left:0}
  .hp-dock a{padding:0 12px}.hp-dock a[aria-current="page"] span{max-width:0;opacity:0;margin:0}
  .hp-dock a[aria-current="page"]{padding:0 14px}
  .hp-lb .lb-prev{left:10px}.hp-lb .lb-next{right:10px}
}
@media(prefers-reduced-motion:reduce){
  .hp *,.hp *::before,.hp *::after,.hp-lb,.hp-lb *{animation:none!important;transition:none!important}
  .hp-js [data-r]{opacity:1;transform:none}
  .hp-orb,.hp-glow{display:none}
}
</style>

<div class="hp" id="hp">
  <div class="hp-progress" id="hpProgress" aria-hidden="true"></div>
  <div class="hp-glow" id="hpGlow" aria-hidden="true"></div>
  <div class="hp-toast" id="hpToast" role="status" aria-live="polite"></div>

  <main>
    <!-- HERO -->
    <section class="hp-hero" id="top">
      <div class="hp-orb o1"></div><div class="hp-orb o2"></div><div class="hp-orb o3"></div>
      <div class="wrap">
        <div class="grid">
          <div>
            <a class="hp-back" href="<?php echo esc_url(home_url('/friends/kim/')); ?>">Back to Profile</a>
            <h1>
              <?php
                echo esc_html($title_parts[0]);
                if (isset($title_parts[1])) echo ' <em>' . esc_html($title_parts[1]) . '</em>';
              ?>
            </h1>
            <p class="desc"><?php echo esc_html($data['desc']); ?></p>
            <ul class="hp-chips" aria-label="Topics">
              <?php foreach ($data['tags'] as $tag) : ?><li><?php echo esc_html($tag); ?></li><?php endforeach; ?>
            </ul>
            <div class="hp-cta">
              <a class="hp-btn fill" href="#gallery"><span>See the photos</span></a>
              <a class="hp-btn ghost" href="#story">Why I love it</a>
            </div>
          </div>

          <div class="hp-arch-wrap" id="hpArch">
            <svg class="hp-sparkle" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c.6 6.2 5.8 11.4 12 12-6.2.6-11.4 5.8-12 12-.6-6.2-5.8-11.4-12-12C6.2 11.4 11.4 6.2 12 0z"/></svg>
            <div class="hp-arch">
              <img src="<?php echo esc_url($hero_img); ?>" alt="<?php echo esc_attr($data['title']); ?> — featured photo" onerror="this.remove()">
            </div>
            <div class="hp-ring" aria-hidden="true">
              <svg class="txt" viewBox="0 0 150 150"><defs><path id="hpCircle" d="M75,75 m-58,0 a58,58 0 1,1 116,0 a58,58 0 1,1 -116,0"/></defs>
                <text><textPath href="#hpCircle"><?php echo esc_html(strtoupper($data['title'])); ?> &#10022; <?php echo esc_html(strtoupper($data['title'])); ?> &#10022;</textPath></text></svg>
              <div class="ico"><svg viewBox="0 0 24 24"><?php echo $data['icon']; ?></svg></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- STATS -->
    <section class="hp-stats" id="stats">
      <div class="wrap">
        <div class="hp-band" data-r>
          <?php foreach ($data['fun_facts'] as $fact) : ?>
            <div class="hp-stat">
              <span class="num" data-count><?php echo esc_html($fact['num']); ?></span>
              <span class="label"><?php echo esc_html($fact['label']); ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- QUOTE -->
    <section class="hp-quote" id="quote">
      <div class="wrap">
        <div class="box" data-r>
          <span class="mark" aria-hidden="true">&ldquo;</span>
          <blockquote><?php echo esc_html($data['quote']); ?></blockquote>
        </div>
      </div>
    </section>

    <!-- GALLERY -->
    <section class="hp-gallery" id="gallery">
      <div class="wrap">
        <div class="hp-bento">
          <?php foreach ($data['gallery'] as $i => $img_url) : ?>
            <button type="button" class="hp-shot" data-r data-index="<?php echo (int) $i; ?>" aria-label="Open photo <?php echo (int) ($i + 1); ?> of <?php echo count($data['gallery']); ?>">
              <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($data['title']); ?> photo <?php echo (int) ($i + 1); ?>" loading="lazy">
              <span class="zoom" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- STORY -->
    <section class="hp-story" id="story">
      <div class="wrap">
        <div class="grid">
          <h2>Why I <em>love</em> it.</h2>
          <div class="body" data-r>
            <p>This hobby isn't just a pastime; it's a part of who I am. It provides a healthy balance to my technical work, allowing me to recharge, find inspiration, and keep my creativity flowing. Whether I'm sharing the experience with friends or enjoying it in solitude, it always brings a sense of fulfillment and joy.</p>
            <p>Engaging in this activity has taught me valuable lessons in patience, dedication, and the importance of taking breaks. It reminds me that life is about more than just code and projects—it's about the experiences that shape us into well-rounded individuals.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ACTIONS -->
    <section class="hp-actions">
      <div class="wrap">
        <div class="row" data-r>
          <button type="button" class="hp-act" id="hpLike" aria-pressed="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg><span>Send some love</span>
          </button>
          <button type="button" class="hp-act" id="hpShare">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12v7a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-7M16 6l-4-4-4 4M12 2v13"/></svg><span>Share this page</span>
          </button>
        </div>
      </div>
    </section>

    <!-- PREV / NEXT -->
    <?php if (count($nav_keys) > 1) : ?>
    <section class="hp-pager">
      <div class="wrap">
        <div class="grid">
          <a class="hp-pg" href="<?php echo $hobby_url($prev); ?>" data-r><small>Previous hobby</small><strong><?php echo esc_html($hobby_data[$prev]['title']); ?></strong></a>
          <a class="hp-pg next" href="<?php echo $hobby_url($next); ?>" data-r><small>Next hobby</small><strong><?php echo esc_html($hobby_data[$next]['title']); ?></strong></a>
        </div>
      </div>
    </section>
    <?php endif; ?>
  </main>

  <!-- Floating hobby dock -->
  <nav class="hp-dock" aria-label="Switch hobby">
    <?php foreach ($hobby_links as $k => $u) : $h = $hobby_data[$k]; ?>
      <a href="<?php echo $hobby_url($k); ?>" title="<?php echo esc_attr($h['title']); ?>"<?php if ($k === $hobby_type) echo ' aria-current="page"'; ?>>
        <svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $h['icon']; ?></svg><span><?php echo esc_html($h['title']); ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <!-- Lightbox -->
  <div class="hp-lb" id="hpLb" role="dialog" aria-modal="true" aria-label="Photo viewer" aria-hidden="true">
    <button type="button" class="lb-close" aria-label="Close"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
    <button type="button" class="lb-prev" aria-label="Previous photo"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button>
    <img src="" alt="">
    <button type="button" class="lb-next" aria-label="Next photo"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg></button>
    <div class="lb-count" aria-live="polite"></div>
    <div class="lb-thumbs"></div>
  </div>
</div>

<script>
(function () {
  'use strict';
  var root = document.documentElement, hp = document.getElementById('hp');
  root.classList.add('hp-js');
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine   = matchMedia('(hover: hover) and (pointer: fine)').matches && !reduce;
  var $  = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var lerp  = function (a, b, t) { return a + (b - a) * t; };
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };

  /* 1. Reveal + count-up */
  function countUp(el) {
    var m = el.textContent.trim().match(/^(\d+)(.*)$/);
    if (!m || reduce) return;
    var end = parseInt(m[1], 10), suffix = m[2], t0 = null, dur = 1500;
    requestAnimationFrame(function step(t) {
      if (t0 === null) t0 = t;
      var k = clamp((t - t0) / dur, 0, 1), e = 1 - Math.pow(1 - k, 4);
      el.textContent = Math.round(end * e) + suffix;
      if (k < 1) requestAnimationFrame(step);
    });
  }
  var io = new IntersectionObserver(function (es) {
    es.filter(function (e) { return e.isIntersecting; }).forEach(function (e, i) {
      var el = e.target; el.style.transitionDelay = (reduce ? 0 : i * 110) + 'ms'; el.classList.add('in');
      $$('[data-count]', el).forEach(function (n) { setTimeout(function () { countUp(n); }, 250); });
      io.unobserve(el);
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
  $$('[data-r]').forEach(function (el) { io.observe(el); });

  /* 2. Scroll progress + quote word fill */
  var bar = $('#hpProgress'), qb = $('.hp-quote blockquote'), qw = [], ticking = false;
  if (qb && !reduce) {
    var txt = qb.textContent.trim(); qb.setAttribute('aria-label', txt); qb.textContent = '';
    txt.split(/\s+/).forEach(function (w, i, a) {
      var s = document.createElement('span'); s.className = 'w'; s.textContent = w; qb.appendChild(s); qw.push(s);
      if (i < a.length - 1) qb.appendChild(document.createTextNode(' '));
    });
  }
  function onScroll() {
    if (ticking) return; ticking = true;
    requestAnimationFrame(function () {
      var y = window.scrollY || root.scrollTop, vh = innerHeight, max = root.scrollHeight - vh;
      bar.style.transform = 'scaleX(' + (max > 0 ? clamp(y / max, 0, 1) : 0).toFixed(4) + ')';
      if (qw.length) {
        var r = qb.getBoundingClientRect(), n = Math.round(clamp((vh * 0.85 - r.top) / (vh * 0.45), 0, 1) * qw.length);
        qw.forEach(function (s, i) { s.classList.toggle('on', i < n); });
      }
      ticking = false;
    });
  }
  addEventListener('scroll', onScroll, { passive: true }); addEventListener('resize', onScroll); onScroll();

  /* 3. Cursor glow + hero portrait follows the pointer gently */
  var archWrap = $('#hpArch'), hero = $('.hp-hero');
  if (fine) {
    var glow = $('#hpGlow'), gx = innerWidth / 2, gy = innerHeight / 2, mx = gx, my = gy;
    document.addEventListener('pointermove', function (e) { mx = e.clientX; my = e.clientY; });
    (function loop() {
      gx = lerp(gx, mx, 0.08); gy = lerp(gy, my, 0.08);
      glow.style.transform = 'translate3d(' + (gx - 210).toFixed(1) + 'px,' + (gy - 210).toFixed(1) + 'px,0)';
      requestAnimationFrame(loop);
    })();
    if (archWrap && hero) {
      hero.addEventListener('pointermove', function (e) {
        var r = hero.getBoundingClientRect();
        archWrap.style.setProperty('--px', ((e.clientX - r.left) / r.width - 0.5).toFixed(3));
        archWrap.style.setProperty('--py', ((e.clientY - r.top) / r.height - 0.5).toFixed(3));
      });
      hero.addEventListener('pointerleave', function () { archWrap.style.setProperty('--px', 0); archWrap.style.setProperty('--py', 0); });
    }
  }

  /* 4. Gallery + lightbox */
  var items = $$('.hp-shot');
  items.forEach(function (b) {
    var im = $('img', b);
    im.addEventListener('error', function () { b.classList.add('broken'); b.textContent = 'Photo unavailable'; b.disabled = true; });
  });
  var lb = $('#hpLb'), lbImg = $('.hp-lb > img'), lbCount = $('.lb-count', lb), thumbsEl = $('.lb-thumbs', lb), cur = 0, opener = null;
  var srcs = items.map(function (b) { var i = $('img', b); return i ? { src: i.currentSrc || i.src, alt: i.alt } : null; });
  srcs.forEach(function (s, i) {
    if (!s) return;
    var b = document.createElement('button'), im = document.createElement('img');
    b.type = 'button'; b.setAttribute('aria-label', 'Show photo ' + (i + 1)); im.src = s.src; im.alt = '';
    b.appendChild(im); b.addEventListener('click', function () { show(i); }); thumbsEl.appendChild(b);
  });
  function show(i, instant) {
    cur = (i + srcs.length) % srcs.length;
    var s = srcs[cur]; if (!s) return;
    lbCount.textContent = (cur + 1) + ' / ' + srcs.length;
    $$('button', thumbsEl).forEach(function (b, k) { b.classList.toggle('on', k === cur); });
    lbImg.classList.remove('zoom'); lbImg.style.transformOrigin = '';
    function apply() { lbImg.src = s.src; lbImg.alt = s.alt; lbImg.classList.remove('swap'); }
    if (instant || reduce) apply(); else { lbImg.classList.add('swap'); setTimeout(apply, 160); }
  }
  function openLb(i) { opener = document.activeElement; show(i, true); lb.classList.add('open'); lb.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; $('.lb-close', lb).focus(); }
  function closeLb() { lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; if (opener) opener.focus(); }
  items.forEach(function (b) { b.addEventListener('click', function () { openLb(parseInt(b.getAttribute('data-index'), 10) || 0); }); });
  $('.lb-close', lb).addEventListener('click', closeLb);
  $('.lb-prev', lb).addEventListener('click', function () { show(cur - 1); });
  $('.lb-next', lb).addEventListener('click', function () { show(cur + 1); });
  lb.addEventListener('click', function (e) { if (e.target === lb) closeLb(); });
  lbImg.addEventListener('click', function () { lbImg.classList.toggle('zoom'); });
  lbImg.addEventListener('pointermove', function (e) {
    if (!lbImg.classList.contains('zoom')) return;
    var r = lbImg.getBoundingClientRect();
    lbImg.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
  });
  var sx = 0;
  lb.addEventListener('touchstart', function (e) { sx = e.changedTouches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', function (e) { var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) show(cur + (dx < 0 ? 1 : -1)); }, { passive: true });
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') closeLb();
    else if (e.key === 'ArrowLeft') show(cur - 1);
    else if (e.key === 'ArrowRight') show(cur + 1);
    else if (e.key === 'Tab') {
      var f = $$('button', lb), first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* 5. Love button (floating hearts), share, toast */
  var tEl = $('#hpToast'), tt;
  function toast(m) { tEl.textContent = m; tEl.classList.add('show'); clearTimeout(tt); tt = setTimeout(function () { tEl.classList.remove('show'); }, 2200); }
  function hearts(el) {
    if (reduce) return;
    var r = el.getBoundingClientRect(), x0 = r.left + r.width / 2, y0 = r.top + r.height / 2;
    for (var i = 0; i < 12; i++) {
      var h = document.createElement('div'); h.className = 'hp-heart';
      h.style.left = x0 + (Math.random() - 0.5) * 80 + 'px'; h.style.top = y0 + 'px'; h.style.color = i % 2 ? 'var(--gold-2)' : 'var(--gold)';
      h.innerHTML = '<svg viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>';
      hp.appendChild(h);
      var dx = (Math.random() - 0.5) * 120, dy = -(110 + Math.random() * 130);
      h.animate([{ transform: 'translate(0,0) scale(.6)', opacity: 1 }, { transform: 'translate(' + dx + 'px,' + dy + 'px) scale(' + (0.9 + Math.random() * 0.7) + ')', opacity: 0 }],
        { duration: 1100 + Math.random() * 600, easing: 'cubic-bezier(.16,1,.3,1)', delay: i * 40 }).onfinish = (function (n) { return function () { n.remove(); }; })(h);
    }
  }
  var like = $('#hpLike'), lkey = 'hp-liked:' + location.pathname, liked = false;
  try { liked = localStorage.getItem(lkey) === '1'; } catch (e) {}
  function paint() { like.setAttribute('aria-pressed', liked); $('span', like).textContent = liked ? 'Love sent' : 'Send some love'; }
  paint();
  like.addEventListener('click', function () {
    liked = !liked; try { localStorage.setItem(lkey, liked ? '1' : '0'); } catch (e) {}
    paint(); if (liked) { hearts(like); toast('Thank you for the love'); }
  });
  $('#hpShare').addEventListener('click', function () {
    if (!fine && navigator.share) { navigator.share({ title: document.title, url: location.href }).catch(function () {}); return; }
    if (navigator.clipboard) navigator.clipboard.writeText(location.href).then(function () { toast('Link copied'); }, function () { toast('Copy the link from the address bar'); });
    else toast('Copy the link from the address bar');
  });

  /* 6. Smooth page transitions + arrow keys to switch hobbies */
  function go(href) { if (reduce) { location.href = href; return; } root.classList.add('hp-leaving'); setTimeout(function () { location.href = href; }, 260); }
  $$('.hp-dock a, .hp-pg').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button) return;
      e.preventDefault(); if (!a.getAttribute('aria-current')) go(a.href);
    });
  });
  document.addEventListener('keydown', function (e) {
    if (lb.classList.contains('open') || e.altKey || e.ctrlKey || e.metaKey) return;
    var t = e.target; if (t && (/INPUT|TEXTAREA|SELECT/.test(t.tagName) || t.isContentEditable)) return;
    var a = e.key === 'ArrowLeft' ? $('.hp-pg:not(.next)') : e.key === 'ArrowRight' ? $('.hp-pg.next') : null;
    if (a) go(a.href);
  });
  addEventListener('pageshow', function () { root.classList.remove('hp-leaving'); });

  /* 7. Smooth anchor scrolling for the hero buttons */
  $$('.hp-cta a').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var t = document.getElementById(a.getAttribute('href').slice(1)); if (!t) return;
      e.preventDefault(); t.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
    });
  });
})();
</script>

<?php get_footer(); ?>