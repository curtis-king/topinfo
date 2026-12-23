@props(['count', 'singular', 'plural', 'placeholder' => 'Rechercher…', 'search' => true])
{{-- Compteur + recherche instantanée (filtre les éléments [data-adm-item] de la page) --}}
<div class="adm-toolbar">
    <p class="adm-count"><strong data-adm-count>{{ $count }}</strong> <span data-adm-count-label data-singular="{{ $singular }}" data-plural="{{ $plural }}">{{ $count > 1 ? $plural : $singular }}</span></p>
    @if($search && $count > 3)
        <label class="adm-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <span class="sr-only">Rechercher</span>
            <input type="search" placeholder="{{ $placeholder }}" data-adm-search autocomplete="off">
        </label>
    @endif
</div>
<p class="adm-noresult" data-adm-noresult hidden>Aucun résultat pour cette recherche.</p>
