@props(['title', 'subtitle' => null, 'create' => null, 'createLabel' => 'Ajouter', 'back' => null])
{{-- En-tête de page du back-office : titre, sous-titre, bouton d'action principal --}}
<div class="adm-head">
    @if($back)
        <a href="{{ $back }}" class="adm-back" aria-label="Retour">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
        </a>
    @endif
    <div class="adm-head-text">
        <h2>{{ $title }}</h2>
        @if($subtitle)<p>{{ $subtitle }}</p>@endif
    </div>
    @if($create)
        <a href="{{ $create }}" class="adm-btn adm-btn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            <span>{{ $createLabel }}</span>
        </a>
    @endif
</div>
