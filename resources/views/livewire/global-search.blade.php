<div class="relative" x-data="{ open: @entangle('isOpen') }" @click.away="open = false">
    <div class="relative">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <input
            wire:model.live.debounce.300ms="query"
            type="text"
            placeholder="Поиск..."
            class="block w-full sm:w-64 rounded-lg border border-gray-200 bg-gray-50 py-2 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 transition-all min-h-[40px]"
            @focus="open = true; $wire.open()"
            @keydown.escape="open = false; $wire.close()"
        >
        <div class="absolute inset-y-0 right-0 flex items-center pr-2">
            <kbd class="hidden rounded border border-gray-200 bg-white px-1.5 py-0.5 text-[10px] font-medium text-gray-400 sm:inline-block">⌘K</kbd>
        </div>
    </div>

    @if($isOpen && (strlen($query) >= 2 || !empty($results)))
        <div class="fixed inset-x-0 top-14 z-50 mx-2 sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-96 sm:mx-0 origin-top-right rounded-xl bg-white shadow-lg ring-1 ring-black/5 focus:outline-none">
            <div class="max-h-[70dvh] sm:max-h-96 overflow-y-auto py-2">
                @if(strlen($query) < 2)
                    <div class="px-4 py-3 text-sm text-gray-500 text-center">
                        Введите минимум 2 символа
                    </div>
                @elseif(empty($results['employees']->count()) && empty($results['hardware']->count()) && empty($results['printers']->count()))
                    <div class="px-4 py-6 text-center">
                        <svg class="mx-auto h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">Ничего не найдено</p>
                    </div>
                @else
                    @if($results['employees']->count() > 0)
                        <div class="px-4 py-1.5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Сотрудники</span>
                        </div>
                        @foreach($results['employees'] as $employee)
                            <a href="{{ route('office.employees', $employee->office) }}" class="flex items-center px-4 py-2.5 hover:bg-gray-50 transition-colors">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 shrink-0">
                                    <span class="text-xs font-semibold text-blue-600">{{ mb_substr($employee->full_name, 0, 1) }}</span>
                                </div>
                                <div class="ml-3 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $employee->full_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $employee->position }} &middot; {{ $employee->office->name }}</p>
                                </div>
                            </a>
                        @endforeach
                    @endif

                    @if($results['hardware']->count() > 0)
                        <div class="border-t border-gray-100 mt-1 pt-1 px-4 py-1.5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Оборудование</span>
                        </div>
                        @foreach($results['hardware'] as $hw)
                            <a href="{{ route('office.hardware', $hw->office) }}" class="flex items-center px-4 py-2.5 hover:bg-gray-50 transition-colors">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-100 shrink-0">
                                    <svg class="h-4 w-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25"/>
                                    </svg>
                                </div>
                                <div class="ml-3 min-w-0 flex-1">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $hw->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $hw->serial_number }} &middot; {{ $hw->office->name }}</p>
                                </div>
                                @if($hw->employee)
                                    <span class="ml-2 inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-medium text-emerald-700 shrink-0">{{ $hw->employee->full_name }}</span>
                                @endif
                            </a>
                        @endforeach
                    @endif

                    @if($results['printers']->count() > 0)
                        <div class="border-t border-gray-100 mt-1 pt-1 px-4 py-1.5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Принтеры</span>
                        </div>
                        @foreach($results['printers'] as $printer)
                            <a href="{{ route('office.printers', $printer->office) }}" class="flex items-center px-4 py-2.5 hover:bg-gray-50 transition-colors">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-100 shrink-0">
                                    <svg class="h-4 w-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 001.913-.247m7.5 0v-.955c0-.338-.268-.612-.598-.737C13.453 5.878 12.179 5.5 10.5 5.5s-2.953.378-3.849.988c-.33.125-.598.4-.598.737v.955M6.375 9.75h11.25"/>
                                    </svg>
                                </div>
                                <div class="ml-3 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $printer->model->name ?? 'Принтер' }}</p>
                                    <p class="text-xs text-gray-500">{{ $printer->location }} &middot; {{ $printer->office->name }}</p>
                                </div>
                            </a>
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
    @endif
</div>
