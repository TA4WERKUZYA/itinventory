@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-0">
    <div class="card">
        <div class="card-header">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Редактирование пользователя</h3>
            <p class="mt-1 text-sm text-gray-500">Измените информацию о пользователе</p>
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
            
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <div>
                        <label for="name" class="form-label">Имя *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" 
                               class="form-input" required>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="login" class="form-label">Логин *</label>
                            <input type="text" name="login" id="login" value="{{ old('login', $user->login) }}" 
                                   class="form-input" required>
                        </div>
                        <div>
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" 
                                   class="form-input" required>
                        </div>
                    </div>
                    
                    <div>
                        <label for="role" class="form-label">Роль</label>
                        <select name="role" id="role" class="form-input">
                            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Пользователь</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Администратор</option>
                        </select>
                    </div>
                    
                    <div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" 
                                   {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Пользователь активен
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label class="form-label mb-2">Доступ к офисам</label>
                        <div class="space-y-2 max-h-60 overflow-y-auto border border-gray-200 rounded-lg p-3">
                            @foreach(\App\Models\Office::where('is_active', true)->get() as $office)
                                <div class="flex items-center">
                                    <input type="checkbox" name="offices[]" value="{{ $office->id }}" 
                                           id="office_{{ $office->id }}"
                                           {{ in_array($office->id, old('offices', $user->offices->pluck('id')->toArray())) ? 'checked' : '' }}
                                           class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <label for="office_{{ $office->id }}" class="ml-2 text-sm text-gray-700">
                                        {{ $office->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.users.index') }}" class="btn-secondary w-full sm:w-auto text-center">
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
