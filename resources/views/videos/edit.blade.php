<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Modifier la vidéo" :subtitle="$video->title" :back="route('videos.index')" />
    </x-slot>

    <div class="adm-page adm-form-page">
        <div class="adm-form-col">
            <div class="adm-form-card">
                <form action="{{ route('videos.update', $video->id) }}" method="POST" enctype="multipart/form-data" class="adm-form" data-adm-form>
                    @csrf
                    @method('PUT')

                    @include('videos._form')

                    <div class="adm-form-foot">
                        <button type="submit" class="adm-btn adm-btn--primary" data-adm-submit>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Enregistrer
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
