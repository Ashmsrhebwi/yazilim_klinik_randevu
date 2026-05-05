<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Yetkisiz Erişim') }} - 403</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-6">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <h1 class="text-9xl font-black text-red-600 opacity-20">403</h1>
            <div class="-mt-16">
                <h2 class="text-3xl font-extrabold text-gray-900 mb-4">{{ __('Bu Sayfaya Erişim Yetkiniz Yok') }}</h2>
                <p class="text-gray-500 mb-8">{{ __('Bu sayfayı görüntülemek için gerekli izinlere sahip değilsiniz. Lütfen yöneticinizle iletişime geçiniz veya giriş bilgilerinizi kontrol ediniz.') }}</p>
            </div>
        </div>
        <div class="flex flex-col gap-3">
            <a href="/" class="inline-flex justify-center items-center px-6 py-3 bg-red-600 text-white font-bold rounded-xl hover:bg-red-700 transition">
                {{ __('Ana Sayfaya Dön') }}
            </a>
            <button onclick="window.history.back()" class="text-gray-500 font-bold hover:text-gray-700">
                &larr; {{ __('Geri Git') }}
            </button>
        </div>
    </div>
</body>
</html>
