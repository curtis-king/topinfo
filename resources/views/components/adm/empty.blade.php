@props(['title', 'text' => null, 'create' => null, 'createLabel' => 'Ajouter'])
<div class="adm-empty">
    <span class="adm-empty-ic" aria-hidden="true">{{ $slot }}</span>
    <h3>{{ $title }}</h3>
    @if($text)<p>{{ $text }}</p>@endif
    @if($create)
        <a href="{{ $create }}" class="adm-btn adm-btn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            <span>{{ $createLabel }}</span>
        </a>
    @endif
</div>
