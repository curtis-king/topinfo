<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Modifier le partenaire" :subtitle="$partenaire->name" :back="route('partenaires.index')" />
    </x-slot>

    <div class="adm-page adm-form-page">
        <div class="adm-form-col">
            <div class="adm-form-card">
                <form action="{{ route('partenaires.update', $partenaire->id) }}" method="POST" enctype="multipart/form-data" class="adm-form" data-adm-form>
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nom du partenaire</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $partenaire->name) }}"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('name') border-red-500 @enderror"
                                placeholder="Nom de l'entreprise ou organisation" required>
                            @error('name')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-adm.upload name="logo" label="Logo" accept="image/png,image/jpeg,image/webp,image/gif" :current="$partenaire->logo_url" />
                    </div>

                    <div class="adm-form-foot">
                        <button type="submit" class="adm-btn adm-btn--primary" data-adm-submit>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Mettre à jour
                        </button>
                        <a href="{{ route('partenaires.index') }}"
                            class="adm-btn adm-btn--ghost">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
