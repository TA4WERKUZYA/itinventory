@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-0">
    <div class="card">
        <div class="card-header">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Настройки профиля</h3>
        </div>
        
        <div class="card-body">
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 p-4 ring-1 ring-emerald-100">
                    <p class="text-sm text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif
            
            <form action="{{ route('profile.update') }}" method="POST" class="mb-8">
                @csrf
                @method('PATCH')
                
                <div class="space-y-6">
                    <div>
                        <label for="name" class="form-label">Имя</label>
                        <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" class="form-input" required>
                    </div>
                    
                    <div>
                        <label for="login" class="form-label">Логин</label>
                        <input type="text" name="login" id="login" value="{{ old('login', auth()->user()->login) }}" class="form-input" required>
                    </div>
                    
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" class="form-input" required>
                    </div>
                    
                    <div>
                        <label for="avatar" class="form-label">Аватар (эмодзи)</label>
                        <div class="mt-2 flex items-center gap-2 flex-wrap">
                            @php
                                $emojis = ['😀','😎','🤖','🐱','🦊','🐼','🐨','🐸','🦁','🐯','🐻','🐷','🐮','🐵','🐔','🐶','🐱','🦋','🐙','🦖','🦕','🐳','🦄','🐉','🐊','🐢','🦜','🦩','🐿️','🦔'];
                            @endphp
                            @foreach($emojis as $emoji)
                                <label class="cursor-pointer p-1 rounded-full hover:bg-gray-100 transition-colors">
                                    <input type="radio" name="avatar" value="{{ $emoji }}" class="sr-only peer"
                                        {{ old('avatar', auth()->user()->avatar) == $emoji ? 'checked' : '' }}>
                                    <span class="text-xl peer-checked:ring-2 peer-checked:ring-blue-500 rounded-full p-1 inline-block transition-all">
                                        {{ $emoji }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button type="submit" class="btn-primary w-full sm:w-auto">Сохранить изменения</button>
                </div>
            </form>
            
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Сменить пароль</h4>
                
                <form action="{{ route('profile.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-6">
                        <div>
                            <label for="current_password" class="form-label">Текущий пароль</label>
                            <input type="password" name="current_password" id="current_password" class="form-input" required>
                        </div>
                        
                        <div>
                            <label for="password" class="form-label">Новый пароль</label>
                            <input type="password" name="password" id="password" class="form-input" required>
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" required>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <button type="submit" class="btn-primary w-full sm:w-auto">Сменить пароль</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
