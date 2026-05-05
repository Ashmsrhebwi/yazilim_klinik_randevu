<x-provider-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-text">{{ __('Çalışma Takvimim') }}</h1>
                <p class="text-text-muted mt-1 font-medium">{{ __('Müsaitlik durumunuzu ve randevu slotlarınızı buradan yönetin.') }}</p>
            </div>
            <a href="{{ route('provider.working-hours.create') }}" class="btn btn-primary shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                {{ __('Yeni Slot Oluştur') }}
            </a>
        </div>
    </x-slot>

    <div x-data="availabilityManager()" class="space-y-8">
        
        <!-- Bulk Actions Bar (Sticky) -->
        <div x-show="selectedSlots.length > 0" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform -translate-y-4"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 bg-white border border-primary-light shadow-2xl rounded-2xl px-6 py-3 flex items-center gap-6 glass animate-fade-in">
            <span class="text-sm font-bold text-primary">
                <span x-text="selectedSlots.length"></span> {{ __('slot seçildi') }}
            </span>
            <div class="h-6 w-px bg-border"></div>
            <div class="flex gap-2">
                <button @click="bulkToggle(true)" class="btn btn-primary btn-sm bg-success hover:bg-success/90">
                    {{ __('Müsait Yap') }}
                </button>
                <button @click="bulkToggle(false)" class="btn btn-danger btn-sm">
                    {{ __('Kapat') }}
                </button>
                <button @click="selectedSlots = []" class="btn btn-secondary btn-sm border-none">
                    {{ __('İptal') }}
                </button>
            </div>
        </div>

        <!-- Schedule Navigation -->
        <div class="card flex items-center justify-between py-4">
            <h3 class="font-bold text-text">
                {{ \Carbon\Carbon::parse($startDate)->format('d M') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M, Y') }}
            </h3>
            <div class="flex gap-2">
                <a href="{{ request()->fullUrlWithQuery(['start_date' => \Carbon\Carbon::parse($startDate)->subDays(14)->format('Y-m-d')]) }}" class="btn btn-secondary btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    {{ __('Geri') }}
                </a>
                <a href="{{ request()->fullUrlWithQuery(['start_date' => \Carbon\Carbon::parse($startDate)->addDays(14)->format('Y-m-d')]) }}" class="btn btn-secondary btn-sm">
                    {{ __('İleri') }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        @if($schedule->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="empty-state-title">{{ __('Henüz Slot Oluşturulmadı') }}</h3>
                <p class="empty-state-desc">{{ __('Çalışma saatlerinizi belirleyerek randevu slotları oluşturmaya başlayın.') }}</p>
                <a href="{{ route('provider.working-hours.create') }}" class="btn btn-primary">
                    {{ __('Slotları Hemen Oluştur') }}
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($schedule as $date => $slots)
                    <div class="card p-0 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div class="bg-background px-6 py-3 border-b border-border flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center">
                                    <input type="checkbox" @change="toggleDay('{{ $date }}', $event.target.checked)" class="w-4 h-4 text-primary rounded border-border focus:ring-primary">
                                </div>
                                <h4 class="font-bold text-text">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</h4>
                            </div>
                            <span class="status-badge status-completed">{{ $slots->count() }} {{ __('Slot') }}</span>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-10 gap-3">
                                @foreach($slots as $slot)
                                    @php
                                        $isBooked = $slot->appointment && $slot->appointment->status !== 'cancelled';
                                        $statusClass = $isBooked ? 'booked' : ($slot->is_available ? 'available' : 'off');
                                    @endphp
                                    <div class="relative group">
                                        <label class="cursor-pointer block">
                                            <input type="checkbox" 
                                                   value="{{ $slot->id }}" 
                                                   x-model="selectedSlots" 
                                                   class="hidden peer"
                                                   data-date="{{ $date }}"
                                                   @if($isBooked) disabled @endif>
                                            
                                            <div id="slot-{{ $slot->id }}" 
                                                 @click="!$event.target.closest('input') && toggleSingle({{ $slot->id }})"
                                                 class="py-3 px-1 border-2 rounded-xl text-center transition-all duration-200 
                                                 peer-checked:border-primary peer-checked:bg-primary-light
                                                 {{ $isBooked ? 'bg-blue-50 border-blue-100 text-blue-700 opacity-60 cursor-not-allowed' : 
                                                   ($slot->is_available ? 'bg-white border-success-light text-success hover:border-success' : 'bg-slate-50 border-border text-text-muted hover:border-text-muted') }}">
                                                <span class="block text-sm font-black">{{ substr($slot->start_time, 0, 5) }}</span>
                                                <span class="block text-[9px] uppercase font-bold tracking-tighter opacity-70 status-text mt-0.5">
                                                    {{ $isBooked ? __('DOLU') : ($slot->is_available ? __('AÇIK') : __('KAPALI')) }}
                                                </span>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Scripts -->
    <script>
        function availabilityManager() {
            return {
                selectedSlots: [],
                
                toggleDay(date, checked) {
                    const checkboxes = document.querySelectorAll(`input[data-date="${date}"]:not(:disabled)`);
                    checkboxes.forEach(cb => {
                        const val = parseInt(cb.value);
                        if (checked && !this.selectedSlots.includes(val)) {
                            this.selectedSlots.push(val);
                        } else if (!checked) {
                            this.selectedSlots = this.selectedSlots.filter(id => id !== val);
                        }
                    });
                },

                toggleSingle(id) {
                    const el = document.getElementById(`slot-${id}`);
                    if (el.classList.contains('cursor-not-allowed')) return;

                    el.style.opacity = '0.5';
                    
                    fetch(`/provider/availability/toggle/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.updateSlotUI(id, data.is_available);
                        } else {
                            alert(data.message);
                        }
                        el.style.opacity = '1';
                    });
                },

                bulkToggle(makeAvailable) {
                    if (!confirm(`{{ __('Bu değişikliği') }} ${this.selectedSlots.length} {{ __('slot için uygulamak istediğinize emin misiniz?') }}`)) return;

                    fetch('/provider/availability/bulk-toggle', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            slot_ids: this.selectedSlots,
                            make_available: makeAvailable
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.selectedSlots.forEach(id => this.updateSlotUI(id, makeAvailable));
                            this.selectedSlots = [];
                        }
                    });
                },

                updateSlotUI(id, isAvailable) {
                    const el = document.getElementById(`slot-${id}`);
                    const text = el.querySelector('.status-text');
                    
                    if (isAvailable) {
                        el.classList.remove('bg-slate-50', 'border-border', 'text-text-muted', 'hover:border-text-muted');
                        el.classList.add('bg-white', 'border-success-light', 'text-success', 'hover:border-success');
                        text.textContent = '{{ __("AÇIK") }}';
                    } else {
                        el.classList.remove('bg-white', 'border-success-light', 'text-success', 'hover:border-success');
                        el.classList.add('bg-slate-50', 'border-border', 'text-text-muted', 'hover:border-text-muted');
                        text.textContent = '{{ __("KAPALI") }}';
                    }
                }
            }
        }
    </script>
</x-provider-layout>
