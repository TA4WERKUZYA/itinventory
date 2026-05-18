<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $hardware->name }} - QR Code</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-md w-full">
        <div class="text-center">
            <div class="flex items-center justify-center mb-4">
                <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent text-xl font-bold">IT invent</span>
            </div>

            <div class="mb-6 flex justify-center">
                <div class="p-3 bg-white rounded-xl ring-1 ring-gray-200">
                    {!! $qrSvg !!}
                </div>
            </div>

            <h2 class="text-lg font-bold text-gray-900 mb-2">{{ $hardware->name }}</h2>

            <div class="space-y-1.5 text-sm text-gray-600 mb-6">
                <p><span class="text-gray-400">Тип:</span> {{ $hardware->type }}</p>
                <p><span class="text-gray-400">S/N:</span> {{ $hardware->serial_number }}</p>
                <p><span class="text-gray-400">Инв. №:</span> {{ $hardware->inventory_number }}</p>
                <p><span class="text-gray-400">Офис:</span> {{ $hardware->office->name ?? 'N/A' }}</p>
                @if($hardware->employee)
                    <p><span class="text-gray-400">Назначен:</span> {{ $hardware->employee->full_name }}</p>
                @endif
                <p><span class="text-gray-400">Статус:</span> {{ $hardware->status_label }}</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <p class="text-xs text-gray-500 mb-1">Сканируйте для просмотра деталей</p>
                <p class="text-xs text-gray-400 break-all">{{ $qrUrl }}</p>
            </div>

            <button onclick="window.print()" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 001.913-.247m7.5 0v-.955c0-.338-.268-.612-.598-.737C13.453 5.878 12.179 5.5 10.5 5.5s-2.953.378-3.849.988c-.33.125-.598.4-.598.737v.955M6.375 9.75h11.25"/>
                </svg>
                Печать
            </button>
        </div>
    </div>
</body>
</html>
