<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('categories.index') }}" class="group p-2 bg-white shadow-sm border border-gray-100 rounded-xl hover:bg-amber-50 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">Modifier la Catégorie</h2>
                <p class="text-xs text-gray-500 font-medium">Mise à jour des informations de segmentation</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50 min-h-screen">
        <div class="max-w-xl mx-auto px-4">
            <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden">
                
                <div class="h-2 bg-gradient-to-r from-amber-400 to-orange-500"></div>

                <div class="p-10">
                    <div class="flex flex-col items-center mb-8">
                        <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 mb-4 ring-8 ring-amber-50/50">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                            </svg>
                        </div>
                        <h1 class="text-2xl font-black text-gray-900 tracking-tight text-center">Édition de catégorie</h1>
                        <p class="text-gray-400 text-sm mt-2 font-medium">
                            Ancien nom : <span class="px-2 py-0.5 bg-gray-100 rounded text-amber-700 font-bold">"{{ $category->name }}"</span>
                        </p>
                    </div>

                    <form action="{{ route('categories.update', $category->id) }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')
                        
                        <div class="group relative">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1 group-focus-within:text-amber-600 transition-colors">
                                Nouveau nom de catégorie
                            </label>
                            <div class="relative">
                                <input type="text" name="name" value="{{ $category->name }}" required 
                                       class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-amber-400 focus:ring-0 transition-all font-bold text-gray-700 text-lg shadow-sm outline-none">
                                
                                <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none opacity-0 group-focus-within:opacity-100 transition-opacity">
                                    <svg class="h-6 w-6 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-gray-900 hover:bg-amber-500 text-white py-5 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-gray-200 hover:shadow-amber-200 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3">
                                <span>Sauvegarder les changements</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </button>
                            
                            <a href="{{ route('categories.index') }}" class="block text-center mt-6 text-sm font-bold text-gray-400 hover:text-rose-500 transition-colors">
                                Abandonner les modifications
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>