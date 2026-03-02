<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoltMoto — Spare Part Motor Listrik Original</title>
    <meta name="description" content="Distributor Resmi Spare Part Motor Listrik EV Original. Kualitas Premium, Garansi Resmi, Harga Terbaik.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@300;400;500;600;700;800&family=Rajdhani:wght@400;500;600;700&family=JetBrains+Mono:wght@300;400;500;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">

<style>
:root {
    /* MOTO THEME: Neon Green & Dark Carbon */
    --neon-green: #10B981;
    --neon-green-l: #34D399;
    --neon-green-glow: rgba(16, 185, 129, 0.40);
    --neon-green-dim: rgba(16, 185, 129, 0.10);

    --neon-cyan: #06B6D4;
    --neon-cyan-glow: rgba(6, 182, 212, 0.30);

    --carbon-bg: #0B0E14;
    --carbon-1: #11151F;
    --carbon-2: #181D29;
    --carbon-3: #1F2636;

    --border-rim: #2A344A;
    --border-rim2: #374561;

    --text-main: #F3F4F6;
    --text-muted: #9CA3AF;
    --text-dim: #6B7280;

    --alert-amber: #F59E0B;
    --alert-red: #EF4444;

    --fd: 'Oxanium', sans-serif;
    --fc: 'Rajdhani', sans-serif;
    --fm: 'JetBrains Mono', monospace;
}

*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }
body { font-family: var(--fc); background: var(--carbon-bg); color: var(--text-main); overflow-x: hidden; }

::-webkit-scrollbar { width: 6px; }
::-webkit-scrollbar-track { background: var(--carbon-1); }
::-webkit-scrollbar-thumb { background: var(--neon-green); border-radius: 3px; }

/* PRELOADER */
#preloader { position: fixed; inset: 0; z-index: 99999; background: var(--carbon-bg); display: flex; flex-direction: column; align-items: center; justify-content: center; transition: opacity .6s ease; }
#preloader.out { opacity: 0; pointer-events: none; }
.pl-ring { width: 80px; height: 80px; border-radius: 50%; border: 3px solid var(--border-rim); border-top-color: var(--neon-green); border-right-color: var(--neon-cyan); animation: spin .8s linear infinite; margin-bottom: 28px; position: relative; }
.pl-ring i { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: var(--neon-green); }
@keyframes spin { to { transform: rotate(360deg); } }
.pl-name { font-family: var(--fd); font-size: 2.5rem; letter-spacing: 6px; color: var(--text-main); margin-bottom: 4px; font-weight: 800; text-transform: uppercase; }
.pl-name em { color: var(--neon-green); font-style: normal; }
.pl-sub { font-family: var(--fm); font-size: 0.65rem; letter-spacing: 4px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 32px; }
.pl-track { width: 250px; height: 2px; background: var(--border-rim); overflow: hidden; border-radius: 2px; }
.pl-fill { height: 100%; width: 0; background: linear-gradient(90deg, var(--neon-cyan), var(--neon-green)); animation: pl-load 1.8s cubic-bezier(.4,0,.2,1) forwards; box-shadow: 0 0 15px var(--neon-green-glow); }
@keyframes pl-load { to { width: 100%; } }

/* ACCENT LINE */
.accent-line { position: fixed; top: 0; left: 0; right: 0; height: 3px; z-index: 10001; background: linear-gradient(90deg, var(--neon-cyan), var(--neon-green)); }

/* NAVBAR */
.navbar-wrap { position: fixed; top: 3px; left: 0; right: 0; z-index: 1000; background: rgba(11, 14, 20, 0.85); backdrop-filter: blur(16px); border-bottom: 1px solid var(--border-rim); transition: all .3s; }
.navbar-wrap.scrolled { background: rgba(11, 14, 20, 0.98); border-bottom-color: var(--neon-green-glow); box-shadow: 0 4px 30px rgba(0, 0, 0, 0.8); }
.nb-row { display: flex; align-items: stretch; height: 70px; }
.site-logo { display: flex; align-items: center; gap: 15px; padding: 0 30px 0 0; border-right: 1px solid var(--border-rim); text-decoration: none; flex-shrink: 0; }
.logo-bolt { width: 42px; height: 42px; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-green)); display: flex; align-items: center; justify-content: center; transition: transform .4s ease, filter .3s; border-radius: 8px; transform: skewX(-10deg); }
.site-logo:hover .logo-bolt { transform: skewX(-10deg) scale(1.1); filter: drop-shadow(0 0 12px var(--neon-green-glow)); }
.logo-bolt i { font-size: 1.2rem; color: var(--carbon-bg); transform: skewX(10deg); }
.logo-text .lt { font-family: var(--fd); font-size: 1.6rem; letter-spacing: 3px; color: var(--text-main); display: block; line-height: 1; font-weight: 800; }
.logo-text .lt em { color: var(--neon-green); font-style: normal; }
.logo-text .ls { font-family: var(--fm); font-size: 0.5rem; letter-spacing: 2px; color: var(--text-muted); display: block; text-transform: uppercase; margin-top: 4px; }
.nav-menu { list-style: none; display: flex; align-items: stretch; flex: 1; margin: 0; padding: 0 15px; }
.nav-menu li a { display: flex; align-items: center; height: 100%; padding: 0 20px; font-family: var(--fd); font-weight: 700; font-size: 0.85rem; letter-spacing: 2px; text-transform: uppercase; color: var(--text-muted); text-decoration: none; border-bottom: 3px solid transparent; transition: color .2s, border-color .2s; }
.nav-menu li a:hover, .nav-menu li a.active { color: var(--neon-green); border-bottom-color: var(--neon-green); }
.nb-end { display: flex; align-items: center; gap: 10px; padding: 0 20px; border-left: 1px solid var(--border-rim); }

