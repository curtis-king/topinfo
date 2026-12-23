<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Clients SFEC" subtitle="Entreprises affichées dans « Ils nous font confiance » sur la page SFEC" :create="route('clients-sfec.create')" create-label="Nouveau client" />
    </x-slot>

    <div class="adm-page">
        <x-adm.flash />

        @if($clients->count())
            <x-adm.toolbar :count="$clients->count()" singular="client" plural="clients" placeholder="Rechercher un client, un secteur…" />

            <div class="adm-grid adm-grid--logos" data-adm-stagger>
                @foreach($clients as $client)
                    <article class="adm-tile{{ $client->is_published ? '' : ' is-hidden' }}" data-adm-item data-search="{{ \Illuminate\Support\Str::lower($client->name.' '.$client->secteur.' '.$client->solution) }}">
                        <span class="adm-pill {{ $client->is_published ? 'adm-pill--on' : 'adm-pill--off' }}">{{ $client->is_published ? 'Affiché' : 'Masqué' }}</span>
                        <div class="adm-tile-logo">
                            @if($client->logo_url)
                                <img src="{{ $client->logo_url }}" alt="" loading="lazy">
                            @else
                                <span class="adm-initials">{{ $client->initials }}</span>
                            @endif
                        </div>
                        <h3 class="adm-tile-title">{{ $client->name }}</h3>
                        <p class="adm-muted">{{ $client->secteur }}</p>
                        <span class="adm-sol {{ $client->solution === 'Factura' ? 'adm-sol--factura' : '' }}">{{ $client->solution }}</span>
                        <x-adm.actions :edit="route('clients-sfec.edit', $client->id)" :destroy="route('clients-sfec.destroy', $client->id)" :name="$client->name" :image="$client->logo_url" kind="ce client SFEC" where="de la page SFEC" compact />
                    </article>
                @endforeach
            </div>
        @else
            <x-adm.empty title="Aucun client SFEC" text="Ajoutez une entreprise accompagnée : elle apparaîtra sur la page SFEC." :create="route('clients-sfec.create')" create-label="Ajouter un client">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16M3 21h18M9 7h1M9 11h1M14 7h1M14 11h1M10 21v-5h4v5"/></svg>
            </x-adm.empty>
        @endif
    </div>
</x-app-layout>
