@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-0">
    <div class="card">
        <div class="card-header">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Редактирование офиса</h3>
            <p class="mt-1 text-sm text-gray-500">Измените информацию об офисе</p>
        </div>
        
        <div class="card-body">
            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 p-4 ring-1 ring-red-100">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Ошибка при заполнении формы</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc space-y-1 pl-5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            <form action="{{ route('admin.offices.update', $office) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <div>
                        <label for="name" class="form-label">Название офиса *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $office->name) }}" 
                               class="form-input" required>
                        <p class="mt-1 text-xs text-gray-500">Например: "Главный офис", "Филиал на Ленина"</p>
                    </div>
                    
                    <div>
                        <label for="slug" class="form-label">Slug (URL)</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $office->slug) }}" 
                               class="form-input">
                        <p class="mt-1 text-xs text-gray-500">Оставьте пустым для автоматической генерации из названия</p>
                    </div>
                    
                    <div>
                        <label for="address" class="form-label">Адрес</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $office->address) }}" 
                               class="form-input">
                    </div>
                    
                    <div>
                        <label for="description" class="form-label">Описание</label>
                        <textarea name="description" id="description" rows="3" class="form-input">{{ old('description', $office->description) }}</textarea>
                    </div>
                    
                    <div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" 
                                   {{ old('is_active', $office->is_active) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Офис активен
                            </label>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Неактивные офисы не отображаются в списке доступных</p>
                    </div>
                </div>
                
                <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.offices.index') }}" class="btn-secondary w-full sm:w-auto text-center">
                        Отмена
                    </a>
                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        Сохранить изменения
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
