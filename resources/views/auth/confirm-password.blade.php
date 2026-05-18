<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Подтверждение | IT invent</title>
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
                    Это защищенная область приложения. Пожалуйста, подтвердите пароль перед продолжением.
                </div>

                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-900">Пароль</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="mt-2 block w-full rounded-lg border-0 py-2.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm min-h-[44px] px-3">
                        @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="btn-primary w-full sm:w-auto">
                            Подтвердить
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
