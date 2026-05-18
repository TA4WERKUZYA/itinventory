{{-- resources/views/livewire/office/employees-list.blade.php --}}
<div>
    {{-- Header with title, Excel, view toggle, search, add button --}}
    <div class="page-header">
        <div>
            <h2 class="text-lg font-medium text-gray-900">Сотрудники офиса</h2>
            <p class="text-sm text-gray-500">Список всех сотрудников с доступом к этому офису</p>
        </div>
        <div class="page-header-actions">
            <!-- Excel dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" 
                        class="btn-success">
                    <svg class="-ml-1 mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span class="hidden sm:inline">Excel</span>
                </button>
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg z-50 border border-gray-200">
                    <div class="py-1">
                        <a href="{{ route('office.export.employees', $office) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            📥 Экспорт сотрудников
                        </a>
                        <a href="{{ route('office.export.hardware', $office) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            📥 Экспорт техники
                        </a>
                        <a href="{{ route('office.export.full', $office) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            📥 Полный экспорт
                        </a>
                        <div class="border-t border-gray-200 my-1"></div>
                        <a href="{{ route('template.employees') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            📄 Шаблон сотрудников
                        </a>
                        <a href="{{ route('template.hardware') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            📄 Шаблон техники
                        </a>
                        <div class="border-t border-gray-200 my-1"></div>
                        <label class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer">
                            📤 Импорт сотрудников
                            <form action="{{ route('office.import.employees', $office) }}" method="POST" enctype="multipart/form-data" class="hidden" id="import-employees-form">
                                @csrf
                                <input type="file" name="file" accept=".xlsx,.xls,.csv" onchange="this.form.submit()">
                            </form>
                        </label>
                        <label class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer">
                            📤 Импорт техники
                            <form action="{{ route('office.import.hardware', $office) }}" method="POST" enctype="multipart/form-data" class="hidden" id="import-hardware-form">
                                @csrf
                                <input type="file" name="file" accept=".xlsx,.xls,.csv" onchange="this.form.submit()">
                            </form>
                        </label>
                        <label class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 cursor-pointer">
                            📤 Импорт сотрудников + техника
                            <form action="{{ route('office.import.full', ['office' => $office->slug]) }}" method="POST" enctype="multipart/form-data" class="hidden">
                                @csrf
                                <input type="file" name="file" accept=".xlsx,.xls" onchange="this.form.submit()">
                            </form>
                        </label>
                    </div>
                </div>
            </div>

            <!-- View toggle -->
            <div class="flex rounded-lg shadow-sm">
                <button wire:click="$set('viewMode', 'cards')" 
                        class="relative inline-flex items-center rounded-l-lg px-3 py-2.5 text-sm font-semibold ring-1 ring-inset ring-gray-300 focus:z-10 min-h-[44px]
                               {{ $viewMode === 'cards' ? 'bg-blue-600 text-white' : 'bg-white text-gray-900 hover:bg-gray-50' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                </button>
                <button wire:click="$set('viewMode', 'table')" 
                        class="relative -ml-px inline-flex items-center rounded-r-lg px-3 py-2.5 text-sm font-semibold ring-1 ring-inset ring-gray-300 focus:z-10 min-h-[44px]
                               {{ $viewMode === 'table' ? 'bg-blue-600 text-white' : 'bg-white text-gray-900 hover:bg-gray-50' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-6-4v8m-6-8v8M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Search -->
            <div class="relative w-full sm:w-auto">
                <input type="text" 
                       wire:model.live.debounce.300ms="search" 
                       placeholder="Поиск..." 
                       class="pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full sm:w-56 text-sm min-h-[44px]">
                <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            
            <button wire:click="$set('showCreateEmployeeModal', true)" 
                    class="btn-primary shrink-0">
                <svg class="-ml-1 mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="hidden sm:inline">Добавить сотрудника</span>
                <span class="sm:hidden">Добавить</span>
            </button>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="mb-4 rounded-lg bg-emerald-50 p-4 ring-1 ring-emerald-100">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="mb-4 rounded-lg bg-red-50 p-4 ring-1 ring-red-100">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Cards -->
    @if($viewMode === 'cards')
        <div class="grid grid-cols-1 gap-4 sm:gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($employees as $employee)
                <div class="card hover:shadow-md transition-shadow">
                    <div class="px-4 py-4 sm:px-6 border-b border-gray-200 bg-gray-50/50">
                        <div class="flex justify-between items-start gap-2">
                            <div class="min-w-0">
                                <h3 class="text-base font-medium leading-6 text-gray-900 truncate">{{ $employee->full_name }}</h3>
                                <p class="mt-1 text-sm text-gray-500 truncate">{{ $employee->login }}</p>
                            </div>
                            <button wire:click="showEmployeeDetail({{ $employee->id }})" 
                                    class="text-gray-400 hover:text-blue-600 p-2 rounded-lg hover:bg-white shrink-0 transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="px-4 py-4 sm:p-6">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-3">
                            @if($employee->position)
                                <div>
                                    <dt class="text-xs font-medium text-gray-500">Должность</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->position }}</dd>
                                </div>
                            @endif
                            @if($employee->department)
                                <div>
                                    <dt class="text-xs font-medium text-gray-500">Отдел</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->department }}</dd>
                                </div>
                            @endif
                            @if($employee->room || $employee->building)
                                <div>
                                    <dt class="text-xs font-medium text-gray-500">Расположение</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $employee->building ? 'Корпус ' . $employee->building : '' }} {{ $employee->room ? 'Каб. ' . $employee->room : '' }}</dd>
                                </div>
                            @endif
                            @if($employee->pc_name)<div><dt class="text-xs font-medium text-gray-500">ПК</dt><dd class="text-sm font-mono">{{ $employee->pc_name }}</dd></div>@endif
                            @if($employee->vm_name)<div><dt class="text-xs font-medium text-gray-500">ВМ</dt><dd class="text-sm font-mono">{{ $employee->vm_name }}</dd></div>@endif
                            @if($employee->network_socket)<div><dt class="text-xs font-medium text-gray-500">Розетка</dt><dd class="text-sm">{{ $employee->network_socket }}</dd></div>@endif
                            @if($employee->phone)<div><dt class="text-xs font-medium text-gray-500">Телефон</dt><dd class="text-sm">{{ $employee->phone }}</dd></div>@endif
                        </dl>

                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-2">
                                <h4 class="text-sm font-medium text-gray-900">Техника ({{ $employee->hardware->count() }}):</h4>
                                <div class="flex items-center gap-2">
                                    <button wire:click="openAssignExistingHardwareModal({{ $employee->id }}, '{{ addslashes($employee->full_name) }}')" 
                                            class="text-sm text-emerald-600 hover:text-emerald-800 font-medium">
                                        Привязать
                                    </button>
                                    <span class="text-gray-300">|</span>
                                    <button wire:click="openAddHardwareModal({{ $employee->id }}, '{{ addslashes($employee->full_name) }}')" 
                                            class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                        + Новая
                                    </button>
                                </div>
                            </div>
                            
                            @if($employee->hardware->count() > 0)
                                <ul class="divide-y divide-gray-100">
                                    @foreach($employee->hardware as $item)
                                        <li class="py-2">
                                            <div class="flex justify-between items-start gap-2">
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900">{{ $item->name }}</p>
                                                    <p class="text-xs text-gray-500">{{ $item->type }}</p>
                                                </div>
                                                <div class="flex items-center gap-1 shrink-0">
                                                    <button wire:click="unassignHardware({{ $item->id }})" 
                                                            wire:confirm="Открепить технику от сотрудника?"
                                                            class="text-amber-500 hover:text-amber-700 p-2 rounded hover:bg-amber-50 transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                    <button wire:click="deleteHardware({{ $item->id }})" 
                                                            wire:confirm="Удалить технику навсегда?"
                                                            class="text-rose-500 hover:text-rose-700 p-2 rounded hover:bg-rose-50 transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-sm text-gray-400 italic py-2">Нет привязанной техники</p>
                            @endif
                        </div>

                        @if($employee->hardware->count() > 0)
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">📎 Документы к оборудованию:</h4>
                                @foreach($employee->hardware as $item)
                                    <div class="mb-3 last:mb-0">
                                        <p class="text-xs font-medium text-gray-700 mb-1">{{ $item->name }} ({{ $item->type }}):</p>
                                        @livewire('hardware-files-component', ['hardware' => $item], key('hw-files-' . $item->id))
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Table --}}
    @if($viewMode === 'table')
        <div class="card overflow-hidden">
            <div class="table-wrapper">
                <table id="employees-table" class="min-w-full divide-y divide-gray-200 text-sm table-resizable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="resizable px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">ФИО / Логин</th>
                            <th class="resizable px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Должность</th>
                            <th class="resizable px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Отдел</th>
                            <th class="resizable px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Расположение</th>
                            <th class="resizable px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">ПК / ВМ / Розетка</th>
                            <th class="resizable px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Контакты</th>
                            <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Техника</th>
                            <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($employees as $employee)
                            <tr class="hover:bg-gray-50 cursor-pointer"
                                wire:click="toggleRow({{ $employee->id }})"
                                title="Нажмите, чтобы {{ in_array($employee->id, $expandedRows) ? 'скрыть' : 'показать' }} технику">
                                <td class="px-3 py-3 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="mr-1 inline-block transition-transform duration-200 {{ in_array($employee->id, $expandedRows) ? 'rotate-90' : '' }}">
                                            <svg class="h-3 w-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </span>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $employee->full_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $employee->login }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3">{{ $employee->position ?? '—' }}</td>
                                <td class="px-3 py-3">{{ $employee->department ?? '—' }}</td>
                                <td class="px-3 py-3">
                                    @if($employee->building || $employee->room)
                                        {{ $employee->building ? 'Корп. ' . $employee->building : '' }} {{ $employee->room ? 'Каб. ' . $employee->room : '' }}
                                    @else — @endif
                                </td>
                                <td class="px-3 py-3">
                                    @if($employee->pc_name)<div>{{ $employee->pc_name }}</div>@endif
                                    @if($employee->vm_name)<div>{{ $employee->vm_name }}</div>@endif
                                    @if($employee->network_socket)<div>{{ $employee->network_socket }}</div>@endif
                                    @if(!$employee->pc_name && !$employee->vm_name && !$employee->network_socket) — @endif
                                </td>
                                <td class="px-3 py-3">
                                    <div>{{ $employee->phone ?? '—' }}</div>
                                    <div class="text-xs text-gray-500">{{ $employee->address ?? '' }}</div>
                                </td>
                                <td class="px-3 py-3">
                                    @if($employee->hardware->count() > 0)
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($employee->hardware->take(3) as $item)
                                                <span class="px-1.5 py-0.5 rounded-md bg-blue-100 text-blue-800 text-xs whitespace-nowrap" title="{{ $item->name }}">{{ $item->type }}</span>
                                            @endforeach
                                            @if($employee->hardware->count() > 3) <span class="text-xs text-gray-500">+{{ $employee->hardware->count() - 3 }}</span> @endif
                                        </div>
                                    @else <span class="text-xs text-gray-400">Нет</span> @endif
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap text-right">
                                    <div class="flex justify-end items-center gap-1">
                                        <button wire:click.stop="openAssignExistingHardwareModal({{ $employee->id }}, '{{ addslashes($employee->full_name) }}')" 
                                                class="p-2 text-emerald-600 hover:text-emerald-800 rounded-lg hover:bg-emerald-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors" title="Привязать технику">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                        </button>
                                        <button wire:click.stop="openAddHardwareModal({{ $employee->id }}, '{{ addslashes($employee->full_name) }}')" 
                                                class="p-2 text-blue-600 hover:text-blue-800 rounded-lg hover:bg-blue-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors" title="Добавить новую технику">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        </button>
                                        <button wire:click.stop="showEmployeeDetail({{ $employee->id }})" 
                                                class="p-2 text-gray-500 hover:text-blue-600 rounded-lg hover:bg-gray-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors" title="Детальный просмотр">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            @if(in_array($employee->id, $expandedRows))
                                <tr class="bg-gray-50">
                                    <td colspan="8" class="px-4 py-3">
                                        <div class="text-sm">
                                            <span class="font-medium text-gray-700">Техника сотрудника:</span>
                                            <div class="mt-2 grid grid-cols-1 gap-3">
                                                @foreach($employee->hardware as $item)
                                                    <div class="bg-white p-3 rounded-lg border border-gray-200">
                                                        <div class="flex justify-between items-start gap-2">
                                                            <div>
                                                                <span class="font-medium">{{ $item->name }}</span>
                                                                <span class="text-gray-500 text-xs ml-2">({{ $item->type }})</span>
                                                                <div class="text-xs text-gray-400">S/N: {{ $item->serial_number }} | Инв: {{ $item->inventory_number }}</div>
                                                            </div>
                                                            <div class="flex items-center gap-2 shrink-0">
                                                                <button wire:click.stop="unassignHardware({{ $item->id }})" wire:confirm="Открепить технику?" class="text-amber-600 hover:text-amber-800 text-xs font-medium p-1">Отвязать</button>
                                                                <button wire:click.stop="deleteHardware({{ $item->id }})" wire:confirm="Удалить технику навсегда?" class="text-rose-600 hover:text-rose-800 text-xs font-medium p-1">Удалить</button>
                                                            </div>
                                                        </div>
                                                        <div class="mt-3 pt-3 border-t border-gray-100">
                                                            <p class="text-xs font-medium text-gray-700 mb-2">📎 Документы:</p>
                                                            @livewire('hardware-files-component', ['hardware' => $item], key('hw-files-table-' . $item->id))
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-4 py-3 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-3 text-sm text-gray-500">
                <div>Всего сотрудников: {{ $employees->total() }}</div>
                <select wire:model.live="perPage" class="rounded-lg border-gray-300 text-sm py-2">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>

        <script>
            document.addEventListener('livewire:load', function () {
                const table = document.getElementById('employees-table');
                if (!table) return;
                table.querySelectorAll('th.resizable').forEach(th => {
                    th.addEventListener('mousedown', function(e) {
                        if (e.offsetX > th.offsetWidth - 10) {
                            let startX = e.clientX;
                            let startWidth = th.offsetWidth;
                            function onMouseMove(e) {
                                th.style.width = (startWidth + e.clientX - startX) + 'px';
                            }
                            function onMouseUp() {
                                document.removeEventListener('mousemove', onMouseMove);
                                document.removeEventListener('mouseup', onMouseUp);
                            }
                            document.addEventListener('mousemove', onMouseMove);
                            document.addEventListener('mouseup', onMouseUp);
                        }
                    });
                });
            });
        </script>
        <style>
            #employees-table th.resizable { position: relative; }
            #employees-table th.resizable::after {
                content: '';
                position: absolute;
                top: 0; right: 0;
                width: 10px; height: 100%;
                cursor: col-resize;
            }
            #employees-table td { word-break: break-word; }
        </style>
    @endif

    <div class="mt-6">
        {{ $employees->links() }}
    </div>

    {{-- Create Employee Modal --}}
    @if($showCreateEmployeeModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showCreateEmployeeModal', false)"></div>
            <div class="modal-content max-w-lg mx-4 sm:mx-auto">
                <form wire:submit.prevent="createEmployee" class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Добавить нового сотрудника</h3>
                    <div class="space-y-4 max-h-[60vh] overflow-y-auto pr-1">
                        <div>
                            <label class="form-label">ФИО *</label>
                            <input type="text" wire:model="newEmployee.full_name" class="form-input">
                            @error('newEmployee.full_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Логин сотрудника *</label>
                            <input type="text" wire:model="newEmployee.login" class="form-input">
                            @error('newEmployee.login') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Должность</label>
                            <input type="text" wire:model="newEmployee.position" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Отдел</label>
                            <input type="text" wire:model="newEmployee.department" placeholder="Например: ИТ-отдел" class="form-input">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Корпус</label>
                                <input type="text" wire:model="newEmployee.building" class="form-input">
                            </div>
                            <div>
                                <label class="form-label">Кабинет</label>
                                <input type="text" wire:model="newEmployee.room" class="form-input">
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Телефон</label>
                            <input type="text" wire:model="newEmployee.phone" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Адрес</label>
                            <input type="text" wire:model="newEmployee.address" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Имя ПК</label>
                            <input type="text" wire:model="newEmployee.pc_name" placeholder="Например: PC-01-001" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Имя ВМ</label>
                            <input type="text" wire:model="newEmployee.vm_name" placeholder="Например: VM-SRV-01" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Сетевая розетка</label>
                            <input type="text" wire:model="newEmployee.network_socket" placeholder="Например: A-12" class="form-input">
                        </div>
                    </div>
                    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showCreateEmployeeModal', false)" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button type="submit" class="btn-primary w-full sm:w-auto">Создать</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Add Hardware Modal --}}
    @if($showAddHardwareModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showAddHardwareModal', false)"></div>
            <div class="modal-content max-w-lg mx-4 sm:mx-auto">
                <form wire:submit.prevent="assignHardware" class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Добавить новую технику для {{ $selectedEmployeeName }}</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">Тип техники *</label>
                            <select wire:model="newHardware.type" class="form-input">
                                <option value="">Выберите тип</option>
                                @foreach($hardwareTypes as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('newHardware.type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Наименование *</label>
                            <input type="text" wire:model="newHardware.name" class="form-input">
                            @error('newHardware.name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Серийный номер *</label>
                            <input type="text" wire:model="newHardware.serial_number" class="form-input">
                            @error('newHardware.serial_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Инвентарный номер *</label>
                            <input type="text" wire:model="newHardware.inventory_number" class="form-input">
                            @error('newHardware.inventory_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Описание</label>
                            <textarea wire:model="newHardware.description" rows="2" class="form-input"></textarea>
                        </div>
                    </div>
                    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showAddHardwareModal', false)" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button type="submit" class="btn-primary w-full sm:w-auto">Добавить</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Assign Existing Hardware Modal --}}
    @if($showAssignExistingHardwareModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showAssignExistingHardwareModal', false)"></div>
            <div class="modal-content max-w-xl mx-4 sm:mx-auto">
                <form wire:submit.prevent="assignExistingHardware" class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Привязать существующую технику к {{ $selectedEmployeeName }}</h3>
                    <div class="mb-4">
                        <div class="relative">
                            <input type="text" wire:model.live.debounce.300ms="hardwareSearch" placeholder="Поиск по названию, типу, серийному номеру..." class="pl-10 pr-10 py-2.5 w-full border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            @if($hardwareSearch)
                                <button type="button" wire:click="$set('hardwareSearch', '')" class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            @endif
                        </div>
                        @if($hardwareSearch)
                            <p class="mt-1 text-xs text-gray-500">Найдено: {{ count($availableHardware) }} шт.</p>
                        @endif
                    </div>
                    @if(count($availableHardware) > 0)
                        <div class="space-y-3">
                            <label class="form-label">Выберите технику</label>
                            <div class="max-h-60 sm:max-h-80 overflow-y-auto border border-gray-200 rounded-lg">
                                @foreach($availableHardware as $hw)
                                    <label class="flex items-start p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0 transition-colors">
                                        <input type="radio" wire:model="selectedHardwareId" value="{{ $hw->id }}" class="mt-1 text-blue-600 focus:ring-blue-500">
                                        <div class="ml-3 flex-1 min-w-0">
                                            <div class="flex justify-between items-start gap-2">
                                                <p class="text-sm font-medium text-gray-900 truncate">{{ $hw->name }}</p>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 shrink-0">{{ $hw->type }}</span>
                                            </div>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <span class="inline-flex items-center"><svg class="h-3 w-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>S/N: {{ $hw->serial_number }}</span>
                                                <span class="inline-flex items-center ml-3"><svg class="h-3 w-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>Инв: {{ $hw->inventory_number }}</span>
                                            </p>
                                            @if($hw->description)
                                                <p class="text-xs text-gray-400 mt-1">{{ $hw->description }}</p>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            @error('selectedHardwareId') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2M9 13v2m6-2v2M5 7h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z"/></svg>
                            <p class="mt-2 text-sm text-gray-500">{{ $hardwareSearch ? 'Ничего не найдено' : 'Нет свободной техники' }}</p>
                        </div>
                    @endif
                    @if(count($availableHardware) > 0 && !$hardwareSearch)
                        <div class="mt-3 flex flex-wrap gap-1">
                            <span class="text-xs text-gray-500 mr-2">Фильтр по типу:</span>
                            @php $types = $availableHardware->pluck('type')->unique()->sort()->values(); @endphp
                            @foreach($types as $type)
                                <button type="button" wire:click="$set('hardwareSearch', '{{ $type }}')" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 hover:bg-gray-200 transition-colors">{{ $type }}</button>
                            @endforeach
                        </div>
                    @endif
                    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showAssignExistingHardwareModal', false)" class="btn-secondary w-full sm:w-auto">{{ count($availableHardware) > 0 ? 'Отмена' : 'Закрыть' }}</button>
                        @if(count($availableHardware) > 0)
                            <button type="submit" class="btn-success w-full sm:w-auto">Привязать</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Edit Employee Modal --}}
    @if($showEditEmployeeModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showEditEmployeeModal', false)"></div>
            <div class="modal-content max-w-lg mx-4 sm:mx-auto">
                <form wire:submit.prevent="updateEmployee" class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Редактировать сотрудника</h3>
                    <div class="space-y-4 max-h-[60vh] overflow-y-auto pr-1">
                        <div>
                            <label class="form-label">ФИО *</label>
                            <input type="text" wire:model="editEmployee.full_name" class="form-input">
                            @error('editEmployee.full_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Логин сотрудника *</label>
                            <input type="text" wire:model="editEmployee.login" class="form-input">
                            @error('editEmployee.login') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Должность</label>
                            <input type="text" wire:model="editEmployee.position" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Отдел</label>
                            <input type="text" wire:model="editEmployee.department" class="form-input">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Корпус</label>
                                <input type="text" wire:model="editEmployee.building" class="form-input">
                            </div>
                            <div>
                                <label class="form-label">Кабинет</label>
                                <input type="text" wire:model="editEmployee.room" class="form-input">
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Телефон</label>
                            <input type="text" wire:model="editEmployee.phone" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Адрес</label>
                            <input type="text" wire:model="editEmployee.address" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Имя ПК</label>
                            <input type="text" wire:model="editEmployee.pc_name" placeholder="Например: PC-01-001" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Имя ВМ</label>
                            <input type="text" wire:model="editEmployee.vm_name" placeholder="Например: VM-SRV-01" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Сетевая розетка</label>
                            <input type="text" wire:model="editEmployee.network_socket" placeholder="Например: A-12" class="form-input">
                        </div>
                    </div>
                    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showEditEmployeeModal', false)" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button type="submit" class="btn-primary w-full sm:w-auto">Сохранить</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Employee Detail Modal --}}
    @if($showEmployeeDetailModal && $detailEmployee)
        <div class="fixed inset-0 z-30 overflow-y-auto">
            <div class="fixed inset-0 bg-gray-500/75 transition-opacity" wire:click="$set('showEmployeeDetailModal', false)"></div>
            <div class="relative flex items-start justify-center min-h-screen p-2 sm:p-6">
                <div class="relative bg-white rounded-lg shadow-xl w-full max-w-7xl my-4 sm:my-8 max-h-[92vh] overflow-y-auto">
                    <div class="sticky top-0 bg-white z-10 px-4 sm:px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <h2 class="text-lg sm:text-xl font-semibold text-gray-900 truncate">{{ $detailEmployee->full_name }} <span class="ml-2 text-sm font-normal text-gray-500">({{ $detailEmployee->login }})</span></h2>
                        <div class="flex items-center gap-2 shrink-0">
                            <button wire:click="editFromDetail" class="btn-primary text-xs">✏️ Редактировать</button>
                            <button wire:click="$set('showEmployeeDetailModal', false)" class="text-gray-400 hover:text-gray-600 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                        <div class="md:col-span-1 space-y-4">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h3 class="font-medium text-gray-900 mb-3">Основная информация</h3>
                                <dl class="space-y-2">
                                    <div><dt class="text-xs font-medium text-gray-500">ФИО</dt><dd class="text-sm text-gray-900">{{ $detailEmployee->full_name }}</dd></div>
                                    <div><dt class="text-xs font-medium text-gray-500">Логин</dt><dd class="text-sm text-gray-900">{{ $detailEmployee->login }}</dd></div>
                                    @if($detailEmployee->position)<div><dt class="text-xs font-medium text-gray-500">Должность</dt><dd class="text-sm">{{ $detailEmployee->position }}</dd></div>@endif
                                    @if($detailEmployee->department)<div><dt class="text-xs font-medium text-gray-500">Отдел</dt><dd class="text-sm">{{ $detailEmployee->department }}</dd></div>@endif
                                    @if($detailEmployee->phone)<div><dt class="text-xs font-medium text-gray-500">Телефон</dt><dd class="text-sm">{{ $detailEmployee->phone }}</dd></div>@endif
                                    @if($detailEmployee->address)<div><dt class="text-xs font-medium text-gray-500">Адрес</dt><dd class="text-sm">{{ $detailEmployee->address }}</dd></div>@endif
                                </dl>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h3 class="font-medium text-gray-900 mb-3">Расположение</h3>
                                <dl class="space-y-2">
                                    @if($detailEmployee->building)<div><dt class="text-xs font-medium text-gray-500">Корпус</dt><dd class="text-sm">{{ $detailEmployee->building }}</dd></div>@endif
                                    @if($detailEmployee->room)<div><dt class="text-xs font-medium text-gray-500">Кабинет</dt><dd class="text-sm">{{ $detailEmployee->room }}</dd></div>@endif
                                </dl>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h3 class="font-medium text-gray-900 mb-3">Компьютерная информация</h3>
                                <dl class="space-y-2">
                                    @if($detailEmployee->pc_name)<div><dt class="text-xs font-medium text-gray-500">Имя ПК</dt><dd class="text-sm font-mono">{{ $detailEmployee->pc_name }}</dd></div>@endif
                                    @if($detailEmployee->vm_name)<div><dt class="text-xs font-medium text-gray-500">Имя ВМ</dt><dd class="text-sm font-mono">{{ $detailEmployee->vm_name }}</dd></div>@endif
                                    @if($detailEmployee->network_socket)<div><dt class="text-xs font-medium text-gray-500">Сетевая розетка</dt><dd class="text-sm">{{ $detailEmployee->network_socket }}</dd></div>@endif
                                </dl>
                            </div>
                        </div>
                        <div class="md:col-span-2 space-y-4">
                            <div class="bg-white rounded-lg border border-gray-200 p-4">
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                                    <h3 class="font-medium text-gray-900">Техника ({{ $detailEmployee->hardware->count() }})</h3>
                                    <div class="flex items-center gap-3">
                                        <button wire:click="openAssignExistingHardwareModal({{ $detailEmployee->id }}, '{{ addslashes($detailEmployee->full_name) }}')" class="text-sm text-emerald-600 hover:text-emerald-800 font-medium">Привязать</button>
                                        <button wire:click="openAddHardwareModal({{ $detailEmployee->id }}, '{{ addslashes($detailEmployee->full_name) }}')" class="text-sm text-blue-600 hover:text-blue-800 font-medium">+ Новая</button>
                                    </div>
                                </div>
                                @if($detailEmployee->hardware->count() > 0)
                                    <div class="space-y-4">
                                        @foreach($detailEmployee->hardware as $item)
                                            <div class="border border-gray-200 rounded-lg p-4">
                                                <div class="flex flex-col sm:flex-row justify-between items-start gap-3">
                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <span class="font-medium">{{ $item->name }}</span>
                                                            <span class="px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-800">{{ $item->type }}</span>
                                                            <span class="px-2 py-0.5 text-xs rounded-full {{ $item->status_badge_class }}">{{ $item->status_label }}</span>
                                                        </div>
                                                        <div class="text-sm text-gray-500 mt-1">S/N: {{ $item->serial_number }} | Инв: {{ $item->inventory_number }}</div>
                                                        @if($item->description)<p class="text-sm text-gray-600 mt-1">{{ $item->description }}</p>@endif
                                                    </div>
                                                    <div class="flex items-center gap-2 shrink-0">
                                                        <button wire:click="unassignHardware({{ $item->id }})" wire:confirm="Открепить технику?" class="text-xs text-amber-600 hover:text-amber-800 font-medium p-1">Открепить</button>
                                                        <button wire:click="deleteHardware({{ $item->id }})" wire:confirm="Удалить технику навсегда?" class="text-xs text-rose-600 hover:text-rose-800 font-medium p-1">Удалить</button>
                                                    </div>
                                                </div>
                                                <div class="mt-3 pt-3 border-t border-gray-100">
                                                    <p class="text-sm font-medium text-gray-700 mb-2">📎 Документы:</p>
                                                    @livewire('hardware-files-component', ['hardware' => $item], key('hw-files-detail-' . $item->id))
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-sm text-gray-400 italic">Нет привязанной техники</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
