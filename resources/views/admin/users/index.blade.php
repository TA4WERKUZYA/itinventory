@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="page-header mb-0">
            <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Управление пользователями</h3>
                <p class="mt-1 text-sm text-gray-500">Создание и управление пользователями системы</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn-primary shrink-0">
                <svg class="-ml-1 mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Создать пользователя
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
        
        <div class="table-wrapper">
            <table class="min-w-full divide-y divide-gray-300">
                <thead>
                    <tr>
                        <th class="py-3 pl-4 pr-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">ID</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Имя</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Логин</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap hidden sm:table-cell">Email</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Роль</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Статус</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap hidden lg:table-cell">Офисы</th>
                        <th class="relative py-3 pl-3 pr-4"><span class="sr-only">Действия</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="whitespace-nowrap py-3 pl-4 pr-3 text-sm text-gray-900">{{ $user->id }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-900">{{ $user->name }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-500">{{ $user->login }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-500 hidden sm:table-cell">{{ $user->email }}</td>
                            <td class="whitespace-nowrap px-3 py-3 text-sm">
                                <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $user->isAdmin() ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-sm">
                                <span class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 {{ $user->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $user->is_active ? 'Активен' : 'Заблокирован' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-500 hidden lg:table-cell">
                                {{ $user->offices->count() }}
                            </td>
                            <td class="relative whitespace-nowrap py-3 pl-3 pr-4 text-right text-sm">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.users.edit', $user) }}" 
                                       class="text-blue-600 hover:text-blue-800 p-2 rounded hover:bg-blue-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors"
                                       title="Редактировать">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-rose-600 hover:text-rose-800 p-2 rounded hover:bg-rose-50 min-h-[44px] min-w-[44px] flex items-center justify-center transition-colors"
                                                    onclick="return confirm('Вы уверены?')"
                                                    title="Удалить">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
