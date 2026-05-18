<div class="relative" x-data="{ open: @entangle('isOpen') }" @click.away="open = false">
    <button
        type="button"
        wire:click="toggle"
        class="relative rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors"
    >
        <span class="sr-only">Уведомления</span>
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
        </svg>
        @if($this->unreadCount > 0)
            <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white ring-2 ring-white">
                {{ min($this->unreadCount, 9) }}
            </span>
        @endif
    </button>

    @if($isOpen)
        <div class="absolute right-0 z-50 mt-2 w-80 origin-top-right rounded-xl bg-white shadow-lg ring-1 ring-black/5 focus:outline-none">
            <div class="border-b border-gray-100 px-4 py-3 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900">Уведомления</h3>
                @if($this->unreadCount > 0)
                    <button wire:click="markAllAsRead" class="text-xs font-medium text-blue-600 hover:text-blue-700 transition-colors">
                        Прочитать все
                    </button>
                @endif
            </div>
            <div class="max-h-80 overflow-y-auto">
                @forelse($this->notifications as $notification)
                    <div class="flex items-start gap-3 px-4 py-3 {{ $notification->is_read ? 'bg-white' : 'bg-blue-50/50' }} hover:bg-gray-50 transition-colors">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $notification->icon_color }}">
                            {!! $notification->icon !!}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $notification->message }}</p>
                            <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                        @if(!$notification->is_read)
                            <button wire:click="markAsRead({{ $notification->id }})" class="shrink-0 text-gray-300 hover:text-gray-500 mt-1" title="Отметить как прочитанное">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                @empty
                    <div class="px-4 py-8 text-center">
                        <svg class="mx-auto h-8 w-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">Нет уведомлений</p>
                    </div>
                @endforelse
            </div>
        </div>
    @endif
</div>
