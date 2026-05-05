<x-patient-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-text">{{ __('Merhaba') }}, {{ Auth::user()->name }}! 👋</h1>
                <p class="text-text-muted mt-1 font-medium">{{ __('Gününüz nasıl geçiyor? Sağlık durumunuzu buradan takip edebilirsiniz.') }}</p>
            </div>
            <a href="{{ route('patient.providers.index') }}" class="btn btn-primary shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                {{ __('Yeni Randevu Al') }}
            </a>
        </div>
    </x-slot>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <x-stat-card label="Toplam Randevu" :value="$stats['total']" iconBg="bg-blue-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></x-slot>
        </x-stat-card>
        <x-stat-card label="Gelecek Randevular" :value="$stats['upcoming']" iconBg="bg-amber-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></x-slot>
        </x-stat-card>
        <x-stat-card label="Tamamlanan" :value="$stats['completed']" iconBg="bg-emerald-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></x-slot>
        </x-stat-card>
        <x-stat-card label="İptal Edilen" :value="$stats['cancelled']" iconBg="bg-rose-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></x-slot>
        </x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Next Appointment & Recent -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Next Appointment Upgraded -->
            <div class="card bg-primary text-white relative overflow-hidden" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border: none;">
                <div class="absolute top-0 right-0 -mt-10 -mr-10 h-40 w-40 bg-white/10 rounded-full blur-3xl"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-white/80 font-black uppercase tracking-widest text-[10px]">{{ __('Sıradaki Randevunuz') }}</h3>
                        <div class="px-2 py-1 bg-white/20 rounded-lg backdrop-blur-md">
                            <span class="text-[10px] font-black text-white uppercase">{{ __('YAKLAŞIYOR') }}</span>
                        </div>
                    </div>

                    @if($nextAppointment)
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div class="flex items-center gap-5">
                                <div class="h-14 w-14 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <span class="text-2xl font-black text-primary">{{ strtoupper(substr($nextAppointment->provider->user->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <h4 class="text-2xl font-black text-white tracking-tight">{{ $nextAppointment->provider->user->name }}</h4>
                                    <p class="text-white/80 font-bold text-sm">{{ $nextAppointment->provider->specialization }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-4xl font-black text-white tracking-tighter">{{ \Carbon\Carbon::parse($nextAppointment->availableTime->start_time)->format('H:i') }}</p>
                                <p class="text-white/80 font-black text-sm uppercase">{{ $nextAppointment->availableTime->date->translatedFormat('d M Y, l') }}</p>
                            </div>
                        </div>
                        <div class="mt-10 pt-8 border-t border-white/10 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="h-2 w-2 bg-green-400 rounded-full animate-pulse"></div>
                                <span class="text-xs font-black text-white/80 uppercase tracking-wider">{{ $nextAppointment->availableTime->date->diffForHumans() }}</span>
                            </div>
                            <a href="{{ route('patient.appointments.show', $nextAppointment->id) }}" class="btn btn-secondary shadow-xl border-none">
                                {{ __('Randevu Detayı') }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    @else
                        <div class="py-6 text-center">
                            <div class="h-16 w-16 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-white/90 font-bold mb-6">{{ __('Henüz aktif bir randevunuz bulunmuyor.') }}</p>
                            <a href="{{ route('patient.providers.index') }}" class="btn bg-white text-primary hover:bg-slate-100 border-none font-black px-8">
                                {{ __('HEMEN RANDEVU AL') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Activity Upgraded -->
            <div class="card">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="card-title mb-0">{{ __('Son İşlemler') }}</h3>
                    <a href="{{ route('patient.appointments.index') }}" class="text-xs font-black text-primary uppercase tracking-widest hover:underline">{{ __('Tümünü Gör') }}</a>
                </div>
                
                @if($recentAppointments->isEmpty())
                    <div class="empty-state" style="border: none; padding: 2rem;">
                        <p class="empty-state-desc">{{ __('Henüz bir işlem kaydınız bulunmuyor.') }}</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($recentAppointments as $app)
                            <div class="flex items-center justify-between p-4 rounded-xl border border-border hover:bg-slate-50 transition duration-200">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 bg-background rounded-lg flex items-center justify-center font-black text-primary border border-border">
                                        {{ strtoupper(substr($app->provider->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-text">{{ $app->provider->user->name }}</p>
                                        <p class="text-[10px] text-text-muted font-black uppercase">{{ $app->availableTime->date->translatedFormat('d M Y') }} • {{ substr($app->availableTime->start_time, 0, 5) }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <x-status-badge :status="$app->status" />
                                    <a href="{{ route('patient.appointments.show', $app->id) }}" class="p-2 text-text-muted hover:text-primary transition">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-8">
            <div class="card">
                <h3 class="card-title text-xs font-black uppercase tracking-widest text-text-muted mb-6">{{ __('Randevu Geçmişi') }}</h3>
                <div class="h-[250px]">
                    <canvas id="appointmentsChart"></canvas>
                </div>
            </div>

            <div class="card" style="background: #1e293b; color: white; border: none;">
                <div class="flex items-center gap-3 mb-6">
                    <div class="h-10 w-10 bg-primary rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-black text-white uppercase tracking-tighter">{{ __('Sağlık İpucu') }}</h3>
                </div>
                <p class="text-sm text-slate-300 leading-relaxed font-medium">
                    {{ __('Düzenli kontroller, hastalıkların erken teşhisi için kritiktir. Yıllık check-up randevunuzu almayı unutmayın.') }}
                </p>
                <div class="mt-6 pt-6 border-t border-slate-800">
                    <a href="{{ route('patient.providers.index') }}" class="text-primary hover:text-white text-xs font-black flex items-center gap-2 transition">
                        {{ __('DOKTOR ARA') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4-4m4 4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('appointmentsChart').getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, 'rgba(37, 99, 235, 0.2)');
            gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartData['labels']) !!},
                    datasets: [{
                        label: 'Randevu Sayısı',
                        data: {!! json_encode($chartData['values']) !!},
                        borderColor: '#2563eb',
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 4,
                        pointRadius: 0,
                        pointHitRadius: 20,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#2563eb',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: { family: "'Inter', sans-serif", weight: 'bold' },
                            bodyFont: { family: "'Inter', sans-serif" },
                            padding: 12,
                            cornerRadius: 8,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            grid: { color: '#f1f5f9' }, 
                            ticks: { 
                                stepSize: 1,
                                font: { family: "'Inter', sans-serif", weight: 'bold', size: 10 },
                                color: '#94a3b8'
                            } 
                        },
                        x: { 
                            grid: { display: false },
                            ticks: { 
                                font: { family: "'Inter', sans-serif", weight: 'bold', size: 10 },
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-patient-layout>
