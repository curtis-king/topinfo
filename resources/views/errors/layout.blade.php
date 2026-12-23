{{-- Pages d'erreur TOP INFO (DESIGN.md §6.18).
     Autonomes : styles intégrés, sans Vite ni base de données, pour s'afficher même si le site a un problème. --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex">
  <title>@yield('title') – TOP INFO</title>
  <link rel="icon" type="image/png" href="{{ asset('images/logo-topinfo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    html, body { margin: 0; height: 100%; }
    body {
      min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;
      padding: 2rem 1.25rem; position: relative; overflow: hidden; isolation: isolate;
      background: #050F3A; color: #c7d6f7; font: 400 1rem/1.6 Inter, system-ui, sans-serif; text-align: center;
    }
    body::before {           /* grille fine */
      content: ""; position: absolute; inset: 0; z-index: -2;
      background-image: linear-gradient(rgba(96,165,250,.07) 1px, transparent 1px), linear-gradient(90deg, rgba(96,165,250,.07) 1px, transparent 1px);
      background-size: 56px 56px;
      -webkit-mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%); mask-image: radial-gradient(ellipse at center, #000 30%, transparent 75%);
    }
    body::after {            /* lueur bleue */
      content: ""; position: absolute; z-index: -1; left: 50%; top: 40%; width: min(760px, 100vw); height: 480px; transform: translate(-50%, -50%);
      background: radial-gradient(ellipse at center, rgba(37,99,235,.32), transparent 65%); pointer-events: none;
    }
    .logo { display: inline-block; background: #fff; border-radius: 14px; padding: 6px 10px; margin-bottom: 1.5rem; transition: transform .18s; }
    .logo img { display: block; height: 56px; width: auto; }
    .code { width: min(560px, 92vw); margin: 0 auto 1.25rem; }
    .code svg { display: block; width: 100%; height: auto; overflow: visible; }
    .code text { font: 700 200px/1 'Space Grotesk', sans-serif; letter-spacing: -.02em; fill: none; stroke-width: 1.6; vector-effect: non-scaling-stroke; }
    .code .base { stroke: rgba(147,197,253,.22); }
    .code .line { stroke: url(#err-grad); stroke-dasharray: 900; stroke-dashoffset: 900; animation: draw 2.2s cubic-bezier(.16,1,.3,1) .2s forwards; }
    @keyframes draw { to { stroke-dashoffset: 0; } }
    .kicker { font: 500 .75rem 'JetBrains Mono', monospace; letter-spacing: .14em; text-transform: uppercase; color: #93C5FD; margin: 0 0 .75rem; }
    .kicker::before { content: "◆ "; }
    h1 { font: 700 clamp(1.6rem, 4vw, 2.3rem)/1.2 'Space Grotesk', sans-serif; color: #fff; margin: 0 0 .9rem; }
    p.msg { max-width: 34rem; margin: 0 auto 2rem; color: #a9bfe6; }
    .actions { display: flex; gap: .75rem; justify-content: center; flex-wrap: wrap; }
    .btn {
      display: inline-flex; align-items: center; gap: .5rem; min-height: 46px; padding: .75rem 1.4rem; border-radius: 999px;
      font: 600 .92rem 'Space Grotesk', sans-serif; text-decoration: none; transition: transform .18s, background .18s, border-color .18s;
    }
    .btn svg { width: 18px; height: 18px; transition: transform .18s; }
    .btn-primary { background: #2563EB; color: #fff; }
    .btn-ghost { color: #fff; border: 1px solid rgba(147,197,253,.35); }
    .btn:focus-visible, .logo:focus-visible { outline: 2px solid #93C5FD; outline-offset: 3px; }
    @media (hover: hover) and (pointer: fine) {
      .logo:hover { transform: translateY(-2px); }
      .btn:hover { transform: translateY(-1px); }
      .btn-primary:hover { background: #1A3FA8; }
      .btn-primary:hover svg { transform: translateX(-3px); }
      .btn-ghost:hover { border-color: #93C5FD; background: rgba(147,197,253,.08); }
    }
    .contact { margin-top: 2.5rem; font: 500 .8rem 'JetBrains Mono', monospace; letter-spacing: .04em; color: #6b8bb5; }
    .contact a { color: #c7d6f7; text-decoration: none; }
    .contact span { white-space: nowrap; }
    @media (max-width: 480px) { .contact span { display: block; } .contact .sep { display: none; } }
    .contact a:hover { color: #fff; text-decoration: underline; }
    @media (prefers-reduced-motion: reduce) { .code .line { animation: none; stroke-dashoffset: 0; } }
  </style>
</head>
<body>
  <main>
    <a class="logo" href="{{ url('/') }}" aria-label="TOP INFO — retour à l'accueil"><img src="{{ asset('images/logo-topinfo.png') }}" alt="TOP INFO"></a>
    <div class="code" aria-hidden="true">
      <svg viewBox="0 0 560 190">
        <defs><linearGradient id="err-grad" x1="0" x2="1"><stop offset="0" stop-color="#2563EB"/><stop offset=".5" stop-color="#93C5FD"/><stop offset="1" stop-color="#2563EB"/></linearGradient></defs>
        <text class="base" x="280" y="180" text-anchor="middle">@yield('code')</text>
        <text class="line" x="280" y="180" text-anchor="middle">@yield('code')</text>
      </svg>
    </div>
    <p class="kicker">Erreur @yield('code')</p>
    <h1>@yield('heading')</h1>
    <p class="msg">@yield('message')</p>
    <div class="actions">
      <a class="btn btn-primary" href="{{ url('/') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        Retour à l'accueil
      </a>
      @hasSection('extra')
        @yield('extra')
      @else
      <a class="btn btn-ghost" href="https://wa.me/242061062323" target="_blank" rel="noopener">Nous contacter sur WhatsApp</a>
      @endif
    </div>
    <p class="contact"><span>Brazzaville <a href="tel:+242061062323">+242 06 106 23 23</a></span><span class="sep"> · </span><span>Pointe-Noire <a href="tel:+242061052323">+242 06 105 23 23</a></span></p>
  </main>
</body>
</html>