/* BUTTONS */
.btn-r { padding: 8px 22px; border: none; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-green)); font-family: var(--fd); font-weight: 700; font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; color: var(--carbon-bg); text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all .2s; border-radius: 4px; transform: skewX(-10deg); cursor: pointer; }
.btn-r > * { transform: skewX(10deg); }
.btn-r:hover { filter: brightness(1.2); box-shadow: 0 0 20px var(--neon-green-glow); color: var(--carbon-bg); }
.btn-g { padding: 8px 22px; border: 1px solid var(--border-rim2); background: transparent; font-family: var(--fd); font-weight: 600; font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; color: var(--text-muted); text-decoration: none; border-radius: 4px; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all .2s; transform: skewX(-10deg); cursor: pointer; }
.btn-g > * { transform: skewX(10deg); }
.btn-g:hover { border-color: var(--neon-green); color: var(--neon-green); background: var(--neon-green-dim); }

.btn-cart { position: relative; width: 44px; height: 44px; background: var(--carbon-2); border: 1px solid var(--border-rim2); border-radius: 6px; color: var(--text-muted); font-size: 1.2rem; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all .2s; flex-shrink: 0; }
.btn-cart:hover { border-color: var(--neon-green); color: var(--neon-green); background: var(--neon-green-dim); }
.btn-cart.has-items { border-color: var(--neon-green-glow); color: var(--neon-green); }
.cart-badge { position: absolute; top: -8px; right: -8px; min-width: 20px; height: 20px; border-radius: 10px; background: var(--neon-green); color: var(--carbon-bg); font-family: var(--fm); font-size: 0.65rem; font-weight: 700; display: none; align-items: center; justify-content: center; padding: 0 5px; box-shadow: 0 0 10px var(--neon-green-glow); }
.cart-badge.show { display: flex; }
.cart-badge.pop { animation: badge-pop .3s ease; }
@keyframes badge-pop { 0% { transform: scale(1) } 50% { transform: scale(1.5) } 100% { transform: scale(1) } }

/* USER MENU */
.user-pill { display: flex; align-items: center; gap: 10px; padding: 6px 16px; border: 1px solid var(--neon-green-glow); background: var(--neon-green-dim); border-radius: 6px; cursor: pointer; font-family: var(--fd); font-weight: 600; font-size: 0.8rem; letter-spacing: 1px; color: var(--text-main); transition: background .2s; }
.user-pill:hover { background: rgba(16, 185, 129, 0.2); }
.uav { width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg, var(--neon-cyan), var(--neon-green)); display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: var(--carbon-bg); }
.dropdown-menu { background: var(--carbon-2) !important; border: 1px solid var(--border-rim2) !important; border-top: 3px solid var(--neon-green) !important; padding: 8px !important; margin-top: 12px !important; box-shadow: 0 20px 50px rgba(0,0,0,0.9) !important; }
.dropdown-header { color: var(--neon-cyan) !important; font-family: var(--fm) !important; font-size: 0.65rem !important; letter-spacing: 2px !important; padding: 8px 12px !important; }
.dropdown-item { color: var(--text-main) !important; font-family: var(--fd); font-weight: 600; font-size: 0.85rem; padding: 8px 12px !important; border-radius: 4px; transition: background .2s; display: flex; align-items: center; gap: 8px; }
.dropdown-item:hover { background: var(--neon-green-dim) !important; color: var(--neon-green) !important; }
.dropdown-item.danger:hover { background: rgba(239, 68, 68, 0.1) !important; color: var(--alert-red) !important; }

/* HERO SECTION */
.hero { position: relative; min-height: 100vh; padding-top: 70px; display: flex; flex-direction: column; overflow: hidden; }
.hero-grid { position: absolute; inset: 0; background-image: linear-gradient(var(--border-rim) 1px, transparent 1px), linear-gradient(90deg, var(--border-rim) 1px, transparent 1px); background-size: 60px 60px; opacity: 0.3; }
.hero-grid::after { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at center, transparent 0%, var(--carbon-bg) 70%); }
.hero-glow { position: absolute; top: 30%; left: 10%; width: 50vw; height: 50vw; background: radial-gradient(circle, var(--neon-green-dim) 0%, transparent 60%); z-index: 1; pointer-events: none; }
.hero-body { position: relative; z-index: 5; flex: 1; display: flex; align-items: center; padding: 80px 0; }

.sr { opacity: 0; transform: translateY(30px); transition: opacity .7s ease, transform .7s ease; }
.sr.in { opacity: 1; transform: none; }
.d1 { transition-delay: .1s } .d2 { transition-delay: .2s } .d3 { transition-delay: .3s } .d4 { transition-delay: .4s } .d5 { transition-delay: .5s } .d6 { transition-delay: .6s }

