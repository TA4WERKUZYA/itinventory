<div>
    <div class="page-header">
        <div>
            <h2 class="text-lg font-medium text-gray-900">Картриджи офиса</h2>
            <p class="text-sm text-gray-500">{{ $office->name }}</p>
        </div>
        <div class="page-header-actions">
            <div class="relative w-full sm:w-auto">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск..." 
                       class="pl-4 pr-4 py-2.5 border border-gray-300 rounded-lg w-full sm:w-auto text-sm min-h-[44px] focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <select wire:model.live="filterColor" class="border-gray-300 rounded-lg text-sm py-2.5 min-h-[44px]">
                <option value="">Все цвета</option>
                @foreach($colors as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            
            <button wire:click="$set('showCreateModal', true)" class="btn-primary shrink-0">
                <svg class="-ml-1 mr-1.5 h-4 w-4 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="hidden sm:inline">+ Добавить картридж</span>
                <span class="sm:hidden">Добавить</span>
            </button>
        </div>
    </div>

    <!-- Statistics -->
    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="stat-card">
            <div class="text-xs sm:text-sm text-gray-500">Всего на складе</div>
            <div class="text-xl sm:text-2xl font-semibold text-gray-900">{{ $statistics['total'] }}</div>
        </div>
        <div class="bg-amber-50 rounded-lg border border-amber-200 p-3 sm:p-4">
            <div class="text-xs sm:text-sm text-amber-600">Заканчивается</div>
            <div class="text-xl sm:text-2xl font-semibold text-amber-700">{{ $statistics['low_stock'] }}</div>
        </div>
        <div class="bg-rose-50 rounded-lg border border-rose-200 p-3 sm:p-4">
            <div class="text-xs sm:text-sm text-rose-600">Нет в наличии</div>
            <div class="text-xl sm:text-2xl font-semibold text-rose-700">{{ $statistics['out_of_stock'] }}</div>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="mb-4 mt-4 rounded-lg bg-emerald-50 p-4 ring-1 ring-emerald-100">
            <p class="text-sm text-emerald-800">{{ session('success') }}</p>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="mb-4 mt-4 rounded-lg bg-red-50 p-4 ring-1 ring-red-100">
            <p class="text-sm text-red-800">{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 mt-6">
        @foreach($cartridges as $cartridge)
            <div class="card hover:shadow-md transition-shadow p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-3">
                            <h3 class="text-base sm:text-lg font-medium text-gray-900 truncate">
                                {{ $cartridge->model->full_name }}
                            </h3>
                            <span class="px-2 py-1 text-xs rounded-full {{ $cartridge->model->color_badge_class }} shrink-0">
                                {{ $cartridge->model->color_label }}
                            </span>
                            <span class="px-2 py-1 text-xs rounded-full {{ $cartridge->stock_badge_class }} shrink-0">
                                {{ $cartridge->stock_status_label }}
                            </span>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                            <div>
                                <span class="text-xs text-gray-500">Количество</span>
                                <p class="text-xl sm:text-2xl font-semibold">{{ $cartridge->quantity }} шт.</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">Мин. запас</span>
                                <p class="text-sm">{{ $cartridge->minimum_stock }} шт.</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">Расположение</span>
                                <p class="text-sm">{{ $cartridge->location ?: '—' }}</p>
                            </div>
                        </div>

                        <!-- Compatible printers -->
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <span class="text-xs text-gray-500">Совместим с принтерами:</span>
                            <div class="mt-1 flex flex-wrap gap-1">
                                @forelse($cartridge->model->compatiblePrinters as $printerModel)
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">
                                        {{ $printerModel->full_name }}
                                    </span>
                                @empty
                                    <span class="text-xs text-gray-400">Не указано</span>
                                @endforelse
                            </div>
                        </div>
                        
                        @if($cartridge->notes)
                            <div class="mt-2 text-xs text-gray-500">
                                {{ $cartridge->notes }}
                            </div>
                        @endif
                    </div>
                    
                    <div class="flex items-center gap-1 sm:ml-4 shrink-0">
                        <button wire:click="edit({{ $cartridge->id }})" 
                                class="p-2 text-gray-500 hover:text-blue-600 rounded-lg hover:bg-blue-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <button wire:click="delete({{ $cartridge->id }})" wire:confirm="Удалить картридж?" 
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
        {{ $cartridges->links() }}
    </div>

    <!-- Create/Edit Modal -->
    @if($showCreateModal || $showEditModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showCreateModal', false); $set('showEditModal', false)"></div>
            <div class="modal-content max-w-lg mx-4 sm:mx-auto">
                <form wire:submit.prevent="{{ $showEditModal ? 'update' : 'create' }}" class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ $showEditModal ? 'Редактировать картридж' : 'Добавить картридж' }}
                    </h3>
                    
                    <div class="space-y-4 max-h-[60vh] overflow-y-auto pr-1">
                        <div>
                            <label class="form-label">Модель *</label>
                            <select wire:model="form.cartridge_model_id" class="form-input">
                                <option value="">Выберите модель</option>
                                @foreach($cartridgeModels as $model)
                                    <option value="{{ $model->id }}">
                                        {{ $model->full_name }} ({{ $model->color_label }})
                                    </option>
                                @endforeach
                            </select>
                            @error('form.cartridge_model_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="form-label">Количество *</label>
                                <input type="number" wire:model="form.quantity" min="0" class="form-input">
                                @error('form.quantity') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                            </div>
                            
                            <div>
                                <label class="form-label">Мин. запас *</label>
                                <input type="number" wire:model="form.minimum_stock" min="1" class="form-input">
                                @error('form.minimum_stock') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        
                        <div>
                            <label class="form-label">Расположение (где хранятся)</label>
                            <input type="text" wire:model="form.location" placeholder="Склад, шкаф А" class="form-input">
                        </div>
                        
                        <div>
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
