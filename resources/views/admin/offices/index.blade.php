@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="page-header mb-0">
            <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Управление офисами</h3>
                <p class="mt-1 text-sm text-gray-500">Создание и управление офисами</p>
            </div>
            <a href="{{ route('admin.offices.create') }}" class="btn-primary shrink-0">
                <svg class="-ml-1 mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Создать офис
            </a>
        </div>
    </div>
    
    <div class="card-body">
        @if(session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 p-4 ring-1 ring-emerald-100">
                <p class="text-sm text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif
        
        @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 p-4 ring-1 ring-red-100">
                <p class="text-sm text-red-800">{{ session('error') }}</p>
            </div>
        @endif
        
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($offices as $office)
                <div class="bg-gray-50 rounded-lg p-4 sm:p-6 border border-gray-200 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start gap-2">
                        <div class="min-w-0">
                            <h4 class="text-base font-medium text-gray-900 truncate">{{ $office->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $office->slug }}</p>
                        </div>
                        <span class="inline-flex shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold leading-5 {{ $office->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $office->is_active ? 'Активен' : 'Неактивен' }}
                        </span>
                    </div>
                    
                    @if($office->address)
                        <p class="mt-2 text-sm text-gray-600">{{ $office->address }}</p>
                    @endif
                    
                    @if($office->description)
                        <p class="mt-2 text-sm text-gray-500">{{ $office->description }}</p>
                    @endif
                    
                    <div class="mt-4 text-sm text-gray-600 grid grid-cols-2 gap-2">
                        <div class="bg-white rounded p-2 text-center">
                            <span class="text-xs text-gray-500 block">Пользователей</span>
                            <span class="font-semibold">{{ $office->users_count ?? 0 }}</span>
                        </div>
                        <div class="bg-white rounded p-2 text-center">
                            <span class="text-xs text-gray-500 block">Техники</span>
                            <span class="font-semibold">{{ $office->hardware_count ?? 0 }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-4 flex flex-wrap justify-end gap-2 sm:gap-3">
                        <a href="{{ route('office.employees', $office) }}" class="text-emerald-600 hover:text-emerald-800 text-sm font-medium p-1 transition-colors">Просмотр</a>
                        <a href="{{ route('admin.offices.edit', $office) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium p-1 transition-colors">Редактировать</a>
                        <form action="{{ route('admin.offices.destroy', $office) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:text-rose-800 text-sm font-medium p-1 transition-colors" onclick="return confirm('Вы уверены, что хотите удалить этот офис?')">Удалить</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $offices->links() }}
        </div>
    </div>
</div>
@endsection
