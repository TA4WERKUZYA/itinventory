<div>
    <div class="page-header">
        <div>
            <h2 class="text-lg font-medium text-gray-900">Модели принтеров</h2>
            <p class="text-sm text-gray-500">Управление справочником моделей принтеров</p>
        </div>
        <div class="page-header-actions">
            <div class="relative w-full sm:w-auto">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Поиск..." 
                       class="pl-4 pr-4 py-2.5 border border-gray-300 rounded-lg w-full sm:w-auto text-sm min-h-[44px] focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <button wire:click="create" class="btn-primary shrink-0">
                <svg class="-ml-1 mr-1.5 h-4 w-4 sm:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="hidden sm:inline">+ Добавить модель</span>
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

    <div class="card overflow-hidden">
        <div class="table-wrapper">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Бренд</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Модель</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Тип</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Цветность</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap">Формат</th>
                        <th class="relative px-3 py-3"><span class="sr-only">Действия</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($models as $model)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3 text-sm text-gray-900">{{ $model->brand }}</td>
                            <td class="px-3 py-3 text-sm text-gray-900">{{ $model->model }}</td>
                            <td class="px-3 py-3 text-sm text-gray-500">{{ $model->type_label }}</td>
                            <td class="px-3 py-3 text-sm text-gray-500">
                                {{ $model->is_color ? 'Цветной' : 'Ч/Б' }}
                            </td>
                            <td class="px-3 py-3 text-sm text-gray-500">{{ $model->format }}</td>
                            <td class="px-3 py-3 text-right">
                                <div class="flex justify-end items-center gap-1">
                                    <button wire:click="openCompatibility({{ $model->id }})" 
                                            class="text-blue-600 hover:text-blue-800 text-sm p-2 rounded hover:bg-blue-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors"
                                            title="Совместимые картриджи">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                        </svg>
                                    </button>
                                    <button wire:click="edit({{ $model->id }})" 
                                            class="text-gray-500 hover:text-blue-600 text-sm p-2 rounded hover:bg-blue-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <button wire:click="delete({{ $model->id }})" 
                                            wire:confirm="Удалить модель?"
                                            class="text-rose-500 hover:text-rose-700 text-sm p-2 rounded hover:bg-rose-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $models->links() }}
    </div>

    <!-- Create/Edit Modal -->
    @if($showModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="closeModal"></div>
            <div class="modal-content max-w-md mx-4 sm:mx-auto">
                <form wire:submit.prevent="save" class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ $editingId ? 'Редактировать модель' : 'Добавить модель принтера' }}
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="form-label">Бренд *</label>
                            <input type="text" wire:model="form.brand" class="form-input">
                            @error('form.brand') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label class="form-label">Модель *</label>
                            <input type="text" wire:model="form.model" class="form-input">
                            @error('form.model') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label class="form-label">Тип *</label>
                            <select wire:model="form.type" class="form-input">
                                <option value="laser">Лазерный</option>
                                <option value="inkjet">Струйный</option>
                                <option value="mfp">МФУ</option>
                            </select>
                        </div>
                        
                        <div class="flex items-center py-2">
                            <input type="checkbox" wire:model="form.is_color" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 h-4 w-4">
                            <label class="ml-2 text-sm text-gray-700">Цветной принтер</label>
                        </div>
                        
                        <div>
                            <label class="form-label">Формат</label>
                            <select wire:model="form.format" class="form-input">
                                <option value="A4">A4</option>
                                <option value="A3">A3</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="form-label">Описание</label>
                            <textarea wire:model="form.description" rows="2" class="form-input"></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="closeModal" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button type="submit" class="btn-primary w-full sm:w-auto">{{ $editingId ? 'Сохранить' : 'Добавить' }}</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Compatibility Modal -->
    @if($showCompatibilityModal)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showCompatibilityModal', false)"></div>
            <div class="modal-content max-w-md mx-4 sm:mx-auto">
                <div class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Совместимые картриджи</h3>
                    
                    <div class="max-h-60 sm:max-h-80 overflow-y-auto space-y-2">
                        @foreach($cartridgeModels as $cartridge)
                            <label class="flex items-center p-2 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors">
                                <input type="checkbox" wire:model="compatibleCartridgeIds" value="{{ $cartridge->id }}" 
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 h-4 w-4">
                                <span class="ml-3 min-w-0">
                                    <span class="font-medium text-sm">{{ $cartridge->full_name }}</span>
                                    <span class="text-xs text-gray-500 block">{{ $cartridge->color_label }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    
                    <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showCompatibilityModal', false)" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button wire:click="saveCompatibility" class="btn-primary w-full sm:w-auto">Сохранить</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
