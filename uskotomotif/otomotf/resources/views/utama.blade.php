<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoParts Pro — Suku Cadang Otomotif Original</title>
    <meta name="description" content="Distributor Resmi Spare Part Motor & Mobil Original. Kualitas Premium, Garansi Resmi, Harga Terbaik.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Black+Han+Sans&family=Barlow+Condensed:wght@400;600;700;800;900&family=Barlow:wght@300;400;500&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">
<style>
/* ─────────────────────────────────────────────
   TOKENS
───────────────────────────────────────────── */
:root {
    --red:      #D12020;
    --red-d:    #A01616;
    --red-glow: rgba(209,32,32,0.35);
    --red-dim:  rgba(209,32,32,0.07);
    --amber:    #E09820;
    --black:    #090A0C;
    --bg:       #0D0F13;
    --s1:       #131619;
    --s2:       #191D22;
    --s3:       #1F2530;
    --rim:      #252D3A;
    --rim2:     #2F3A4A;
    --chr:      #66788A;
    --chr2:     #8FA0B0;
    --white:    #EBF0F5;
    --green:    #1A9A58;
    --fd: 'Black Han Sans', sans-serif;
    --fc: 'Barlow Condensed', sans-serif;
    --fb: 'Barlow', sans-serif;
    --fm: 'Share Tech Mono', monospace;
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior:smooth; }
body { font-family:var(--fb); background:var(--bg); color:var(--white); overflow-x:hidden; }

::-webkit-scrollbar { width:4px; }
::-webkit-scrollbar-track { background:var(--s1); }
::-webkit-scrollbar-thumb { background:var(--red); border-radius:2px; }

/* ─────────────────────────────────────────────
   PRELOADER — clean & fast
───────────────────────────────────────────── */
#preloader {
    position:fixed; inset:0; z-index:99999;
    background:var(--black);
    display:flex; flex-direction:column;
    align-items:center; justify-content:center;
    transition:opacity .6s ease;
}
#preloader.out { opacity:0; pointer-events:none; }

.pl-ring {
    width:72px; height:72px;
    border-radius:50%;
    border:2px solid var(--rim2);
    border-top-color:var(--red);
    animation:spin .9s linear infinite;
    margin-bottom:28px;
    position:relative;
}
.pl-ring i {
    position:absolute; inset:0;
    display:flex; align-items:center; justify-content:center;
    font-size:1.5rem; color:var(--red);
}
@keyframes spin { to { transform:rotate(360deg); } }

.pl-name {
    font-family:var(--fd);
    font-size:2.2rem; letter-spacing:6px;
    color:var(--white); margin-bottom:4px;
}
.pl-name em { color:var(--red); font-style:normal; }
.pl-sub {
    font-family:var(--fm);
    font-size:0.58rem; letter-spacing:4px;
    color:var(--chr); text-transform:uppercase;
    margin-bottom:30px;
}
.pl-track { width:200px; height:2px; background:var(--rim); overflow:hidden; }
.pl-fill {
    height:100%; width:0;
    background:linear-gradient(90deg, var(--red), var(--amber));
    animation:pl-load 1.6s cubic-bezier(.4,0,.2,1) forwards;
}
@keyframes pl-load { to { width:100%; } }

/* ─────────────────────────────────────────────
   TOP ACCENT LINE
───────────────────────────────────────────── */
.accent-line {
    position:fixed; top:0; left:0; right:0; height:3px; z-index:10001;
    background:linear-gradient(90deg, var(--red) 0%, var(--red) 36%, var(--amber) 36%, var(--amber) 39%, transparent 39%);
}

/* ─────────────────────────────────────────────
   NAVBAR
───────────────────────────────────────────── */
.navbar-wrap {
    position:fixed; top:3px; left:0; right:0; z-index:1000;
    background:rgba(9,10,12,0.97);
    backdrop-filter:blur(20px);
    border-bottom:1px solid var(--rim);
    transition:border-color .3s, box-shadow .3s;
}
.navbar-wrap.scrolled {
    border-bottom-color:rgba(209,32,32,0.4);
    box-shadow:0 4px 32px rgba(0,0,0,0.5);
}
.nb-row { display:flex; align-items:stretch; height:62px; }

/* Logo */
.site-logo {
    display:flex; align-items:center; gap:12px;
    padding:0 26px 0 0;
    border-right:1px solid var(--rim);
    text-decoration:none; flex-shrink:0;
}
.logo-diamond {
    width:36px; height:36px;
    background:var(--red);
    transform:rotate(45deg);
    display:flex; align-items:center; justify-content:center;
    flex-shrink:0;
    transition:transform .4s ease;
}
.site-logo:hover .logo-diamond { transform:rotate(90deg); }
.logo-diamond i { transform:rotate(-45deg); font-size:1rem; color:white; }
.logo-text .lt { font-family:var(--fd); font-size:1.45rem; letter-spacing:3px; color:var(--white); display:block; line-height:1; }
.logo-text .lt em { color:var(--red); font-style:normal; }
.logo-text .ls { font-family:var(--fm); font-size:0.48rem; letter-spacing:2.5px; color:var(--chr); display:block; text-transform:uppercase; }

/* Nav links */
.nav-menu { list-style:none; display:flex; align-items:stretch; flex:1; margin:0; padding:0 8px; }
.nav-menu li a {
    display:flex; align-items:center; height:100%; padding:0 18px;
    font-family:var(--fc); font-weight:700; font-size:0.88rem; letter-spacing:2.5px; text-transform:uppercase;
    color:var(--chr); text-decoration:none;
    border-bottom:2px solid transparent;
    transition:color .2s, border-color .2s;
}
.nav-menu li a:hover,
.nav-menu li a.active { color:var(--white); border-bottom-color:var(--red); }

/* Nav right */
.nb-end { display:flex; align-items:center; gap:8px; padding:0 18px; border-left:1px solid var(--rim); }
.btn-g {
    padding:8px 18px; border:1px solid var(--rim2); background:transparent;
    font-family:var(--fc); font-weight:700; font-size:0.83rem; letter-spacing:2px; text-transform:uppercase;
    color:var(--chr2); text-decoration:none; border-radius:2px;
    display:flex; align-items:center; gap:6px;
    transition:all .2s;
}
.btn-g:hover { border-color:var(--chr2); color:var(--white); background:rgba(255,255,255,0.04); }
.btn-r {
    padding:8px 18px; border:none; background:var(--red); border-radius:2px;
    font-family:var(--fc); font-weight:700; font-size:0.83rem; letter-spacing:2px; text-transform:uppercase;
    color:white; text-decoration:none;
    display:flex; align-items:center; gap:6px;
    transition:background .2s;
    box-shadow:0 2px 14px var(--red-glow);
}
.btn-r:hover { background:var(--red-d); color:white; }

.user-pill {
    display:flex; align-items:center; gap:9px; padding:6px 13px;
    border:1px solid rgba(209,32,32,0.4); background:var(--red-dim);
    border-radius:2px; cursor:pointer;
    font-family:var(--fc); font-weight:700; font-size:0.83rem; letter-spacing:1px; color:var(--white);
    transition:background .2s;
}
.user-pill:hover { background:rgba(209,32,32,0.15); }
.uav { width:26px; height:26px; border-radius:50%; background:var(--red); display:flex; align-items:center; justify-content:center; font-size:0.75rem; }