.hero-chip { display: inline-flex; align-items: center; gap: 12px; padding: 6px 20px 6px 6px; margin-bottom: 25px; background: rgba(16, 185, 129, 0.05); border: 1px solid var(--neon-green-glow); border-radius: 30px; }
.chip-icon { width: 28px; height: 28px; background: var(--neon-green); display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: var(--carbon-bg); border-radius: 50%; }
.hero-chip span { font-family: var(--fm); font-size: 0.65rem; letter-spacing: 3px; color: var(--neon-green); text-transform: uppercase; font-weight: 700; }

.hero-h1 { font-family: var(--fd); font-size: clamp(3rem, 7vw, 6.5rem); line-height: 0.9; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 30px; font-weight: 800; }
.h1-a { display: block; -webkit-text-stroke: 1px var(--border-rim2); color: transparent; }
.h1-b { display: block; color: var(--text-main); }
.h1-c { display: block; color: var(--neon-green); text-shadow: 0 0 30px var(--neon-green-glow); }

.hero-desc { max-width: 500px; color: var(--text-muted); font-size: 1rem; font-weight: 500; line-height: 1.8; margin-bottom: 40px; border-left: 3px solid var(--neon-green); padding-left: 20px; }

.btn-cta-main { padding: 16px 36px; background: var(--neon-green); border: none; font-family: var(--fd); font-weight: 800; font-size: 0.95rem; letter-spacing: 3px; text-transform: uppercase; color: var(--carbon-bg); text-decoration: none; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; transition: all .3s; border-radius: 4px; transform: skewX(-10deg); box-shadow: 0 10px 30px var(--neon-green-glow); }
.btn-cta-main > * { transform: skewX(10deg); }
.btn-cta-main:hover { background: var(--neon-green-l); transform: skewX(-10deg) translateY(-3px); box-shadow: 0 15px 40px rgba(16, 185, 129, 0.6); }

/* STATS */
.hero-stats { display: flex; gap: 30px; margin-top: 50px; border-top: 1px solid var(--border-rim); padding-top: 30px; }
.stat-item { flex: 1; }
.stat-n { font-family: var(--fd); font-size: 2.8rem; font-weight: 800; color: var(--text-main); line-height: 1; margin-bottom: 5px; }
.stat-n em { color: var(--neon-green); font-style: normal; }
.stat-l { font-family: var(--fm); font-size: 0.65rem; letter-spacing: 2px; color: var(--text-muted); text-transform: uppercase; }

/* CATALOG SECTION */
.catalog { padding: 100px 0; background: var(--carbon-1); position: relative; border-top: 2px solid var(--neon-green); }
.sec-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 50px; border-bottom: 1px solid var(--border-rim); padding-bottom: 30px; }
.sec-kicker { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
.kicker-bar { width: 30px; height: 2px; background: var(--neon-green); }
.kicker-txt { font-family: var(--fm); font-size: 0.7rem; letter-spacing: 4px; color: var(--neon-green); text-transform: uppercase; font-weight: 700; }
.sec-h { font-family: var(--fd); font-size: clamp(2rem, 4vw, 3.5rem); line-height: 1; color: var(--text-main); letter-spacing: 2px; text-transform: uppercase; font-weight: 800; }
.sec-h em { color: var(--neon-green); font-style: normal; }

/* PRODUCT CARDS */
.pcard { background: var(--carbon-2); border: 1px solid var(--border-rim); height: 100%; display: flex; flex-direction: column; position: relative; overflow: hidden; transition: all .3s ease; border-radius: 8px; }
.pcard::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 0; background: var(--neon-green); transition: height .4s ease; z-index: 5; }
.pcard:hover { transform: translateY(-8px); border-color: var(--neon-green-glow); box-shadow: 0 20px 40px rgba(0,0,0,0.6); }
.pcard:hover::before { height: 100%; }

.pc-img { position: relative; height: 220px; background: var(--carbon-3); overflow: hidden; }
.pc-img img { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.8) contrast(1.1); transition: transform .6s ease, filter .3s; }
.pcard:hover .pc-img img { transform: scale(1.1); filter: brightness(1) contrast(1.1); }

.pc-cat { position: absolute; top: 15px; right: 15px; z-index: 2; padding: 6px 12px; font-family: var(--fm); font-weight: 700; font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase; background: rgba(11, 14, 20, 0.9); color: var(--neon-green); border: 1px solid var(--neon-green-glow); border-radius: 4px; backdrop-filter: blur(4px); }

.pc-stock-bar { position: absolute; bottom: 0; left: 0; right: 0; height: 3px; background: var(--border-rim); }
.pc-stock-fill { height: 100%; background: var(--neon-green); box-shadow: 0 0 10px var(--neon-green-glow); }

.pc-body { padding: 25px 20px; flex: 1; display: flex; flex-direction: column; }
.pc-brand { font-family: var(--fm); font-size: 0.65rem; letter-spacing: 2px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 8px; }
.pc-name { font-family: var(--fd); font-size: 1.3rem; letter-spacing: 1px; color: var(--text-main); line-height: 1.2; margin-bottom: 15px; font-weight: 700; }

