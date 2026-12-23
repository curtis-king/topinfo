<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Ajouter une image" subtitle="Ajoutez une nouvelle photo à la galerie" :back="route('galerie.index')" />
    </x-slot>

    <div class="adm-page adm-form-page">
        <div class="adm-form-col">
            <div class="adm-form-card">
                <form action="{{ route('galerie.store') }}" method="POST" enctype="multipart/form-data" class="adm-form" data-adm-form>
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Titre</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('title') border-red-500 @enderror"
                                placeholder="Ex: Inauguration siège social" required>
                            @error('title')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description <span class="text-gray-400 font-normal">(optionnel)</span></label>
                            <textarea name="description" id="description" rows="3"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('description') border-red-500 @enderror"
                                placeholder="Décrivez cette photo...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-adm.upload name="cover_image" label="Photo" accept="image/png,image/jpeg,image/webp,image/gif" :required="true" fit="cover" />
                    </div>

                    <div class="adm-form-foot">
                        <button type="submit" class="adm-btn adm-btn--primary" data-adm-submit>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Ajouter à la galerie
                        </button>
                        <a href="{{ route('galerie.index') }}"
                            class="adm-btn adm-btn--ghost">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
