@php use Illuminate\Support\Str; @endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Журнал аудита</h1>
                <p class="mt-1 text-sm text-gray-500">История всех операций в системе</p>
            </div>
            <span class="inline-flex items-center rounded-md bg-gray-100 px-3 py-1 text-sm font-medium text-gray-600">
                Всего записей: {{ $logs->total() }}
            </span>
        </div>
    </x-slot>

    <div class="space-y-5">
        <!-- Filters -->
        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
            <div class="p-6">
                <form method="GET" action="{{ route('admin.audit-log') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Действие</label>
                        <select name="action" class="block w-full rounded-lg border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Все действия</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                    {{ match($action) { 'create' => 'Создание', 'update' => 'Изменение', 'delete' => 'Удаление', 'assign' => 'Назначение', 'unassign' => 'Открепление', 'export' => 'Экспорт', 'import' => 'Импорт', default => $action } }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Тип сущности</label>
                        <select name="entity_type" class="block w-full rounded-lg border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Все типы</option>
                            @foreach($entityTypes as $type)
                                <option value="{{ $type }}" {{ request('entity_type') == $type ? 'selected' : '' }}>
                                    {{ match($type) { 'employee' => 'Сотрудник', 'hardware' => 'Оборудование', 'printer' => 'Принтер', 'cartridge' => 'Картридж', 'user' => 'Пользователь', 'office' => 'Офис', default => $type } }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Пользователь</label>
                        <select name="user_id" class="block w-full rounded-lg border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Все пользователи</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">С даты</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="block w-full rounded-lg border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">По дату</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="block w-full rounded-lg border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div class="sm:col-span-2 lg:col-span-5 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.audit-log') }}" class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            Сбросить
                        </a>
                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                            Применить фильтры
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Logs Table -->
        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Время</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Пользователь</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Действие</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Сущность</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Описание</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Офис</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($logs as $log)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $log->created_at->format('d.m.Y H:i') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">
                                    {{ $log->user_name ?? 'Система' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $log->action_color }}">
                                        {{ $log->action_label }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $log->entity_type_label }}
                                    @if($log->entity_name)
                                        <span class="text-gray-900">&middot; {{ Str::limit($log->entity_name, 30) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">
                                    {{ $log->description }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $log->office_name ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">
                                    <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="mt-2">Нет записей в журнале</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
