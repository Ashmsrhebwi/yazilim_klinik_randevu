<x-admin-layout>
    <x-slot name="header">
        <h1 class="text-3xl font-extrabold text-text">{{ __('Sistem Özeti') }} 🚀</h1>
        <p class="text-text-muted mt-1 font-medium">{{ __('Tüm platformun anlık durumu ve kullanıcı istatistikleri.') }}</p>
    </x-slot>

    <!-- Stats Grid SaaS Style -->
    <div class="stats-grid">
        <x-stat-card label="Toplam Hasta" :value="$stats['total_patients']" iconBg="bg-blue-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg></x-slot>
        </x-stat-card>
        <x-stat-card label="Aktif Doktor" :value="$stats['total_providers']" iconBg="bg-emerald-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></x-slot>
        </x-stat-card>
        <x-stat-card label="Bugünkü Randevular" :value="$stats['appointments_today']" iconBg="bg-indigo-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></x-slot>
        </x-stat-card>
        <x-stat-card label="Sistem Verimliliği" :value="'%'.($stats['completion_rate'] ?? 0)" iconBg="bg-amber-50">
            <x-slot name="icon"><svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></x-slot>
        </x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Activity Table Upgraded -->
        <div class="lg:col-span-2">
            <div class="card p-0 overflow-hidden h-full">
                <div class="px-6 py-6 border-b border-border flex items-center justify-between">
                    <h3 class="card-title mb-0">{{ __('Son Randevular') }}</h3>
                    <a href="{{ route('admin.appointments.index') }}" class="text-xs font-black text-primary uppercase tracking-widest hover:underline">{{ __('Tümünü Gör') }}</a>
                </div>

                <div class="table-container shadow-none border-none">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>{{ __('Hasta') }}</th>
                                <th>{{ __('Doktor') }}</th>
                                <th>{{ __('Tarih') }}</th>
                                <th class="text-right">{{ __('Durum') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAppointments as $app)
                                <tr>
                                    <td>
                                        <div class="font-bold text-text">{{ $app->user->name }}</div>
                                        <div class="text-[10px] text-text-muted font-black uppercase">{{ $app->user->email }}</div>
                                    </td>
                                    <td>
                                        <div class="font-bold text-primary">Dr. {{ $app->provider->user->name }}</div>
                                        <div class="text-[10px] text-text-muted font-black uppercase">{{ $app->provider->specialization }}</div>
                                    </td>
                                    <td>
                                        <div class="font-bold text-text">
                                            {{ $app->availableTime->date->translatedFormat('d M') }}, {{ substr($app->availableTime->start_time, 0, 5) }}
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <x-status-badge :status="$app->status" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($recentAppointments->isEmpty())
                    <div class="py-20 text-center">
                        <p class="text-text-muted font-bold">{{ __('Henüz bir randevu kaydı bulunmuyor.') }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Appointment Distribution Chart Upgraded -->
        <div class="space-y-8">
            <div class="card">
                <h3 class="card-title text-xs font-black uppercase tracking-widest text-text-muted mb-8">{{ __('Randevu Dağılımı') }}</h3>
                <div class="h-[300px]">
                    <canvas id="adminAppChart"></canvas>
                </div>
            </div>

            <!-- System Info Widget -->
            <div class="card" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border: none;">
                <h3 class="font-bold mb-4 flex items-center gap-2 text-white">
                    <div class="p-1.5 bg-success rounded-lg">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M12 2.944V22m0-19.056c1.11 0 2.129.352 2.972.952M12 2.944a11.955 11.955 0 01-2.972.952M12 22a11.955 11.955 0 01-8.618-3.04M12 22a11.955 11.955 0 008.618-3.04M12 22V10.5m0-7.556V10.5m0 0a11.955 11.955 0 018.618 3.04m-8.618-3.04a11.955 11.955 0 00-8.618 3.04M12 10.5v11.5"/></svg>
                    </div>
                    {{ __('Sistem Durumu') }}
                </h3>
                <p class="text-sm text-slate-300 leading-relaxed font-medium">
                    {{ __('Tüm sistem modülleri stabil çalışıyor. Son 24 saat içinde herhangi bir hata raporlanmadı.') }}
                </p>
                <div class="mt-6 pt-6 border-t border-slate-800">
                    <a href="{{ route('admin.activity-logs.index') }}" class="text-success hover:text-white text-xs font-black flex items-center gap-2 transition">
                        {{ __('LOGLARI İNCELE') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4-4m4 4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('adminAppChart').getContext('2d');
            new Chart(ctx, {
                type: 'polarArea',
                data: {
                    labels: ['Bekleyen', 'Onaylı', 'Tamamlanan'],
                    datasets: [{
                        data: [
                            {{ $stats['pending_appointments'] ?? 0 }}, 
                            {{ $stats['confirmed_appointments'] ?? 0 }}, 
                            {{ \App\Models\Appointment::where('status', 'completed')->count() }}
                        ],
                        backgroundColor: [
                            'rgba(99, 102, 241, 0.8)', 
                            'rgba(37, 99, 235, 0.8)', 
                            'rgba(16, 185, 129, 0.8)'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            grid: { color: '#f1f5f9' },
                            ticks: { display: false }
                        }
                    },
                    plugins: {
                        legend: { 
                            position: 'bottom', 
                            labels: { 
                                usePointStyle: true, 
                                padding: 25,
                                font: { family: "'Inter', sans-serif", weight: 'bold', size: 11 }
                            } 
                        }
                    }
                }
            });
        });
    </script>
</x-admin-layout>