.dropdown-menu {
    background:var(--s2) !important; border:1px solid var(--rim2) !important;
    border-top:2px solid var(--red) !important; border-radius:0 0 3px 3px !important;
    padding:5px !important; min-width:190px; margin-top:8px !important;
    box-shadow:0 16px 40px rgba(0,0,0,0.7) !important;
}
.dropdown-header { color:var(--red) !important; font-family:var(--fm) !important; font-size:0.62rem !important; letter-spacing:2px !important; text-transform:uppercase; padding:8px 12px 4px !important; }
.dropdown-divider { border-color:var(--rim) !important; margin:3px 0 !important; }
.dropdown-item { color:var(--white) !important; border-radius:2px !important; padding:8px 12px !important; font-family:var(--fc); font-weight:600; font-size:0.88rem; letter-spacing:1px; display:flex; align-items:center; gap:8px; transition:background .15s; }
.dropdown-item:hover { background:var(--red-dim) !important; color:var(--red) !important; }
.dropdown-item.danger:hover { background:rgba(240,80,80,0.08) !important; color:#F08080 !important; }
.nb-toggler { border:1px solid var(--rim2); background:transparent; border-radius:2px; padding:6px 10px; color:var(--chr2); font-size:1.15rem; cursor:pointer; transition:all .2s; }
.nb-toggler:hover { border-color:var(--chr2); color:var(--white); }

/* ─────────────────────────────────────────────
   HERO
───────────────────────────────────────────── */
.hero {
    position:relative; min-height:100vh; padding-top:65px;
    background:var(--black); display:flex; flex-direction:column; overflow:hidden;
}

/* Static grid background */
.hero-grid {
    position:absolute; inset:0; z-index:0;
    background-image:
        linear-gradient(rgba(37,45,58,0.5) 1px, transparent 1px),
        linear-gradient(90deg, rgba(37,45,58,0.5) 1px, transparent 1px);
    background-size:48px 48px;
}

/* Right carbon panel */
.hero-panel {
    position:absolute; top:0; right:0; bottom:0; width:50%; z-index:1;
    background:
        repeating-linear-gradient(45deg, rgba(255,255,255,0.016) 0, rgba(255,255,255,0.016) 1px, transparent 1px, transparent 4px),
        repeating-linear-gradient(-45deg, rgba(255,255,255,0.016) 0, rgba(255,255,255,0.016) 1px, transparent 1px, transparent 4px),
        var(--s1);
    clip-path:polygon(7% 0, 100% 0, 100% 100%, 0% 100%);
}
/* Red accent line on left edge of panel */
.hero-panel::before {
    content:''; position:absolute; left:0; top:10%; bottom:10%;
    width:2px;
    background:linear-gradient(180deg, transparent, var(--red) 40%, var(--amber) 60%, transparent);
    box-shadow:0 0 16px var(--red-glow);
}

/* Radial glow */
.hero-glow {
    position:absolute; z-index:2; pointer-events:none;
    top:50%; left:28%; transform:translate(-50%,-50%);
    width:700px; height:700px;
    background:radial-gradient(circle, rgba(209,32,32,0.055) 0%, transparent 60%);
}

/* Content */
.hero-body {
    position:relative; z-index:5; flex:1; display:flex; align-items:center;
    padding:60px 0 80px;
}

/* Scroll reveal */
.sr { opacity:0; transform:translateY(24px); transition:opacity .65s ease, transform .65s ease; }
.sr.in { opacity:1; transform:none; }
.sr-r { opacity:0; transform:translateX(30px); transition:opacity .65s ease, transform .65s ease; }
.sr-r.in { opacity:1; transform:none; }
.d1{transition-delay:.08s} .d2{transition-delay:.16s} .d3{transition-delay:.24s}
.d4{transition-delay:.32s} .d5{transition-delay:.40s} .d6{transition-delay:.48s}
.d7{transition-delay:.56s} .d8{transition-delay:.64s}

/* Label chip */
.hero-chip {
    display:inline-flex; align-items:center; gap:9px;
    padding:4px 13px 4px 4px; margin-bottom:20px;
    background:var(--red-dim); border:1px solid rgba(209,32,32,0.3);
}
.chip-icon { width:22px; height:22px; background:var(--red); display:flex; align-items:center; justify-content:center; font-size:0.7rem; color:white; flex-shrink:0; }
.hero-chip span { font-family:var(--fm); font-size:0.6rem; letter-spacing:3px; color:var(--red); text-transform:uppercase; }

/* Headline */
.hero-h1 {
    font-family:var(--fd);
    font-size:clamp(4rem, 8.5vw, 8.5rem);
    line-height:.88; text-transform:uppercase; letter-spacing:1px;
    margin-bottom:22px;
}
.h1-a { display:block; -webkit-text-stroke:1.5px rgba(255,255,255,0.3); color:transparent; }
.h1-b { display:block; color:var(--white); }
.h1-c { display:block; color:var(--red); }
.h1-d { display:block; color:var(--amber); }

/* Sub */
.hero-desc {
    max-width:430px; color:var(--chr2); font-size:0.98rem; font-weight:300; line-height:1.75;
    margin-bottom:32px; padding-left:14px; border-left:2px solid var(--red);
}

/* CTA */
.hero-cta { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:48px; }
.btn-cta-main {
    padding:13px 30px; background:var(--red); border:none;
    font-family:var(--fc); font-weight:800; font-size:1rem; letter-spacing:3px; text-transform:uppercase;
    color:white; text-decoration:none; cursor:pointer;
    clip-path:polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px));
    box-shadow:0 4px 22px var(--red-glow);
    display:inline-flex; align-items:center; gap:8px;
    transition:background .2s, transform .2s, box-shadow .2s;
}
.btn-cta-main:hover { background:var(--red-d); color:white; transform:translateY(-2px); box-shadow:0 8px 30px var(--red-glow); }
.btn-cta-sec {
    padding:12px 26px; background:transparent;
    border:1px solid var(--rim2);
    font-family:var(--fc); font-weight:700; font-size:0.96rem; letter-spacing:2.5px; text-transform:uppercase;
    color:var(--chr2); text-decoration:none;
    display:inline-flex; align-items:center; gap:8px;
    transition:all .2s;
}
.btn-cta-sec:hover { border-color:var(--chr2); color:var(--white); background:rgba(255,255,255,0.04); }

/* Stats */
.hero-stats { display:grid; grid-template-columns:repeat(3,1fr); border:1px solid var(--rim); }
.stat-cell {
    padding:20px 22px; border-right:1px solid var(--rim);
    position:relative; overflow:hidden; transition:background .2s; cursor:default;
}
.stat-cell:last-child { border-right:none; }
.stat-cell::after {
    content:''; position:absolute; bottom:0; left:0;
    width:0; height:2px;
    background:linear-gradient(90deg, var(--red), var(--amber));
    transition:width .35s ease;
}
.stat-cell:hover::after { width:100%; }
.stat-cell:hover { background:rgba(209,32,32,0.04); }
.stat-n { font-family:var(--fd); font-size:2.5rem; line-height:1; color:var(--white); margin-bottom:3px; }
.stat-n em { color:var(--red); font-style:normal; }
.stat-l { font-family:var(--fm); font-size:0.61rem; letter-spacing:2.5px; text-transform:uppercase; color:var(--chr); }

