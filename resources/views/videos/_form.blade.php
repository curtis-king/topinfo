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
    <div id="field-file" class="{{ $source === 'fichier' ? '' : 'hidden' }}">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Fichier vidéo</label>
        @if($video->file_path && $video->file_url)
            <video src="{{ $video->file_url }}" controls preload="metadata" class="w-full rounded-lg mb-3"></video>
            <p class="text-xs text-gray-400 mb-2">Choisissez un nouveau fichier uniquement pour remplacer la vidéo actuelle.</p>
        @endif
        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-gray-200 rounded-xl hover:border-blue-300 transition-colors cursor-pointer" id="drop-zone">
            <div class="space-y-2 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                <div class="text-sm text-gray-500">
                    <label for="video_file" class="cursor-pointer text-blue-600 hover:text-blue-500 font-medium">Choisir une vidéo</label>
                    <span> ou glisser-déposer</span>
                </div>
                <p class="text-xs text-gray-400" id="file-name">MP4 recommandé (aussi WEBM, MOV) — max 100 Mo</p>
            </div>
        </div>
        <input type="file" name="video_file" id="video_file" accept="video/mp4,video/webm,video/quicktime" class="sr-only">
        @error('video_file')
            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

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
        const input = document.getElementById('video_file');
        const dropZone = document.getElementById('drop-zone');
        const fileName = document.getElementById('file-name');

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

        function showName(file) {
            const mo = (file.size / 1048576).toFixed(1);
            fileName.textContent = file.name + ' — ' + mo + ' Mo' + (file.size > 100 * 1048576 ? ' (trop lourd : 100 Mo maximum)' : '');
        }
        dropZone.addEventListener('click', () => input.click());
        input.addEventListener('change', () => input.files[0] && showName(input.files[0]));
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
                showName(file);
            }
        });
    })();
</script>
