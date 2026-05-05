<x-provider-layout>
    <x-slot name="header">
        <h1 class="text-3xl font-extrabold text-text">{{ __('Hoş geldiniz') }}, Dr. {{ Auth::user()->name }}! 🩺</h1>
        <p class="text-text-muted mt-1 font-medium">{{ __('Bugünkü programınıza ve hasta istatistiklerinize buradan göz atabilirsiniz.') }}</p>
    </x-slot>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <x-stat-card label="Bugünkü Randevular" :value="$stats['today_count'] ?? 0" iconBg="bg-blue-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></x-slot>
        </x-stat-card>
        <x-stat-card label="Haftalık Randevu" :value="$stats['week_count'] ?? 0" iconBg="bg-indigo-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></x-slot>
        </x-stat-card>
        <x-stat-card label="Toplam Hasta" :value="$stats['total_patients'] ?? 0" iconBg="bg-emerald-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg></x-slot>
        </x-stat-card>
        <x-stat-card label="Tamamlanma Oranı" :value="'%'.($stats['completion_rate'] ?? 0)" iconBg="bg-amber-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></x-slot>
        </x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Today's Schedule -->
        <div class="lg:col-span-2">
            <div class="card h-full">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="card-title mb-0">{{ __('Bugünkü Randevular') }}</h3>
                    <div class="px-3 py-1 bg-background rounded-full border border-border">
                        <span class="text-xs font-bold text-text-muted uppercase tracking-wider">{{ now()->translatedFormat('d F Y, l') }}</span>
                    </div>
                </div>

                @if($todayAppointments->isEmpty())
                    <div class="empty-state">
                        <div class="empty-state-icon text-blue-500">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="empty-state-title">{{ __('Bugün Boşsunuz!') }}</h3>
                        <p class="empty-state-desc">{{ __('Bugün için henüz bir randevu bulunmuyor. Bu zamanı yeni randevu slotları oluşturarak değerlendirebilirsiniz.') }}</p>
                        <a href="{{ route('provider.working-hours.index') }}" class="btn btn-primary">
                            {{ __('Çalışma Saatlerini Ayarla') }}
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($todayAppointments as $app)
                            <div class="flex items-center justify-between p-5 rounded-2xl border border-border hover:border-primary-light hover:bg-slate-50 transition duration-300 group">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 flex flex-col items-center justify-center bg-white rounded-xl border border-border shadow-sm group-hover:border-primary group-hover:bg-primary-light transition">
                                        <span class="text-xs font-black text-primary">{{ substr($app->availableTime->start_time, 0, 5) }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-text text-lg">{{ $app->user->name }}</h4>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-xs font-bold text-text-muted uppercase">{{ __('GENEL KONTROL') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="status-badge status-{{ $app->status }}">
                                        {{ ucfirst(__($app->status)) }}
                                    </span>
                                    <a href="{{ route('provider.appointments.show', $app->id) }}" class="btn btn-secondary btn-sm p-2 rounded-lg">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar Widgets -->
        <div class="space-y-8">
            <!-- Distribution Chart -->
            <div class="card">
                <h3 class="card-title text-sm uppercase tracking-widest text-text-muted mb-6">{{ __('Randevu Dağılımı') }}</h3>
                <div class="relative">
                    <canvas id="statusChart" height="280"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none mt-4">
                        <span class="text-3xl font-black text-text">{{ $stats['total'] ?? 0 }}</span>
                        <span class="text-xs font-bold text-text-muted tracking-tighter">{{ __('TOPLAM') }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Info -->
            <div class="card" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border: none;">
                <h3 class="font-bold mb-4 flex items-center gap-2 text-white">
                    <div class="p-1.5 bg-primary rounded-lg">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    {{ __('İpucu') }}
                </h3>
                <p class="text-sm text-slate-300 leading-relaxed font-medium">
                    {{ __('Gelecek hafta için çalışma saatlerinizi güncel tutmak, hastaların sizi daha kolay bulmasını sağlar.') }}
                </p>
                <div class="mt-6 pt-6 border-t border-slate-800">
                    <a href="{{ route('provider.working-hours.index') }}" class="text-primary hover:text-white text-xs font-black flex items-center gap-2 transition">
                        {{ __('SAATLERİ GÜNCELLE') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4 4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('statusChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Onaylı', 'Tamamlanan', 'İptal'],
                    datasets: [{
                        data: [
                            {{ $stats['confirmed_count'] ?? 0 }}, 
                            {{ $stats['completed_count'] ?? 0 }}, 
                            {{ $stats['cancelled_count'] ?? 0 }}
                        ],
                        backgroundColor: ['#2563eb', '#10B981', '#ef4444'],
                        borderWidth: 0,
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            position: 'bottom', 
                            labels: { 
                                usePointStyle: true, 
                                padding: 25,
                                font: {
                                    family: "'Inter', sans-serif",
                                    weight: 'bold',
                                    size: 11
                                }
                            } 
                        }
                    },
                    cutout: '82%',
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });
        });
    </script>
</x-provider-layout>
