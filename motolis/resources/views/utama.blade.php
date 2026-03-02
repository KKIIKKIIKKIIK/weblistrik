<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoltParts — Spare Part Mobil Listrik Original</title>
    <meta name="description" content="Distributor Resmi Spare Part Mobil Listrik EV Original. Kualitas Premium, Garansi Resmi, Harga Terbaik.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@300;400;500;600;700;800&family=Rajdhani:wght@400;500;600;700&family=JetBrains+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">
<style>
:root {
    --ocean:      #0A6EBD;
    --ocean-d:    #075499;
    --ocean-l:    #1A8FDF;
    --ocean-glow: rgba(10,110,189,0.40);
    --ocean-dim:  rgba(10,110,189,0.09);
    --cyan:       #00C2E0;
    --cyan-glow:  rgba(0,194,224,0.30);
    --stone-dk:   #0E1217;
    --stone-bg:   #131820;
    --stone-1:    #191F29;
    --stone-2:    #1E2630;
    --stone-3:    #252E3A;
    --stone-rim:  #2C3645;
    --stone-rim2: #384455;
    --stone-mid:  #5A6A7E;
    --stone-lt:   #8A9DB5;
    --cloud:      #EEF4FA;
    --cloud-d:    #C8D8E8;
    --cloud-dim:  rgba(238,244,250,0.06);
    --volt:       #39E27A;
    --volt-glow:  rgba(57,226,122,0.30);
    --volt-dim:   rgba(57,226,122,0.08);
    --amber:      #E8A020;
    --fd: 'Oxanium', sans-serif;
    --fc: 'Rajdhani', sans-serif;
    --fm: 'JetBrains Mono', monospace;
}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:var(--fc);background:var(--stone-bg);color:var(--cloud);overflow-x:hidden;}
::-webkit-scrollbar{width:4px;}
::-webkit-scrollbar-track{background:var(--stone-1);}
::-webkit-scrollbar-thumb{background:var(--ocean);border-radius:2px;}

/* PRELOADER */
#preloader{position:fixed;inset:0;z-index:99999;background:var(--stone-dk);display:flex;flex-direction:column;align-items:center;justify-content:center;transition:opacity .6s ease;}
#preloader.out{opacity:0;pointer-events:none;}
.pl-ring{width:80px;height:80px;border-radius:50%;border:2px solid var(--stone-rim2);border-top-color:var(--cyan);border-right-color:var(--ocean);animation:spin .8s linear infinite;margin-bottom:28px;position:relative;}
.pl-ring i{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:var(--volt);}
@keyframes spin{to{transform:rotate(360deg);}}
.pl-name{font-family:var(--fd);font-size:2.4rem;letter-spacing:8px;color:var(--cloud);margin-bottom:4px;font-weight:800;}
.pl-name em{color:var(--cyan);font-style:normal;}
.pl-sub{font-family:var(--fm);font-size:0.57rem;letter-spacing:4px;color:var(--stone-mid);text-transform:uppercase;margin-bottom:32px;}
.pl-track{width:220px;height:1px;background:var(--stone-rim);overflow:hidden;}
.pl-fill{height:100%;width:0;background:linear-gradient(90deg,var(--ocean),var(--cyan),var(--volt));animation:pl-load 1.8s cubic-bezier(.4,0,.2,1) forwards;box-shadow:0 0 10px var(--cyan-glow);}
@keyframes pl-load{to{width:100%;}}

/* ACCENT LINE */
.accent-line{position:fixed;top:0;left:0;right:0;height:2px;z-index:10001;background:linear-gradient(90deg,var(--ocean) 0%,var(--ocean) 30%,var(--cyan) 30%,var(--cyan) 50%,var(--volt) 50%,var(--volt) 52%,transparent 52%);}

