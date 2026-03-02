<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AutoParts Pro — Suku Cadang Otomotif Original</title>
<meta name="description" content="Distributor Resmi Spare Part Motor & Mobil Original. Kualitas Premium, Garansi Resmi.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">
<style>
/* ═══════════════════════════════════════════════
   DESIGN TOKENS — Luxury Obsidian × Crimson
═══════════════════════════════════════════════ */
:root{
  --ink:     #07080A;
  --ink2:    #0D0F12;
  --ink3:    #121519;
  --ink4:    #171B21;
  --ink5:    #1C2028;
  --wire:    #232A35;
  --wire2:   #2C3545;
  --mist:    #5A6A7A;
  --fog:     #8A9BAA;
  --silver:  #B8C4CC;
  --snow:    #EBF0F5;

  --crim:    #C41C1C;
  --crim-d:  #921414;
  --crim-g:  rgba(196,28,28,.32);
  --crim-gl: rgba(196,28,28,.08);
  --gold:    #C8922A;
  --gold-lt: #E0B050;
  --gold-g:  rgba(200,146,42,.25);

  --fd:'Bebas Neue', sans-serif;
  --fs:'DM Sans', sans-serif;
  --fm:'DM Mono', monospace;
  --ease:cubic-bezier(.4,0,.2,1);
}

*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:var(--fs);background:var(--ink);color:var(--snow);overflow-x:hidden;-webkit-font-smoothing:antialiased}

::-webkit-scrollbar{width:3px}
::-webkit-scrollbar-track{background:var(--ink2)}
::-webkit-scrollbar-thumb{background:var(--crim)}

/* ═══════════════════════════════════════════════
   PRELOADER
═══════════════════════════════════════════════ */
#pl{
  position:fixed;inset:0;z-index:99999;
  background:var(--ink);
  display:flex;flex-direction:column;align-items:center;justify-content:center;gap:0;
  transition:opacity .7s var(--ease);
}
#pl.out{opacity:0;pointer-events:none}
.pl-emblem{
  width:64px;height:64px;
  border:1.5px solid var(--wire2);border-radius:50%;
  border-top-color:var(--crim);border-right-color:var(--crim);
  animation:pl-spin .8s linear infinite;
  display:flex;align-items:center;justify-content:center;
  margin-bottom:24px;position:relative;
}
.pl-emblem::after{
  content:'';position:absolute;inset:8px;border-radius:50%;
  border:1px solid transparent;border-bottom-color:var(--gold);
  animation:pl-spin .5s linear infinite reverse;
}
.pl-emblem i{font-size:1.4rem;color:var(--crim)}
@keyframes pl-spin{to{transform:rotate(360deg)}}
.pl-logotype{font-family:var(--fd);font-size:2rem;letter-spacing:8px;color:var(--snow);margin-bottom:3px}
.pl-logotype b{color:var(--crim)}
.pl-byline{font-family:var(--fm);font-size:.55rem;letter-spacing:4px;color:var(--mist);text-transform:uppercase;margin-bottom:26px}
.pl-bar{width:180px;height:1px;background:var(--wire);overflow:hidden}
.pl-bar-fill{height:100%;width:0;background:linear-gradient(90deg,var(--crim),var(--gold));animation:pl-fill 1.6s var(--ease) forwards}
@keyframes pl-fill{to{width:100%}}

/* ═══════════════════════════════════════════════
   TOP BAR — thin gold/red stripe
═══════════════════════════════════════════════ */
.topbar-stripe{
  position:fixed;top:0;left:0;right:0;height:2px;z-index:10001;
  background:linear-gradient(90deg,var(--crim) 0%,var(--crim) 45%,var(--gold) 45%,var(--gold) 48%,transparent 48%);
}

/* ═══════════════════════════════════════════════
   NAVBAR
═══════════════════════════════════════════════ */
.navbar{
  position:fixed;top:2px;left:0;right:0;z-index:1000;
  background:rgba(7,8,10,.96);
  backdrop-filter:blur(28px) saturate(1.4);
  border-bottom:1px solid var(--wire);
  transition:border-color .3s,box-shadow .3s;
}
.navbar.pinned{border-bottom-color:rgba(196,28,28,.35);box-shadow:0 8px 48px rgba(0,0,0,.6)}
.nb{display:flex;align-items:stretch;height:60px}

