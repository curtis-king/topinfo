<x-app-layout>
    <x-slot name="header">
        <x-adm.head title="Modifier le projet" :subtitle="$project->name" :back="route('projects.index')" />
    </x-slot>

    <div class="adm-page adm-form-page">
        <div class="adm-form-col">
            <div class="adm-form-card">
                <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="adm-form" data-adm-form>
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nom du projet</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('name') border-red-500 @enderror"
                                placeholder="Site e-commerce" required>
                            @error('name')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="service_id" class="block text-sm font-medium text-gray-700 mb-1.5">Service</label>
                            <select name="service_id" id="service_id"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('service_id') border-red-500 @enderror" required>
                                <option value="">Sélectionnez un service</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id', $project->service_id) == $service->id ? 'selected' : '' }}>
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                            <textarea name="description" id="description" rows="4"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('description') border-red-500 @enderror"
                                placeholder="Brève description du projet..." required>{{ old('description', $project->description) }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="details" class="block text-sm font-medium text-gray-700 mb-1.5">Détails</label>
                            <textarea name="details" id="details" rows="6"
                                class="w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('details') border-red-500 @enderror"
                                placeholder="Description détaillée, technologies utilisées, défis relevés...">{{ old('details', $project->details) }}</textarea>
                            @error('details')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-adm.upload name="image" label="Image du projet" accept="image/png,image/jpeg,image/webp,image/gif" :current="$project->image_url" fit="cover" />
                    </div>

                    <div class="adm-form-foot">
                        <button type="submit" class="adm-btn adm-btn--primary" data-adm-submit>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Mettre à jour
                        </button>
                        <a href="{{ route('projects.index') }}"
                            class="adm-btn adm-btn--ghost">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
