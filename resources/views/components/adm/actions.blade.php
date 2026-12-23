@props(['edit', 'destroy', 'name', 'compact' => false, 'image' => null, 'kind' => 'cet élément', 'where' => null])
{{-- Boutons Modifier / Supprimer. La suppression demande confirmation avec le nom de l'élément. --}}
<div {{ $attributes->merge(['class' => 'adm-actions'.($compact ? ' adm-actions--compact' : '')]) }}>
    <a href="{{ $edit }}" class="adm-act adm-act--edit" title="Modifier" aria-label="Modifier « {{ $name }} »">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z"/></svg>
        <span>Modifier</span>
    </a>
    <form action="{{ $destroy }}" method="POST" data-adm-delete data-name="{{ $name }}" data-kind="{{ $kind }}" @if($where) data-where="{{ $where }}" @endif @if($image) data-image="{{ $image }}" @endif onsubmit="return window.admConfirmDelete ? false : confirm('Supprimer « ' + this.dataset.name + ' » ?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="adm-act adm-act--delete" title="Supprimer" aria-label="Supprimer « {{ $name }} »">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a1 1 0 011-1h6a1 1 0 011 1v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6M10 11v6M14 11v6"/></svg>
            <span>Supprimer</span>
        </button>
    </form>
</div>
