<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Actualités" subtitle="Articles affichés dans « Actualités » sur l'accueil (les 3 plus récents)" :create="route('actuality.create')" create-label="Nouvelle actualité" />
    </x-slot>

    <div class="adm-page">
        <x-adm.flash />

        @if($actualites->count())
            <x-adm.toolbar :count="$actualites->count()" singular="actualité" plural="actualités" placeholder="Rechercher une actualité…" />

            <div class="adm-rows" data-adm-stagger>
                @foreach($actualites as $i => $actu)
                    <article class="adm-row" data-adm-item data-search="{{ \Illuminate\Support\Str::lower($actu->title.' '.$actu->description) }}">
                        <div class="adm-row-media">
                            @if($actu->image_url)<img src="{{ $actu->image_url }}" alt="" loading="lazy">@endif
                        </div>
                        <div class="adm-row-body">
                            <div class="adm-row-tags">
                                @if($actu->publication_date)
                                    <span class="adm-date">{{ \Illuminate\Support\Carbon::parse($actu->publication_date)->locale('fr')->translatedFormat('d F Y') }}</span>
                                @endif
                                @if($i < 3)<span class="adm-pill adm-pill--on">Sur l'accueil</span>@endif
                            </div>
                            <h3 class="adm-row-title">{{ $actu->title }}</h3>
                            @if($actu->description)<p class="adm-muted adm-clamp">{{ $actu->description }}</p>@endif
                        </div>
                        <x-adm.actions :edit="route('actuality.edit', $actu->id)" :destroy="route('actuality.destroy', $actu->id)" :name="$actu->title" :image="$actu->image_url" kind="cette actualité" where="de la section « Actualités » de l'accueil" />
                    </article>
                @endforeach
            </div>
        @else
            <x-adm.empty title="Aucune actualité" text="Publiez votre première actualité : elle apparaîtra sur l'accueil." :create="route('actuality.create')" create-label="Ajouter une actualité">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2M7 16h6M7 8h6v4H7z"/></svg>
            </x-adm.empty>
        @endif
    </div>
</x-app-layout>
