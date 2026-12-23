<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Partenaires" subtitle="Logos qui défilent dans « Nos partenaires » sur l'accueil" :create="route('partenaires.create')" create-label="Nouveau partenaire" />
    </x-slot>

    <div class="adm-page">
        <x-adm.flash />

        @if($partenaires->count())
            <x-adm.toolbar :count="$partenaires->count()" singular="partenaire" plural="partenaires" placeholder="Rechercher un partenaire…" />

            <div class="adm-grid adm-grid--logos" data-adm-stagger>
                @foreach($partenaires as $partenaire)
                    <article class="adm-tile" data-adm-item data-search="{{ \Illuminate\Support\Str::lower($partenaire->name) }}">
                        <div class="adm-tile-logo">
                            @if($partenaire->logo_url)
                                <img src="{{ $partenaire->logo_url }}" alt="" loading="lazy">
                            @else
                                <span class="adm-initials">{{ mb_strtoupper(mb_substr($partenaire->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <h3 class="adm-tile-title">{{ $partenaire->name }}</h3>
                        <x-adm.actions :edit="route('partenaires.edit', $partenaire->id)" :destroy="route('partenaires.destroy', $partenaire->id)" :name="$partenaire->name" :image="$partenaire->logo_url" kind="ce partenaire" where="du ruban des partenaires de l'accueil" compact />
                    </article>
                @endforeach
            </div>
        @else
            <x-adm.empty title="Aucun partenaire" text="Ajoutez votre premier partenaire : son logo apparaîtra sur l'accueil." :create="route('partenaires.create')" create-label="Ajouter un partenaire">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M17 20v-1a4 4 0 00-4-4H7a4 4 0 00-4 4v1"/><circle cx="10" cy="8" r="4"/><path d="M21 20v-1a4 4 0 00-3-3.9M16 4.1a4 4 0 010 7.8"/></svg>
            </x-adm.empty>
        @endif
    </div>
</x-app-layout>
