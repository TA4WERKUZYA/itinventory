<div>
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">
                Рейтинг активности пользователей
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Период: {{ $this->getPeriodLabel() }} — {{ $totalActions }} действий
            </p>
        </div>
        <div class="page-header-actions">
            <!-- Period Selector -->
            <div class="flex rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button wire:click="setPeriod(7)" wire:loading.attr="disabled"
                    class="px-3 py-2 text-xs font-medium transition-colors
                    {{ $this->isPeriodActive(7)
                        ? 'bg-blue-600 text-white'
                        : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                    7 дней
                </button>
                <button wire:click="setPeriod(30)" wire:loading.attr="disabled"
                    class="px-3 py-2 text-xs font-medium transition-colors border-l border-gray-200 dark:border-gray-700
                    {{ $this->isPeriodActive(30)
                        ? 'bg-blue-600 text-white'
                        : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                    Месяц
                </button>
                <button wire:click="setPeriod(180)" wire:loading.attr="disabled"
                    class="px-3 py-2 text-xs font-medium transition-colors border-l border-gray-200 dark:border-gray-700
                    {{ $this->isPeriodActive(180)
                        ? 'bg-blue-600 text-white'
                        : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                    Полгода
                </button>
                <button wire:click="setPeriod(365)" wire:loading.attr="disabled"
                    class="px-3 py-2 text-xs font-medium transition-colors border-l border-gray-200 dark:border-gray-700
                    {{ $this->isPeriodActive(365)
                        ? 'bg-blue-600 text-white'
                        : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700' }}">
                    Год
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="stat-card dark:bg-gray-800 dark:border-gray-700">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Всего действий</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($totalActions) }}</p>
            <div class="mt-2 h-1 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full bg-blue-500 rounded-full" style="width: 100%"></div>
            </div>
        </div>
        <div class="stat-card dark:bg-gray-800 dark:border-gray-700">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Активных пользователей</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($activeUsersCount) }}</p>
            <div class="mt-2 h-1 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $activeUsersCount > 0 ? 100 : 0 }}%"></div>
            </div>
        </div>
        <div class="stat-card dark:bg-gray-800 dark:border-gray-700">
            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Среднее на пользователя</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($averageActions, 1) }}</p>
            <div class="mt-2 h-1 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                <div class="h-full bg-amber-500 rounded-full" style="width: {{ $averageActions > 0 ? min(($averageActions / max($totalActions, 1)) * 100 * $activeUsersCount, 100) : 0 }}%"></div>
            </div>
        </div>
    </div>

    <!-- Daily Activity Chart -->
    @if($chartData->isNotEmpty())
        <div class="card dark:bg-gray-800 dark:border-gray-700 mb-6">
            <div class="card-header dark:border-gray-700">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Активность по дням</h3>
            </div>
            <div class="card-body">
                <div class="flex items-end gap-1 h-32 sm:h-40">
                    @foreach($chartData as $item)
                        @php
                            $heightPercent = $maxChartValue > 0 ? ($item['count'] / $maxChartValue) * 100 : 0;
                            $barClass = $item['count'] > 0
                                ? 'bg-blue-500 hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-500'
                                : 'bg-gray-200 dark:bg-gray-700';
                        @endphp
                        <div class="flex-1 flex flex-col items-center justify-end group relative" title="{{ $item['date'] }}: {{ $item['count'] }} действий">
                            <span class="mb-1 text-[9px] text-gray-500 dark:text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity absolute -top-4 whitespace-nowrap">
                                {{ $item['count'] }}
                            </span>
                            <div class="w-full rounded-t {{ $barClass }} transition-all duration-300" style="height: {{ max($heightPercent, 2) }}%"></div>
                            @if($loop->iteration % 5 === 0 || $loop->last)
                                <span class="mt-1 text-[8px] text-gray-400 dark:text-gray-500 hidden sm:block">{{ $item['date'] }}</span>
                            @else
                                <span class="mt-1 text-[8px] text-gray-400 dark:text-gray-500 sm:hidden">{{ $item['date'] }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Filters Row -->
    <div class="card dark:bg-gray-800 dark:border-gray-700 mb-6">
        <div class="card-body">
            <div class="flex flex-col sm:flex-row gap-3 sm:items-end">
                <!-- Office Filter -->
                @if($offices->count() > 1)
                    <div class="flex-1">
                        <label for="office-filter" class="form-label dark:text-gray-300">Офис</label>
                        <select wire:model.live="officeId" id="office-filter"
                            class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2.5">
                            <option value="">Все офисы</option>
                            @foreach($offices as $office)
                                <option value="{{ $office->id }}">{{ $office->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <!-- Action Filter -->
                <div class="flex-1">
                    <label for="action-filter" class="form-label dark:text-gray-300">Тип действия</label>
                    <select wire:model.live="actionFilter" id="action-filter"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2.5">
                        <option value="all">Все действия</option>
                        <option value="create">Создание</option>
                        <option value="update">Редактирование</option>
                        <option value="delete">Удаление</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card dark:bg-gray-800 dark:border-gray-700">
        <div class="card-header dark:border-gray-700">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider">
                Таблица лидеров
                @if($users->isNotEmpty())
                    <span class="ml-2 text-xs font-normal text-gray-500 dark:text-gray-400">({{ $users->count() }})</span>
                @endif
            </h3>
        </div>
        <div class="card-body p-0">
            @if($users->isEmpty())
                <div class="p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-200">Нет данных за выбранный период</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Попробуйте изменить период или фильтры.</p>
                </div>
            @else
                <div class="table-wrapper">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider w-12">
                                    Место
                                </th>
                                <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Пользователь
                                </th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Всего
                                </th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden sm:table-cell">
                                    Создано
                                </th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden sm:table-cell">
                                    Изменено
                                </th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden sm:table-cell">
                                    Удалено
                                </th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden md:table-cell">
                                    Назначено
                                </th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden lg:table-cell">
                                    Сотрудники
                                </th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden lg:table-cell">
                                    Оборудование
                                </th>
                                <th scope="col" class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden lg:table-cell">
                                    Прочее
                                </th>
                                <th scope="col" class="px-3 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider hidden md:table-cell">
                                    Последняя активность
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($users as $index => $user)
                                @php
                                    $rank = $index + 1;
                                    $userEntityStats = $entityStats->get($user->id, collect());
                                    $employeeCount = ($userEntityStats->get('employees', 0)) + ($userEntityStats->get('employee', 0));
                                    $hardwareCount = ($userEntityStats->get('hardware', 0)) + ($userEntityStats->get('hardwares', 0));
                                    $otherCount = ($userEntityStats->get('printers', 0))
                                        + ($userEntityStats->get('printer', 0))
                                        + ($userEntityStats->get('cartridges', 0))
                                        + ($userEntityStats->get('cartridge', 0));
                                    $maxActions = $users->first()->total_actions ?: 1;
                                    $progressPercent = ($user->total_actions / $maxActions) * 100;
                                @endphp
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <!-- Rank -->
                                    <td class="px-3 py-3 whitespace-nowrap">
                                        @if($rank === 1)
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-amber-100 dark:bg-amber-900/30">
                                                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            </span>
                                        @elseif($rank === 2)
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700">
                                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            </span>
                                        @elseif($rank === 3)
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-900/30">
                                                <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center w-8 h-8 text-sm font-medium text-gray-500 dark:text-gray-400">
                                                {{ $rank }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- User -->
                                    <td class="px-3 py-3">
                                        <div class="flex items-center">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-700 ring-1 ring-gray-200/50 dark:ring-gray-600 dark:bg-gray-700 dark:text-gray-200">
                                                @if($user->avatar)
                                                    <span class="text-lg">{{ $user->avatar }}</span>
                                                @else
                                                    <span class="text-xs font-semibold">{{ mb_substr($user->name, 0, 1) }}</span>
                                                @endif
                                            </div>
                                            <div class="ml-3 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $user->name }}</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $user->login }}</p>
                                            </div>
                                        </div>
                                        <!-- Progress bar -->
                                        <div class="mt-2 h-1.5 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden max-w-[200px]">
                                            <div class="h-full bg-blue-500 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
                                        </div>
                                    </td>

                                    <!-- Total Actions -->
                                    <td class="px-3 py-3 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                            {{ number_format($user->total_actions) }}
                                        </span>
                                    </td>

                                    <!-- Creates -->
                                    <td class="px-3 py-3 whitespace-nowrap text-center hidden sm:table-cell">
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ number_format($user->creates) }}</span>
                                    </td>

                                    <!-- Updates -->
                                    <td class="px-3 py-3 whitespace-nowrap text-center hidden sm:table-cell">
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ number_format($user->updates) }}</span>
                                    </td>

                                    <!-- Deletes -->
                                    <td class="px-3 py-3 whitespace-nowrap text-center hidden sm:table-cell">
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ number_format($user->deletes) }}</span>
                                    </td>

                                    <!-- Assignments -->
                                    <td class="px-3 py-3 whitespace-nowrap text-center hidden md:table-cell">
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ number_format($user->assignments) }}</span>
                                    </td>

                                    <!-- Entity: Employees -->
                                    <td class="px-3 py-3 whitespace-nowrap text-center hidden lg:table-cell">
                                        @if($employeeCount > 0)
                                            <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400">{{ $employeeCount }}</span>
                                        @else
                                            <span class="text-xs text-gray-400 dark:text-gray-600">—</span>
                                        @endif
                                    </td>

                                    <!-- Entity: Hardware -->
                                    <td class="px-3 py-3 whitespace-nowrap text-center hidden lg:table-cell">
                                        @if($hardwareCount > 0)
                                            <span class="text-xs font-medium text-blue-600 dark:text-blue-400">{{ $hardwareCount }}</span>
                                        @else
                                            <span class="text-xs text-gray-400 dark:text-gray-600">—</span>
                                        @endif
                                    </td>

                                    <!-- Entity: Other (printers + cartridges) -->
                                    <td class="px-3 py-3 whitespace-nowrap text-center hidden lg:table-cell">
                                        @if($otherCount > 0)
                                            <span class="text-xs font-medium text-purple-600 dark:text-purple-400">{{ $otherCount }}</span>
                                        @else
                                            <span class="text-xs text-gray-400 dark:text-gray-600">—</span>
                                        @endif
                                    </td>

                                    <!-- Last Activity -->
                                    <td class="px-3 py-3 whitespace-nowrap text-right hidden md:table-cell">
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $user->last_activity ? \Carbon\Carbon::parse($user->last_activity)->diffForHumans() : '—' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
