{{--
  Aperçu de partage (WhatsApp, Facebook, LinkedIn…) + données structurées Google.
  Paramètres : $seoTitle, $seoDescription, $seoImage (chemin dans public/).
  Les URL absolues viennent de APP_URL : il doit valoir https://www.topinfocongo.com en production.
--}}
@php
  $seoUrl = url()->current();
  $seoImg = asset($seoImage ?? 'images/opt/og-topinfo.jpg');
  $hours = [[
      '@type' => 'OpeningHoursSpecification',
      'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
      'opens' => '08:00', 'closes' => '16:00',
  ]];
  $ld = [
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => 'TOP INFO',
      'url' => url('/'),
      'logo' => asset('images/logo-topinfo.png'),
      'description' => 'Solutions informatiques à Brazzaville et Pointe-Noire : réseaux, maintenance, développement, sécurité, téléphonie IP et facturation électronique SFEC.',
      'subOrganization' => [
          [
              '@type' => 'LocalBusiness', 'name' => 'TOP INFO – Brazzaville',
              'telephone' => '+242061062323', 'image' => asset('images/logo-topinfo.png'),
              'address' => ['@type' => 'PostalAddress', 'streetAddress' => '57, avenue des 3 Martyrs, rond-point Koulounda', 'addressLocality' => 'Brazzaville', 'addressCountry' => 'CG'],
              'openingHoursSpecification' => $hours,
          ],
          [
              '@type' => 'LocalBusiness', 'name' => 'TOP INFO – Pointe-Noire',
              'telephone' => '+242061052323', 'image' => asset('images/logo-topinfo.png'),
              'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Mpita, derrière la Brasserie', 'addressLocality' => 'Pointe-Noire', 'addressCountry' => 'CG'],
              'openingHoursSpecification' => $hours,
          ],
      ],
  ];
@endphp
  <link rel="canonical" href="{{ $seoUrl }}">
  <meta name="theme-color" content="#0A1F6E">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="fr_FR">
  <meta property="og:site_name" content="TOP INFO">
  <meta property="og:title" content="{{ $seoTitle }}">
  <meta property="og:description" content="{{ $seoDescription }}">
  <meta property="og:url" content="{{ $seoUrl }}">
  <meta property="og:image" content="{{ $seoImg }}">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="{{ $seoTitle }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $seoTitle }}">
  <meta name="twitter:description" content="{{ $seoDescription }}">
  <meta name="twitter:image" content="{{ $seoImg }}">
  <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
