{{-- Pied de page + retour en haut (DESIGN.md §6.12–6.13), partagés par l’accueil et /sfec.
     $footerVariant = 'sfec' : colonne SFEC + avertissement (textes du site en ligne). --}}
<footer class="site-footer">
  <div class="footer-glow" aria-hidden="true"></div>
  <div class="footer-grid{{ ($footerVariant ?? 'accueil') === 'sfec' ? ' footer-grid--3' : '' }}" data-reveal-stagger>
    <div class="footer-brand" data-reveal>
      <a href="{{ url('/') }}" class="footer-logo" aria-label="TOP INFO — retour à l’accueil">
        <img src="{{ asset('images/logo-topinfo.png') }}" alt="TOP INFO">
      </a>
      <p>Solution informatique de confiance pour les professionnels et organisations au Congo-Brazzaville.</p>
    </div>
@if(($footerVariant ?? 'accueil') === 'sfec')
    <div data-reveal>
      <h4>SFEC</h4>
      <ul class="footer-links">
        <li><a href="#quoi">C'est quoi le SFEC ?</a></li>
        <li><a href="#concerne">Suis-je concerné ?</a></li>
        <li><a href="#solutions">Nos solutions</a></li>
        @if(isset($clients) && $clients->isNotEmpty())<li><a href="#clients">Nos références</a></li>@endif
        @if(isset($videos) && $videos->isNotEmpty())<li><a href="#videos">Vidéos</a></li>@endif
        <li><a href="#textes">Textes officiels</a></li>
        <li><a href="#audit">Audit gratuit</a></li>
      </ul>
    </div>
@else
    <div data-reveal>
      <h4>Navigation</h4>
      <ul class="footer-links">
        <li><a href="#accueil">Accueil</a></li>
        <li><a href="#apropos">À Propos</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="{{ route('sfec') }}">SFEC</a></li>
        @if($actualities->count())<li><a href="#actualities">Actualités</a></li>@endif
      </ul>
    </div>
    <div data-reveal>
      <h4>Services</h4>
      <ul class="footer-list">
        @foreach($displayServices->take(5) as $service)
        <li>{{ is_object($service) ? $service->name : $service['name'] }}</li>
        @endforeach
      </ul>
    </div>
@endif
    <div data-reveal>
      <h4>Contact</h4>
      <ul class="footer-contact">
        <li>{!! $icoPhone !!}<span><small>Brazzaville</small><a href="tel:+242061062323">+242 06 106 23 23</a></span></li>
        <li>{!! $icoPhone !!}<span><small>Pointe-Noire</small><a href="tel:+242061052323">+242 06 105 23 23</a></span></li>
        <li>{!! $icoClock !!}<span><small>Horaires</small>Lun–Ven 8H00–16H00</span></li>
        <li>{!! $icoWa !!}<span><small>WhatsApp</small><a href="https://wa.me/242061062323" target="_blank" rel="noopener">Écrire sur WhatsApp</a></span></li>
      </ul>
    </div>
  </div>
  @if(($footerVariant ?? 'accueil') === 'sfec')
  <p class="footer-disclaimer">TOP INFO est un prestataire privé et n'est pas l'administration fiscale. En cas de doute, les textes officiels et la DGID font foi.</p>
  @endif
  <div class="footer-bottom">
    <span>© {{ date('Y') }} TOP INFO. Tous droits réservés.</span>
    <span class="footer-bottom-cities">Brazzaville · Pointe-Noire</span>
  </div>
  {{-- Grand mot « TOPINFO » en contour (essai, inspiré du pied de page d’ads-cg, aux couleurs Top Info).
       Le trait se dessine à l’arrivée ; une lueur bleue suit la souris. Revenir en arrière : supprimer ce bloc. --}}
  <div class="footer-wordmark" data-wordmark aria-hidden="true">
    <svg viewBox="0 0 1200 230" preserveAspectRatio="xMidYMax meet" focusable="false">
      <defs>
        <linearGradient id="fwm-stroke" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0" stop-color="#2563EB"/>
          <stop offset=".5" stop-color="#93C5FD"/>
          <stop offset="1" stop-color="#2563EB"/>
        </linearGradient>
        <radialGradient id="fwm-spot" gradientUnits="userSpaceOnUse" cx="820" cy="140" r="340">
          <stop offset="0" stop-color="#fff"/>
          <stop offset="1" stop-color="#000"/>
        </radialGradient>
        <mask id="fwm-mask" maskUnits="userSpaceOnUse" x="0" y="0" width="1200" height="230">
          <rect width="1200" height="230" fill="url(#fwm-spot)"/>
        </mask>
      </defs>
      <text class="fwm-base" x="600" y="222" text-anchor="middle" textLength="1150" lengthAdjust="spacingAndGlyphs">TOPINFO</text>
      <text class="fwm-glow" x="600" y="222" text-anchor="middle" textLength="1150" lengthAdjust="spacingAndGlyphs" mask="url(#fwm-mask)">TOPINFO</text>
    </svg>
  </div>
</footer>

{{-- Retour en haut — DESIGN.md §6.15 (l’anneau montre la progression de lecture) --}}
<a href="#" class="to-top" id="to-top" aria-label="Retour en haut de la page">
  <svg class="to-top-ring" viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="22" pathLength="100"/></svg>
  <svg class="to-top-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</a>