.pc-meta { display: flex; justify-content: space-between; align-items: flex-end; margin-top: auto; padding-top: 20px; border-top: 1px dashed var(--border-rim); margin-bottom: 20px; }
.pc-price { font-family: var(--fd); font-size: 1.6rem; color: var(--neon-green); font-weight: 800; line-height: 1; }
.pc-price small { font-size: 0.8rem; color: var(--text-muted); font-weight: 500; margin-right: 4px; }
.pc-stok { font-family: var(--fm); font-size: 0.75rem; color: var(--text-main); display: flex; align-items: center; gap: 6px; }
.stok-ok i { color: var(--neon-green); }
.stok-low i { color: var(--alert-amber); }

.pc-actions { display: flex; gap: 10px; }
.btn-buy { flex: 1; height: 46px; background: var(--neon-green); border: none; color: var(--carbon-bg); cursor: pointer; font-family: var(--fd); font-weight: 800; font-size: 0.85rem; letter-spacing: 2px; text-transform: uppercase; border-radius: 4px; transition: all .2s; }
.btn-buy:hover { background: var(--neon-green-l); box-shadow: 0 5px 20px var(--neon-green-glow); }
.btn-cart-add { width: 46px; height: 46px; background: transparent; border: 1px solid var(--border-rim2); color: var(--text-main); border-radius: 4px; font-size: 1.1rem; cursor: pointer; transition: all .2s; display: flex; align-items: center; justify-content: center; }
.btn-cart-add:hover { border-color: var(--neon-green); color: var(--neon-green); background: var(--neon-green-dim); }

/* SIDEBAR KERANJANG */
.cart-overlay { position: fixed; inset: 0; z-index: 9000; background: rgba(0,0,0,0.8); backdrop-filter: blur(8px); opacity: 0; pointer-events: none; transition: opacity .3s ease; }
.cart-overlay.open { opacity: 1; pointer-events: all; }
.cart-sidebar { position: fixed; top: 0; right: 0; bottom: 0; z-index: 9001; width: 450px; max-width: 100vw; background: var(--carbon-1); border-left: 2px solid var(--neon-green); display: flex; flex-direction: column; transform: translateX(100%); transition: transform .4s cubic-bezier(0.16, 1, 0.3, 1); box-shadow: -20px 0 50px rgba(0,0,0,0.8); }
.cart-sidebar.open { transform: translateX(0); }

.cart-hd { padding: 25px; background: var(--carbon-2); border-bottom: 1px solid var(--border-rim); display: flex; align-items: center; justify-content: space-between; }
.cart-title { font-family: var(--fd); font-size: 1.2rem; font-weight: 800; letter-spacing: 3px; color: var(--text-main); display: flex; align-items: center; gap: 10px; }
.cart-title i { color: var(--neon-green); }
.cart-close { background: transparent; border: none; color: var(--text-muted); font-size: 1.5rem; cursor: pointer; transition: color .2s; }
.cart-close:hover { color: var(--alert-red); }

/* Custom Checkbox dalam Keranjang */
.cart-select-all { padding: 12px 25px; background: var(--carbon-3); border-bottom: 1px solid var(--border-rim); display: flex; align-items: center; gap: 12px; }
.moto-checkbox { width: 18px; height: 18px; accent-color: var(--neon-green); cursor: pointer; }

.cart-items { flex: 1; overflow-y: auto; padding: 15px 25px; }
.citem { display: flex; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--border-rim); align-items: center; transition: opacity 0.3s; }
.citem.unselected { opacity: 0.5; }
.citem-check { display: flex; align-items: center; justify-content: center; }
.citem-img { width: 75px; height: 75px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-rim2); }
.citem-info { flex: 1; }
.citem-name { font-family: var(--fd); font-size: 1rem; font-weight: 700; color: var(--text-main); line-height: 1.2; margin-bottom: 5px; }
.citem-price { font-family: var(--fm); font-size: 0.75rem; color: var(--neon-green); margin-bottom: 10px; }
.citem-actions { display: flex; align-items: center; gap: 10px; }
.cq-btn { width: 28px; height: 28px; background: var(--carbon-3); border: 1px solid var(--border-rim2); color: var(--text-main); border-radius: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all .2s; }
.cq-btn:hover { border-color: var(--neon-green); color: var(--neon-green); }
.cq-val { font-family: var(--fm); font-size: 0.9rem; color: var(--text-main); width: 30px; text-align: center; border: none; background: transparent; }
.cdel-btn { margin-left: auto; color: var(--text-muted); background: transparent; border: none; font-size: 1.1rem; cursor: pointer; }
.cdel-btn:hover { color: var(--alert-red); }

.cart-foot { padding: 25px; background: var(--carbon-2); border-top: 1px solid var(--border-rim); }
.cart-total { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.ct-label { font-family: var(--fm); font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 2px; }
.ct-value { font-family: var(--fd); font-size: 1.8rem; font-weight: 800; color: var(--text-main); }
.btn-checkout { width: 100%; padding: 16px; background: var(--neon-green); border: none; border-radius: 4px; font-family: var(--fd); font-weight: 800; font-size: 1rem; letter-spacing: 2px; text-transform: uppercase; color: var(--carbon-bg); cursor: pointer; transition: all .2s; }
.btn-checkout:hover:not(:disabled) { background: var(--neon-green-l); box-shadow: 0 5px 20px var(--neon-green-glow); transform: translateY(-2px); }
.btn-checkout:disabled { background: var(--border-rim2); color: var(--text-muted); cursor: not-allowed; box-shadow: none; }

/* TOAST */
.toast-cart { position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%) translateY(20px); background: var(--carbon-2); border: 1px solid var(--neon-green); padding: 15px 25px; border-radius: 6px; display: flex; align-items: center; gap: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.8); z-index: 99999; opacity: 0; pointer-events: none; transition: all .3s ease; font-family: var(--fd); font-size: 0.9rem; font-weight: 600; color: var(--text-main); }
.toast-cart.show { opacity: 1; transform: translateX(-50%) translateY(0); }
.toast-cart i { color: var(--neon-green); font-size: 1.2rem; }

