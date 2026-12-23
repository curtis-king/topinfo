@php
    $source = old('source', $video->source ?? 'youtube');
    $inputClass = 'w-full rounded-lg border-gray-200 bg-gray-50 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition-colors';
@endphp

<div class="space-y-6">
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Titre</label>
        <input type="text" name="title" id="title" value="{{ old('title', $video->title) }}"
            class="{{ $inputClass }} @error('title') border-red-500 @enderror"
            placeholder="Ex : Démonstration de Factura" required>
        @error('title')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description <span class="text-gray-400 font-normal">(optionnel)</span></label>
        <textarea name="description" id="description" rows="3"
            class="{{ $inputClass }} @error('description') border-red-500 @enderror"
            placeholder="Ce que montre la vidéo...">{{ old('description', $video->description) }}</textarea>
        @error('description')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="source" class="block text-sm font-medium text-gray-700 mb-1.5">Où se trouve la vidéo&nbsp;?</label>
        <select name="source" id="source" class="{{ $inputClass }}">
            @foreach(\App\Models\Video::SOURCES as $value => $label)
                <option value="{{ $value }}" @selected($source === $value)>
                    {{ $value === 'fichier' ? 'Fichier vidéo (envoyé depuis mon ordinateur)' : 'Lien '.$label }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Lien YouTube / Facebook --}}
    <div id="field-url" class="{{ $source === 'fichier' ? 'hidden' : '' }}">
        <label for="url" class="block text-sm font-medium text-gray-700 mb-1.5">Lien de la vidéo</label>
        <input type="url" name="url" id="url" value="{{ old('url', $video->url) }}"
            class="{{ $inputClass }} @error('url') border-red-500 @enderror"
            placeholder="https://www.youtube.com/watch?v=...">
        <p class="mt-1.5 text-xs text-gray-400" id="url-help"></p>
        @error('url')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Fichier vidéo --}}
    <x-adm.upload name="video_file" label="Fichier vidéo" accept="video/mp4,video/webm,video/quicktime" :current="($video->file_path ? $video->file_url : null)" :max="100" hint="MP4 recommandé (aussi WEBM, MOV) — 100 Mo maximum" kind="video" fit="cover" id="field-file" class="{{ $source === 'fichier' ? '' : 'hidden' }}" />

    <div class="flex items-center gap-4">
        <div class="flex-1">
            <label for="position" class="block text-sm font-medium text-gray-700 mb-1.5">Ordre d'affichage <span class="text-gray-400 font-normal">(0 = en premier)</span></label>
            <input type="number" name="position" id="position" min="0" value="{{ old('position', $video->position ?? 0) }}"
                class="{{ $inputClass }} @error('position') border-red-500 @enderror">
        </div>
        <label class="flex-1 flex items-center gap-2 text-sm text-gray-700 cursor-pointer pt-6">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                @checked(old('is_published', $video->is_published ?? true))>
            Afficher sur le site
        </label>
    </div>
</div>

<script>
    (function () {
        const source = document.getElementById('source');
        const fieldUrl = document.getElementById('field-url');
        const fieldFile = document.getElementById('field-file');
        const url = document.getElementById('url');
        const help = document.getElementById('url-help');

        const hints = {
            youtube: ['https://www.youtube.com/watch?v=...', 'Sur YouTube : bouton « Partager » sous la vidéo, puis « Copier ».'],
            facebook: ['https://www.facebook.com/.../videos/...', 'Sur Facebook : « ... » sur la vidéo, puis « Copier le lien ». La vidéo doit être publique.'],
        };

        function refresh() {
            const isFile = source.value === 'fichier';
            fieldUrl.classList.toggle('hidden', isFile);
            fieldFile.classList.toggle('hidden', !isFile);
            if (!isFile) {
                url.placeholder = hints[source.value][0];
                help.textContent = hints[source.value][1];
            }
        }
        source.addEventListener('change', refresh);
        refresh();
    })();
</script>
