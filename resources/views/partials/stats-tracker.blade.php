{{-- Compteur interne : envoie les actions importantes des visiteurs (voir StatsController@event) --}}
<script>
  window.topinfoTrack = function (name, label) {
    try {
      const url = @json(route('stats.event'));
      const data = new FormData();
      data.append('_token', @json(csrf_token()));
      data.append('name', name);
      if (label) data.append('label', String(label).slice(0, 80));
      if (!(navigator.sendBeacon && navigator.sendBeacon(url, data))) {
        fetch(url, { method: 'POST', body: data, keepalive: true, credentials: 'same-origin' });
      }
    } catch (e) { /* le suivi ne doit jamais gêner le visiteur */ }
  };

  document.addEventListener('click', function (e) {
    const tel = e.target.closest('a[href^="tel:"]:not([data-no-track])');
    if (tel) window.topinfoTrack('tel_click', tel.getAttribute('href').slice(4));

    const demo = e.target.closest('[data-produit]');
    if (demo) window.topinfoTrack('demo_click', demo.dataset.produit);
  });
</script>