/* Brand */
.brand{display:flex;align-items:center;gap:13px;padding:0 24px 0 0;border-right:1px solid var(--wire);text-decoration:none;flex-shrink:0}
.brand-mark{
  width:34px;height:34px;background:var(--crim);
  clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%);
  display:flex;align-items:center;justify-content:center;
  transition:transform .4s var(--ease);
}
.brand:hover .brand-mark{transform:rotate(30deg)}
.brand-mark i{font-size:.9rem;color:#fff}
.brand-copy{}
.brand-copy .bn{font-family:var(--fd);font-size:1.35rem;letter-spacing:3px;color:var(--snow);display:block;line-height:1}
.brand-copy .bn s{color:var(--crim);text-decoration:none}
.brand-copy .bs{font-family:var(--fm);font-size:.46rem;letter-spacing:2.5px;color:var(--mist);display:block;text-transform:uppercase}

/* Nav links */
.nl{list-style:none;display:flex;align-items:stretch;flex:1;margin:0;padding:0 6px}
.nl a{
  display:flex;align-items:center;height:100%;padding:0 16px;
  font-family:var(--fs);font-weight:500;font-size:.82rem;letter-spacing:.5px;
  color:var(--fog);text-decoration:none;
  position:relative;transition:color .2s;
}
.nl a::after{content:'';position:absolute;bottom:0;left:16px;right:16px;height:1px;background:var(--crim);transform:scaleX(0);transform-origin:left;transition:transform .25s var(--ease)}
.nl a:hover,
.nl a.on{color:var(--snow)}
.nl a:hover::after,
.nl a.on::after{transform:scaleX(1)}

/* Right actions */
.nb-r{display:flex;align-items:center;gap:8px;padding:0 16px;border-left:1px solid var(--wire)}
.nb-btn{
  padding:7px 16px;border:1px solid var(--wire2);background:transparent;border-radius:1px;
  font-family:var(--fs);font-weight:500;font-size:.8rem;letter-spacing:.5px;
  color:var(--fog);text-decoration:none;display:flex;align-items:center;gap:6px;
  transition:all .2s;
}
.nb-btn:hover{border-color:var(--fog);color:var(--snow);background:rgba(255,255,255,.03)}
.nb-cta{
  padding:7px 18px;border:none;background:var(--crim);border-radius:1px;
  font-family:var(--fs);font-weight:500;font-size:.8rem;letter-spacing:.5px;
  color:#fff;text-decoration:none;display:flex;align-items:center;gap:6px;
  box-shadow:0 0 22px var(--crim-g);
  transition:background .2s,box-shadow .2s;
}
.nb-cta:hover{background:var(--crim-d);color:#fff;box-shadow:0 0 32px var(--crim-g)}
.userpill{
  display:flex;align-items:center;gap:8px;padding:6px 12px;
  border:1px solid rgba(196,28,28,.35);background:var(--crim-gl);border-radius:1px;
  cursor:pointer;font-family:var(--fs);font-weight:500;font-size:.8rem;color:var(--snow);
  transition:background .2s;
}
.userpill:hover{background:rgba(196,28,28,.14)}
.ua{width:24px;height:24px;border-radius:50%;background:var(--crim);display:flex;align-items:center;justify-content:center;font-size:.72rem}
.dropdown-menu{background:var(--ink4)!important;border:1px solid var(--wire2)!important;border-top:1px solid var(--crim)!important;border-radius:0!important;padding:5px!important;min-width:185px;margin-top:8px!important;box-shadow:0 20px 50px rgba(0,0,0,.7)!important}
.dropdown-header{color:var(--crim)!important;font-family:var(--fm)!important;font-size:.6rem!important;letter-spacing:2.5px!important;text-transform:uppercase;padding:8px 12px 4px!important}
.dropdown-divider{border-color:var(--wire)!important;margin:3px 0!important}
.dropdown-item{color:var(--snow)!important;border-radius:0!important;padding:8px 12px!important;font-size:.83rem;display:flex;align-items:center;gap:8px;transition:background .15s}
.dropdown-item:hover{background:var(--crim-gl)!important;color:var(--crim)!important}
.dropdown-item.danger:hover{background:rgba(220,80,80,.08)!important;color:#e08080!important}
.nbtog{border:1px solid var(--wire2);background:transparent;border-radius:1px;padding:5px 9px;color:var(--fog);font-size:1.1rem;cursor:pointer;transition:all .2s}
.nbtog:hover{border-color:var(--fog);color:var(--snow)}

/* ═══════════════════════════════════════════════
   HERO — Full cinema
═══════════════════════════════════════════════ */
.hero{
  position:relative;min-height:100vh;padding-top:62px;
  background:var(--ink);display:flex;flex-direction:column;overflow:hidden;
}

/* BG: subtle dot matrix */
.hero::before{
  content:'';position:absolute;inset:0;z-index:0;
  background-image:radial-gradient(circle,rgba(44,53,69,.7) 1px,transparent 1px);
  background-size:32px 32px;
}

/* Large diagonal accent — the signature layout element */
.hero-slash{
  position:absolute;z-index:1;
  top:0;right:0;bottom:0;width:46%;
  background:var(--ink3);
  clip-path:polygon(10% 0,100% 0,100% 100%,0% 100%);
}
/* Carbon-weave texture on slash */
.hero-slash::before{
  content:'';position:absolute;inset:0;
  background:
    repeating-linear-gradient(45deg,rgba(255,255,255,.014) 0,rgba(255,255,255,.014) 1px,transparent 1px,transparent 5px),
    repeating-linear-gradient(-45deg,rgba(255,255,255,.014) 0,rgba(255,255,255,.014) 1px,transparent 1px,transparent 5px);
}
/* Gold + crimson seam line where slash meets background */
.hero-slash::after{
  content:'';position:absolute;
  top:8%;bottom:8%;left:0;width:1px;
  background:linear-gradient(180deg,transparent 0%,var(--crim) 30%,var(--gold) 70%,transparent 100%);
  box-shadow:0 0 20px var(--crim-g),0 0 40px var(--crim-g);
}

/* Ambient glow */
.hero-glow{
  position:absolute;z-index:1;pointer-events:none;
  top:40%;left:22%;transform:translate(-50%,-50%);
  width:800px;height:600px;
  background:radial-gradient(ellipse,rgba(196,28,28,.055) 0%,transparent 65%);
}

/* Main content */
.hero-main{
  position:relative;z-index:5;
  flex:1;display:flex;align-items:center;
  padding:64px 0 88px;
}

/* ── Reveal system ── */
.rv{opacity:0;transform:translateY(22px);transition:opacity .7s var(--ease),transform .7s var(--ease)}
.rv.go{opacity:1;transform:none}
.rvr{opacity:0;transform:translateX(28px);transition:opacity .7s var(--ease),transform .7s var(--ease)}
.rvr.go{opacity:1;transform:none}
.d1{transition-delay:.06s}.d2{transition-delay:.12s}.d3{transition-delay:.18s}
.d4{transition-delay:.24s}.d5{transition-delay:.30s}.d6{transition-delay:.36s}
.d7{transition-delay:.42s}.d8{transition-delay:.50s}

/* Overline */
.overline{
  display:inline-flex;align-items:center;gap:10px;margin-bottom:18px;
}
.ol-bar{width:28px;height:1px;background:var(--crim)}
.ol-txt{font-family:var(--fm);font-size:.58rem;letter-spacing:3.5px;color:var(--crim);text-transform:uppercase}

/* Headline — very large, editorial */
.hero-title{
  font-family:var(--fd);
  font-size:clamp(4.5rem,9.5vw,10rem);
  line-height:.84;
  text-transform:uppercase;
  letter-spacing:2px;
  margin-bottom:26px;
}
.ht-ghost{
  display:block;
  -webkit-text-stroke:1px rgba(235,240,245,.2);
  color:transparent;
  letter-spacing:4px;
}
.ht-solid{display:block;color:var(--snow)}
.ht-red{display:block;color:var(--crim)}
.ht-gold{display:block;color:var(--gold-lt);font-size:70%}

/* Body copy */
.hero-body-copy{
  max-width:400px;
  font-size:.95rem;font-weight:300;line-height:1.8;
  color:var(--fog);
  margin-bottom:32px;
  padding-left:16px;
  border-left:1px solid var(--crim);
}

/* CTA row */
.hero-btns{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:52px}
.btn-primary{
  padding:13px 30px;
  background:var(--crim);border:none;
  font-family:var(--fs);font-weight:500;font-size:.88rem;letter-spacing:.5px;
  color:#fff;text-decoration:none;cursor:pointer;
  display:inline-flex;align-items:center;gap:8px;
  clip-path:polygon(0 0,calc(100% - 12px) 0,100% 12px,100% 100%,12px 100%,0 calc(100% - 12px));
  box-shadow:0 4px 24px var(--crim-g);
  transition:background .2s,transform .2s,box-shadow .2s;
}
.btn-primary:hover{background:var(--crim-d);color:#fff;transform:translateY(-2px);box-shadow:0 10px 36px var(--crim-g)}
.btn-secondary{
  padding:12px 26px;
  background:transparent;border:1px solid var(--wire2);
  font-family:var(--fs);font-weight:500;font-size:.88rem;letter-spacing:.5px;
  color:var(--fog);text-decoration:none;
  display:inline-flex;align-items:center;gap:8px;
  transition:all .2s;
}
.btn-secondary:hover{border-color:var(--silver);color:var(--snow);background:rgba(255,255,255,.04)}

/* Stats strip — elegant horizontal */
.hero-stats{
  display:flex;
  border-top:1px solid var(--wire);
  padding-top:24px;
  gap:0;
}
.hs-item{
  flex:1;padding-right:24px;margin-right:24px;
  border-right:1px solid var(--wire);
  cursor:default;transition:all .2s;
}
.hs-item:last-child{border-right:none;margin-right:0;padding-right:0}
.hs-item:hover .hs-n{color:var(--crim)}
.hs-n{font-family:var(--fd);font-size:2.2rem;line-height:1;color:var(--snow);transition:color .2s}
.hs-n em{color:var(--crim);font-style:normal}
.hs-l{font-family:var(--fm);font-size:.55rem;letter-spacing:2.5px;text-transform:uppercase;color:var(--mist);margin-top:3px}

/* ── Hero right — Showroom Panel ── */
.showroom{
  position:relative;
  display:flex;align-items:center;justify-content:center;
}

.sr-frame{
  position:relative;
  width:360px;
}

/* The main card */
.sr-card{
  background:var(--ink4);
  border:1px solid var(--wire2);
  padding:0;
  position:relative;overflow:hidden;
}
/* Gold top accent */
.sr-card::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,var(--crim),var(--gold),transparent)}
/* Corner cut bottom-right */
.sr-card::after{content:'';position:absolute;bottom:0;right:0;border-style:solid;border-width:0 0 32px 32px;border-color:transparent transparent var(--ink2) transparent}

/* Top stripe */
.sr-header{
  padding:16px 20px;
  border-bottom:1px solid var(--wire);
  display:flex;align-items:center;justify-content:space-between;
  background:var(--ink5);
}
.sr-header-label{font-family:var(--fm);font-size:.56rem;letter-spacing:3px;color:var(--mist);text-transform:uppercase}
.sr-status{
  display:flex;align-items:center;gap:6px;
  font-family:var(--fm);font-size:.55rem;letter-spacing:2px;color:var(--gold-lt);text-transform:uppercase;
}
.sr-dot{width:5px;height:5px;border-radius:50%;background:var(--gold-lt);animation:dot-blink 2s ease-in-out infinite}
@keyframes dot-blink{0%,100%{opacity:1}50%{opacity:.3}}

/* Gear visual */
.sr-visual{
  padding:28px 20px 20px;
  display:flex;flex-direction:column;align-items:center;
}
.gear-display{
  position:relative;width:110px;height:110px;margin-bottom:20px;
}
.gd-outer{
  position:absolute;inset:0;border-radius:50%;
  border:1px solid var(--wire2);
}
.gd-spin{
  position:absolute;inset:-1px;border-radius:50%;
  border:1.5px solid transparent;
  border-top-color:var(--crim);
  animation:gd-rotate 10s linear infinite;
}
@keyframes gd-rotate{to{transform:rotate(360deg)}}
.gd-spin-rev{
  position:absolute;inset:14px;border-radius:50%;
  border:1px solid transparent;
  border-bottom-color:rgba(200,146,42,.4);
  animation:gd-rotate 7s linear infinite reverse;
}
.gd-face{
  position:absolute;inset:20px;border-radius:50%;
  background:radial-gradient(circle at 38% 35%,var(--ink5),var(--ink3));
  border:1px solid var(--wire);
  display:flex;align-items:center;justify-content:center;
}
.gd-face i{font-size:2rem;color:var(--crim);animation:gd-rotate 18s linear infinite}

.sr-brand{
  font-family:var(--fd);font-size:1.15rem;letter-spacing:7px;color:var(--snow);
  margin-bottom:4px;
}
.sr-tagline{font-family:var(--fm);font-size:.52rem;letter-spacing:2.5px;color:var(--crim);text-transform:uppercase}

/* Spec table */
.sr-specs{
  width:100%;border-collapse:collapse;
  margin-top:16px;
}
.sr-specs tr{border-top:1px solid var(--wire)}
.sr-specs tr:first-child{border-top:none}
.sr-specs td{padding:9px 20px;font-size:.82rem}
.sr-specs .sk{color:var(--mist);font-family:var(--fm);font-size:.58rem;letter-spacing:1.5px;text-transform:uppercase;display:flex;align-items:center;gap:7px}
.sr-specs .sk i{color:var(--crim);font-size:.6rem}
.sr-specs .sv{color:var(--snow);font-weight:500;text-align:right;font-family:var(--fm);font-size:.7rem;letter-spacing:1px;color:var(--gold-lt)}

/* Floating info cards — positioned absolutely */
.info-chip{
  position:absolute;
  background:var(--ink4);border:1px solid var(--wire2);
  padding:10px 14px;
  display:flex;align-items:center;gap:10px;
  box-shadow:0 12px 32px rgba(0,0,0,.5);
  z-index:10;
}
.ic-icon{font-size:1.1rem;color:var(--crim)}
.ic-t{font-family:var(--fm);font-size:.48rem;letter-spacing:2px;color:var(--mist);text-transform:uppercase;display:block}
.ic-v{font-size:.82rem;font-weight:500;color:var(--snow);display:block;margin-top:1px}
.chip-a{top:-14px;right:-14px}
.chip-b{bottom:-14px;left:-14px}

/* ═══════════════════════════════════════════════
   MARQUEE — thin, elegant
═══════════════════════════════════════════════ */
.ticker{
  background:var(--crim);overflow:hidden;position:relative;
  box-shadow:inset 0 1px 0 rgba(255,255,255,.08),0 2px 20px var(--crim-g);
}
.ticker-wrap{display:flex;width:max-content;animation:tick 30s linear infinite;padding:9px 0}
.ticker-wrap:hover{animation-play-state:paused}
@keyframes tick{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.ti{display:inline-flex;align-items:center;gap:10px;padding:0 32px;font-family:var(--fs);font-weight:400;font-size:.82rem;letter-spacing:1.5px;color:rgba(255,255,255,.9);white-space:nowrap}
.ts{opacity:.35;font-size:.4rem}

/* ═══════════════════════════════════════════════
   PROOF BAR — horizontal trust icons
═══════════════════════════════════════════════ */
.proof{background:var(--ink2);border-top:1px solid var(--wire);border-bottom:1px solid var(--wire)}
.proof-row{display:grid;grid-template-columns:repeat(4,1fr)}
.proof-cell{
  display:flex;align-items:center;gap:14px;
  padding:22px 24px;border-right:1px solid var(--wire);
  position:relative;transition:background .2s;overflow:hidden;
}
.proof-cell:last-child{border-right:none}
.proof-cell::before{content:'';position:absolute;bottom:0;left:0;width:0;height:1px;background:linear-gradient(90deg,var(--crim),var(--gold));transition:width .35s var(--ease)}
.proof-cell:hover{background:var(--ink3)}
.proof-cell:hover::before{width:100%}
.proof-ico{
  width:40px;height:40px;flex-shrink:0;
  border:1px solid var(--wire2);
  display:flex;align-items:center;justify-content:center;
  font-size:1.1rem;color:var(--crim);
  transition:border-color .2s,color .2s;
}
.proof-cell:hover .proof-ico{border-color:var(--crim)}
.ptxt .pt{font-size:.88rem;font-weight:500;color:var(--snow);margin-bottom:1px}
.ptxt .ps{font-size:.74rem;color:var(--mist);line-height:1.4}

/* ═══════════════════════════════════════════════
   CATALOG
═══════════════════════════════════════════════ */
.catalog{
  padding:88px 0;
  background:var(--ink2);
  position:relative;
}
/* Subtle top border decoration */
.catalog::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--wire),transparent)}

