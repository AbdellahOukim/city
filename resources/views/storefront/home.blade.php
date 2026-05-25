<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>City Auto Tech — Huiles et Produits de Maintenance Premium</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('preloader.css') }}" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="{{ asset('preloader.js') }}" defer></script>
<style>
  :root{
    --ink:#0a0a0a;
    --ink-2:#141414;
    --ink-3:#1c1c1c;
    --line:#262626;
    --line-2:#333;
    --paper:#f4f1ea;
    --paper-2:#e9e5dc;
    --mute:#8a8a8a;
    --mute-2:#b8b8b8;
    --yellow:#ffd60a;
    --yellow-2:#ffc300;
    --yellow-soft:#fff3a8;
    --red:#ff3b30;
    --shadow-1: 0 8px 30px rgba(0,0,0,.35);
  }
  *{box-sizing:border-box}
  html,body{margin:0;padding:0}
  html{scroll-behavior:auto}
  body{
    font-family:'Inter',Helvetica,Arial,sans-serif;
    background:var(--ink);
    color:#fff;
    -webkit-font-smoothing:antialiased;
    overflow-x:hidden;
  }
  a{color:inherit;text-decoration:none}
  img{display:block;max-width:100%}
  .mono{font-family:'JetBrains Mono',ui-monospace,monospace;letter-spacing:.02em}
  .display{font-family:'Archivo Black',Inter,sans-serif;letter-spacing:-.02em;line-height:.9}
  button{font-family:inherit;cursor:pointer;border:none;background:none;color:inherit}

  /* ============ NAV ============ */
  .nav{
    position:fixed;top:0;left:0;right:0;z-index:100;
    display:flex;align-items:center;justify-content:space-between;
    padding:18px 36px;
    transition:background .4s ease, border-color .4s ease, backdrop-filter .4s;
    border-bottom:1px solid transparent;
  }
  .nav.scrolled{
    background:rgba(10,10,10,.78);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
    border-bottom:1px solid var(--line);
  }
  .logo{display:flex;align-items:center;gap:10px;font-weight:800;letter-spacing:-.01em;font-size:18px}
  .logo-mark{
    width:34px;height:34px;border-radius:8px;
    background:var(--yellow);
    display:grid;place-items:center;
    color:#0a0a0a;font-family:'Archivo Black';font-size:18px;
    box-shadow:0 0 0 1px rgba(255,255,255,.06), inset 0 -3px 0 rgba(0,0,0,.18);
  }
  .nav-links{display:flex;gap:34px;align-items:center;font-size:14px;color:var(--mute-2)}
  .nav-links a{position:relative;padding:6px 0}
  .nav-links a:hover{color:#fff}
  .nav-links a.active{color:#fff}
  .nav-links a.active::after{
    content:"";position:absolute;left:0;right:0;bottom:-2px;height:2px;background:var(--yellow);
  }
  .nav-cta{display:flex;align-items:center;gap:12px}
  .icon-btn{
    width:38px;height:38px;border-radius:10px;border:1px solid var(--line);
    display:grid;place-items:center;color:#fff;background:transparent;
    transition:background .2s, border-color .2s;
  }
  .icon-btn:hover{background:var(--ink-3);border-color:var(--line-2)}
  .icon-btn .dot{position:absolute;width:7px;height:7px;border-radius:50%;background:var(--yellow);transform:translate(10px,-10px)}
  .btn-y{
    background:var(--yellow);color:#0a0a0a;font-weight:700;
    padding:11px 18px;border-radius:10px;font-size:13px;
    display:inline-flex;align-items:center;gap:8px;
    transition:transform .15s ease, box-shadow .2s;
    box-shadow:0 6px 20px rgba(255,214,10,.18);
  }
  .btn-y:hover{transform:translateY(-1px);box-shadow:0 10px 26px rgba(255,214,10,.28)}
  .btn-ghost{
    color:#fff;border:1px solid var(--line-2);background:transparent;
    padding:11px 18px;border-radius:10px;font-size:13px;font-weight:600;
    display:inline-flex;align-items:center;gap:8px;
    transition:background .2s, border-color .2s;
  }
  .btn-ghost:hover{background:#fff;color:#0a0a0a;border-color:#fff}
  .mobile-menu{display:none}

  @media (max-width:900px){
    .nav{padding:14px 18px}
    .nav-links{display:none}
    .nav-cta .btn-y{display:none}
    .mobile-menu{display:grid}
  }

  /* ============ HERO ============ */
  .hero{
    position:relative;
    min-height:100vh;
    padding:110px 36px 60px;
    display:flex;align-items:center;
    overflow:hidden;
    background:
      radial-gradient(800px 600px at 70% 30%, rgba(255,214,10,.10), transparent 60%),
      radial-gradient(1000px 800px at 20% 80%, rgba(255,214,10,.05), transparent 50%),
      #0a0a0a;
  }
  .hero::before{
    content:"";position:absolute;inset:0;
    background-image:
      linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),
      linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
    background-size:60px 60px;
    mask:radial-gradient(circle at 50% 50%, #000 30%, transparent 80%);
    -webkit-mask:radial-gradient(circle at 50% 50%, #000 30%, transparent 80%);
    pointer-events:none;
  }
  .hero-grid{
    position:relative;z-index:2;
    max-width:1480px;margin:0 auto;width:100%;
    display:grid;grid-template-columns:1.05fr .95fr;gap:40px;align-items:center;
  }
  .hero-eyebrow{
    display:inline-flex;align-items:center;gap:10px;
    padding:7px 12px;border:1px solid var(--line-2);border-radius:999px;
    font-size:12px;color:var(--mute-2);
    font-family:'JetBrains Mono',monospace;
  }
  .hero-eyebrow .pulse{
    width:7px;height:7px;border-radius:50%;background:var(--yellow);
    box-shadow:0 0 0 0 rgba(255,214,10,.8);
    animation:pulse 1.6s infinite;
  }
  @keyframes pulse{
    0%{box-shadow:0 0 0 0 rgba(255,214,10,.6)}
    70%{box-shadow:0 0 0 10px rgba(255,214,10,0)}
    100%{box-shadow:0 0 0 0 rgba(255,214,10,0)}
  }
  .hero-title{
    font-family:'Archivo Black',sans-serif;
    font-size:clamp(48px, 8vw, 132px);
    line-height:.88;letter-spacing:-.025em;
    margin:22px 0 18px;
    text-transform:uppercase;
  }
  .hero-title .y{color:var(--yellow)}
  .hero-title .stroke{
    -webkit-text-stroke:1.5px #fff;
    color:transparent;
  }
  .hero-sub{
    color:var(--mute-2);font-size:17px;line-height:1.55;
    max-width:520px;margin-bottom:32px;
  }
  .hero-ctas{display:flex;gap:14px;align-items:center;flex-wrap:wrap}
  .hero-meta{
    display:flex;gap:34px;margin-top:46px;flex-wrap:wrap;
  }
  .hero-meta .m{display:flex;flex-direction:column;gap:2px}
  .hero-meta .num{font-family:'Archivo Black';font-size:32px;color:#fff}
  .hero-meta .num .y{color:var(--yellow)}
  .hero-meta .lbl{font-size:11px;text-transform:uppercase;letter-spacing:.16em;color:var(--mute)}

  /* hero stage (right side) */
  .hero-stage{
    position:relative;height:min(78vh,640px);
    display:flex;align-items:center;justify-content:center;
  }
  .hero-circle{
    position:absolute;inset:0;margin:auto;
    width:min(100%,560px);aspect-ratio:1;border-radius:50%;
    background:radial-gradient(circle at 50% 45%, rgba(255,214,10,.28), rgba(255,214,10,.06) 45%, transparent 70%);
    filter:blur(2px);
  }
  .hero-ring{
    position:absolute;inset:0;margin:auto;
    width:min(100%,580px);aspect-ratio:1;border-radius:50%;
    border:1px dashed rgba(255,214,10,.35);
    animation:spin 60s linear infinite;
  }
  .hero-ring.inner{width:min(80%,460px);border-color:rgba(255,255,255,.08);animation-duration:90s;animation-direction:reverse}
  @keyframes spin{to{transform:rotate(360deg)}}
  .hero-tag{
    position:absolute;
    font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--mute-2);
    border:1px solid var(--line-2);padding:6px 10px;border-radius:6px;
    background:rgba(10,10,10,.7);backdrop-filter:blur(6px);
    display:flex;align-items:center;gap:8px;white-space:nowrap;
  }
  .hero-tag::before{content:"";width:6px;height:6px;border-radius:50%;background:var(--yellow)}
  .tag-1{top:18%;left:-4%}
  .tag-2{top:8%;right:-2%}
  .tag-3{bottom:24%;right:-6%}
  .tag-4{bottom:8%;left:6%}

  /* legacy .hero-product removed — replaced by .hero-product-stack */

  /* ----- ORBIT of 3 mini products ----- */
  .hero-orbit{
    position:absolute;inset:0;margin:auto;
    width:min(100%,580px);aspect-ratio:1;
    pointer-events:none;
    transform-origin:50% 50%;
    will-change:transform;
  }
  .orbit-item{
    position:absolute;left:50%;top:50%;
    width:96px;height:auto;
    /* place at -50% so the center of the image sits on the orbit circle */
    transform:translate(-50%,-50%) rotate(var(--a)) translateY(calc(-1 * var(--r))) rotate(calc(-1 * var(--a)));
    filter:drop-shadow(0 16px 30px rgba(0,0,0,.55)) drop-shadow(0 0 22px rgba(255,214,10,.18));
    transition:transform .35s ease;
    will-change:transform;
  }
  .orbit-item img{width:100%;height:auto;display:block}
  .orbit-item .ring-dot{
    position:absolute;top:-8px;left:50%;transform:translateX(-50%);
    width:8px;height:8px;border-radius:50%;background:var(--yellow);
    box-shadow:0 0 0 4px rgba(255,214,10,.18);
  }
  @media (max-width:1024px){
    .orbit-item{width:72px}
  }
  .hero-floor{
    position:absolute;bottom:8%;left:50%;transform:translateX(-50%);
    width:60%;height:40px;border-radius:50%;
    background:radial-gradient(ellipse, rgba(0,0,0,.7), transparent 70%);
    filter:blur(8px);
  }

  .scroll-cue{
    position:absolute;left:36px;bottom:28px;z-index:4;
    display:flex;align-items:center;gap:12px;
    font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--mute-2);
    text-transform:uppercase;letter-spacing:.18em;
  }
  .scroll-cue .line{
    width:42px;height:1px;background:var(--mute);position:relative;overflow:hidden;
  }
  .scroll-cue .line::after{
    content:"";position:absolute;inset:0;background:var(--yellow);
    animation:scrollDash 1.8s ease-in-out infinite;
  }
  @keyframes scrollDash{
    0%{transform:translateX(-100%)}100%{transform:translateX(100%)}
  }

  @media (max-width:1024px){
    .hero-grid{grid-template-columns:1fr;gap:0}
    .hero-stage{height:60vh;order:-1;margin-bottom:-20px}
    .hero{padding:120px 18px 80px}
    .scroll-cue{left:18px}
  }

  /* ============ FLYING PRODUCT (hero → grid transition) ============ */
  .flying-product{
    position:fixed;
    top:0;left:0;
    z-index:50;
    pointer-events:none;
    will-change:transform,opacity;
    filter:drop-shadow(0 40px 80px rgba(0,0,0,.7)) drop-shadow(0 0 60px rgba(255,214,10,.18));
  }

  /* ============ PRODUCTS ============ */
  .products{
    position:relative;
    background:var(--paper);
    color:#0a0a0a;
    padding:120px 36px 140px;
    border-radius:40px 40px 0 0;
    margin-top:-40px;
    z-index:5;
  }
  .products::before{
    content:"";position:absolute;left:0;right:0;top:0;height:40px;
    background:var(--paper);
    border-radius:40px 40px 0 0;
  }
  .section-head{
    max-width:1480px;margin:0 auto 60px;
    display:flex;align-items:flex-end;justify-content:space-between;gap:40px;flex-wrap:wrap;
  }
  .section-eyebrow{
    font-family:'JetBrains Mono',monospace;font-size:12px;
    color:#0a0a0a;text-transform:uppercase;letter-spacing:.16em;
    display:inline-flex;align-items:center;gap:10px;
  }
  .section-eyebrow::before{content:"";width:24px;height:1px;background:#0a0a0a}
  .section-title{
    font-family:'Archivo Black',sans-serif;
    font-size:clamp(36px,5vw,72px);line-height:.92;letter-spacing:-.02em;
    margin:14px 0 0;color:#0a0a0a;text-transform:uppercase;
  }
  .section-title .y{color:#0a0a0a;background:var(--yellow);padding:0 8px;border-radius:6px}
  .section-desc{
    color:#3a3a3a;max-width:380px;font-size:15px;line-height:1.55;
  }

  .toolbar{
    max-width:1480px;margin:0 auto 40px;
    display:flex;align-items:center;gap:18px;flex-wrap:wrap;
    justify-content:space-between;
  }
  .chips{display:flex;gap:8px;flex-wrap:wrap}
  .chip{
    padding:9px 16px;border-radius:999px;font-size:13px;font-weight:600;
    border:1px solid rgba(0,0,0,.14);background:transparent;color:#0a0a0a;
    transition:all .15s;
  }
  .chip:hover{border-color:#0a0a0a}
  .chip.active{background:#0a0a0a;color:var(--yellow);border-color:#0a0a0a}
  .search{
    display:flex;align-items:center;gap:10px;
    padding:10px 16px;border:1px solid rgba(0,0,0,.14);border-radius:999px;
    background:rgba(255,255,255,.6);min-width:280px;
    transition:border-color .2s, background .2s;
  }
  .search:focus-within{border-color:#0a0a0a;background:#fff}
  .search input{
    border:none;outline:none;background:transparent;
    font-family:inherit;font-size:14px;color:#0a0a0a;flex:1;
  }
  .search input::placeholder{color:#888}
  .search kbd{
    font-family:'JetBrains Mono',monospace;font-size:11px;
    background:rgba(0,0,0,.06);padding:2px 6px;border-radius:4px;color:#555;
  }

  .grid{
    max-width:1480px;margin:0 auto;
    display:grid;grid-template-columns:repeat(4,1fr);gap:24px;
  }
  @media (max-width:1200px){.grid{grid-template-columns:repeat(3,1fr)}}
  @media (max-width:820px){.grid{grid-template-columns:repeat(2,1fr);gap:14px}}
  @media (max-width:500px){.grid{grid-template-columns:repeat(2,1fr)}}

  .card{
    position:relative;background:#fff;border-radius:20px;
    padding:18px;display:flex;flex-direction:column;gap:14px;
    border:1px solid rgba(0,0,0,.06);
    transition:transform .25s ease, box-shadow .25s ease, border-color .25s;
    overflow:hidden;cursor:pointer;
    opacity:0; /* animated in */
    transform:translateY(40px);
  }
  .card.in-view{opacity:1;transform:translateY(0)}
  .card:hover{
    transform:translateY(-6px);
    box-shadow:0 24px 50px rgba(0,0,0,.12);
    border-color:rgba(0,0,0,.12);
  }
  .card::after{
    content:"";position:absolute;inset:0;border-radius:20px;
    background:linear-gradient(135deg, var(--yellow) 0%, transparent 35%);
    opacity:0;transition:opacity .3s;pointer-events:none;mix-blend-mode:multiply;
  }
  .card:hover::after{opacity:.18}

  .card-media{
    position:relative;border-radius:14px;
    aspect-ratio:1;
    background:linear-gradient(180deg,#f4f1ea 0%,#e8e3d8 100%);
    display:grid;place-items:center;overflow:hidden;
  }
  .card-media::before{
    content:"";position:absolute;left:0;right:0;bottom:0;height:50%;
    background:radial-gradient(ellipse at 50% 100%, rgba(0,0,0,.15), transparent 70%);
  }
  .card-media img{
    position:relative;z-index:2;width:78%;height:auto;
    transition:transform .5s cubic-bezier(.2,.8,.2,1);
    filter:drop-shadow(0 10px 22px rgba(0,0,0,.3));
  }
  .card:hover .card-media img{transform:scale(1.06) rotate(-1deg)}
  .badge{
    position:absolute;top:12px;left:12px;
    background:#0a0a0a;color:var(--yellow);
    padding:4px 10px;border-radius:6px;
    font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.05em;
    z-index:3;
  }
  .badge.new{background:var(--yellow);color:#0a0a0a}
  .fav{
    position:absolute;top:12px;right:12px;z-index:3;
    width:32px;height:32px;border-radius:50%;
    background:rgba(255,255,255,.85);backdrop-filter:blur(6px);
    display:grid;place-items:center;border:1px solid rgba(0,0,0,.05);
    transition:transform .15s, background .2s;
  }
  .fav:hover{background:#fff;transform:scale(1.06)}
  .fav.on svg{fill:var(--red);stroke:var(--red)}
  .card-meta{
    display:flex;justify-content:space-between;align-items:center;font-size:11px;
    color:#666;font-family:'JetBrains Mono',monospace;text-transform:uppercase;letter-spacing:.06em;
  }
  .card-title{
    font-family:'Archivo Black',sans-serif;font-size:17px;color:#0a0a0a;
    line-height:1.1;letter-spacing:-.01em;text-transform:uppercase;
  }
  .card-spec{font-size:13px;color:#5a5a5a;line-height:1.45;margin-top:-4px}
  .card-foot{display:flex;align-items:center;justify-content:space-between;margin-top:auto}
  .price{display:flex;align-items:baseline;gap:6px}
  .price .amt{font-family:'Archivo Black';font-size:22px;color:#0a0a0a}
  .price .old{font-size:13px;color:#999;text-decoration:line-through}
  .add{
    width:36px;height:36px;border-radius:10px;background:#0a0a0a;color:var(--yellow);
    display:grid;place-items:center;transition:transform .15s, background .2s;
  }
  .add:hover{transform:scale(1.07);background:var(--yellow);color:#0a0a0a}
  .stars{display:inline-flex;gap:2px;color:var(--yellow-2)}
  .stars svg{width:12px;height:12px}

  /* ============ SERVICES ============ */
  .services{
    background:#0a0a0a;color:#fff;
    padding:140px 36px;position:relative;overflow:hidden;
  }
  .services::before{
    content:"";position:absolute;inset:0;
    background:
      radial-gradient(600px 400px at 80% 20%, rgba(255,214,10,.06), transparent 60%),
      radial-gradient(800px 600px at 10% 90%, rgba(255,214,10,.04), transparent 60%);
  }
  .services .section-eyebrow{color:var(--yellow)}
  .services .section-eyebrow::before{background:var(--yellow)}
  .services .section-title{color:#fff}
  .services .section-title .y{color:#0a0a0a}
  .services .section-desc{color:var(--mute-2)}
  .svc-grid{
    max-width:1480px;margin:0 auto;
    display:grid;grid-template-columns:repeat(4,1fr);gap:20px;position:relative;
  }
  @media (max-width:1100px){.svc-grid{grid-template-columns:repeat(2,1fr)}}
  @media (max-width:600px){.svc-grid{grid-template-columns:1fr}}
  .svc{
    background:linear-gradient(180deg, var(--ink-2) 0%, var(--ink) 100%);
    border:1px solid var(--line);
    border-radius:18px;padding:28px 26px;
    display:flex;flex-direction:column;gap:14px;
    position:relative;overflow:hidden;
    transition:border-color .3s, transform .3s;
  }
  .svc:hover{border-color:var(--yellow);transform:translateY(-4px)}
  .svc::before{
    content:"";position:absolute;top:0;left:0;width:100%;height:3px;
    background:var(--yellow);transform:scaleX(0);transform-origin:left;
    transition:transform .35s ease;
  }
  .svc:hover::before{transform:scaleX(1)}
  .svc-num{
    font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--mute);
    display:flex;align-items:center;justify-content:space-between;
  }
  .svc-icon{
    width:56px;height:56px;border-radius:14px;background:rgba(255,214,10,.08);
    border:1px solid rgba(255,214,10,.25);
    display:grid;place-items:center;color:var(--yellow);
  }
  .svc-title{font-family:'Archivo Black';font-size:22px;text-transform:uppercase;letter-spacing:-.01em;line-height:1}
  .svc-desc{color:var(--mute-2);font-size:14px;line-height:1.5}
  .svc-link{
    margin-top:6px;display:inline-flex;align-items:center;gap:8px;
    font-size:13px;font-weight:600;color:var(--yellow);
  }
  .svc-link svg{transition:transform .2s}
  .svc:hover .svc-link svg{transform:translateX(4px)}

  /* ============ ABOUT ============ */
  .about{
    background:var(--paper);color:#0a0a0a;
    padding:140px 36px;position:relative;overflow:hidden;
  }
  .about-grid{
    max-width:1480px;margin:0 auto;
    display:grid;grid-template-columns:1.05fr 1fr;gap:80px;align-items:center;
  }
  @media (max-width:1024px){.about-grid{grid-template-columns:1fr;gap:50px}}
  .about-vis{
    position:relative;aspect-ratio:1;border-radius:24px;
    background:linear-gradient(135deg,#1a1a1a 0%, #0a0a0a 100%);
    overflow:hidden;border:1px solid rgba(0,0,0,.1);
  }
  .about-vis::before{
    content:"";position:absolute;inset:0;
    background:radial-gradient(circle at 30% 30%, rgba(255,214,10,.25), transparent 50%);
  }
  .about-vis::after{
    content:"";position:absolute;inset:0;
    background-image:
      linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px),
      linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px);
    background-size:40px 40px;
  }
  .about-vis img{
    position:absolute;width:55%;left:50%;top:50%;transform:translate(-50%,-50%);
    filter:drop-shadow(0 30px 60px rgba(0,0,0,.5)) drop-shadow(0 0 50px rgba(255,214,10,.2));
  }
  .about-stat{
    position:absolute;background:rgba(255,255,255,.95);backdrop-filter:blur(10px);
    border-radius:14px;padding:14px 18px;
    box-shadow:0 20px 40px rgba(0,0,0,.25);color:#0a0a0a;
  }
  .about-stat .v{font-family:'Archivo Black';font-size:28px;line-height:1}
  .about-stat .l{font-size:11px;color:#666;text-transform:uppercase;letter-spacing:.1em;margin-top:4px}
  .stat-tl{top:24px;left:24px}
  .stat-br{bottom:24px;right:24px}
  .about-content h2{
    font-family:'Archivo Black';
    font-size:clamp(36px,4.5vw,60px);line-height:.95;letter-spacing:-.02em;
    margin:14px 0 24px;text-transform:uppercase;
  }
  .about-content p{font-size:16px;line-height:1.65;color:#3a3a3a;max-width:520px}
  .about-features{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:34px}
  .feat{display:flex;align-items:flex-start;gap:12px}
  .feat .ic{
    width:36px;height:36px;border-radius:10px;background:#0a0a0a;color:var(--yellow);
    display:grid;place-items:center;flex-shrink:0;
  }
  .feat .t{font-weight:700;font-size:14px;line-height:1.2}
  .feat .d{font-size:13px;color:#555;line-height:1.45;margin-top:3px}

  /* ============ CONTACT ============ */
  .contact{
    background:#0a0a0a;color:#fff;padding:140px 36px 100px;position:relative;overflow:hidden;
  }
  .contact::before{
    content:"";position:absolute;top:0;right:0;width:50%;height:60%;
    background:radial-gradient(circle at 80% 30%, rgba(255,214,10,.10), transparent 60%);
    pointer-events:none;
  }
  .contact-grid{
    max-width:1480px;margin:0 auto;
    display:grid;grid-template-columns:1fr 1.1fr;gap:60px;position:relative;
  }
  @media (max-width:1024px){.contact-grid{grid-template-columns:1fr}}
  .contact-left .section-title{color:#fff;margin-bottom:24px}
  .contact-left p{color:var(--mute-2);font-size:16px;line-height:1.6;max-width:440px}
  .info-list{margin-top:36px;display:flex;flex-direction:column;gap:18px}
  .info{display:flex;align-items:center;gap:14px;padding:14px 0;border-top:1px solid var(--line)}
  .info:last-child{border-bottom:1px solid var(--line)}
  .info .ic{
    width:44px;height:44px;border-radius:12px;background:rgba(255,214,10,.08);
    border:1px solid rgba(255,214,10,.25);color:var(--yellow);
    display:grid;place-items:center;flex-shrink:0;
  }
  .info .lbl{font-size:11px;color:var(--mute);text-transform:uppercase;letter-spacing:.12em}
  .info .val{font-size:15px;font-weight:600;margin-top:2px}

  .contact-form{
    background:linear-gradient(180deg, var(--ink-2), var(--ink));
    border:1px solid var(--line);
    border-radius:24px;padding:40px;
  }
  .contact-form h3{
    font-family:'Archivo Black';font-size:28px;text-transform:uppercase;
    letter-spacing:-.01em;margin:0 0 26px;
  }
  .field{margin-bottom:18px}
  .field label{
    display:block;font-size:11px;text-transform:uppercase;letter-spacing:.12em;
    color:var(--mute);margin-bottom:8px;font-family:'JetBrains Mono',monospace;
  }
  .field input, .field select, .field textarea{
    width:100%;background:#0a0a0a;border:1px solid var(--line);
    border-radius:12px;padding:14px 16px;color:#fff;font-family:inherit;font-size:14px;
    outline:none;transition:border-color .2s;
  }
  .field input:focus, .field select:focus, .field textarea:focus{border-color:var(--yellow)}
  .field textarea{min-height:120px;resize:vertical}
  .two-col{display:grid;grid-template-columns:1fr 1fr;gap:14px}
  @media (max-width:600px){.two-col{grid-template-columns:1fr}}
  .submit-row{display:flex;justify-content:space-between;align-items:center;margin-top:10px;flex-wrap:wrap;gap:14px}
  .submit-row .note{font-size:12px;color:var(--mute)}

  /* ============ FOOTER ============ */
  footer{
    background:#050505;color:#fff;padding:70px 36px 30px;
    border-top:1px solid var(--line);
  }
  .foot-grid{
    max-width:1480px;margin:0 auto;
    display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr 1.2fr;gap:40px;
  }
  @media (max-width:1024px){.foot-grid{grid-template-columns:1fr 1fr;gap:30px}}
  .foot-col h4{
    font-family:'Archivo Black';font-size:13px;text-transform:uppercase;
    letter-spacing:.04em;margin:0 0 18px;
  }
  .foot-col a{display:block;color:var(--mute-2);font-size:14px;padding:6px 0;transition:color .15s}
  .foot-col a:hover{color:var(--yellow)}
  .foot-brand p{color:var(--mute-2);font-size:14px;line-height:1.55;margin:10px 0 18px;max-width:280px}
  .social{display:flex;gap:8px}
  .social a{
    width:36px;height:36px;border-radius:10px;border:1px solid var(--line);
    display:grid;place-items:center;color:#fff;padding:0;
  }
  .social a:hover{background:var(--yellow);color:#0a0a0a;border-color:var(--yellow)}
  .newsletter{display:flex;gap:8px;margin-top:8px}
  .newsletter input{
    flex:1;background:#0a0a0a;border:1px solid var(--line);
    border-radius:10px;padding:10px 12px;color:#fff;font-family:inherit;font-size:13px;outline:none;
  }
  .newsletter input:focus{border-color:var(--yellow)}
  .newsletter button{
    background:var(--yellow);color:#0a0a0a;font-weight:700;font-size:13px;
    padding:0 14px;border-radius:10px;
  }
  .foot-bottom{
    max-width:1480px;margin:40px auto 0;padding-top:24px;
    border-top:1px solid var(--line);
    display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;
    font-size:12px;color:var(--mute);
  }
  .foot-bottom .legal{display:flex;gap:20px}
  .foot-bottom .legal a:hover{color:#fff}

  /* ============ HERO SLIDES (3 product rotations) ============ */
  .hero-text{position:relative}
  .hero-slide{
    transition:none;
  }
  .hero-slide:not(:first-child){
    position:absolute;top:0;left:0;width:100%;
    opacity:0;pointer-events:none;
  }
  .hero-product-stack{
    position:relative;z-index:3;
    width:min(60%,420px);
    will-change:transform;
  }
  .hero-product-stack img{
    position:absolute;top:0;left:0;width:100%;height:auto;
    filter:drop-shadow(0 40px 80px rgba(0,0,0,.7)) drop-shadow(0 0 60px rgba(255,214,10,.18));
    will-change:transform,opacity;
  }
  .hero-product-stack img:first-child{position:relative}
  .hero-product-stack img:not(:first-child){opacity:0}

  /* Slide counter indicator */
  .hero-slide-counter{
    position:absolute;top:18%;right:-8%;z-index:6;
    display:flex;gap:8px;align-items:center;
    font-family:'JetBrains Mono',monospace;font-size:13px;
    color:var(--yellow);opacity:0;
    pointer-events:none;
  }
  .hero-slide-dots{display:flex;gap:6px}
  .hero-slide-dot{
    width:8px;height:8px;border-radius:50%;
    background:rgba(255,255,255,.2);
    transition:background .4s, transform .4s;
  }
  .hero-slide-dot.active{
    background:var(--yellow);
    transform:scale(1.3);
    box-shadow:0 0 10px rgba(255,214,10,.5);
  }

  /* ============ HERO ROULETTE SCROLL ANIMATION ============ */
  .hero-progress-wrap{
    position:absolute;inset:0;margin:auto;
    width:min(100%,620px);aspect-ratio:1;
    pointer-events:none;z-index:1;
  }
  .hero-progress-svg{
    width:100%;height:100%;
    transform:rotate(-90deg);
    filter:drop-shadow(0 0 20px rgba(255,214,10,.3));
  }
  .hero-progress-bg{
    fill:none;stroke:rgba(255,255,255,.06);stroke-width:2;
  }
  .hero-progress-bar{
    fill:none;stroke:var(--yellow);stroke-width:3;
    stroke-linecap:round;
    stroke-dasharray:1884.96;
    stroke-dashoffset:1884.96;
    transition:none;
  }
  .hero-progress-glow{
    fill:none;stroke:rgba(255,214,10,.25);stroke-width:8;
    stroke-linecap:round;
    stroke-dasharray:1884.96;
    stroke-dashoffset:1884.96;
  }

  /* Tick marks around the roulette */
  .hero-ticks{
    position:absolute;inset:0;margin:auto;
    width:min(100%,620px);aspect-ratio:1;
    pointer-events:none;z-index:1;
  }
  .hero-ticks svg{width:100%;height:100%}
  .hero-tick{
    stroke:rgba(255,255,255,.12);stroke-width:1.5;
    stroke-linecap:round;
    opacity:0;
  }
  .hero-tick.major{stroke:var(--yellow);stroke-width:2;opacity:0}

  /* Scroll progress percentage */
  .hero-scroll-pct{
    position:absolute;bottom:12%;left:50%;transform:translateX(-50%);
    font-family:'Archivo Black',sans-serif;
    font-size:clamp(14px,2vw,20px);
    color:var(--yellow);
    opacity:0;z-index:4;
    letter-spacing:.05em;
  }

  /* Dot indicator on the ring */
  .hero-ring-dot{
    position:absolute;
    width:14px;height:14px;border-radius:50%;
    background:var(--yellow);
    box-shadow:0 0 16px rgba(255,214,10,.6), 0 0 40px rgba(255,214,10,.3);
    z-index:5;pointer-events:none;
    opacity:0;
    /* will be positioned by JS */
  }

  /* ============ CUSTOM SCROLLBAR ============ */
  /* Hide default scrollbar */
  html{scrollbar-width:none;-ms-overflow-style:none}
  html::-webkit-scrollbar{display:none}

  /* Custom scrollbar track */
  .scrollbar-track{
    position:fixed;top:0;right:0;
    width:8px;height:100vh;
    z-index:200;
    background:rgba(255,255,255,.04);
  }
  .scrollbar-track:hover{
    width:12px;
    background:rgba(255,255,255,.06);
  }
  .scrollbar-track,.scrollbar-thumb{
    transition:width .2s ease, background .2s ease;
  }

  /* Scrollbar thumb */
  .scrollbar-thumb{
    position:absolute;top:0;left:0;
    width:100%;
    min-height:40px;
    background:var(--yellow);
    border-radius:99px;
    opacity:.6;
    transition:opacity .2s ease, width .2s ease, background .2s ease;
  }
  .scrollbar-track:hover .scrollbar-thumb{
    opacity:1;
  }
  .scrollbar-thumb::before{
    content:"";
    position:absolute;inset:-4px -6px;
    /* invisible hit area */
  }

  /* Section markers on the track */
  .scrollbar-marker{
    position:absolute;left:0;
    width:100%;height:2px;
    background:rgba(255,255,255,.15);
    pointer-events:none;
  }
  .scrollbar-marker.active{
    background:var(--yellow);
    box-shadow:0 0 6px rgba(255,214,10,.4);
  }

  /* Scroll progress label */
  .scrollbar-label{
    position:fixed;right:20px;
    background:var(--ink-2);
    border:1px solid var(--line);
    border-radius:8px;
    padding:4px 10px;
    font-family:'JetBrains Mono',monospace;
    font-size:11px;
    color:var(--yellow);
    pointer-events:none;
    opacity:0;
    transform:translateX(10px);
    transition:opacity .2s ease, transform .2s ease;
    z-index:201;
    white-space:nowrap;
  }
  .scrollbar-label.visible{
    opacity:1;
    transform:translateX(0);
  }

  /* Utility */
  .visually-hidden{position:absolute;left:-9999px}
</style>
</head>
<body class="is-loading">

<!-- Preloader -->
<div class="site-preloader" id="sitePreloader" role="status" aria-live="polite" aria-label="Chargement du site">
  <div class="preloader-panel">
    <div class="preloader-mark">C</div>
    <div class="preloader-copy">
      <div class="preloader-brand">CITY<span>.</span>AUTOTECH</div>
      <div class="preloader-label">Preparation atelier</div>
    </div>
    <div class="preloader-bar" aria-hidden="true"><span></span></div>
  </div>
</div>

<!-- Custom scrollbar -->
<div class="scrollbar-track" id="scrollbarTrack">
  <div class="scrollbar-thumb" id="scrollbarThumb"></div>
</div>
<div class="scrollbar-label" id="scrollbarLabel"></div>

<!-- ============ NAV ============ -->
<nav class="nav" id="nav">
  <div class="logo">
    <div class="logo-mark">C</div>
    <span>CITY<span style="color:var(--yellow)">.</span>AUTOTECH</span>
  </div>
  <div class="nav-links">
    <a href="#home" class="active">Accueil</a>
    <a href="#products">Produits</a>
    <a href="#services">Services</a>
    <a href="#about">À propos</a>
    <a href="#contact">Contact</a>
  </div>
  <div class="nav-cta">
    <button class="icon-btn" aria-label="Search">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    </button>
    <a class="icon-btn" href="{{ route('cart') }}" aria-label="Cart" style="position:relative">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l2.4 12.5a2 2 0 0 0 2 1.5h9.7a2 2 0 0 0 2-1.6L23 6H6"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg>
      <span class="dot"></span>
    </a>
    <a class="btn-y" href="#contact">Réserver <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    <button class="icon-btn mobile-menu" aria-label="Menu">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
  </div>
</nav>

<!-- ============ HERO ============ -->
<section class="hero" id="home">
  <div class="hero-grid">
    <div class="hero-text">
      <!-- SLIDE 0 — ProGuard 5W-40 -->
      <div class="hero-slide" data-slide="0">
        <div class="hero-eyebrow"><span class="pulse"></span>EST. 2008 · LUBRIFIANTS CERTIFIÉS</div>
        <h1 class="hero-title">
          MOTEUR<br/>
          DE <span class="y">HAUTE</span><br/>
          <span class="stroke">PERFORMANCE</span>
        </h1>
        <p class="hero-sub">
          Huiles moteur 100% synthétiques, filtres de qualité OEM et produits de maintenance certifiés, conçus pour prolonger la durée de vie de chaque véhicule.
        </p>
        <div class="hero-ctas">
          <a class="btn-y" href="{{ route('products.index') }}">Voir les Produits <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a class="btn-ghost" href="#services"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Voir la Démo</a>
        </div>
        <div class="hero-meta">
          <div class="m"><span class="num"><span class="y">12</span>k+</span><span class="lbl">Véhicules Entretenus</span></div>
          <div class="m"><span class="num"><span class="y">120</span></span><span class="lbl">Références</span></div>
          <div class="m"><span class="num">4.<span class="y">9</span></span><span class="lbl">Note Moyenne</span></div>
        </div>
      </div>

      <!-- SLIDE 1 — Titanium Edge 5W-30 -->
      <div class="hero-slide" data-slide="1">
        <div class="hero-eyebrow"><span class="pulse"></span>TECHNOLOGIE FAIBLE FRICTION</div>
        <h1 class="hero-title">
          PRÉCISION<br/>
          <span class="y">EDGE</span><br/>
          <span class="stroke">PROTECTION</span>
        </h1>
        <p class="hero-sub">
          Formule nouvelle génération à faible friction avec additifs renforcés au titane. Réduit l'usure moteur de 40% et prolonge les intervalles de vidange jusqu'à 15 000 km.
        </p>
        <div class="hero-ctas">
          <a class="btn-y" href="#products">Voir les Specs <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a class="btn-ghost" href="#services"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Résultats Labo</a>
        </div>
        <div class="hero-meta">
          <div class="m"><span class="num"><span class="y">40</span>%</span><span class="lbl">Moins d'Usure</span></div>
          <div class="m"><span class="num"><span class="y">15</span>k</span><span class="lbl">KM Intervalle Vidange</span></div>
          <div class="m"><span class="num"><span class="y">API</span></span><span class="lbl">SP Certifié</span></div>
        </div>
      </div>

      <!-- SLIDE 2 — Ultra Boost 5W-30 -->
      <div class="hero-slide" data-slide="2">
        <div class="hero-eyebrow"><span class="pulse"></span>TESTÉ SUR CIRCUIT · APPROUVÉ COURSE</div>
        <h1 class="hero-title">
          PUISSANCE<br/>
          <span class="y">MAXIMALE</span><br/>
          <span class="stroke">DÉCHAÎNÉE</span>
        </h1>
        <p class="hero-sub">
          Conçu pour les moteurs haute performance et les configurations turbocompressées. Ultra Boost offre une protection maximale à des températures extrêmes.
        </p>
        <div class="hero-ctas">
          <a class="btn-y" href="{{ route('products.index') }}">Acheter Maintenant <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a class="btn-ghost" href="#contact"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3"/></svg> Demander un Devis</a>
        </div>
        <div class="hero-meta">
          <div class="m"><span class="num"><span class="y">300</span>°C</span><span class="lbl">Stabilité Thermique</span></div>
          <div class="m"><span class="num"><span class="y">8</span>x</span><span class="lbl">Résistance au Cisaillement</span></div>
          <div class="m"><span class="num"><span class="y">5</span>.0</span><span class="lbl">Note Pilotes</span></div>
        </div>
      </div>
    </div>
    <div class="hero-stage" id="heroStage">
      <div class="hero-circle"></div>
      <div class="hero-ring"></div>
      <div class="hero-ring inner"></div>

      <!-- Roulette progress ring -->
      <div class="hero-progress-wrap">
        <svg class="hero-progress-svg" viewBox="0 0 620 620">
          <circle class="hero-progress-bg" cx="310" cy="310" r="300"/>
          <circle class="hero-progress-glow" id="progressGlow" cx="310" cy="310" r="300"/>
          <circle class="hero-progress-bar" id="progressBar" cx="310" cy="310" r="300"/>
        </svg>
      </div>
      <!-- Tick marks -->
      <div class="hero-ticks">
        <svg viewBox="0 0 620 620" id="ticksSvg"></svg>
      </div>
      <!-- Glowing dot on ring -->
      <div class="hero-ring-dot" id="ringDot"></div>
      <!-- Scroll percentage -->
      <div class="hero-scroll-pct" id="scrollPct">0%</div>
      <div class="hero-tag tag-1">API SN-PLUS · CERTIFIÉ</div>
      <div class="hero-tag tag-2">5W-40 · 100% SYNTHÉTIQUE</div>
      <div class="hero-tag tag-3">PROTECTION 10K KM</div>
      <div class="hero-tag tag-4">LIVRAISON EN 24H</div>
      <!-- Slide counter -->
      <div class="hero-slide-counter" id="slideCounter">
        <span id="slideNum">01 / 03</span>
        <div class="hero-slide-dots">
          <div class="hero-slide-dot active" data-dot="0"></div>
          <div class="hero-slide-dot" data-dot="1"></div>
          <div class="hero-slide-dot" data-dot="2"></div>
        </div>
      </div>
      <!-- Product image stack -->
      <div class="hero-product-stack" id="heroProductStack">
        <img data-slide="0" src="{{ asset('images/product_1.png') }}" alt="ProGuard 5W-40" />
        <img data-slide="1" src="{{ asset('images/product_2.png') }}" alt="Titanium Edge 5W-30" />
        <img data-slide="2" src="{{ asset('images/product_7.png') }}" alt="Ultra Boost 5W-30" />
      </div>
      <div class="hero-orbit" id="heroOrbit">
        <div class="orbit-item" style="--a:0deg;--r:42%"><span class="ring-dot"></span><img src="{{ asset('images/product_3.png') }}" alt=""></div>
        <div class="orbit-item" style="--a:120deg;--r:42%"><span class="ring-dot"></span><img src="{{ asset('images/product_6.png') }}" alt=""></div>
        <div class="orbit-item" style="--a:240deg;--r:42%"><span class="ring-dot"></span><img src="{{ asset('images/product_7.png') }}" alt=""></div>
      </div>
      <div class="hero-floor"></div>
    </div>
  </div>
  <div class="scroll-cue"><span class="line"></span>DÉFILEZ POUR EXPLORER</div>
</section>

<!-- ============ PRODUCTS ============ -->
<section class="products" id="products">
  <div class="section-head">
    <div>
      <span class="section-eyebrow">CATALOGUE · 008 ARTICLES</span>
      <h2 class="section-title">Conçu<br/>pour la <span class="y">durée</span>.</h2>
    </div>
    <p class="section-desc">Chaque produit est testé en laboratoire selon les spécifications OEM. Parcourez par catégorie, recherchez par spécification et recevez votre commande le jour même.</p>
  </div>

  <div class="toolbar">
    <div class="chips" id="chips">
      <button class="chip active" data-cat="all">Tous <span class="mono" style="opacity:.6">({{ $homeProducts->count() }})</span></button>
      <button class="chip" data-cat="oil">Huiles Moteur</button>
      <button class="chip" data-cat="filter">Filtres</button>
      <button class="chip" data-cat="coolant">Liquide Refroidissement</button>
      <button class="chip" data-cat="brake">Liquide Frein</button>
      <button class="chip" data-cat="addon">Additifs</button>
    </div>
    <div class="search">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input type="text" id="searchInput" placeholder="Rechercher produits, viscosité, marque..." />
      <kbd>⌘K</kbd>
    </div>
  </div>

  <div class="grid" id="grid"></div>
</section>

<!-- ============ SERVICES ============ -->
<section class="services" id="services">
  <div class="section-head">
    <div>
      <span class="section-eyebrow">SERVICES ATELIER</span>
      <h2 class="section-title">Construit autour d'<span class="y">une chose</span> :<br/>votre moteur.</h2>
    </div>
    <p class="section-desc">Sans rendez-vous ou réservez en ligne. Chaque service inclut un rapport d'inspection en 28 points envoyé sur votre téléphone.</p>
  </div>

  <div class="svc-grid">
    <div class="svc">
      <div class="svc-num"><span>01</span><span>· 30 MIN</span></div>
      <div class="svc-icon">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 3c-3 4-6 7-6 11a6 6 0 0 0 12 0c0-4-3-7-6-11Z"/><path d="M9 14a3 3 0 0 0 3 3"/></svg>
      </div>
      <div class="svc-title">Vidange Express</div>
      <div class="svc-desc">Vidange complète, remplacement filtre OEM et remplissage synthétique — tarif fixe, sans surprises.</div>
      <a class="svc-link" href="#">À partir de 59$ <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    <div class="svc">
      <div class="svc-num"><span>02</span><span>· 45 MIN</span></div>
      <div class="svc-icon">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M7 10v4M12 10v4M17 10v4"/></svg>
      </div>
      <div class="svc-title">Remplacement Filtres</div>
      <div class="svc-desc">Filtres huile, air, carburant et habitacle remplacés par des pièces OEM. Nous recyclons les anciens.</div>
      <a class="svc-link" href="#">À partir de 29$ <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    <div class="svc">
      <div class="svc-num"><span>03</span><span>· 60 MIN</span></div>
      <div class="svc-icon">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3"/></svg>
      </div>
      <div class="svc-title">Service Freinage</div>
      <div class="svc-desc">Inspection des plaquettes, purge et renouvellement du liquide, mesure des disques et rapport de sécurité écrit.</div>
      <a class="svc-link" href="#">À partir de 89$ <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    <div class="svc">
      <div class="svc-num"><span>04</span><span>· 90 MIN</span></div>
      <div class="svc-icon">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 13h6l2-3 3 7 2-4h5"/><path d="M3 19h18"/></svg>
      </div>
      <div class="svc-title">Inspection Complète</div>
      <div class="svc-desc">Diagnostic complet en 28 points : transmission, électrique, suspension et émissions, livré en PDF.</div>
      <a class="svc-link" href="#">À partir de 129$ <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
  </div>
</section>

<!-- ============ ABOUT ============ -->
<section class="about" id="about">
  <div class="about-grid">
    <div class="about-vis">
      <img src="{{ asset('images/product_2.png') }}" alt="" />
      <div class="about-stat stat-tl"><div class="v">18+</div><div class="l">Années de confiance</div></div>
      <div class="about-stat stat-br"><div class="v">12k+</div><div class="l">Véhicules entretenus</div></div>
    </div>
    <div class="about-content">
      <span class="section-eyebrow">À PROPOS DU GARAGE</span>
      <h2>Conçu<br/>par des mécaniciens.<br/>Approuvé par les <span style="background:var(--yellow);padding:0 8px;border-radius:6px">conducteurs</span>.</h2>
      <p>City Auto Tech a démarré dans un seul atelier en 2008 avec une promesse simple : n'utiliser que les produits que nous mettrions dans nos propres voitures. Dix-huit ans plus tard, nous testons toujours chaque formule en interne.</p>
      <div class="about-features">
        <div class="feat">
          <div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg></div>
          <div><div class="t">Pièces OEM</div><div class="d">Chaque référence respecte ou dépasse les tolérances constructeur.</div></div>
        </div>
        <div class="feat">
          <div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2 4 6v6c0 5 3.5 9 8 10 4.5-1 8-5 8-10V6l-8-4Z"/></svg></div>
          <div><div class="t">Garantie 12 Mois</div><div class="d">Couvre les pièces et la main-d'œuvre, sans petits caractères.</div></div>
        </div>
        <div class="feat">
          <div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg></div>
          <div><div class="t">Livraison Jour Même</div><div class="d">Commandez avant 14h, expédié le jour même.</div></div>
        </div>
        <div class="feat">
          <div class="ic"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h12"/></svg></div>
          <div><div class="t">Rapports Numériques</div><div class="d">Historique d'entretien et inspections, toujours dans votre poche.</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="contact" id="contact">
  <div class="contact-grid">
    <div class="contact-left">
      <span class="section-eyebrow">CONTACTEZ-NOUS</span>
      <h2 class="section-title" style="margin-top:14px">Réservez un créneau,<br/>ou dites simplement <span class="y">bonjour</span>.</h2>
      <p>Que vous ayez besoin d'une vidange rapide, d'une commande en gros ou d'une question sur la viscosité à utiliser en été — nous lisons chaque message et répondons sous un jour ouvré.</p>
      <div class="info-list">
        <div class="info">
          <div class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-6.5-7-12a7 7 0 1 1 14 0c0 5.5-7 12-7 12Z"/><circle cx="12" cy="9" r="2.5"/></svg></div>
          <div><div class="lbl">Atelier</div><div class="val">2418 Industrial Ave, Building 4, Detroit MI</div></div>
        </div>
        <div class="info">
          <div class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.7.6 2.5a2 2 0 0 1-.5 2.1L8 9.6a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.8.3 1.6.5 2.5.6a2 2 0 0 1 1.7 2Z"/></svg></div>
          <div><div class="lbl">Téléphone</div><div class="val">+1 (313) 555-0142</div></div>
        </div>
        <div class="info">
          <div class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></div>
          <div><div class="lbl">Email</div><div class="val">contact@cityautotech.com</div></div>
        </div>
        <div class="info">
          <div class="ic"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
          <div><div class="lbl">Horaires</div><div class="val">Lun–Sam · 7h00 – 19h00</div></div>
        </div>
      </div>
    </div>
    <form class="contact-form" onsubmit="event.preventDefault();this.querySelector('button[type=submit]').textContent='Envoyé ✓';">
      <h3>Demander un devis</h3>
      <div class="two-col">
        <div class="field"><label>Nom complet</label><input type="text" placeholder="Alex Morgan" required /></div>
        <div class="field"><label>Adresse email</label><input type="email" placeholder="you@email.com" required /></div>
      </div>
      <div class="two-col">
        <div class="field"><label>Véhicule</label><input type="text" placeholder="2019 Subaru Outback" /></div>
        <div class="field">
          <label>Type de service</label>
          <select>
            <option>Vidange Express</option>
            <option>Remplacement Filtres</option>
            <option>Service Freinage</option>
            <option>Inspection Complète</option>
            <option>Commande en Gros</option>
          </select>
        </div>
      </div>
      <div class="field"><label>Message</label><textarea placeholder="Dites-nous ce dont vous avez besoin..."></textarea></div>
      <div class="submit-row">
        <div class="note">Nous répondons sous un jour ouvré.</div>
        <button type="submit" class="btn-y">Envoyer la Demande <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
      </div>
    </form>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer>
  <div class="foot-grid">
    <div class="foot-col foot-brand">
      <div class="logo"><div class="logo-mark">O</div><span>OCTANE<span style="color:var(--yellow)">.</span>GARAGE</span></div>
      <p>Premium oil change products and certified maintenance for drivers who care about what goes into their engine.</p>
      <div class="social">
        <a href="#" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
        <a href="#" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M13 22v-8h3l1-4h-4V7c0-1.1.5-2 2-2h2V1.2C16.6 1.1 15.4 1 14.2 1 11.5 1 10 2.5 10 5.6V10H7v4h3v8h3Z"/></svg></a>
        <a href="#" aria-label="YouTube"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23 7s-.2-1.5-.9-2.2c-.8-.9-1.7-.9-2.1-.9C16.9 3.6 12 3.6 12 3.6s-4.9 0-8 .3c-.4 0-1.3 0-2.1.9C1.2 5.5 1 7 1 7S.8 8.8.8 10.6v1.7c0 1.8.2 3.6.2 3.6s.2 1.5.9 2.2c.8.9 1.9.8 2.4.9 1.7.2 7.7.2 7.7.2s4.9 0 8-.3c.4 0 1.3 0 2.1-.9.7-.7.9-2.2.9-2.2s.2-1.8.2-3.6v-1.7C23.2 8.8 23 7 23 7ZM10 14.5V8l5 3.2-5 3.3Z"/></svg></a>
        <a href="#" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20.4 3H3.6C3.3 3 3 3.3 3 3.6v16.8c0 .3.3.6.6.6h16.8c.3 0 .6-.3.6-.6V3.6c0-.3-.3-.6-.6-.6ZM8.3 18.3H5.6V9.7h2.7v8.6Zm-1.4-9.8a1.6 1.6 0 1 1 0-3.1 1.6 1.6 0 0 1 0 3.1Zm11.5 9.8h-2.7V14c0-1.1-.4-1.8-1.4-1.8-.7 0-1.2.5-1.4 1-.1.2-.1.4-.1.7v4.5h-2.7V9.7h2.7v1.2c.4-.6 1-1.4 2.5-1.4 1.8 0 3.1 1.2 3.1 3.7v5.1Z"/></svg></a>
      </div>
    </div>
    <div class="foot-col">
      <h4>Shop</h4>
      <a href="#products">Motor Oils</a>
      <a href="#products">Oil Filters</a>
      <a href="#products">Air & Fuel Filters</a>
      <a href="#products">Coolant</a>
      <a href="#products">Brake Fluid</a>
      <a href="#products">Additives</a>
    </div>
    <div class="foot-col">
      <h4>Services</h4>
      <a href="#services">Express Oil Change</a>
      <a href="#services">Filter Replacement</a>
      <a href="#services">Brake Service</a>
      <a href="#services">Full Inspection</a>
      <a href="#services">Wholesale Orders</a>
    </div>
    <div class="foot-col">
      <h4>Garage</h4>
      <a href="#about">Our Story</a>
      <a href="#about">Workshop</a>
      <a href="#contact">Careers</a>
      <a href="#contact">Press Kit</a>
      <a href="#contact">Become a Partner</a>
    </div>
    <div class="foot-col">
      <h4>Stay in the loop</h4>
      <p style="color:var(--mute-2);font-size:13px;line-height:1.5;margin:0 0 10px">Drop your email for seasonal service reminders and member-only discounts.</p>
      <form class="newsletter" onsubmit="event.preventDefault();this.querySelector('button').textContent='✓';">
        <input type="email" placeholder="you@email.com" required />
        <button type="submit">Join</button>
      </form>
    </div>
  </div>
  <div class="foot-bottom">
    <div>© 2026 Octane Garage Co. · All rights reserved.</div>
    <div class="legal">
      <a href="#">Privacy</a>
      <a href="#">Terms</a>
      <a href="#">Sitemap</a>
      <a href="#">Refund Policy</a>
    </div>
  </div>
</footer>

<!-- Flying product (last hero product flies into grid) -->
<img id="flyingProduct" class="flying-product" src="{{ asset('images/product_7.png') }}" alt="" style="opacity:0" />

<script>
/* ============================================================
   PRODUCT DATA
   ============================================================ */
const PRODUCTS = @json($homeProducts);

/* Render product cards */
const grid = document.getElementById('grid');
function renderCards(list){
  grid.innerHTML = '';
  list.forEach((p, i) => {
    const card = document.createElement('article');
    card.className = 'card';
    card.dataset.cat = p.cat;
    card.dataset.id = p.id;
    card.style.setProperty('--i', i);
    const isNew = p.tag === 'NEW';
    card.innerHTML = `
      <div class="card-media">
        <span class="badge ${isNew?'new':''}">${p.tag}</span>
        <button class="fav" aria-label="Favorite" onclick="event.stopPropagation();this.classList.toggle('on')">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="2"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 1 0-7.8 7.8l8.8 8.8 8.8-8.8a5.5 5.5 0 0 0 0-7.8Z"/></svg>
        </button>
        <img src="${p.img}" alt="${p.title}" loading="lazy" />
      </div>
      <div class="card-meta">
        <span>${p.sku}</span>
        <span class="stars">
          ★★★★★ <span style="color:#999;margin-left:4px">4.${8 - (i%2)}</span>
        </span>
      </div>
      <div class="card-title">${p.title}</div>
      <div class="card-spec">${p.spec}</div>
      <div class="card-foot">
        <div class="price">
          <span class="amt">${p.price}</span>
          ${p.old?`<span class="old">${p.old}</span>`:''}
        </div>
        <button class="add" aria-label="Add to cart" data-cart-add data-product='${JSON.stringify(p.cart).replace(/\'/g, "&apos;")}'>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
        </button>
      </div>
    `;
    grid.appendChild(card);
  });
  // re-run reveal
  observeCards();
}

/* ============================================================
   FILTER + SEARCH
   ============================================================ */
let activeCat = 'all';
let query = '';
function applyFilters(){
  const list = PRODUCTS.filter(p => {
    const catOk = activeCat === 'all' || p.cat === activeCat;
    const q = query.trim().toLowerCase();
    const qOk = !q || (p.title + ' ' + p.spec + ' ' + p.sku).toLowerCase().includes(q);
    return catOk && qOk;
  });
  renderCards(list);
}
document.getElementById('chips').addEventListener('click', e => {
  const btn = e.target.closest('.chip');
  if(!btn) return;
  document.querySelectorAll('.chip').forEach(c=>c.classList.remove('active'));
  btn.classList.add('active');
  activeCat = btn.dataset.cat;
  applyFilters();
});
document.getElementById('searchInput').addEventListener('input', e => {
  query = e.target.value;
  applyFilters();
});

/* ============================================================
   CARD REVEAL (Intersection Observer stagger)
   ============================================================ */
let cardObserver;
function observeCards(){
  if(cardObserver) cardObserver.disconnect();
  cardObserver = new IntersectionObserver((entries)=>{
    entries.forEach((entry, i) => {
      if(entry.isIntersecting){
        const card = entry.target;
        const idx = parseInt(card.style.getPropertyValue('--i')) || 0;
        setTimeout(()=>card.classList.add('in-view'), idx * 80);
        cardObserver.unobserve(card);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.card').forEach(c=>cardObserver.observe(c));
}

renderCards(PRODUCTS);

/* Laravel cart bridge */
const CART_KEY = 'cityautotech_cart';
function getLaravelCart(){
  try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; } catch { return []; }
}
function saveLaravelCart(cart){ localStorage.setItem(CART_KEY, JSON.stringify(cart)); }
function updateLaravelCartDot(){
  const count = getLaravelCart().reduce((sum, item) => sum + Number(item.qty || 0), 0);
  document.querySelectorAll('.icon-btn .dot').forEach(dot => { dot.style.display = count > 0 ? 'block' : 'none'; });
}
document.addEventListener('click', e => {
  const btn = e.target.closest('[data-cart-add]');
  if(!btn) return;
  e.preventDefault();
  e.stopPropagation();
  const product = JSON.parse(btn.dataset.product);
  const cart = getLaravelCart();
  const existing = cart.find(item => Number(item.id) === Number(product.id));
  if(existing) existing.qty += 1;
  else cart.push({ ...product, qty: 1 });
  saveLaravelCart(cart);
  updateLaravelCartDot();
});
updateLaravelCartDot();

/* ============================================================
   NAV scroll state + active link
   ============================================================ */
const nav = document.getElementById('nav');
const navLinks = document.querySelectorAll('.nav-links a');
const sections = ['home','products','services','about','contact'].map(id => document.getElementById(id));
function onScroll(){
  nav.classList.toggle('scrolled', window.scrollY > 30);
  // active link
  const y = window.scrollY + window.innerHeight * 0.35;
  let active = sections[0];
  sections.forEach(s => { if(s && s.offsetTop <= y) active = s; });
  if(active){
    navLinks.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + active.id));
  }
}
window.addEventListener('scroll', onScroll, { passive:true });
onScroll();

/* Smooth scroll for nav anchors */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const id = a.getAttribute('href');
    if(id.length > 1){
      const el = document.querySelector(id);
      if(el){ e.preventDefault(); window.scrollTo({ top: el.offsetTop - 60, behavior:'smooth' }); }
    }
  });
});

/* ============================================================
   GSAP SCROLLTRIGGER — Hero Roulette with 3 Product Slides
   Pins hero, spins orbit like a roulette, each stop reveals
   a new product + description, then exits to products section.
   ============================================================ */
gsap.registerPlugin(ScrollTrigger);

const heroEl = document.querySelector('.hero');
const productsEl = document.getElementById('products');
const productStack = document.getElementById('heroProductStack');
const productImgs = productStack.querySelectorAll('img');
const heroSlides = document.querySelectorAll('.hero-slide');
const slideCounter = document.getElementById('slideCounter');
const slideNum = document.getElementById('slideNum');
const slideDots = document.querySelectorAll('.hero-slide-dot');

const progressBar = document.getElementById('progressBar');
const progressGlow = document.getElementById('progressGlow');
const ringDot = document.getElementById('ringDot');
const scrollPct = document.getElementById('scrollPct');
const ticksSvg = document.getElementById('ticksSvg');

const CIRCUMFERENCE = 2 * Math.PI * 300;

/* Generate tick marks */
(function generateTicks(){
  const cx = 310, cy = 310, r = 300;
  for(let i = 0; i < 60; i++){
    const angle = (i / 60) * Math.PI * 2 - Math.PI / 2;
    const isMajor = i % 5 === 0;
    const innerR = isMajor ? r - 18 : r - 10;
    const outerR = r + 2;
    const x1 = cx + Math.cos(angle) * innerR;
    const y1 = cy + Math.sin(angle) * innerR;
    const x2 = cx + Math.cos(angle) * outerR;
    const y2 = cy + Math.sin(angle) * outerR;
    const line = document.createElementNS('http://www.w3.org/2000/svg','line');
    line.setAttribute('x1', x1); line.setAttribute('y1', y1);
    line.setAttribute('x2', x2); line.setAttribute('y2', y2);
    line.setAttribute('class', `hero-tick ${isMajor ? 'major' : ''}`);
    ticksSvg.appendChild(line);
  }
})();

/* Position the glowing dot on the ring edge */
function positionRingDot(progress, stageEl){
  const stageRect = stageEl.getBoundingClientRect();
  const ringSize = Math.min(Math.min(stageRect.width, stageRect.height), 620);
  const r = ringSize * (300/620);
  const angle = progress * Math.PI * 2 - Math.PI / 2;
  const cx = stageRect.width / 2;
  const cy = stageRect.height / 2;
  ringDot.style.left = (cx + Math.cos(angle) * r - 7) + 'px';
  ringDot.style.top  = (cy + Math.sin(angle) * r - 7) + 'px';
}

/* Track which slide is active to avoid redundant DOM ops */
let currentSlide = 0;
function setActiveSlide(index){
  if(index === currentSlide) return;
  currentSlide = index;
  slideDots.forEach((d,i) => d.classList.toggle('active', i === index));
  slideNum.textContent = `0${index+1} / 03`;
}

/* ============================================================
   PINNED HERO TIMELINE — 3 Product Phases
   Layout: [0–0.30] Prod1 | [0.30–0.60] Prod2 | [0.60–0.85] Prod3 | [0.85–1.0] Exit
   ============================================================ */
const SCROLL_DISTANCE = 4000;

const heroTl = gsap.timeline({
  scrollTrigger:{
    trigger: heroEl,
    start: 'top top',
    end: `+=${SCROLL_DISTANCE}`,
    pin: true,
    scrub: 0.6,
    anticipatePin: 1,
    onUpdate(self){
      const p = self.progress;

      // Draw progress ring
      const offset = CIRCUMFERENCE * (1 - Math.min(p / 0.85, 1));
      progressBar.style.strokeDashoffset = offset;
      progressGlow.style.strokeDashoffset = offset;

      // Move glowing dot (3 full loops, one per product)
      const dotProgress = (p / 0.85) * 3 % 1;
      positionRingDot(dotProgress, document.getElementById('heroStage'));

      // Update percentage
      scrollPct.textContent = Math.round(Math.min(p / 0.85, 1) * 100) + '%';

      // Reveal ticks
      const ticks = ticksSvg.querySelectorAll('.hero-tick');
      const activeTicks = Math.floor(Math.min(p / 0.85, 1) * 60);
      ticks.forEach((t, i) => {
        t.style.opacity = i < activeTicks ? (t.classList.contains('major') ? '1' : '0.5') : '0';
      });

      // Track active slide for dots
      if(p < 0.30) setActiveSlide(0);
      else if(p < 0.60) setActiveSlide(1);
      else setActiveSlide(2);
    }
  }
});

/* ---- Phase 0: Show roulette UI, hide scroll cue ---- */
heroTl
  .to('.hero-progress-wrap', { opacity: 1, scale: 1, duration: 0.04 }, 0)
  .to(ringDot, { opacity: 1, duration: 0.03 }, 0.01)
  .to(scrollPct, { opacity: 1, duration: 0.03 }, 0.01)
  .to(slideCounter, { opacity: 1, duration: 0.03 }, 0.01)
  .to('.scroll-cue', { opacity: 0, duration: 0.03 }, 0);

/* ========== PRODUCT 1 (0.00–0.30): Already visible, orbit spins 360° ========== */

// Orbit spin #1
heroTl
  .to('#heroOrbit', { rotate: 360, duration: 0.18, ease:'power2.inOut' }, 0.03)
  .to('.orbit-item', { rotate: -360, duration: 0.18, ease:'power2.inOut' }, 0.03);

// Product 1 gentle float
heroTl
  .to(productImgs[0], { y: -10, duration: 0.10, ease:'sine.inOut' }, 0.05)
  .to(productImgs[0], { y: 0, duration: 0.10, ease:'sine.inOut' }, 0.15);

// Rings breathe
heroTl
  .to('.hero-ring:not(.inner)', { scale: 1.08, duration: 0.15, ease:'sine.inOut' }, 0.03)
  .to('.hero-ring:not(.inner)', { scale: 1, duration: 0.10, ease:'sine.inOut' }, 0.18);

/* ---- Transition 1→2 (0.22–0.35): fade out slide 0, spin orbit, fade in slide 1 ---- */

// Fade out text slide 0
heroTl
  .to(heroSlides[0], { opacity: 0, y: -40, duration: 0.06, ease:'power2.in' }, 0.22);

// Fade out product 0, spin orbit 360°
heroTl
  .to(productImgs[0], { opacity: 0, scale: 0.85, rotate: -15, duration: 0.06, ease:'power2.in' }, 0.24)
  .to('#heroOrbit', { rotate: 720, duration: 0.12, ease:'power2.inOut' }, 0.24)
  .to('.orbit-item', { rotate: -720, duration: 0.12, ease:'power2.inOut' }, 0.24);

// Ring flash on transition
heroTl
  .to('.hero-ring:not(.inner)', { scale: 1.2, opacity: 0.8, borderColor:'rgba(255,214,10,.6)', duration: 0.04, ease:'power2.out' }, 0.26)
  .to('.hero-ring:not(.inner)', { scale: 1, opacity: 1, duration: 0.06, ease:'power2.inOut' }, 0.30)
  .to('.hero-ring.inner', { scale: 1.15, duration: 0.04, ease:'power2.out' }, 0.26)
  .to('.hero-ring.inner', { scale: 1, duration: 0.06, ease:'power2.inOut' }, 0.30);

// Fade in product 1 + text slide 1
heroTl
  .fromTo(productImgs[1], { opacity: 0, scale: 0.85, rotate: 15 }, { opacity: 1, scale: 1, rotate: 0, duration: 0.06, ease:'power2.out' }, 0.30)
  .fromTo(heroSlides[1],  { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 0.06, ease:'power2.out', onStart(){ heroSlides[1].style.pointerEvents = 'auto'; } }, 0.30);

/* ========== PRODUCT 2 (0.30–0.60): Hold + float ========== */

heroTl
  .to(productImgs[1], { y: -10, duration: 0.10, ease:'sine.inOut' }, 0.36)
  .to(productImgs[1], { y: 0, duration: 0.10, ease:'sine.inOut' }, 0.46);

heroTl
  .to('.hero-ring.inner', { scale: 1.1, duration: 0.15, ease:'sine.inOut' }, 0.36)
  .to('.hero-ring.inner', { scale: 1, duration: 0.10, ease:'sine.inOut' }, 0.48);

/* ---- Transition 2→3 (0.52–0.65): fade out slide 1, spin orbit, fade in slide 2 ---- */

heroTl
  .to(heroSlides[1], { opacity: 0, y: -40, duration: 0.06, ease:'power2.in', onComplete(){ heroSlides[1].style.pointerEvents = 'none'; } }, 0.52);

heroTl
  .to(productImgs[1], { opacity: 0, scale: 0.85, rotate: -15, duration: 0.06, ease:'power2.in' }, 0.54)
  .to('#heroOrbit', { rotate: 1080, duration: 0.12, ease:'power2.inOut' }, 0.54)
  .to('.orbit-item', { rotate: -1080, duration: 0.12, ease:'power2.inOut' }, 0.54);

// Ring flash
heroTl
  .to('.hero-ring:not(.inner)', { scale: 1.2, opacity: 0.8, duration: 0.04, ease:'power2.out' }, 0.56)
  .to('.hero-ring:not(.inner)', { scale: 1, opacity: 1, duration: 0.06, ease:'power2.inOut' }, 0.60)
  .to('.hero-ring.inner', { scale: 1.15, duration: 0.04, ease:'power2.out' }, 0.56)
  .to('.hero-ring.inner', { scale: 1, duration: 0.06, ease:'power2.inOut' }, 0.60);

// Fade in product 2 + text slide 2
heroTl
  .fromTo(productImgs[2], { opacity: 0, scale: 0.85, rotate: 15 }, { opacity: 1, scale: 1, rotate: 0, duration: 0.06, ease:'power2.out' }, 0.60)
  .fromTo(heroSlides[2],  { opacity: 0, y: 40 }, { opacity: 1, y: 0, duration: 0.06, ease:'power2.out', onStart(){ heroSlides[2].style.pointerEvents = 'auto'; } }, 0.60);

/* ========== PRODUCT 3 (0.60–0.85): Hold + float ========== */

heroTl
  .to(productImgs[2], { y: -10, duration: 0.10, ease:'sine.inOut' }, 0.66)
  .to(productImgs[2], { y: 0, duration: 0.10, ease:'sine.inOut' }, 0.76);

/* ========== EXIT (0.85–1.0): Clear decorations, keep text + product 3 ========== */

// Only remove roulette UI and decorative elements — text & product stay
heroTl
  .to('.hero-tag', { opacity: 0, scale: 0.7, duration: 0.06, stagger: 0.01, ease:'power2.in' }, 0.85)
  .to('.hero-ring', { scale: 0, opacity: 0, duration: 0.10, ease:'power3.in' }, 0.87)
  .to('#heroOrbit', { scale: 0.2, opacity: 0, duration: 0.10, ease:'power3.in' }, 0.87)
  .to('.hero-circle', { scale: 0.3, opacity: 0, duration: 0.10, ease:'power3.in' }, 0.87)
  .to('.hero-progress-wrap', { scale: 0.5, opacity: 0, duration: 0.08, ease:'power3.in' }, 0.88)
  .to('.hero-ticks', { scale: 0.5, opacity: 0, duration: 0.08, ease:'power3.in' }, 0.88)
  .to(ringDot, { opacity: 0, duration: 0.05 }, 0.90)
  .to(scrollPct, { opacity: 0, duration: 0.05 }, 0.90)
  .to(slideCounter, { opacity: 0, duration: 0.05 }, 0.90)
  .to('.hero-floor', { opacity: 0, duration: 0.06 }, 0.88);

// Slide 2 text + product 3 stay visible — they scroll naturally under the products section

/* ============================================================
   FLYING PRODUCT — Product 3 flies from hero into first card
   This ScrollTrigger starts right after the pin releases.
   ============================================================ */
const flying = document.getElementById('flyingProduct');

function computeFlyPositions(){
  const startRect = productImgs[2].getBoundingClientRect();
  const firstCardImg = grid.querySelector('.card .card-media img');
  if(!firstCardImg) return null;
  const endRect = firstCardImg.getBoundingClientRect();
  return {
    sx: startRect.left, sy: startRect.top, sw: startRect.width,
    ex: endRect.left,   ey: endRect.top,   ew: endRect.width
  };
}

ScrollTrigger.create({
  trigger: productsEl,
  start: 'top 95%',
  end: 'top 20%',
  scrub: true,
  onUpdate(self){
    const p = self.progress;
    const pos = computeFlyPositions();
    if(!pos) return;

    if(p > 0.02 && p < 0.95){
      flying.style.opacity = '1';
      productStack.style.opacity = '0';
    } else if(p <= 0.02){
      flying.style.opacity = '0';
      productStack.style.opacity = '1';
    } else {
      flying.style.opacity = '0';
    }

    // Ease the movement
    const eased = p < .5 ? 2*p*p : 1 - Math.pow(-2*p+2,2)/2;

    const x = pos.sx + (pos.ex - pos.sx) * eased;
    const y = pos.sy + (pos.ey - pos.sy) * eased;
    const w = pos.sw + (pos.ew - pos.sw) * eased;
    const rot = (1 - eased) * -8;
    gsap.set(flying, { x, y, width: w, rotate: rot });
  },
  onLeave(){
    flying.style.opacity = '0';
  },
  onLeaveBack(){
    flying.style.opacity = '0';
    productStack.style.opacity = '1';
  }
});

/* Recompute on resize */
window.addEventListener('resize', () => ScrollTrigger.refresh());

/* ============================================================
   ORBIT — Auto-rotate when idle (before scrolling starts)
   ============================================================ */
const orbit = document.getElementById('heroOrbit');
let orbitIdleAngle = 0;
let orbitIdleTimer = null;
function idleRotate(){
  if(heroTl.scrollTrigger && heroTl.scrollTrigger.progress > 0.02) return;
  orbitIdleAngle += 120;
  gsap.to(orbit, { rotate: orbitIdleAngle, duration: 1.4, ease:'power3.inOut' });
  gsap.to('.orbit-item', { rotate: -orbitIdleAngle, duration: 1.4, ease:'power3.inOut' });
}
orbitIdleTimer = setInterval(idleRotate, 5000);
new IntersectionObserver((entries)=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      if(!orbitIdleTimer) orbitIdleTimer = setInterval(idleRotate, 5000);
    } else {
      clearInterval(orbitIdleTimer); orbitIdleTimer = null;
    }
  });
}, { threshold: 0.1 }).observe(heroEl);

/* Parallax tilt on hero product (mouse) */
const stage = document.getElementById('heroStage');
stage.addEventListener('mousemove', (e) => {
  const r = stage.getBoundingClientRect();
  const x = (e.clientX - r.left) / r.width - .5;
  const y = (e.clientY - r.top) / r.height - .5;
  gsap.to(productStack, { rotateY: x*10, rotateX: -y*10, x: x*20, y: y*20, duration:.5, ease:'power2.out' });
  gsap.to('.hero-ring', { rotate:`+=${x*0.5}`, duration:.5 });
});
stage.addEventListener('mouseleave', () => {
  gsap.to(productStack, { rotateY:0, rotateX:0, x:0, y:0, duration:.6, ease:'power2.out' });
});

/* Section reveal animations */
gsap.utils.toArray('.products .section-eyebrow, .products .section-title, .products .section-desc, .services .section-eyebrow, .services .section-title, .services .section-desc, .about .section-eyebrow, .contact .section-eyebrow').forEach(el=>{
  gsap.from(el, {
    y: 40, opacity: 0, duration: .8, ease:'power3.out',
    scrollTrigger:{ trigger: el, start:'top 85%' }
  });
});

gsap.utils.toArray('.svc').forEach((el, i)=>{
  gsap.from(el, {
    y: 60, opacity: 0, duration: .7, delay: i * 0.08, ease:'power3.out',
    scrollTrigger:{ trigger: el, start:'top 90%' }
  });
});

/* About visual parallax */
gsap.to('.about-vis img', {
  yPercent: -8,
  scrollTrigger:{ trigger:'.about', start:'top bottom', end:'bottom top', scrub:true }
});

/* CMD+K to focus search */
window.addEventListener('keydown', (e) => {
  if((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k'){
    e.preventDefault();
    const inp = document.getElementById('searchInput');
    inp.focus();
    window.scrollTo({ top: productsEl.offsetTop - 80, behavior:'smooth' });
  }
});

/* ============================================================
   CUSTOM SCROLLBAR
   ============================================================ */
const scrollbarTrack = document.getElementById('scrollbarTrack');
const scrollbarThumb = document.getElementById('scrollbarThumb');
const scrollbarLabel = document.getElementById('scrollbarLabel');

const sectionNames = {
  home: 'Home',
  products: 'Products',
  services: 'Services',
  about: 'About',
  contact: 'Contact'
};

let hideTimer = null;
let isDragging = false;

function updateScrollbar(){
  const scrollH = document.documentElement.scrollHeight - window.innerHeight;
  const scrollY = window.scrollY;
  const progress = scrollH > 0 ? scrollY / scrollH : 0;

  // Thumb height = viewport / total ratio
  const ratio = window.innerHeight / document.documentElement.scrollHeight;
  const thumbH = Math.max(40, ratio * window.innerHeight);
  const maxTop = window.innerHeight - thumbH;

  scrollbarThumb.style.height = thumbH + 'px';
  scrollbarThumb.style.top = (progress * maxTop) + 'px';

  // Find current section for label
  const y = scrollY + window.innerHeight * 0.35;
  let currentName = 'Home';
  sections.forEach(s => {
    if(s && s.offsetTop <= y) currentName = sectionNames[s.id] || s.id;
  });

  scrollbarLabel.textContent = currentName + '  ' + Math.round(progress * 100) + '%';
  scrollbarLabel.style.top = (progress * maxTop + thumbH/2 - 12) + 'px';
}

// Show label on scroll, hide after idle
function showScrollbar(){
  scrollbarLabel.classList.add('visible');
  clearTimeout(hideTimer);
  hideTimer = setTimeout(() => {
    if(!isDragging) scrollbarLabel.classList.remove('visible');
  }, 1200);
}

window.addEventListener('scroll', () => {
  updateScrollbar();
  showScrollbar();
}, { passive: true });

// Track hover shows label
scrollbarTrack.addEventListener('mouseenter', () => {
  scrollbarLabel.classList.add('visible');
});
scrollbarTrack.addEventListener('mouseleave', () => {
  if(!isDragging) scrollbarLabel.classList.remove('visible');
});

// Click on track to jump
scrollbarTrack.addEventListener('click', (e) => {
  if(e.target === scrollbarThumb) return;
  const ratio = e.clientY / window.innerHeight;
  const scrollH = document.documentElement.scrollHeight - window.innerHeight;
  window.scrollTo({ top: ratio * scrollH, behavior: 'smooth' });
});

// Drag the thumb
scrollbarThumb.addEventListener('mousedown', (e) => {
  e.preventDefault();
  isDragging = true;
  scrollbarLabel.classList.add('visible');
  const startY = e.clientY;
  const startScroll = window.scrollY;
  const scrollH = document.documentElement.scrollHeight - window.innerHeight;

  function onMove(e){
    const dy = e.clientY - startY;
    const scrollRatio = dy / window.innerHeight;
    window.scrollTo(0, startScroll + scrollRatio * scrollH);
  }
  function onUp(){
    isDragging = false;
    scrollbarLabel.classList.remove('visible');
    document.removeEventListener('mousemove', onMove);
    document.removeEventListener('mouseup', onUp);
  }
  document.addEventListener('mousemove', onMove);
  document.addEventListener('mouseup', onUp);
});

// Add section markers
function addSectionMarkers(){
  scrollbarTrack.querySelectorAll('.scrollbar-marker').forEach(m => m.remove());
  const totalH = document.documentElement.scrollHeight;
  sections.forEach(s => {
    if(!s) return;
    const marker = document.createElement('div');
    marker.className = 'scrollbar-marker';
    marker.style.top = (s.offsetTop / totalH * 100) + '%';
    scrollbarTrack.appendChild(marker);
  });
}

// Init
updateScrollbar();
addSectionMarkers();
window.addEventListener('resize', () => {
  updateScrollbar();
  addSectionMarkers();
});
</script>
</body>
</html>
