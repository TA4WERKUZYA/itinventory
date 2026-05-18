<div>
    <div class="page-header">
        <div>
            <h2 class="text-lg font-medium text-gray-900">Принтеры офиса</h2>
            <p class="text-sm text-gray-500">{{ $office->name }}</p>
        </div>
        <div class="page-header-actions">
            <div class="relative w-full sm:w-auto">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск..." 
                       class="pl-4 pr-4 py-2.5 border border-gray-300 rounded-lg w-full sm:w-auto text-sm min-h-[44px] focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <select wire:model.live="filterStatus" class="border-gray-300 rounded-lg text-sm py-2.5 min-h-[44px]">
                <option value="">Все статусы</option>
                <option value="active">Активные</option>
                <option value="repair">В ремонте</option>
                <option value="decommissioned">Списанные</option>
            </select>
            
            <select wire:model.live="filterModel" class="border-gray-300 rounded-lg text-sm py-2.5 min-h-[44px]">
                <option value="">Все модели</option>
                @foreach($printerModels as $model)
                    <option value="{{ $model->id }}">{{ $model->full_name }}</option>
                @endforeach
            </select>
            
            <button wire:click="$set('showCreateModal', true)" class="btn-primary shrink-0">
                <svg class="-ml-1 mr-1.5 h-4 w-4 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="hidden sm:inline">+ Добавить принтер</span>
                <span class="sm:hidden">Добавить</span>
            </button>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="mb-4 rounded-lg bg-emerald-50 p-4 ring-1 ring-emerald-100">
            <p class="text-sm text-emerald-800">{{ session('success') }}</p>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="mb-4 rounded-lg bg-red-50 p-4 ring-1 ring-red-100">
            <p class="text-sm text-red-800">{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4">
        @foreach($printers as $printer)
            <div class="card hover:shadow-md transition-shadow p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-3">
                            <h3 class="text-base sm:text-lg font-medium text-gray-900 truncate">
                                {{ $printer->model->full_name }}
                            </h3>
                            <span class="px-2 py-1 text-xs rounded-full {{ $printer->status_badge_class }} shrink-0">
                                {{ $printer->status_label }}
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                            <div>
                                <span class="text-xs text-gray-500">Серийный номер</span>
                                <p class="text-sm font-mono">{{ $printer->serial_number }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">Инв. номер</span>
                                <p class="text-sm font-mono">{{ $printer->inventory_number }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">Расположение</span>
                                <p class="text-sm">{{ $printer->location ?: '—' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">IP адрес / Сетевое имя</span>
                                <p class="text-sm">{{ $printer->ip_address ?: $printer->network_name ?: '—' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">Закреплен за</span>
                                <p class="text-sm">{{ $printer->user?->name ?: '—' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">Договор обслуживания</span>
                                <p class="text-sm">{{ $printer->service_contract ?: '—' }}</p>
                            </div>
                        </div>

                        <!-- Compatible cartridges -->
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <span class="text-xs text-gray-500">Совместимые картриджи:</span>
                            <div class="mt-1 flex flex-wrap gap-1">
                                @foreach($printer->model->compatibleCartridges as $cartridgeModel)
                                    @php
                                        $stock = $cartridgeModel->cartridges
                                            ->where('office_id', $office->id)
                                            ->first();
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs
                                        {{ $stock && $stock->quantity > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $cartridgeModel->full_name }}
                                        @if($stock)
                                            ({{ $stock->quantity }} шт.)
                                        @endif
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-1 sm:ml-4 shrink-0">
                        <button wire:click="edit({{ $printer->id }})" 
                                class="p-2 text-gray-500 hover:text-blue-600 rounded-lg hover:bg-blue-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <button wire:click="delete({{ $printer->id }})" wire:confirm="Удалить принтер?" 
                                class="p-2 text-gray-500 hover:text-rose-600 rounded-lg hover:bg-rose-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $printers->links() }}
    </div>

    <!-- Create/Edit Modal -->
    @if($showCreateModal || $showEditModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showCreateModal', false); $set('showEditModal', false)"></div>
            <div class="modal-content max-w-2xl mx-4 sm:mx-auto">
                <form wire:submit.prevent="{{ $showEditModal ? 'update' : 'create' }}" class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ $showEditModal ? 'Редактировать принтер' : 'Добавить принтер' }}
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-[60vh] overflow-y-auto pr-1">
                        <div class="col-span-1 sm:col-span-2">
                            <label class="form-label">Модель *</label>
                            <select wire:model="form.printer_model_id" class="form-input">
                                <option value="">Выберите модель</option>
                                @foreach($printerModels as $model)
                                    <option value="{{ $model->id }}">{{ $model->full_name }} ({{ $model->type_label }})</option>
                                @endforeach
                            </select>
                            @error('form.printer_model_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label class="form-label">Серийный номер *</label>
                            <input type="text" wire:model="form.serial_number" class="form-input">
                            @error('form.serial_number') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label class="form-label">Инв. номер *</label>
                            <input type="text" wire:model="form.inventory_number" class="form-input">
                            @error('form.inventory_number') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label class="form-label">Расположение</label>
                            <input type="text" wire:model="form.location" placeholder="Каб. 305" class="form-input">
                        </div>
                        
                        <div>
                            <label class="form-label">IP адрес</label>
                            <input type="text" wire:model="form.ip_address" placeholder="192.168.1.100" class="form-input">
                        </div>
                        
                        <div>
                            <label class="form-label">Сетевое имя</label>
                            <input type="text" wire:model="form.network_name" placeholder="PRINTER-01" class="form-input">
                        </div>
                        
                        <div>
                            <label class="form-label">Договор обслуживания</label>
                            <input type="text" wire:model="form.service_contract" class="form-input">
                        </div>
                        
                        <div>
                            <label class="form-label">Дата покупки</label>
                            <input type="date" wire:model="form.purchase_date" class="form-input">
                        </div>
                        
                        <div class="col-span-1 sm:col-span-2">
                            <label class="form-label">Закрепить за</label>
                            <select wire:model="form.employee_id" class="form-input">
                                <option value="">Не закреплён</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->full_name }} ({{ $employee->login }})</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-span-1 sm:col-span-2">
                            <label class="form-label">Примечания</label>
                            <textarea wire:model="form.notes" rows="2" class="form-input"></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showCreateModal', false); $set('showEditModal', false)" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button type="submit" class="btn-primary w-full sm:w-auto">{{ $showEditModal ? 'Сохранить' : 'Добавить' }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
