<x-guest-layout>
    <div class="mb-10">
        <h1 class="text-3xl font-black text-slate-900 mb-2">{{ __('Gizlilik Politikası (KVKK)') }}</h1>
        <p class="text-text-muted font-medium">{{ __('Verilerinizin güvenliği ve gizliliği bizim için en öncelikli konudur.') }}</p>
    </div>

    <div class="space-y-8 text-slate-600">
        <section class="card p-6 bg-slate-50/50 border-border">
            <h2 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
                <span class="h-6 w-6 bg-primary text-white rounded-full flex items-center justify-center text-xs">1</span>
                {{ __('Veri Sorumlusu') }}
            </h2>
            <p class="text-sm leading-relaxed">6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca, ClinicPro ("Şirket") olarak, veri sorumlusu sıfatıyla kişisel verilerinizi aşağıda açıklanan amaçlar kapsamında işleyebiliriz.</p>
        </section>

        <section class="card p-6 bg-slate-50/50 border-border">
            <h2 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
                <span class="h-6 w-6 bg-primary text-white rounded-full flex items-center justify-center text-xs">2</span>
                {{ __('İşlenen Kişisel Verileriniz') }}
            </h2>
            <p class="text-sm mb-4">{{ __('Hizmetlerimizden faydalanırken aşağıdaki verileriniz işlenmektedir:') }}</p>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach([__('Kimlik bilgileriniz (Ad, Soyad)'), __('İletişim bilgileriniz (E-posta, Telefon)'), __('Randevu ve sağlık notlarınız'), __('Sistem kullanım verileriniz (IP, Log)')] as $item)
                    <li class="flex items-center gap-2 text-sm font-medium text-slate-700">
                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="card p-6 bg-slate-50/50 border-border">
            <h2 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
                <span class="h-6 w-6 bg-primary text-white rounded-full flex items-center justify-center text-xs">3</span>
                {{ __('Veri İşleme Amacı') }}
            </h2>
            <p class="text-sm leading-relaxed">{{ __('Kişisel verileriniz, randevu süreçlerinin yönetilmesi, sağlık hizmetlerinin planlanması ve yasal yükümlülüklerin yerine getirilmesi amacıyla işlenmektedir.') }}</p>
        </section>

        <section class="card p-6 bg-slate-50/50 border-border">
            <h2 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
                <span class="h-6 w-6 bg-primary text-white rounded-full flex items-center justify-center text-xs">4</span>
                {{ __('Haklarınız') }}
            </h2>
            <p class="text-sm mb-4">{{ __('KVKK\'nın 11. maddesi uyarınca aşağıdaki haklara sahipsiniz:') }}</p>
            <div class="space-y-2">
                @foreach([__('Verilerinizin işlenip işlenmediğini öğrenme'), __('Verilerinizin silinmesini isteme'), __('Verilerinizin bir kopyasını talep etme')] as $right)
                    <div class="p-3 bg-white rounded-xl border border-border text-xs font-bold text-slate-700 flex items-center gap-2">
                        <div class="w-1.5 h-1.5 bg-primary rounded-full"></div>
                        {{ $right }}
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <div class="mt-12 text-center">
        <a href="{{ route('login') }}" class="btn btn-secondary px-8">
            {{ __('Geri Dön') }}
        </a>
    </div>
</x-guest-layout>