/* MODAL FIXES */
.modal-content { background: var(--carbon-2); border: 1px solid var(--border-rim2); border-radius: 8px; }
.modal-header { border-bottom: 1px solid var(--border-rim); padding: 20px 25px; }
.modal-title { font-family: var(--fd); font-weight: 800; color: var(--text-main); letter-spacing: 2px; }
.btn-close { filter: invert(1); }
.modal-body { padding: 25px; }
.modal-footer { border-top: 1px solid var(--border-rim); padding: 20px 25px; }
.m-img { width: 100%; border-radius: 8px; border: 1px solid var(--border-rim2); margin-bottom: 20px; }

@media(max-width: 991px) {
    .hero-h1 { font-size: 3rem; }
    .cart-sidebar { width: 100%; }
}
</style>
</head>
<body>

<div id="preloader">
    <div class="pl-ring"><i class="bi bi-lightning-charge-fill"></i></div>
    <div class="pl-name">VOLT<em>MOTO</em></div>
    <div class="pl-sub">High Performance EV Motorcycle Parts</div>
    <div class="pl-track"><div class="pl-fill"></div></div>
</div>

<div class="accent-line"></div>

<nav class="navbar-wrap" id="navbar">
    <div class="container">
        <div class="nb-row">
            <a class="site-logo" href="/">
                <div class="logo-bolt"><i class="bi bi-lightning-charge-fill"></i></div>
                <div class="logo-text">
                    <span class="lt">VOLT<em>MOTO</em></span>
                    <span class="ls">Spare Part Motor Listrik Original</span>
                </div>
            </a>
            <div class="collapse navbar-collapse d-none d-lg-flex" id="nm">
                <ul class="nav-menu">
                    <li><a href="/" class="active">Beranda</a></li>
                    <li><a href="#katalog">Katalog Parts</a></li>
                </ul>
            </div>
            <div class="nb-end">
                @if(Auth::check() && Auth::user()->role=='Guest')
                <button class="btn-cart" id="cartNavBtn" onclick="openCart()" title="Keranjang">
                    <i class="bi bi-cart3"></i>
                    <span class="cart-badge" id="cartNavBadge">0</span>
                </button>
                @endif
                @if(!Auth::check())
                    <a class="btn-g" href="/admin"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
                    <a class="btn-r" href="/register"><i class="bi bi-person-plus-fill"></i> Daftar</a>
                @else
                    <div class="dropdown">
                        <div class="user-pill" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="uav"><i class="bi bi-person-fill"></i></div>
                            <span>{{ Auth::user()->email }}</span>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">{{ Auth::user()->role }}</h6></li>
                            <li><a class="dropdown-item" href="/admin">Dashboard</a></li>
                            <li><form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item danger">Keluar</button></form></li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="hero-grid"></div>
    <div class="hero-glow"></div>
    <div class="hero-body">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="hero-chip sr d1">
                        <div class="chip-icon"><i class="bi bi-battery-charging"></i></div>
                        <span>Upgrade Kuda Besi Listrikmu</span>
                    </div>
                    <h1 class="hero-h1 sr d2">
                        <span class="h1-a">SPARE PART</span>
                        <span class="h1-b">MOTOR</span>
                        <span class="h1-c">LISTRIK</span>
                    </h1>
                    <p class="hero-desc sr d3">Pusat komponen Motor Listrik (EV) terlengkap. Tersedia Dinamo, Controller, Baterai, hingga Aksesoris modifikasi. 100% Original, Garansi Resmi, dan Siap Pacu.</p>
                    <div class="sr d4">
                        <a href="#katalog" class="btn-cta-main"><i class="bi bi-gear-wide-connected"></i> Eksplorasi Katalog</a>
                    </div>

                    <div class="hero-stats sr d5">
                        <div class="stat-item"><div class="stat-n">100<em>%</em></div><div class="stat-l">Part Original</div></div>
                        <div class="stat-item"><div class="stat-n">24<em>/7</em></div><div class="stat-l">Support Teknisi</div></div>
                        <div class="stat-item"><div class="stat-n">1Thn</div><div class="stat-l">Garansi Resmi</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="catalog" id="katalog">
    <div class="container">
        <div class="sec-header sr">
            <div>
                <div class="sec-kicker"><div class="kicker-bar"></div><span class="kicker-txt">Katalog Parts Motor EV</span></div>
                <h2 class="sec-h">KOMPONEN <em>PERFORMA</em></h2>
            </div>
        </div>

        <div class="row g-4" id="prodGrid">
            @foreach ($produk as $p)
                @php
                    $cat = strtolower($p->nama);
                    $stokPct = min(100, ($p->stok / max($p->stok, 50)) * 100);
                @endphp
                <div class="col-xl-3 col-lg-4 col-md-6 sr">
                    <div class="pcard">
                        <div class="pc-img">
                            <span class="pc-cat"><i class="bi bi-plugin"></i> {{ $p->nama }}</span>
                            <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->tipe }}" loading="lazy">
                            <div class="pc-stock-bar"><div class="pc-stock-fill" style="width:{{ $stokPct }}%"></div></div>
                        </div>
                        <div class="pc-body">
                            <div class="pc-brand">{{ $p->jenis }}</div>
                            <h4 class="pc-name">{{ strtoupper($p->tipe) }}</h4>
                            <div class="pc-meta">
                                <div>
                                    <div class="pc-price"><small>Rp</small>{{ number_format($p->harga,0,',','.') }}</div>
                                    <div class="pc-stok {{ $p->stok<=5?'stok-low':'stok-ok' }}"><i class="bi bi-layers-fill"></i> Stok: {{ $p->stok }} Unit</div>
                                </div>
                            </div>
                            <div class="pc-actions">
                                @if(Auth::check() && Auth::user()->role=='Guest')
                                    <button type="button" class="btn-cart-add" title="Tambah ke Keranjang"
                                        onclick="addToCart({id: {{ $p->id }}, tipe: '{!! addslashes($p->tipe) !!}', jenis: '{!! addslashes($p->jenis) !!}', harga: {{ $p->harga }}, stok: {{ $p->stok }}, image: '{{ asset('storage/'.$p->image) }}'})">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                    <button type="button" class="btn-buy" data-bs-toggle="modal" data-bs-target="#m{{ $p->id }}">Beli</button>
                                @elseif(!Auth::check())
                                    <a href="/admin" class="btn-buy" style="display:flex;align-items:center;justify-content:center;text-decoration:none;">Login untuk Beli</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="m{{ $p->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Konfirmasi Pembelian</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->tipe }}" class="m-img">
                                <h4 style="font-family:var(--fd); font-weight:700;">{{ $p->tipe }}</h4>
                                <p style="color:var(--neon-green); font-size:1.3rem; font-family:var(--fd); font-weight:800; margin-bottom:20px;">Rp {{ number_format($p->harga,0,',','.') }}</p>

                                <form action="/pembelian/storeinput" method="post" id="pf{{ $p->id }}">
                                    @csrf
                                    <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                    <input type="hidden" name="harga" value="{{ $p->harga }}">

                                    <label style="font-family:var(--fm); font-size:0.8rem; color:var(--text-muted); margin-bottom:10px; display:block;">JUMLAH PEMBELIAN</label>
                                    <div style="display:flex; gap:10px;">
                                        <button type="button" class="btn-cart-add" onclick="updateQty('q{{ $p->id }}', -1, {{ $p->stok }})"><i class="bi bi-dash"></i></button>
                                        <input type="number" name="banyak" id="q{{ $p->id }}" value="1" min="1" max="{{ $p->stok }}" readonly style="background:var(--carbon-3); border:1px solid var(--border-rim); color:#fff; text-align:center; width:60px; border-radius:4px; font-family:var(--fd); font-weight:700;">
                                        <button type="button" class="btn-cart-add" onclick="updateQty('q{{ $p->id }}', 1, {{ $p->stok }})"><i class="bi bi-plus"></i></button>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn-g" data-bs-dismiss="modal" style="flex:1; justify-content:center;">Batal</button>
                                <button type="submit" form="pf{{ $p->id }}" class="btn-r" style="flex:1; justify-content:center;">Lanjut Beli</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-hd">
        <div class="cart-title"><i class="bi bi-cart3"></i> KERANJANG MOTO</div>
        <button class="cart-close" onclick="closeCart()"><i class="bi bi-x-lg"></i></button>
    </div>

    <div class="cart-select-all" id="cartSelectAllRow">
        <input type="checkbox" id="selectAllCheckbox" class="moto-checkbox" onchange="toggleSelectAllCart()">
        <label for="selectAllCheckbox" style="font-family: var(--fm); font-size: 0.8rem; color: var(--text-main); cursor: pointer; user-select:none;">Pilih Semua Barang</label>
    </div>

    <div class="cart-items" id="cartItemsList">
        </div>

    <div class="cart-foot" id="cartFoot" style="display:none;">
        <div class="cart-total">
            <span class="ct-label">Total Dipilih</span>
            <span class="ct-value" id="cartGrandTotal">Rp 0</span>
        </div>
        <button class="btn-checkout" id="btnCheckoutTrigger" onclick="prosesCheckoutCart()">
            <i class="bi bi-lightning-charge-fill"></i> Checkout Sekarang
        </button>
    </div>
