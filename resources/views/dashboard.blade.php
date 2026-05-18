<x-app-layout>
    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Header --}}
            <div class="card">
                <div class="p-6 sm:p-8">
                    <div class="flex items-center gap-4">
                        <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">
                                Добро пожаловать, {{ auth()->user()->name }}!
                            </h2>
                            <p class="text-sm text-gray-500 mt-1">
                                Обзор состояния офисов и оборудования.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Employees --}}
                <div class="relative overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-50">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.003A9.337 9.337 0 018.111 20.75a4.125 4.125 0 01-4.121-4.122A9.337 9.337 0 012.25 12.39M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.003c0-1.113-.285-2.16-.786-3.07"/>
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="truncate text-sm font-medium text-gray-500">Сотрудники</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $totalEmployees }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hardware --}}
                <div class="relative overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-50">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25"/>
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="truncate text-sm font-medium text-gray-500">Оборудование</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $totalHardware }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Printers --}}
                <div class="relative overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-50">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="truncate text-sm font-medium text-gray-500">Принтеры</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $totalPrinters }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cartridges Alert --}}
                <div class="relative overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-50">
                                <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="truncate text-sm font-medium text-gray-500">Картриджи</dt>
                                    <dd class="text-3xl font-semibold text-gray-900">{{ $totalCartridges }}</dd>
                                </dl>
                            </div>
                        </div>
                        @if($lowStockCartridges->count() > 0 || $outOfStockCartridges->count() > 0)
                            <div class="bg-red-50 px-5 py-2 mt-3 -mx-5 -mb-5">
                                <div class="flex items-center justify-between text-xs">
                                    @if($outOfStockCartridges->count() > 0)
                                        <span class="text-red-600 font-medium">{{ $outOfStockCartridges->count() }} закончились</span>
                                    @endif
                                    @if($lowStockCartridges->count() > 0)
                                        <span class="text-amber-600 font-medium">{{ $lowStockCartridges->count() }} на исходе</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Two Column Layout --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                {{-- Left Column (2/3) --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Hardware Status Breakdown --}}
                    <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                        <div class="border-b border-gray-100 px-6 py-4">
                            <h3 class="text-base font-semibold text-gray-900">Статусы оборудования</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                                <div class="rounded-lg bg-green-50 p-4 text-center">
                                    <div class="text-2xl font-bold text-green-700">{{ $hardwareStatusStats['active'] }}</div>
                                    <div class="mt-1 text-xs font-medium text-green-600">Назначено</div>
                                </div>
                                <div class="rounded-lg bg-blue-50 p-4 text-center">
                                    <div class="text-2xl font-bold text-blue-700">{{ $hardwareStatusStats['available'] }}</div>
                                    <div class="mt-1 text-xs font-medium text-blue-600">Свободно</div>
                                </div>
                                <div class="rounded-lg bg-yellow-50 p-4 text-center">
                                    <div class="text-2xl font-bold text-yellow-700">{{ $hardwareStatusStats['repair'] }}</div>
                                    <div class="mt-1 text-xs font-medium text-yellow-600">В ремонте</div>
                                </div>
                                <div class="rounded-lg bg-gray-50 p-4 text-center">
                                    <div class="text-2xl font-bold text-gray-700">{{ $hardwareStatusStats['decommissioned'] }}</div>
                                    <div class="mt-1 text-xs font-medium text-gray-600">Списано</div>
                                </div>
                            </div>

                            @if(count($hardwareByType) > 0)
                                <div class="mt-6">
                                    <h4 class="mb-3 text-sm font-medium text-gray-700">Оборудование по типам</h4>
                                    <div class="space-y-2">
                                        @foreach($hardwareByType as $type => $count)
                                            @php
                                                $percentage = $totalHardware > 0 ? round(($count / $totalHardware) * 100) : 0;
                                            @endphp
                                            <div class="flex items-center">
                                                <span class="w-32 shrink-0 truncate text-sm text-gray-600">{{ $type }}</span>
                                                <div class="ml-3 flex-1">
                                                    <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                                        <div class="h-2 rounded-full bg-blue-500" style="width: {{ $percentage }}%"></div>
                                                    </div>
                                                </div>
                                                <span class="ml-3 w-10 text-right text-sm font-medium text-gray-700">{{ $count }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Office Cards --}}
                    <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                        <div class="border-b border-gray-100 px-6 py-4">
                            <h3 class="text-base font-semibold text-gray-900">Офисы</h3>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach($officeCards as $card)
                                <div class="p-6">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100">
                                                <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z"/>
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <h4 class="text-sm font-semibold text-gray-900">
                                                    <a href="{{ route('office.employees', $card['office']) }}" class="hover:text-blue-600 transition-colors">
                                                        {{ $card['office']->name }}
                                                    </a>
                                                </h4>
                                                @if($card['office']->address)
                                                    <p class="mt-0.5 text-xs text-gray-500">{{ $card['office']->address }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        @if($card['cartridge_alerts'] > 0)
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-700">
                                                {{ $card['cartridge_alerts'] }} картриджей
                                            </span>
                                        @endif
                                    </div>
                                    <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4">
                                        <div class="rounded-md bg-gray-50 p-3 text-center">
                                            <div class="text-lg font-semibold text-gray-900">{{ $card['employees'] }}</div>
                                            <div class="text-xs text-gray-500">Сотрудники</div>
                                        </div>
                                        <div class="rounded-md bg-gray-50 p-3 text-center">
                                            <div class="text-lg font-semibold text-gray-900">{{ $card['hardware'] }}</div>
                                            <div class="text-xs text-gray-500">Техника</div>
                                        </div>
                                        <div class="rounded-md bg-gray-50 p-3 text-center">
                                            <div class="text-lg font-semibold text-gray-900">{{ $card['printers'] }}</div>
                                            <div class="text-xs text-gray-500">Принтеры</div>
                                        </div>
                                        <div class="rounded-md bg-gray-50 p-3 text-center">
                                            <div class="text-lg font-semibold text-green-700">{{ $card['hardware_assigned'] }}</div>
                                            <div class="text-xs text-gray-500">Назначено</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Right Column (1/3) --}}
                <div class="space-y-6">
                    {{-- Recent Activity --}}
                    <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
                        <div class="border-b border-gray-100 px-6 py-4">
                            <h3 class="text-base font-semibold text-gray-900">Недавняя активность</h3>
                        </div>
                        <div class="divide-y divide-gray-50">
                            @forelse($recentActivity as $activity)
                                <div class="px-6 py-4">
                                    <div class="flex items-start">
                                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $activity->returned_at ? 'bg-orange-50' : 'bg-green-50' }}">
                                            @if($activity->returned_at)
                                                <svg class="h-4 w-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                                </svg>
                                            @else
                                                <svg class="h-4 w-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="ml-3 min-w-0 flex-1">
                                            <p class="text-sm text-gray-900">
                                                <span class="font-medium">{{ $activity->hardware->name ?? 'Оборудование' }}</span>
                                                {{ $activity->returned_at ? 'откреплено от' : 'назначено' }}
                                                <span class="font-medium">{{ $activity->employee->full_name ?? 'сотрудника' }}</span>
                                            </p>
                                            <p class="mt-0.5 text-xs text-gray-500">
                                                {{ $activity->assignedBy->name ?? 'Система' }} &middot;
                                                {{ $activity->assigned_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="px-6 py-8 text-center text-sm text-gray-500">
                                    Нет недавней активности
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Cartridge Alerts --}}
                    @if($outOfStockCartridges->count() > 0)
                        <div class="rounded-xl bg-white shadow-sm ring-1 ring-red-200">
                            <div class="border-b border-red-100 px-6 py-4">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                                    </svg>
                                    <h3 class="ml-2 text-base font-semibold text-red-700">Закончились картриджи</h3>
                                </div>
                            </div>
                            <div class="divide-y divide-red-50">
                                @foreach($outOfStockCartridges->take(5) as $cartridge)
                                    <div class="px-6 py-3">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $cartridge->model->name ?? 'Неизвестно' }}</p>
                                                <p class="text-xs text-gray-500">{{ $cartridge->office->name }} @if($cartridge->location)&middot; {{ $cartridge->location }}@endif</p>
                                            </div>
                                            <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">0 шт.</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($lowStockCartridges->count() > 0)
                        <div class="rounded-xl bg-white shadow-sm ring-1 ring-amber-200">
                            <div class="border-b border-amber-100 px-6 py-4">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m9.75 3c0-3.15-2.25-5.85-5.4-6.45a.75.75 0 00-.66.13c-.93.69-2.08 1.1-3.34 1.1-2.23 0-4.22-1.27-5.2-3.16a.75.75 0 00-1.02-.32C3.344 5.74 2.25 7.803 2.25 10.5c0 3.727 2.685 6.82 6.25 7.5"/>
                                    </svg>
                                    <h3 class="ml-2 text-base font-semibold text-amber-700">Картриджи на исходе</h3>
                                </div>
                            </div>
                            <div class="divide-y divide-amber-50">
                                @foreach($lowStockCartridges->take(5) as $cartridge)
                                    <div class="px-6 py-3">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $cartridge->model->name ?? 'Неизвестно' }}</p>
                                                <p class="text-xs text-gray-500">{{ $cartridge->office->name }} @if($cartridge->location)&middot; {{ $cartridge->location }}@endif</p>
                                            </div>
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-700">{{ $cartridge->quantity }} шт.</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
