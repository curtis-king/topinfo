@php
    $inputClass = 'w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors';
    $solution = old('solution', $client->solution);
@endphp

<div class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nom de l'entreprise</label>
        <input type="text" name="name" id="name" value="{{ old('name', $client->name) }}"
            class="{{ $inputClass }} @error('name') border-red-500 @enderror"
            placeholder="Ex : Pharmacie du Centre" required>
        @error('name')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-4">
        <div class="flex-1">
            <label for="secteur" class="block text-sm font-medium text-gray-700 mb-1.5">Secteur d'activité</label>
            <input type="text" name="secteur" id="secteur" value="{{ old('secteur', $client->secteur) }}" list="secteurs"
                class="{{ $inputClass }} @error('secteur') border-red-500 @enderror"
                placeholder="Ex : Pharmacie" required>
            <datalist id="secteurs">
                @foreach(['Banque', 'Assurance', 'Pharmacie', 'Commerce', 'Distribution', 'Restauration', 'Hôtellerie', 'BTP', 'Industrie', 'Transport', 'Télécoms', 'Santé', 'Services'] as $s)
                    <option value="{{ $s }}">
                @endforeach
            </datalist>
            @error('secteur')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex-1">
            <label for="solution" class="block text-sm font-medium text-gray-700 mb-1.5">Solution utilisée</label>
            <select name="solution" id="solution" class="{{ $inputClass }} @error('solution') border-red-500 @enderror" required>
                <option value="" disabled @selected(! $solution)>Choisir…</option>
                @foreach(\App\Models\ClientSfec::SOLUTIONS as $s)
                    <option value="{{ $s }}" @selected($solution === $s)>{{ $s }}</option>
                @endforeach
            </select>
            @error('solution')
                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <x-adm.upload name="logo" label="Logo" accept="image/png,image/jpeg,image/webp" :current="$client->logo_url" optional="(optionnel — sinon les initiales s'affichent)" :max="2" hint="PNG, JPG, WEBP — 2 Mo maximum">
        @if($client->logo_url)
            <label class="adm-check adm-check--small">
                <input type="checkbox" name="remove_logo" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                Supprimer le logo actuel
            </label>
        @endif
    </x-adm.upload>

    <div class="flex items-center gap-4">
        <div class="flex-1">
            <label for="position" class="block text-sm font-medium text-gray-700 mb-1.5">Ordre d'affichage <span class="text-gray-400 font-normal">(0 = en premier)</span></label>
            <input type="number" name="position" id="position" min="0" value="{{ old('position', $client->position ?? 0) }}"
                class="{{ $inputClass }} @error('position') border-red-500 @enderror">
        </div>
        <label class="flex-1 flex items-center gap-2 text-sm text-gray-700 cursor-pointer pt-6">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                @checked(old('is_published', $client->is_published ?? true))>
            Afficher sur le site
        </label>
    </div>
</div>