</div>

<div class="modal fade" id="checkoutConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: 1px solid var(--neon-green); box-shadow: 0 0 30px rgba(16, 185, 129, 0.2);">
            <div class="modal-header border-bottom-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(1); opacity: 0.5;"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div style="width: 80px; height: 80px; background: var(--neon-green-dim); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; border: 1px solid var(--neon-green-glow);">
                    <i class="bi bi-cart-check-fill" style="font-size: 2.5rem; color: var(--neon-green);"></i>
                </div>
                <h4 style="font-family: var(--fd); font-weight: 800; color: var(--text-main); letter-spacing: 1px;">KONFIRMASI CHECKOUT</h4>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 15px;">
                    Anda akan memproses pesanan untuk <strong id="checkoutTotalItems" style="color: var(--neon-green);">0</strong> jenis spare part terpilih.
                </p>
                <div style="background: var(--carbon-3); padding: 15px; border-radius: 6px; margin: 20px 0; border: 1px dashed var(--border-rim2);">
                    <span style="font-family: var(--fm); font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Total Tagihan</span>
                    <div id="checkoutGrandTotalDisplay" style="font-family: var(--fd); font-size: 1.8rem; font-weight: 800; color: var(--text-main);">Rp 0</div>
                </div>
                <p style="color: var(--text-dim); font-size: 0.8rem; margin-bottom: 0;">Lanjutkan ke proses sistem pembayaran?</p>
            </div>
            <div class="modal-footer border-top-0 pt-0 pb-4 d-flex justify-content-center gap-3">
                <button type="button" class="btn-g" data-bs-dismiss="modal" style="width: 130px; justify-content: center;">Batal</button>
                <button type="button" class="btn-r" id="btnConfirmCheckoutAction" style="width: 180px; justify-content: center;"><i class="bi bi-lightning-charge-fill"></i> Lanjutkan</button>
            </div>
        </div>
    </div>
