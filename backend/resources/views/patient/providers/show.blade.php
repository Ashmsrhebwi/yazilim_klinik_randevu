<x-patient-layout>
    <div class="mb-8">
        <a href="{{ route('patient.providers.index') }}" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-indigo-600 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            {{ __('Doktor Listesine Dön') }}
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Provider Info -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 sticky top-24">
                <div class="flex flex-col items-center text-center mb-8">
                    <div class="h-24 w-24 bg-indigo-600 rounded-3xl flex items-center justify-center text-3xl font-black text-white mb-4 shadow-xl shadow-indigo-100">
                        {{ substr($provider->user->name, 0, 1) }}
                    </div>
                    <h1 class="text-2xl font-black text-slate-900 mb-1">{{ $provider->user->name }}</h1>
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-full border border-indigo-100 uppercase tracking-widest">{{ $provider->specialization }}</span>
                </div>

                <div class="space-y-6 pt-6 border-t border-slate-50">
                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">{{ __('Klinik') }}</h4>
                        <p class="font-bold text-slate-900">{{ $provider->clinic_name }}</p>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">{{ __('Hakkında') }}</h4>
                        <p class="text-sm text-slate-500 leading-relaxed">
                            {{ $provider->description ?? __('Bu uzman hakkında henüz bir açıklama eklenmemiş.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Section -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-50 bg-slate-50/50">
                    <h3 class="text-xl font-black text-slate-900 mb-1">{{ __('Randevu Al') }}</h3>
                    <p class="text-sm text-slate-500 font-medium">{{ __('Uygun bir tarih ve saat dilimi seçiniz.') }}</p>
                </div>

                <div class="p-8">
                    @if(empty($availableSlots))
                        <x-empty-state 
                            title="Uygun Saat Yok" 
                            message="Maalesef bu doktor için henüz tanımlanmış bir çalışma saati bulunmuyor." 
                        />
                    @else
                        <div class="space-y-10">
                            @foreach($availableSlots as $date => $slots)
                                <div>
                                    <h4 class="flex items-center gap-3 mb-4">
                                        <span class="text-lg font-black text-slate-900">{{ \Carbon\Carbon::parse($date)->translatedFormat('j F Y') }}</span>
                                        <span class="px-2 py-0.5 bg-slate-100 text-slate-500 text-[10px] font-bold rounded-md uppercase">{{ \Carbon\Carbon::parse($date)->translatedFormat('l') }}</span>
                                    </h4>
                                    
                                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                        @foreach($slots as $slot)
                                            <form action="{{ route('patient.appointments.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="available_time_id" value="{{ $slot->id }}">
                                                <button type="submit" class="w-full p-4 border-2 border-slate-100 rounded-2xl text-center hover:border-indigo-600 hover:bg-indigo-50 hover:text-indigo-700 transition duration-200 group active:scale-95">
                                                    <span class="block text-sm font-black group-hover:scale-110 transition">{{ substr($slot->start_time, 0, 5) }}</span>
                                                    <span class="text-[10px] font-bold opacity-40 uppercase">{{ __('Seç') }}</span>
                                                </button>
                                            </form>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-patient-layout>