/* ── Hero right — info panel ── */
.hero-panel-card {
    background:var(--s2); border:1px solid var(--rim2); border-top:3px solid var(--red);
    padding:28px; position:relative;
}
.hpc-corner { position:absolute; bottom:0; right:0; width:24px; height:24px; }
.hpc-corner::before { content:''; position:absolute; bottom:0; right:0; border-style:solid; border-width:0 0 24px 24px; border-color:transparent transparent var(--bg) transparent; }

/* Gear display */
.hpc-gear {
    display:flex; justify-content:center; margin-bottom:22px;
    position:relative;
}
.hpc-ring {
    width:120px; height:120px; position:relative;
}
.hpc-ring-border {
    position:absolute; inset:0; border-radius:50%;
    border:1px solid var(--rim2);
    transition:border-color .4s;
}
.hpc-ring:hover .hpc-ring-border { border-color:rgba(209,32,32,0.5); }
.hpc-ring-spin {
    position:absolute; inset:-2px; border-radius:50%;
    border:1.5px solid transparent;
    border-top-color:var(--red);
    animation:ring-slow 8s linear infinite;
}
@keyframes ring-slow { to { transform:rotate(360deg); } }
.hpc-inner {
    position:absolute; inset:18px; border-radius:50%;
    background:radial-gradient(circle at 35% 35%, var(--s3), var(--s1));
    border:1px solid var(--rim);
    display:flex; align-items:center; justify-content:center;
}
.hpc-inner i {
    font-size:2.4rem; color:var(--red);
    animation:gear-rot 12s linear infinite;
}
@keyframes gear-rot { to { transform:rotate(360deg); } }

.hpc-title { text-align:center; margin-bottom:20px; }
.hpc-title .ht { font-family:var(--fd); font-size:1.15rem; letter-spacing:6px; color:var(--white); display:block; margin-bottom:3px; }
.hpc-title .hs { font-family:var(--fm); font-size:0.56rem; letter-spacing:2.5px; color:var(--red); text-transform:uppercase; }

/* Spec rows */
.hpc-specs {}
.hpc-row {
    display:flex; justify-content:space-between; align-items:center;
    padding:9px 0; border-bottom:1px solid var(--rim);
    font-family:var(--fc);
}
.hpc-row:last-child { border-bottom:none; }
.hpc-key { font-size:0.78rem; letter-spacing:1.5px; color:var(--chr2); text-transform:uppercase; display:flex; align-items:center; gap:7px; }
.hpc-key i { color:var(--red); font-size:0.7rem; }
.hpc-val { font-weight:800; font-size:0.88rem; font-family:var(--fm); color:var(--amber); }

/* Float badges */
.hpc-badge {
    position:absolute; background:var(--s2); border:1px solid var(--rim2);
    padding:9px 13px; display:flex; align-items:center; gap:9px;
    box-shadow:0 8px 24px rgba(0,0,0,0.5);
}
.hpc-badge i { font-size:1rem; color:var(--red); }
.hb-t { font-family:var(--fm); font-size:0.5rem; letter-spacing:2px; color:var(--chr); text-transform:uppercase; }
.hb-v { font-family:var(--fc); font-weight:700; font-size:0.82rem; color:var(--white); }
.badge-tr { top:-12px; right:-12px; }
.badge-bl { bottom:-12px; left:-12px; }

/* ─────────────────────────────────────────────
   MARQUEE
───────────────────────────────────────────── */
.marquee {
    background:var(--red); overflow:hidden;
    box-shadow:0 2px 16px var(--red-glow);
}
.mq-inner { display:flex; width:max-content; animation:mq-run 28s linear infinite; padding:10px 0; }
.mq-inner:hover { animation-play-state:paused; }
@keyframes mq-run { from{transform:translateX(0)} to{transform:translateX(-50%)} }
.mq-item { display:inline-flex; align-items:center; gap:10px; padding:0 36px; font-family:var(--fc); font-weight:700; font-size:0.9rem; letter-spacing:3.5px; text-transform:uppercase; color:white; white-space:nowrap; }
.mq-sep { opacity:0.4; font-size:0.4rem; }

/* ─────────────────────────────────────────────
   TRUST BAR
───────────────────────────────────────────── */
.trust { background:var(--s1); border-top:1px solid var(--rim); border-bottom:1px solid var(--rim); }
.trust-row { display:grid; grid-template-columns:repeat(4,1fr); }
.trust-cell {
    display:flex; align-items:center; gap:15px;
    padding:24px 22px; border-right:1px solid var(--rim);
    position:relative; overflow:hidden; transition:background .2s;
}
.trust-cell:last-child { border-right:none; }
.trust-cell::before { content:''; position:absolute; bottom:0; left:0; right:0; height:2px; background:linear-gradient(90deg, var(--red), var(--amber)); transform:scaleX(0); transition:transform .35s ease; }
.trust-cell:hover { background:var(--s2); }
.trust-cell:hover::before { transform:scaleX(1); }
.ti { width:44px; height:44px; flex-shrink:0; background:var(--red-dim); border:1px solid rgba(209,32,32,0.22); display:flex; align-items:center; justify-content:center; font-size:1.25rem; color:var(--red); transition:all .25s; }
.trust-cell:hover .ti { background:rgba(209,32,32,0.14); }
.tt { font-family:var(--fc); font-weight:700; font-size:0.93rem; letter-spacing:1px; color:var(--white); margin-bottom:2px; }
.ts { font-size:0.77rem; color:var(--chr); line-height:1.4; }

/* ─────────────────────────────────────────────
   CATALOG SECTION
───────────────────────────────────────────── */
.catalog { padding:86px 0; background:var(--bg); }

.sec-header { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:34px; }
.sec-kicker { display:flex; align-items:center; gap:10px; margin-bottom:7px; }
.kicker-bar { width:22px; height:2px; background:var(--red); }
.kicker-txt { font-family:var(--fm); font-size:0.61rem; letter-spacing:3.5px; color:var(--red); text-transform:uppercase; }
.sec-h { font-family:var(--fd); font-size:clamp(1.9rem,3.8vw,3.1rem); line-height:.92; color:var(--white); letter-spacing:1px; text-transform:uppercase; }
.sec-h em { color:var(--red); font-style:normal; }
.sec-sub { color:var(--chr); font-size:0.87rem; margin-top:6px; }
.prod-count { font-family:var(--fd); font-size:3rem; color:var(--rim2); line-height:1; text-align:right; }
.prod-count span { display:block; font-family:var(--fm); font-size:0.58rem; letter-spacing:3px; color:var(--chr); text-transform:uppercase; margin-top:3px; }

/* Filter */
.filter-row { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:36px; padding-bottom:20px; border-bottom:1px solid var(--rim); }
.ftab {
    display:inline-flex; align-items:center; gap:7px;
    padding:8px 20px; background:transparent; border:1px solid var(--rim2);
    font-family:var(--fc); font-weight:700; font-size:0.83rem; letter-spacing:2.5px; text-transform:uppercase;
    color:var(--chr2); cursor:pointer;
    clip-path:polygon(0 0, calc(100% - 7px) 0, 100% 7px, 100% 100%, 7px 100%, 0 calc(100% - 7px));
    transition:all .2s;
}
.ftab:hover { border-color:var(--chr2); color:var(--white); }
.ftab.on { background:var(--red); border-color:var(--red); color:white; box-shadow:0 3px 16px var(--red-glow); }

