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

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Logo <span class="text-gray-400 font-normal">(optionnel — sinon les initiales s'affichent)</span></label>
        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-gray-200 rounded-xl hover:border-blue-300 transition-colors cursor-pointer" id="drop-zone">
            <div class="space-y-2 text-center {{ $client->logo_url ? 'hidden' : '' }}" id="drop-content">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <div class="text-sm text-gray-500">
                    <label for="logo" class="cursor-pointer text-blue-600 hover:text-blue-500 font-medium">Choisir un logo</label>
                    <span> ou glisser-déposer</span>
                </div>
                <p class="text-xs text-gray-400">PNG, JPG, WEBP — max 2 Mo</p>
            </div>
            <img id="preview" src="{{ $client->logo_url }}" class="{{ $client->logo_url ? '' : 'hidden' }} max-h-48 rounded-lg mx-auto object-contain" alt="Aperçu">
        </div>
        <input type="file" name="logo" id="logo" accept="image/png,image/jpeg,image/webp" class="sr-only">
        @if($client->logo_url)
            <label class="flex items-center gap-2 text-xs text-gray-500 mt-2 cursor-pointer">
                <input type="checkbox" name="remove_logo" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                Supprimer le logo actuel
            </label>
        @endif
        @error('logo')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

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

<script>
    (function () {
        const input = document.getElementById('logo');
        const dropZone = document.getElementById('drop-zone');
        const dropContent = document.getElementById('drop-content');
        const preview = document.getElementById('preview');

        function showPreview(file) {
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                dropContent.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
        dropZone.addEventListener('click', () => input.click());
        input.addEventListener('change', () => input.files[0] && showPreview(input.files[0]));
        dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('border-blue-400', 'bg-blue-50'); });
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('border-blue-400', 'bg-blue-50'));
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.classList.remove('border-blue-400', 'bg-blue-50');
            const file = e.dataTransfer.files[0];
            if (file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                showPreview(file);
            }
        });
    })();
</script>
