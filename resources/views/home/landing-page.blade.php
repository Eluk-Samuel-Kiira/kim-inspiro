<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="{{ $settings['meta_description'] ?? 'Kim Inspirations is a mental health and wellbeing consultancy promoting emotional, psychological and social wellbeing.' }}">
<meta name="theme-color" content="#5C2254">
<title>Kim Inspirations · {{ $settings['footer_tagline'] ?? 'Because Mental Health Matters.' }}</title>
<link rel="shortcut icon" href="{{ asset('favicon.png') }}" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,700;1,500&family=Space+Grotesk:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="preload" as="script" href="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js">
<script>document.documentElement.classList.add('js');</script>
<noscript><style>#esther-wrap{opacity:1!important}</style></noscript>

<style>
  /* =========================================================
     1. TOKENS & BASE
     ========================================================= */
  :root {
    --font: "Space Grotesk", system-ui, sans-serif;
    --brand: "Lora", Georgia, serif;
    --plum: #5C2254;
    --plum-deep: #2A0F27;
    --berry: #B45C9E;
    --blush: #F7B6D2;
    --tint: #FCEAF4;
    --ink: #2D2238;
    --paper: #FBF5F9;
    --glitch: #19C3D1;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { color: var(--ink); font-family: var(--font); overflow-x: clip; }
  body {
    background: var(--paper)
      radial-gradient(60vw 50vh at 85% 10%, rgba(247, 182, 210, .55), transparent 70%) fixed,
      radial-gradient(50vw 50vh at 0% 100%, rgba(25, 195, 209, .10), transparent 70%) fixed;
  }
  h1, h2, h3 { font-family: var(--font); font-weight: 500; line-height: 1.05; letter-spacing: -.025em; }
  em { font-style: normal; color: var(--berry); }
  a { color: inherit; text-decoration: none; }
  .brand { font-family: var(--brand); font-style: italic; font-weight: 500; letter-spacing: 0; }
  :focus-visible { outline: 2px solid var(--glitch); outline-offset: 3px; }

  .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
  .skip {
    position: fixed; left: 12px; top: -64px; z-index: 400;
    background: var(--plum); color: #fff; padding: 10px 16px; border-radius: 8px;
    font-size: 13px; transition: top .2s;
  }
  .skip:focus { top: 12px; }

  body::after {
    content: "";
    position: fixed; inset: 0; z-index: 60; pointer-events: none;
    background: repeating-linear-gradient(0deg, rgba(42, 15, 39, .03) 0 1px, transparent 1px 4px);
  }

  /* =========================================================
     2. CUSTOM CURSOR
     ========================================================= */
  .cur, .cur-r {
    position: fixed; left: 0; top: 0; pointer-events: none; z-index: 300;
    border-radius: 50%; transform: translate(-50%, -50%); display: none;
  }
  .cur { width: 8px; height: 8px; background: var(--berry); mix-blend-mode: multiply; }
  .cur-r {
    width: 44px; height: 44px; border: 1.5px solid var(--berry);
    transition: width .25s, height .25s, background .25s, border-color .25s;
  }
  .cur-r.big { width: 72px; height: 72px; background: rgba(25, 195, 209, .12); border-color: var(--glitch); }
  .cur-r.hold { width: 28px; height: 28px; background: rgba(180, 92, 158, .25); }


  .ripple {
    position: fixed; left: 0; top: 0; width: 10px; height: 10px; border-radius: 50%;
    border: 2px solid var(--glitch); pointer-events: none; z-index: 299;
    transform: translate(-50%, -50%) scale(1); animation: rip .7s ease-out forwards;
  }
  @keyframes rip { to { transform: translate(-50%, -50%) scale(9); opacity: 0; } }

  /* =========================================================
     3. STAGE & DYNAMIC HERO MEMBER
     ========================================================= */
  #stage { position: fixed; inset: 0; z-index: 1; pointer-events: none; }
  .no-webgl #stage { display: none; }

  #esther-wrap {
    position: fixed; right: 4vw; bottom: 0; height: 92vh; z-index: 2;
    perspective: 1400px; pointer-events: none; opacity: 0;
    display: flex; align-items: flex-end;
  }
  .tilt { height: 100%; will-change: transform, opacity; transform-style: preserve-3d; }
  #esther { height: 100%; width: auto; display: block; filter: drop-shadow(0 40px 60px rgba(42, 15, 39, .35)); }

  /* Dynamic member caption beside the hero figure */
  .hero-member-meta {
    position: absolute;
    right: calc(100% + 24px);
    bottom: 16vh;
    width: 230px;
    text-align: right;
    pointer-events: none;
    z-index: 6;
    opacity: 0;
    transform: translateY(10px);
    transition: opacity .8s ease, transform .8s ease;
  }
  .hero-member-meta.ready {
    opacity: 1;
    transform: none;
  }
  .hero-member-meta .role-line {
    font-size: 11px;
    letter-spacing: .22em;
    text-transform: uppercase;
    color: var(--berry);
    min-height: 1.4em;
    line-height: 1.4;
  }
  .hero-member-meta .name-line {
    margin-top: 6px;
    font-family: var(--brand);
    font-style: italic;
    font-weight: 700;
    font-size: clamp(20px, 2vw, 28px);
    line-height: 1.15;
    color: var(--plum-deep);
    min-height: 1.3em;
  }
  .hero-member-meta .caret {
    display: inline-block;
    width: .06em;
    height: .85em;
    background: var(--berry);
    margin-left: .1em;
    vertical-align: -.05em;
    animation: blink 1s steps(1) infinite;
  }

  @keyframes gl {
    0%   { clip-path: inset(12% 0 68% 0); transform: translateX(-14px); filter: drop-shadow(8px 0 0 rgba(25, 195, 209, .85)) drop-shadow(-8px 0 0 rgba(180, 92, 158, .85)); }
    25%  { clip-path: inset(58% 0 22% 0); transform: translateX(12px); }
    50%  { clip-path: inset(30% 0 45% 0); transform: translateX(-6px); }
    75%  { clip-path: inset(75% 0 5% 0);  transform: translateX(8px); }
    100% { clip-path: inset(0); transform: none; }
  }
  #esther.gl { animation: gl .5s steps(1, end); }

  .hero-inner, .card { z-index: 6; }
  .panel .box, .services h2, .contact > div, footer { position: relative; z-index: 6; }

  /* =========================================================
     4. HERO
     ========================================================= */
  .hero { position: relative; height: 180vh; }
  .hero-inner {
    position: sticky; top: 0; height: 100vh;
    display: flex; flex-direction: column; justify-content: center; padding: 0 5vw;
  }
  .hero h1 {
    font-size: clamp(38px, 5.6vw, 88px);
    min-height: 2.15em; white-space: nowrap; color: var(--plum-deep);
  }
  .caret {
    display: inline-block; width: .06em; height: .85em; background: var(--berry);
    margin-left: .08em; vertical-align: -.05em; animation: blink 1s steps(1) infinite;
  }
  @keyframes blink { 50% { opacity: 0; } }

  .hero .tag { margin-top: 22px; font-size: 13px; letter-spacing: .2em; text-transform: uppercase; color: var(--plum); }
  .hero .tag .brand { font-size: 16px; letter-spacing: .02em; text-transform: none; }
  .hero .phase { margin-top: 14px; font-size: 20px; font-weight: 300; color: var(--plum); min-height: 1.4em; }
  .cta { display: flex; gap: 14px; margin-top: 30px; flex-wrap: wrap; }

  .btn {
    padding: 14px 26px; border-radius: 999px; font-size: 12px; letter-spacing: .16em;
    text-transform: uppercase; border: 1px solid var(--plum); color: var(--plum);
    background: transparent; transition: transform .3s, text-shadow .3s, background .3s, color .3s;
    display: inline-block; cursor: pointer; font-family: var(--font);
  }
  .btn.solid { background: linear-gradient(135deg, var(--plum), var(--berry)); border-color: transparent; color: #fff; }
  .btn:hover { text-shadow: 2px 0 var(--glitch), -2px 0 var(--berry); }
  .btn:disabled { opacity: .7; cursor: progress; }

  .hero .hint {
    position: absolute; bottom: 40px; left: 5vw; font-size: 11px; letter-spacing: .25em;
    text-transform: uppercase; color: var(--plum); opacity: .7;
  }

  /* =========================================================
     5. STORY PANELS
     ========================================================= */
  .story { position: relative; }
  .panel { min-height: 60vh; display: flex; align-items: center; padding: 7vh 5vw; }
  .panel .box {
    width: 66.667%; background: rgba(251, 245, 249, .6); backdrop-filter: blur(3px);
    padding: 44px 44px 40px; border-radius: 4px; border-left: 3px solid var(--berry);
  }
  .label { font-size: 11px; letter-spacing: .32em; text-transform: uppercase; color: var(--berry); margin-bottom: 22px; }
  .panel h2 { font-size: clamp(32px, 4.2vw, 58px); color: var(--plum-deep); }
  .panel p { font-size: 17px; margin-top: 22px; color: #4F4160; font-weight: 300; line-height: 1.75; max-width: 62ch; }

  .split .w {
    display: inline-block; opacity: 0; transform: translateY(.6em);
    transition: opacity .7s, transform .7s cubic-bezier(.2, .7, .2, 1);
    transition-delay: calc(var(--i) * 38ms);
  }
  .split.in .w { opacity: 1; transform: none; }

  .ecg { width: 100%; height: 90px; display: block; margin: 18px 0 6px; }
  .ecg path {
    fill: none; stroke: var(--berry); stroke-width: 3; stroke-linecap: round;
    stroke-dasharray: 2400; stroke-dashoffset: 2400;
    transition: stroke-dashoffset 2.4s cubic-bezier(.6, 0, .2, 1);
  }
  .ecg.on path { stroke-dashoffset: 0; }

  /* =========================================================
     6. SERVICES DECK
     ========================================================= */
  .services { position: relative; height: 560vh; }
  .svc {
    position: sticky; top: 0; height: 100vh; display: flex; flex-direction: column;
    align-items: center; padding: 13vh 5vw 3vh; z-index: 6;
  }
  .services h2 { font-size: clamp(30px, 4.6vw, 66px); color: var(--plum-deep); text-align: center; margin-bottom: 1vh; }
  .deck { position: relative; flex: 1; width: 100%; min-height: 0; perspective: 1700px; }

  .card {
    position: absolute; left: 50%; top: 50%; width: min(920px, 90vw); height: min(60vh, 500px);
    padding: 5vh 5vw; display: grid; grid-template-columns: auto 1fr; gap: 4vw; align-items: center;
    background: #fff; border: 1px solid rgba(180, 92, 158, .3); border-radius: 22px;
    box-shadow: 0 40px 80px -30px rgba(42, 15, 39, .45), inset 0 0 0 9px rgba(180, 92, 158, .16);
    overflow: hidden; will-change: transform, opacity; backface-visibility: hidden; transition: filter .2s;
  }
  .card:hover { filter: saturate(1.25) hue-rotate(-6deg); }
  .card .num { font-size: clamp(70px, 9vw, 150px); font-weight: 300; color: var(--berry); line-height: .9; }
  .card h3 { font-size: clamp(24px, 2.8vw, 42px); color: var(--plum-deep); }
  .card p { margin-top: 14px; font-size: 16px; color: #4F4160; font-weight: 300; line-height: 1.7; }
  .card ul { margin-top: 14px; list-style: none; font-size: 15px; color: #4F4160; }
  .card li { padding: 6px 0 6px 22px; position: relative; border-bottom: 1px solid rgba(92, 34, 84, .12); }
  .card li::before {
    content: ""; position: absolute; left: 0; top: 50%; width: 8px; height: 8px;
    margin-top: -4px; border-radius: 50%; background: var(--berry);
  }
  .card::after {
    content: ""; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px;
    border-radius: 50%; background: radial-gradient(circle, rgba(247, 182, 210, .5), transparent 70%);
    pointer-events: none;
  }

  .card.purple {
    border-color: rgba(247, 182, 210, .35); color: #fff;
    background: linear-gradient(135deg, #5C2254, #8A3F7C);
    box-shadow: 0 40px 80px -30px rgba(42, 15, 39, .55), inset 0 0 0 9px rgba(247, 182, 210, .22);
  }
  .card.purple h3 { color: #fff; }
  .card.purple p, .card.purple ul { color: rgba(255, 255, 255, .9); }
  .card.purple .num { color: var(--blush); }
  .card.purple li { border-bottom-color: rgba(255, 255, 255, .2); }
  .card.purple li::before { background: var(--blush); }
  .card.purple::after { background: radial-gradient(circle, rgba(255, 255, 255, .16), transparent 70%); }

  .pager {
    display: flex; gap: 10px; align-items: center; padding-top: 1vh; font-size: 11px;
    letter-spacing: .25em; text-transform: uppercase; color: var(--plum);
  }
  .pager i { width: 10px; height: 10px; border-radius: 50%; border: 1.5px solid var(--berry); transition: background .3s, transform .3s; }
  .pager i.on { background: var(--berry); transform: scale(1.3); }
  .pager span { margin-left: 10px; opacity: .7; }

  /* =========================================================
     7. TEAM
     ========================================================= */
  .team { position: relative; z-index: 3; padding: 14vh 5vw 18vh; background: var(--plum-deep); color: #fff; overflow: hidden; }
  .team::before {
    content: ""; position: absolute; inset: 0; pointer-events: none;
    background:
      radial-gradient(50vw 50vh at 90% 0%, rgba(180, 92, 158, .35), transparent 70%),
      radial-gradient(40vw 40vh at 0% 100%, rgba(25, 195, 209, .12), transparent 70%);
  }
  .team > * { position: relative; }
  .team .wm { position: absolute; right: -4vw; bottom: -6vh; width: min(38vw, 420px); opacity: .1; pointer-events: none; z-index: 0; }
  .team h2 { font-size: clamp(40px, 6vw, 96px); margin-bottom: 8vh; max-width: 12ch; z-index: 1; }
  .people { display: grid; grid-template-columns: 1fr 1fr; gap: 5vw; max-width: 1000px; perspective: 1400px; z-index: 1; }
  .person {
    padding: 18px 18px 26px; border-radius: 12px; background: linear-gradient(160deg, #3C1737, #2E1030);
    border: 1px solid rgba(247, 182, 210, .25); box-shadow: 0 50px 80px -30px rgba(0, 0, 0, .6);
    transform-style: preserve-3d; transition: transform .5s ease-out;
  }
  .person .photo {
    aspect-ratio: 4/5; border-radius: 8px; overflow: hidden;
    background: linear-gradient(160deg, var(--berry), var(--plum)); transform: translateZ(30px);
  }
  .person .photo img { width: 100%; height: 100%; object-fit: cover; object-position: 50% 15%; display: block; }
  .person .photo span { display: grid; place-items: center; height: 100%; font-size: 96px; font-weight: 300; color: var(--blush); }
  .person h3 { font-size: clamp(24px, 2.6vw, 36px); margin: 22px 6px 0; transform: translateZ(50px); }
  .person .role {
    color: var(--blush); font-size: 12px; letter-spacing: .2em; text-transform: uppercase;
    margin: 8px 6px 0; transform: translateZ(40px);
  }

  /* =========================================================
     8. VOICES / TESTIMONIALS
     ========================================================= */
  .voices { position: relative; z-index: 6; padding: 12vh 5vw; }
  .vwrap { display: grid; grid-template-columns: 1fr 1.15fr; gap: 5vw; align-items: center; max-width: 1300px; margin: 0 auto; }
  .vleft { perspective: 1400px; }
  .vphoto {
    position: relative; border-radius: 20px; border: 6px solid #fff;
    box-shadow: 0 50px 80px -30px rgba(42, 15, 39, .5); transform-style: preserve-3d;
    transition: transform .5s ease-out; background: linear-gradient(160deg, var(--berry), var(--plum)); min-height: 300px;
  }
  .vphoto img { width: 100%; display: block; border-radius: 14px; }

  .pin {
    position: absolute; width: 34px; height: 34px; margin: -17px 0 0 -17px; border-radius: 50%;
    border: 2px solid #fff; background: rgba(92, 34, 84, .6); color: #fff; font: 500 12px var(--font);
    cursor: pointer; transform: translateZ(40px); transition: background .3s, transform .4s, box-shadow .3s;
  }
  .pin::after {
    content: ""; position: absolute; inset: -8px; border-radius: 50%;
    border: 2px solid var(--blush); animation: pulse 2s ease-out infinite;
  }
  @keyframes pulse { 0% { transform: scale(.7); opacity: .9; } 100% { transform: scale(1.4); opacity: 0; } }
  .pin.on { background: var(--berry); transform: translateZ(70px) scale(1.25); box-shadow: 0 0 0 6px rgba(247, 182, 210, .55); }

  .vcap { margin-top: 16px; text-align: center; font-size: 11px; letter-spacing: .25em; text-transform: uppercase; color: var(--plum); }
  .voices h2 { font-size: clamp(30px, 4vw, 56px); color: var(--plum-deep); max-width: 16ch; }
  .vdeck { position: relative; height: clamp(310px, 44vh, 380px); perspective: 1500px; margin-top: 28px; touch-action: pan-y; }

  .t-card {
    position: absolute; left: 50%; top: 0; width: min(440px, 80%); height: 100%; padding: 30px;
    border-radius: 20px; background: #fff; border: 1px solid rgba(180, 92, 158, .3);
    box-shadow: 0 40px 70px -30px rgba(42, 15, 39, .45);
    display: flex; flex-direction: column; justify-content: space-between;
    transition: transform .8s cubic-bezier(.2, .7, .2, 1), opacity .6s; backface-visibility: hidden;
  }
  .t-card .qm { font-family: var(--brand); font-size: 72px; line-height: .6; color: var(--berry); height: 34px; }
  .t-card blockquote { font-size: clamp(15px, 1.25vw, 18px); line-height: 1.65; font-weight: 300; color: #4F4160; overflow: auto; }
  .t-card strong { display: block; font-size: 18px; font-weight: 500; color: var(--plum-deep); }
  .t-card .who span { font-size: 12px; letter-spacing: .16em; text-transform: uppercase; color: var(--berry); }
  .t-card.on { background: linear-gradient(135deg, #5C2254, #8A3F7C); border-color: rgba(247, 182, 210, .35); }
  .t-card.on .qm, .t-card.on .who span { color: var(--blush); }
  .t-card.on blockquote { color: rgba(255, 255, 255, .92); }
  .t-card.on strong { color: #fff; }

  .vctl { display: flex; align-items: center; gap: 16px; margin-top: 22px; justify-content: center; }
  .vctl button {
    width: 44px; height: 44px; border-radius: 50%; border: 1px solid var(--plum);
    background: transparent; color: var(--plum); font-size: 18px; cursor: pointer; transition: background .3s, color .3s;
  }
  .vctl button:hover { background: var(--plum); color: #fff; }
  .vdots { display: flex; gap: 10px; }
  .vdots i { width: 10px; height: 10px; border-radius: 50%; border: 1.5px solid var(--berry); transition: background .3s, transform .3s; }
  .vdots i.on { background: var(--berry); transform: scale(1.3); }

  /* =========================================================
     9. CONTACT & FOOTER
     ========================================================= */
  .contact { position: relative; min-height: 90vh; display: grid; place-items: center; text-align: center; padding: 12vh 5vw; }
  .contact h2 { font-size: clamp(40px, 6.2vw, 100px); color: var(--plum-deep); max-width: 14ch; margin: 0 auto; }
  .contact-brand { justify-content: center; margin: 0 auto 26px; }
  .contact-brand .logo-mark { height: 64px; }
  .contact-brand .brand-word { font-size: clamp(24px, 3vw, 34px); }

  .links { margin-top: 6vh; display: flex; gap: 3vw; justify-content: center; align-items: center; flex-wrap: wrap; font-size: 18px; }
  .links a { border-bottom: 2px solid var(--berry); padding-bottom: 6px; transition: color .3s, transform .3s; display: inline-block; }
  .links a:hover { color: var(--berry); }

  footer {
    padding: 30px 5vw; display: flex; justify-content: space-between; align-items: center;
    gap: 12px; flex-wrap: wrap; font-size: 13px; color: #7A6B85;
  }
  footer .footer-brand { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
  footer .brand-lockup { gap: 8px; }
  footer .brand-lockup .logo-mark { height: 50px; }
  footer .footer-copy { font-size: 13px; color: #7A6B85; }
  .mag { transition: transform .35s cubic-bezier(.2, .7, .2, 1); }

  /* =========================================================
     10. BOOKING MODAL & TOAST
     ========================================================= */
  .booking-modal-backdrop {
    position: fixed; inset: 0; background: rgba(42, 15, 39, .65);
    backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); z-index: 200;
    display: flex; align-items: center; justify-content: center; padding: 20px;
    opacity: 0; visibility: hidden; transition: opacity .3s ease, visibility .3s ease;
  }
  .booking-modal-backdrop.open { opacity: 1; visibility: visible; }
  .booking-modal {
    position: relative; width: min(680px, 100%); max-height: 90vh; overflow-y: auto;
    background: var(--paper); color: var(--ink); border-radius: 20px; padding: 36px 32px 28px;
    box-shadow: 0 40px 90px -20px rgba(42, 15, 39, .6); border: 1px solid rgba(180, 92, 158, .25);
    transform: translateY(20px) scale(.97); transition: transform .35s cubic-bezier(.2, .7, .2, 1);
  }
  .booking-modal-backdrop.open .booking-modal { transform: none; }
  .booking-modal-close {
    position: absolute; top: 14px; right: 18px; background: transparent; border: none;
    font-size: 30px; line-height: 1; color: var(--plum); cursor: pointer;
  }
  .booking-modal-header { margin-bottom: 22px; }
  .booking-modal-header .label { margin-bottom: 8px; }
  .booking-modal-header h3 { font-size: clamp(24px, 3vw, 32px); color: var(--plum-deep); margin-bottom: 6px; }
  .booking-modal-header p { font-size: 14px; color: #5E506E; font-weight: 300; }

  .booking-form { display: flex; flex-direction: column; gap: 14px; }
  .bf-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .bf-group { display: flex; flex-direction: column; gap: 6px; }
  .bf-group label { font-size: 11px; letter-spacing: .14em; text-transform: uppercase; font-weight: 500; color: var(--plum); }
  .bf-group input, .bf-group select, .bf-group textarea {
    width: 100%; padding: 11px 14px; border-radius: 10px; border: 1px solid rgba(92, 34, 84, .22);
    background: #fff; font-family: var(--font); font-size: 14px; color: var(--ink); outline: none;
    transition: border-color .25s, box-shadow .25s;
  }
  .bf-group input:focus, .bf-group select:focus, .bf-group textarea:focus {
    border-color: var(--berry); box-shadow: 0 0 0 3px rgba(180, 92, 158, .18);
  }
  .bf-group [aria-invalid="true"] { border-color: #C0392B; }
  .bf-status { font-size: 13px; color: #A83227; background: #FDECEA; border-radius: 10px; padding: 10px 14px; }
  .bf-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px; }
  .hp { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }

  .toast {
    position: fixed; left: 50%; bottom: 28px; z-index: 250; max-width: min(520px, 90vw);
    transform: translate(-50%, 30px); opacity: 0; pointer-events: none;
    background: var(--plum-deep); color: #fff; padding: 16px 22px; border-radius: 14px;
    font-size: 14px; line-height: 1.5; box-shadow: 0 30px 60px -20px rgba(42, 15, 39, .6);
    border-left: 4px solid var(--blush); transition: opacity .4s, transform .4s;
  }
  .toast.show { opacity: 1; transform: translate(-50%, 0); }

  /* =========================================================
     11. RESPONSIVE
     ========================================================= */
  @media (max-width: 1100px) {
    .hero-member-meta { display: none; }
  }

  @media (max-width: 980px) {
    .panel .box { width: 84%; }
    .vwrap { grid-template-columns: 1fr; gap: 30px; }
    .vphoto { max-width: 560px; margin: 0 auto; }
    .card { gap: 3vw; padding: 5vh 6vw; }
  }

  @media (max-width: 860px) {
    .hero-inner { justify-content: flex-start; padding-top: 17vh; }
    .hero h1 { font-size: clamp(32px, 9.4vw, 52px); min-height: 2.1em; line-height: 1.02; }
    .hero .tag { margin-top: 6px; font-size: 11px; }
    .hero .phase { font-size: 17px; margin-top: 10px; }
    .cta { margin-top: 18px; }
    .btn { padding: 12px 20px; }
    .hero .hint { display: none; }
    #esther-wrap { height: 50vh; left: 0; right: 0; bottom: 9vh; display: flex; justify-content: center; }
    .hero { height: 135vh; }

    .voices { padding: 8vh 5vw; }
    .vdeck { height: 350px; }
    .pin { width: 28px; height: 28px; margin: -14px 0 0 -14px; font-size: 11px; }

    .panel { min-height: auto; padding: 5vh 5vw; }
    .panel .box { width: 100%; padding: 28px 22px; }

    .services { height: 480vh; }
    .svc { padding-top: 11vh; }
    .card { grid-template-columns: 1fr; height: min(66vh, 560px); padding: 7vh 7vw 6vh; gap: 6px; align-content: center; }
    .card .num { font-size: 60px; }
    .pager span { display: none; }

    .people { grid-template-columns: 1fr; }
    .team .wm { width: 60vw; }
    footer { justify-content: center; text-align: center; }
  }

  @media (max-width: 600px) {
    .bf-row { grid-template-columns: 1fr; }
    .booking-modal { padding: 28px 20px 22px; }
  }

  @media (prefers-reduced-motion: reduce) {
    * { transition: none !important; animation: none !important; }
  }
</style>
</head>
<body>

@php
  // --- Dynamic values with safe defaults ---
  $heroHeadline = $settings['hero_headline'] ?? "Because mental\nhealth matters...";
  $heroLabel    = trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('/<br\s*\/?>/i', ' ', $heroHeadline))));

  $heroSubtext  = $settings['hero_subtext'] ?? 'Mental health & wellbeing';
  $heroBtnPri   = $settings['hero_btn_primary'] ?? 'Book Now';
  $heroBtnSec   = $settings['hero_btn_secondary'] ?? 'Our services';

  $phase1 = $settings['hero_phase_1'] ?? 'Stress scatters the mind.';
  $phase2 = $settings['hero_phase_2'] ?? 'Awareness gathers the pieces.';
  $phase3 = $settings['hero_phase_3'] ?? 'Support brings it into shape.';
  $phase4 = $settings['hero_phase_4'] ?? 'Balance: a mind at ease.';

  $heartbeatLabel = $settings['heartbeat_label'] ?? 'Our heartbeat';
  $heartbeatTitle = $settings['heartbeat_title'] ?? 'Promoting mental wellbeing, inspiring healthier lives.';
  $heartbeatDesc  = $settings['heartbeat_description'] ?? 'Kim Inspirations is a mental health and wellbeing consultancy committed to promoting emotional, psychological and social wellbeing among individuals, organisations and communities.';

  $approachLabel = $settings['approach_label'] ?? 'Our approach';
  $approachTitle = $settings['approach_title'] ?? 'Awareness. Prevention. Support. Empowerment.';
  $approachDesc  = $settings['approach_description'] ?? '<p>Four principles that guide every programme we design, from the first conversation to lasting resilience.</p>';

  $servicesTitle = $settings['services_title'] ?? 'What we do';
  $servicesHint  = $settings['services_hint'] ?? 'Scroll to deal the next card';

  $teamTitle = $settings['team_title'] ?? 'The people behind the work';

  $voicesLabel   = $settings['voices_label'] ?? 'Voices';
  $voicesTitle   = $settings['voices_title'] ?? 'Healthier minds, in their own words.';
  $voicesCaption = $settings['voices_caption'] ?? 'Tap a face to hear their story';

  $ctaHeadlineRaw = $settings['cta_headline'] ?? "Let's create healthier minds and better lives together.";
  $ctaHeadline    = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($ctaHeadlineRaw), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

  $ctaHighlight = $settings['cta_highlight'] ?? 'better lives';
  $ctaHighlight = trim(strip_tags($ctaHighlight));

  // Final CTA — render editor content as-is (untouched)
  $ctaHeadline = $settings['cta_headline'] ?? "Let's create healthier minds and better lives together.";
  $ctaHighlight = trim((string) ($settings['cta_highlight'] ?? 'better lives'));

  $ctaRendered = $ctaHeadline;
  if ($ctaHighlight !== '' && stripos($ctaRendered, '<em>') === false) {
      $ctaRendered = str_ireplace($ctaHighlight, '<em>' . $ctaHighlight . '</em>', $ctaRendered);
  }

  $footerTagline = $settings['footer_tagline'] ?? 'Because Mental Health Matters.';

  $contactPhone    = $settings['contact_phone'] ?? '+256 751 805 111';
  $contactWhatsApp = $settings['contact_whatsapp'] ?? '+256 785 299 824';
  $contactEmail    = $settings['contact_email'] ?? 'benkconsult@gmail.com';

  $telPhone   = str_replace(' ', '', $contactPhone);
  $waPhone    = str_replace([' ', '+'], '', $contactWhatsApp);

  // --- Dynamic Hero Member (Business Support Officer) ---
  $heroMember = $heroMember ?? $team->first(function ($m) {
      return stripos($m->role, 'business support') !== false
          || stripos($m->role, 'support officer') !== false;
  }) ?? $team->first();

  $heroPhoto = null;
  if ($heroMember && $heroMember->image_path) {
      $heroPhoto = str_starts_with($heroMember->image_path, 'team/')
          ? asset('storage/' . $heroMember->image_path)
          : asset($heroMember->image_path);
  }
@endphp

<a class="skip" href="#story">Skip to content</a>


{{-- Reusable header: logo + Kim Inspirations lockup --}}
@include('layouts.partials.site-header')

<div id="stage" aria-hidden="true"></div>

<div id="esther-wrap" aria-hidden="true">
  @if($heroMember)
    <div class="hero-member-meta" id="heroMemberMeta">
      <div class="role-line" id="heroMemberRole" data-text="Our {{ $heroMember->role }}"></div>
      <div class="name-line" id="heroMemberName" data-text="{{ $heroMember->name }}"></div>
    </div>
  @endif
  <div class="tilt" id="tilt">
    <img id="esther"
         src="{{ $heroPhoto ?? asset('assets/esther.png') }}"
         alt="{{ $heroMember->name ?? 'Kim Inspirations Team' }}"
         onerror="this.closest('#esther-wrap').remove()">
  </div>
</div>

<section class="hero" id="hero">
  <div class="hero-inner">
    <h1 id="headline" aria-label="{{ $heroLabel }}"></h1>
    <div class="tag">{{ $heroSubtext }}</div>
    <div class="phase" id="phase" aria-live="off">{{ $phase1 }}</div>
    <div class="cta">
      <button type="button" class="btn solid mag" data-open-booking>{{ $heroBtnPri }}</button>
      <a class="btn mag" href="#services">{{ $heroBtnSec }}</a>
    </div>
    <div class="hint">Scroll · move · press and hold</div>
  </div>
</section>

<main class="story" id="story">
  <section class="panel">
    <div class="box">
      <div class="label">{{ $heartbeatLabel }}</div>
      <h2 class="split">{{ $heartbeatTitle }}</h2>
      <svg class="ecg" id="ecg" viewBox="0 0 1000 90" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 45 L180 45 L200 45 L215 10 L230 80 L245 45 L400 45 L420 45 L436 6 L452 84 L468 45 L620 45 L640 45 L650 38 L670 47 L690 43 L1000 43"/>
      </svg>
      <p class="split">{!! $heartbeatDesc !!}</p>
    </div>
  </section>

  <section class="panel">
    <div class="box">
      <div class="label">{{ $approachLabel }}</div>
      <h2 class="split">{{ $approachTitle }}</h2>
      <div class="split">
        {!! $approachDesc !!}
      </div>
    </div>
  </section>

  <section class="services" id="services">
    <div class="svc">
      <h2 class="split">{{ $servicesTitle }}</h2>
      <div class="deck">
        @foreach($services as $index => $service)
          <article class="card {{ $service->theme === 'purple' ? 'purple' : '' }}">
            <div class="num" aria-hidden="true">0{{ $index + 1 }}</div>
            <div>
              <h3>{{ $service->title }}</h3>
              <p>{{ $service->description }}</p>
              @if($service->features && count($service->features) > 0)
                <ul>
                  @foreach($service->features as $feature)
                    <li>{{ $feature }}</li>
                  @endforeach
                </ul>
              @endif
            </div>
          </article>
        @endforeach
      </div>
      <div class="pager" aria-hidden="true">
        @foreach($services as $index => $service)
          <i class="{{ $index === 0 ? 'on' : '' }}"></i>
        @endforeach
        <span>{{ $servicesHint }}</span>
      </div>
    </div>
  </section>

  <section class="team" id="team">
    <img class="wm" src="{{ asset('assets/kim_logo_circle_slogan_lora_white.png') }}" alt="">
    <h2 class="split">{{ $teamTitle }}</h2>
    <div class="people">
      @foreach($team->unique(fn ($m) => mb_strtolower(trim($m->name)))->values() as $member)
        <div class="person" data-tilt>
          <div class="photo">
            @if($member->image_path)
              @if(str_starts_with($member->image_path, 'team/'))
                <img src="{{ asset('storage/'.$member->image_path) }}" alt="{{ $member->name }}" loading="lazy">
              @else
                <img src="{{ asset($member->image_path) }}" alt="{{ $member->name }}" loading="lazy">
              @endif
            @else
              <span aria-hidden="true">{{ mb_substr($member->name, 0, 1) }}</span>
            @endif
          </div>
          <h3>{{ $member->name }}</h3>
          <div class="role">{{ $member->role }}</div>
        </div>
      @endforeach
    </div>
  </section>

  @if($testimonials->count() > 0)
  <section class="voices" id="voices" aria-label="Testimonials">
    <div class="vwrap">
      <div class="vleft">
        <div class="vphoto" data-tilt>
          <img src="{{ asset('assets/testimonials.png') }}" alt="Smiling members of our community" loading="lazy" onerror="this.remove()">
          @php $total = max($testimonials->count(), 1); @endphp
          @foreach($testimonials as $index => $testimonial)
            @php
              $left = $total > 1 ? 14 + ($index * (72 / ($total - 1))) : 50;
              $top  = 38 + ($index % 2 === 0 ? -8 : 8) + (($index % 3) * 4);
              $left = max(10, min(90, $left));
              $top  = max(12, min(88, $top));
            @endphp
            <button class="pin" type="button"
                    style="left:{{ $left }}%; top:{{ $top }}%;"
                    data-i="{{ $index }}"
                    aria-label="Testimony {{ $index + 1 }}">
              {{ $index + 1 }}
            </button>
          @endforeach
        </div>
        <div class="vcap">{{ $voicesCaption }}</div>
      </div>

      <div class="vright">
        <div class="label">{{ $voicesLabel }}</div>
        <h2 class="split">{{ $voicesTitle }}</h2>
        <div class="vdeck" id="vdeck" role="group" aria-roledescription="carousel" aria-label="Client testimonials"></div>
        <div class="vctl">
          <button type="button" id="vprev" aria-label="Previous testimonial">←</button>
          <div class="vdots" id="vdots" aria-hidden="true"></div>
          <button type="button" id="vnext" aria-label="Next testimonial">→</button>
        </div>
      </div>
    </div>
  </section>
  @endif

  <section class="contact" id="contact">
    <div class="contact-inner">
      <div class="contact-cta">
        <h2 class="split">{!! $ctaRendered !!}</h2>
        <div class="links">
          <button type="button" class="btn solid mag" data-open-booking>{{ $heroBtnPri }}</button>
          <a class="mag" href="tel:{{ $telPhone }}">{{ $contactPhone }}</a>
          <a class="mag" href="https://wa.me/{{ $waPhone }}" rel="noopener">WhatsApp {{ $contactWhatsApp }}</a>
          <a class="mag" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
        </div>
      </div>

      <div class="contact-brand-wrap">
        <a href="#hero" class="brand-lockup contact-brand" aria-label="Kim Inspirations">
          <img class="logo-mark logo-c" src="{{ asset('assets/logo.png') }}" alt="Kim Inspirations Logo">
          <span class="brand-word">Kim Inspirations</span>
        </a>
      </div>
    </div>
  </section>

  <style>
    .contact {
      position: relative;
      display: grid;
      place-items: center;
      text-align: center;
      padding: 10vh 5vw 4vh;
    }

    .contact-inner {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 4vh;
      width: 100%;
      max-width: 900px;
    }

    .contact-cta {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .contact-cta .links {
      margin-top: 4vh;
    }

    .contact-brand-wrap {
      margin-top: 1vh;
      margin-bottom: 0;
    }

    .contact-brand {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 20px !important;      /* desktop gap between logo & text */
    }

    .contact-brand .logo-mark {
      height: 96px;
      width: auto;
      margin: 0 !important;
    }

    .contact-brand .brand-word {
      font-size: clamp(32px, 4vw, 52px);
      line-height: 1;
      margin: 0 !important;      /* removed negative margin */
    }

    @media (max-width: 640px) {
      .contact {
        padding: 8vh 5vw 2vh;
      }

      .contact-inner {
        gap: 3vh;
      }

      .contact-brand {
        gap: 14px !important;    /* visible gap on mobile too */
      }

      .contact-brand .logo-mark {
        height: 56px;            /* was 96px — too big on phones */
      }

      .contact-brand .brand-word {
        font-size: clamp(22px, 6vw, 28px);
        margin: 0 !important;    /* removed margin-left: -6px */
      }
    }

    footer {
      padding-top: 12px;
      padding-bottom: 24px;
    }
  </style>

  <footer>
    <div class="footer-brand">
      <span class="footer-copy">© {{ date('Y') }} Kim Inspirations. All rights reserved.</span>
    </div>
    <div>{{ $footerTagline }}</div>
  </footer>

</main>

{{-- Booking Modal --}}
<div class="booking-modal-backdrop" id="bookingModalBackdrop" aria-hidden="true">
  <div class="booking-modal" role="dialog" aria-modal="true" aria-labelledby="bookingModalTitle">
    <button type="button" class="booking-modal-close" data-close-booking aria-label="Close">&times;</button>

    <div class="booking-modal-header">
      <div class="label">Request a Session</div>
      <h3 id="bookingModalTitle">Book a Consultation</h3>
      <p>Fill in your details below and our team will get back to you shortly.</p>
    </div>

    <form id="bookingForm" class="booking-form" novalidate>
      @csrf
      <div class="hp" aria-hidden="true">
        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
      </div>

      <div class="bf-row">
        <div class="bf-group">
          <label for="full_name">Full Name *</label>
          <input type="text" id="full_name" name="full_name" required autocomplete="name" placeholder="Your full name">
        </div>
        <div class="bf-group">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email" required autocomplete="email" placeholder="you@example.com">
        </div>
      </div>

      <div class="bf-row">
        <div class="bf-group">
          <label for="phone">Phone Number *</label>
          <input type="tel" id="phone" name="phone" required autocomplete="tel" placeholder="+256 7XX XXX XXX">
        </div>
        <div class="bf-group">
          <label for="organization">Organization (Optional)</label>
          <input type="text" id="organization" name="organization" autocomplete="organization" placeholder="Company / Organisation">
        </div>
      </div>

      <div class="bf-row">
        <div class="bf-group">
          <label for="service_interested_in">Service Interested In</label>
          <select id="service_interested_in" name="service_interested_in">
            <option value="">General Inquiry</option>
            @foreach($services as $service)
              <option value="{{ $service->title }}">{{ $service->title }}</option>
            @endforeach
          </select>
        </div>
        <div class="bf-group">
          <label for="preferred_date">Preferred Date (Optional)</label>
          <input type="date" id="preferred_date" name="preferred_date" min="{{ date('Y-m-d') }}">
        </div>
      </div>

      <div class="bf-group">
        <label for="message">Message (Optional)</label>
        <textarea id="message" name="message" rows="3" maxlength="2000" placeholder="Tell us briefly how we can help..."></textarea>
      </div>

      <p class="bf-status" id="bfStatus" role="alert" hidden></p>

      <div class="bf-actions">
        <button type="button" class="btn" data-close-booking>Cancel</button>
        <button type="submit" class="btn solid" id="bookingSubmitBtn">
          <span class="btn-text">Submit Request</span>
          <span class="btn-loading" style="display:none;">Submitting...</span>
        </button>
      </div>
    </form>
  </div>
</div>

<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
(function () {
  'use strict';

  /* =========================================================
     1. CONFIG
     ========================================================= */
  const CONFIG = {
    headline: @json($heroHeadline),
    testimonials: @json($testimonials),
    bookingUrl: @json(route('bookings.store')),
    csrf: @json(csrf_token()),

    typing:  { startDelay: 400, minMs: 70, jitterMs: 50, eraseMs: 22, restartMs: 600, cycleMs: 30000, minHoldMs: 2000 },
    field:   { maxDPR: 2 },
    quality: { slowFrameSec: 0.034, slowFramesToDegrade: 45 },
    phases:  [
      [0,   @json($phase1)],
      [.35, @json($phase2)],
      [.65, @json($phase3)],
      [.9,  @json($phase4)]
    ],
    carousel: { autoMs: 6500, idleMs: 9000, swipePx: 40 },
    hoverSelector: 'a,button,.card,.pin,.t-card,.person,[role="button"]'
  };

  /* =========================================================
     2. ENVIRONMENT & HELPERS
     ========================================================= */
  const ENV = {
    RM: matchMedia('(prefers-reduced-motion: reduce)').matches,
    FINE: matchMedia('(hover: hover) and (pointer: fine)').matches,
    LOW: (navigator.hardwareConcurrency || 8) <= 4,
    isMobile: () => innerWidth < 860
  };
  ENV.CURSOR = ENV.FINE && !ENV.RM;

  const $ = s => document.querySelector(s);
  const $$ = s => Array.from(document.querySelectorAll(s));
  const clamp = (v, a, b) => Math.min(Math.max(v, a), b);
  const ease = x => x < .5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2;
  const ESC = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
  const esc = s => String(s).replace(/[&<>"']/g, ch => ESC[ch]);
  const now = (function () { const t0 = performance.now(); return () => (performance.now() - t0) / 1000; })();


  const S = {
    hp: 0, prevHp: 0, lastY: scrollY,
    gl: 0, calm: 0,
    mx: 0, my: 0,
    tx: 9, ty: 9,
    smx: 9, smy: 9,
    clickAt: -99, holdT: 0, holdA: 0,
    px: innerWidth / 2, py: innerHeight / 2, rx: innerWidth / 2, ry: innerHeight / 2,
    lx: 0, ly: 0, releaseTimer: 0
  };

  /* =========================================================
     3. TYPEWRITER HEADLINE
     ========================================================= */
  (function typewriter() {
    const el = $('#headline');
    const FALLBACK = 'Because mental\nhealth matters...';

    const decode = s => { const t = document.createElement('textarea'); t.innerHTML = s; return t.value; };
    const FULL = decode(
      String(CONFIG.headline || '').replace(/<br\s*\/?>/gi, '\n').replace(/<[^>]*>/g, '')
    ).replace(/\r/g, '').trim() || FALLBACK;

    function draw(n) {
      const lines = FULL.slice(0, n).split('\n');
      let html = '';
      lines.forEach((line, i) => {
        html += i === 1 ? '<em>' + esc(line) + '</em>' : esc(line);
        if (i < lines.length - 1) html += '<br>';
      });
      el.innerHTML = html + '<i class="caret" aria-hidden="true"></i>';
    }

    if (ENV.RM) { draw(FULL.length); return; }

    const T = CONFIG.typing;
    let n = 0, t0 = 0;

    function type() {
      if (n === 0) t0 = performance.now();
      draw(++n);
      if (n < FULL.length) setTimeout(type, T.minMs + Math.random() * T.jitterMs);
      else setTimeout(erase, Math.max(T.minHoldMs, T.cycleMs - (performance.now() - t0)));
    }
    function erase() {
      draw(--n);
      if (n > 0) setTimeout(erase, T.eraseMs);
      else setTimeout(type, T.restartMs);
    }

    draw(0);
    setTimeout(type, T.startDelay);
  })();

  /* =========================================================
     3b. HERO MEMBER CAPTION TYPEWRITER
     ========================================================= */
  (function heroMemberTypewriter() {
    const meta = document.getElementById('heroMemberMeta');
    const roleEl = document.getElementById('heroMemberRole');
    const nameEl = document.getElementById('heroMemberName');
    if (!meta || !roleEl || !nameEl) return;

    const ROLE = roleEl.dataset.text || '';
    const NAME = nameEl.dataset.text || '';

    function typeInto(el, text, speed, done) {
      let i = 0;
      el.innerHTML = '<i class="caret" aria-hidden="true"></i>';
      const step = () => {
        if (i < text.length) {
          el.innerHTML = esc(text.slice(0, ++i)) + '<i class="caret" aria-hidden="true"></i>';
          setTimeout(step, speed);
        } else if (done) {
          done();
        }
      };
      if (ENV.RM) { el.textContent = text; if (done) done(); return; }
      step();
    }

    if (ENV.RM) {
      meta.classList.add('ready');
      roleEl.textContent = ROLE;
      nameEl.textContent = NAME;
      return;
    }

    setTimeout(() => {
      meta.classList.add('ready');
      typeInto(roleEl, ROLE, 45, () => {
        typeInto(nameEl, NAME, 65, () => {
          setTimeout(() => {
            roleEl.querySelector('.caret')?.remove();
            nameEl.querySelector('.caret')?.remove();
          }, 3000);
        });
      });
    }, 900);
  })();

  /* =========================================================
     4. 3D BACKGROUND (flowing silk shader)
     ========================================================= */
  const field = (function createField() {
    if (typeof THREE === 'undefined') return null;

    let R;
    try {
      R = new THREE.WebGLRenderer({ antialias: false, alpha: true, powerPreference: 'high-performance' });
    } catch (err) { return null; }
    if (!R || !R.getContext()) return null;

    const root = document.documentElement;
    const startDPR = (ENV.isMobile() || ENV.LOW) ? 1 : Math.min(devicePixelRatio || 1, CONFIG.field.maxDPR);
    let lost = false, level = 0, maxScroll = 1, tick = 0;

    R.setPixelRatio(startDPR);
    R.setSize(innerWidth, innerHeight);
    R.domElement.setAttribute('aria-hidden', 'true');
    $('#stage').appendChild(R.domElement);

    R.domElement.addEventListener('webglcontextlost', e => { e.preventDefault(); lost = true; root.classList.add('no-webgl'); });
    R.domElement.addEventListener('webglcontextrestored', () => { lost = false; root.classList.remove('no-webgl'); });

    const scene = new THREE.Scene();
    const cam = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1);

    const U = {
      uTime: { value: 0 }, uCalm: { value: 0 }, uGl: { value: 0 }, uHold: { value: 0 },
      uProg: { value: 0 }, uAsp: { value: innerWidth / innerHeight }, uClickT: { value: 99 },
      uMouse: { value: new THREE.Vector2(9, 9) },
      uClick: { value: new THREE.Vector2(9, 9) }
    };

    const VS = `
      varying vec2 vUv;
      void main(){ vUv=uv; gl_Position=vec4(position.xy,0.,1.); }`;

    const FS = `
      precision highp float;
      uniform float uTime,uCalm,uGl,uHold,uProg,uAsp,uClickT;
      uniform vec2 uMouse,uClick;
      varying vec2 vUv;

      float hash(float n){ return fract(sin(n*91.7)*43758.5); }

      float silk(vec2 p,float t,float amp){
        vec2 q=p;
        q+=amp*vec2(sin(p.y*1.7+t),cos(p.x*1.3-t*.8));
        q+=amp*.55*vec2(sin(q.y*3.1-t*1.2),cos(q.x*2.7+t));
        return sin(q.x*2.2+q.y*1.6+t*.6)*.5+sin(q.x*4.3-q.y*3.1-t*.9)*.25+sin(length(q)*3.-t*.5)*.25;
      }

      void main(){
        vec2 ps=(vUv-.5)*vec2(uAsp,1.)*2.;
        vec2 p=ps;

        float ang=uProg*.9, ca=cos(ang), sa=sin(ang);
        p.y+=uProg*2.4;
        p=mat2(ca,-sa,sa,ca)*p;

        vec2 m=uMouse*vec2(uAsp,1.);
        float near=exp(-dot(ps-m,ps-m)*2.2);
        p+=normalize(ps-m+vec2(.0001))*near*.12;

        vec2 q=ps-uClick*vec2(uAsp,1.);
        float ring=exp(-pow((length(q)-uClickT*1.6)/.12,2.))*(1.-smoothstep(0.,1.4,uClickT));
        p+=normalize(q+vec2(.0001))*ring*.15;

        float row=floor(ps.y*28.);
        float r=hash(row+floor(uTime*14.));
        p.x+=step(.82,r)*(r-.82)*uGl*1.2*(fract(row*.37)>.5?1.:-1.);

        float spd=mix(.30,.10,uCalm)*(1.+uHold*1.2);
        float t=uTime*spd+uProg*14.;
        float amp=mix(.5,.3,uCalm)*(1.+uHold*.5)+near*.1;

        float h=silk(p,t,amp);
        float e=.012;
        float hx=silk(p+vec2(e,0.),t,amp);
        float hy=silk(p+vec2(0.,e),t,amp);
        vec3 n=normalize(vec3(-(hx-h)/e*.22,-(hy-h)/e*.22,1.));
        vec3 L=normalize(vec3(-.45+.2*sin(t*.4),.6,.7));
        float diff=dot(n,L)*.5+.5;
        float spec=pow(max(dot(reflect(-L,n),vec3(0.,0.,1.)),0.),28.);
        float f=abs(fract(h*5.+t*.15)-.5);
        float lines=smoothstep(.46,.5,f);

        vec3 cDeep=vec3(.36,.13,.33), cBerry=vec3(.71,.36,.62), cBlush=vec3(.97,.71,.82), cCyan=vec3(.10,.76,.82);
        float mid=smoothstep(.3,.55,uProg)*(1.-smoothstep(.7,.95,uProg));
        vec3 accent=mix(cBerry,cCyan,mid*.5);
        vec3 col=mix(cDeep,accent,smoothstep(.2,.7,diff));
        col=mix(col,cBlush,smoothstep(.62,1.,diff)*.85);
        col+=spec*.35;

        float a=.14+.36*diff*diff+lines*.10+spec*.30+near*.10;
        gl_FragColor=vec4(col,clamp(a,0.,.6));
      }`;

    const quad = new THREE.Mesh(
      new THREE.PlaneGeometry(2, 2),
      new THREE.ShaderMaterial({ transparent: true, depthWrite: false, depthTest: false, vertexShader: VS, fragmentShader: FS, uniforms: U })
    );
    quad.frustumCulled = false;
    scene.add(quad);

    return {
      setClick(x, y) { U.uClick.value.set(x, y); },
      draw(t) {
        if (lost) return;
        if ((tick++ & 63) === 0) maxScroll = Math.max(1, document.documentElement.scrollHeight - innerHeight);
        U.uTime.value = t;
        U.uCalm.value = S.calm;
        U.uGl.value = S.gl > .01 ? S.gl : 0;
        U.uHold.value = S.holdA;
        U.uProg.value = clamp(scrollY / maxScroll, 0, 1);
        U.uClickT.value = t - S.clickAt;
        U.uMouse.value.set(S.smx, S.smy);
        R.render(scene, cam);
      },
      resize() {
        R.setSize(innerWidth, innerHeight);
        U.uAsp.value = innerWidth / innerHeight;
        maxScroll = Math.max(1, document.documentElement.scrollHeight - innerHeight);
      },
      degrade() {
        if (level >= 2) return;
        level++;
        R.setPixelRatio(level === 1 ? (startDPR > 1 ? 1 : .75) : .6);
        R.setSize(innerWidth, innerHeight);
      },
      get level() { return level; }
    };
  })();

  if (!field) document.documentElement.classList.add('no-webgl');

  /* =========================================================
     5. SCROLL ENGINE, HEADER & POINTER
     ========================================================= */
  const hero = $('#hero'), team = $('#team'), wrap = $('#esther-wrap'), tilt = $('#tilt'), est = $('#esther');
  const phaseEl = $('#phase'), hdr = $('#hdr'), cur = $('#cur'), curR = $('#curR');

  function kick(v) {
    S.gl = Math.max(S.gl, v);
    if (est && !ENV.RM && S.hp < .9) {
      est.classList.remove('gl');
      void est.offsetWidth;
      est.classList.add('gl');
    }
  }

  function read() {
    S.hp = clamp(-hero.getBoundingClientRect().top / (hero.offsetHeight - innerHeight), 0, 1);

    let text = CONFIG.phases[0][1];
    for (const ph of CONFIG.phases) if (S.hp >= ph[0]) text = ph[1];
    if (phaseEl.textContent !== text) phaseEl.textContent = text;

    if ((S.prevHp < .5) !== (S.hp < .5)) kick(.8);
    S.prevHp = S.hp;

    S.gl = Math.max(S.gl, Math.min(Math.abs(scrollY - S.lastY) / 260, .25));
    S.lastY = scrollY;

    if (hdr) {
      const tr = team.getBoundingClientRect();
      const half = hdr.offsetHeight / 2;
      const overTeam = tr.top < half && tr.bottom > half;
      hdr.classList.toggle('dark', overTeam);
      hdr.classList.toggle('scrolled', scrollY > 40 && !overTeam);
    }
  }

  let staticPending = false;
  function requestStatic() {
    if (staticPending) return;
    staticPending = true;
    requestAnimationFrame(() => { staticPending = false; step(0, 0); });
  }

  addEventListener('scroll', () => { read(); if (ENV.RM) requestStatic(); }, { passive: true });

  let resizeTimer = 0;
  addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      if (field) field.resize();
      layoutServices();
      layoutCarousel();
      read();
      if (ENV.RM) requestStatic();
    }, 120);
  }, { passive: true });

  if (!ENV.RM) {
    const inModal = e => !!(e.target.closest && e.target.closest('.booking-modal-backdrop'));

    function ripple(x, y) {
      const r = document.createElement('div');
      r.className = 'ripple';
      r.style.left = x + 'px';
      r.style.top = y + 'px';
      document.body.appendChild(r);
      setTimeout(() => r.remove(), 750);
    }

    addEventListener('pointermove', e => {
      S.mx = (e.clientX / innerWidth - .5) * 2;
      S.my = (e.clientY / innerHeight - .5) * 2;
      S.tx = e.clientX / innerWidth * 2 - 1;
      S.ty = -(e.clientY / innerHeight * 2 - 1);
      S.px = e.clientX; S.py = e.clientY;
      if (Math.hypot(e.clientX - S.lx, e.clientY - S.ly) > 60) S.gl = Math.max(S.gl, .12);
      S.lx = e.clientX; S.ly = e.clientY;
    }, { passive: true });

    addEventListener('pointerout', e => { if (!e.relatedTarget) { S.tx = 9; S.ty = 9; } });

    addEventListener('pointerdown', e => {
      if (inModal(e)) return;
      const nx = e.clientX / innerWidth * 2 - 1, ny = -(e.clientY / innerHeight * 2 - 1);
      if (field) field.setClick(nx, ny);
      S.clickAt = now();
      S.tx = nx; S.ty = ny;
      S.holdT = 1;
      document.body.classList.add('hold');
      if (ENV.CURSOR) ripple(e.clientX, e.clientY);
      kick(.7);
      if (e.pointerType !== 'mouse') {
        clearTimeout(S.releaseTimer);
        S.releaseTimer = setTimeout(() => { S.tx = 9; S.ty = 9; }, 900);
      }
    });

    const release = () => { S.holdT = 0; document.body.classList.remove('hold'); };
    addEventListener('pointerup', release);
    addEventListener('pointercancel', release);

    setTimeout(() => kick(1), 500);
    setInterval(() => { if (!document.hidden) kick(.5); }, 5200);

    $$('.card').forEach(el => el.addEventListener('pointerenter', () => kick(.55)));



    if (ENV.FINE) {
      $$('.mag').forEach(el => {
        el.addEventListener('pointermove', e => {
          const r = el.getBoundingClientRect();
          el.style.transform = `translate(${(e.clientX - r.left - r.width / 2) * .22}px,${(e.clientY - r.top - r.height / 2) * .3}px)`;
        });
        el.addEventListener('pointerleave', () => { el.style.transform = ''; });
      });
    }

    $$('[data-tilt]').forEach(el => {
      el.addEventListener('pointermove', e => {
        const r = el.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - .5;
        const y = (e.clientY - r.top) / r.height - .5;
        el.style.transform = `rotateY(${x * 14}deg) rotateX(${-y * 10}deg)`;
      });
      el.addEventListener('pointerleave', () => { el.style.transform = ''; });
    });
  }

  /* =========================================================
     6. FRAME LOOP
     ========================================================= */
  let lastFilter = '', lastOpacity = '', slow = 0;

  function step(t, dt) {
    const calmTarget = ENV.RM ? 1 : ease(clamp((S.hp - .1) / .8, 0, 1));
    S.calm += (calmTarget - S.calm) * (ENV.RM ? 1 : .05);
    S.holdA += (S.holdT - S.holdA) * .08;
    S.smx += (S.tx - S.smx) * .15;
    S.smy += (S.ty - S.smy) * .15;
    S.gl *= .92;

    if (field) field.draw(t);


    if (wrap && wrap.isConnected) {
      const intro = ENV.RM ? 1 : ease(clamp((t - .3) / 1.6, 0, 1));
      const h = ease(S.hp);
      const mob = ENV.isMobile();
      const fade = mob ? clamp(1 - (S.hp - .6) / .4, 0, 1) : clamp(1 - (S.hp - .45) / .5, 0, 1);
      const mx = ENV.RM ? 0 : S.mx, my = ENV.RM ? 0 : S.my;

      const op = (fade * intro).toFixed(3);
      if (op !== lastOpacity) { wrap.style.opacity = op; lastOpacity = op; }
      const fl = `blur(${(h * h * (mob ? 4 : 10)).toFixed(1)}px)`;
      if (fl !== lastFilter) { tilt.style.filter = fl; lastFilter = fl; }

      tilt.style.transform =
        `translate3d(${mx * -14 + (1 - intro) * (mob ? 60 : 160) + (mob ? 0 : h * 120)}px,` +
        `${(1 - intro) * 40 + (mob ? -h * innerHeight * .34 : h * -30)}px,` +
        `${-h * (mob ? 200 : 520) - (1 - intro) * 300}px) ` +
        `rotateY(${mx * 8 - (1 - intro) * 58 + h * (mob ? 32 : 72)}deg) ` +
        `rotateX(${-my * 5 - h * 14}deg) rotateZ(${h * 6}deg) ` +
        `scale(${1 + Math.sin(t * 1.2) * .005 - (mob ? h * .08 : 0)})`;
    }

    dealServices();

    if (field && dt > 0 && dt < .5) {
      slow = dt > CONFIG.quality.slowFrameSec ? slow + 1 : Math.max(0, slow - 1);
      if (slow > CONFIG.quality.slowFramesToDegrade) { field.degrade(); slow = 0; }
    }
  }

  let lastTime = now();
  function loop() {
    const t = now();
    step(t, t - lastTime);
    lastTime = t;
    requestAnimationFrame(loop);
  }

  /* =========================================================
     7. SPLIT TEXT REVEAL
     ========================================================= */
  function splitWords(el) {
    let i = 0;
    (function walk(n) {
      Array.from(n.childNodes).forEach(ch => {
        if (ch.nodeType === 3) {
          const frag = document.createDocumentFragment();
          ch.textContent.split(/(\s+)/).forEach(k => {
            if (!k || /^\s+$/.test(k)) frag.appendChild(document.createTextNode(k));
            else {
              const s = document.createElement('span');
              s.className = 'w';
              s.style.setProperty('--i', i++);
              s.textContent = k;
              frag.appendChild(s);
            }
          });
          ch.replaceWith(frag);
        } else if (ch.nodeType === 1) walk(ch);
      });
    })(el);
  }

  $$('.split').forEach(splitWords);

  const io = new IntersectionObserver(entries => entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add(e.target.id === 'ecg' ? 'on' : 'in');
      io.unobserve(e.target);
    }
  }), { threshold: .25 });
  $$('.split,#ecg').forEach(el => io.observe(el));

  /* =========================================================
     8. SERVICES DECK
     ========================================================= */
  const cards = $$('.card');
  const dots = $$('.pager i');
  const svc = $('#services');
  let lastPos = -1;

  function layoutServices() {
    if (!cards.length) return;
    const base = ENV.isMobile() ? 480 : 560;
    svc.style.height = (base + Math.max(0, cards.length - 3) * 110) + 'vh';
    lastPos = -1;
  }

  function dealServices() {
    if (!cards.length) return;
    const box = svc.getBoundingClientRect();
    const sp = clamp(-box.top / (box.height - innerHeight), 0, 1);
    const p = clamp((sp - .12) / .76, 0, 1) * (cards.length - 1);
    if (p === lastPos) return;
    lastPos = p;

    cards.forEach((card, i) => {
      const rel = i - p;
      const dir = i % 2 ? 1 : -1;
      let tx = 0, ty = 0, tz = 0, rx = 0, ry = 0, rz = 0, op = 1, sc = 1;

      if (rel < 0) {
        const q = clamp(-rel, 0, 1);
        const e = q * q * (3 - 2 * q);
        tx = dir * e * innerWidth * .75;
        ty = -e * innerHeight * .22;
        rz = dir * e * 34;
        ry = -dir * e * 60;
        rx = e * 22;
        op = 1 - clamp((q - .6) / .4, 0, 1);
      } else {
        tz = -rel * 70;
        ty = rel * 28;
        rz = dir * rel * 2.4;
        sc = 1 - rel * .035;
      }

      card.style.transform = `translate(-50%,-50%) translate3d(${tx}px,${ty}px,${tz}px) rotateX(${rx}deg) rotateY(${ry}deg) rotateZ(${rz}deg) scale(${sc})`;
      card.style.opacity = op;
      card.style.visibility = rel <= -1 ? 'hidden' : 'visible';
      card.style.zIndex = 10 - i;
    });

    const active = Math.round(p);
    dots.forEach((d, i) => d.classList.toggle('on', i === active));
  }

  layoutServices();

  /* =========================================================
     9. TESTIMONIALS COVERFLOW
     ========================================================= */
  const T = (CONFIG.testimonials || []).map(t => ({
    q: t.quote || '', n: t.client_name || '', r: t.client_title || 'Client'
  }));
  const vd = $('#vdeck');
  const vdots = $('#vdots');
  const pins = $$('.pin');
  const totalT = T.length;
  let tc = [], va = 0, vlast = 0, vhover = false, vvisible = false;

  if (vd && totalT) {
    T.forEach((t, i) => {
      const a = document.createElement('article');
      a.className = 't-card';
      a.tabIndex = 0;
      a.setAttribute('role', 'group');
      a.setAttribute('aria-roledescription', 'slide');
      a.setAttribute('aria-label', (i + 1) + ' of ' + totalT);
      a.innerHTML = '<div class="qm" aria-hidden="true">&ldquo;</div><blockquote></blockquote><div class="who"><strong></strong><span></span></div>';
      a.querySelector('blockquote').textContent = t.q;
      a.querySelector('strong').textContent = t.n;
      a.querySelector('.who span').textContent = t.r;
      a.addEventListener('click', () => vgo(i, true));
      a.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); vgo(i, true); } });
      vd.appendChild(a);
      tc.push(a);
      vdots.appendChild(document.createElement('i'));
    });
  }

  function layoutCarousel() {
    if (!tc.length) return;
    const sx = tc[0].offsetWidth * (innerWidth < 860 ? .4 : .42);
    tc.forEach((c, i) => {
      let o = ((i - va) % totalT + totalT) % totalT;
      if (o > totalT / 2) o -= totalT;
      const a = Math.abs(o);
      c.style.transform = `translateX(calc(-50% + ${o * sx}px)) translateZ(${-a * 120}px) rotateY(${-o * 30}deg) scale(${1 - a * .07})`;
      c.style.opacity = a > 1 ? 0 : 1 - a * .4;
      c.style.pointerEvents = a > 1 ? 'none' : 'auto';
      c.style.zIndex = 10 - Math.round(a);
      c.classList.toggle('on', o === 0);
      c.setAttribute('aria-hidden', a > 1 ? 'true' : 'false');
      c.tabIndex = a > 1 ? -1 : 0;
    });
    pins.forEach((p, i) => p.classList.toggle('on', i === va));
    Array.from(vdots.children).forEach((d, i) => d.classList.toggle('on', i === va));
  }

  function vgo(i, user) {
    if (!totalT) return;
    va = ((i % totalT) + totalT) % totalT;
    if (user) vlast = Date.now();
    layoutCarousel();
  }

  if (totalT) {
    pins.forEach((p, i) => {
      p.addEventListener('click', () => vgo(i, true));
      p.addEventListener('mouseenter', () => vgo(i, true));
    });
    $('#vprev').addEventListener('click', () => vgo(va - 1, true));
    $('#vnext').addEventListener('click', () => vgo(va + 1, true));

    addEventListener('keydown', e => {
      if (!vvisible || document.body.classList.contains('modal-open')) return;
      if (/^(INPUT|TEXTAREA|SELECT)$/.test((document.activeElement || {}).tagName || '')) return;
      if (e.key === 'ArrowRight') vgo(va + 1, true);
      if (e.key === 'ArrowLeft') vgo(va - 1, true);
    });

    let sx0 = null;
    vd.addEventListener('pointerdown', e => { sx0 = e.clientX; vhover = true; });
    vd.addEventListener('pointerup', e => {
      if (sx0 !== null) {
        const d = e.clientX - sx0;
        if (Math.abs(d) > CONFIG.carousel.swipePx) vgo(va + (d < 0 ? 1 : -1), true);
      }
      sx0 = null;
      vhover = false;
    });
    vd.addEventListener('pointercancel', () => { sx0 = null; vhover = false; });
    vd.addEventListener('mouseenter', () => { vhover = true; });
    vd.addEventListener('mouseleave', () => { vhover = false; });

    new IntersectionObserver(es => { vvisible = es[0].isIntersecting; }, { threshold: .2 }).observe($('#voices'));

    if (!ENV.RM) {
      setInterval(() => {
        if (vvisible && !vhover && !document.hidden && Date.now() - vlast > CONFIG.carousel.idleMs) vgo(va + 1);
      }, CONFIG.carousel.autoMs);
    }
    layoutCarousel();
  }

  /* =========================================================
     10. BOOKING MODAL
     ========================================================= */
  (function bookingModal() {
    const backdrop = $('#bookingModalBackdrop');
    const form = $('#bookingForm');
    const statusEl = $('#bfStatus');
    const toastEl = $('#toast');
    const submitBtn = $('#bookingSubmitBtn');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoading = submitBtn.querySelector('.btn-loading');
    const dateInput = $('#preferred_date');
    let lastFocus = null, toastTimer = 0;

    if (dateInput) {
      const d = new Date();
      dateInput.min = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }

    function focusables() {
      return Array.from(backdrop.querySelectorAll('button,input,select,textarea,a[href]'))
        .filter(el => !el.disabled && el.tabIndex !== -1 && el.offsetParent !== null);
    }

    function open() {
      lastFocus = document.activeElement;
      backdrop.classList.add('open');
      backdrop.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      document.body.style.overflow = 'hidden';
      setTimeout(() => { const f = $('#full_name'); if (f) f.focus(); }, 60);
    }

    function close() {
      backdrop.classList.remove('open');
      backdrop.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('modal-open');
      document.body.style.overflow = '';
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    function toast(msg) {
      toastEl.textContent = msg;
      toastEl.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toastEl.classList.remove('show'), 7000);
    }

    function clearErrors() {
      statusEl.hidden = true;
      statusEl.textContent = '';
      form.querySelectorAll('[aria-invalid]').forEach(el => el.removeAttribute('aria-invalid'));
    }

    function showError(msg, errors) {
      statusEl.textContent = msg;
      statusEl.hidden = false;
      if (errors) Object.keys(errors).forEach(name => {
        const el = form.elements[name];
        if (el) el.setAttribute('aria-invalid', 'true');
      });
    }

    function setBusy(busy) {
      submitBtn.disabled = busy;
      btnText.style.display = busy ? 'none' : 'inline';
      btnLoading.style.display = busy ? 'inline' : 'none';
    }

    $$('[data-open-booking]').forEach(b => b.addEventListener('click', open));
    $$('[data-close-booking]').forEach(b => b.addEventListener('click', close));
    backdrop.addEventListener('click', e => { if (e.target === backdrop) close(); });

    document.addEventListener('keydown', e => {
      if (!backdrop.classList.contains('open')) return;
      if (e.key === 'Escape') { close(); return; }
      if (e.key === 'Tab') {
        const f = focusables();
        if (!f.length) return;
        const first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });

    form.addEventListener('submit', e => {
      e.preventDefault();
      clearErrors();

      if (!form.checkValidity()) {
        const bad = form.querySelector(':invalid');
        if (bad) { bad.setAttribute('aria-invalid', 'true'); bad.focus(); }
        showError('Please fill in your name, a valid email and your phone number.');
        return;
      }

      setBusy(true);

      fetch(CONFIG.bookingUrl, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CONFIG.csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(form)
      })
        .then(res => res.json().catch(() => ({})).then(data => ({ ok: res.ok, status: res.status, data })))
        .then(r => {
          if (r.ok && r.data.success) {
            close();
            form.reset();
            toast(r.data.message || 'Thank you! We will contact you shortly.');
          } else if (r.status === 422 && r.data.errors) {
            const first = Object.values(r.data.errors)[0];
            showError(Array.isArray(first) ? first[0] : (r.data.message || 'Please check your details.'), r.data.errors);
          } else {
            showError(r.data.message || 'Something went wrong. Please try again.');
          }
        })
        .catch(() => showError('We could not reach the server. Please check your connection and try again.'))
        .then(() => setBusy(false));
    });
  })();

  /* =========================================================
     11. START
     ========================================================= */
  document.addEventListener('visibilitychange', () => { lastTime = now(); });
  read();
  if (ENV.RM) step(0, 0);
  else loop();

})();
</script>
</body>
</html>