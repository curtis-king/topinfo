<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="TOP INFO – Solution informatique de confiance à Brazzaville : réseaux, maintenance, développement web, logiciel, sécurité et téléphonie IP.">
  <title>TOP INFO – Solution Informatique</title>
  <link rel="icon" type="image/png" href="{{ asset('images/logo-topinfo.png') }}">
  @include('partials.seo', ['seoTitle' => 'TOP INFO – Solution Informatique', 'seoDescription' => 'Votre partenaire technologique à Brazzaville et Pointe-Noire : infrastructure réseau, maintenance, développement, sécurité.', 'seoImage' => 'images/opt/og-topinfo.jpg'])
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
  <script>
    // Active l'état « caché avant apparition » seulement si JS tourne ;
    // filet de sécurité : si site.js ne démarre pas en 3 s, tout s'affiche.
    document.documentElement.classList.add('js');
    setTimeout(function () { if (!window.__tiReady) document.documentElement.classList.remove('js'); }, 3000);
  </script>
  @vite(['resources/css/site.css', 'resources/js/site.js'])
</head>
<body>

{{-- ══════════ NAVIGATION (DESIGN.md §6.1) ══════════ --}}
@php
  // Une seule liste pour la nav ordinateur et le menu mobile.
  $navLinks = collect([
    ['href' => '#apropos',      'label' => 'À propos',   'show' => true],
    ['href' => '#services',     'label' => 'Services',   'show' => true],
    ['href' => route('sfec'),   'label' => 'SFEC',       'show' => true, 'sfec' => true],
    ['href' => '#galerie',      'label' => 'Galerie',    'show' => $galeries->count() > 0],
    ['href' => '#actualities',  'label' => 'Actualités', 'show' => $actualities->count() > 0],
  ])->where('show', true)->values();
  extract(require resource_path('views/partials/icons.php'));
@endphp

@include('partials.site-header')

{{-- ══════════ BANDEAU SFEC ══════════ --}}
<div class="bn-section" id="contenu">
<section class="bn-wrap">
  <div class="bn-inner" data-reveal-stagger>

    
    <div class="bn-left" data-reveal>
      <div class="bn-logo">
        <img src="{{ asset('images/logo-topinfo.png') }}" alt="TOP INFO">
      </div>
      <div>
        <a href="{{ route('sfec') }}#solutions" class="bn-pill">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
          </svg>
          NOS SOLUTIONS SFEC
        </a>

        <ul class="bn-list">
          <li class="bn-item">
            <div class="bn-ic-circle">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M9 13l2 2 4-4"/>
              </svg>
            </div>
            <a href="{{ route('sfec') }}#solutions">
              <h4>Factura</h4>
              <p>Application de facturation certifiée</p>
            </a>
          </li>
          <li class="bn-item">
            <div class="bn-ic-circle">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 7H5a2 2 0 00-2 2v6a2 2 0 002 2h4M15 7h4a2 2 0 012 2v6a2 2 0 01-2 2h-4M8 12h8"/>
              </svg>
            </div>
            <a href="{{ route('sfec') }}#solutions">
              <h4>T-Connector</h4>
              <p>Votre ERP connecté au SFEC</p>
            </a>
          </li>
          <li class="bn-item">
            <div class="bn-ic-circle">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="2" width="14" height="20" rx="2"/><path d="M8 6h8v4H8zM8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/>
              </svg>
            </div>
            <a href="{{ route('sfec') }}#solutions">
              <h4>Terminaux TPE</h4>
              <p>Paiement par carte, homologués</p>
            </a>
          </li>
        </ul>
      </div>
    </div>

    
    <div class="bn-center" data-reveal>
      <h2 class="bn-title">
        FACTURATION ÉLECTRONIQUE
        <span class="bn-green">CERTIFIÉE SFEC</span>
      </h2>
      <p class="bn-sub">Mettez votre entreprise en conformité</p>
      <div class="bn-underline"></div>

      
      <a href="{{ route('sfec') }}#solutions" class="bn-prods-m">
        <span>Factura</span><span>T-Connector</span><span>Terminaux TPE</span>
      </a>

      <div class="bn-benef-head"><span>VOS BÉNÉFICES</span><i></i></div>

      <div class="bn-benefs">
        <div class="bn-benef">
          <div class="bn-bic">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
              <path d="M24 4l16 6v13c0 10-6.8 18.4-16 21-9.2-2.6-16-11-16-21V10l16-6z"/>
              <path d="M16.5 24.5l5.5 5.5 10-11"/>
            </svg>
          </div>
          <div>
            <h5>Conformité légale</h5>
            <p>Respectez les exigences fiscales en vigueur en République du Congo.</p>
          </div>
        </div>
        <div class="bn-benef">
          <div class="bn-bic">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round">
              <path d="M42 24a18 18 0 11-8-15"/>
              <path d="M15 24.5l7 7 15-16"/>
            </svg>
          </div>
          <div>
            <h5>Certification en temps réel</h5>
            <p>Vos factures sont certifiées instantanément par le système SFEC.</p>
          </div>
        </div>
        <div class="bn-benef">
          <div class="bn-bic">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round">
              <rect x="9" y="21" width="30" height="22" rx="4" fill="currentColor" stroke="none"/>
              <path d="M16 21v-6a8 8 0 1116 0v6" stroke-linecap="round"/>
              <circle cx="24" cy="30" r="2.6" fill="#fff" stroke="none"/>
              <path d="M24 32v4" stroke="#fff" stroke-width="3" stroke-linecap="round"/>
            </svg>
          </div>
          <div>
            <h5>Sécurisation des transactions</h5>
            <p>Sécurisez vos données et garantissez l'intégrité de vos opérations.</p>
          </div>
        </div>
      </div>

      <div class="bn-cta-row">
        <a href="tel:+242061062323" class="bn-cta">
          <span class="bn-phone">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.3-1.2a2 2 0 012.1-.5c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/>
            </svg>
          </span>
          <b>CONTACTEZ-NOUS POUR UN AUDIT GRATUIT</b>
        </a>

        <a href="{{ route('sfec') }}#audit" class="bn-cta-alt">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
            <path d="M14 2v6h6M8 13h8M8 17h5"/>
          </svg>
          Formulaire d'audit
        </a>
      </div>
    </div>

    
    <div class="bn-visual" data-reveal="right">
      <img src="{{ asset('images/opt/personnage-sfec-500.webp') }}" alt="Commerçant utilisant un terminal de facturation certifiée SFEC" width="500" height="500">
    </div>

  </div>
