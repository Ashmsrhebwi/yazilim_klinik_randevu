<x-patient-layout>
    <div class="mb-10">
        <h1 class="text-3xl font-black text-slate-900 mb-2">{{ __('Doktor Bul') }}</h1>
        <p class="text-slate-500 font-medium">{{ __('Size en uygun uzmanı bulun ve hemen randevunuzu planlayın.') }}</p>
    </div>

    <!-- Search and Filter Bar -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 mb-8">
        <form action="{{ route('patient.providers.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-grow relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="{{ __('Doktor ismi veya klinik adı ile ara...') }}" 
                       class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-transparent focus:border-indigo-600 focus:bg-white focus:ring-0 rounded-2xl transition duration-200">
            </div>
            
            <div class="md:w-64">
                <select name="specialization" class="w-full py-3.5 bg-slate-50 border-transparent focus:border-indigo-600 focus:bg-white focus:ring-0 rounded-2xl transition duration-200">
                    <option value="">{{ __('Tüm Uzmanlıklar') }}</option>
                    @foreach($specializations as $spec)
                        <option value="{{ $spec }}" {{ request('specialization') == $spec ? 'selected' : '' }}>{{ $spec }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="px-8 py-3.5 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 active:scale-95">
                {{ __('Filtrele') }}
            </button>
            
            @if(request()->anyFilled(['search', 'specialization']))
                <a href="{{ route('patient.providers.index') }}" class="px-4 py-3.5 text-slate-400 hover:text-slate-600 font-bold flex items-center justify-center">
                    {{ __('Temizle') }}
                </a>
            @endif
        </form>
    </div>

    @if($providers->isEmpty())
        <x-empty-state 
            title="Doktor Bulunamadı" 
            message="Arama kriterlerinize uygun bir doktor bulamadık. Lütfen farklı anahtar kelimeler deneyin." 
        />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($providers as $provider)
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden group hover:shadow-xl hover:shadow-slate-200/50 transition duration-300">
                    <div class="p-8">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="h-16 w-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-2xl font-black text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition duration-300">
                                {{ substr($provider->user->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-black text-slate-900 text-lg">{{ $provider->user->name }}</h3>
                                <div class="flex items-center gap-1.5">
                                    <span class="h-2 w-2 bg-emerald-500 rounded-full"></span>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $provider->specialization }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3 mb-8">
                            <div class="flex items-center gap-2 text-slate-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <span class="text-sm font-medium">{{ $provider->clinic_name }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="text-xs font-medium">{{ __('İstanbul, Türkiye') }}</span>
                            </div>
                        </div>

                        <a href="{{ route('patient.providers.show', $provider->id) }}" class="block w-full text-center py-4 bg-slate-900 text-white font-bold rounded-2xl group-hover:bg-indigo-600 transition duration-300 active:scale-95 shadow-lg shadow-slate-100">
                            {{ __('Profili İncele') }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $providers->links() }}
        </div>
    @endif
</x-patient-layout>
