@extends('layouts.app')

@section('content')
<div class="text-center py-12">
    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
    </svg>
    <h3 class="mt-2 text-sm font-semibold text-gray-900">Нет доступных офисов</h3>
    <p class="mt-1 text-sm text-gray-500">У вас пока нет доступа ни к одному офису.</p>
    @if(auth()->user()->isAdmin())
        <div class="mt-6">
            <a href="{{ route('admin.offices.create') }}" class="inline-flex items-center rounded-md bg-blue-500 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-600">
                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/>
                </svg>
                Создать офис
            </a>
        </div>
    @else
        <p class="mt-1 text-sm text-gray-500">Обратитесь к администратору для получения доступа.</p>
    @endif
</div>
@endsection