</div>

<form id="hiddenCartForm" action="/pembelian/storeinput" method="post" style="display:none;">
    @csrf
    <div id="hiddenCartFields"></div>
</form>

<div class="toast-cart" id="toastCart">
    <i class="bi bi-check-circle-fill"></i>
    <span id="toastCartMsg">Berhasil ditambahkan ke keranjang!</span>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // PRELOADER & ANIMASI DOM
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.getElementById('preloader').classList.add('out');
            document.querySelectorAll('.sr').forEach(el => el.classList.add('in'));
        }, 1200);
    });

    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    // FUNGSI UNTUK MODAL BELI LANGSUNG
    function updateQty(inputId, change, maxStok) {
        const input = document.getElementById(inputId);
        let val = parseInt(input.value) + change;
        if (val < 1) val = 1;
        if (val > maxStok) val = maxStok;
        input.value = val;
    }

    // --- LOGIKA KERANJANG (CART SYSTEM DENGAN CHECKBOX) ---
    let cart = JSON.parse(sessionStorage.getItem('voltmoto_cart') || '[]');

    function saveCart() {
        sessionStorage.setItem('voltmoto_cart', JSON.stringify(cart));
        renderCart();
    }

    function formatRp(n) {
        return 'Rp ' + n.toLocaleString('id-ID');
    }

    function showToast(msg) {
        const toast = document.getElementById('toastCart');
        document.getElementById('toastCartMsg').textContent = msg;
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    function addToCart(product) {
        const existing = cart.find(i => i.id === product.id);
        if (existing) {
            if (existing.qty < product.stok) {
                existing.qty++;
                showToast(`+1 ${product.tipe} di keranjang`);
            } else {
                alert(`Stok maksimal untuk ${product.tipe} adalah ${product.stok} unit.`);
                return;
            }
        } else {
            // Default "selected: true" agar saat ditambah otomatis tercentang
            cart.push({ ...product, qty: 1, selected: true });
            showToast(`${product.tipe} masuk ke keranjang`);
        }

        // Animasi badge
        const badge = document.getElementById('cartNavBadge');
        if(badge) {
            badge.classList.remove('pop');
            void badge.offsetWidth;
            badge.classList.add('pop');
        }

        saveCart();
    }

    function cartChangeQty(id, change, maxStok) {
        const item = cart.find(i => i.id === id);
        if (!item) return;

        let newQty = item.qty + change;
        if (newQty < 1) return;
        if (newQty > maxStok) {
            alert('Stok tidak mencukupi!');
            return;
        }

        item.qty = newQty;
        saveCart();
    }

    function cartRemove(id) {
        cart = cart.filter(i => i.id !== id);
        saveCart();
    }

    // Fungsi centang per item
    function toggleCartItemSelection(id) {
        const item = cart.find(i => i.id === id);
        if (item) {
            item.selected = !item.selected;
            saveCart();
        }
    }

    // Fungsi centang semua (Select All)
    function toggleSelectAllCart() {
        const isChecked = document.getElementById('selectAllCheckbox').checked;
        cart.forEach(item => {
            item.selected = isChecked;
        });
        saveCart();
    }

    function renderCart() {
        const list = document.getElementById('cartItemsList');
        const foot = document.getElementById('cartFoot');
        const selectAllRow = document.getElementById('cartSelectAllRow');
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const badge = document.getElementById('cartNavBadge');
        const btnNav = document.getElementById('cartNavBtn');
        const btnCheckout = document.getElementById('btnCheckoutTrigger');

        let grandTotal = 0;
        let totalItemsInCart = 0;
        let selectedItemsCount = 0;

        list.innerHTML = '';

        if (cart.length === 0) {
            list.innerHTML = `<div style="text-align:center; padding: 40px 20px; color: var(--text-muted); font-family:var(--fm); font-size:0.8rem;">
                <i class="bi bi-cart-x" style="font-size: 3rem; display:block; margin-bottom:15px; color:var(--border-rim2);"></i>
                KERANJANG KOSONG
            </div>`;
            foot.style.display = 'none';
            selectAllRow.style.display = 'none';
            if(badge) { badge.classList.remove('show'); badge.textContent = '0'; }
            if(btnNav) { btnNav.classList.remove('has-items'); }
            return;
        }

        foot.style.display = 'block';
        selectAllRow.style.display = 'flex';

        cart.forEach(item => {
            // Fix untuk item lawas yang mungkin belum ada properti 'selected' di sessionnya
            if(typeof item.selected === 'undefined') item.selected = true;

            totalItemsInCart += item.qty;

            // Jika item dicentang, masuk hitungan tagihan dan total barang terpilih
            if(item.selected) {
                grandTotal += (item.harga * item.qty);
                selectedItemsCount++;
            }

            list.innerHTML += `
                <div class="citem ${item.selected ? '' : 'unselected'}">
                    <div class="citem-check">
                        <input type="checkbox" class="moto-checkbox" ${item.selected ? 'checked' : ''} onchange="toggleCartItemSelection(${item.id})">
                    </div>
                    <img class="citem-img" src="${item.image}" alt="${item.tipe}">
                    <div class="citem-info">
                        <div class="citem-name">${item.tipe}</div>
                        <div class="citem-price">${formatRp(item.harga)}</div>
                        <div class="citem-actions">
                            <button class="cq-btn" onclick="cartChangeQty(${item.id}, -1, ${item.stok})"><i class="bi bi-dash"></i></button>
                            <input class="cq-val" type="text" value="${item.qty}" readonly>
                            <button class="cq-btn" onclick="cartChangeQty(${item.id}, 1, ${item.stok})"><i class="bi bi-plus"></i></button>
                            <button class="cdel-btn" onclick="cartRemove(${item.id})" title="Hapus"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>
            `;
        });

        // Update Total Tagihan Text
        document.getElementById('cartGrandTotal').textContent = formatRp(grandTotal);

        // Update checkbox Pilih Semua
        if (selectAllCheckbox) {
            selectAllCheckbox.checked = (selectedItemsCount === cart.length && cart.length > 0);
        }

        // Disable tombol checkout kalau tidak ada yang dicentang satupun
        if (selectedItemsCount === 0) {
            btnCheckout.disabled = true;
            btnCheckout.innerHTML = '<i class="bi bi-cart-x"></i> Pilih Barang Dulu';
        } else {
            btnCheckout.disabled = false;
            btnCheckout.innerHTML = '<i class="bi bi-lightning-charge-fill"></i> Checkout Sekarang';
        }

        // Update Badge (Badge tetap menampilkan total kuantitas seluruh barang yg ada di keranjang)
        if(badge) {
            badge.textContent = totalItemsInCart;
            badge.classList.add('show');
        }
        if(btnNav) { btnNav.classList.add('has-items'); }
    }

    function openCart() {
        document.getElementById('cartSidebar').classList.add('open');
        document.getElementById('cartOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeCart() {
        document.getElementById('cartSidebar').classList.remove('open');
        document.getElementById('cartOverlay').classList.remove('open');
        document.body.style.overflow = '';
    }

    // FUNGSI MEMUNCULKAN MODAL CHECKOUT
    function prosesCheckoutCart() {
        const itemsToCheckout = cart.filter(item => item.selected);
        if (itemsToCheckout.length === 0) return;

        // Update teks di dalam modal sesuai data yang di-check
        document.getElementById('checkoutTotalItems').textContent = itemsToCheckout.length;
        document.getElementById('checkoutGrandTotalDisplay').textContent = document.getElementById('cartGrandTotal').textContent;

        // Tutup sidebar keranjang
        closeCart();

        // Tampilkan custom modal
        setTimeout(() => {
            var checkoutModal = new bootstrap.Modal(document.getElementById('checkoutConfirmModal'));
            checkoutModal.show();
        }, 300);
    }

    // FUNGSI SAAT TOMBOL "LANJUTKAN" DI MODAL DIKLIK
    document.getElementById('btnConfirmCheckoutAction').addEventListener('click', function() {
        const form = document.getElementById('hiddenCartForm');
        const fields = document.getElementById('hiddenCartFields');
        fields.innerHTML = '';

        // Pisahkan mana yang dicentang (untuk dicheckout) dan yang tidak (ditinggal)
        const itemsToCheckout = cart.filter(item => item.selected);
        const remainingItems = cart.filter(item => !item.selected);

        // Buat input tersembunyi untuk dikirim ke backend (HANYA YANG DICENTANG)
        itemsToCheckout.forEach(item => {
            fields.innerHTML += `
                <input type="hidden" name="kodeproduk[]" value="${item.id}">
                <input type="hidden" name="harga[]" value="${item.harga}">
                <input type="hidden" name="banyak[]" value="${item.qty}">
            `;
        });

        // Ubah tampilan tombol jadi loading
        this.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses...';
        this.style.pointerEvents = 'none';
        this.style.filter = 'brightness(0.7)';

        // Kosongkan barang yang sudah di-checkout dari Session, Sisakan yang tidak dicentang
        cart = remainingItems;
        saveCart();

        // Submit form
        form.submit();
    });

    // Inisialisasi awal
    renderCart();
</script>
</body>
</html>
