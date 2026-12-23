<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Ajouter une vidéo" subtitle="Lien YouTube, lien Facebook ou fichier vidéo" :back="route('videos.index')" />
    </x-slot>

    <div class="adm-page adm-form-page">
        <div class="adm-form-col">
            <div class="adm-form-card">
                <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data" class="adm-form" data-adm-form>
                    @csrf

                    @include('videos._form')

                    <div class="adm-form-foot">
                        <button type="submit" class="adm-btn adm-btn--primary" data-adm-submit>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Ajouter la vidéo
                        </button>
                        <a href="{{ route('videos.index') }}"
                            class="adm-btn adm-btn--ghost">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