/* Section heading */
.section-label{display:flex;align-items:center;gap:10px;margin-bottom:6px}
.sl-line{width:20px;height:1px;background:var(--crim)}
.sl-txt{font-family:var(--fm);font-size:.57rem;letter-spacing:3px;color:var(--crim);text-transform:uppercase}
.section-h{
  font-family:var(--fd);
  font-size:clamp(2rem,4vw,3.4rem);
  line-height:.9;color:var(--snow);
  letter-spacing:2px;text-transform:uppercase;
  margin-bottom:6px;
}
.section-h em{color:var(--crim);font-style:normal}
.section-sub{font-size:.84rem;color:var(--mist);font-weight:300}
.cat-count{
  font-family:var(--fd);font-size:4rem;color:var(--wire2);
  line-height:1;text-align:right;letter-spacing:2px;
}
.cat-count span{display:block;font-family:var(--fm);font-size:.56rem;letter-spacing:3px;color:var(--mist);text-transform:uppercase;margin-top:3px}

/* Filter tabs */
.filters{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:36px;padding-bottom:18px;border-bottom:1px solid var(--wire)}
.ftab{
  padding:7px 20px;
  background:transparent;border:1px solid var(--wire2);border-radius:0;
  font-family:var(--fs);font-weight:500;font-size:.8rem;letter-spacing:.5px;
  color:var(--fog);cursor:pointer;
  display:inline-flex;align-items:center;gap:7px;
  transition:all .2s;
}
.ftab:hover{border-color:var(--fog);color:var(--snow)}
.ftab.on{background:var(--crim);border-color:var(--crim);color:#fff;box-shadow:0 2px 16px var(--crim-g)}

/* ═══════════════════════════════════════════════
   PRODUCT CARD — premium showroom style
═══════════════════════════════════════════════ */
.pcard{
  background:var(--ink3);border:1px solid var(--wire);
  height:100%;display:flex;flex-direction:column;
  position:relative;overflow:hidden;
  transition:transform .35s var(--ease),box-shadow .35s var(--ease),border-color .35s;
}
/* Top shimmer line */
.pcard::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--crim),var(--gold),transparent);opacity:0;transition:opacity .35s;z-index:2}
/* Corner cut */
.pcard::after{content:'';position:absolute;bottom:0;right:0;z-index:2;border-style:solid;border-width:0 0 20px 20px;border-color:transparent transparent var(--ink2) transparent}
.pcard:hover{transform:translateY(-7px);box-shadow:0 24px 60px rgba(0,0,0,.55),0 0 0 1px rgba(196,28,28,.18);border-color:rgba(196,28,28,.35)}
.pcard:hover::before{opacity:1}

