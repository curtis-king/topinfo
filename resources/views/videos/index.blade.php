<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Vidéos</h2>
                <p class="text-sm text-gray-500">Vidéos affichées sur la page SFEC du site</p>
            </div>
            <a href="{{ route('videos.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Ajouter une vidéo
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($videos->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
                    <div class="w-16 h-16 rounded-full bg-blue-50 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Aucune vidéo pour le moment</h3>
                    <p class="text-sm text-gray-400 mb-6">Ajoutez un lien YouTube, un lien Facebook ou un fichier vidéo.</p>
                    <a href="{{ route('videos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-colors">
                        Ajouter une vidéo
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($videos as $video)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="relative aspect-square overflow-hidden">
                            @if($video->thumbnail_url)
                                <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="w-full h-full object-cover">
                            @elseif($video->source === 'fichier' && $video->file_url)
                                <video src="{{ $video->file_url }}#t=1" preload="metadata" muted class="w-full h-full object-cover"></video>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                            <span class="absolute bg-white text-gray-700 text-xs font-medium rounded-lg shadow-sm" style="top:.5rem;left:.5rem;padding:.125rem .5rem">
                                {{ \App\Models\Video::SOURCES[$video->source] ?? $video->source }}
                            </span>
                            @unless($video->is_published)
                                <span class="absolute bg-gray-800 text-white text-xs font-medium rounded-lg" style="top:.5rem;right:.5rem;padding:.125rem .5rem">Masquée</span>
                            @endunless
                        </div>
                        <div class="p-3">
                            <h3 class="text-sm font-semibold text-gray-800 truncate">{{ $video->title }}</h3>
                            @if($video->description)
                                <p class="text-xs text-gray-400 mt-0.5 line-clamp-2">{{ $video->description }}</p>
                            @endif
                            <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-50">
                                <a href="{{ route('videos.edit', $video->id) }}"
                                    class="flex-1 text-center py-1.5 text-xs font-medium text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                    Modifier
                                </a>
                                <form action="{{ route('videos.destroy', $video->id) }}" method="POST"
                                    onsubmit="return confirm('Supprimer cette vidéo ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="flex-1 px-3 py-1.5 text-xs font-medium text-red-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