</section>
</div>

{{-- ══════════ HERO (DESIGN.md §6.8) ══════════ --}}
@php
  $heroWords = ['réseaux', 'logiciels', 'sites web'];
@endphp
<section class="hero hero--orbit" id="accueil" aria-labelledby="hero-title">
  {{-- Photo allégée (WebP 47 Ko au lieu de 2,4 Mo ; 19 Ko sur mobile) --}}
  <div class="hero-bg" style="--hero-img: url('{{ asset('images/opt/bureau-1600.webp') }}'); --hero-img-sm: url('{{ asset('images/opt/bureau-900.webp') }}')" aria-hidden="true"></div>
  <div class="hero-grid" aria-hidden="true"></div>
  <div class="hero-halo" aria-hidden="true"></div>

  <div class="hero-inner hero-inner--split">
   <div class="hero-copy" data-reveal-stagger>
    <span class="hero-tag" data-reveal>Solutions informatiques<span class="hero-tag-place"> · Brazzaville &amp; Pointe-Noire</span></span>

    <h1 class="hero-title" id="hero-title" data-reveal>
      Votre partenaire technologique
      <span class="hero-title-line">pour vos
        <span class="hero-rotator" data-rotator>
          @foreach($heroWords as $word)
            <span class="hero-word{{ $loop->first ? ' is-active' : '' }}"@unless($loop->first) aria-hidden="true"@endunless>{{ $word }}</span>
          @endforeach
        </span>
      </span>
    </h1>

    <p class="hero-sub" data-reveal>Infrastructure réseau, maintenance, développement et sécurité pour votre entreprise.</p>

    <div class="hero-btns" data-reveal>
      <a href="#contact" class="btn btn--light">Nous contacter {!! $icoArrow !!}</a>
      <a href="#services" class="btn btn--ghost-dark">Nos services</a>
    </div>

    <dl class="hero-stats" data-reveal>
      <div class="hero-stat">
        <dt class="hero-stat-num"><span data-count="10" data-prefix="+">+10</span></dt>
        <dd class="hero-stat-lbl">années d&rsquo;expérience</dd>
      </div>
      <div class="hero-stat">
        <dt class="hero-stat-num"><span data-count="50" data-prefix="+">+50</span></dt>
        <dd class="hero-stat-lbl">clients accompagnés</dd>
      </div>
      <div class="hero-stat">
        <dt class="hero-stat-num"><span data-count="2">2</span></dt>
        <dd class="hero-stat-lbl">agences au Congo</dd>
      </div>
    </dl>
   </div>

   {{-- Orbite des services (essai, inspirée du hero d’ads-cg, aux couleurs Top Info) — DESIGN.md §6.8 bis.
        Purement décorative : les services sont détaillés dans la section « Nos Services ».
        Revenir en arrière : supprimer ce bloc et la classe hero-inner--split. --}}
   @php
     $orbitItems = [
       // [libellé, icône, anneau (in = intérieur, pastille pleine / out = extérieur), angle en degrés depuis le haut]
       ['Développement web & logiciels', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></svg>', 'in', 0],
       ['Téléphonie IP',                 '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>', 'out', 60],
       ['Sécurité & contrôle',           '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>', 'in', 120],
       ['Fibre optique & télécoms',      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a1 1 0 0 1-1-1v-1a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1a1 1 0 0 1-1 1"/><path d="M19 15V6.5a1 1 0 0 0-7 0v11a1 1 0 0 1-7 0V9"/><path d="M21 21v-2h-4"/><path d="M3 5h4V3"/><path d="M7 5a1 1 0 0 1 1 1v1a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a1 1 0 0 1 1-1V3"/></svg>', 'out', 180],
       ['Maintenance & assistance',      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>', 'in', 240],
       ['Systèmes & Réseaux',            '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="16" y="16" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="9" y="2" width="6" height="6" rx="1"/><path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3"/><path d="M12 12V8"/></svg>', 'out', 300],
     ];
   @endphp
   <div class="hero-orbit" data-reveal aria-hidden="true">
     <div class="orb-glow"></div>
     <div class="orb-ring orb-ring--outer"></div>
     <div class="orb-ring orb-ring--inner"></div>
     <div class="orb-spin orb-spin--dots"><span class="orb-dot orb-dot--a"></span><span class="orb-dot orb-dot--b"></span></div>
     @foreach($orbitItems as [$label, $icon, $ring, $deg])
       <div class="orb-spin orb-track orb-track--{{ $ring }}">
         <div class="orb-pos" style="left: {{ round(50 + 50 * sin(deg2rad($deg)), 3) }}%; top: {{ round(50 - 50 * cos(deg2rad($deg)), 3) }}%">
           <div class="orb-pill orb-pill--{{ $ring }}">
             <span class="orb-ico">{!! $icon !!}</span>
             <span class="orb-label">{{ $label }}</span>
           </div>
         </div>
       </div>
     @endforeach
     <div class="orb-core-ring"></div>
     <div class="orb-core-ring orb-core-ring--ping"></div>
     <div class="orb-core"><img src="{{ asset('images/opt/logo-topinfo-mark.webp') }}" alt="" width="239" height="310"></div>
   </div>
  </div>

  <a href="#contact" class="hero-scroll" aria-label="Défiler vers la suite">
    <span>Défiler</span>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
  </a>
</section>

{{-- ══════════ CARTES DE CONTACT ══════════ --}}
@php
  $icoPin   = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg>';
  $icoRoute = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg>';
  $icoCheck = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
  $icoLayers= '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 10 5-10 5L2 7z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/></svg>';
  $icoWrench= '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/></svg>';
  $offices = [
    ['city' => 'Brazzaville',  'tel' => '+242061062323', 'phone' => '+242 06 106 23 23', 'address' => '57, avenue des 3 Martyrs, rond-point Koulounda', 'maps' => '57 avenue des 3 Martyrs, rond-point Koulounda, Brazzaville'],
    ['city' => 'Pointe-Noire', 'tel' => '+242061052323', 'phone' => '+242 06 105 23 23', 'address' => 'Mpita, derrière la Brasserie',                    'maps' => 'Mpita, Pointe-Noire, Congo'],
  ];
@endphp
<div class="info-bar" id="contact">
  <div class="info-cards" data-reveal-stagger>

    <article class="info-card" data-reveal>
      <div class="info-card-head">
        <span class="info-card-icon">{!! $icoPhone !!}</span>
        <div>
          <h3>Appelez-nous</h3>
          <p>Une équipe disponible pour vous</p>
        </div>
      </div>
      <ul class="info-list">
        @foreach($offices as $o)
          <li>
            <span class="info-city">{{ $o['city'] }}</span>
            <a href="tel:{{ $o['tel'] }}" class="info-phone">{{ $o['phone'] }}</a>
          </li>
        @endforeach
      </ul>
    </article>

    <article class="info-card" data-reveal>
      <div class="info-card-head">
        <span class="info-card-icon">{!! $icoClock !!}</span>
        <div>
          <h3>Horaires</h3>
          <p>Fermé le dimanche</p>
        </div>
      </div>
      <ul class="info-list">
        <li><span class="info-city">Lundi – Vendredi</span><span class="info-value">8h00 – 16h00</span></li>
      </ul>
      {{-- Statut calculé à l'heure de Brazzaville par site.js --}}
      <p class="open-status" data-open-status hidden><span class="open-dot" aria-hidden="true"></span><span data-open-label></span></p>
    </article>

    <article class="info-card" data-reveal>
      <div class="info-card-head">
        <span class="info-card-icon">{!! $icoPin !!}</span>
        <div>
          <h3>Nos agences</h3>
          <p>République du Congo</p>
        </div>
      </div>
      <ul class="info-list">
        @foreach($offices as $o)
          <li class="info-address">
            <span class="info-city">{{ $o['city'] }}</span>
            <span class="info-value">{{ $o['address'] }}</span>
            <a href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($o['maps']) }}" class="info-route" target="_blank" rel="noopener">Itinéraire {!! $icoRoute !!}</a>
          </li>
        @endforeach
      </ul>
    </article>

  </div>
</div>

{{-- ══════════ À PROPOS ══════════ --}}
<section id="apropos">
  <div class="container">
    <div class="apropos-grid">
      <div class="apropos-visual" data-reveal="left">
        <div class="apropos-card">
          <img src="{{ asset('images/logo-topinfo.png') }}" alt="Logo TOP INFO, solutions informatiques">
        </div>
        <span class="apropos-chip apropos-chip--tl">{!! $icoPin !!} Brazzaville</span>
        <span class="apropos-chip apropos-chip--br">{!! $icoPin !!} Pointe-Noire</span>
      </div>

      <div class="apropos-text" data-reveal="right">
        <span class="label">Qui sommes-nous</span>
        <h2>Une expertise au service de votre entreprise</h2>
        <p>TOP INFO est une entreprise de solutions informatiques basée à Brazzaville. Nous accompagnons les professionnels et organisations avec des solutions complètes : infrastructures réseau, maintenance, développement web &amp; logiciel, sécurité et téléphonie IP.</p>

        <ul class="apropos-points">
          <li>
            <span class="apropos-point-icon">{!! $icoPin !!}</span>
            <div><strong>Deux agences</strong><span>À Brazzaville et à Pointe-Noire, au plus près de vous.</span></div>
          </li>
          <li>
            <span class="apropos-point-icon">{!! $icoLayers !!}</span>
            <div><strong>Des solutions complètes</strong><span>Réseaux, développement, sécurité, téléphonie IP et fibre optique.</span></div>
          </li>
          <li>
            <span class="apropos-point-icon">{!! $icoWrench !!}</span>
            <div><strong>Maintenance &amp; assistance</strong><span>Suivi et dépannage de votre parc informatique.</span></div>
          </li>
        </ul>

        <a href="#services" class="btn btn--blue">Découvrir nos services {!! $icoArrow !!}</a>
      </div>
    </div>
  </div>
</section>

{{-- ══════════ SERVICES ══════════ --}}
@php
  $defaultServices = [
    ['name'=>'Systèmes réseaux','description'=>'Conception, déploiement et administration de réseaux informatiques performants et sécurisés.'],
    ['name'=>'Maintenance','description'=>'Maintenance préventive et corrective de votre parc informatique pour une continuité optimale.'],
    ['name'=>'Développement web','description'=>'Sites vitrines, applications web et plateformes sur mesure, modernes et responsives.'],
    ['name'=>'Logiciel','description'=>'Solutions logicielles adaptées à vos processus métier pour gagner en efficacité.'],
    ['name'=>'Sécurité & contrôle','description'=>"Vidéosurveillance, contrôle d'accès et cybersécurité pour protéger vos actifs."],
    ['name'=>'Téléphonie IP','description'=>'Solutions de communication unifiée et téléphonie IP pour connecter vos équipes.'],
  ];
  $displayServices = $services->count() ? $services : collect($defaultServices);
@endphp
<section id="services" class="services" data-constellation>
  <div class="services-glow" aria-hidden="true"></div>
  <div class="container">
    <div class="section-heading section-heading--dark" data-reveal>
      <span class="label">Ce que nous faisons</span>
      <h2>Nos Services</h2>
      <div class="bar"></div>
      <p>Des solutions complètes et adaptées à vos besoins informatiques</p>
    </div>

    <div class="services-grid" data-reveal-stagger>
      @foreach($displayServices as $i => $service)
        @php
          $name = is_object($service) ? $service->name : $service['name'];
          $desc = is_object($service) ? $service->description : $service['description'];
          $iconUrl = is_object($service) ? ($service->icon_url ?? null) : null;
        @endphp
        <article class="service-card" data-reveal data-spotlight>
          <div class="service-card-top">
            <span class="service-icon">
              @if($iconUrl)
                <img src="{{ $iconUrl }}" alt="" loading="lazy">
              @else
                {!! $icoLayers !!}
              @endif
            </span>
            <span class="service-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
          </div>
          <h3>{{ $name }}</h3>
          <p>{{ $desc }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ══════════ PARTENAIRES ══════════ --}}
@if($partenaires->count())
<section id="partenaires" class="partners-bg" style="padding-bottom:3rem">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">Ils nous font confiance</span>
      <h2>Nos Partenaires</h2>
      <div class="bar"></div>
    </div>
  </div>
  <div class="marquee-wrapper">
    <div class="marquee-track">
      @foreach([false, true] as $copy)
      @foreach($partenaires as $p)
      <div class="partner-item" title="{{ $p->name }}" @if($copy) aria-hidden="true" @endif>
        @if($p->logo_url)
          <img src="{{ $p->logo_url }}" alt="{{ $copy ? '' : $p->name }}" loading="lazy">
        @else
          <span>{{ $p->name }}</span>
        @endif
      </div>
      @endforeach
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ══════════ GALERIE ══════════ --}}
@if($galeries->count())
<section id="galerie">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">Notre galerie</span>
      <h2>Photos</h2>
      <div class="bar"></div>
      <p>Quelques moments et réalisations en images</p>
    </div>
  </div>
  <div class="galerie-grid" data-reveal-stagger>
    @foreach($galeries as $g)
    <div class="galerie-item" data-reveal role="button" tabindex="0"
         aria-label="Agrandir : {{ $g->title }}"
         data-src="{{ $g->image_url }}" data-title="{{ $g->title }}" data-desc="{{ $g->description }}">
      <img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy">
      <span class="galerie-zoom" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg></span>
      <div class="galerie-overlay">
        <h4>{{ $g->title }}</h4>
        @if($g->description)
          <p>{{ $g->description }}</p>
        @endif
      </div>
    </div>
    @endforeach
  </div>
