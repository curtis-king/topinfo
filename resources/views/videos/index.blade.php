<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Vidéos" subtitle="Vidéos affichées dans « Vidéos et démonstrations » sur la page SFEC" :create="route('videos.create')" create-label="Nouvelle vidéo" />
    </x-slot>

    <div class="adm-page">
        <x-adm.flash />

        @if($videos->count())
            <x-adm.toolbar :count="$videos->count()" singular="vidéo" plural="vidéos" placeholder="Rechercher une vidéo…" />

            <div class="adm-rows" data-adm-stagger>
                @foreach($videos as $video)
                    <article class="adm-row{{ $video->is_published ? '' : ' is-hidden' }}" data-adm-item data-search="{{ \Illuminate\Support\Str::lower($video->title.' '.$video->description) }}">
                        <div class="adm-row-media adm-row-media--video">
                            @if($video->thumbnail_url)
                                <img src="{{ $video->thumbnail_url }}" alt="" loading="lazy">
                            @elseif($video->source === 'fichier' && $video->file_url)
                                <video src="{{ $video->file_url }}#t=1" preload="metadata" muted></video>
                            @endif
                            <span class="adm-play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
                        </div>
                        <div class="adm-row-body">
                            <div class="adm-row-tags">
                                <span class="adm-tag">{{ \App\Models\Video::SOURCES[$video->source] ?? $video->source }}</span>
                                <span class="adm-pill {{ $video->is_published ? 'adm-pill--on' : 'adm-pill--off' }}">{{ $video->is_published ? 'Publiée' : 'Masquée' }}</span>
                            </div>
                            <h3 class="adm-row-title">{{ $video->title }}</h3>
                            @if($video->description)<p class="adm-muted adm-clamp">{{ $video->description }}</p>@endif
                        </div>
                        <x-adm.actions :edit="route('videos.edit', $video->id)" :destroy="route('videos.destroy', $video->id)" :name="$video->title" :image="$video->thumbnail_url" kind="cette vidéo" where="de la page SFEC" />
                    </article>
                @endforeach
            </div>
        @else
            <x-adm.empty title="Aucune vidéo" text="Ajoutez un lien YouTube, Facebook ou un fichier vidéo : il apparaîtra sur la page SFEC." :create="route('videos.create')" create-label="Ajouter une vidéo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 10l4.6-2.3A1 1 0 0121 8.6v6.8a1 1 0 01-1.4.9L15 14"/><rect x="3" y="6" width="12" height="12" rx="2"/></svg>
            </x-adm.empty>
        @endif
    </div>
</x-app-layout>
