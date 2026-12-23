<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Nouvelle actualité" subtitle="Publiez un article ou une actualité" :back="route('actuality.index')" />
    </x-slot>

    <div class="adm-page adm-form-page">
        <div class="adm-form-col">
            <div class="adm-form-card">
                <form action="{{ route('actuality.store') }}" method="POST" enctype="multipart/form-data" class="adm-form" data-adm-form>
                    @csrf

                    <div class="space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Titre</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('title') border-red-500 @enderror"
                                placeholder="Titre de l'actualité" required>
                            @error('title')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description courte</label>
                            <textarea name="description" id="description" rows="3"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('description') border-red-500 @enderror"
                                placeholder="Résumé ou accroche de l'article..." required>{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-1.5">Contenu</label>
                            <textarea name="content" id="content" rows="10"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('content') border-red-500 @enderror"
                                placeholder="Contenu détaillé de l'article..." required>{{ old('content') }}</textarea>
                            @error('content')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label for="publication_date" class="block text-sm font-medium text-gray-700 mb-1.5">Date de publication</label>
                                <input type="date" name="publication_date" id="publication_date" value="{{ old('publication_date', date('Y-m-d')) }}"
                                    class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('publication_date') border-red-500 @enderror" required>
                                @error('publication_date')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <x-adm.upload name="image_path" label="Image de l'article" accept="image/png,image/jpeg,image/webp,image/gif" optional="(optionnelle)" fit="cover" />
                        </div>
                    </div>

                    <div class="adm-form-foot">
                        <button type="submit" class="adm-btn adm-btn--primary" data-adm-submit>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Publier l'actualité
                        </button>
                        <a href="{{ route('actuality.index') }}"
                            class="adm-btn adm-btn--ghost">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
