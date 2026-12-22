<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Facturation électronique certifiée SFEC au Congo : qui est concerné, échéances, obligations, risques et accompagnement par TOP INFO pour vous mettre en conformité.">
  <title>Facturation électronique SFEC au Congo – TOP INFO</title>
  <link rel="icon" type="image/png" href="{{ asset('images/logo-topinfo.png') }}">
  @include('partials.seo', ['seoTitle' => 'Facturation électronique SFEC au Congo – TOP INFO', 'seoDescription' => "La facture certifiée SFEC est obligatoire. TOP INFO vous accompagne de l'audit jusqu'à l'homologation.", 'seoImage' => 'images/opt/og-sfec.jpg'])
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
  <script>
    document.documentElement.classList.add('js');
    setTimeout(function () { if (!window.__tiReady) document.documentElement.classList.remove('js'); }, 3000);
  </script>
  {{-- Styles et comportements communs (navigation, pied de page, fêtes…). Les styles propres à la page suivent. --}}
  @vite(['resources/css/site.css', 'resources/js/site.js'])
  <style>
    :root {
      --blue-deep:   #0A1F6E;
      --blue-mid:    #1A3FA8;
      --blue-bright: #2563EB;
      --blue-light:  #60A5FA;
      --green:       #1E7A3C;
      --green-soft:  #E8F5EC;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { font-family: 'Inter', sans-serif; background: #f8faff; color: #1e293b; }
    h1, h2, h3, h4 { font-family: 'Space Grotesk', sans-serif; }
    a { color: inherit; }

    /* ── COMMUN ── */
    section { padding: 5rem 2rem; }
    .container { max-width: 1140px; margin: 0 auto; }
    .section-heading { text-align: center; margin-bottom: 3rem; }
    .section-heading h2 { font-size: clamp(1.7rem, 4vw, 2.5rem); font-weight: 800; color: var(--blue-deep); line-height: 1.2; }
    .section-heading p { color: #64748b; margin-top: .6rem; max-width: 620px; margin-inline: auto; font-size: .95rem; line-height: 1.6; }
    .bar { width: 54px; height: 4px; background: linear-gradient(90deg, var(--green), #34a853); border-radius: 4px; margin: .75rem auto 0; }
    .label { display: inline-block; color: var(--green); font-weight: 700; letter-spacing: .12em; text-transform: uppercase; font-size: .72rem; margin-bottom: .4rem; }
    .source { font-size: .75rem; color: #94a3b8; margin-top: 1.5rem; text-align: center; }
    .source a { color: var(--blue-bright); }
    .btn-primary { display: inline-flex; align-items: center; gap: .5rem; padding: .9rem 1.8rem; background: linear-gradient(135deg, #22a04e, var(--green)); color: #fff; border-radius: 14px; text-decoration: none; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: .92rem; box-shadow: 0 8px 26px rgba(30,122,60,.35); border: none; cursor: pointer; transition: transform .2s; }
    .btn-primary:hover { transform: translateY(-2px); }
    .btn-outline { display: inline-flex; align-items: center; gap: .5rem; padding: .9rem 1.8rem; border: 2px solid rgba(255,255,255,.55); color: #fff; border-radius: 14px; text-decoration: none; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: .92rem; transition: background .2s; }
    .btn-outline:hover { background: rgba(255,255,255,.1); }

    /* ── 1. HERO ── */
    .s-hero { position: relative; overflow: hidden; background: linear-gradient(135deg, var(--blue-deep) 0%, var(--blue-mid) 60%, #1d5bd8 100%); color: #fff; padding: 5rem 2rem 6rem; }
    .s-hero::after { content: ''; position: absolute; right: -120px; top: -120px; width: 420px; height: 420px; border-radius: 50%; border: 40px solid rgba(52,168,83,.18); }
    .s-hero-inner { position: relative; z-index: 2; max-width: 1140px; margin: 0 auto; display: grid; grid-template-columns: 1.3fr 1fr; gap: 3rem; align-items: center; }
    .s-tag { display: inline-flex; align-items: center; gap: .5rem; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.25); padding: .35rem .9rem; border-radius: 999px; font-size: .75rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: #d1fae5; }
    .s-tag i { width: 8px; height: 8px; border-radius: 50%; background: #34d399; display: block; }
    .s-hero h1 { font-size: clamp(2rem, 4.6vw, 3.4rem); font-weight: 800; line-height: 1.1; margin: 1.1rem 0 1rem; }
    .s-hero h1 span { color: #6ee7a0; }
    .s-hero p.lead { color: #c7d8fb; font-size: 1.05rem; line-height: 1.65; max-width: 560px; margin-bottom: 2rem; }
    .s-hero-btns { display: flex; gap: 1rem; flex-wrap: wrap; }
    .countdown { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.2); border-radius: 22px; padding: 1.8rem; backdrop-filter: blur(6px); text-align: center; }
    .countdown h3 { font-size: .8rem; letter-spacing: .1em; text-transform: uppercase; color: #a7c4f7; font-weight: 700; }
    .countdown .cd-date { font-size: 1.25rem; font-weight: 700; margin: .4rem 0 1.2rem; }
    .cd-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: .6rem; }
    .cd-box { background: rgba(10,31,110,.55); border-radius: 14px; padding: .9rem .3rem; }
    .cd-box b { display: block; font-family: 'Space Grotesk', sans-serif; font-size: clamp(1.5rem, 3vw, 2.1rem); line-height: 1; }
    .cd-box small { font-size: .68rem; color: #a7c4f7; text-transform: uppercase; letter-spacing: .06em; }
    .countdown p { font-size: .8rem; color: #c7d8fb; margin-top: 1.1rem; line-height: 1.5; }
    .countdown .cd-done { font-size: 1rem; font-weight: 600; color: #fff; margin: .8rem 0 0; }

    /* ── 2. C'EST QUOI ── */
    .flow { display: grid; grid-template-columns: 1fr auto 1fr auto 1fr; gap: 1rem; align-items: stretch; margin-bottom: 3.5rem; }
    .flow-step { background: #fff; border: 1px solid #dbeafe; border-radius: 20px; padding: 1.6rem 1.4rem; text-align: center; }
    .flow-ic { width: 58px; height: 58px; border-radius: 16px; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; background: #EFF6FF; color: var(--blue-bright); }
    .flow-step.ok .flow-ic { background: var(--green-soft); color: var(--green); }
    .flow-ic svg { width: 30px; height: 30px; }
    .flow-step h3 { font-size: 1rem; color: var(--blue-deep); margin-bottom: .35rem; }
    .flow-step p { font-size: .84rem; color: #64748b; line-height: 1.55; }
    .flow-arrow { display: flex; align-items: center; color: #93c5fd; }
    .flow-arrow svg { width: 32px; height: 32px; }
    .oblig-head { text-align: center; font-size: 1.25rem; color: var(--blue-deep); margin-bottom: 1.5rem; }
    .oblig-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.2rem; }
    .oblig { background: #fff; border-radius: 18px; border: 1px solid #e0eaff; padding: 1.4rem; border-top: 4px solid var(--green); }
    .oblig h4 { color: var(--blue-deep); font-size: .95rem; margin-bottom: .4rem; }
    .oblig p { font-size: .84rem; color: #64748b; line-height: 1.6; }

    /* ── 3. CONCERNÉ ── */
    #concerne { background: linear-gradient(180deg, #f0f5ff 0%, #f8faff 100%); }
    .cat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
    .cat { background: #fff; border-radius: 22px; border: 1px solid #dbeafe; padding: 1.8rem 1.5rem; display: flex; flex-direction: column; transition: transform .3s, box-shadow .3s; }
    .cat:hover { transform: translateY(-5px); box-shadow: 0 20px 50px rgba(37,99,235,.13); }
    .cat-code { font-family: 'Space Grotesk', sans-serif; font-weight: 800; font-size: 1.7rem; color: var(--blue-bright); }
    .cat h3 { font-size: 1.05rem; color: var(--blue-deep); margin: .1rem 0 .7rem; }
    .cat p { font-size: .85rem; color: #64748b; line-height: 1.6; flex: 1; }
    .cat-date { margin-top: 1.2rem; padding: .8rem 1rem; border-radius: 12px; background: #EFF6FF; font-size: .82rem; color: var(--blue-deep); }
    .cat-date b { display: block; font-size: 1.05rem; }
    .cat-date.live { background: var(--green-soft); color: var(--green); }
    .cat-date em { font-style: normal; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; }
    .chips { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .9rem; }
    .chips small { width: 100%; font-size: .7rem; color: #94a3b8; text-transform: uppercase; letter-spacing: .06em; font-weight: 700; }
    .chip { font-size: .74rem; font-weight: 600; padding: .3rem .65rem; border-radius: 999px; background: #f1f5f9; color: #334155; }

    /* ── 4. RISQUES ── */
    #risques { background: #fff; }
    .risk-wrap { display: grid; grid-template-columns: 1fr 1fr; gap: 2.5rem; align-items: center; }
    .risk-intro h2 { font-size: clamp(1.6rem, 3.6vw, 2.3rem); color: var(--blue-deep); line-height: 1.2; margin-bottom: 1rem; }
    .risk-intro p { color: #64748b; line-height: 1.7; }
    .quote { margin-top: 1.5rem; padding: 1.2rem 1.4rem; border-left: 4px solid #dc2626; background: #fef2f2; border-radius: 0 14px 14px 0; color: #7f1d1d; font-size: .92rem; line-height: 1.6; }
    .quote cite { display: block; font-style: normal; font-size: .72rem; color: #b91c1c; margin-top: .5rem; }
    .risk-list { display: grid; gap: 1rem; }
    .risk { display: flex; gap: 1rem; padding: 1.2rem 1.3rem; border-radius: 16px; border: 1px solid #fde2e2; background: #fffafa; }
    .risk-ic { flex: 0 0 42px; height: 42px; border-radius: 12px; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; }
    .risk-ic svg { width: 22px; height: 22px; }
    .risk h4 { font-size: .95rem; color: #1e293b; margin-bottom: .25rem; }
    .risk p { font-size: .83rem; color: #64748b; line-height: 1.55; }

    /* ── 5. SOLUTIONS ── */
    #solutions { background: linear-gradient(180deg, #f0f5ff 0%, #f8faff 100%); }
    .sol-ic { width: 56px; height: 56px; border-radius: 16px; background: linear-gradient(135deg, var(--blue-bright), var(--blue-deep)); color: #fff; display: flex; align-items: center; justify-content: center; margin-bottom: 1.1rem; }
    .sol-ic svg { width: 28px; height: 28px; }
    .prod-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
    .prod { position: relative; background: #fff; border-radius: 22px; border: 1px solid #dbeafe; padding: 1.8rem; display: flex; flex-direction: column; transition: transform .3s, box-shadow .3s; }
    .prod:hover { transform: translateY(-5px); box-shadow: 0 22px 55px rgba(37,99,235,.14); }
    .prod-star { border: 2px solid var(--green); }
    .prod[data-badge]::before { content: attr(data-badge); position: absolute; top: -12px; right: 1.5rem; background: var(--green); color: #fff; font-size: .68rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; padding: .3rem .75rem; border-radius: 999px; }
    .prod-top { display: flex; gap: 1rem; align-items: center; margin-bottom: 1.1rem; }
    .prod-top .sol-ic { margin: 0; flex: 0 0 56px; }
    .prod-star .sol-ic { background: linear-gradient(135deg, #22a04e, var(--green)); }
    .prod h3 { font-size: 1.35rem; color: var(--blue-deep); line-height: 1.15; }
    .prod-tag { font-size: .85rem; color: var(--blue-bright); font-weight: 600; margin-top: .2rem; }
    .prod-for { font-size: .84rem; color: #334155; background: #f0f5ff; border-radius: 10px; padding: .55rem .8rem; margin-bottom: .8rem; }
    .prod-for b { color: var(--blue-deep); }
    .prod-desc { font-size: .88rem; color: #64748b; line-height: 1.65; margin-bottom: .8rem; }
    .prod-list { list-style: none; display: grid; gap: .4rem; margin-bottom: 1.1rem; }
    .prod-compat { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem; margin-bottom: 1.1rem; }
    .prod-compat small { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #94a3b8; margin-right: .2rem; }
    .prod-compat span { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: .8rem; color: var(--blue-deep); background: #fff; border: 1px solid #bfdbfe; padding: .3rem .75rem; border-radius: 8px; }
    .prod-list li { display: flex; gap: .5rem; font-size: .85rem; color: #1e293b; }
    .prod-list li::before { content: '✓'; color: var(--green); font-weight: 800; }
    .prod-cta { margin-top: auto; align-self: flex-start; font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: .86rem; color: #fff; background: var(--blue-bright); padding: .65rem 1.2rem; border-radius: 11px; text-decoration: none; transition: background .2s; }
    .prod-cta:hover { background: var(--blue-deep); }
    .prod-star .prod-cta { background: var(--green); }
    .included { display: flex; gap: 1.1rem; align-items: center; background: #fff; border: 1px dashed #93c5fd; border-radius: 18px; padding: 1.2rem 1.5rem; margin-bottom: 3.5rem; }
    .included .sol-ic { margin: 0; flex: 0 0 56px; }
    .included h4 { color: var(--blue-deep); font-size: 1rem; margin-bottom: .2rem; }
    .included p { font-size: .86rem; color: #64748b; line-height: 1.55; }
    .modes-head { text-align: center; margin-bottom: 1.5rem; }
    .modes-head h3 { font-size: 1.3rem; color: var(--blue-deep); }
    .modes-head p { font-size: .9rem; color: #64748b; margin-top: .4rem; }
    .modes { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    .mode { background: #fff; border: 1px solid #e0eaff; border-radius: 16px; padding: 1.2rem 1.3rem; }
    .mode h4 { font-size: .95rem; color: var(--blue-mid); margin-bottom: .3rem; }
    .mode p { font-size: .82rem; color: #64748b; line-height: 1.55; }
    .mode small { display: inline-block; margin-top: .6rem; font-size: .7rem; font-weight: 700; color: var(--green); background: var(--green-soft); padding: .2rem .55rem; border-radius: 999px; }

    /* ── 6. ÉTAPES ── */
    #etapes { background: #fff; }
    .steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.2rem; counter-reset: st; position: relative; }
    .steps::before { content: ''; position: absolute; top: 26px; left: 12%; right: 12%; height: 2px; background: #dbeafe; }
    .step { position: relative; text-align: center; padding: 0 .4rem; }
    .step-num { width: 52px; height: 52px; border-radius: 50%; margin: 0 auto 1rem; background: var(--blue-bright); color: #fff; font-family: 'Space Grotesk', sans-serif; font-weight: 800; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; position: relative; z-index: 2; box-shadow: 0 0 0 6px #fff; }
    .step:last-child .step-num { background: var(--green); }
    .step h4 { font-size: .98rem; color: var(--blue-deep); margin-bottom: .6rem; }
    .step .off { font-size: .8rem; color: #94a3b8; margin-bottom: .7rem; line-height: 1.5; }
    .step .us { font-size: .83rem; color: #1e293b; background: #f0f5ff; border-radius: 12px; padding: .8rem .9rem; line-height: 1.55; text-align: left; }
    .step .us b { color: var(--blue-bright); display: block; font-size: .72rem; text-transform: uppercase; letter-spacing: .06em; margin-bottom: .2rem; }
    .free { margin: 2.5rem auto 0; max-width: 760px; display: flex; gap: 1rem; align-items: center; background: var(--green-soft); border-radius: 16px; padding: 1.1rem 1.4rem; color: #14532d; font-size: .88rem; line-height: 1.55; }
    .free svg { flex: 0 0 28px; width: 28px; height: 28px; color: var(--green); }

    /* ── 5b. CLIENTS ── */
    #clients { background: #fff; }
    .cl-filters { display: flex; flex-wrap: wrap; justify-content: center; gap: .5rem; margin-bottom: 2rem; }
    .cl-filter { font: inherit; font-size: .82rem; font-weight: 600; color: #475569; background: #f1f5f9; border: 1px solid transparent; padding: .45rem 1rem; border-radius: 999px; cursor: pointer; transition: all .2s; }
    .cl-filter:hover { color: var(--blue-deep); }
    .cl-filter.active { background: var(--blue-deep); color: #fff; }
    .cl-filter small { opacity: .7; margin-left: .25rem; }
    .cl-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.2rem; }
    .cl { background: #fff; border: 1px solid #e0eaff; border-radius: 18px; padding: 1.4rem 1.2rem; text-align: center; transition: transform .3s, box-shadow .3s; }
    .cl:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(37,99,235,.12); }
    .cl[hidden] { display: none; }
    .cl-logo { height: 76px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
    .cl-logo img { max-width: 100%; max-height: 76px; object-fit: contain; }
    .cl-ini { width: 64px; height: 64px; border-radius: 50%; background: #EFF6FF; color: var(--blue-bright); font-family: 'Space Grotesk', sans-serif; font-weight: 800; font-size: 1.3rem; display: flex; align-items: center; justify-content: center; }
    .cl h3 { font-size: .95rem; color: var(--blue-deep); line-height: 1.3; }
    .cl-sect { font-size: .8rem; color: #64748b; margin: .2rem 0 .8rem; }
    .cl-sol { display: inline-block; font-size: .72rem; font-weight: 700; padding: .25rem .7rem; border-radius: 999px; background: #EFF6FF; color: var(--blue-bright); }
    .cl-sol.s-factura { background: var(--green-soft); color: var(--green); }

    /* ── 7. VIDÉOS ── */
    #videos { background: #fff; }
    .vid-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
    .vid { background: #fff; border-radius: 20px; border: 1px solid #dbeafe; overflow: hidden; transition: box-shadow .3s; }
    .vid:hover { box-shadow: 0 20px 50px rgba(37,99,235,.13); }
    .vid-media { position: relative; aspect-ratio: 16 / 9; background: var(--blue-deep); }
    .vid-media iframe, .vid-media video, .vid-media img { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; display: block; }
    .vid-media img { object-fit: cover; }
    .vid-media video { object-fit: contain; background: #000; }
    .vid-play { position: absolute; inset: 0; width: 100%; border: 0; cursor: pointer; background: transparent; display: flex; align-items: center; justify-content: center; }
    .vid-play span { width: 66px; height: 66px; border-radius: 50%; background: rgba(255,255,255,.95); color: var(--green); display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(0,0,0,.3); transition: transform .2s; }
    .vid-play:hover span { transform: scale(1.08); }
    .vid-play svg { width: 26px; height: 26px; margin-left: 4px; }
    .vid-fb { position: absolute; inset: 0; background: linear-gradient(135deg, #1877F2, var(--blue-deep)); display: flex; align-items: flex-end; padding: 1rem; color: rgba(255,255,255,.85); font-size: .75rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; }
    .vid-body { padding: 1.2rem 1.3rem 1.4rem; }
    .vid-body h3 { font-size: 1rem; color: var(--blue-deep); margin-bottom: .35rem; line-height: 1.3; }
    .vid-body p { font-size: .84rem; color: #64748b; line-height: 1.6; }

    /* ── 8. TEXTES ── */
    #textes { background: linear-gradient(180deg, #f0f5ff 0%, #f8faff 100%); }
    .docs { display: grid; grid-template-columns: repeat(2, 1fr); gap: .9rem; }
    .doc { display: flex; gap: 1rem; align-items: center; background: #fff; border: 1px solid #e0eaff; border-radius: 14px; padding: 1rem 1.2rem; text-decoration: none; transition: border-color .2s, box-shadow .2s; }
    a.doc:hover { border-color: #93c5fd; box-shadow: 0 8px 24px rgba(37,99,235,.1); }
    .doc-ic { flex: 0 0 40px; height: 40px; border-radius: 10px; background: #EFF6FF; color: var(--blue-bright); display: flex; align-items: center; justify-content: center; }
    a.doc .doc-ic { background: #fee2e2; color: #dc2626; }
    .doc-ic svg { width: 20px; height: 20px; }
    .doc h4 { font-size: .88rem; color: var(--blue-deep); }
    .doc p { font-size: .78rem; color: #64748b; margin-top: .15rem; line-height: 1.45; }
    .doc .pdf { margin-left: auto; font-size: .68rem; font-weight: 800; color: #dc2626; }
    .official { margin-top: 2rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .official > div { background: #fff; border-radius: 16px; border: 1px dashed #bfdbfe; padding: 1.2rem 1.4rem; font-size: .86rem; color: #475569; line-height: 1.6; }
    .official h4 { color: var(--blue-deep); font-size: .95rem; margin-bottom: .3rem; }
    .official a { color: var(--blue-bright); font-weight: 600; }

    /* ── 10. AUDIT ── */
    #audit { background: linear-gradient(135deg, var(--blue-deep) 0%, var(--blue-mid) 100%); color: #fff; }
    .audit-wrap { display: grid; grid-template-columns: 1fr 1.15fr; gap: 3rem; align-items: start; }
    .audit-intro h2 { font-size: clamp(1.7rem, 3.6vw, 2.4rem); line-height: 1.2; margin: .4rem 0 1rem; }
    .audit-intro .label { color: #6ee7a0; }
    .audit-intro p { color: #c7d8fb; line-height: 1.7; margin-bottom: 1.4rem; }
    .audit-intro ul { list-style: none; display: grid; gap: .7rem; margin-bottom: 1.8rem; }
    .audit-intro li { display: flex; gap: .6rem; color: #e0eaff; font-size: .92rem; }
    .audit-intro li::before { content: '✓'; color: #6ee7a0; font-weight: 800; }
    .audit-contact a { display: block; color: #fff; font-weight: 600; text-decoration: none; margin-bottom: .3rem; }
    .audit-contact small { color: #a7c4f7; }
    .form { background: #fff; color: #1e293b; border-radius: 22px; padding: 2rem; box-shadow: 0 30px 70px rgba(0,0,0,.25); }
    .form h3 { color: var(--blue-deep); font-size: 1.2rem; margin-bottom: 1.2rem; }
    .f-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .f-field { margin-bottom: 1rem; }
    .f-field label { display: block; font-size: .78rem; font-weight: 600; color: #334155; margin-bottom: .35rem; }
    .f-field input, .f-field select, .f-field textarea { width: 100%; padding: .75rem .9rem; border: 1px solid #cbd5e1; border-radius: 11px; font: inherit; font-size: .9rem; background: #f8fafc; color: #1e293b; }
    .f-field input:focus, .f-field select:focus, .f-field textarea:focus { outline: none; border-color: var(--blue-bright); background: #fff; box-shadow: 0 0 0 3px rgba(37,99,235,.15); }
    .f-field textarea { resize: vertical; min-height: 80px; }
    .form .btn-primary { width: 100%; justify-content: center; margin-top: .4rem; }
    .form .note { font-size: .74rem; color: #94a3b8; margin-top: .8rem; text-align: center; line-height: 1.5; }

    /* ── FOOTER ── */

    /* ── RESPONSIVE ── */
    @media (max-width: 1024px) {
      .s-hero-inner, .risk-wrap, .audit-wrap { grid-template-columns: 1fr; }
      .modes, .vid-grid { grid-template-columns: repeat(2, 1fr); }
      .cl-grid { grid-template-columns: repeat(3, 1fr); }
      .steps { grid-template-columns: repeat(2, 1fr); row-gap: 2rem; }
      .steps::before { display: none; }
    }
    @media (max-width: 768px) {
      section { padding: 3.5rem 1rem; }
      .s-hero { padding: 3.5rem 1rem 4rem; }
      .flow { grid-template-columns: 1fr; }
      .flow-arrow { justify-content: center; transform: rotate(90deg); }
      .cl-grid { grid-template-columns: repeat(2, 1fr); }
      .oblig-grid, .cat-grid, .prod-grid, .vid-grid, .modes, .steps, .docs, .official, .f-row { grid-template-columns: 1fr; }
      .form { padding: 1.5rem 1.2rem; }
    }
  </style>
  {{-- Améliorations propres à la page SFEC (essai du 20/12/2026) — pour revenir en arrière : retirer cette ligne. --}}
  @vite(['resources/css/sfec.css', 'resources/js/sfec.js'])
</head>
<body>


@php
  $navLinks = collect([
    ['href' => url('/'),              'label' => 'Accueil'],
    ['href' => url('/').'#apropos',   'label' => 'À propos'],
    ['href' => url('/').'#services',  'label' => 'Services'],
    ['href' => route('sfec'),         'label' => 'SFEC', 'sfec' => true, 'current' => true],
    ['href' => '#audit',              'label' => 'Audit gratuit'],
  ]);
  extract(require resource_path('views/partials/icons.php'));
@endphp
@include('partials.site-header')


<section class="s-hero" id="contenu">
  <div class="s-hero-inner">
    <div>
      <span class="s-tag"><i></i> Facturation électronique certifiée</span>
      <h1>La facture électronique certifiée est <span>obligatoire</span>. Êtes-vous prêt&nbsp;?</h1>
      <p class="lead">
        Depuis le 1er août 2026, les entreprises du Congo doivent émettre leurs factures via le
        <strong>Système de Facturation Électronique Certifiée (SFEC)</strong>.
        TOP INFO vous accompagne de l'audit jusqu'à l'homologation.
      </p>
      <div class="s-hero-btns">
        <a href="#audit" class="btn-primary">Demander un audit gratuit →</a>
        <a href="#concerne" class="btn-outline">Suis-je concerné&nbsp;?</a>
      </div>
    </div>

    {{-- Animation « facture certifiée » (décorative) --}}
    <div class="inv-scene" data-inv>
      <div class="inv" aria-hidden="true">
        <div class="inv-head">
          <span class="inv-title">Facture</span>
          <span class="inv-no">N° ·····</span>
        </div>
        <div class="inv-lines">
          <span style="--w:78%;--i:0"></span><span style="--w:62%;--i:1"></span><span style="--w:70%;--i:2"></span><span style="--w:48%;--i:3"></span>
        </div>
        <div class="inv-total"><span>Total TTC</span><i></i></div>
        <div class="inv-foot">
          <svg class="inv-qr" viewBox="0 0 21 21" shape-rendering="crispEdges"><path fill="currentColor" d="M0 0h7v7H0zM1 1v5h5V1zM2 2h3v3H2zM14 0h7v7h-7zM15 1v5h5V1zM16 2h3v3h-3zM0 14h7v7H0zM1 15v5h5v-5zM2 16h3v3H2zM9 0h2v2H9zM12 1h1v3h-1zM8 3h3v1H8zM9 5h1v3H9zM11 6h2v2h-2zM8 9h2v1H8zM0 9h3v1H0zM4 8h2v2H4zM11 9h3v2h-3zM15 8h2v1h-2zM18 9h3v2h-3zM9 12h2v3H9zM12 13h3v1h-3zM16 12h2v2h-2zM19 13h2v3h-2zM8 17h3v1H8zM12 16h1v5h-1zM14 15h2v2h-2zM17 17h2v1h-2zM9 19h2v2H9zM15 19h3v2h-3zM20 18h1v3h-1z"/></svg>
          <span class="inv-qr-label">QR code<br>de vérification</span>
        </div>
        <div class="inv-stamp"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>Certifiée SFEC</div>
      </div>
      <span class="inv-chip inv-chip--1" aria-hidden="true"><i></i>Transmise à la DGID</span>
      <span class="inv-chip inv-chip--2" aria-hidden="true"><i></i>Certifiée en temps réel</span>
      <p class="inv-caption"><i></i>Le SFEC est obligatoire pour toutes les catégories d'entreprises depuis le 1er décembre 2026.</p>
    </div>
  </div>
  <svg class="s-hero-arc" viewBox="0 0 420 420" aria-hidden="true"><circle cx="210" cy="210" r="190" pathLength="100"/></svg>
</section>

{{-- Logos des clients SFEC, juste sous le hero --}}
<div class="sfec-trust" data-reveal>
  <p>6 entreprises ont déjà réalisé leur intégration SFEC avec TOP INFO.</p>
  <a href="#clients" class="sfec-trust-logos" aria-label="Voir nos références SFEC">
    <img src="{{ asset('images/sfec/clients') }}/1791801142_logo-alucongo.png" alt="ALUCONGO" loading="lazy">
    <img src="{{ asset('images/sfec/clients') }}/1792161834_arc.png" alt="Assurances et Réassurances du Congo" loading="lazy">
    <img src="{{ asset('images/sfec/clients') }}/1791801275_centre-4mpng.png" alt="Centre 4M de Santé" loading="lazy">
    <img src="{{ asset('images/sfec/clients') }}/1797925370_fomico.jpg" alt="FOMICO" loading="lazy">
    <img src="{{ asset('images/opt/logo-sotra-400.webp') }}" alt="SOTRA CONGO TRANSIT" loading="lazy">
    <img src="{{ asset('images/sfec/clients') }}/1792161776_logo-1.png" alt="SYSNET" loading="lazy">
  </a>
</div>


<section id="quoi">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">Comprendre</span>
      <h2>C'est quoi le SFEC&nbsp;?</h2>
      <div class="bar"></div>
      <p>Le système national qui permet la génération, la transmission et la certification des factures de manière électronique, pour garantir leur authenticité et leur traçabilité fiscale.</p>
    </div>

    <div class="flow" data-reveal data-flow>
      <div class="flow-step">
        <div class="flow-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg></div>
        <h3>1. Vous facturez</h3>
        <p>Depuis votre caisse, votre logiciel, votre ERP ou la plateforme e-Facture.</p>
      </div>
      <div class="flow-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></div>
      <div class="flow-step">
        <div class="flow-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 4v5c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V7l8-4z"/></svg></div>
        <h3>2. Le SFEC certifie</h3>
        <p>La facture est transmise en temps réel à l'administration fiscale (DGID), qui la certifie.</p>
      </div>
      <div class="flow-arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></div>
      <div class="flow-step ok">
        <div class="flow-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3"/></svg></div>
        <h3>3. Votre client reçoit</h3>
        <p>Une facture certifiée, avec un QR code qui permet d'en vérifier l'authenticité.</p>
      </div>
    </div>

    <h3 class="oblig-head" data-reveal>Ce que le décret impose aux entreprises</h3>
    <div class="oblig-grid">
      <div class="oblig" data-reveal>
        <h4>Émettre et remettre</h4>
        <p>Générer une facture électronique certifiée pour chaque transaction et la remettre systématiquement au client.</p>
      </div>
      <div class="oblig" data-reveal>
        <h4>Utiliser un système homologué</h4>
        <p>Facturer avec un terminal ou un logiciel homologué, ou à défaut via la plateforme e-Facture, sur tous les lieux de vente.</p>
      </div>
      <div class="oblig" data-reveal>
        <h4>Afficher et informer</h4>
        <p>Afficher « Exigez votre facture électronique certifiée » et signaler tout changement à l'administration sous 3 jours.</p>
      </div>
    </div>
  </div>
</section>


<section id="concerne">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">Calendrier</span>
      <h2>Suis-je concerné&nbsp;?</h2>
      <div class="bar"></div>
      <p>Toutes les entreprises sont concernées, selon un calendrier progressif par catégorie de contribuables.</p>
    </div>

    <div class="cat-grid">
                      <div class="cat" data-reveal>
          <div class="cat-code">UGE</div>
          <h3>Grandes entreprises</h3>
          <p>Entreprises majeures du tissu économique national, réalisant les chiffres d&#039;affaires les plus élevés.</p>
          <div class="chips">
            <small>Canaux recommandés</small>
            <span class="chip">API Intégration</span><span class="chip">TCC</span><span class="chip">TCC Serveur</span>          </div>
          <div class="cat-date live" data-since="2026-08-01">
            <span class="live-badge" hidden><i></i><span>En vigueur</span></span>
            <em>Obligatoire depuis le</em>
            <b>1er août 2026</b>
          </div>
        </div>
                      <div class="cat" data-reveal>
          <div class="cat-code">UME</div>
          <h3>Moyennes entreprises</h3>
          <p>PME en croissance et acteurs sectoriels structurés, dotés d&#039;une gestion comptable interne.</p>
          <div class="chips">
            <small>Canaux recommandés</small>
            <span class="chip">e-Facture web</span><span class="chip">TFC</span>          </div>
          <div class="cat-date live" data-since="2026-08-01">
            <span class="live-badge" hidden><i></i><span>En vigueur</span></span>
            <em>Obligatoire depuis le</em>
            <b>1er août 2026</b>
          </div>
        </div>
                      <div class="cat" data-reveal>
          <div class="cat-code">UTTPE</div>
          <h3>Très petites entreprises</h3>
          <p>Micro-entreprises, commerçants, artisans et prestataires de services locaux.</p>
          <div class="chips">
            <small>Canaux recommandés</small>
            <span class="chip">e-Facture web</span><span class="chip">Application mobile</span>          </div>
          <div class="cat-date live" data-since="2026-12-01">
            <span class="live-badge" hidden><i></i><span>En vigueur</span></span>
            <em>Obligatoire depuis le</em>
            <b>1er décembre 2026</b>
          </div>
        </div>
          </div>
    <p class="source">Votre catégorie (UGE, UME, UTTPE) est celle de votre centre des impôts.</p>
  </div>
</section>


<section id="risques">
  <div class="container risk-wrap">
    <div class="risk-intro" data-reveal>
      <span class="label" style="color:#dc2626">Attention</span>
      <h2>Ce que vous risquez sans facture certifiée</h2>
      <p>Le SFEC ne concerne pas seulement vos factures de vente. Selon l'article 2 du décret, tout agent économique est tenu de <strong>délivrer ou de se faire délivrer</strong> une facture électronique certifiée : vos achats sont aussi concernés.</p>
      <div class="quote">
        « En acceptant une facture non certifiée, vous vous exposez à un double risque financier et fiscal majeur : la perte de la déductibilité et une amende. »      </div>
    </div>
    <div class="risk-list">
      <div class="risk" data-reveal>
        <div class="risk-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg></div>
        <div>
          <h4>TVA non déductible</h4>
          <p>Une facture non certifiée reçue d'un fournisseur UME après le 1er août 2026 n'est pas déductible.</p>
        </div>
      </div>
      <div class="risk" data-reveal>
        <div class="risk-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M14.5 9.5c-.5-1-1.5-1.5-2.5-1.5-1.4 0-2.5.8-2.5 2s1.1 1.6 2.5 2 2.5.8 2.5 2-1.1 2-2.5 2c-1 0-2-.5-2.5-1.5M12 6.5V8M12 16v1.5"/></svg></div>
        <div>
          <h4>Amendes et sanctions</h4>
          <p>Les sanctions sont celles prévues par les textes fiscaux, définies notamment par la loi de finances 2025 (loi n°47-2024).</p>
        </div>
      </div>
      <div class="risk" data-reveal>
        <div class="risk-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M17 8l5 5M22 8l-5 5"/></svg></div>
        <div>
          <h4>Des clients qui refusent vos factures</h4>
          <p>Pour ne pas perdre leur déduction de TVA, vos clients professionnels exigeront des factures certifiées.</p>
        </div>
      </div>
    </div>
  </div>
</section>


<section id="solutions">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">TOP INFO</span>
      <h2>Nos solutions SFEC</h2>
      <div class="bar"></div>
      <p>Sans logiciel, avec un ERP ou sur un point de vente : TOP INFO a une solution pour vous mettre en conformité.</p>
    </div>

    {{-- Petit guide « Quelle solution pour moi ? » --}}
    <div class="guide" data-guide data-reveal>
      <div class="guide-head">
        <span class="guide-ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16.2 7.8-2.1 6.3-6.3 2.1 2.1-6.3z"/></svg></span>
        <div>
          <h3>Quelle solution pour moi&nbsp;?</h3>
          <p>Répondez à deux questions, nous vous indiquons la solution adaptée.</p>
        </div>
      </div>
      <div class="guide-q" data-q="erp">
        <p>Avez-vous déjà un logiciel de gestion ou un ERP&nbsp;?</p>
        <div class="guide-opts" role="group" aria-label="Avez-vous déjà un logiciel de gestion ou un ERP ?">
          <button type="button" data-a="oui">Oui</button><button type="button" data-a="non">Non</button>
        </div>
      </div>
      <div class="guide-q" data-q="pdv" hidden>
        <p>Vendez-vous sur un point de vente (boutique, caisse)&nbsp;?</p>
        <div class="guide-opts" role="group" aria-label="Vendez-vous sur un point de vente ?">
          <button type="button" data-a="oui">Oui</button><button type="button" data-a="non">Non</button>
        </div>
      </div>
      <div class="guide-result" aria-live="polite" hidden>
        <p><span>Notre recommandation&nbsp;:</span> <b data-guide-name></b></p>
        <div class="guide-actions">
          <a href="#" class="guide-see" data-guide-see>Voir la solution →</a>
          <button type="button" class="guide-reset" data-guide-reset>Recommencer</button>
        </div>
      </div>
    </div>

    <div class="prod-grid">
              <article class="prod prod-star" data-reveal data-sol="factura" id="sol-factura"  data-badge="Notre application" >
          <div class="prod-top">
            <div class="sol-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M9 13l2 2 4-4"/></svg></div>
            <div>
              <h3>Factura</h3>
              <p class="prod-tag">L&#039;application de facturation certifiée SFEC</p>
            </div>
          </div>
          <p class="prod-for"><b>Pour qui&nbsp;?</b> Entreprises et commerces sans logiciel de facturation.</p>
          <p class="prod-desc">Avec Factura, vous gérez toute votre facturation dans une application web, et chaque facture est certifiée par le SFEC.</p>
          <ul class="prod-list">
            <li>Factures et avoirs certifiés SFEC</li><li>Gestion des clients et du catalogue produits</li><li>Rapports et suivi de votre activité</li><li>En ligne ou installée en local, selon votre choix</li>          </ul>
                    <a href="#audit" class="prod-cta" data-produit="Factura">Demander une démo →</a>
        </article>
              <article class="prod" data-reveal data-sol="tconnector" id="sol-tconnector" >
          <div class="prod-top">
            <div class="sol-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 7H5a2 2 0 00-2 2v6a2 2 0 002 2h4M15 7h4a2 2 0 012 2v6a2 2 0 01-2 2h-4M8 12h8"/></svg></div>
            <div>
              <h3>T-Connector</h3>
              <p class="prod-tag">Le pont entre votre ERP et le SFEC</p>
            </div>
          </div>
          <p class="prod-for"><b>Pour qui&nbsp;?</b> Entreprises qui disposent déjà d&#039;un ERP.</p>
          <p class="prod-desc">T-Connector relie votre ERP à la plateforme SFEC pour certifier vos factures : vous gardez votre logiciel et vos habitudes.</p>
          <ul class="prod-list">
            <li>Vous conservez votre ERP actuel</li><li>Certification automatique, sans double saisie</li>          </ul>
                      <div class="prod-compat">
              <small>Compatible avec</small>
              <span>SAP</span><span>Sage</span><span>Odoo</span>            </div>
                    <a href="#audit" class="prod-cta" data-produit="T-Connector">Connecter mon ERP →</a>
        </article>
              <article class="prod" data-reveal data-sol="tpe" id="sol-tpe"  data-badge="Homologués SFEC" >
          <div class="prod-top">
            <div class="sol-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M8 6h8v4H8zM8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/></svg></div>
            <div>
              <h3>Terminaux TPE</h3>
              <p class="prod-tag">Terminaux de paiement homologués SFEC</p>
            </div>
          </div>
          <p class="prod-for"><b>Pour qui&nbsp;?</b> Commerces, boutiques et points de vente.</p>
          <p class="prod-desc">Des terminaux de paiement par carte homologués SFEC : vous encaissez vos clients et restez en conformité sur vos points de vente.</p>
          <ul class="prod-list">
            <li>Homologués SFEC</li><li>Paiement par carte bancaire</li><li>Un seul interlocuteur pour le matériel et la conformité</li>          </ul>
                    <a href="#audit" class="prod-cta" data-produit="Terminaux TPE">Demander un devis →</a>
        </article>
              <article class="prod" data-reveal data-sol="mesure" id="sol-mesure" >
          <div class="prod-top">
            <div class="sol-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 18l6-6-6-6M8 6l-6 6 6 6"/></svg></div>
            <div>
              <h3>Applications sur mesure</h3>
              <p class="prod-tag">Votre application, avec l&#039;intégration SFEC</p>
            </div>
          </div>
          <p class="prod-for"><b>Pour qui&nbsp;?</b> Entreprises aux besoins spécifiques ou aux gros volumes.</p>
          <p class="prod-desc">Nous développons l&#039;application dont votre métier a besoin, avec la certification SFEC intégrée dès la conception.</p>
          <ul class="prod-list">
            <li>Conçue pour votre métier</li><li>Intégration SFEC incluse</li>          </ul>
                    <a href="#audit" class="prod-cta" data-produit="Applications sur mesure">Parler de mon projet →</a>
        </article>
          </div>

    <div class="included" data-reveal>
      <div class="sol-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8"/></svg></div>
      <div>
        <h4>Avec chaque solution : l'accompagnement TOP INFO</h4>
        <p>Audit de votre situation, choix du mode de connexion, suivi jusqu'à l'homologation et formation de vos équipes.</p>
      </div>
    </div>

    <div class="modes-head" data-reveal>
      <h3>Quel mode de connexion pour votre entreprise&nbsp;?</h3>
      <p>Le SFEC propose plusieurs canaux. Nous vous aidons à choisir selon votre volume de factures et vos outils.</p>
    </div>
    <div class="modes">
      <div class="mode" data-reveal>
        <h4>e-Facture web</h4>
        <p>Plateforme en ligne : vous saisissez vos factures depuis un navigateur. Idéal pour démarrer avec peu de factures.</p>
        <small>UME · UTTPE</small>
      </div>
      <div class="mode" data-reveal>
        <h4>Application mobile</h4>
        <p>Facturez depuis votre smartphone, sans ordinateur. Adapté aux commerçants et artisans.</p>
        <small>UTTPE</small>
      </div>
      <div class="mode" data-reveal>
        <h4>TFC – Terminal de Facturation Certifiée</h4>
        <p>Un terminal homologué pour vos points de vente, adapté aux commerces sans équipement informatique. <strong>TOP INFO fournit des terminaux homologués.</strong></p>
        <small>UME</small>
      </div>
      <div class="mode" data-reveal>
        <h4>TCC</h4>
        <p>Terminal certifié qui se raccorde à votre système de facturation existant.</p>
        <small>UGE</small>
      </div>
      <div class="mode" data-reveal>
        <h4>TCC Serveur</h4>
        <p>Certification centralisée sur serveur, pour les entreprises à plusieurs sites ou à fort volume.</p>
        <small>UGE</small>
      </div>
      <div class="mode" data-reveal>
        <h4>API Intégration</h4>
        <p>Connexion directe de votre ERP (SAP, Sage, Odoo…) au SFEC : la certification est automatique. C'est ce que fait <strong>T-Connector</strong>.</p>
        <small>UGE</small>
      </div>
    </div>
  </div>
</section>


<section id="clients">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">Références</span>
      <h2>Ils nous font confiance</h2>
      <div class="bar"></div>
      <p>6 entreprises ont déjà réalisé leur intégration SFEC avec TOP INFO.</p>
    </div>

          <div class="cl-filters" data-reveal role="group" aria-label="Filtrer par solution">
        <span class="cl-pill" aria-hidden="true"></span>
        <button type="button" class="cl-filter active" data-filter="">Toutes<small>6</small></button>
                              <button type="button" class="cl-filter" data-filter="Factura">Factura<small>2</small></button>
                                        <button type="button" class="cl-filter" data-filter="T-Connector">T-Connector<small>4</small></button>
                                                            </div>
    
    <div class="cl-grid">
              <article class="cl" data-reveal data-solution="T-Connector">
          <div class="cl-logo">
                          <img src="{{ asset('images/sfec/clients') }}/1791801142_logo-alucongo.png" alt="Logo ALUCONGO" loading="lazy">
                      </div>
          <h3>ALUCONGO</h3>
          <p class="cl-sect">Commerce</p>
          <span class="cl-sol ">T-Connector</span>
        </article>
              <article class="cl" data-reveal data-solution="T-Connector">
          <div class="cl-logo">
                          <img src="{{ asset('images/sfec/clients') }}/1792161834_arc.png" alt="Logo Assurances et Réassurances du Congo" loading="lazy">
                      </div>
          <h3>Assurances et Réassurances du Congo</h3>
          <p class="cl-sect">Assurance</p>
          <span class="cl-sol ">T-Connector</span>
        </article>
              <article class="cl" data-reveal data-solution="Factura">
          <div class="cl-logo">
                          <img src="{{ asset('images/sfec/clients') }}/1791801275_centre-4mpng.png" alt="Logo Centre 4M de Santé du diagnostic et de l&#039;expertise" loading="lazy">
                      </div>
          <h3>Centre 4M de Santé du diagnostic et de l&#039;expertise</h3>
          <p class="cl-sect">Santé</p>
          <span class="cl-sol s-factura">Factura</span>
        </article>
              <article class="cl" data-reveal data-solution="T-Connector">
          <div class="cl-logo">
                          <img src="{{ asset('images/sfec/clients') }}/1797925370_fomico.jpg" alt="Logo FOMICO" loading="lazy">
                      </div>
          <h3>FOMICO</h3>
          <p class="cl-sect">Industrie</p>
          <span class="cl-sol ">T-Connector</span>
        </article>
              <article class="cl" data-reveal data-solution="Factura">
          <div class="cl-logo">
                          <img src="{{ asset('images/opt/logo-sotra-400.webp') }}" alt="Logo SOTRA CONGO TRANIT" loading="lazy">
                      </div>
          <h3>SOTRA CONGO TRANIT</h3>
          <p class="cl-sect">Transit</p>
          <span class="cl-sol s-factura">Factura</span>
        </article>
              <article class="cl" data-reveal data-solution="T-Connector">
          <div class="cl-logo">
                          <img src="{{ asset('images/sfec/clients') }}/1792161776_logo-1.png" alt="Logo SYSNET" loading="lazy">
                      </div>
          <h3>SYSNET</h3>
          <p class="cl-sect">Telecom</p>
          <span class="cl-sol ">T-Connector</span>
        </article>
          </div>
  </div>
</section>


<section id="etapes">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">Méthode</span>
      <h2>Comment ça se passe avec TOP INFO</h2>
      <div class="bar"></div>
      <p>L'adhésion au SFEC suit 4 étapes officielles. À chacune, nous faisons le travail technique à votre place.</p>
    </div>

    <div class="steps" data-steps>
      <div class="step" data-reveal>
        <div class="step-num">1</div>
        <h4>Prise de contact</h4>
        <p class="off">Prise de contact avec l'équipe SFEC.</p>
        <p class="us"><b>TOP INFO</b>Audit gratuit : nous identifions votre catégorie, le bon mode de connexion et préparons votre dossier (NIU, RCCM, coordonnées).</p>
      </div>
      <div class="step" data-reveal>
        <div class="step-num">2</div>
        <h4>Ouverture du compte</h4>
        <p class="off">L'équipe SFEC ouvre votre compte.</p>
        <p class="us"><b>TOP INFO</b>Nous vous assistons dans les démarches et la configuration de votre profil d'entreprise.</p>
      </div>
      <div class="step" data-reveal>
        <div class="step-num">3</div>
        <h4>Tests</h4>
        <p class="off">Connexion et tests dans l'environnement de test.</p>
        <p class="us"><b>TOP INFO</b>Nous réalisons l'intégration de votre caisse ou ERP et menons tous les tests.</p>
      </div>
      <div class="step" data-reveal>
        <div class="step-num">4</div>
        <h4>Homologation</h4>
        <p class="off">Homologation et passage en production par la DGID.</p>
        <p class="us"><b>TOP INFO</b>Nous vous accompagnons jusqu'à la validation, puis formons vos équipes.</p>
      </div>
    </div>

    <div class="free" data-reveal>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/></svg>
      <span>Bon à savoir : l'accès à la plateforme e-Facture, l'inscription en ligne et la procédure d'homologation sont <strong>entièrement gratuits</strong>.</span>
    </div>
  </div>
</section>


<section id="videos">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">En images</span>
      <h2>Vidéos et démonstrations</h2>
      <div class="bar"></div>
      <p>Découvrez le SFEC et nos solutions en action.</p>
    </div>

    <div class="vid-grid is-single">
              <article class="vid" data-reveal>
          <div class="vid-media">
                          
                              <img src="https://i.ytimg.com/vi/0FU_3RgJD6s/hqdefault.jpg" alt="" loading="lazy">
                            <button type="button" class="vid-play" data-embed="https://www.youtube-nocookie.com/embed/0FU_3RgJD6s?autoplay=1&amp;rel=0" aria-label="Lire la vidéo : Presentation SFEC">
                <span><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
              </button>
                      </div>
          <div class="vid-body">
            <span class="vid-kicker">Vidéo</span>
            <h3>Presentation SFEC</h3>
            <a href="#audit" class="vid-cta">Demander un audit gratuit →</a>
          </div>
        </article>
          </div>
  </div>
</section>


<section id="textes">
  <div class="container">
    <div class="section-heading" data-reveal>
      <span class="label">Réglementation</span>
      <h2>Les textes officiels</h2>
      <div class="bar"></div>
      <p>Le cadre légal du SFEC. Les documents sont hébergés sur le site officiel sfec.gouv.cg.</p>
    </div>

    <div class="docs">
                        <div class="doc" data-reveal>
                    <div class="doc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></div>
            <div>
              <h4>Directive CEMAC n°0120/25-UEAC-822-CM-42</h4>
              <p>Impose la facturation électronique certifiée à tous les États membres de la CEMAC.</p>
            </div>
                              </div>
                                <div class="doc" data-reveal>
                    <div class="doc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></div>
            <div>
              <h4>Loi n°47-2024 du 30 décembre 2024 (LF 2025)</h4>
              <p>Étend le cadre légal (CGI) et définit les sanctions applicables.</p>
            </div>
                              </div>
                                <div class="doc" data-reveal>
                    <div class="doc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></div>
            <div>
              <h4>Loi n°42-2025 du 31 décembre 2025 (LF 2026)</h4>
              <p>Mesures d&#039;incitation et avantages fiscaux pour les entreprises utilisant le SFEC.</p>
            </div>
                              </div>
                                <a class="doc" data-reveal href="https://sfec.gouv.cg/docs/decret-sfec-2026-101.pdf" target="_blank" rel="noopener">
                    <div class="doc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></div>
            <div>
              <h4>Décret n°2026-101 du 31 mars 2026</h4>
              <p>Mise en application : facture certifiée obligatoire, affichage, plateforme e-Facture.</p>
            </div>
            <span class="pdf">PDF ↗</span>                  </a>
                                <a class="doc" data-reveal href="https://sfec.gouv.cg/docs/arrete-1518-homologation-terminaux-logiciels-erp.pdf" target="_blank" rel="noopener">
                    <div class="doc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></div>
            <div>
              <h4>Arrêté n°1518</h4>
              <p>Homologation des terminaux et logiciels ERP.</p>
            </div>
            <span class="pdf">PDF ↗</span>                  </a>
                                <a class="doc" data-reveal href="https://sfec.gouv.cg/docs/arrete-1519-exigences-conformite-fiscale-terminaux-logiciels.pdf" target="_blank" rel="noopener">
                    <div class="doc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></div>
            <div>
              <h4>Arrêté n°1519</h4>
              <p>Exigences de conformité fiscale des terminaux et logiciels.</p>
            </div>
            <span class="pdf">PDF ↗</span>                  </a>
                                <a class="doc" data-reveal href="https://sfec.gouv.cg/docs/arrete-1520-avantages-fiscaux-entreprises.pdf" target="_blank" rel="noopener">
                    <div class="doc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></div>
            <div>
              <h4>Arrêté n°1520</h4>
              <p>Avantages fiscaux pour les entreprises.</p>
            </div>
            <span class="pdf">PDF ↗</span>                  </a>
                                <a class="doc" data-reveal href="https://sfec.gouv.cg/docs/arrete-1521-tarifs-homologation-agrement.pdf" target="_blank" rel="noopener">
                    <div class="doc-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></div>
            <div>
              <h4>Arrêté n°1521</h4>
              <p>Tarifs d&#039;homologation et d&#039;agrément.</p>
            </div>
            <span class="pdf">PDF ↗</span>                  </a>
                  </div>

    <div class="official">
      <div data-reveal>
        <h4>Guides et démonstrations officiels</h4>
        Guides d'intégration (API, TFC, TCC) et démonstrations interactives de la plateforme e-Facture :
        <a href="https://sfec.gouv.cg/ressources" target="_blank" rel="noopener">sfec.gouv.cg/ressources ↗</a>
      </div>
      <div data-reveal>
        <h4>Contact officiel SFEC</h4>
        Pour toute question à l'administration : <a href="tel:+242061340808" data-no-track>06 134 08 08</a>
        ou <a href="https://sfec.gouv.cg/contact" target="_blank" rel="noopener">formulaire de contact ↗</a>
      </div>
    </div>
  </div>
</section>


<section id="audit">
  <div class="container audit-wrap">
    <div class="audit-intro" data-reveal>
      <span class="label">Audit gratuit</span>
      <h2>Faites le point sur votre conformité SFEC</h2>
      <p>Laissez-nous vos coordonnées : un conseiller TOP INFO vous rappelle pour analyser votre situation, sans engagement.</p>
      <ul>
        <li>Votre catégorie et votre échéance</li>
        <li>Le mode de connexion adapté à vos outils</li>
        <li>Les étapes et le délai pour être en règle</li>
      </ul>
      <div class="audit-contact">
        <a href="tel:+242061062323">{!! $icoPhone !!}Brazzaville : +242 06 106 23 23</a>
        <a href="tel:+242061052323">{!! $icoPhone !!}Pointe-Noire : +242 06 105 23 23</a>
        <small>Lundi – Vendredi, 8h00 – 16h00</small>
      </div>
    </div>

    <form class="form" data-reveal id="audit-form" novalidate>
      <h3>Demande d'audit gratuit</h3>
      <div class="f-row">
        <div class="f-field">
          <label for="a-nom">Nom et prénom *</label>
          <input id="a-nom" name="nom" required autocomplete="name" aria-describedby="a-nom-err">
          <small class="f-err" id="a-nom-err" data-msg="Indiquez votre nom et prénom."></small>
        </div>
        <div class="f-field">
          <label for="a-tel">Téléphone *</label>
          <input id="a-tel" name="tel" type="tel" required autocomplete="tel" placeholder="06 000 00 00" aria-describedby="a-tel-err">
          <small class="f-err" id="a-tel-err" data-msg="Indiquez un numéro de téléphone valide."></small>
        </div>
      </div>
      <div class="f-row">
        <div class="f-field">
          <label for="a-ent">Entreprise *</label>
          <input id="a-ent" name="entreprise" required autocomplete="organization" aria-describedby="a-ent-err">
          <small class="f-err" id="a-ent-err" data-msg="Indiquez le nom de votre entreprise."></small>
        </div>
        <div class="f-field">
          <label for="a-prod">Solution qui vous intéresse</label>
          <select id="a-prod" name="produit">
            <option>Je ne sais pas encore</option>
            <option>Factura</option><option>T-Connector</option><option>Terminaux TPE</option><option>Applications sur mesure</option>          </select>
        </div>
      </div>
      <div class="f-row">
        <div class="f-field">
          <label for="a-cat">Catégorie</label>
          <select id="a-cat" name="categorie">
            <option>Je ne sais pas</option>
            <option>UGE – Grande entreprise</option>
            <option>UME – Moyenne entreprise</option>
            <option>UTTPE – Très petite entreprise</option>
          </select>
        </div>
        <div class="f-field">
          <label for="a-sys">Outil de facturation actuel</label>
          <select id="a-sys" name="systeme">
            <option>Factures manuelles / Word / Excel</option>
            <option>Caisse enregistreuse</option>
            <option>Logiciel de gestion / ERP</option>
            <option>Autre</option>
          </select>
        </div>
      </div>
      <div class="f-field">
        <label for="a-msg">Message (facultatif)</label>
        <textarea id="a-msg" name="message" placeholder="Nombre de points de vente, volume de factures, questions…"></textarea>
      </div>
      <button type="submit" class="btn-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M20.5 3.5A11 11 0 003.2 17.1L2 22l5-1.3a11 11 0 0013.5-17.2zM12 20a8 8 0 01-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1112 20zm4.4-6c-.2-.1-1.4-.7-1.6-.8s-.4-.1-.5.1-.6.8-.7.9-.3.2-.5.1a6.5 6.5 0 01-3.2-2.8c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.7-1.7c-.2-.5-.4-.4-.5-.4h-.5a1 1 0 00-.7.3 3 3 0 00-.9 2.2 5.2 5.2 0 001.1 2.7 11.8 11.8 0 004.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 001.8-1.2 2.2 2.2 0 00.1-1.2c0-.1-.2-.2-.4-.3z"/></svg>
        Envoyer ma demande via WhatsApp
      </button>
      <p class="f-done" role="status" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>WhatsApp s’est ouvert : il ne reste plus qu’à envoyer le message.</p>
      <p class="note">Votre demande s'ouvre dans WhatsApp, prête à être envoyée. Aucune donnée n'est enregistrée sur ce site.</p>
    </form>
  </div>
</section>


{{-- Barre fixe mobile : appeler / audit gratuit --}}
<div class="sfec-bar" id="sfec-bar" aria-hidden="true">
  <a href="tel:+242061062323" class="sfec-bar-call" tabindex="-1">{!! $icoPhone !!}Appeler</a>
  <a href="#audit" class="sfec-bar-audit" tabindex="-1">Audit gratuit →</a>
</div>

@include('partials.site-footer', ['footerVariant' => 'sfec'])

<script>
  // ── COMPTE À REBOURS ──
  (function () {
    const el = document.getElementById('cd');
    if (!el) return;
    const target = new Date(el.dataset.target).getTime();
    const pad = n => String(n).padStart(2, '0');
    function tick() {
      const diff = Math.max(0, target - Date.now());
      document.getElementById('cd-d').textContent = Math.floor(diff / 864e5);
      document.getElementById('cd-h').textContent = pad(Math.floor(diff / 36e5) % 24);
      document.getElementById('cd-m').textContent = pad(Math.floor(diff / 6e4) % 60);
      document.getElementById('cd-s').textContent = pad(Math.floor(diff / 1e3) % 60);
    }
    tick();
    setInterval(tick, 1000);
  })();

  // ── BOUTONS PRODUITS → présélection dans le formulaire ──
  document.querySelectorAll('[data-produit]').forEach(a => a.addEventListener('click', () => {
    const sel = document.getElementById('a-prod');
    if (sel) sel.value = a.dataset.produit;
  }));

  // ── VIDÉOS : chargement du lecteur YouTube / Facebook au clic ──
  document.querySelectorAll('.vid-play').forEach(btn => btn.addEventListener('click', () => {
    const iframe = document.createElement('iframe');
    iframe.src = btn.dataset.embed;
    iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    iframe.allowFullscreen = true;
    iframe.title = btn.getAttribute('aria-label');
    btn.parentElement.replaceChildren(iframe);
  }));

</script>
</body>
</html>