/* ─────────────────────────────────────────────
   PRODUCT CARD
───────────────────────────────────────────── */
.pcard {
    background:var(--s1); border:1px solid var(--rim); height:100%;
    display:flex; flex-direction:column; position:relative; overflow:hidden;
    transition:transform .3s ease, box-shadow .3s ease, border-color .3s;
}
.pcard::before { content:''; position:absolute; top:0; left:0; width:0; height:2px; background:linear-gradient(90deg, var(--red), var(--amber)); transition:width .4s ease; z-index:2; }
.pcard::after { content:''; position:absolute; top:0; right:0; z-index:2; border-style:solid; border-width:0 18px 18px 0; border-color:transparent var(--bg) transparent transparent; }
.pcard:hover { transform:translateY(-6px); box-shadow:0 18px 48px rgba(0,0,0,0.55), 0 0 0 1px rgba(209,32,32,0.2); border-color:rgba(209,32,32,0.4); }
.pcard:hover::before { width:100%; }

/* Image */
.pc-img { position:relative; height:220px; background:var(--s2); overflow:hidden; }
.pc-img img { width:100%; height:100%; object-fit:cover; filter:brightness(.88); transition:transform .5s ease, filter .3s; }
.pcard:hover .pc-img img { transform:scale(1.06); filter:brightness(.98); }

