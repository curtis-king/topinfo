<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Projets" subtitle="Projets réalisés — cette section n'est plus affichée sur le site public" :create="route('projects.create')" create-label="Nouveau projet" />
    </x-slot>

    <div class="adm-page">
        <x-adm.flash />

        <div class="adm-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
            <span>Depuis la refonte, les projets ne sont plus affichés sur l'accueil. Vous pouvez continuer à les enregistrer ici.</span>
        </div>

        @if($projects->count())
            <x-adm.toolbar :count="$projects->count()" singular="projet" plural="projets" placeholder="Rechercher un projet…" />

            <div class="adm-rows" data-adm-stagger>
                @foreach($projects as $project)
                    <article class="adm-row" data-adm-item data-search="{{ \Illuminate\Support\Str::lower($project->name.' '.$project->description.' '.optional($project->service)->name) }}">
                        <div class="adm-row-media">
                            @if($project->image_url)<img src="{{ $project->image_url }}" alt="" loading="lazy">@endif
                        </div>
                        <div class="adm-row-body">
                            @if($project->service)<div class="adm-row-tags"><span class="adm-tag">{{ $project->service->name }}</span></div>@endif
                            <h3 class="adm-row-title">{{ $project->name }}</h3>
                            @if($project->description)<p class="adm-muted adm-clamp">{{ $project->description }}</p>@endif
                        </div>
                        <x-adm.actions :edit="route('projects.edit', $project->id)" :destroy="route('projects.destroy', $project->id)" :name="$project->name" :image="$project->image_url" kind="ce projet" />
                    </article>
                @endforeach
            </div>
        @else
            <x-adm.empty title="Aucun projet" text="Les projets enregistrés ici ne sont pas affichés sur le site public." :create="route('projects.create')" create-label="Ajouter un projet">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
            </x-adm.empty>
        @endif
    </div>
</x-app-layout>
