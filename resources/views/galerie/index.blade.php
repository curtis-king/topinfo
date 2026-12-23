<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Galerie" subtitle="Photos de la section « Notre galerie » sur l'accueil" :create="route('galerie.create')" create-label="Ajouter une photo" />
    </x-slot>

    <div class="adm-page">
        <x-adm.flash />

        @if($galeries->count())
            <x-adm.toolbar :count="$galeries->count()" singular="photo" plural="photos" placeholder="Rechercher une photo…" />

            <div class="adm-grid adm-grid--photos" data-adm-stagger>
                @foreach($galeries as $galerie)
                    <article class="adm-photo" data-adm-item data-search="{{ \Illuminate\Support\Str::lower($galerie->title.' '.$galerie->description) }}">
                        <div class="adm-photo-img">
                            @if($galerie->image_url)
                                <img src="{{ $galerie->image_url }}" alt="" loading="lazy">
                            @else
                                <span class="adm-photo-none">Pas d'image</span>
                            @endif
                        </div>
                        <div class="adm-photo-body">
                            <h3 class="adm-tile-title">{{ $galerie->title }}</h3>
                            @if($galerie->description)<p class="adm-muted adm-clamp">{{ $galerie->description }}</p>@endif
                        </div>
                        <x-adm.actions :edit="route('galerie.edit', $galerie->id)" :destroy="route('galerie.destroy', $galerie->id)" :name="$galerie->title" :image="$galerie->image_url" kind="cette photo" where="de la galerie de l'accueil" compact />
                    </article>
                @endforeach
            </div>
        @else
            <x-adm.empty title="Aucune photo pour le moment" text="Ajoutez votre première photo : elle apparaîtra dans la galerie de l'accueil." :create="route('galerie.create')" create-label="Ajouter une photo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg>
            </x-adm.empty>
        @endif
    </div>
</x-app-layout>