/* Image */
.pci{position:relative;height:210px;background:var(--ink5);overflow:hidden}
.pci img{width:100%;height:100%;object-fit:cover;filter:brightness(.85);transition:transform .55s var(--ease),filter .35s}
.pcard:hover .pci img{transform:scale(1.07);filter:brightness(.98)}

/* Category label */
.pcat{
  position:absolute;top:12px;left:0;z-index:2;
  padding:3px 13px 3px 10px;
  font-family:var(--fm);font-size:.58rem;letter-spacing:2px;text-transform:uppercase;
  display:flex;align-items:center;gap:5px;
  clip-path:polygon(0 0,calc(100% - 7px) 0,100% 50%,calc(100% - 7px) 100%,0 100%);
}
.cm{background:rgba(22,140,78,.88);color:#b0f5d0}
.cmb{background:rgba(50,110,230,.88);color:#bfdbfe}
.co{background:rgba(196,28,28,.88);color:#ffd0d0}

/* Quick view */
.pqv{position:absolute;inset:0;z-index:3;background:rgba(7,8,10,.82);display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .25s}
.pcard:hover .pqv{opacity:1}
.btn-qv{
  padding:8px 20px;background:#fff;color:var(--ink);border:none;cursor:pointer;
  font-family:var(--fs);font-weight:500;font-size:.78rem;letter-spacing:.5px;
  display:flex;align-items:center;gap:7px;transition:all .2s;
  clip-path:polygon(0 0,calc(100% - 6px) 0,100% 6px,100% 100%,6px 100%,0 calc(100% - 6px));
}
.btn-qv:hover{background:var(--crim);color:#fff}

/* Stock */
.psb{position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--wire)}
.psf{height:100%;background:linear-gradient(90deg,var(--crim-d),var(--crim),var(--gold))}

/* Card body */
.pcb{padding:18px 18px 20px;flex:1;display:flex;flex-direction:column}
.pc-brand{font-family:var(--fm);font-size:.58rem;letter-spacing:2px;color:var(--crim);text-transform:uppercase;margin-bottom:4px}
.pc-name{font-family:var(--fd);font-size:1.3rem;letter-spacing:.5px;color:var(--snow);line-height:1.1;margin-bottom:7px}
.pc-desc{font-size:.79rem;font-weight:300;color:var(--mist);line-height:1.65;flex:1;margin-bottom:14px}

.pc-meta{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-top:1px solid var(--wire);border-bottom:1px solid var(--wire);margin-bottom:12px}
.pc-price{font-family:var(--fd);font-size:1.55rem;color:var(--snow);line-height:1}
.pc-price small{font-family:var(--fs);font-size:.72rem;color:var(--mist);font-weight:300}
.pc-stok{display:flex;align-items:center;gap:4px;font-family:var(--fm);font-size:.66rem;letter-spacing:1px;text-transform:uppercase}
.sok{color:#1A9A58}.slow{color:#B8881A}

.pc-actions{display:flex;gap:6px}
.btn-eye{width:40px;height:40px;flex-shrink:0;border:1px solid var(--wire2);background:transparent;color:var(--fog);font-size:.88rem;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s}
.btn-eye:hover{border-color:var(--silver);color:var(--snow);background:rgba(255,255,255,.04)}
.btn-buy{
  flex:1;height:40px;background:var(--crim);border:none;color:#fff;cursor:pointer;
  font-family:var(--fs);font-weight:500;font-size:.82rem;letter-spacing:.5px;
  display:flex;align-items:center;justify-content:center;gap:7px;
  box-shadow:0 2px 14px var(--crim-g);
  transition:background .2s;
}
.btn-buy:hover{background:var(--crim-d)}
.btn-gate{
  flex:1;height:40px;background:transparent;border:1px solid var(--wire2);
  color:var(--fog);text-decoration:none;font-family:var(--fs);font-weight:500;font-size:.8rem;letter-spacing:.5px;
  display:flex;align-items:center;justify-content:center;gap:7px;transition:all .2s;
}
.btn-gate:hover{border-color:var(--silver);color:var(--snow);background:rgba(255,255,255,.04)}

.pi{transition:opacity .25s var(--ease),transform .25s var(--ease)}
.pi.out{opacity:0;transform:translateY(8px) scale(.98);pointer-events:none;display:none}

/* ═══════════════════════════════════════════════
   MODAL — premium purchase flow
═══════════════════════════════════════════════ */
.modal-content{background:var(--ink4)!important;border:1px solid var(--wire2)!important;border-top:1px solid var(--crim)!important;border-radius:0!important;box-shadow:0 40px 80px rgba(0,0,0,.8)!important;overflow:hidden}
.modal-header{background:var(--ink5)!important;border-bottom:1px solid var(--wire)!important;padding:16px 22px!important;position:relative}
.modal-header::after{content:'';position:absolute;bottom:-1px;left:0;width:60px;height:1px;background:var(--crim)}
.modal-title{font-family:var(--fs)!important;font-weight:500!important;font-size:.9rem!important;letter-spacing:.5px!important;color:var(--snow)!important;display:flex;align-items:center;gap:8px}
.modal-title i{color:var(--crim)}
.btn-close{filter:invert(1)!important;opacity:.4!important}
.modal-body{padding:22px!important}
.modal-footer{background:var(--ink5)!important;border-top:1px solid var(--wire)!important;padding:14px 22px!important;gap:8px}

.m-img{width:100%;height:186px;object-fit:cover;border:1px solid var(--wire);margin-bottom:16px;display:block}
.m-pname{font-family:var(--fd);font-size:1.45rem;letter-spacing:1px;color:var(--snow);margin-bottom:4px}
.m-ptype{font-family:var(--fm);font-size:.58rem;letter-spacing:2px;color:var(--crim);text-transform:uppercase;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid var(--wire)}

.m-tbl{width:100%;border-collapse:collapse;margin-bottom:18px}
.m-tbl tr{border-bottom:1px solid var(--wire)}
.m-tbl tr:last-child{border-bottom:none}
.m-tbl td{padding:9px 0}
.mk{font-family:var(--fm);font-size:.57rem;letter-spacing:2px;color:var(--mist);text-transform:uppercase;width:36%;padding-right:12px}
.mv{color:var(--snow);font-weight:400;font-size:.84rem}
.mprice{font-family:var(--fd);font-size:1.4rem;color:var(--crim)}

.qlabel{font-family:var(--fm);font-size:.57rem;letter-spacing:2px;color:var(--mist);text-transform:uppercase;display:block;margin-bottom:9px}
.qrow{display:flex;gap:4px;margin-bottom:16px}
.qbtn{width:42px;height:42px;background:var(--ink5);border:1px solid var(--wire2);color:var(--snow);font-size:1.1rem;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;flex-shrink:0}
.qbtn:hover{border-color:var(--crim);color:var(--crim)}
.qinput{flex:1;height:42px;background:var(--ink5);border:1px solid var(--wire2);color:var(--snow);font-family:var(--fd);font-size:1.3rem;letter-spacing:2px;text-align:center;transition:border-color .2s}
.qinput:focus{border-color:var(--crim);outline:none}

.total-panel{background:var(--ink5);border:1px solid var(--wire);border-left:2px solid var(--crim);padding:14px 16px}
.trow{display:flex;justify-content:space-between;align-items:center;padding:5px 0;font-size:.82rem;color:var(--mist);border-bottom:1px solid rgba(255,255,255,.04)}
.trow .tv{color:var(--snow);font-weight:500}
.tgrand{display:flex;justify-content:space-between;align-items:center;padding-top:11px;margin-top:3px}
.tgl{font-family:var(--fm);font-size:.62rem;letter-spacing:2px;text-transform:uppercase;color:var(--fog)}
.tga{font-family:var(--fd);font-size:1.85rem;color:var(--crim);letter-spacing:1px}

.btn-confirm{flex:1;padding:11px 18px;background:var(--crim);border:none;color:#fff;cursor:pointer;font-family:var(--fs);font-weight:500;font-size:.86rem;letter-spacing:.5px;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 4px 18px var(--crim-g);transition:background .2s;clip-path:polygon(0 0,calc(100% - 8px) 0,100% 8px,100% 100%,8px 100%,0 calc(100% - 8px))}
.btn-confirm:hover{background:var(--crim-d)}
.btn-confirm:disabled{opacity:.5;cursor:not-allowed}
.btn-dismiss{padding:10px 18px;background:transparent;border:1px solid var(--wire2);color:var(--fog);cursor:pointer;font-family:var(--fs);font-weight:400;font-size:.82rem;display:flex;align-items:center;gap:7px;transition:all .2s}
.btn-dismiss:hover{border-color:var(--silver);color:var(--snow)}

/* ═══════════════════════════════════════════════
   FOOTER
═══════════════════════════════════════════════ */
.footer{
  background:var(--ink3);
  border-top:1px solid var(--wire);
  padding:64px 0 0;
  position:relative;overflow:hidden;
}
.footer::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,var(--crim) 0%,var(--gold) 30%,transparent 60%)}

.ft-logo{font-family:var(--fd);font-size:1.7rem;letter-spacing:3px;color:var(--snow);margin-bottom:5px}
.ft-logo em{color:var(--crim);font-style:normal}
.ft-sub{font-family:var(--fm);font-size:.54rem;letter-spacing:3px;color:var(--crim);text-transform:uppercase;margin-bottom:14px}
.ft-about{font-size:.83rem;font-weight:300;color:var(--mist);line-height:1.75;max-width:265px}

.ft-head{font-size:.78rem;font-weight:500;letter-spacing:.5px;color:var(--silver);margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--wire);position:relative}
.ft-head::after{content:'';position:absolute;bottom:-1px;left:0;width:16px;height:1px;background:var(--crim)}
.ft-links{list-style:none}
.ft-links li{margin-bottom:9px}
.ft-links a{color:var(--mist);text-decoration:none;font-size:.82rem;font-weight:300;display:flex;align-items:center;gap:8px;transition:all .2s}
.ft-links a i{font-size:.55rem;color:var(--crim);transition:transform .2s}
.ft-links a:hover{color:var(--snow);padding-left:4px}
.ft-links a:hover i{transform:translateX(3px)}

.ct-row{display:flex;align-items:flex-start;gap:12px;margin-bottom:13px}
.ct-ico{width:28px;height:28px;flex-shrink:0;border:1px solid var(--wire2);display:flex;align-items:center;justify-content:center;font-size:.78rem;color:var(--crim);transition:border-color .2s}
.ct-row:hover .ct-ico{border-color:var(--crim)}
.ct-txt{font-size:.81rem;font-weight:300;color:var(--mist);line-height:1.5}
.ct-txt strong{display:block;font-family:var(--fm);font-size:.54rem;letter-spacing:2px;text-transform:uppercase;color:var(--silver);margin-bottom:2px;font-weight:400}

.ft-bottom{border-top:1px solid var(--wire);padding:16px 0;margin-top:48px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
.ft-bottom p{color:var(--wire2);font-size:.78rem;font-weight:300;margin:0}
.ft-bottom a{color:var(--crim);text-decoration:none;font-weight:500}
.ft-badges{display:flex;gap:6px}
.fbadge{padding:3px 10px;border:1px solid var(--wire);font-family:var(--fm);font-size:.52rem;letter-spacing:1.5px;color:var(--mist);text-transform:uppercase;transition:all .2s;cursor:default}
.fbadge:hover{border-color:var(--crim);color:var(--crim)}

/* ═══════════════════════════════════════════════
   BACK TO TOP
═══════════════════════════════════════════════ */
#btt{
  position:fixed;bottom:24px;right:24px;z-index:999;
  width:42px;height:42px;background:var(--crim);color:#fff;border:none;cursor:pointer;
  font-size:.9rem;display:none;align-items:center;justify-content:center;
  box-shadow:0 4px 18px var(--crim-g);transition:all .2s;
  clip-path:polygon(0 0,calc(100% - 7px) 0,100% 7px,100% 100%,7px 100%,0 calc(100% - 7px));
}
#btt.show{display:flex}
#btt:hover{background:var(--crim-d);transform:translateY(-3px)}

/* ═══════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════ */
@media(max-width:991px){
  .nb{flex-wrap:wrap;height:auto;padding:10px 0}
  .brand{border-right:none;padding-right:0}
  .nb-r{border-left:none;padding:8px 0 4px}
  .hero-slash{width:100%;clip-path:none;opacity:.18}
  .hero-slash::after{display:none}
  .proof-row{grid-template-columns:1fr 1fr}
  .proof-cell{border-bottom:1px solid var(--wire)}
  .info-chip{display:none}
}
@media(max-width:767px){
  .hero-stats{flex-direction:column;gap:16px}
  .hs-item{border-right:none;padding-right:0;margin-right:0;border-bottom:1px solid var(--wire);padding-bottom:16px}
  .hs-item:last-child{border-bottom:none;padding-bottom:0}
  .proof-row{grid-template-columns:1fr}
  .proof-cell{border-right:none}
  .ft-bottom{flex-direction:column;text-align:center}
  .hero-title{font-size:clamp(3.5rem,12vw,6rem)}
}
</style>
</head>
<body>

<!-- PRELOADER -->
<div id="pl">
  <div class="pl-emblem"><i class="bi bi-gear-fill"></i></div>
  <div class="pl-logotype">AUTO<b>PARTS</b> PRO</div>
  <div class="pl-byline">Distributor Resmi Suku Cadang Otomotif</div>
  <div class="pl-bar"><div class="pl-bar-fill"></div></div>
</div>

<!-- TOP STRIPE -->
<div class="topbar-stripe"></div>

<!-- ════════════════ NAVBAR ════════════════ -->
<nav class="navbar" id="navbar">
  <div class="container">
    <div class="nb">
      <a class="brand" href="/">
        <div class="brand-mark"><i class="bi bi-gear-fill"></i></div>
        <div class="brand-copy">
          <span class="bn">AUTO<s>PARTS</s> PRO</span>
          <span class="bs">Suku Cadang Otomotif Terpercaya</span>
        </div>
      </a>

      <button class="nbtog ms-auto me-3 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#nm">
        <i class="bi bi-list"></i>
      </button>

      <div class="collapse navbar-collapse" id="nm">
        <ul class="nl">
          <li><a href="/" class="on">Beranda</a></li>
          <li><a href="#katalog">Katalog</a></li>
          <li><a href="#kontak">Kontak</a></li>
        </ul>
      </div>

      <div class="nb-r">
        @if(!Auth::check())
          <a class="nb-btn" href="/admin"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
          <a class="nb-cta" href="/register"><i class="bi bi-person-plus-fill"></i> Daftar</a>
        @else
          <div class="dropdown">
            <div class="userpill" data-bs-toggle="dropdown" aria-expanded="false">
              <div class="ua"><i class="bi bi-person-fill"></i></div>
              <span>{{ Auth::user()->email }}</span>
              <i class="bi bi-chevron-down" style="font-size:.55rem;margin-left:2px"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><h6 class="dropdown-header"><i class="bi bi-shield-check me-1"></i>{{ Auth::user()->role }}</h6></li>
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

<!-- ════════════════ HERO ════════════════ -->
<section class="hero">
  <div class="hero-slash"></div>
  <div class="hero-glow"></div>

  <div class="hero-main">
    <div class="container">
      <div class="row align-items-center g-5">

        <!-- LEFT -->
        <div class="col-lg-6">
          <div class="overline rv d1">
            <div class="ol-bar"></div>
            <span class="ol-txt">Indonesia's Trusted Auto Parts Store</span>
          </div>

          <h1 class="hero-title">
            <span class="ht-ghost rv d2">SUKU</span>
            <span class="ht-solid rv d3">CADANG</span>
            <span class="ht-red rv d4">ORIGINAL</span>
            <span class="ht-gold rv d5">PREMIUM</span>
          </h1>

          <p class="hero-body-copy rv d5">
            Distributor resmi spare part motor & mobil terlengkap. Garansi keaslian 100%, harga transparan, pengiriman kilat ke seluruh Indonesia.
          </p>

          <div class="hero-btns rv d6">
            <a href="#katalog" class="btn-primary">
              <i class="bi bi-grid-3x3-gap-fill"></i> Lihat Katalog
            </a>
            <a href="#kontak" class="btn-secondary">
              <i class="bi bi-headset"></i> Konsultasi Gratis
            </a>
          </div>

          <div class="hero-stats rv d7">
            <div class="hs-item">
              <div class="hs-n">5K<em>+</em></div>
              <div class="hs-l">Produk Tersedia</div>
            </div>
            <div class="hs-item">
              <div class="hs-n">10K<em>+</em></div>
              <div class="hs-l">Pelanggan Puas</div>
            </div>
            <div class="hs-item">
              <div class="hs-n">100<em>%</em></div>
              <div class="hs-l">Original Parts</div>
            </div>
          </div>
        </div>

        <!-- RIGHT — showroom panel -->
        <div class="col-lg-6 d-none d-lg-flex showroom">
          <div class="sr-frame rvr d3">

            <div class="info-chip chip-a">
              <span class="ic-icon"><i class="bi bi-patch-check-fill"></i></span>
              <div><span class="ic-t">Certified</span><span class="ic-v">OEM Original</span></div>
            </div>

            <div class="sr-card">
              <div class="sr-header">
                <span class="sr-header-label">AutoParts Pro — Showroom</span>
                <span class="sr-status"><span class="sr-dot"></span> Stok Tersedia</span>
              </div>

              <div class="sr-visual">
                <div class="gear-display">
                  <div class="gd-outer"></div>
                  <div class="gd-spin"></div>
                  <div class="gd-spin-rev"></div>
                  <div class="gd-face"><i class="bi bi-gear-wide-connected"></i></div>
                </div>
                <div class="sr-brand">AUTO PARTS PRO</div>
                <div class="sr-tagline">● ORIGINAL ● BERGARANSI ● TERPERCAYA ●</div>

                <table class="sr-specs">
                  <tr><td class="sk"><i class="bi bi-shield-fill-check"></i> Garansi</td><td class="sv">12 BULAN</td></tr>
                  <tr><td class="sk"><i class="bi bi-truck-front-fill"></i> Pengiriman</td><td class="sv">EXPRESS</td></tr>
                  <tr><td class="sk"><i class="bi bi-headset"></i> Support</td><td class="sv">24 / 7</td></tr>
                  <tr><td class="sk"><i class="bi bi-award-fill"></i> Status</td><td class="sv">DISTRIBUTOR RESMI</td></tr>
                </table>
              </div>
            </div>

            <div class="info-chip chip-b">
              <span class="ic-icon"><i class="bi bi-truck-front-fill"></i></span>
              <div><span class="ic-t">Pengiriman</span><span class="ic-v">Seluruh Indonesia</span></div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- ════════════════ TICKER ════════════════ -->
<div class="ticker">
  <div class="ticker-wrap">
    <span class="ti"><i class="bi bi-gear-fill"></i> Spare Part Original <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-bicycle"></i> Motor &amp; Mobil <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-patch-check-fill"></i> Garansi Resmi 12 Bulan <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-truck-front-fill"></i> Pengiriman Seluruh Indonesia <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-headset"></i> Konsultasi Mekanik 24/7 <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-tags-fill"></i> Harga Grosir Terbaik <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-award-fill"></i> Distributor Resmi <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-gear-fill"></i> Spare Part Original <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-bicycle"></i> Motor &amp; Mobil <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-patch-check-fill"></i> Garansi Resmi 12 Bulan <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-truck-front-fill"></i> Pengiriman Seluruh Indonesia <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-headset"></i> Konsultasi Mekanik 24/7 <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-tags-fill"></i> Harga Grosir Terbaik <span class="ts">◆</span></span>
    <span class="ti"><i class="bi bi-award-fill"></i> Distributor Resmi <span class="ts">◆</span></span>
  </div>
</div>

<!-- ════════════════ PROOF ════════════════ -->
<div class="proof">
  <div class="container-fluid">
    <div class="proof-row">
      <div class="proof-cell rv d1">
        <div class="proof-ico"><i class="bi bi-patch-check-fill"></i></div>
        <div class="ptxt"><div class="pt">100% Original</div><div class="ps">Sertifikat keaslian dari distributor resmi</div></div>
      </div>
      <div class="proof-cell rv d2">
        <div class="proof-ico"><i class="bi bi-shield-fill-check"></i></div>
        <div class="ptxt"><div class="pt">Garansi 12 Bulan</div><div class="ps">Jaminan garansi produk resmi pabrik</div></div>
      </div>
      <div class="proof-cell rv d3">
        <div class="proof-ico"><i class="bi bi-truck-front-fill"></i></div>
        <div class="ptxt"><div class="pt">Pengiriman Express</div><div class="ps">Ke seluruh Indonesia, tracking real-time</div></div>
      </div>
      <div class="proof-cell rv d4">
        <div class="proof-ico"><i class="bi bi-headset"></i></div>
        <div class="ptxt"><div class="pt">Konsultasi Gratis</div><div class="ps">Tim mekanik ahli siap membantu 24/7</div></div>
      </div>
    </div>
  </div>
</div>

<!-- ════════════════ CATALOG ════════════════ -->
<section class="catalog" id="katalog">
  <div class="container">

    <div class="row align-items-end mb-4">
      <div class="col">
        <div class="section-label rv"><div class="sl-line"></div><span class="sl-txt">Katalog Produk</span></div>
        <h2 class="section-h rv d1">SUKU CADANG <em>PILIHAN</em><br>TERBAIK KAMI</h2>
        <p class="section-sub rv d2">Pilih spare part berkualitas sesuai kebutuhan kendaraan Anda</p>
      </div>
      <div class="col-auto d-none d-md-block">
        <div class="cat-count rv">{{ count($produk) }}<span>produk tersedia</span></div>
      </div>
    </div>

    <div class="filters rv d1">
      <button class="ftab on" data-filter="all"><i class="bi bi-grid-3x3-gap-fill"></i> Semua Produk</button>
    </div>

    <div class="row g-4" id="prodGrid">
      @foreach($produk as $p)
        @php
          $cat     = strtolower($p->nama);
          $stokPct = min(100,($p->stok/max($p->stok,50))*100);
        @endphp
        <div class="col-xl-4 col-md-6 pi rv" data-cat="{{ $cat }}">
          <div class="pcard">
            <div class="pci">
              <span class="pcat {{ $cat=='motor'?'cm':($cat=='mobil'?'cmb':'co') }}">
                @if($cat=='motor')<i class="bi bi-bicycle"></i> Motor
                @elseif($cat=='mobil')<i class="bi bi-car-front-fill"></i> Mobil
                @else<i class="bi bi-tools"></i> {{ ucfirst($p->nama) }}
                @endif
              </span>
              <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->tipe }}" loading="lazy">
              <div class="pqv">
                <a href="{{ asset('storage/'.$p->image) }}" class="btn-qv glightbox" data-gallery="produk">
                  <i class="bi bi-zoom-in"></i> Lihat Foto
                </a>
              </div>
              <div class="psb"><div class="psf" style="width:{{ $stokPct }}%"></div></div>
            </div>
            <div class="pcb">
              <div class="pc-brand">{{ $p->jenis }}</div>
              <h4 class="pc-name">{{ strtoupper($p->tipe) }}</h4>
              <p class="pc-desc">Spare part original berkualitas tinggi untuk performa optimal kendaraan Anda. Garansi resmi pabrik 12 bulan.</p>
              <div class="pc-meta">
                <div class="pc-price"><small>Rp</small>{{ number_format($p->harga,0,',','.') }}</div>
                <div class="pc-stok {{ $p->stok<=5?'slow':'sok' }}">
                  <i class="bi bi-{{ $p->stok<=5?'exclamation-triangle':'box-seam' }}-fill"></i>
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
                  <a href="/admin" class="btn-gate"><i class="bi bi-box-arrow-in-right"></i> Masuk untuk Beli</a>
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
                <h5 class="modal-title"><i class="bi bi-bag-check-fill"></i> Form Pembelian</h5>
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
                      <tr><td class="mk">Harga</td><td class="mv"><span class="mprice">Rp {{ number_format($p->harga,0,',','.') }}</span></td></tr>
                    </table>
                  </div>
                  <div class="col-md-7">
                    <div class="m-pname">{{ $p->tipe }}</div>
                    <div class="m-ptype">{{ $p->jenis }} — {{ $p->nama }}</div>
                    <form action="/pembelian/storeinput" method="post" id="pf{{ $p->id }}">
                      @csrf
                      <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                      <input type="hidden" name="harga" value="{{ $p->harga }}">
                      <label class="qlabel">Jumlah Pembelian</label>
                      <div class="qrow">
                        <button type="button" class="qbtn" onclick="decQ('{{ $p->id }}')"><i class="bi bi-dash-lg"></i></button>
                        <input type="number" name="banyak" id="q{{ $p->id }}" class="qinput" value="1" min="1" max="{{ $p->stok }}" required onchange="rc('{{ $p->id }}',{{ $p->harga }},{{ $p->stok }})">
                        <button type="button" class="qbtn" onclick="incQ('{{ $p->id }}',{{ $p->stok }})"><i class="bi bi-plus-lg"></i></button>
                      </div>
                      <div class="total-panel">
                        <div class="trow"><span>Harga Satuan</span><span class="tv">Rp {{ number_format($p->harga,0,',','.') }}</span></div>
                        <div class="trow"><span>Jumlah</span><span class="tv" id="dq{{ $p->id }}">1 Unit</span></div>
                        <div class="tgrand">
                          <span class="tgl"><i class="bi bi-receipt me-2"></i>Total Bayar</span>
                          <span class="tga" id="dt{{ $p->id }}">Rp {{ number_format($p->harga,0,',','.') }}</span>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-dismiss" data-bs-dismiss="modal"><i class="bi bi-x"></i> Batal</button>
                <button type="submit" form="pf{{ $p->id }}" class="btn-confirm" id="sb{{ $p->id }}"><i class="bi bi-check-circle-fill"></i> Konfirmasi Beli</button>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    @if($produk->isEmpty())
      <div style="text-align:center;padding:80px 20px">
        <i class="bi bi-inbox" style="font-size:2.6rem;color:var(--wire2);display:block;margin-bottom:14px"></i>
        <p style="font-family:var(--fm);font-size:.62rem;letter-spacing:3px;text-transform:uppercase;color:var(--mist)">Belum ada produk tersedia</p>
      </div>
    @endif
  </div>
