<div>
    <div class="page-header">
        <div>
            <h2 class="text-lg font-medium text-gray-900">Техника офиса</h2>
            <p class="text-sm text-gray-500">Управление всей техникой в офисе</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('pdf.hardware-report', $office) }}" target="_blank" class="btn-secondary shrink-0" title="PDF отчет">
                <svg class="-ml-1 mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 001.913-.247m7.5 0v-.955c0-.338-.268-.612-.598-.737C13.453 5.878 12.179 5.5 10.5 5.5s-2.953.378-3.849.988c-.33.125-.598.4-.598.737v.955M6.375 9.75h11.25"/>
                </svg>
                <span class="hidden sm:inline">PDF</span>
            </a>
            <div class="relative w-full sm:w-auto">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск техники..."
                       class="pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64 text-sm min-h-[44px]">
                <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <button wire:click="$set('showCreateModal', true)" class="btn-primary shrink-0">
                <svg class="-ml-1 mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="hidden sm:inline">Добавить технику</span>
                <span class="sm:hidden">Добавить</span>
            </button>
        </div>
    </div>

    <!-- Statistics -->
    <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        <div class="stat-card">
            <div class="text-xs sm:text-sm text-gray-500">Всего</div>
            <div class="text-xl sm:text-2xl font-semibold text-gray-900">{{ $statistics['total'] }}</div>
        </div>
        <div class="bg-emerald-50 rounded-lg border border-emerald-200 p-3 sm:p-4">
            <div class="text-xs sm:text-sm text-emerald-600">Назначено</div>
            <div class="text-xl sm:text-2xl font-semibold text-emerald-700">{{ $statistics['assigned'] }}</div>
        </div>
        <div class="bg-blue-50 rounded-lg border border-blue-200 p-3 sm:p-4">
            <div class="text-xs sm:text-sm text-blue-600">Свободно</div>
            <div class="text-xl sm:text-2xl font-semibold text-blue-700">{{ $statistics['available'] }}</div>
        </div>
        <div class="bg-amber-50 rounded-lg border border-amber-200 p-3 sm:p-4">
            <div class="text-xs sm:text-sm text-amber-600">В ремонте</div>
            <div class="text-xl sm:text-2xl font-semibold text-amber-700">{{ $statistics['repair'] }}</div>
        </div>
        <div class="bg-gray-100 rounded-lg border border-gray-200 p-3 sm:p-4 col-span-2 sm:col-span-1">
            <div class="text-xs sm:text-sm text-gray-500">Списано</div>
            <div class="text-xl sm:text-2xl font-semibold text-gray-700">{{ $statistics['decommissioned'] }}</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="mt-4 filter-bar">
        <select wire:model.live="filter" class="rounded-lg border-gray-300 text-sm py-2.5 min-h-[44px]">
            <option value="all">Все</option>
            <option value="assigned">Назначенные</option>
            <option value="available">Свободные</option>
            <option value="repair">В ремонте</option>
            <option value="decommissioned">Списанные</option>
        </select>
        <select wire:model.live="type" class="rounded-lg border-gray-300 text-sm py-2.5 min-h-[44px]">
            <option value="">Все типы</option>
            @foreach($allTypes as $t)
                <option value="{{ $t }}">{{ $t }}</option>
            @endforeach
        </select>
    </div>

    @if(session()->has('success'))
        <div class="mb-4 mt-4 rounded-lg bg-emerald-50 p-4 ring-1 ring-emerald-100">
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
        <div class="mb-4 mt-4 rounded-lg bg-red-50 p-4 ring-1 ring-red-100">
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

    <!-- Bulk Operations Bar -->
    @if(count($selectedItems) > 0)
        <div class="mt-4 rounded-lg bg-blue-50 border border-blue-200 p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-sm font-medium text-blue-800">Выбрано: {{ count($selectedItems) }}</span>
                <button wire:click="selectAll" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    {{ count($selectedItems) === $hardware->total() ? 'Снять выделение' : 'Выбрать все на странице' }}
                </button>
            </div>
            <div class="flex items-center gap-2">
                <select wire:model="bulkAction" class="rounded-lg border-gray-300 text-sm py-2 text-sm min-h-[36px]">
                    <option value="">Действие...</option>
                    <option value="delete">Удалить (только свободные)</option>
                    <option value="status_available">Статус: Свободна</option>
                    <option value="status_active">Статус: Активна</option>
                    <option value="status_repair">Статус: В ремонте</option>
                    <option value="status_decommissioned">Статус: Списана</option>
                    <option value="assign">Назначить сотруднику</option>
                </select>
                @if($bulkAction === 'assign')
                    <select wire:model="bulkAssignEmployeeId" class="rounded-lg border-gray-300 text-sm py-2 min-h-[36px]">
                        <option value="">Выберите сотрудника</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                        @endforeach
                    </select>
                @endif
                <button wire:click="executeBulkAction" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                    Применить
                </button>
            </div>
        </div>
    @endif

    <!-- Hardware Table -->
    <div class="card mt-6 overflow-hidden">
        <div class="table-wrapper">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 w-10">
                            <input type="checkbox" wire:click="toggleSelectAll" wire:model="selectAllPage"
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th wire:click="sortBy('type')" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 whitespace-nowrap">
                            Тип @if($sortField==='type') {{ $sortDirection==='asc' ? '↑' : '↓' }} @endif
                        </th>
                        <th wire:click="sortBy('name')" class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 whitespace-nowrap">
                            Наименование @if($sortField==='name') {{ $sortDirection==='asc' ? '↑' : '↓' }} @endif
                        </th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Серийный номер</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Инв. номер</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Статус</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Сотрудник</th>
                        <th class="relative px-3 py-3"><span class="sr-only">Действия</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($hardware as $item)
                        <tr class="hover:bg-gray-50 {{ in_array((string)$item->id, $selectedItems) ? 'bg-blue-50' : '' }}">
                            <td class="px-3 py-3">
                                <input type="checkbox" wire:model.live="selectedItems" value="{{ $item->id }}"
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">{{ $item->type }}</span>
                            </td>
                            <td class="px-3 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $item->name }}</div>
                                @if($item->description)
                                    <div class="text-xs text-gray-500">{{ Str::limit($item->description, 30) }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-500">{{ $item->serial_number }}</td>
                            <td class="px-3 py-3 whitespace-nowrap text-sm text-gray-500">{{ $item->inventory_number }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $item->status_badge_class }}">
                                        {{ $item->status_label }}
                                    </span>
                                    <div class="relative" x-data="{ open: false }">
                                        <button @click="open = !open" class="text-gray-400 hover:text-gray-600 p-1 rounded hover:bg-gray-100 min-h-[36px] min-w-[36px] flex items-center justify-center">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </button>
                                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10 border border-gray-200">
                                            <div class="py-1">
                                                <button @click="$wire.updateStatus({{ $item->id }}, 'active'); open = false" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">Активна</button>
                                                <button @click="$wire.updateStatus({{ $item->id }}, 'available'); open = false" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">Свободна</button>
                                                <button @click="$wire.updateStatus({{ $item->id }}, 'repair'); open = false" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">В ремонте</button>
                                                <button @click="$wire.updateStatus({{ $item->id }}, 'decommissioned'); open = false" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left">Списана</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap">
                                @if($item->employee)
                                    <div class="text-sm text-gray-900">{{ $item->employee->full_name }}</div>
                                @else
                                    <span class="text-sm text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('hardware.qr.show', ['office' => $office, 'hardware' => $item]) }}" target="_blank"
                                       class="text-gray-400 hover:text-gray-600 p-2 rounded hover:bg-gray-100 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors" title="QR код">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM8 9h2v2H8V9zM20 5h-2v2h2V5zM8 5h2v2H8V5zM20 13h-2v2h2v-2zM8 17h2v2H8v-2zM20 9h-2v2h2V9z"/>
                                        </svg>
                                    </a>
                                    @if(!$item->isAssigned())
                                        <button wire:click="openAssignModal({{ $item->id }})" class="text-emerald-600 hover:text-emerald-800 p-2 rounded hover:bg-emerald-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors" title="Назначить сотруднику">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                            </svg>
                                        </button>
                                    @else
                                        <button wire:click="openUnassignConfirm({{ $item->id }})" class="text-amber-600 hover:text-amber-800 p-2 rounded hover:bg-amber-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors" title="Открепить">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    @endif
                                    <button wire:click="showHistory({{ $item->id }})" class="text-blue-600 hover:text-blue-800 p-2 rounded hover:bg-blue-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors" title="История">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </button>
                                    @if(!$item->isAssigned())
                                        <button wire:click="deleteHardware({{ $item->id }})" wire:confirm="Удалить технику?" class="text-rose-600 hover:text-rose-800 p-2 rounded hover:bg-rose-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors" title="Удалить">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 flex flex-col sm:flex-row justify-between items-center gap-3">
        <div class="text-sm text-gray-500">Всего записей: {{ $hardware->total() }}</div>
        <select wire:model.live="perPage" class="rounded-lg border-gray-300 text-sm py-2.5">
            <option value="10">10 на странице</option>
            <option value="20">20 на странице</option>
            <option value="50">50 на странице</option>
            <option value="100">100 на странице</option>
        </select>
    </div>

    <div class="mt-4">
        {{ $hardware->links() }}
    </div>

    <!-- Create Hardware Modal -->
    @if($showCreateModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showCreateModal', false)"></div>
            <div class="modal-content max-w-lg mx-4 sm:mx-auto">
                <form wire:submit.prevent="createHardware" class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Добавить новую технику</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">Тип техники *</label>
                            <select wire:model="newHardware.type" class="form-input">
                                <option value="">Выберите тип</option>
                                @foreach($allTypes as $type)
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
                        <button type="button" wire:click="$set('showCreateModal', false)" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button type="submit" class="btn-primary w-full sm:w-auto">Добавить</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Assign Modal -->
    @if($showAssignModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showAssignModal', false)"></div>
            <div class="modal-content max-w-md mx-4 sm:mx-auto">
                <form wire:submit.prevent="assignToEmployee" class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Назначить технику сотруднику</h3>
                    <p class="text-sm text-gray-500 mb-4">{{ $selectedHardware?->name }} ({{ $selectedHardware?->type }})</p>
                    <div>
                        <label class="form-label mb-2">Выберите сотрудника</label>
                        <select wire:model="assignToEmployeeId" class="form-input">
                            <option value="">Выберите сотрудника</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->full_name }} ({{ $employee->login }})</option>
                            @endforeach
                        </select>
                        @error('assignToEmployeeId') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showAssignModal', false)" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button type="submit" class="btn-primary w-full sm:w-auto">Назначить</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Unassign Confirm -->
    @if($selectedHardwareId && $selectedHardware && !$showAssignModal && !$showHistoryModal && !$showCreateModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('selectedHardwareId', null)"></div>
            <div class="modal-content max-w-md mx-4 sm:mx-auto">
                <div class="p-4 sm:p-6">
                    <div class="flex items-start gap-3">
                        <div class="shrink-0 flex items-center justify-center h-10 w-10 rounded-full bg-amber-100">
                            <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-medium text-gray-900">Открепить технику</h3>
                            <p class="mt-2 text-sm text-gray-500">
                                Вы уверены, что хотите открепить "{{ $selectedHardware->name }}" от сотрудника {{ $selectedHardware->employee?->full_name }}?
                            </p>
                            <div class="mt-3">
                                <label class="form-label">Примечание</label>
                                <textarea wire:model="unassignNotes" rows="2" class="form-input" placeholder="Причина открепления"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button wire:click="$set('selectedHardwareId', null)" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button wire:click="unassignHardware" class="btn-primary w-full sm:w-auto bg-amber-600 hover:bg-amber-700 focus:bg-amber-700 active:bg-amber-800 focus:ring-amber-500">Открепить</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- History Modal -->
    @if($showHistoryModal && $selectedHardware)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showHistoryModal', false)"></div>
            <div class="modal-content max-w-2xl mx-4 sm:mx-auto">
                <div class="p-4 sm:p-6">
                    <div class="flex justify-between items-start gap-3 mb-4">
                        <h3 class="text-lg font-medium text-gray-900">История: {{ $selectedHardware->name }}</h3>
                        <button wire:click="$set('showHistoryModal', false)" class="text-gray-400 hover:text-gray-600 p-2 rounded-lg hover:bg-gray-100 transition-colors shrink-0">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <div class="text-sm mb-4 space-y-1">
                        <div><span class="text-gray-500">Тип:</span> {{ $selectedHardware->type }}</div>
                        <div><span class="text-gray-500">S/N:</span> {{ $selectedHardware->serial_number }}</div>
                        <div><span class="text-gray-500">Инв. №:</span> {{ $selectedHardware->inventory_number }}</div>
                    </div>
                    <div class="border-t border-gray-200 pt-4">
                        <h4 class="font-medium text-gray-900 mb-3">История назначений</h4>
                        @if($selectedHardware->assignments->count() > 0)
                            <div class="space-y-3 max-h-60 sm:max-h-96 overflow-y-auto">
                                @foreach($selectedHardware->assignments as $assignment)
                                    <div class="border-l-2 {{ $assignment->isActive() ? 'border-emerald-500' : 'border-gray-300' }} pl-4 py-2">
                                        <div class="flex justify-between items-start gap-2">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $assignment->employee->full_name ?? 'Неизвестный' }}</p>
                                                <p class="text-xs text-gray-500">
                                                    Назначил: {{ $assignment->assignedBy?->name ?? 'Система' }}<br>
                                                    {{ $assignment->assigned_at->format('d.m.Y H:i') }}
                                                </p>
                                            </div>
                                            <span class="text-xs text-gray-400 shrink-0">{{ $assignment->duration }}</span>
                                        </div>
                                        @if(!$assignment->isActive())
                                            <div class="mt-2 text-xs text-gray-500">
                                                <p>Открепил: {{ $assignment->returnedBy?->name ?? 'Система' }}</p>
                                                <p>{{ $assignment->returned_at?->format('d.m.Y H:i') }}</p>
                                                @if($assignment->notes)
                                                    <p class="mt-1 italic">"{{ $assignment->notes }}"</p>
                                                @endif
                                            </div>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800 mt-2">
                                                Активно
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-gray-400 italic">История назначений отсутствует</p>
                        @endif
                    </div>
                    <div class="mt-6 flex justify-end pt-4 border-t border-gray-100">
                        <button wire:click="$set('showHistoryModal', false)" class="btn-secondary w-full sm:w-auto">Закрыть</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