/* Category badge */
.pc-cat {
    position:absolute; top:13px; left:0; z-index:2;
    padding:4px 14px 4px 10px;
    font-family:var(--fc); font-weight:700; font-size:0.7rem; letter-spacing:2px; text-transform:uppercase;
    display:flex; align-items:center; gap:5px;
    clip-path:polygon(0 0, calc(100% - 7px) 0, 100% 50%, calc(100% - 7px) 100%, 0 100%);
}
.cat-m  { background:rgba(26,154,88,0.9);  color:#B0F5D0; }
.cat-mb { background:rgba(59,130,246,0.9); color:#BFDBFE; }
.cat-o  { background:rgba(209,32,32,0.9);  color:#FFD0D0; }

/* Hover overlay */
.pc-ov { position:absolute; inset:0; z-index:3; background:rgba(9,10,12,0.82); display:flex; align-items:center; justify-content:center; opacity:0; transition:opacity .25s; }
.pcard:hover .pc-ov { opacity:1; }
.btn-zv {
    padding:9px 22px; background:white; color:var(--black); border:none; cursor:pointer;
    font-family:var(--fc); font-weight:700; font-size:0.8rem; letter-spacing:2px; text-transform:uppercase;
    display:flex; align-items:center; gap:7px; transition:all .2s;
    clip-path:polygon(0 0, calc(100% - 6px) 0, 100% 6px, 100% 100%, 6px 100%, 0 calc(100% - 6px));
}
.btn-zv:hover { background:var(--red); color:white; }

/* Stock bar */
.pc-stock-bar { position:absolute; bottom:0; left:0; right:0; height:2px; background:var(--rim); }
.pc-stock-fill { height:100%; background:linear-gradient(90deg, var(--red-d), var(--red), var(--amber)); }

/* Body */
.pc-body { padding:18px 19px 20px; flex:1; display:flex; flex-direction:column; }
.pc-brand { font-family:var(--fm); font-size:0.62rem; letter-spacing:2.5px; color:var(--red); text-transform:uppercase; margin-bottom:5px; }
.pc-name { font-family:var(--fd); font-size:1.3rem; letter-spacing:.5px; color:var(--white); line-height:1.1; margin-bottom:8px; }
.pc-desc { font-size:0.81rem; color:var(--chr); line-height:1.6; flex:1; margin-bottom:15px; }
.pc-meta { display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-top:1px solid var(--rim); border-bottom:1px solid var(--rim); margin-bottom:13px; }
.pc-price { font-family:var(--fd); font-size:1.55rem; color:var(--white); line-height:1; }
.pc-price small { font-family:var(--fb); font-size:0.75rem; color:var(--chr); font-weight:300; }
.pc-stok { display:flex; align-items:center; gap:5px; font-family:var(--fc); font-weight:700; font-size:0.8rem; letter-spacing:1px; }
.stok-ok  { color:var(--green); }
.stok-low { color:#CCA018; }
.pc-actions { display:flex; gap:7px; }
.btn-eye {
    width:41px; height:41px; flex-shrink:0;
    background:var(--s2); border:1px solid var(--rim2);
    color:var(--chr2); font-size:0.92rem;
    display:flex; align-items:center; justify-content:center;
    cursor:pointer; transition:all .2s;
}
.btn-eye:hover { border-color:var(--chr2); color:var(--white); background:var(--s3); }
.btn-buy {
    flex:1; height:41px; background:var(--red); border:none; color:white; cursor:pointer;
    font-family:var(--fc); font-weight:800; font-size:0.92rem; letter-spacing:3px; text-transform:uppercase;
    display:flex; align-items:center; justify-content:center; gap:7px;
    clip-path:polygon(0 0, calc(100% - 6px) 0, 100% 6px, 100% 100%, 6px 100%, 0 calc(100% - 6px));
    box-shadow:0 3px 14px var(--red-glow); transition:background .2s;
}
.btn-buy:hover { background:var(--red-d); }
.btn-login-g {
    flex:1; height:41px; background:var(--s2); border:1px solid var(--rim2);
    color:var(--chr2); text-decoration:none;
    font-family:var(--fc); font-weight:700; font-size:0.88rem; letter-spacing:2px; text-transform:uppercase;
    display:flex; align-items:center; justify-content:center; gap:7px; transition:all .2s;
}
.btn-login-g:hover { border-color:var(--chr2); color:var(--white); background:var(--s3); }

.pi { transition:opacity .25s, transform .25s; }
.pi.hidden { opacity:0; transform:scale(0.97); pointer-events:none; display:none; }

/* ─────────────────────────────────────────────
   MODAL
───────────────────────────────────────────── */
.modal-content { background:var(--s2) !important; border:1px solid var(--rim2) !important; border-top:3px solid var(--red) !important; border-radius:0 !important; box-shadow:0 32px 80px rgba(0,0,0,0.8) !important; overflow:hidden; }
.modal-header { background:var(--s3) !important; border-bottom:1px solid var(--rim) !important; padding:15px 22px !important; position:relative; }
.modal-header::after { content:''; position:absolute; bottom:-1px; left:0; width:70px; height:1px; background:var(--red); }
.modal-title { font-family:var(--fc) !important; font-weight:800 !important; font-size:1rem !important; letter-spacing:3px !important; text-transform:uppercase; color:var(--white) !important; display:flex; align-items:center; gap:8px; }
.modal-title i { color:var(--red); }
.btn-close { filter:invert(1) !important; opacity:.55 !important; }
.modal-body { padding:22px !important; }
.modal-footer { background:var(--s3) !important; border-top:1px solid var(--rim) !important; padding:14px 22px !important; gap:8px; }

.m-img { width:100%; height:190px; object-fit:cover; border:1px solid var(--rim); margin-bottom:16px; display:block; }
.m-name { font-family:var(--fd); font-size:1.5rem; letter-spacing:1px; color:var(--white); line-height:1.1; margin-bottom:15px; padding-bottom:12px; border-bottom:1px solid var(--rim); }
.m-name em { color:var(--red); font-style:normal; }
.m-tbl { width:100%; border-collapse:collapse; margin-bottom:18px; }
.m-tbl tr { border-bottom:1px solid var(--rim); }
.m-tbl tr:last-child { border-bottom:none; }
.m-tbl td { padding:8px 10px; }
.mk { font-family:var(--fm); font-size:0.61rem; letter-spacing:2px; color:var(--chr2); text-transform:uppercase; width:38%; }
.mv { color:var(--white); font-weight:600; font-family:var(--fc); font-size:0.9rem; letter-spacing:.5px; }
.m-price-big { font-family:var(--fd); font-size:1.4rem; color:var(--red); }

.qlbl { font-family:var(--fm); font-size:0.61rem; letter-spacing:2.5px; color:var(--chr2); text-transform:uppercase; display:block; margin-bottom:9px; }
.qrow { display:flex; gap:5px; margin-bottom:17px; }
.qbtn { width:42px; height:42px; background:var(--s3); border:1px solid var(--rim2); color:var(--white); font-size:1.1rem; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all .2s; flex-shrink:0; }
.qbtn:hover { border-color:var(--red); color:var(--red); }
.qinp { flex:1; height:42px; background:var(--s3); border:1px solid var(--rim2); color:var(--white); font-family:var(--fd); font-size:1.3rem; letter-spacing:2px; text-align:center; transition:border-color .2s; }
.qinp:focus { border-color:var(--red); outline:none; }

.total-box { background:var(--s3); border:1px solid var(--rim); border-left:3px solid var(--red); padding:15px; }
.total-row { display:flex; justify-content:space-between; align-items:center; padding:5px 0; font-family:var(--fc); font-size:0.88rem; color:var(--chr); border-bottom:1px solid rgba(255,255,255,0.04); }
.total-row .tv { color:var(--white); font-weight:700; }
.total-grand { display:flex; justify-content:space-between; align-items:center; padding-top:12px; margin-top:3px; }
.tg-l { font-family:var(--fc); font-weight:800; font-size:0.93rem; letter-spacing:2.5px; text-transform:uppercase; color:var(--chr2); }
.tg-a { font-family:var(--fd); font-size:1.85rem; color:var(--red); letter-spacing:1px; }

.btn-conf { flex:1; padding:11px 18px; background:var(--red); border:none; color:white; cursor:pointer; font-family:var(--fc); font-weight:800; font-size:0.96rem; letter-spacing:3px; text-transform:uppercase; display:flex; align-items:center; justify-content:center; gap:8px; clip-path:polygon(0 0,calc(100% - 8px) 0,100% 8px,100% 100%,8px 100%,0 calc(100% - 8px)); box-shadow:0 4px 18px var(--red-glow); transition:background .2s; }
.btn-conf:hover { background:var(--red-d); }
.btn-conf:disabled { opacity:.55; cursor:not-allowed; }
.btn-cancel { padding:10px 18px; background:transparent; border:1px solid var(--rim2); color:var(--chr2); cursor:pointer; font-family:var(--fc); font-weight:700; font-size:0.86rem; letter-spacing:2px; text-transform:uppercase; display:flex; align-items:center; gap:7px; transition:all .2s; }
.btn-cancel:hover { border-color:var(--chr2); color:var(--white); }

/* ─────────────────────────────────────────────
   FOOTER
───────────────────────────────────────────── */
.footer { background:var(--s1); border-top:3px solid var(--red); padding:60px 0 0; position:relative; overflow:hidden; }
.footer::after { content:'AUTO'; position:absolute; bottom:18px; right:-8px; font-family:var(--fd); font-size:9rem; letter-spacing:18px; color:rgba(255,255,255,0.018); pointer-events:none; }

.ft-brand { font-family:var(--fd); font-size:1.7rem; letter-spacing:3px; color:var(--white); margin-bottom:5px; }
.ft-brand em { color:var(--red); font-style:normal; }
.ft-tag { font-family:var(--fm); font-size:0.57rem; letter-spacing:3px; color:var(--red); text-transform:uppercase; margin-bottom:12px; }
.ft-about { color:var(--chr); font-size:0.86rem; line-height:1.7; max-width:260px; }

.ft-head { font-family:var(--fc); font-weight:800; font-size:0.8rem; letter-spacing:3px; text-transform:uppercase; color:var(--chr); margin-bottom:14px; padding-bottom:9px; border-bottom:1px solid var(--rim); position:relative; }
.ft-head::after { content:''; position:absolute; bottom:-1px; left:0; width:16px; height:1px; background:var(--red); }
.ft-nav { list-style:none; }
.ft-nav li { margin-bottom:9px; }
.ft-nav a { color:var(--chr); text-decoration:none; font-size:0.86rem; font-weight:500; display:flex; align-items:center; gap:8px; transition:all .2s; }
.ft-nav a i { font-size:0.56rem; color:var(--red); transition:transform .2s; }
.ft-nav a:hover { color:var(--white); padding-left:4px; }
.ft-nav a:hover i { transform:translateX(3px); }

.ct { display:flex; align-items:flex-start; gap:11px; margin-bottom:13px; }
.ct-ico { width:28px; height:28px; flex-shrink:0; background:var(--red-dim); border:1px solid rgba(209,32,32,0.22); display:flex; align-items:center; justify-content:center; font-size:0.78rem; color:var(--red); transition:all .25s; }
.ct:hover .ct-ico { background:rgba(209,32,32,0.14); }
.ct-txt { font-size:0.82rem; color:var(--chr); line-height:1.5; }
.ct-txt strong { display:block; color:var(--white); font-family:var(--fm); font-size:0.59rem; letter-spacing:2px; text-transform:uppercase; margin-bottom:1px; }

.ft-bottom { border-top:1px solid var(--rim); padding:16px 0; margin-top:46px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; }
.ft-bottom p { color:var(--rim2); font-size:0.8rem; margin:0; }
.ft-bottom a { color:var(--red); text-decoration:none; font-weight:700; }
.ft-badges { display:flex; gap:6px; }
.fb { padding:4px 10px; border:1px solid var(--rim); font-family:var(--fm); font-size:0.57rem; letter-spacing:1.5px; color:var(--chr); text-transform:uppercase; transition:all .2s; cursor:default; }
.fb:hover { border-color:var(--red); color:var(--red); }

/* ─────────────────────────────────────────────
   BACK TO TOP
───────────────────────────────────────────── */
#btt { position:fixed; bottom:24px; right:24px; z-index:999; width:44px; height:44px; background:var(--red); color:white; border:none; cursor:pointer; font-size:1rem; clip-path:polygon(0 0,calc(100% - 7px) 0,100% 7px,100% 100%,7px 100%,0 calc(100% - 7px)); box-shadow:0 4px 18px var(--red-glow); display:none; align-items:center; justify-content:center; transition:all .2s; }
#btt.show { display:flex; }
#btt:hover { background:var(--red-d); transform:translateY(-3px); }

/* ─────────────────────────────────────────────
   RESPONSIVE
───────────────────────────────────────────── */
@media(max-width:991px){
    .nb-row{flex-wrap:wrap;height:auto;padding:10px 0;}
    .site-logo{border-right:none;padding-right:0;}
    .nb-end{border-left:none;padding:8px 0 4px;}
    .hero-panel{width:100%;clip-path:none;opacity:.25;}
    .hero-panel::before{display:none;}
    .trust-row{grid-template-columns:1fr 1fr;}
    .trust-cell{border-bottom:1px solid var(--rim);}
    .sec-header{flex-direction:column;align-items:flex-start;gap:8px;}
    .hpc-badge{display:none;}
}
@media(max-width:767px){
    .hero-stats{grid-template-columns:1fr;}
    .trust-row{grid-template-columns:1fr;}
    .trust-cell{border-right:none;}
    .ft-bottom{flex-direction:column;text-align:center;}
    .hero-h1{font-size:clamp(3rem,11vw,5.5rem);}
}
</style>
</head>
<body>

<!-- ══ PRELOADER ══ -->
<div id="preloader">
    <div class="pl-ring"><i class="bi bi-gear-fill"></i></div>
    <div class="pl-name">AUTO<em>PARTS</em> PRO</div>
    <div class="pl-sub">Distributor Resmi Suku Cadang Otomotif</div>
    <div class="pl-track"><div class="pl-fill"></div></div>
</div>

<!-- Accent line -->
<div class="accent-line"></div>

<!-- ══ NAVBAR ══ -->
<nav class="navbar-wrap" id="navbar">
    <div class="container">
        <div class="nb-row">

            <a class="site-logo" href="/">
                <div class="logo-diamond"><i class="bi bi-gear-fill"></i></div>
                <div class="logo-text">
                    <span class="lt">AUTO<em>PARTS</em> PRO</span>
                    <span class="ls">Suku Cadang Otomotif Terpercaya</span>
                </div>
            </a>

            <button class="nb-toggler ms-auto me-3 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#nm">
                <i class="bi bi-list"></i>
            </button>

            <div class="collapse navbar-collapse" id="nm">
                <ul class="nav-menu">
                    <li><a href="/" class="active">Beranda</a></li>
                    <li><a href="#katalog">Katalog</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                </ul>
            </div>

            <div class="nb-end">
                @if(!Auth::check())
                    <a class="btn-g" href="/admin"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
                    <a class="btn-r" href="/register"><i class="bi bi-person-plus-fill"></i> Daftar</a>
                @else
                    <div class="dropdown">
                        <div class="user-pill" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="uav"><i class="bi bi-person-fill"></i></div>
                            <span>{{ Auth::user()->email }}</span>
                            <i class="bi bi-chevron-down" style="font-size:.6rem"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header"><i class="bi bi-shield-fill-check me-1"></i>{{ Auth::user()->role }}</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/admin"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</nav>

<!-- ══ HERO ══ -->
<section class="hero">
    <div class="hero-grid"></div>
    <div class="hero-panel"></div>
    <div class="hero-glow"></div>

    <div class="hero-body">
        <div class="container">
            <div class="row align-items-center g-5">

                <!-- Left -->
                <div class="col-lg-6">
                    <div class="hero-chip sr d1">
                        <div class="chip-icon"><i class="bi bi-gear-fill"></i></div>
                        <span>Indonesia's Trusted Auto Parts Store</span>
                    </div>

                    <h1 class="hero-h1">
                        <span class="h1-a sr d2">SUKU</span>
                        <span class="h1-b sr d3">CADANG</span>
                        <span class="h1-c sr d4">ORIGINAL</span>
                        <span class="h1-d sr d5">PREMIUM</span>
                    </h1>

                    <p class="hero-desc sr d5">
                        Distributor resmi spare part motor & mobil terlengkap. Garansi keaslian 100%, harga transparan, pengiriman kilat ke seluruh Indonesia.
                    </p>

                    <div class="hero-cta sr d6">
                        <a href="#katalog" class="btn-cta-main">
                            <i class="bi bi-grid-3x3-gap-fill"></i> Lihat Katalog
                        </a>
                        <a href="#kontak" class="btn-cta-sec">
                            <i class="bi bi-headset"></i> Konsultasi Gratis
                        </a>
                    </div>

                    <div class="hero-stats sr d7">
                        <div class="stat-cell">
                            <div class="stat-n">5K<em>+</em></div>
                            <div class="stat-l">Produk Tersedia</div>
                        </div>
                        <div class="stat-cell">
                            <div class="stat-n">10K<em>+</em></div>
                            <div class="stat-l">Pelanggan Puas</div>
                        </div>
                        <div class="stat-cell">
                            <div class="stat-n">100<em>%</em></div>
                            <div class="stat-l">Original Parts</div>
                        </div>
                    </div>
                </div>

                <!-- Right — Info Panel -->
                <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                    <div style="position:relative; width:340px;" class="sr-r d3">

                        <div class="hpc-badge badge-tr">
                            <i class="bi bi-patch-check-fill"></i>
                            <div><div class="hb-t">Certified</div><div class="hb-v">OEM Original</div></div>
                        </div>

                        <div class="hero-panel-card">
                            <div class="hpc-corner"></div>

                            <div class="hpc-gear">
                                <div class="hpc-ring">
                                    <div class="hpc-ring-border"></div>
                                    <div class="hpc-ring-spin"></div>
                                    <div class="hpc-inner"><i class="bi bi-gear-wide-connected"></i></div>
                                </div>
                            </div>

                            <div class="hpc-title">
                                <span class="ht">AUTO PARTS PRO</span>
                                <span class="hs">● ORIGINAL ● BERGARANSI ● TERPERCAYA ●</span>
                            </div>

                            <div class="hpc-specs">
                                <div class="hpc-row">
                                    <span class="hpc-key"><i class="bi bi-shield-fill-check"></i> Garansi</span>
                                    <span class="hpc-val">12 BULAN</span>
                                </div>
                                <div class="hpc-row">
                                    <span class="hpc-key"><i class="bi bi-truck-front-fill"></i> Pengiriman</span>
                                    <span class="hpc-val">EXPRESS</span>
                                </div>
                                <div class="hpc-row">
                                    <span class="hpc-key"><i class="bi bi-headset"></i> Support</span>
                                    <span class="hpc-val">24/7</span>
                                </div>
                                <div class="hpc-row">
                                    <span class="hpc-key"><i class="bi bi-award-fill"></i> Status</span>
                                    <span class="hpc-val">DIST. RESMI</span>
                                </div>
                            </div>
                        </div>

                        <div class="hpc-badge badge-bl">
                            <i class="bi bi-truck-front-fill"></i>
                            <div><div class="hb-t">Pengiriman</div><div class="hb-v">Seluruh Indonesia</div></div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ══ MARQUEE ══ -->
<div class="marquee">
    <div class="mq-inner">
        <span class="mq-item"><i class="bi bi-gear-fill"></i> SPARE PART ORIGINAL <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-bicycle"></i> MOTOR &amp; MOBIL <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-patch-check-fill"></i> GARANSI RESMI 12 BULAN <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-truck-front-fill"></i> PENGIRIMAN SELURUH INDONESIA <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-headset"></i> KONSULTASI MEKANIK 24/7 <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-tags-fill"></i> HARGA GROSIR TERBAIK <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-award-fill"></i> DISTRIBUTOR RESMI <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-gear-fill"></i> SPARE PART ORIGINAL <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-bicycle"></i> MOTOR &amp; MOBIL <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-patch-check-fill"></i> GARANSI RESMI 12 BULAN <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-truck-front-fill"></i> PENGIRIMAN SELURUH INDONESIA <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-headset"></i> KONSULTASI MEKANIK 24/7 <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-tags-fill"></i> HARGA GROSIR TERBAIK <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-award-fill"></i> DISTRIBUTOR RESMI <span class="mq-sep">◆</span></span>
    </div>
</div>

<!-- ══ TRUST BAR ══ -->
<div class="trust">
    <div class="container-fluid">
        <div class="trust-row">
            <div class="trust-cell sr d1">
                <div class="ti"><i class="bi bi-patch-check-fill"></i></div>
                <div><div class="tt">100% Original</div><div class="ts">Sertifikat keaslian dari distributor resmi</div></div>
            </div>
            <div class="trust-cell sr d2">
                <div class="ti"><i class="bi bi-shield-fill-check"></i></div>
                <div><div class="tt">Garansi 12 Bulan</div><div class="ts">Jaminan garansi produk resmi pabrik</div></div>
            </div>
            <div class="trust-cell sr d3">
                <div class="ti"><i class="bi bi-truck-front-fill"></i></div>
                <div><div class="tt">Pengiriman Express</div><div class="ts">Ke seluruh Indonesia, tracking real-time</div></div>
            </div>
            <div class="trust-cell sr d4">
                <div class="ti"><i class="bi bi-headset"></i></div>
                <div><div class="tt">Konsultasi Gratis</div><div class="ts">Tim mekanik ahli siap membantu 24/7</div></div>
            </div>
        </div>
    </div>
</div>

<!-- ══ CATALOG ══ -->
<section class="catalog" id="katalog">
    <div class="container">

        <div class="sec-header">
            <div>
                <div class="sec-kicker sr">
                    <div class="kicker-bar"></div>
                    <span class="kicker-txt">Katalog Produk</span>
                </div>
                <h2 class="sec-h sr d1">SUKU CADANG <em>PILIHAN</em><br>TERBAIK KAMI</h2>
                <p class="sec-sub sr d2">Pilih spare part berkualitas sesuai kebutuhan kendaraan Anda</p>
            </div>
            <div class="prod-count d-none d-md-block sr">
                {{ count($produk) }}<span>produk tersedia</span>
            </div>
        </div>

        <div class="filter-row sr d1">
            <button class="ftab on" data-filter="all"><i class="bi bi-grid-3x3-gap-fill"></i> Semua Produk</button>
            <button class="ftab" data-filter="motor"><i class="bi bi-bicycle"></i> Motor</button>
            <button class="ftab" data-filter="mobil"><i class="bi bi-car-front-fill"></i> Mobil</button>
        </div>

        <div class="row g-4" id="prodGrid">
            @foreach ($produk as $p)
                @php
                    $cat     = strtolower($p->nama);
                    $stokPct = min(100, ($p->stok / max($p->stok, 50)) * 100);
                @endphp
                <div class="col-xl-4 col-md-6 pi sr" data-cat="{{ $cat }}">
                    <div class="pcard">
                        <div class="pc-img">
                            <span class="pc-cat {{ $cat=='motor'?'cat-m':($cat=='mobil'?'cat-mb':'cat-o') }}">
                                @if($cat=='motor')<i class="bi bi-bicycle"></i> MOTOR
                                @elseif($cat=='mobil')<i class="bi bi-car-front-fill"></i> MOBIL
                                @else<i class="bi bi-tools"></i> {{ strtoupper($p->nama) }}
                                @endif
                            </span>
                            <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->tipe }}" loading="lazy">
                            <div class="pc-ov">
                                <a href="{{ asset('storage/'.$p->image) }}" class="btn-zv glightbox" data-gallery="produk">
                                    <i class="bi bi-zoom-in"></i> Lihat Detail
                                </a>
                            </div>
                            <div class="pc-stock-bar">
                                <div class="pc-stock-fill" style="width:{{ $stokPct }}%"></div>
                            </div>
                        </div>

                        <div class="pc-body">
                            <div class="pc-brand">{{ $p->jenis }}</div>
                            <h4 class="pc-name">{{ strtoupper($p->tipe) }}</h4>
                            <p class="pc-desc">Spare part original berkualitas tinggi untuk performa optimal kendaraan Anda. Garansi resmi pabrik 12 bulan.</p>
                            <div class="pc-meta">
                                <div class="pc-price"><small>Rp</small>{{ number_format($p->harga,0,',','.') }}</div>
                                <div class="pc-stok {{ $p->stok<=5?'stok-low':'stok-ok' }}">
                                    <i class="bi bi-{{ $p->stok<=5?'exclamation-triangle-fill':'box-seam-fill' }}"></i>
                                    {{ $p->stok }} unit
                                </div>
                            </div>
                            <div class="pc-actions">
                                <button class="btn-eye" onclick="window.open('{{ asset('storage/'.$p->image) }}','_blank')" title="Lihat Gambar">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                                @if(Auth::check() && Auth::user()->role=='Guest')
                                    <button type="button" class="btn-buy" data-bs-toggle="modal" data-bs-target="#m{{ $p->id }}">
                                        <i class="bi bi-cart-plus-fill"></i> Beli Sekarang
                                    </button>
                                @elseif(!Auth::check())
                                    <a href="/admin" class="btn-login-g">
                                        <i class="bi bi-box-arrow-in-right"></i> Masuk untuk Beli
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MODAL -->
                <div class="modal fade" id="m{{ $p->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><i class="bi bi-bag-check-fill"></i> FORM PEMBELIAN</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-4">
                                    <div class="col-md-5">
                                        <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->tipe }}" class="m-img">
                                        <table class="m-tbl">
                                            <tr><td class="mk">Jenis</td><td class="mv">{{ $p->jenis }}</td></tr>
                                            <tr><td class="mk">Kategori</td><td class="mv">{{ $p->nama }}</td></tr>
                                            <tr><td class="mk">Stok</td><td class="mv">{{ $p->stok }} Unit</td></tr>
                                            <tr><td class="mk">Garansi</td><td class="mv">12 Bulan Resmi</td></tr>
                                            <tr><td class="mk">Harga</td><td class="mv"><span class="m-price-big">Rp {{ number_format($p->harga,0,',','.') }}</span></td></tr>
                                        </table>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="m-name">{{ $p->tipe }} <em>—</em> <small style="font-size:.88rem;color:var(--chr);font-family:var(--fm);">{{ $p->jenis }}</small></div>
                                        <form action="/pembelian/storeinput" method="post" id="pf{{ $p->id }}">
                                            @csrf
                                            <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                            <input type="hidden" name="harga" value="{{ $p->harga }}">
                                            <span class="qlbl">Jumlah Pembelian</span>
                                            <div class="qrow">
                                                <button type="button" class="qbtn" onclick="decQ('{{ $p->id }}')"><i class="bi bi-dash-lg"></i></button>
                                                <input type="number" name="banyak" id="q{{ $p->id }}" class="qinp" value="1" min="1" max="{{ $p->stok }}" required onchange="rc('{{ $p->id }}',{{ $p->harga }},{{ $p->stok }})">
                                                <button type="button" class="qbtn" onclick="incQ('{{ $p->id }}',{{ $p->stok }})"><i class="bi bi-plus-lg"></i></button>
                                            </div>
                                            <div class="total-box">
                                                <div class="total-row"><span>Harga Satuan</span><span class="tv">Rp {{ number_format($p->harga,0,',','.') }}</span></div>
                                                <div class="total-row"><span>Jumlah</span><span class="tv" id="dq{{ $p->id }}">1 Unit</span></div>
                                                <div class="total-grand">
                                                    <span class="tg-l"><i class="bi bi-receipt-cutoff me-2"></i>Total Bayar</span>
                                                    <span class="tg-a" id="dt{{ $p->id }}">Rp {{ number_format($p->harga,0,',','.') }}</span>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn-cancel" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Batal</button>
                                <button type="submit" form="pf{{ $p->id }}" class="btn-conf" id="sb{{ $p->id }}"><i class="bi bi-check-circle-fill"></i> Konfirmasi Beli</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($produk->isEmpty())
            <div style="text-align:center;padding:64px 20px;color:var(--chr);">
                <i class="bi bi-inbox" style="font-size:2.8rem;color:var(--rim2);display:block;margin-bottom:14px;"></i>
                <p style="font-family:var(--fm);font-size:.68rem;letter-spacing:3px;text-transform:uppercase;">Belum ada produk tersedia</p>
            </div>
        @endif

    </div>
