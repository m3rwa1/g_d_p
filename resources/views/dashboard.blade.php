<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de Bord Personnel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-xl shadow-sm mb-8 border border-gray-100">
                <h3 class="font-bold mb-4 text-gray-700 flex items-center">
                    <span class="mr-2">💰</span> Créer un nouveau portefeuille
                </h3>
                <form action="{{ route('pockets.store') }}" method="POST" class="flex flex-col md:flex-row gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Nom (ex: Espèces, Banque)" 
                           class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md flex-1" required>
                    
                    <input type="number" name="amount" placeholder="Montant initial" step="0.01" 
                           class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md flex-1" required>
                    
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md font-semibold transition duration-150">
                        Ajouter
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($pockets as $pocket)
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-200">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $pocket->name }}</div>
                                <div class="text-2xl font-black text-gray-900">{{ number_format($pocket->amount, 2, ',', ' ') }} €</div>
                            </div>
                            
                            <form action="{{ route('pockets.destroy', $pocket->id) }}" method="POST" onsubmit="return confirm('Supprimer ce portefeuille ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-300 hover:text-red-500 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-50">
                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-2">Enregistrer une dépense</p>
                            <form action="{{ route('transactions.store') }}" method="POST">
    @csrf
    <input type="hidden" name="pocket_id" value="{{ $pocket->id }}">
    
    <input type="hidden" name="type" value="depense">
    
    <div class="flex flex-col gap-2">
        <input type="text" name="description" placeholder="Objet (ex: Café)" class="text-xs border-gray-200 rounded-md w-full" required>
        <div class="flex gap-2">
            <input type="number" name="amount" step="0.01" placeholder="Prix" class="text-xs border-gray-200 rounded-md w-full" required>
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs px-4 py-1 rounded-md font-bold transition">
                Payer
            </button>
        </div>
    </div>
</form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 bg-white p-12 rounded-xl border-2 border-dashed border-gray-200 text-center">
                        <p class="text-gray-500">Aucun portefeuille trouvé. Créez-en un pour commencer !</p>
                    </div>
        
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>