</section>

<!-- ════════════════ FOOTER ════════════════ -->
<footer class="footer" id="kontak">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4 rv">
        <div class="ft-logo"><i class="bi bi-gear-fill"></i> AUTO<em>PARTS</em> PRO</div>
        <div class="ft-sub">◆ Toko Suku Cadang Otomotif Indonesia ◆</div>
        <p class="ft-about">Distributor resmi suku cadang motor dan mobil terpercaya. Produk original bergaransi, harga transparan, layanan profesional untuk semua merek kendaraan.</p>
      </div>
      <div class="col-6 col-lg-2 rv d2">
        <div class="ft-head">Navigasi</div>
        <ul class="ft-links">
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
      <div class="col-6 col-lg-2 rv d3">
        <div class="ft-head">Layanan</div>
        <ul class="ft-links">
          <li><a href="#"><i class="bi bi-chevron-right"></i> Spare Part Motor</a></li>
          <li><a href="#"><i class="bi bi-chevron-right"></i> Spare Part Mobil</a></li>
          <li><a href="#"><i class="bi bi-chevron-right"></i> Konsultasi Mekanik</a></li>
          <li><a href="#"><i class="bi bi-chevron-right"></i> Garansi Produk</a></li>
        </ul>
      </div>
      <div class="col-lg-4 rv d4">
        <div class="ft-head">Kontak</div>
        <div class="ct-row"><div class="ct-ico"><i class="bi bi-geo-alt-fill"></i></div><div class="ct-txt"><strong>Alamat</strong> Jakarta, Indonesia</div></div>
        <div class="ct-row"><div class="ct-ico"><i class="bi bi-telephone-fill"></i></div><div class="ct-txt"><strong>Telepon / WA</strong> +62 812-3456-7890</div></div>
        <div class="ct-row"><div class="ct-ico"><i class="bi bi-envelope-fill"></i></div><div class="ct-txt"><strong>Email</strong> info@autopartspro.com</div></div>
        <div class="ct-row"><div class="ct-ico"><i class="bi bi-clock-fill"></i></div><div class="ct-txt"><strong>Jam Operasional</strong> Senin–Sabtu: 08.00 – 21.00 WIB</div></div>
      </div>
    </div>
    <div class="ft-bottom">
      <p>&copy; 2026 <strong>AutoParts Pro</strong>. All Rights Reserved. Designed by <a href="https://rpl-tamsis2jakarta.webnode.page/" target="_blank">RPL TAMSIS 2 JAKARTA</a></p>
      <div class="ft-badges">
        <span class="fbadge">OEM Certified</span>
        <span class="fbadge">Secure Checkout</span>
        <span class="fbadge">Original Parts</span>
      </div>
    </div>
  </div>