</section>

<!-- ══ FOOTER ══ -->
<footer class="footer" id="kontak">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 sr">
                <div class="ft-brand"><i class="bi bi-gear-fill"></i> AUTO<em>PARTS</em> PRO</div>
                <div class="ft-tag">◆ Toko Suku Cadang Otomotif Indonesia ◆</div>
                <p class="ft-about">Distributor resmi suku cadang motor dan mobil terpercaya. Produk original bergaransi, harga transparan, layanan profesional untuk semua merek kendaraan.</p>
            </div>
            <div class="col-6 col-lg-2 sr d2">
                <div class="ft-head">Navigasi</div>
                <ul class="ft-nav">
                    <li><a href="/"><i class="bi bi-chevron-right"></i> Beranda</a></li>
                    <li><a href="#katalog"><i class="bi bi-chevron-right"></i> Katalog</a></li>
                    @if(!Auth::check())
                        <li><a href="/admin"><i class="bi bi-chevron-right"></i> Masuk</a></li>
                        <li><a href="/register"><i class="bi bi-chevron-right"></i> Daftar</a></li>
                    @else
                        <li><a href="/admin"><i class="bi bi-chevron-right"></i> Dashboard</a></li>
                    @endif
                </ul>
            </div>
            <div class="col-6 col-lg-2 sr d3">
                <div class="ft-head">Layanan</div>
                <ul class="ft-nav">
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Spare Part Motor</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Spare Part Mobil</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Konsultasi Mekanik</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Garansi Produk</a></li>
                </ul>
            </div>
            <div class="col-lg-4 sr d4">
                <div class="ft-head">Kontak</div>
                <div class="ct"><div class="ct-ico"><i class="bi bi-geo-alt-fill"></i></div><div class="ct-txt"><strong>Alamat</strong> Jakarta, Indonesia</div></div>
                <div class="ct"><div class="ct-ico"><i class="bi bi-telephone-fill"></i></div><div class="ct-txt"><strong>Telepon / WA</strong> +62 812-3456-7890</div></div>
                <div class="ct"><div class="ct-ico"><i class="bi bi-envelope-fill"></i></div><div class="ct-txt"><strong>Email</strong> info@autopartspro.com</div></div>
                <div class="ct"><div class="ct-ico"><i class="bi bi-clock-fill"></i></div><div class="ct-txt"><strong>Jam Operasional</strong> Senin–Sabtu: 08.00 – 21.00 WIB</div></div>
            </div>
        </div>
        <div class="ft-bottom">
            <p>&copy; 2026 <strong>AutoParts Pro</strong>. All Rights Reserved. Designed by <a href="https://rpl-tamsis2jakarta.webnode.page/" target="_blank">RPL TAMSIS 2 JAKARTA</a></p>
            <div class="ft-badges">
                <div class="fb">OEM Certified</div>
                <div class="fb">Secure Checkout</div>
                <div class="fb">Original Parts</div>
            </div>
        </div>
    </div>
