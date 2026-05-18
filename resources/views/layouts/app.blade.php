<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full" x-data="{ 
    sidebarOpen: false,
    darkMode: localStorage.getItem('darkMode') === 'true' 
}" x-init="
    $watch('darkMode', val => {
        localStorage.setItem('darkMode', val);
        if (val) { document.documentElement.classList.add('dark'); } 
        else { document.documentElement.classList.remove('dark'); }
    });
    if (darkMode) { document.documentElement.classList.add('dark'); }
" @dark-mode-toggled.window="darkMode = $event.detail.darkMode">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IT invent') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        html.dark body { background-color: #111827; }
        html.dark .dark\:bg-gray-900 { background-color: #111827; }
        html.dark .dark\:bg-gray-800 { background-color: #1f2937; }
        html.dark .dark\:bg-gray-700 { background-color: #374151; }
        html.dark .dark\:text-white { color: #f9fafb; }
        html.dark .dark\:text-gray-100 { color: #f3f4f6; }
        html.dark .dark\:text-gray-200 { color: #e5e7eb; }
        html.dark .dark\:text-gray-300 { color: #d1d5db; }
        html.dark .dark\:text-gray-400 { color: #9ca3af; }
        html.dark .dark\:border-gray-700 { border-color: #374151; }
        html.dark .dark\:border-gray-800 { border-color: #1f2937; }
        html.dark .dark\:ring-gray-700 { --tw-ring-color: #374151; }
        html.dark .dark\:divide-gray-700 > * + * { border-color: #374151; }
        html.dark .sidebar-dark { background-color: #1f2937; border-color: #374151; }
        html.dark .sidebar-dark .nav-text { color: #d1d5db; }
        html.dark .sidebar-dark .nav-text:hover { color: #f9fafb; }
        html.dark .sidebar-dark .submenu-text { color: #9ca3af; }
        html.dark .header-dark { background-color: #111827; border-color: #374151; }
    </style>
</head>
<body class="h-full bg-gray-50 font-sans antialiased dark:bg-gray-900 transition-colors duration-200">
    <!-- Mobile sidebar overlay backdrop -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-gray-900/50 z-40 lg:hidden"
         @click="sidebarOpen = false"
         style="display: none;"></div>

    <div class="flex h-full">
        <!-- Sidebar -->
        <div class="fixed inset-y-0 left-0 z-50 w-72 flex flex-col bg-white border-r border-gray-200/80 sidebar-dark transition-colors duration-200 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto lg:z-auto"
             :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <!-- Logo Area -->
            <div class="flex h-16 shrink-0 items-center px-6 border-b border-gray-100 dark:border-gray-700 transition-colors">
                <h1 class="text-xl font-semibold tracking-tight flex-1">
                    <span class="text-blue-600">IT invent</span>
                </h1>
                <!-- Close sidebar button (mobile only) -->
                <button @click="sidebarOpen = false" class="lg:hidden p-2 rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-700 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- User Info Card -->
            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 transition-colors">
                <div class="flex items-center space-x-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-700 ring-1 ring-gray-200/50 dark:ring-gray-600 dark:bg-gray-700">
                        @if(auth()->user()->avatar)
                            <span class="text-xl">{{ auth()->user()->avatar }}</span>
                        @else
                            <span class="text-sm font-semibold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-gray-900 dark:text-gray-100">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                @if(auth()->user()->isAdmin())
                    <div class="mt-3">
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                            Администратор
                        </span>
                    </div>
                @endif
            </div>

            <!-- Navigation -->
            <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
                <div>
                    <p class="px-3 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Главное</p>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('dashboard') }}"
                           class="{{ request()->routeIs('dashboard') ? 'bg-blue-50/80 text-blue-700 dark:bg-blue-900/20 dark:text-blue-300' : '' }} group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-gray-50/80 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/50">
                            <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                                <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                                </svg>
                            </div>
                            <span>Панель управления</span>
                        </a>

                        <!-- Rating -->
                        <a href="{{ route('rating') }}"
                           class="{{ request()->routeIs('rating') ? 'bg-blue-50/80 text-blue-700 dark:bg-blue-900/20 dark:text-blue-300' : '' }} group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-gray-50/80 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/50">
                            <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                                <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                                </svg>
                            </div>
                            <span>Рейтинг</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Доступные офисы</p>

                    <div class="mt-2 space-y-1">
                        @php
                            $offices = auth()->user()->isAdmin()
                                ? \App\Models\Office::where('is_active', true)->get()
                                : auth()->user()->offices()->where('is_active', true)->get();
                            $currentOfficeSlug = session('current_office_slug');
                        @endphp

                        @forelse($offices as $office)
                            @php
                                $isActive = $currentOfficeSlug === $office->slug;
                            @endphp
                            <div>
                                <a href="{{ route('office.employees', $office) }}"
                                   @click="sidebarOpen = false"
                                   class="{{ $isActive
                                        ? 'bg-blue-50/80 text-blue-700 dark:bg-blue-900/20 dark:text-blue-300'
                                        : 'text-gray-700 hover:bg-gray-50/80 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/50'
                                    }} group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition-all duration-150">
                                    <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                                        <svg class="h-5 w-5 {{ $isActive ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-500' }} dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                    </div>
                                    <span class="truncate flex-1">{{ $office->name }}</span>
                                </a>

                                @if($isActive)
                                    <div class="ml-9 mt-1 space-y-1">
                                        <a href="{{ route('office.employees', $office) }}"
                                           class="{{ request()->routeIs('office.employees') ? 'text-blue-600 dark:text-blue-300 bg-blue-50/50 dark:bg-blue-900/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }} group flex items-center rounded-md px-3 py-2 text-sm transition-all duration-150">
                                            <svg class="mr-2 h-4 w-4 {{ request()->routeIs('office.employees') ? 'text-blue-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                            </svg>
                                            <span>Пользователи</span>
                                        </a>
                                        <a href="{{ route('office.printers', $office) }}"
                                           class="{{ request()->routeIs('office.printers') ? 'text-blue-600 dark:text-blue-300 bg-blue-50/50 dark:bg-blue-900/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }} group flex items-center rounded-md px-3 py-2 text-sm transition-all duration-150">
                                            <svg class="mr-2 h-4 w-4 {{ request()->routeIs('office.printers') ? 'text-blue-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                            </svg>
                                            <span>Принтеры</span>
                                        </a>
                                        <a href="{{ route('office.cartridges', $office) }}"
                                           class="{{ request()->routeIs('office.cartridges') ? 'text-blue-600 dark:text-blue-300 bg-blue-50/50 dark:bg-blue-900/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }} group flex items-center rounded-md px-3 py-2 text-sm transition-all duration-150">
                                            <svg class="mr-2 h-4 w-4 {{ request()->routeIs('office.cartridges') ? 'text-blue-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                            </svg>
                                            <span>Картриджи</span>
                                        </a>
                                        <a href="{{ route('office.hardware', $office) }}"
                                           class="{{ request()->routeIs('office.hardware') ? 'text-blue-600 dark:text-blue-300 bg-blue-50/50 dark:bg-blue-900/20' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }} group flex items-center rounded-md px-3 py-2 text-sm transition-all duration-150">
                                            <svg class="mr-2 h-4 w-4 {{ request()->routeIs('office.hardware') ? 'text-blue-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 13v2m6-2v2M5 7h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z"></path>
                                            </svg>
                                            <span>Оборудование</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="px-3 py-3 text-center">
                                <p class="text-sm text-gray-400">Нет доступных баз</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                @if(auth()->user()->isAdmin())
                    <div>
                        <p class="px-3 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">Администрирование</p>

                        <div class="mt-2 space-y-1">
                            <a href="{{ route('admin.users.index') }}"
                               class="{{ request()->routeIs('admin.users.*') ? 'bg-gray-100 text-gray-900 dark:bg-gray-700 dark:text-gray-100' : '' }} group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-gray-50/80 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/50">
                                <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                </div>
                                <span>Пользователи</span>
                            </a>
                            <a href="{{ route('admin.offices.index') }}"
                               class="{{ request()->routeIs('admin.offices.*') ? 'bg-gray-100 text-gray-900 dark:bg-gray-700 dark:text-gray-100' : '' }} group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-gray-50/80 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/50">
                                <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <span>Офисы</span>
                            </a>
                            <a href="{{ route('admin.printer-models') }}"
                               class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-gray-50/80 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/50">
                                <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                </div>
                                <span>Модели принтеров</span>
                            </a>
                            <a href="{{ route('admin.cartridge-models') }}"
                               class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-gray-50/80 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/50">
                                <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <span>Модели картриджей</span>
                            </a>
                            <a href="{{ route('admin.audit-log') }}"
                               class="group flex items-center rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition-all duration-150 hover:bg-gray-50/80 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/50">
                                <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <span>Журнал аудита</span>
                            </a>
                        </div>
                    </div>
                @endif
            </nav>

            <!-- Footer Actions -->
            <div class="flex-shrink-0 border-t border-gray-100 dark:border-gray-700 p-4 transition-colors">
                <div class="flex flex-col space-y-1">
                    @livewire('dark-mode-toggle')

                    <a href="{{ route('profile.edit') }}" class="flex items-center rounded-md px-2 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-blue-600 dark:text-gray-300 dark:hover:bg-gray-700">
                        <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <span>Настройки профиля</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center rounded-md px-2 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-red-50 hover:text-red-600 dark:text-gray-300 dark:hover:bg-red-900/30">
                            <div class="mr-3 flex h-5 w-5 shrink-0 items-center justify-center">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                            </div>
                            <span>Выйти</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900 min-w-0">
            <!-- Mobile Header -->
            <div class="lg:hidden sticky top-0 z-30 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 transition-colors">
                <div class="flex items-center justify-between h-14 px-4">
                    <div class="flex items-center gap-3">
                        <button @click="sidebarOpen = !sidebarOpen"
                                class="p-2 rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500"
                                aria-label="Toggle menu">
                            <svg x-show="!sidebarOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            <svg x-show="sidebarOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        <span class="font-semibold text-gray-900 dark:text-gray-100 text-sm truncate">IT invent</span>
                    </div>
                    <div class="flex items-center gap-3">
                        @livewire('notification-bell')
                        @livewire('global-search')
                        @if(session('current_office_id'))
                            @php
                                $currentOffice = \App\Models\Office::find(session('current_office_id'));
                            @endphp
                            @if($currentOffice)
                                <span class="text-xs text-gray-500 truncate max-w-[150px]">{{ $currentOffice->name }}</span>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            <!-- Desktop Header (sticky) -->
            <div class="hidden lg:block sticky top-0 z-30 bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm border-b border-gray-200 dark:border-gray-700 transition-colors">
                <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-4">
                        <h1 class="text-lg font-semibold text-gray-900 dark:text-white truncate">
                            @yield('header-title', config('app.name', 'IT invent'))
                        </h1>
                    </div>
                    <div class="flex items-center gap-3">
                        @livewire('global-search')
                        @livewire('notification-bell')
                    </div>
                </div>
            </div>

            <!-- Top Navigation Tabs for active office -->
            @if(session('current_office_id'))
                @php
                    $currentOffice = \App\Models\Office::find(session('current_office_id'));
                @endphp
                @if($currentOffice)
                    <div class="border-b border-gray-200 bg-white dark:bg-gray-800 dark:border-gray-700 transition-colors">
                        <div class="px-4 sm:px-6 lg:px-8">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div class="min-w-0">
                                    <h1 class="text-lg sm:text-xl font-semibold leading-7 text-gray-900 dark:text-gray-100 py-3 sm:py-4 truncate">{{ $currentOffice->name }}</h1>
                                    @if($currentOffice->address)
                                        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 pb-2 -mt-1 sm:-mt-2">
                                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            <span class="truncate">{{ $currentOffice->address }}</span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Tabs --}}
                                <div class="flex space-x-1 overflow-x-auto pb-2 sm:pb-0 -mb-px">
                                    <a href="{{ route('office.employees', $currentOffice) }}"
                                       class="{{ request()->routeIs('office.employees') ? 'border-blue-500 text-blue-600 dark:border-blue-400 dark:text-blue-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300' }} inline-flex items-center border-b-2 px-3 py-3 sm:px-4 sm:py-4 text-sm font-medium transition-colors whitespace-nowrap shrink-0">
                                        <svg class="mr-1.5 sm:mr-2 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                        </svg>
                                        <span class="hidden sm:inline">Пользователи</span>
                                        <span class="sm:hidden">Сотрудники</span>
                                    </a>

                                    <a href="{{ route('office.hardware', $currentOffice) }}"
                                       class="{{ request()->routeIs('office.hardware') ? 'border-blue-500 text-blue-600 dark:border-blue-400 dark:text-blue-400' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300' }} inline-flex items-center border-b-2 px-3 py-3 sm:px-4 sm:py-4 text-sm font-medium transition-colors whitespace-nowrap shrink-0">
                                        <svg class="mr-1.5 sm:mr-2 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 13v2m6-2v2M5 7h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z"></path>
                                        </svg>
                                        Оборудование
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <div class="py-4 sm:py-6">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    @if(session('success'))
                        <div class="mb-6 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 p-4 shadow-sm ring-1 ring-emerald-100 dark:ring-emerald-800">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-emerald-800 dark:text-emerald-300">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 rounded-lg bg-red-50 dark:bg-red-900/20 p-4 shadow-sm ring-1 ring-red-100 dark:ring-red-800">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800 dark:text-red-300">{{ session('error') }}</p>
                                </div>
                            </div>
                            </div>
                    @endif

                    {{-- Main Slot / Yield --}}
                    @if(isset($slot))
                        {{ $slot }}
                    @else
                        @yield('content')
                    @endif
                </div>
            </div>
        </main>
    </div>

    @livewireScripts
</body>
</html>