</footer>

<button id="btt" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
/* PRELOADER */
window.addEventListener('load',()=>{
  setTimeout(()=>{
    const pl=document.getElementById('pl');
    pl.classList.add('out');
    setTimeout(()=>{
      pl.style.display='none';
      document.querySelectorAll('.hero .rv,.hero .rvr').forEach(el=>el.classList.add('go'));
    },720);
  },1700);
});

/* LIGHTBOX */
GLightbox({selector:'.glightbox',touchNavigation:true});

/* NAVBAR */
const navbar=document.getElementById('navbar');
const btt=document.getElementById('btt');
window.addEventListener('scroll',()=>{
  navbar.classList.toggle('pinned',window.scrollY>60);
  btt.classList.toggle('show',window.scrollY>400);
},{passive:true});
btt.addEventListener('click',()=>window.scrollTo({top:0,behavior:'smooth'}));

/* SCROLL REVEAL */
const obs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('go');obs.unobserve(e.target)}});
},{threshold:.1});
document.querySelectorAll('.rv,.rvr').forEach(el=>{
  if(!el.closest('.hero')) obs.observe(el);
});

/* FILTER */
document.querySelectorAll('.ftab').forEach(btn=>{
  btn.addEventListener('click',function(){
    document.querySelectorAll('.ftab').forEach(b=>b.classList.remove('on'));
    this.classList.add('on');
    const f=this.dataset.filter;
    document.querySelectorAll('.pi').forEach(item=>{
      const show=f==='all'||item.dataset.cat===f;
      if(show){item.classList.remove('out');item.style.display=''}
      else{item.classList.add('out');setTimeout(()=>{if(item.classList.contains('out'))item.style.display='none'},260)}
    });
  });
});