</footer>

<button id="btt" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
/* ── PRELOADER ──────────────────────── */
window.addEventListener('load', () => {
    setTimeout(() => {
        const pl = document.getElementById('preloader');
        pl.classList.add('out');
        setTimeout(() => pl.style.display = 'none', 650);
        // trigger hero reveals after preloader
        document.querySelectorAll('.hero .sr, .hero .sr-r').forEach(el => el.classList.add('in'));
    }, 1800);
});

/* ── LIGHTBOX ───────────────────────── */
GLightbox({ selector: '.glightbox', touchNavigation: true });

/* ── NAVBAR SCROLL ──────────────────── */
const navbar = document.getElementById('navbar');
const btt    = document.getElementById('btt');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
    btt.classList.toggle('show', window.scrollY > 400);
}, { passive: true });
btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

/* ── SCROLL REVEAL ──────────────────── */
const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('in');
            obs.unobserve(e.target);
        }
    });
}, { threshold: 0.12 });
document.querySelectorAll('.sr, .sr-r').forEach(el => {
    if (!el.closest('.hero')) obs.observe(el);
});

/* ── FILTER TABS ────────────────────── */
document.querySelectorAll('.ftab').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.ftab').forEach(b => b.classList.remove('on'));
        this.classList.add('on');
        const f = this.dataset.filter;
        document.querySelectorAll('.pi').forEach(item => {
            const show = f === 'all' || item.dataset.cat === f;
            if (show) {
                item.classList.remove('hidden');
                item.style.display = '';
            } else {
                item.classList.add('hidden');
                setTimeout(() => { if (item.classList.contains('hidden')) item.style.display = 'none'; }, 260);
            }
        });
    });
});

