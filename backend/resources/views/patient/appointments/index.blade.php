<x-patient-layout>
    <div class="mb-10 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-slate-900 mb-2">{{ __('Randevularım') }}</h1>
            <p class="text-slate-500 font-medium">{{ __('Tüm randevu taleplerinizi ve geçmişinizi buradan yönetebilirsiniz.') }}</p>
        </div>
    </div>

    <div x-data="{ activeTab: 'upcoming' }">
        <!-- Tabs -->
        <div class="flex gap-2 p-1.5 bg-slate-100 rounded-2xl mb-8 w-fit">
            <button @click="activeTab = 'upcoming'" 
                    :class="activeTab === 'upcoming' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition duration-200">
                {{ __('Gelecek') }}
            </button>
            <button @click="activeTab = 'past'" 
                    :class="activeTab === 'past' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition duration-200">
                {{ __('Geçmiş') }}
            </button>
            <button @click="activeTab = 'cancelled'" 
                    :class="activeTab === 'cancelled' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                    class="px-6 py-2.5 rounded-xl text-sm font-bold transition duration-200">
                {{ __('İptal Edilen') }}
            </button>
        </div>

        <!-- Tab Contents -->
        <div class="space-y-6">
            <!-- Upcoming Tab -->
            <template x-if="activeTab === 'upcoming'">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
                    @forelse($upcomingAppointments ?? [] as $app)
                        @include('patient.appointments._card', ['appointment' => $app])
                    @empty
                        <div class="col-span-full">
                            <x-empty-state title="Gelecek Randevu Yok" message="Henüz planlanmış bir randevunuz bulunmuyor. Yeni bir randevu almak için doktor listesini inceleyebilirsiniz.">
                                <x-slot name="action">
                                    <a href="{{ route('patient.providers.index') }}" class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl">{{ __('Doktor Bul') }}</a>
                                </x-slot>
                            </x-empty-state>
                        </div>
                    @endforelse
                </div>
            </template>

            <!-- Past Tab -->
            <template x-if="activeTab === 'past'">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
                    @forelse($pastAppointments ?? [] as $app)
                        @include('patient.appointments._card', ['appointment' => $app])
                    @empty
                        <div class="col-span-full">
                            <x-empty-state title="Geçmiş Kaydı Yok" message="Henüz tamamlanmış bir randevunuz bulunmuyor." />
                        </div>
                    @endforelse
                </div>
            </template>

            <!-- Cancelled Tab -->
            <template x-if="activeTab === 'cancelled'">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
                    @forelse($cancelledAppointments ?? [] as $app)
                        @include('patient.appointments._card', ['appointment' => $app])
                    @empty
                        <div class="col-span-full">
                            <x-empty-state title="İptal Kaydı Yok" message="İptal edilmiş bir randevunuz bulunmuyor." />
                        </div>
                    @endforelse
                </div>
            </template>
        </div>
    </div>
</x-patient-layout>
