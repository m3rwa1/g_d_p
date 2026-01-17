<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Suivi de mes Budgets</h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            
            <div class="bg-white p-8 rounded-2xl shadow-sm mb-10 border border-gray-100">
                <h3 class="text-lg font-black text-gray-800 mb-6 uppercase tracking-wider">🎯 Nouveau Plafond</h3>
                <form action="{{ route('budgets.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    @csrf
                    <input type="text" name="name" placeholder="Nom (ex: Vacances)" class="rounded-xl border-gray-200 focus:ring-amber-500 focus:border-amber-500" required>
                    
                    <select name="category_id" class="rounded-xl border-gray-200" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>

                    <input type="number" name="amount" placeholder="Limite (€)" class="rounded-xl border-gray-200" required>
                    
                    <div class="flex gap-2 col-span-1 md:col-span-2">
                        <input type="date" name="start_date" class="rounded-xl border-gray-200 text-xs w-full" required>
                        <input type="date" name="end_date" class="rounded-xl border-gray-200 text-xs w-full" required>
                        <button type="submit" class="bg-gray-900 text-white px-6 py-2 rounded-xl font-bold hover:bg-amber-600 transition">OK</button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($budgets as $budget)
                    @php
                        $percentage = $budget->amount > 0 ? ($budget->spent / $budget->amount) * 100 : 0;
                        // Déterminer la couleur de la barre
                        $colorClass = $percentage >= 100 ? 'bg-red-500' : ($percentage > 80 ? 'bg-orange-400' : 'bg-green-500');
                    @endphp

                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 relative overflow-hidden">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="font-black text-gray-900 text-lg uppercase">{{ $budget->name }}</h4>
                                <span class="px-3 py-1 bg-amber-50 text-amber-700 text-[10px] font-bold rounded-full uppercase">
                                    {{ $budget->category->name }}
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-gray-400 font-bold">RESTE</span>
                                <div class="font-black text-gray-800">{{ number_format($budget->amount - $budget->spent, 2) }} €</div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <div class="flex justify-between text-[10px] font-black text-gray-400 mb-2 uppercase">
                                <span>{{ number_format($budget->spent, 2) }} € dépensés</span>
                                <span>Objectif: {{ number_format($budget->amount, 2) }} €</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-3">
                                <div class="{{ $colorClass }} h-3 rounded-full transition-all duration-700" style="width: {{ min($percentage, 100) }}%"></div>
                            </div>
                        </div>

                        <div class="mt-4 text-[10px] text-gray-400 font-medium">
                            Période : {{ \Carbon\Carbon::parse($budget->start_date)->format('d/m') }} au {{ \Carbon\Carbon::parse($budget->end_date)->format('d/m') }}
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 bg-white rounded-3xl border-2 border-dashed border-gray-200">
                        <p class="text-gray-400 font-bold">Aucun budget configuré pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>