</section>

{{-- Lightbox --}}
<div class="lb-backdrop" id="lb-backdrop" role="dialog" aria-modal="true" aria-labelledby="lb-title" aria-hidden="true">
  <div class="lb-box">
    <button class="lb-close" type="button" aria-label="Fermer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
    <div class="lb-stage">
      <img id="lb-img" class="lb-img" src="" alt="">
      <button class="lb-nav lb-prev" type="button" aria-label="Photo précédente"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>
      <button class="lb-nav lb-next" type="button" aria-label="Photo suivante"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
    </div>
    <div class="lb-info">
      <div>
        <h3 id="lb-title"></h3>
        <p id="lb-desc"></p>
      </div>
      <span class="lb-count" id="lb-count" aria-live="polite"></span>
    </div>
  </div>
</div>
@endif

{{-- ══════════ ACTUALITÉS ══════════ --}}
@if($actualities->count())
<section id="actualities">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">Blog</span>
      <h2>Actualités</h2>
      <div class="bar"></div>
      <p>Les dernières nouvelles de TOP INFO et du monde IT</p>
    </div>
  </div>
  <div class="actu-grid" data-reveal-stagger>
    @foreach($actualities as $actu)
    <article class="actu-card" data-reveal>
      <div class="actu-card-media">
      @if($actu->image_url)
        <img src="{{ $actu->image_url }}" alt="{{ $actu->title }}" loading="lazy">
      @else
        <div class="actu-card-img-placeholder">
          <svg style="width:50px;height:50px;color:#93c5fd" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5"/></svg>
        </div>
      @endif
      </div>
      <div class="actu-card-body">
        @if($actu->publication_date)
          <time class="actu-date" datetime="{{ \Carbon\Carbon::parse($actu->publication_date)->toDateString() }}">{{ \Carbon\Carbon::parse($actu->publication_date)->locale('fr')->translatedFormat('d F Y') }}</time>
        @endif
        <h3>{{ $actu->title }}</h3>
        <p>{{ Str::limit($actu->description ?? $actu->content ?? '', 100) }}</p>
      </div>
    </article>
    @endforeach
  </div>
</section>
@endif

@include('partials.site-footer')

@include('partials.stats-tracker')
</body>
</html>
