<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clients SFEC</h2>
                <p class="text-sm text-gray-500">Entreprises intégrées au SFEC, affichées sur la page SFEC du site</p>
            </div>
            <a href="{{ route('clients-sfec.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Ajouter un client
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

            @if($clients->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
                    <div class="w-16 h-16 rounded-full bg-blue-50 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Aucun client pour le moment</h3>
                    <p class="text-sm text-gray-400 mb-6">Ajoutez les entreprises chez qui vous avez réalisé l'intégration SFEC.</p>
                    <a href="{{ route('clients-sfec.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-colors">
                        Ajouter un client
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($clients as $client)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="relative aspect-square overflow-hidden bg-gray-50 flex items-center justify-center p-6">
                            @if($client->logo_url)
                                <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" class="w-full h-full object-contain">
                            @else
                                <div class="w-16 h-16 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-xl font-bold">
                                    {{ $client->initials }}
                                </div>
                            @endif
                            @unless($client->is_published)
                                <span class="absolute bg-gray-800 text-white text-xs font-medium rounded-lg" style="top:.5rem;right:.5rem;padding:.125rem .5rem">Masqué</span>
                            @endunless
                        </div>
                        <div class="p-3">
                            <h3 class="text-sm font-semibold text-gray-800 truncate">{{ $client->name }}</h3>
                            <p class="text-xs text-gray-400 mt-0.5 truncate">{{ $client->secteur }} · {{ $client->solution }}</p>
                            <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-50">
                                <a href="{{ route('clients-sfec.edit', $client->id) }}"
                                    class="flex-1 text-center py-1.5 text-xs font-medium text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-lg transition-colors">
                                    Modifier
                                </a>
                                <form action="{{ route('clients-sfec.destroy', $client->id) }}" method="POST"
                                    onsubmit="return confirm('Supprimer ce client ?')">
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