/* NAVBAR */
.navbar-wrap{position:fixed;top:2px;left:0;right:0;z-index:1000;background:rgba(13,18,23,0.96);backdrop-filter:blur(24px);border-bottom:1px solid var(--stone-rim);transition:border-color .3s,box-shadow .3s;}
.navbar-wrap.scrolled{border-bottom-color:rgba(10,110,189,0.5);box-shadow:0 4px 32px rgba(0,0,0,0.6);}
.nb-row{display:flex;align-items:stretch;height:64px;}
.site-logo{display:flex;align-items:center;gap:13px;padding:0 28px 0 0;border-right:1px solid var(--stone-rim);text-decoration:none;flex-shrink:0;}
.logo-bolt{width:38px;height:38px;flex-shrink:0;background:linear-gradient(135deg,var(--ocean),var(--cyan));clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%);display:flex;align-items:center;justify-content:center;transition:transform .4s ease,filter .3s;}
.site-logo:hover .logo-bolt{transform:rotate(30deg);filter:drop-shadow(0 0 8px var(--cyan-glow));}
.logo-bolt i{font-size:1rem;color:white;}
.logo-text .lt{font-family:var(--fd);font-size:1.5rem;letter-spacing:4px;color:var(--cloud);display:block;line-height:1;font-weight:800;}
.logo-text .lt em{color:var(--cyan);font-style:normal;}
.logo-text .ls{font-family:var(--fm);font-size:0.46rem;letter-spacing:3px;color:var(--stone-mid);display:block;text-transform:uppercase;margin-top:2px;}
.nav-menu{list-style:none;display:flex;align-items:stretch;flex:1;margin:0;padding:0 8px;}
.nav-menu li a{display:flex;align-items:center;height:100%;padding:0 20px;font-family:var(--fd);font-weight:600;font-size:0.82rem;letter-spacing:2.5px;text-transform:uppercase;color:var(--stone-lt);text-decoration:none;border-bottom:2px solid transparent;transition:color .2s,border-color .2s;}
.nav-menu li a:hover,.nav-menu li a.active{color:var(--cloud);border-bottom-color:var(--cyan);}
.nb-end{display:flex;align-items:center;gap:8px;padding:0 20px;border-left:1px solid var(--stone-rim);}
.btn-g{padding:8px 18px;border:1px solid var(--stone-rim2);background:transparent;font-family:var(--fd);font-weight:600;font-size:0.78rem;letter-spacing:2px;text-transform:uppercase;color:var(--stone-lt);text-decoration:none;border-radius:3px;display:flex;align-items:center;gap:6px;transition:all .2s;}
.btn-g:hover{border-color:var(--ocean-l);color:var(--cloud);background:var(--ocean-dim);}
.btn-r{padding:8px 20px;border:none;background:linear-gradient(135deg,var(--ocean),var(--cyan));border-radius:3px;font-family:var(--fd);font-weight:700;font-size:0.78rem;letter-spacing:2px;text-transform:uppercase;color:white;text-decoration:none;display:flex;align-items:center;gap:6px;transition:all .2s;box-shadow:0 2px 14px var(--ocean-glow);}
.btn-r:hover{filter:brightness(1.1);color:white;}
.btn-cart{position:relative;width:42px;height:42px;background:var(--stone-2);border:1px solid var(--stone-rim2);border-radius:3px;color:var(--stone-lt);font-size:1.1rem;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;flex-shrink:0;}
.btn-cart:hover{border-color:var(--cyan);color:var(--cyan);background:rgba(0,194,224,0.08);}
.btn-cart.has-items{border-color:rgba(0,194,224,0.5);color:var(--cyan);}
.cart-badge{position:absolute;top:-7px;right:-7px;min-width:18px;height:18px;border-radius:9px;background:linear-gradient(135deg,var(--ocean),var(--cyan));color:white;font-family:var(--fm);font-size:0.58rem;display:none;align-items:center;justify-content:center;padding:0 4px;box-shadow:0 2px 8px var(--ocean-glow);}
.cart-badge.show{display:flex;}
.cart-badge.pop{animation:badge-pop .3s ease;}
@keyframes badge-pop{0%{transform:scale(1)}50%{transform:scale(1.5)}100%{transform:scale(1)}}
.user-pill{display:flex;align-items:center;gap:9px;padding:7px 14px;border:1px solid rgba(10,110,189,0.5);background:var(--ocean-dim);border-radius:3px;cursor:pointer;font-family:var(--fd);font-weight:600;font-size:0.78rem;letter-spacing:1px;color:var(--cloud);transition:background .2s;}
.user-pill:hover{background:rgba(10,110,189,0.18);}
.uav{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--ocean),var(--cyan));display:flex;align-items:center;justify-content:center;font-size:0.78rem;}
.dropdown-menu{background:var(--stone-2)!important;border:1px solid var(--stone-rim2)!important;border-top:2px solid var(--ocean)!important;border-radius:0 0 4px 4px!important;padding:5px!important;min-width:200px;margin-top:8px!important;box-shadow:0 16px 40px rgba(0,0,0,0.7)!important;}
.dropdown-header{color:var(--cyan)!important;font-family:var(--fm)!important;font-size:0.6rem!important;letter-spacing:2px!important;text-transform:uppercase;padding:8px 12px 4px!important;}
.dropdown-divider{border-color:var(--stone-rim)!important;margin:3px 0!important;}
.dropdown-item{color:var(--cloud)!important;border-radius:3px!important;padding:8px 12px!important;font-family:var(--fd);font-weight:600;font-size:0.84rem;letter-spacing:1px;display:flex;align-items:center;gap:8px;transition:background .15s;}
.dropdown-item:hover{background:var(--ocean-dim)!important;color:var(--cyan)!important;}
.dropdown-item.danger:hover{background:rgba(220,60,60,0.08)!important;color:#F08080!important;}
.nb-toggler{border:1px solid var(--stone-rim2);background:transparent;border-radius:3px;padding:7px 11px;color:var(--stone-lt);font-size:1.15rem;cursor:pointer;transition:all .2s;}
.nb-toggler:hover{border-color:var(--ocean);color:var(--cloud);}

/* HERO */
.hero{position:relative;min-height:100vh;padding-top:66px;background:var(--stone-dk);display:flex;flex-direction:column;overflow:hidden;}
.hero-grid{position:absolute;inset:0;z-index:0;background-image:linear-gradient(rgba(44,54,69,0.4) 1px,transparent 1px),linear-gradient(90deg,rgba(44,54,69,0.4) 1px,transparent 1px);background-size:56px 56px;}
.hero-grid::after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 65% 50%,rgba(10,110,189,0.12) 0%,transparent 65%);}
.hero-panel{position:absolute;top:0;right:0;bottom:0;width:48%;z-index:1;background:repeating-linear-gradient(60deg,rgba(10,110,189,0.025) 0,rgba(10,110,189,0.025) 1px,transparent 1px,transparent 12px),repeating-linear-gradient(-60deg,rgba(0,194,224,0.018) 0,rgba(0,194,224,0.018) 1px,transparent 1px,transparent 12px),var(--stone-1);clip-path:polygon(9% 0,100% 0,100% 100%,0% 100%);}
.hero-panel::before{content:'';position:absolute;left:0;top:8%;bottom:8%;width:1px;background:linear-gradient(180deg,transparent,var(--ocean) 30%,var(--cyan) 70%,transparent);box-shadow:0 0 20px var(--cyan-glow);}
.hero-glow{position:absolute;z-index:2;pointer-events:none;top:45%;left:25%;transform:translate(-50%,-50%);width:600px;height:600px;background:radial-gradient(circle,rgba(10,110,189,0.08) 0%,transparent 65%);}
.hero-glow2{position:absolute;z-index:2;pointer-events:none;top:60%;right:10%;width:300px;height:300px;background:radial-gradient(circle,rgba(0,194,224,0.06) 0%,transparent 65%);}
.hero-body{position:relative;z-index:5;flex:1;display:flex;align-items:center;padding:60px 0 80px;}
.sr{opacity:0;transform:translateY(28px);transition:opacity .7s ease,transform .7s ease;}
.sr.in{opacity:1;transform:none;}
.sr-r{opacity:0;transform:translateX(32px);transition:opacity .7s ease,transform .7s ease;}
.sr-r.in{opacity:1;transform:none;}
.d1{transition-delay:.07s}.d2{transition-delay:.14s}.d3{transition-delay:.21s}.d4{transition-delay:.28s}.d5{transition-delay:.35s}.d6{transition-delay:.42s}.d7{transition-delay:.49s}
.hero-chip{display:inline-flex;align-items:center;gap:10px;padding:5px 16px 5px 5px;margin-bottom:22px;background:var(--ocean-dim);border:1px solid rgba(10,110,189,0.35);border-radius:2px;}
.chip-icon{width:24px;height:24px;background:linear-gradient(135deg,var(--ocean),var(--cyan));display:flex;align-items:center;justify-content:center;font-size:0.72rem;color:white;flex-shrink:0;border-radius:1px;}
.hero-chip span{font-family:var(--fm);font-size:0.58rem;letter-spacing:3px;color:var(--cyan);text-transform:uppercase;}
.hero-h1{font-family:var(--fd);font-size:clamp(3.5rem,8vw,8rem);line-height:.88;text-transform:uppercase;letter-spacing:2px;margin-bottom:24px;font-weight:800;}
.h1-a{display:block;-webkit-text-stroke:1px rgba(138,157,181,0.35);color:transparent;}
.h1-b{display:block;color:var(--cloud);}
.h1-c{display:block;color:var(--ocean-l);}
.h1-d{display:block;color:var(--cyan);text-shadow:0 0 40px var(--cyan-glow);}
.hero-desc{max-width:440px;color:var(--stone-lt);font-size:0.96rem;font-weight:400;line-height:1.8;margin-bottom:34px;padding-left:16px;border-left:2px solid var(--ocean);}
.hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:50px;}
.btn-cta-main{padding:14px 32px;background:linear-gradient(135deg,var(--ocean),var(--cyan));border:none;font-family:var(--fd);font-weight:700;font-size:0.9rem;letter-spacing:3px;text-transform:uppercase;color:white;text-decoration:none;cursor:pointer;clip-path:polygon(0 0,calc(100% - 12px) 0,100% 12px,100% 100%,12px 100%,0 calc(100% - 12px));box-shadow:0 4px 24px var(--ocean-glow);display:inline-flex;align-items:center;gap:8px;transition:all .3s;}
.btn-cta-main:hover{filter:brightness(1.12);color:white;transform:translateY(-2px);}
.btn-cta-sec{padding:13px 28px;background:transparent;border:1px solid var(--stone-rim2);font-family:var(--fd);font-weight:600;font-size:0.88rem;letter-spacing:2.5px;text-transform:uppercase;color:var(--stone-lt);text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:all .2s;border-radius:2px;}
.btn-cta-sec:hover{border-color:var(--ocean-l);color:var(--cloud);background:var(--ocean-dim);}
.hero-stats{display:grid;grid-template-columns:repeat(3,1fr);border:1px solid var(--stone-rim);}
.stat-cell{padding:20px 22px;border-right:1px solid var(--stone-rim);position:relative;overflow:hidden;transition:background .2s;cursor:default;}
.stat-cell:last-child{border-right:none;}
.stat-cell::after{content:'';position:absolute;bottom:0;left:0;width:0;height:1px;background:linear-gradient(90deg,var(--ocean),var(--cyan));transition:width .4s ease;}
.stat-cell:hover::after{width:100%;}
.stat-cell:hover{background:var(--ocean-dim);}
.stat-n{font-family:var(--fd);font-size:2.4rem;line-height:1;color:var(--cloud);margin-bottom:4px;font-weight:800;}
.stat-n em{color:var(--cyan);font-style:normal;}
.stat-l{font-family:var(--fm);font-size:0.58rem;letter-spacing:2.5px;text-transform:uppercase;color:var(--stone-mid);}
.hero-panel-card{background:var(--stone-2);border:1px solid var(--stone-rim2);border-top:2px solid var(--ocean);padding:28px;position:relative;}
.hpc-corner{position:absolute;bottom:0;right:0;width:20px;height:20px;}
.hpc-corner::before{content:'';position:absolute;bottom:0;right:0;border-style:solid;border-width:0 0 20px 20px;border-color:transparent transparent var(--stone-dk) transparent;}
.hpc-gear{display:flex;justify-content:center;margin-bottom:22px;}
.hpc-ring{width:130px;height:130px;position:relative;}
.hpc-ring-border{position:absolute;inset:0;border-radius:50%;border:1px solid var(--stone-rim2);}
.hpc-ring-spin1{position:absolute;inset:-3px;border-radius:50%;border:1.5px solid transparent;border-top-color:var(--ocean);border-right-color:var(--cyan);animation:ring-slow 6s linear infinite;}
.hpc-ring-spin2{position:absolute;inset:-8px;border-radius:50%;border:1px solid transparent;border-bottom-color:rgba(10,110,189,0.3);animation:ring-slow 10s linear infinite reverse;}
@keyframes ring-slow{to{transform:rotate(360deg);}}
.hpc-inner{position:absolute;inset:20px;border-radius:50%;background:radial-gradient(circle at 35% 35%,var(--stone-3),var(--stone-1));border:1px solid var(--stone-rim);display:flex;align-items:center;justify-content:center;}
.hpc-inner i{font-size:2.6rem;color:var(--volt);filter:drop-shadow(0 0 10px var(--volt-glow));animation:bolt-pulse 2s ease-in-out infinite;}
@keyframes bolt-pulse{0%,100%{opacity:1;filter:drop-shadow(0 0 8px var(--volt-glow))}50%{opacity:.7;filter:drop-shadow(0 0 18px var(--volt-glow))}}
.hpc-title{text-align:center;margin-bottom:20px;}
.hpc-title .ht{font-family:var(--fd);font-size:1.1rem;letter-spacing:6px;color:var(--cloud);display:block;margin-bottom:4px;font-weight:700;}
.hpc-title .hs{font-family:var(--fm);font-size:0.52rem;letter-spacing:2.5px;color:var(--cyan);text-transform:uppercase;}
.hpc-row{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--stone-rim);}
.hpc-row:last-child{border-bottom:none;}
.hpc-key{font-family:var(--fm);font-size:0.72rem;letter-spacing:1.5px;color:var(--stone-lt);text-transform:uppercase;display:flex;align-items:center;gap:7px;}
.hpc-key i{color:var(--ocean-l);font-size:0.68rem;}
.hpc-val{font-weight:700;font-size:0.82rem;font-family:var(--fm);color:var(--volt);}
.hpc-badge{position:absolute;background:var(--stone-2);border:1px solid var(--stone-rim2);border-left:2px solid var(--ocean);padding:10px 14px;display:flex;align-items:center;gap:10px;box-shadow:0 8px 28px rgba(0,0,0,0.5);}
.hpc-badge i{font-size:1rem;color:var(--cyan);}
.hb-t{font-family:var(--fm);font-size:0.5rem;letter-spacing:2px;color:var(--stone-mid);text-transform:uppercase;}
.hb-v{font-family:var(--fd);font-weight:600;font-size:0.8rem;color:var(--cloud);}
.badge-tr{top:-14px;right:-14px;}
.badge-bl{bottom:-14px;left:-14px;}

