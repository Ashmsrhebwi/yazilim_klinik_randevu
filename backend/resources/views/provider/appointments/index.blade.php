<x-provider-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-text">{{ __('Randevu Yönetimi') }}</h1>
                <p class="text-text-muted mt-1 font-medium">{{ __('Tüm hasta randevularınızı buradan filtreleyebilir ve yönetebilirsiniz.') }}</p>
            </div>
        </div>
    </x-slot>

    <!-- Filters SaaS Style -->
    <div class="card mb-8">
        <form action="{{ route('provider.appointments.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="{{ __('Hasta ismi ile ara...') }}" 
                       class="form-control">
            </div>

            <select name="status" class="form-control">
                <option value="">{{ __('Tüm Durumlar') }}</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>{{ __('Onaylı') }}</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('Tamamlandı') }}</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>{{ __('İptal Edildi') }}</option>
            </select>

            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    {{ __('Filtrele') }}
                </button>
                <a href="{{ route('provider.appointments.index') }}" class="btn btn-secondary" title="{{ __('Sıfırla') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Appointments Table SaaS Style -->
    <div class="table-container">
        @if($appointments->isEmpty())
            <div class="empty-state" style="border: none;">
                <div class="empty-state-icon">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <h3 class="empty-state-title">{{ __('Randevu Bulunamadı') }}</h3>
                <p class="empty-state-desc">{{ __('Arama kriterlerinize uygun veya henüz oluşturulmuş bir randevu kaydı mevcut değil.') }}</p>
                <a href="{{ route('provider.appointments.index') }}" class="btn btn-secondary">{{ __('Tümünü Gör') }}</a>
            </div>
        @else
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>{{ __('Hasta Bilgisi') }}</th>
                        <th>{{ __('Tarih & Saat') }}</th>
                        <th>{{ __('Durum') }}</th>
                        <th class="text-right">{{ __('İşlemler') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $app)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 bg-primary-light rounded-full flex items-center justify-center font-bold text-primary">
                                        {{ strtoupper(substr($app->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-text">{{ $app->user->name }}</div>
                                        <div class="text-xs text-text-muted">{{ $app->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="font-bold">{{ $app->availableTime->date->format('d M Y') }}</div>
                                <div class="text-xs font-bold text-primary">{{ substr($app->availableTime->start_time, 0, 5) }}</div>
                            </td>
                            <td>
                                <x-status-badge :status="$app->status" />
                            </td>
                            <td class="text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('provider.appointments.show', $app->id) }}" class="btn btn-secondary btn-sm">
                                        {{ __('Detaylar') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if(!$appointments->isEmpty())
        <div class="mt-8">
            {{ $appointments->links() }}
        </div>
    @endif
</x-provider-layout>
