<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <div class="p-2 bg-emerald-100 rounded-lg text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
            <h2 class="font-bold text-xl text-gray-800 ">Activités Financières</h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4">
            
            <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
                <div>
                    <h1 class="text-5xl font-black text-gray-900 tracking-tighter italic font-serif">Flux Financier</h1>
                    <p class="text-gray-500 mt-2 font-medium">Suivez vos entrées et sorties d'argent en temps réel.</p>
                </div>
            </div>

            <div class="bg-white rounded-[3rem] shadow-[0_30px_60px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="px-10 py-7 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Détails de l'opération</th>
                            <th class="px-10 py-7 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Catégorie</th>
                            <th class="px-10 py-7 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] text-right">Impact Net</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($transactions as $t)
                        <tr class="hover:bg-indigo-50/20 transition-all group">
                            <td class="px-10 py-7">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110 {{ $t->amount < 0 ? 'bg-rose-50 text-rose-500' : 'bg-emerald-50 text-emerald-500' }}">
                                        @if($t->amount < 0)
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 17l-4 4m0 0l-4-4m4 4V3"></path></svg>
                                        @else
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18"></path></svg>
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-lg font-black text-gray-800 group-hover:text-indigo-900 transition-colors">{{ $t->description }}</span>
                                        <span class="text-xs font-bold text-gray-400 mt-0.5 uppercase tracking-wider">{{ $t->created_at->format('d F Y') }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="px-10 py-7">
                                <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border transition-all {{ $t->category ? 'bg-white border-gray-200 text-gray-600 group-hover:border-indigo-200 group-hover:text-indigo-600' : 'bg-gray-100 border-transparent text-gray-400 italic' }}">
                                    <span class="w-1.5 h-1.5 rounded-full mr-2 {{ $t->amount < 0 ? 'bg-rose-400' : 'bg-emerald-400' }}"></span>
                                    {{ $t->category->name ?? 'Non classé' }}
                                </span>
                            </td>

                            <td class="px-10 py-7 text-right">
                                <div class="flex flex-col items-end">
                                    <span class="font-mono text-2xl font-black {{ $t->amount < 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                                        {{ $t->amount < 0 ? '-' : '+' }} {{ number_format(abs($t->amount), 2, ',', ' ') }} €
                                    </span>
                                    <span class="text-[10px] font-bold text-gray-300 uppercase tracking-tighter transition-opacity group-hover:opacity-100 opacity-0">Confirmé</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-10 py-24 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                    </div>
                                    <h3 class="text-gray-400 font-black uppercase tracking-widest">Aucun mouvement</h3>
                                    <p class="text-gray-400 text-sm mt-1">Commencez par ajouter votre première transaction.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Dépenses</p>
                    <p class="text-2xl font-black text-rose-500">- {{ number_format(abs($transactions->where('amount', '<', 0)->sum('amount')), 2, ',', ' ') }} €</p>
                </div>
                <div class="bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Revenus</p>
                    <p class="text-2xl font-black text-emerald-500">+ {{ number_format($transactions->where('amount', '>', 0)->sum('amount'), 2, ',', ' ') }} €</p>
                </div>
                <div class="bg-gray-900 p-6 rounded-[2rem] shadow-xl">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Solde Actuel</p>
                    <p class="text-2xl font-black text-white">{{ number_format($transactions->sum('amount'), 2, ',', ' ') }} €</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>