/* MARQUEE */
.marquee{background:linear-gradient(90deg,var(--ocean-d),var(--ocean),var(--ocean-d));overflow:hidden;box-shadow:0 2px 20px var(--ocean-glow);}
.mq-inner{display:flex;width:max-content;animation:mq-run 30s linear infinite;padding:11px 0;}
.mq-inner:hover{animation-play-state:paused;}
@keyframes mq-run{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.mq-item{display:inline-flex;align-items:center;gap:10px;padding:0 38px;font-family:var(--fd);font-weight:600;font-size:0.85rem;letter-spacing:3.5px;text-transform:uppercase;color:rgba(255,255,255,0.9);white-space:nowrap;}
.mq-sep{opacity:.5;font-size:.5rem;color:var(--cyan);}

/* TRUST */
.trust{background:var(--stone-1);border-top:1px solid var(--stone-rim);border-bottom:1px solid var(--stone-rim);}
.trust-row{display:grid;grid-template-columns:repeat(4,1fr);}
.trust-cell{display:flex;align-items:center;gap:15px;padding:24px 22px;border-right:1px solid var(--stone-rim);position:relative;overflow:hidden;transition:background .2s;}
.trust-cell:last-child{border-right:none;}
.trust-cell::before{content:'';position:absolute;bottom:0;left:0;right:0;height:1px;background:linear-gradient(90deg,var(--ocean),var(--cyan));transform:scaleX(0);transition:transform .4s ease;}
.trust-cell:hover{background:var(--stone-2);}
.trust-cell:hover::before{transform:scaleX(1);}
.ti{width:46px;height:46px;flex-shrink:0;background:var(--ocean-dim);border:1px solid rgba(10,110,189,0.25);display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:var(--ocean-l);transition:all .25s;border-radius:2px;}
.trust-cell:hover .ti{background:rgba(10,110,189,0.18);color:var(--cyan);}
.tt{font-family:var(--fd);font-weight:600;font-size:0.9rem;letter-spacing:1px;color:var(--cloud);margin-bottom:2px;}
.ts{font-size:0.77rem;color:var(--stone-mid);line-height:1.4;font-family:var(--fc);}

/* CATALOG */
.catalog{padding:90px 0;background:var(--stone-bg);}
.sec-header{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:36px;}
.sec-kicker{display:flex;align-items:center;gap:10px;margin-bottom:8px;}
.kicker-bar{width:20px;height:1px;background:var(--cyan);}
.kicker-txt{font-family:var(--fm);font-size:0.6rem;letter-spacing:3.5px;color:var(--cyan);text-transform:uppercase;}
.sec-h{font-family:var(--fd);font-size:clamp(1.8rem,3.5vw,3rem);line-height:.92;color:var(--cloud);letter-spacing:2px;text-transform:uppercase;font-weight:800;}
.sec-h em{color:var(--cyan);font-style:normal;}
.sec-sub{color:var(--stone-mid);font-size:0.87rem;margin-top:7px;font-family:var(--fc);}
.prod-count{font-family:var(--fd);font-size:3rem;color:var(--stone-rim2);line-height:1;text-align:right;font-weight:800;}
.prod-count span{display:block;font-family:var(--fm);font-size:0.57rem;letter-spacing:3px;color:var(--stone-mid);text-transform:uppercase;margin-top:4px;}
.filter-row{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:38px;padding-bottom:22px;border-bottom:1px solid var(--stone-rim);}
.ftab{display:inline-flex;align-items:center;gap:7px;padding:8px 20px;background:transparent;border:1px solid var(--stone-rim2);font-family:var(--fd);font-weight:600;font-size:0.78rem;letter-spacing:2.5px;text-transform:uppercase;color:var(--stone-lt);cursor:pointer;border-radius:2px;transition:all .2s;}
.ftab:hover{border-color:var(--ocean-l);color:var(--cloud);}
.ftab.on{background:linear-gradient(135deg,var(--ocean),var(--ocean-l));border-color:transparent;color:white;box-shadow:0 3px 18px var(--ocean-glow);}

/* PRODUCT CARD */
.pcard{background:var(--stone-1);border:1px solid var(--stone-rim);height:100%;display:flex;flex-direction:column;position:relative;overflow:hidden;transition:transform .3s ease,box-shadow .3s ease,border-color .3s;border-radius:2px;}
.pcard::before{content:'';position:absolute;top:0;left:0;width:0;height:1px;background:linear-gradient(90deg,var(--ocean),var(--cyan));transition:width .5s ease;z-index:2;}
.pcard::after{content:'';position:absolute;top:0;right:0;z-index:2;border-style:solid;border-width:0 16px 16px 0;border-color:transparent var(--stone-bg) transparent transparent;}
.pcard:hover{transform:translateY(-6px);box-shadow:0 20px 50px rgba(0,0,0,0.5),0 0 0 1px rgba(10,110,189,0.3);border-color:rgba(10,110,189,0.4);}
.pcard:hover::before{width:100%;}
.pc-img{position:relative;height:215px;background:var(--stone-2);overflow:hidden;}
.pc-img img{width:100%;height:100%;object-fit:cover;filter:brightness(.85) saturate(.9);transition:transform .5s ease,filter .3s;}
.pcard:hover .pc-img img{transform:scale(1.06);filter:brightness(.98) saturate(1.05);}
.pc-cat{position:absolute;top:13px;left:0;z-index:2;padding:4px 14px 4px 10px;font-family:var(--fm);font-weight:500;font-size:0.62rem;letter-spacing:2px;text-transform:uppercase;display:flex;align-items:center;gap:5px;clip-path:polygon(0 0,calc(100% - 6px) 0,100% 50%,calc(100% - 6px) 100%,0 100%);}
.cat-ev{background:rgba(10,110,189,0.92);color:#CCE8FF;}
.cat-bat{background:rgba(57,226,122,0.92);color:#0A2A14;}
.cat-chr{background:rgba(0,194,224,0.92);color:#003040;}
.cat-mot{background:rgba(56,68,85,0.95);color:#C8D8E8;}
.pc-ov{position:absolute;inset:0;z-index:3;background:rgba(10,18,23,0.85);display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .25s;}
.pcard:hover .pc-ov{opacity:1;}
.btn-zv{padding:9px 24px;background:rgba(255,255,255,0.95);color:var(--stone-dk);border:none;cursor:pointer;font-family:var(--fd);font-weight:700;font-size:0.78rem;letter-spacing:2px;text-transform:uppercase;display:flex;align-items:center;gap:7px;transition:all .2s;border-radius:2px;}
.btn-zv:hover{background:var(--cyan);color:white;}
.pc-stock-bar{position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--stone-rim);}
.pc-stock-fill{height:100%;background:linear-gradient(90deg,var(--ocean-d),var(--ocean),var(--cyan));}
.pc-body{padding:18px 20px 20px;flex:1;display:flex;flex-direction:column;}
.pc-brand{font-family:var(--fm);font-size:0.6rem;letter-spacing:2.5px;color:var(--cyan);text-transform:uppercase;margin-bottom:5px;}
.pc-name{font-family:var(--fd);font-size:1.25rem;letter-spacing:.5px;color:var(--cloud);line-height:1.15;margin-bottom:8px;font-weight:700;}
.pc-desc{font-size:0.82rem;color:var(--stone-mid);line-height:1.65;flex:1;margin-bottom:15px;font-family:var(--fc);}
.pc-meta{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-top:1px solid var(--stone-rim);border-bottom:1px solid var(--stone-rim);margin-bottom:13px;}
.pc-price{font-family:var(--fd);font-size:1.5rem;color:var(--cloud);line-height:1;font-weight:700;}
.pc-price small{font-family:var(--fm);font-size:0.72rem;color:var(--stone-mid);font-weight:300;}
.pc-stok{display:flex;align-items:center;gap:5px;font-family:var(--fm);font-size:0.72rem;letter-spacing:1px;}
.stok-ok{color:var(--volt);}
.stok-low{color:var(--amber);}
.pc-actions{display:flex;gap:7px;}
.btn-eye{width:42px;height:42px;flex-shrink:0;background:var(--stone-2);border:1px solid var(--stone-rim2);color:var(--stone-lt);font-size:0.92rem;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;border-radius:2px;}
.btn-eye:hover{border-color:var(--stone-lt);color:var(--cloud);background:var(--stone-3);}
.btn-cart-add{width:42px;height:42px;flex-shrink:0;background:var(--stone-2);border:1px solid rgba(0,194,224,0.35);color:var(--cyan);font-size:0.92rem;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;position:relative;border-radius:2px;}
.btn-cart-add:hover{border-color:var(--cyan);background:rgba(0,194,224,0.1);}
.btn-cart-add.added{border-color:var(--cyan);background:rgba(0,194,224,0.15);}
.btn-cart-add .added-dot{position:absolute;top:4px;right:4px;width:6px;height:6px;border-radius:50%;background:var(--volt);display:none;}
.btn-cart-add.added .added-dot{display:block;}
.btn-buy{flex:1;height:42px;background:linear-gradient(135deg,var(--ocean),var(--ocean-l));border:none;color:white;cursor:pointer;font-family:var(--fd);font-weight:700;font-size:0.85rem;letter-spacing:3px;text-transform:uppercase;display:flex;align-items:center;justify-content:center;gap:7px;border-radius:2px;box-shadow:0 3px 14px var(--ocean-glow);transition:all .2s;}
.btn-buy:hover{filter:brightness(1.1);box-shadow:0 5px 20px var(--ocean-glow);}
.btn-login-g{flex:1;height:42px;background:var(--stone-2);border:1px solid var(--stone-rim2);color:var(--stone-lt);text-decoration:none;font-family:var(--fd);font-weight:600;font-size:0.82rem;letter-spacing:2px;text-transform:uppercase;display:flex;align-items:center;justify-content:center;gap:7px;transition:all .2s;border-radius:2px;}
.btn-login-g:hover{border-color:var(--ocean-l);color:var(--cloud);background:var(--ocean-dim);}
.pi{transition:opacity .25s,transform .25s;}
.pi.hidden{opacity:0;transform:scale(.97);pointer-events:none;display:none;}

/* MODAL */
.modal-content{background:var(--stone-2)!important;border:1px solid var(--stone-rim2)!important;border-top:2px solid var(--ocean)!important;border-radius:0!important;box-shadow:0 32px 80px rgba(0,0,0,0.85)!important;overflow:hidden;}
.modal-header{background:var(--stone-3)!important;border-bottom:1px solid var(--stone-rim)!important;padding:16px 24px!important;position:relative;}
.modal-header::after{content:'';position:absolute;bottom:-1px;left:0;width:80px;height:1px;background:linear-gradient(90deg,var(--ocean),var(--cyan));}
.modal-title{font-family:var(--fd)!important;font-weight:700!important;font-size:0.96rem!important;letter-spacing:3px!important;text-transform:uppercase;color:var(--cloud)!important;display:flex;align-items:center;gap:8px;}
.modal-title i{color:var(--ocean-l);}
.btn-close{filter:invert(1)!important;opacity:.5!important;}
.modal-body{padding:24px!important;}
.modal-footer{background:var(--stone-3)!important;border-top:1px solid var(--stone-rim)!important;padding:14px 24px!important;gap:8px;}
.m-img{width:100%;height:185px;object-fit:cover;border:1px solid var(--stone-rim);margin-bottom:16px;display:block;}
.m-name{font-family:var(--fd);font-size:1.45rem;letter-spacing:1px;color:var(--cloud);line-height:1.1;margin-bottom:15px;padding-bottom:12px;border-bottom:1px solid var(--stone-rim);font-weight:700;}
.m-name em{color:var(--cyan);font-style:normal;}
.m-tbl{width:100%;border-collapse:collapse;margin-bottom:18px;}
.m-tbl tr{border-bottom:1px solid var(--stone-rim);}
.m-tbl tr:last-child{border-bottom:none;}
.m-tbl td{padding:9px 10px;}
.mk{font-family:var(--fm);font-size:0.6rem;letter-spacing:2px;color:var(--stone-lt);text-transform:uppercase;width:38%;}
.mv{color:var(--cloud);font-weight:600;font-family:var(--fd);font-size:0.88rem;letter-spacing:.5px;}
.m-price-big{font-family:var(--fd);font-size:1.4rem;color:var(--cyan);font-weight:700;}
.qlbl{font-family:var(--fm);font-size:0.6rem;letter-spacing:2.5px;color:var(--stone-lt);text-transform:uppercase;display:block;margin-bottom:9px;}
.qrow{display:flex;gap:5px;margin-bottom:18px;}
.qbtn{width:44px;height:44px;background:var(--stone-3);border:1px solid var(--stone-rim2);color:var(--cloud);font-size:1.1rem;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;flex-shrink:0;border-radius:2px;}
.qbtn:hover{border-color:var(--ocean);color:var(--cyan);}
.qinp{flex:1;height:44px;background:var(--stone-3);border:1px solid var(--stone-rim2);color:var(--cloud);font-family:var(--fd);font-size:1.3rem;letter-spacing:2px;text-align:center;transition:border-color .2s;}
.qinp:focus{border-color:var(--ocean);outline:none;}
.total-box{background:var(--stone-3);border:1px solid var(--stone-rim);border-left:2px solid var(--ocean);padding:16px;border-radius:0 2px 2px 0;}
.total-row{display:flex;justify-content:space-between;align-items:center;padding:5px 0;font-family:var(--fm);font-size:0.82rem;color:var(--stone-mid);border-bottom:1px solid rgba(255,255,255,0.04);}
.total-row .tv{color:var(--cloud);font-weight:600;}
.total-grand{display:flex;justify-content:space-between;align-items:center;padding-top:13px;margin-top:4px;}
.tg-l{font-family:var(--fm);font-size:0.88rem;letter-spacing:2.5px;text-transform:uppercase;color:var(--stone-lt);}
.tg-a{font-family:var(--fd);font-size:1.8rem;color:var(--cyan);letter-spacing:1px;font-weight:700;text-shadow:0 0 20px var(--cyan-glow);}
.btn-conf{flex:1;padding:12px 18px;background:linear-gradient(135deg,var(--ocean),var(--ocean-l));border:none;color:white;cursor:pointer;font-family:var(--fd);font-weight:700;font-size:0.92rem;letter-spacing:3px;text-transform:uppercase;display:flex;align-items:center;justify-content:center;gap:8px;border-radius:2px;box-shadow:0 4px 18px var(--ocean-glow);transition:all .2s;}
.btn-conf:hover{filter:brightness(1.12);}
.btn-conf:disabled{opacity:.5;cursor:not-allowed;}
.btn-cancel{padding:11px 18px;background:transparent;border:1px solid var(--stone-rim2);color:var(--stone-lt);cursor:pointer;font-family:var(--fd);font-weight:600;font-size:0.82rem;letter-spacing:2px;text-transform:uppercase;display:flex;align-items:center;gap:7px;transition:all .2s;border-radius:2px;}
.btn-cancel:hover{border-color:var(--stone-lt);color:var(--cloud);}

/* CART SIDEBAR */
.cart-overlay{position:fixed;inset:0;z-index:9000;background:rgba(0,0,0,0.75);backdrop-filter:blur(5px);opacity:0;pointer-events:none;transition:opacity .35s ease;}
.cart-overlay.open{opacity:1;pointer-events:all;}
.cart-sidebar{position:fixed;top:0;right:0;bottom:0;z-index:9001;width:420px;max-width:100vw;background:var(--stone-1);border-left:2px solid var(--ocean);display:flex;flex-direction:column;transform:translateX(110%);transition:transform .38s cubic-bezier(.4,0,.2,1);box-shadow:-24px 0 80px rgba(0,0,0,0.8);}
.cart-sidebar.open{transform:translateX(0);}
.cart-hd{padding:18px 22px;background:var(--stone-2);border-bottom:1px solid var(--stone-rim);display:flex;align-items:center;justify-content:space-between;flex-shrink:0;}
.cart-hd-left{display:flex;align-items:center;gap:12px;}
.cart-hd-icon{width:36px;height:36px;background:linear-gradient(135deg,var(--ocean),var(--cyan));clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.cart-hd-icon i{font-size:0.9rem;color:white;}
.cart-hd-title{font-family:var(--fd);font-size:1.1rem;letter-spacing:4px;color:var(--cloud);font-weight:700;}
.cart-hd-sub{font-family:var(--fm);font-size:0.52rem;letter-spacing:2.5px;color:var(--stone-mid);text-transform:uppercase;margin-top:1px;}
.cart-close-btn{width:36px;height:36px;background:var(--stone-3);border:1px solid var(--stone-rim2);color:var(--stone-lt);font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;border-radius:2px;}
.cart-close-btn:hover{border-color:var(--ocean);color:var(--cyan);}
.cart-count-strip{padding:8px 22px;background:var(--stone-3);border-bottom:1px solid var(--stone-rim);display:flex;justify-content:space-between;align-items:center;flex-shrink:0;}
.ccs-l{font-family:var(--fm);font-size:0.58rem;letter-spacing:2px;color:var(--stone-mid);text-transform:uppercase;}
.ccs-r{font-family:var(--fm);font-size:0.62rem;letter-spacing:1px;color:var(--cyan);}
.cart-items{flex:1;overflow-y:auto;}
.cart-items::-webkit-scrollbar{width:3px;}
.cart-items::-webkit-scrollbar-thumb{background:var(--stone-rim2);}
.cart-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;padding:48px 24px;text-align:center;}
.cart-empty i{font-size:3rem;color:var(--stone-rim2);margin-bottom:16px;display:block;}
.cart-empty p{font-family:var(--fm);font-size:0.62rem;letter-spacing:3px;color:var(--stone-mid);text-transform:uppercase;}
.citem{display:flex;gap:14px;align-items:stretch;padding:14px 18px;border-bottom:1px solid var(--stone-rim);position:relative;transition:background .2s;}
.citem:hover{background:var(--stone-2);}
.citem-img{width:70px;height:70px;flex-shrink:0;object-fit:cover;border:1px solid var(--stone-rim2);filter:brightness(.82);border-radius:2px;}
.citem-body{flex:1;min-width:0;display:flex;flex-direction:column;justify-content:space-between;}
.citem-brand{font-family:var(--fm);font-size:0.54rem;letter-spacing:2px;color:var(--ocean-l);text-transform:uppercase;}
.citem-name{font-family:var(--fd);font-size:0.92rem;letter-spacing:.5px;color:var(--cloud);line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:600;}
.citem-price{font-family:var(--fm);font-size:0.64rem;letter-spacing:1px;color:var(--stone-lt);}
.citem-price strong{color:var(--cyan);}
.citem-controls{display:flex;align-items:center;margin-top:6px;}
.cq-btn{width:26px;height:26px;background:var(--stone-3);border:1px solid var(--stone-rim2);color:var(--stone-lt);font-size:0.75rem;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .15s;flex-shrink:0;}
.cq-btn:hover{border-color:var(--ocean);color:var(--cyan);}
.cq-val{width:36px;height:26px;background:var(--stone-3);border:1px solid var(--stone-rim2);border-left:none;border-right:none;color:var(--cloud);font-family:var(--fd);font-size:0.92rem;text-align:center;}
.citem-del{position:absolute;top:12px;right:14px;width:26px;height:26px;background:transparent;border:1px solid var(--stone-rim);color:var(--stone-mid);font-size:0.75rem;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;border-radius:2px;}
.citem-del:hover{border-color:rgba(220,60,60,0.5);color:#F08080;background:rgba(220,60,60,0.06);}
.cart-foot{padding:16px 20px;background:var(--stone-2);border-top:1px solid var(--stone-rim);flex-shrink:0;}
.cart-total-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;}
.ctl-l{font-family:var(--fm);font-size:0.57rem;letter-spacing:2.5px;color:var(--stone-mid);text-transform:uppercase;}
.ctl-v{font-family:var(--fd);font-size:0.83rem;color:var(--stone-lt);}
.cart-grand{display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-top:1px solid var(--stone-rim);margin-bottom:14px;}
.cg-l{font-family:var(--fm);font-size:0.82rem;letter-spacing:2.5px;text-transform:uppercase;color:var(--stone-lt);}
.cg-v{font-family:var(--fd);font-size:1.9rem;color:var(--cloud);font-weight:700;}
.cg-v em{color:var(--cyan);font-style:normal;}
.btn-checkout{width:100%;padding:14px;background:linear-gradient(135deg,var(--ocean),var(--ocean-l));border:none;color:white;cursor:pointer;font-family:var(--fd);font-weight:700;font-size:0.95rem;letter-spacing:3.5px;text-transform:uppercase;display:flex;align-items:center;justify-content:center;gap:9px;border-radius:2px;box-shadow:0 4px 22px var(--ocean-glow);transition:all .2s;margin-bottom:8px;}
.btn-checkout:hover{filter:brightness(1.12);transform:translateY(-1px);}
.btn-checkout:disabled{opacity:.5;cursor:not-allowed;transform:none;}
.btn-clear-cart{width:100%;padding:9px;background:transparent;border:1px solid var(--stone-rim2);color:var(--stone-mid);cursor:pointer;font-family:var(--fd);font-weight:600;font-size:0.78rem;letter-spacing:2px;text-transform:uppercase;display:flex;align-items:center;justify-content:center;gap:7px;transition:all .2s;border-radius:2px;}
.btn-clear-cart:hover{border-color:rgba(220,60,60,0.4);color:#F08080;}
#cartCheckoutModal .modal-title i{color:var(--cyan);}
#cartCheckoutModal .modal-header::after{background:linear-gradient(90deg,var(--ocean),var(--cyan));}
.cart-checkout-items{max-height:220px;overflow-y:auto;margin-bottom:16px;}
.cart-checkout-items::-webkit-scrollbar{width:3px;}
.cart-checkout-items::-webkit-scrollbar-thumb{background:var(--stone-rim2);}
.cci-row{display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid var(--stone-rim);font-family:var(--fd);font-size:0.86rem;}
.cci-row:last-child{border-bottom:none;}
.cci-name{color:var(--cloud);font-weight:600;flex:1;}
.cci-qty{color:var(--stone-mid);margin:0 10px;font-family:var(--fm);font-size:0.78rem;}
.cci-price{color:var(--cyan);font-weight:700;font-family:var(--fm);font-size:0.76rem;}
.cart-toast{position:fixed;bottom:32px;left:50%;transform:translateX(-50%) translateY(20px);z-index:99999;background:var(--stone-2);border:1px solid var(--stone-rim2);border-top:2px solid var(--cyan);padding:13px 24px;min-width:250px;display:flex;align-items:center;gap:10px;box-shadow:0 16px 40px rgba(0,0,0,0.6);opacity:0;pointer-events:none;transition:opacity .3s,transform .3s;font-family:var(--fd);font-size:0.88rem;letter-spacing:1px;color:var(--cloud);border-radius:2px;}
.cart-toast.show{opacity:1;transform:translateX(-50%) translateY(0);pointer-events:all;}
.cart-toast i{color:var(--cyan);font-size:1.1rem;flex-shrink:0;}

/* FOOTER */
.footer{background:var(--stone-1);border-top:2px solid var(--ocean);padding:60px 0 0;position:relative;overflow:hidden;}
.footer::after{content:'VOLT';position:absolute;bottom:16px;right:-8px;font-family:var(--fd);font-size:9rem;letter-spacing:18px;color:rgba(255,255,255,0.015);pointer-events:none;font-weight:800;}
.ft-brand{font-family:var(--fd);font-size:1.7rem;letter-spacing:4px;color:var(--cloud);margin-bottom:5px;font-weight:800;}
.ft-brand em{color:var(--cyan);font-style:normal;}
.ft-tag{font-family:var(--fm);font-size:0.55rem;letter-spacing:3px;color:var(--ocean-l);text-transform:uppercase;margin-bottom:12px;}
.ft-about{color:var(--stone-mid);font-size:0.86rem;line-height:1.7;max-width:265px;font-family:var(--fc);}
.ft-head{font-family:var(--fd);font-weight:600;font-size:0.78rem;letter-spacing:3px;text-transform:uppercase;color:var(--stone-mid);margin-bottom:14px;padding-bottom:9px;border-bottom:1px solid var(--stone-rim);position:relative;}
.ft-head::after{content:'';position:absolute;bottom:-1px;left:0;width:18px;height:1px;background:var(--ocean);}
.ft-nav{list-style:none;}
.ft-nav li{margin-bottom:9px;}
.ft-nav a{color:var(--stone-mid);text-decoration:none;font-size:0.85rem;font-family:var(--fc);display:flex;align-items:center;gap:8px;transition:all .2s;}
.ft-nav a i{font-size:0.52rem;color:var(--ocean);transition:transform .2s;}
.ft-nav a:hover{color:var(--cloud);padding-left:4px;}
.ft-nav a:hover i{transform:translateX(3px);color:var(--cyan);}
.ct{display:flex;align-items:flex-start;gap:12px;margin-bottom:13px;}
.ct-ico{width:30px;height:30px;flex-shrink:0;background:var(--ocean-dim);border:1px solid rgba(10,110,189,0.25);display:flex;align-items:center;justify-content:center;font-size:0.78rem;color:var(--ocean-l);border-radius:2px;}
.ct-txt{font-size:0.82rem;color:var(--stone-mid);line-height:1.5;font-family:var(--fc);}
.ct-txt strong{display:block;color:var(--cloud);font-family:var(--fm);font-size:0.57rem;letter-spacing:2px;text-transform:uppercase;margin-bottom:1px;}
.ft-bottom{border-top:1px solid var(--stone-rim);padding:16px 0;margin-top:46px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;}
.ft-bottom p{color:var(--stone-rim2);font-size:0.8rem;margin:0;font-family:var(--fc);}
.ft-bottom a{color:var(--ocean-l);text-decoration:none;font-weight:600;}
.ft-badges{display:flex;gap:6px;}
.fb{padding:4px 10px;border:1px solid var(--stone-rim);font-family:var(--fm);font-size:0.55rem;letter-spacing:1.5px;color:var(--stone-mid);text-transform:uppercase;transition:all .2s;cursor:default;border-radius:2px;}
.fb:hover{border-color:var(--ocean);color:var(--ocean-l);}
#btt{position:fixed;bottom:24px;right:24px;z-index:999;width:44px;height:44px;background:linear-gradient(135deg,var(--ocean),var(--ocean-l));color:white;border:none;cursor:pointer;font-size:1rem;border-radius:2px;box-shadow:0 4px 18px var(--ocean-glow);display:none;align-items:center;justify-content:center;transition:all .2s;}
#btt.show{display:flex;}
#btt:hover{filter:brightness(1.15);transform:translateY(-3px);}

@media(max-width:991px){
    .nb-row{flex-wrap:wrap;height:auto;padding:10px 0;}
    .site-logo{border-right:none;padding-right:0;}
    .nb-end{border-left:none;padding:8px 0 4px;}
    .hero-panel{width:100%;clip-path:none;opacity:.2;}
    .hero-panel::before{display:none;}
    .trust-row{grid-template-columns:1fr 1fr;}
    .trust-cell{border-bottom:1px solid var(--stone-rim);}
    .sec-header{flex-direction:column;align-items:flex-start;gap:8px;}
    .hpc-badge{display:none;}
    .cart-sidebar{width:100%;}
}
@media(max-width:767px){
    .hero-stats{grid-template-columns:1fr;}
    .trust-row{grid-template-columns:1fr;}
    .trust-cell{border-right:none;}
    .ft-bottom{flex-direction:column;text-align:center;}
    .hero-h1{font-size:clamp(2.8rem,10vw,5rem);}
}
</style>
</head>
<body>

<div id="preloader">
    <div class="pl-ring"><i class="bi bi-lightning-charge-fill"></i></div>
    <div class="pl-name">VOLT<em>PARTS</em></div>
    <div class="pl-sub">EV Spare Parts — Mobil Listrik Indonesia</div>
    <div class="pl-track"><div class="pl-fill"></div></div>
</div>

<div class="accent-line"></div>

<!-- CART OVERLAY + SIDEBAR -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-sidebar" id="cartSidebar">
    <div class="cart-hd">
        <div class="cart-hd-left">
            <div class="cart-hd-icon"><i class="bi bi-cart3"></i></div>
            <div><div class="cart-hd-title">KERANJANG</div><div class="cart-hd-sub">Spare Part EV</div></div>
        </div>
        <button class="cart-close-btn" onclick="closeCart()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="cart-count-strip">
        <span class="ccs-l"><i class="bi bi-box-seam me-1"></i><span id="cartCountLabel">0 item</span> di keranjang</span>
        <span class="ccs-r" id="cartItemsTotal">Rp 0</span>
    </div>
    <div class="cart-items" id="cartItemsList">
        <div class="cart-empty" id="cartEmpty">
            <i class="bi bi-cart-x"></i>
            <p>Keranjang masih kosong</p>
        </div>
    </div>
    <div class="cart-foot" id="cartFoot" style="display:none">
        <div class="cart-total-row"><span class="ctl-l">Total Item</span><span class="ctl-v" id="cartTotalQty">0 unit</span></div>
        <div class="cart-total-row"><span class="ctl-l">Subtotal</span><span class="ctl-v" id="cartSubtotal">Rp 0</span></div>
        <div class="cart-grand">
            <span class="cg-l"><i class="bi bi-receipt me-1"></i>Total Bayar</span>
            <span class="cg-v" id="cartGrandTotal">Rp <em>0</em></span>
        </div>
        <button class="btn-checkout" onclick="openCartCheckout()"><i class="bi bi-lightning-charge-fill"></i> BELI SEKARANG</button>
        <button class="btn-clear-cart" onclick="clearCart()"><i class="bi bi-trash3"></i> Kosongkan Keranjang</button>
    </div>
</div>

<!-- CART CHECKOUT MODAL -->
<div class="modal fade" id="cartCheckoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-cart-check-fill"></i> KONFIRMASI PEMBELIAN KERANJANG</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="m-name" style="font-size:1.1rem;">Ringkasan <em>Pesanan</em></div>
                <div class="cart-checkout-items" id="cartCheckoutItemsList"></div>
                <div class="total-box mt-3">
                    <div class="total-row"><span>Total Item</span><span class="tv" id="ccTotalQty">—</span></div>
                    <div class="total-row"><span>Total Produk</span><span class="tv" id="ccTotalProd">—</span></div>
                    <div class="total-grand">
                        <span class="tg-l"><i class="bi bi-receipt-cutoff me-2"></i>Total Bayar</span>
                        <span class="tg-a" id="ccGrandTotal">Rp 0</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Batal</button>
                <form id="cartCheckoutForm" action="/pembelian/storeinput" method="post" style="flex:1">
                    @csrf
                    <div id="cartCheckoutFormFields"></div>
                    <button type="submit" class="btn-conf w-100" id="btnConfirmCartCheckout">
                        <i class="bi bi-check-circle-fill"></i> KONFIRMASI BELI SEMUA
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="cart-toast" id="cartToast">
    <i class="bi bi-cart-check-fill"></i>
    <span id="cartToastMsg">Produk ditambahkan ke keranjang</span>
</div>

<!-- NAVBAR -->
<nav class="navbar-wrap" id="navbar">
    <div class="container">
        <div class="nb-row">
            <a class="site-logo" href="/">
                <div class="logo-bolt"><i class="bi bi-lightning-charge-fill"></i></div>
                <div class="logo-text">
                    <span class="lt">VOLT<em>PARTS</em></span>
                    <span class="ls">EV Spare Parts · Mobil Listrik Indonesia</span>
                </div>
            </a>
            <button class="nb-toggler ms-auto me-3 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#nm"><i class="bi bi-list"></i></button>
            <div class="collapse navbar-collapse" id="nm">
                <ul class="nav-menu">
                    <li><a href="/" class="active">Beranda</a></li>
                    <li><a href="#katalog">Katalog</a></li>
                    <li><a href="#kontak">Kontak</a></li>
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
                            <i class="bi bi-chevron-down" style="font-size:.6rem"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header"><i class="bi bi-shield-fill-check me-1"></i>{{ Auth::user()->role }}</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/admin"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item danger"><i class="bi bi-box-arrow-right"></i> Keluar</button></form></li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-grid"></div>
    <div class="hero-panel"></div>
    <div class="hero-glow"></div>
    <div class="hero-glow2"></div>
    <div class="hero-body">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-chip sr d1"><div class="chip-icon"><i class="bi bi-lightning-charge-fill"></i></div><span>Indonesia's #1 EV Spare Parts Store</span></div>
                    <h1 class="hero-h1">
                        <span class="h1-a sr d2">SPARE</span>
                        <span class="h1-b sr d3">PART</span>
                        <span class="h1-c sr d4">MOBIL</span>
                        <span class="h1-d sr d5">LISTRIK</span>
                    </h1>
                    <p class="hero-desc sr d5">Distributor resmi komponen EV — baterai, motor listrik, charger, dan aksesoris. Garansi keaslian 100%, harga transparan, pengiriman kilat ke seluruh Indonesia.</p>
                    <div class="hero-cta sr d6">
                        <a href="#katalog" class="btn-cta-main"><i class="bi bi-grid-3x3-gap-fill"></i> Lihat Katalog EV</a>
                        <a href="#kontak" class="btn-cta-sec"><i class="bi bi-headset"></i> Konsultasi Teknis</a>
                    </div>
                    <div class="hero-stats sr d7">
                        <div class="stat-cell"><div class="stat-n">2K<em>+</em></div><div class="stat-l">Komponen EV</div></div>
                        <div class="stat-cell"><div class="stat-n">8K<em>+</em></div><div class="stat-l">Pelanggan Puas</div></div>
                        <div class="stat-cell"><div class="stat-n">100<em>%</em></div><div class="stat-l">Original Parts</div></div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                    <div style="position:relative;width:350px;" class="sr-r d3">
                        <div class="hpc-badge badge-tr"><i class="bi bi-patch-check-fill"></i><div><div class="hb-t">Certified</div><div class="hb-v">OEM EV Parts</div></div></div>
                        <div class="hero-panel-card">
                            <div class="hpc-corner"></div>
                            <div class="hpc-gear"><div class="hpc-ring"><div class="hpc-ring-border"></div><div class="hpc-ring-spin1"></div><div class="hpc-ring-spin2"></div><div class="hpc-inner"><i class="bi bi-lightning-charge-fill"></i></div></div></div>
                            <div class="hpc-title"><span class="ht">VOLTPARTS EV</span><span class="hs">⚡ ORIGINAL · BERGARANSI · TERPERCAYA ⚡</span></div>
                            <div class="hpc-specs">
                                <div class="hpc-row"><span class="hpc-key"><i class="bi bi-shield-fill-check"></i> Garansi</span><span class="hpc-val">12 BULAN</span></div>
                                <div class="hpc-row"><span class="hpc-key"><i class="bi bi-truck-front-fill"></i> Pengiriman</span><span class="hpc-val">EXPRESS</span></div>
                                <div class="hpc-row"><span class="hpc-key"><i class="bi bi-battery-charging"></i> Volt Rating</span><span class="hpc-val">12–800V</span></div>
                                <div class="hpc-row"><span class="hpc-key"><i class="bi bi-award-fill"></i> Status</span><span class="hpc-val">DIST. RESMI</span></div>
                            </div>
                        </div>
                        <div class="hpc-badge badge-bl"><i class="bi bi-truck-front-fill"></i><div><div class="hb-t">Pengiriman</div><div class="hb-v">Seluruh Indonesia</div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MARQUEE -->
<div class="marquee">
    <div class="mq-inner">
        <span class="mq-item"><i class="bi bi-lightning-charge-fill"></i> SPARE PART EV ORIGINAL <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-battery-charging"></i> BATERAI &amp; POWERTRAIN <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-patch-check-fill"></i> GARANSI RESMI 12 BULAN <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-truck-front-fill"></i> PENGIRIMAN SELURUH INDONESIA <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-headset"></i> KONSULTASI TEKNISI EV 24/7 <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-tags-fill"></i> HARGA GROSIR TERBAIK <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-award-fill"></i> DISTRIBUTOR RESMI EV <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-lightning-charge-fill"></i> SPARE PART EV ORIGINAL <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-battery-charging"></i> BATERAI &amp; POWERTRAIN <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-patch-check-fill"></i> GARANSI RESMI 12 BULAN <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-truck-front-fill"></i> PENGIRIMAN SELURUH INDONESIA <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-headset"></i> KONSULTASI TEKNISI EV 24/7 <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-tags-fill"></i> HARGA GROSIR TERBAIK <span class="mq-sep">◆</span></span>
        <span class="mq-item"><i class="bi bi-award-fill"></i> DISTRIBUTOR RESMI EV <span class="mq-sep">◆</span></span>
    </div>
</div>

<!-- TRUST BAR -->
<div class="trust">
    <div class="container-fluid">
        <div class="trust-row">
            <div class="trust-cell sr d1"><div class="ti"><i class="bi bi-patch-check-fill"></i></div><div><div class="tt">100% Original EV</div><div class="ts">Sertifikat keaslian dari distributor resmi</div></div></div>
            <div class="trust-cell sr d2"><div class="ti"><i class="bi bi-shield-fill-check"></i></div><div><div class="tt">Garansi 12 Bulan</div><div class="ts">Jaminan garansi produk resmi pabrik</div></div></div>
            <div class="trust-cell sr d3"><div class="ti"><i class="bi bi-truck-front-fill"></i></div><div><div class="tt">Pengiriman Express</div><div class="ts">Ke seluruh Indonesia, tracking real-time</div></div></div>
            <div class="trust-cell sr d4"><div class="ti"><i class="bi bi-headset"></i></div><div><div class="tt">Konsultasi Gratis</div><div class="ts">Teknisi EV berpengalaman siap 24/7</div></div></div>
        </div>
    </div>
</div>

<!-- CATALOG -->
<section class="catalog" id="katalog">
    <div class="container">
        <div class="sec-header">
            <div>
                <div class="sec-kicker sr"><div class="kicker-bar"></div><span class="kicker-txt">Katalog Produk EV</span></div>
                <h2 class="sec-h sr d1">KOMPONEN <em>PILIHAN</em><br>KENDARAAN LISTRIK</h2>
                <p class="sec-sub sr d2">Spare part EV original berkualitas untuk kendaraan listrik Anda</p>
            </div>
            <div class="prod-count d-none d-md-block sr">{{ count($produk) }}<span>produk tersedia</span></div>
        </div>
        <div class="filter-row sr d1">
            <button class="ftab on" data-filter="all"><i class="bi bi-grid-3x3-gap-fill"></i> Semua</button>
            <button class="ftab" data-filter="motor"><i class="bi bi-lightning-charge"></i> Motor EV</button>
            <button class="ftab" data-filter="mobil"><i class="bi bi-car-front-fill"></i> Mobil Listrik</button>
        </div>
        <div class="row g-4" id="prodGrid">
            @foreach ($produk as $p)
                @php
                    $cat = strtolower($p->nama);
                    $stokPct = min(100, ($p->stok / max($p->stok, 50)) * 100);
                    $catClass = $cat=='motor' ? 'cat-ev' : ($cat=='mobil' ? 'cat-bat' : 'cat-mot');
                @endphp
                <div class="col-xl-4 col-md-6 pi sr" data-cat="{{ $cat }}">
                    <div class="pcard">
                        <div class="pc-img">
                            <span class="pc-cat {{ $catClass }}">
                                @if($cat=='motor')<i class="bi bi-lightning-charge-fill"></i> MOTOR EV
                                @elseif($cat=='mobil')<i class="bi bi-car-front-fill"></i> MOBIL EV
                                @else<i class="bi bi-cpu-fill"></i> {{ strtoupper($p->nama) }}
                                @endif
                            </span>
                            <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->tipe }}" loading="lazy">
                            <div class="pc-ov"><a href="{{ asset('storage/'.$p->image) }}" class="btn-zv glightbox" data-gallery="produk"><i class="bi bi-zoom-in"></i> Lihat Detail</a></div>
                            <div class="pc-stock-bar"><div class="pc-stock-fill" style="width:{{ $stokPct }}%"></div></div>
                        </div>
                        <div class="pc-body">
                            <div class="pc-brand">{{ $p->jenis }}</div>
                            <h4 class="pc-name">{{ strtoupper($p->tipe) }}</h4>
                            <p class="pc-desc">Komponen EV original berkualitas tinggi. Kompatibel dengan berbagai merek kendaraan listrik. Garansi resmi 12 bulan.</p>
                            <div class="pc-meta">
                                <div class="pc-price"><small>Rp</small>{{ number_format($p->harga,0,',','.') }}</div>
                                <div class="pc-stok {{ $p->stok<=5?'stok-low':'stok-ok' }}">
                                    <i class="bi bi-{{ $p->stok<=5?'exclamation-triangle-fill':'battery-charging' }}"></i>
                                    {{ $p->stok }} unit
                                </div>
                            </div>
                            <div class="pc-actions">
                                <button class="btn-eye" onclick="window.open('{{ asset('storage/'.$p->image) }}','_blank')" title="Lihat Gambar"><i class="bi bi-eye-fill"></i></button>
                                @if(Auth::check() && Auth::user()->role=='Guest')
                                    <button type="button" class="btn-cart-add" id="cartBtn{{ $p->id }}" title="Tambah ke Keranjang"
                                        onclick="addToCart({id:{{ $p->id }},tipe:'{{ addslashes(strtoupper($p->tipe)) }}',jenis:'{{ addslashes($p->jenis) }}',harga:{{ $p->harga }},stok:{{ $p->stok }},image:'{{ asset('storage/'.$p->image) }}'}, this)">
                                        <i class="bi bi-cart-plus"></i><span class="added-dot"></span>
                                    </button>
                                    <button type="button" class="btn-buy" data-bs-toggle="modal" data-bs-target="#m{{ $p->id }}">
                                        <i class="bi bi-lightning-charge-fill"></i> Beli Sekarang
                                    </button>
                                @elseif(!Auth::check())
                                    <a href="/admin" class="btn-login-g"><i class="bi bi-box-arrow-in-right"></i> Masuk untuk Beli</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!-- MODAL BELI LANGSUNG -->
                <div class="modal fade" id="m{{ $p->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title"><i class="bi bi-bag-check-fill"></i> FORM PEMBELIAN</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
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
                                        <div class="m-name">{{ $p->tipe }} <em>—</em> <small style="font-size:.82rem;color:var(--stone-mid);font-family:var(--fm);">{{ $p->jenis }}</small></div>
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
            <div style="text-align:center;padding:64px 20px;color:var(--stone-mid);">
                <i class="bi bi-inbox" style="font-size:2.8rem;color:var(--stone-rim2);display:block;margin-bottom:14px;"></i>
                <p style="font-family:var(--fm);font-size:.65rem;letter-spacing:3px;text-transform:uppercase;">Belum ada produk tersedia</p>
            </div>
        @endif
    </div>
</section>

<!-- FOOTER -->
<footer class="footer" id="kontak">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 sr">
                <div class="ft-brand"><i class="bi bi-lightning-charge-fill"></i> VOLT<em>PARTS</em></div>
                <div class="ft-tag">⚡ Toko Spare Part Mobil Listrik Indonesia ⚡</div>
                <p class="ft-about">Distributor resmi komponen kendaraan listrik (EV) terpercaya. Produk original bergaransi, harga transparan, layanan teknisi profesional untuk semua merek EV.</p>
            </div>
            <div class="col-6 col-lg-2 sr d2">
                <div class="ft-head">Navigasi</div>
                <ul class="ft-nav">
                    <li><a href="/"><i class="bi bi-chevron-right"></i> Beranda</a></li>
                    <li><a href="#katalog"><i class="bi bi-chevron-right"></i> Katalog EV</a></li>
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
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Baterai EV</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Motor Listrik</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Charger & Inverter</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right"></i> Konsultasi Teknisi</a></li>
                </ul>
            </div>
            <div class="col-lg-4 sr d4">
                <div class="ft-head">Kontak</div>
                <div class="ct"><div class="ct-ico"><i class="bi bi-geo-alt-fill"></i></div><div class="ct-txt"><strong>Alamat</strong> Jakarta, Indonesia</div></div>
                <div class="ct"><div class="ct-ico"><i class="bi bi-telephone-fill"></i></div><div class="ct-txt"><strong>Telepon / WA</strong> +62 812-3456-7890</div></div>
                <div class="ct"><div class="ct-ico"><i class="bi bi-envelope-fill"></i></div><div class="ct-txt"><strong>Email</strong> info@voltparts.id</div></div>
                <div class="ct"><div class="ct-ico"><i class="bi bi-clock-fill"></i></div><div class="ct-txt"><strong>Jam Operasional</strong> Senin–Sabtu: 08.00 – 21.00 WIB</div></div>
            </div>
        </div>
        <div class="ft-bottom">
            <p>&copy; 2026 <strong>VoltParts</strong>. All Rights Reserved. Designed by <a href="https://rpl-tamsis2jakarta.webnode.page/" target="_blank">RPL TAMSIS 2 JAKARTA</a></p>
            <div class="ft-badges"><div class="fb">EV Certified</div><div class="fb">Secure Checkout</div><div class="fb">Original Parts</div></div>
        </div>
    </div>
</footer>

<button id="btt" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
window.addEventListener('load',()=>{setTimeout(()=>{const pl=document.getElementById('preloader');pl.classList.add('out');setTimeout(()=>pl.style.display='none',650);document.querySelectorAll('.hero .sr,.hero .sr-r').forEach(el=>el.classList.add('in'));},1800);});
GLightbox({selector:'.glightbox',touchNavigation:true});
const navbar=document.getElementById('navbar'),btt=document.getElementById('btt');
window.addEventListener('scroll',()=>{navbar.classList.toggle('scrolled',window.scrollY>60);btt.classList.toggle('show',window.scrollY>400);},{passive:true});
btt.addEventListener('click',()=>window.scrollTo({top:0,behavior:'smooth'}));
const obs=new IntersectionObserver((entries)=>{entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');obs.unobserve(e.target);}});},{threshold:0.12});
document.querySelectorAll('.sr,.sr-r').forEach(el=>{if(!el.closest('.hero'))obs.observe(el);});
document.querySelectorAll('.ftab').forEach(btn=>{btn.addEventListener('click',function(){document.querySelectorAll('.ftab').forEach(b=>b.classList.remove('on'));this.classList.add('on');const f=this.dataset.filter;document.querySelectorAll('.pi').forEach(item=>{const show=f==='all'||item.dataset.cat===f;if(show){item.classList.remove('hidden');item.style.display='';}else{item.classList.add('hidden');setTimeout(()=>{if(item.classList.contains('hidden'))item.style.display='none';},260);}});});});
function getH(id){return+document.querySelector(`#pf${id} input[name="harga"]`).value;}
function incQ(id,max){const i=document.getElementById('q'+id);if(+i.value<max){i.value=+i.value+1;rc(id,getH(id),max);}}
function decQ(id){const i=document.getElementById('q'+id);if(+i.value>1){i.value=+i.value-1;rc(id,getH(id),+i.getAttribute('max'));}}
function rc(id,h,max){const i=document.getElementById('q'+id);let q=parseInt(i.value);if(!q||q<1){q=1;i.value=1;}if(q>max){q=max;i.value=max;}document.getElementById('dq'+id).textContent=q+' Unit';document.getElementById('dt'+id).textContent='Rp '+(h*q).toLocaleString('id-ID');}
document.querySelectorAll('.modal').forEach(m=>{m.addEventListener('shown.bs.modal',function(){const id=this.id.replace('m','');const f=document.getElementById('pf'+id);if(!f)return;rc(id,+f.querySelector('input[name="harga"]').value,+f.querySelector('input[name="banyak"]').getAttribute('max'));});});
document.querySelectorAll('[id^="pf"]').forEach(form=>{form.addEventListener('submit',function(e){const inp=document.getElementById('q'+this.id.replace('pf',''));const q=parseInt(inp.value),mx=+inp.getAttribute('max');if(!q||q<1){e.preventDefault();alert('⚠ Jumlah pembelian minimal 1 unit!');return;}if(q>mx){e.preventDefault();alert(`⚠ Stok tersedia hanya ${mx} unit!`);return;}const id=this.id.replace('pf','');const btn=document.getElementById('sb'+id);btn.innerHTML='<i class="bi bi-hourglass-split"></i> MEMPROSES...';btn.disabled=true;});});
document.querySelectorAll('a[href^="#"]').forEach(a=>{a.addEventListener('click',e=>{const t=document.querySelector(a.getAttribute('href'));if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth',block:'start'});const c=document.getElementById('nm');if(c&&c.classList.contains('show'))bootstrap.Collapse.getInstance(c)?.hide();}});});

/* CART */
let cart=JSON.parse(sessionStorage.getItem('voltparts_cart')||'[]');
function saveCart(){sessionStorage.setItem('voltparts_cart',JSON.stringify(cart));}
function getTotalQty(){return cart.reduce((s,i)=>s+i.qty,0);}
function getTotalPrice(){return cart.reduce((s,i)=>s+(i.harga*i.qty),0);}
function formatRp(n){return'Rp '+n.toLocaleString('id-ID');}
function updateCartBadge(){const total=getTotalQty(),badge=document.getElementById('cartNavBadge'),btn=document.getElementById('cartNavBtn');if(!badge||!btn)return;badge.textContent=total;if(total>0){badge.classList.add('show');btn.classList.add('has-items');}else{badge.classList.remove('show');btn.classList.remove('has-items');}}
function renderCart(){const listEl=document.getElementById('cartItemsList'),emptyEl=document.getElementById('cartEmpty'),footEl=document.getElementById('cartFoot'),countLbl=document.getElementById('cartCountLabel'),itemsTotal=document.getElementById('cartItemsTotal'),totalQtyEl=document.getElementById('cartTotalQty'),subtotalEl=document.getElementById('cartSubtotal'),grandEl=document.getElementById('cartGrandTotal'),total=getTotalQty(),grand=getTotalPrice();countLbl.textContent=total+' item';itemsTotal.textContent=formatRp(grand);if(total===0){emptyEl.style.display='flex';footEl.style.display='none';listEl.querySelectorAll('.citem').forEach(el=>el.remove());return;}emptyEl.style.display='none';footEl.style.display='block';totalQtyEl.textContent=total+' unit';subtotalEl.textContent=formatRp(grand);grandEl.innerHTML='Rp <em>'+grand.toLocaleString('id-ID')+'</em>';listEl.querySelectorAll('.citem').forEach(el=>el.remove());cart.forEach(item=>{const subtotal=item.harga*item.qty;const div=document.createElement('div');div.className='citem';div.id='citem-'+item.id;div.innerHTML=`<img class="citem-img" src="${item.image}" alt="${item.tipe}"><div class="citem-body"><div class="citem-brand">${item.jenis}</div><div class="citem-name">${item.tipe}</div><div class="citem-price">${formatRp(item.harga)} / unit</div><div class="citem-controls"><button class="cq-btn" onclick="cartDecQty(${item.id})"><i class="bi bi-dash"></i></button><input class="cq-val" type="text" value="${item.qty}" readonly><button class="cq-btn" onclick="cartIncQty(${item.id},${item.stok})"><i class="bi bi-plus"></i></button><span style="margin-left:8px;font-family:var(--fm);font-size:.63rem;color:var(--cyan)">${formatRp(subtotal)}</span></div></div><button class="citem-del" onclick="removeFromCart(${item.id})" title="Hapus"><i class="bi bi-x-lg"></i></button>`;listEl.appendChild(div);});}
function addToCart(product,btnEl){const existing=cart.find(i=>i.id===product.id);if(existing){if(existing.qty<product.stok){existing.qty++;showToast(`+1 — ${product.tipe} (${existing.qty} unit)`);}else{showToast(`⚠ Stok maksimal ${product.stok} unit!`,true);return;}}else{cart.push({...product,qty:1});showToast(`${product.tipe} ditambahkan ke keranjang`);}saveCart();renderCart();updateCartBadge();if(btnEl){btnEl.classList.add('added');btnEl.querySelector('i').className='bi bi-cart-check-fill';setTimeout(()=>{btnEl.querySelector('i').className='bi bi-cart-plus';},1500);}const badge=document.getElementById('cartNavBadge');if(badge){badge.classList.remove('pop');void badge.offsetWidth;badge.classList.add('pop');}}
function cartIncQty(id,maxStok){const item=cart.find(i=>i.id===id);if(!item)return;if(item.qty<maxStok){item.qty++;}else{showToast(`⚠ Stok maksimal ${maxStok} unit!`,true);return;}saveCart();renderCart();updateCartBadge();}
function cartDecQty(id){const item=cart.find(i=>i.id===id);if(!item)return;if(item.qty>1){item.qty--;}else{removeFromCart(id);return;}saveCart();renderCart();updateCartBadge();}
function removeFromCart(id){cart=cart.filter(i=>i.id!==id);const btnEl=document.getElementById('cartBtn'+id);if(btnEl)btnEl.classList.remove('added');saveCart();renderCart();updateCartBadge();}
function clearCart(){cart=[];document.querySelectorAll('.btn-cart-add').forEach(b=>b.classList.remove('added'));saveCart();renderCart();updateCartBadge();showToast('Keranjang telah dikosongkan');}
function openCart(){document.getElementById('cartSidebar').classList.add('open');document.getElementById('cartOverlay').classList.add('open');document.body.style.overflow='hidden';}
function closeCart(){document.getElementById('cartSidebar').classList.remove('open');document.getElementById('cartOverlay').classList.remove('open');document.body.style.overflow='';}
function openCartCheckout(){if(cart.length===0)return;const listEl=document.getElementById('cartCheckoutItemsList');listEl.innerHTML='';let totalQty=0;cart.forEach(item=>{const row=document.createElement('div');row.className='cci-row';row.innerHTML=`<span class="cci-name">${item.tipe}</span><span class="cci-qty">${item.qty}x</span><span class="cci-price">${formatRp(item.harga*item.qty)}</span>`;listEl.appendChild(row);totalQty+=item.qty;});document.getElementById('ccTotalQty').textContent=totalQty+' unit';document.getElementById('ccTotalProd').textContent=cart.length+' jenis produk';document.getElementById('ccGrandTotal').textContent=formatRp(getTotalPrice());const fieldsEl=document.getElementById('cartCheckoutFormFields');fieldsEl.innerHTML='';cart.forEach(item=>{fieldsEl.innerHTML+=`<input type="hidden" name="kodeproduk[]" value="${item.id}"><input type="hidden" name="harga[]" value="${item.harga}"><input type="hidden" name="banyak[]" value="${item.qty}">`;});closeCart();setTimeout(()=>{new bootstrap.Modal(document.getElementById('cartCheckoutModal')).show();},380);}
document.getElementById('cartCheckoutForm')?.addEventListener('submit',function(e){let valid=true;cart.forEach(item=>{if(item.qty>item.stok){alert(`⚠ Stok "${item.tipe}" tidak mencukupi! Tersedia ${item.stok} unit.`);valid=false;}});if(!valid){e.preventDefault();return;}const btn=document.getElementById('btnConfirmCartCheckout');btn.innerHTML='<i class="bi bi-hourglass-split"></i> MEMPROSES...';btn.disabled=true;cart=[];saveCart();updateCartBadge();document.querySelectorAll('.btn-cart-add').forEach(b=>b.classList.remove('added'));});
let toastTimer=null;
function showToast(msg,isWarn=false){const toast=document.getElementById('cartToast'),msgEl=document.getElementById('cartToastMsg'),icon=toast.querySelector('i');msgEl.textContent=msg;icon.className=isWarn?'bi bi-exclamation-triangle-fill':'bi bi-cart-check-fill';toast.style.borderTopColor=isWarn?'var(--amber)':'var(--volt)';icon.style.color=isWarn?'var(--amber)':'var(--volt)';toast.classList.add('show');if(toastTimer)clearTimeout(toastTimer);toastTimer=setTimeout(()=>toast.classList.remove('show'),2800);}
renderCart();updateCartBadge();
cart.forEach(item=>{const btnEl=document.getElementById('cartBtn'+item.id);if(btnEl)btnEl.classList.add('added');});
</script>
</body>
</html>