/* QTY */
const getH=id=>+document.querySelector(`#pf${id} input[name="harga"]`).value;
function incQ(id,max){const i=document.getElementById('q'+id);if(+i.value<max){i.value=+i.value+1;rc(id,getH(id),max)}}
function decQ(id){const i=document.getElementById('q'+id);if(+i.value>1){i.value=+i.value-1;rc(id,getH(id),+i.getAttribute('max'))}}
function rc(id,h,max){
  const i=document.getElementById('q'+id);
  let q=parseInt(i.value);
  if(!q||q<1){q=1;i.value=1}if(q>max){q=max;i.value=max}
  document.getElementById('dq'+id).textContent=q+' Unit';
  document.getElementById('dt'+id).textContent='Rp '+(h*q).toLocaleString('id-ID');
}

/* MODAL OPEN */
document.querySelectorAll('.modal').forEach(m=>{
  m.addEventListener('shown.bs.modal',function(){
    const id=this.id.replace('m','');
    const f=document.getElementById('pf'+id);
    if(!f)return;
    rc(id,+f.querySelector('input[name="harga"]').value,+f.querySelector('input[name="banyak"]').getAttribute('max'));
  });
});

/* FORM SUBMIT */
document.querySelectorAll('[id^="pf"]').forEach(form=>{
  form.addEventListener('submit',function(e){
    const inp=document.getElementById('q'+this.id.replace('pf',''));
    const q=parseInt(inp.value),mx=+inp.getAttribute('max');
    if(!q||q<1){e.preventDefault();alert('⚠ Jumlah pembelian minimal 1 unit!');return}
    if(q>mx){e.preventDefault();alert(`⚠ Stok tersedia hanya ${mx} unit!`);return}
    const id=this.id.replace('pf','');
    const btn=document.getElementById('sb'+id);
    btn.innerHTML='<i class="bi bi-hourglass-split"></i> Memproses...';btn.disabled=true;
  });
});

/* SMOOTH SCROLL */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',e=>{
    const t=document.querySelector(a.getAttribute('href'));
    if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth',block:'start'});
      const c=document.getElementById('nm');
      if(c?.classList.contains('show'))bootstrap.Collapse.getInstance(c)?.hide();}
  });
});
</script>
</body>
</html>
