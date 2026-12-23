@props([
    'name',
    'label',
    'accept' => 'image/png,image/jpeg,image/webp',
    'required' => false,
    'current' => null,
    'hint' => 'PNG, JPG, WEBP — 5 Mo maximum',
    'max' => 5,
    'kind' => 'image',
    'fit' => 'contain',
    'optional' => null,
])
{{-- Champ d'envoi de fichier : glisser-déposer, aperçu immédiat, contrôle du poids. --}}
<div {{ $attributes->merge(['class' => 'adm-field']) }}>
    <span class="adm-label">{{ $label }} @if($optional)<em>{{ $optional }}</em>@endif</span>
    <label class="adm-drop {{ $current ? 'has-file' : '' }} @error($name) is-invalid @enderror" data-adm-drop data-max="{{ $max }}" data-kind="{{ $kind }}" data-fit="{{ $fit }}">
        <input type="file" name="{{ $name }}" id="{{ $name }}" accept="{{ $accept }}" class="adm-drop-input" @if($required && ! $current) required @endif>
        <span class="adm-drop-preview" data-adm-preview>
            @if($current)
                @if($kind === 'video')
                    <video src="{{ $current }}" muted preload="metadata"></video>
                @else
                    <img src="{{ $current }}" alt="">
                @endif
            @endif
            <span class="adm-drop-ic" aria-hidden="true">
                @if($kind === 'video')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 10l4.55-2.28A1 1 0 0121 8.62v6.76a1 1 0 01-1.45.9L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="2"/><path d="M21 15l-5-5L5 21"/></svg>
                @endif
            </span>
        </span>
        <span class="adm-drop-body">
            <strong data-adm-drop-title>{{ $current ? 'Remplacer le fichier' : 'Cliquez pour choisir un fichier' }}</strong>
            <span class="adm-drop-or">{{ $current ? 'Fichier actuel affiché — choisissez-en un autre pour le remplacer' : 'ou glissez-le ici' }}</span>
            <small data-adm-drop-meta>{{ $hint }}</small>
        </span>
    </label>
    {{ $slot }}
    @error($name)
        <p class="adm-error">{{ $message }}</p>
    @enderror
</div>
