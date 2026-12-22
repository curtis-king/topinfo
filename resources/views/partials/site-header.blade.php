{{-- Barre utilitaire + navigation + menu mobile (DESIGN.md §6.1), partagés par l’accueil et /sfec.
     Attend : $navLinks, et les icônes de partials/icons.php. --}}
<a class="skip-link" href="#contenu">Aller au contenu</a>

<div class="topbar">
  <div class="topbar-inner">
    <div class="topbar-group">
      <a href="tel:+242061062323">{!! $icoPhone !!}<span>Brazzaville</span><span class="mono">+242 06 106 23 23</span></a>
      <span class="topbar-sep" aria-hidden="true"></span>
      <a href="tel:+242061052323"><span>Pointe-Noire</span><span class="mono">+242 06 105 23 23</span></a>
      <span class="topbar-sep topbar-hide-md" aria-hidden="true"></span>
      <span class="topbar-item topbar-hide-md">{!! $icoClock !!}Lun–Ven · 8h00–16h00</span>
    </div>
    <div class="topbar-group">
      <a href="https://wa.me/242061062323" class="topbar-wa" target="_blank" rel="noopener">{!! $icoWa !!}WhatsApp</a>
      {{-- Accès admin volontairement caché aux visiteurs : on s'y rend en tapant /login.
           Le lien « Tableau de bord » n'apparaît qu'une fois connecté. --}}
      @auth
        <span class="topbar-sep" aria-hidden="true"></span>
        <a href="{{ url('/dashboard') }}">Tableau de bord</a>
      @endauth
    </div>
  </div>
</div>

<header class="site-nav" id="site-nav">
  <div class="site-nav-inner">
    <a href="{{ url('/') }}" class="nav-logo" aria-label="TOP INFO — retour à l'accueil">
      {{-- Version recadrée du logo (moins de marge blanche) : plus grand dans la même barre --}}
      <img src="{{ asset('images/opt/logo-topinfo-mark.webp') }}" alt="TOP INFO" width="239" height="310">
      {{-- Bonnet de Noël : visible seulement pendant la période de Noël (html[data-festive="noel"], posé par festive.js) --}}
      <svg class="nav-hat nav-hat--noel" viewBox="0 0 64 56" aria-hidden="true" focusable="false">
        <path d="M10 43C12 25 26 8 44 8c8 0 13 6 13 14h-5c-1-4-4-6-7-5-5 2-1 15 5 26z" fill="#D62828"/>
        <path d="M44 8c8 0 13 6 13 14h-5c-1-4-4-6-7-5-3 1-3 7-1 14-6-8-9-15-6-21 1-1 3-2 6-2z" fill="#A61E1E" opacity=".55"/>
        <rect x="4" y="39" width="52" height="13" rx="6.5" fill="#fff"/>
        <rect x="4" y="39" width="52" height="13" rx="6.5" fill="none" stroke="#E3E9F5" stroke-width="1.5"/>
        <circle cx="56" cy="24" r="6.5" fill="#fff" stroke="#E3E9F5" stroke-width="1.5"/>
      </svg>
      {{-- Chapeau de fête : visible seulement pendant le Nouvel an (html[data-festive="nouvel-an"]) --}}
      <svg class="nav-hat nav-hat--party" viewBox="0 0 48 64" aria-hidden="true" focusable="false">
        <defs><clipPath id="party-cone"><path d="M24 10 43 56H5z"/></clipPath></defs>
        <path d="M24 10 43 56H5z" fill="#2563EB"/>
        <g clip-path="url(#party-cone)" fill="#FBBF24">
          <path d="M0 26 48 12v7L0 33z"/><path d="M0 40 48 26v7L0 47z"/><path d="M0 54 48 40v7L0 61z"/>
        </g>
        <g clip-path="url(#party-cone)" fill="#fff" opacity=".9"><circle cx="20" cy="22" r="1.4"/><circle cx="28" cy="37" r="1.4"/><circle cx="15" cy="50" r="1.4"/><circle cx="33" cy="51" r="1.4"/></g>
        <rect x="3" y="53" width="42" height="7" rx="3.5" fill="#FBBF24" stroke="#fff" stroke-width="1.2"/>
        <g class="party-pom"><circle cx="24" cy="8" r="5.5" fill="#FCD34D"/><circle cx="21.5" cy="6" r="1.6" fill="#fff" opacity=".8"/></g>
      </svg>
    </a>

    <nav class="nav-menu" aria-label="Navigation principale">
      <ul class="nav-links">
        @foreach($navLinks as $link)
          <li><a href="{{ $link['href'] }}" class="nav-link{{ !empty($link['sfec']) ? ' nav-link--sfec' : '' }}{{ !empty($link['current']) ? ' is-active' : '' }}" @if(!empty($link['current'])) aria-current="page" @endif>{{ $link['label'] }}</a></li>
        @endforeach
      </ul>
    </nav>

    <button class="nav-burger" id="burger" type="button" aria-label="Ouvrir le menu" aria-controls="mobile-nav" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<div class="mobile-nav" id="mobile-nav" aria-hidden="true">
  <nav aria-label="Navigation mobile">
    <ol>
      @foreach($navLinks as $link)
        <li style="--i: {{ $loop->index }}">
          <a href="{{ $link['href'] }}" class="nav-link-m">
            <span class="mn-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>{{ $link['label'] }}
            @if(!empty($link['sfec']))<span class="mn-sfec" aria-hidden="true"></span>@endif
          </a>
        </li>
      @endforeach
    </ol>
  </nav>
  <div class="mn-footer">
    <a href="https://wa.me/242061062323" class="mn-btn mn-btn--wa" target="_blank" rel="noopener">{!! $icoWa !!} Écrire sur WhatsApp</a>
    <div class="mn-contact">
      <a href="tel:+242061062323">BZV +242 06 106 23 23</a>
      <a href="tel:+242061052323">PNR +242 06 105 23 23</a>
      @auth
        <a href="{{ url('/dashboard') }}">Tableau de bord</a>
      @endauth
    </div>
  </div>
</div>