/* ── QTY HELPERS ────────────────────── */
function getH(id) { return +document.querySelector(`#pf${id} input[name="harga"]`).value; }
function incQ(id, max) { const i = document.getElementById('q'+id); if (+i.value < max) { i.value = +i.value + 1; rc(id, getH(id), max); } }
function decQ(id) { const i = document.getElementById('q'+id); if (+i.value > 1) { i.value = +i.value - 1; rc(id, getH(id), +i.getAttribute('max')); } }
function rc(id, h, max) {
    const i = document.getElementById('q'+id);
    let q = parseInt(i.value);
    if (!q || q < 1) { q = 1; i.value = 1; }
    if (q > max)     { q = max; i.value = max; }
    document.getElementById('dq'+id).textContent = q + ' Unit';
    document.getElementById('dt'+id).textContent = 'Rp ' + (h * q).toLocaleString('id-ID');
}

/* ── MODAL RECALC ON OPEN ───────────── */
document.querySelectorAll('.modal').forEach(m => {
    m.addEventListener('shown.bs.modal', function () {
        const id = this.id.replace('m', '');
        const f  = document.getElementById('pf'+id);
        if (!f) return;
        rc(id, +f.querySelector('input[name="harga"]').value, +f.querySelector('input[name="banyak"]').getAttribute('max'));
    });
});

/* ── FORM SUBMIT ────────────────────── */
document.querySelectorAll('[id^="pf"]').forEach(form => {
    form.addEventListener('submit', function (e) {
        const inp = document.getElementById('q' + this.id.replace('pf', ''));
        const q = parseInt(inp.value), mx = +inp.getAttribute('max');
        if (!q || q < 1) { e.preventDefault(); alert('⚠ Jumlah pembelian minimal 1 unit!'); return; }
        if (q > mx)      { e.preventDefault(); alert(`⚠ Stok tersedia hanya ${mx} unit!`); return; }
        const id  = this.id.replace('pf', '');
        const btn = document.getElementById('sb'+id);
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> MEMPROSES...';
        btn.disabled  = true;
    });
});

/* ── SMOOTH SCROLL ──────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const t = document.querySelector(a.getAttribute('href'));
        if (t) {
            e.preventDefault();
            t.scrollIntoView({ behavior: 'smooth', block: 'start' });
            const c = document.getElementById('nm');
            if (c && c.classList.contains('show')) bootstrap.Collapse.getInstance(c)?.hide();
        }
    });
});
</script>
</body>
</html>
