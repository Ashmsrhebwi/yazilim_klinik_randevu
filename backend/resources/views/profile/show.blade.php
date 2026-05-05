<x-dynamic-component :component="auth()->user()->role . '-layout'">
    <x-slot name="header">
        <h1 class="text-3xl font-extrabold text-text">{{ __('Profil Bilgileri') }}</h1>
        <p class="text-text-muted mt-1 font-medium">{{ __('Hesap detaylarınızı ve profesyonel bilgilerinizi buradan inceleyebilirsiniz.') }}</p>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Basic Info Card -->
        <div class="lg:col-span-2 space-y-8">
            <div class="card">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl font-bold flex items-center gap-3">
                        <div class="p-2 bg-primary-light rounded-lg">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        {{ __('Kullanıcı Profili') }}
                    </h2>
                    <a href="{{ route('profile.edit') }}" class="btn btn-secondary btn-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        {{ __('Düzenle') }}
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-12">
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-text-muted uppercase tracking-widest">{{ __('İsim Soyisim') }}</label>
                        <p class="text-text font-bold text-lg">{{ $user->name }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-text-muted uppercase tracking-widest">{{ __('E-posta Adresi') }}</label>
                        <p class="text-text font-bold text-lg">{{ $user->email }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-text-muted uppercase tracking-widest">{{ __('Telefon') }}</label>
                        <p class="text-text font-bold text-lg">{{ $user->phone ?? __('Belirtilmemiş') }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-text-muted uppercase tracking-widest">{{ __('Rol') }}</label>
                        <div>
                            <span class="status-badge status-completed">{{ strtoupper($user->role) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($user->role === 'provider' && $user->provider)
                <div class="card">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl font-bold flex items-center gap-3">
                            <div class="p-2 bg-indigo-50 rounded-lg">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            {{ __('Profesyonel Detaylar') }}
                        </h2>
                        <a href="{{ route('provider.profile.edit_professional') }}" class="btn btn-secondary btn-sm">
                            {{ __('Profesyonel Profili Düzenle') }}
                        </a>
                    </div>
                    
                    <div class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-8 gap-x-12">
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-text-muted uppercase tracking-widest">{{ __('Uzmanlık') }}</label>
                                <p class="text-text font-bold text-lg">{{ $user->provider->specialization }}</p>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-text-muted uppercase tracking-widest">{{ __('Klinik Adı') }}</label>
                                <p class="text-text font-bold text-lg">{{ $user->provider->clinic_name }}</p>
                            </div>
                        </div>
                        <div class="space-y-2 pt-6 border-t border-border">
                            <label class="text-[10px] font-black text-text-muted uppercase tracking-widest">{{ __('Hakkımda') }}</label>
                            <p class="text-text-muted leading-relaxed font-medium">{{ $user->provider->description ?? __('Açıklama bulunmuyor.') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar Widgets -->
        <div class="space-y-8">
            <div class="card" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border: none;">
                <h3 class="font-bold text-lg mb-2 text-white">{{ __('Hesap Durumu') }}</h3>
                <p class="text-white/80 text-sm mb-6 leading-snug">{{ __('Hesabınız şu anda aktif ve tüm özellikleri kullanabilirsiniz.') }}</p>
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="font-black text-white uppercase tracking-tighter">{{ __('AKTİF ÜYELİK') }}</span>
                </div>
            </div>
            
            <div class="card">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-1.5 bg-amber-50 rounded-lg">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <h3 class="font-bold text-text">{{ __('Güvenlik') }}</h3>
                </div>
                <p class="text-xs text-text-muted mb-6 leading-relaxed font-medium">{{ __('Hesap güvenliğiniz için şifrenizi başkalarıyla paylaşmayın ve düzenli aralıklarla güncelleyin.') }}</p>
                <a href="{{ route('profile.edit') }}#update-password" class="btn btn-secondary w-full">
                    {{ __('Şifreyi Güncelle') }}
                </a>
            </div>
        </div>
    </div>
</x-dynamic-component>
