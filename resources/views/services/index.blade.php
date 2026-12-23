<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Services" subtitle="Services affichés dans « Nos services » sur l'accueil" :create="route('services.create')" create-label="Nouveau service" />
    </x-slot>

    <div class="adm-page">
        <x-adm.flash />

        @if($services->count())
            <x-adm.toolbar :count="$services->count()" singular="service" plural="services" placeholder="Rechercher un service…" />

            <div class="adm-rows" data-adm-stagger>
                @foreach($services as $i => $service)
                    <article class="adm-row" data-adm-item data-search="{{ \Illuminate\Support\Str::lower($service->name.' '.$service->description) }}">
                        <div class="adm-row-icon">
                            @if($service->icon_url)
                                <img src="{{ $service->icon_url }}" alt="" loading="lazy">
                            @else
                                <span class="adm-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            @endif
                        </div>
                        <div class="adm-row-body">
                            <h3 class="adm-row-title">{{ $service->name }}</h3>
                            @if($service->description)<p class="adm-muted adm-clamp">{{ $service->description }}</p>@endif
                        </div>
                        <x-adm.actions :edit="route('services.edit', $service->id)" :destroy="route('services.destroy', $service->id)" :name="$service->name" :image="$service->icon_url" kind="ce service" where="de la section « Nos services » de l'accueil" />
                    </article>
                @endforeach
            </div>
        @else
            <x-adm.empty title="Aucun service" text="Ajoutez un service : il apparaîtra sur l'accueil." :create="route('services.create')" create-label="Ajouter un service">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/></svg>
            </x-adm.empty>
        @endif
    </div>
</x-app-layout>
