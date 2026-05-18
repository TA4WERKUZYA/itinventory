<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Подтверждение email | IT invent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gray-50">
    <div class="flex min-h-full flex-col justify-center py-6 px-4 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="flex items-center justify-center mb-6">
                <div class="h-12 w-12 rounded-xl bg-blue-600 flex items-center justify-center shadow-sm">
                    <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 13v2m6-2v2M5 7h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-center text-2xl sm:text-3xl font-bold tracking-tight text-gray-900">IT invent</h2>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-6 px-4 sm:px-10 shadow rounded-xl sm:rounded-lg border border-gray-100">
                <div class="mb-4 text-sm text-gray-600">
                    Спасибо за регистрацию! Перед началом работы, пожалуйста, подтвердите ваш email адрес, перейдя по ссылке в письме. Если вы не получили письмо, мы с радостью отправим вам другое.
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-4 rounded-lg bg-emerald-50 p-4 ring-1 ring-emerald-100">
                        <p class="text-sm text-emerald-800">Новая ссылка для подтверждения отправлена на ваш email.</p>
                    </div>
                @endif

                <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="btn-primary w-full sm:w-auto">
                            Отправить повторно
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full sm:w-auto text-sm text-gray-600 hover:text-gray-900 transition-colors">
                            Выйти
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
