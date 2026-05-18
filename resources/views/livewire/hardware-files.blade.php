<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-3">
        <h4 class="text-sm font-medium text-gray-900">Прикрепленные файлы ({{ $files->count() }})</h4>
        <button type="button" wire:click="$set('showModal', true)" 
                class="text-sm text-blue-600 hover:text-blue-800 font-medium p-1 transition-colors">
            + Добавить файл
        </button>
    </div>

    @if($files->count() > 0)
        <ul class="divide-y divide-gray-200 border border-gray-200 rounded-lg">
            @foreach($files as $file)
                <li class="p-3 hover:bg-gray-50 transition-colors">
                    <div class="flex items-start gap-3">
                        <span class="text-xl shrink-0 self-center">
                            @if(str_contains($file->mime_type, 'image'))🖼️
                            @elseif(str_contains($file->mime_type, 'pdf'))📄
                            @else📎
                            @endif
                        </span>
                        
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 break-all">
                                {{ $file->name }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ round($file->size / 1024, 2) }} КБ • 
                                {{ $file->created_at->format('d.m.Y H:i') }}
                            </p>
                            @if($file->description)
                                <p class="text-xs text-gray-600 mt-1 break-all">{{ $file->description }}</p>
                            @endif
                        </div>
                        
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" 
                                    wire:click="download({{ $file->id }})" 
                                    class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center"
                                    title="Скачать">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                            </button>
                            <button type="button" 
                                    wire:click="confirmDelete({{ $file->id }})" 
                                    class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors min-h-[44px] min-w-[44px] flex items-center justify-center"
                                    title="Удалить">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-sm text-gray-400 italic py-2">Нет прикрепленных файлов</p>
    @endif

    @if($showModal)
    <div class="modal-container">
        <div class="modal-overlay" wire:click="closeModal"></div>
        <div class="modal-content max-w-md mx-4 sm:mx-auto">
            <div class="p-4 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Загрузить файл</h3>
                
                <form wire:submit.prevent="save">
                    <div class="mb-4">
                        <label class="form-label mb-1">Тип документа</label>
                        <select wire:model="type" class="form-input">
                            <option value="document">Документ</option>
                            <option value="contract">Договор</option>
                            <option value="act">Акт приема-передачи</option>
                            <option value="photo">Фото</option>
                            <option value="other">Прочее</option>
                        </select>
                        @error('type') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label mb-1">Файл (макс. 10 МБ)</label>
                        <input type="file" wire:model="file" class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                        @error('file') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        
                        @if($this->file)
                            <p class="text-xs text-gray-500 mt-2 break-all">
                                Выбран: {{ $this->file->getClientOriginalName() }}
                            </p>
                        @endif
                        
                        <div wire:loading wire:target="file" class="text-xs text-blue-500 mt-1">
                            Загрузка файла...
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label mb-1">Описание</label>
                        <textarea wire:model="description" rows="3" class="form-input"></textarea>
                        @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="closeModal" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button type="submit" class="btn-primary w-full sm:w-auto">
                            <span wire:loading.remove wire:target="save">Загрузить</span>
                            <span wire:loading wire:target="save">Загрузка...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

    @if($showDeleteConfirm)
        <div class="modal-container">
            <div class="modal-overlay" wire:click="$set('showDeleteConfirm', false)"></div>
            <div class="modal-content max-w-sm mx-4 sm:mx-auto">
                <div class="p-4 sm:p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Удалить файл?</h3>
                    <p class="text-sm text-gray-500 mb-4">Это действие нельзя отменить.</p>
                    
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="$set('showDeleteConfirm', false)" class="btn-secondary w-full sm:w-auto">Отмена</button>
                        <button type="button" wire:click="deleteFile" class="btn-danger w-full sm:w-auto">Удалить</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
ce-x-3">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                            Отмена
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition-colors">
                            <span wire:loading.remove wire:target="save">Загрузить</span>
                            <span wire:loading wire:target="save">Загрузка...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

    @if($showDeleteConfirm)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75" wire:click="$set('showDeleteConfirm', false)"></div>
                <div class="relative bg-white rounded-lg max-w-sm w-full p-6">
                    <h3 class="text-lg font-medium mb-4">Удалить файл?</h3>
                    <p class="text-sm text-gray-500 mb-4">Это действие нельзя отменить.</p>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" wire:click="$set('showDeleteConfirm', false)" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition-colors">
                            Отмена
                        </button>
                        <button type="button" wire:click="deleteFile" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition-colors">
                            Удалить
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>