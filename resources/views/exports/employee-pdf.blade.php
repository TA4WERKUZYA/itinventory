<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Сотрудник {{ $employee->full_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 12px; line-height: 1.5; color: #374151; background: #fff; padding: 40px; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { font-size: 20px; color: #111827; font-weight: bold; }
        .header p { color: #6b7280; font-size: 11px; margin-top: 4px; }
        .section { margin-bottom: 20px; }
        .section-title { font-size: 13px; font-weight: bold; color: #374151; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 1px solid #e5e7eb; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f9fafb; font-weight: 600; font-size: 11px; color: #6b7280; text-transform: uppercase; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 9999px; font-size: 10px; font-weight: 600; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-gray { background: #f3f4f6; color: #4b5563; }
        .info-grid { display: grid; grid-template-columns: 140px 1fr; gap: 6px 15px; }
        .info-label { font-size: 11px; color: #6b7280; }
        .info-value { font-size: 12px; font-weight: 500; color: #111827; }
        .footer { margin-top: 40px; padding-top: 15px; border-top: 1px solid #e5e7eb; font-size: 10px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $employee->full_name }}</h1>
        <p>Карточка сотрудника &middot; {{ $office->name }} &middot; Сформировано: {{ now()->format('d.m.Y H:i') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Основная информация</div>
        <div class="info-grid">
            <span class="info-label">Логин:</span>
            <span class="info-value">{{ $employee->login }}</span>
            <span class="info-label">Должность:</span>
            <span class="info-value">{{ $employee->position ?? '—' }}</span>
            <span class="info-label">Отдел:</span>
            <span class="info-value">{{ $employee->department ?? '—' }}</span>
            <span class="info-label">Телефон:</span>
            <span class="info-value">{{ $employee->phone ?? '—' }}</span>
            <span class="info-label">Адрес:</span>
            <span class="info-value">{{ $employee->address ?? '—' }}</span>
            <span class="info-label">Корпус:</span>
            <span class="info-value">{{ $employee->building ?? '—' }}</span>
            <span class="info-label">Комната:</span>
            <span class="info-value">{{ $employee->room ?? '—' }}</span>
            <span class="info-label">Имя ПК:</span>
            <span class="info-value">{{ $employee->pc_name ?? '—' }}</span>
            <span class="info-label">Имя ВМ:</span>
            <span class="info-value">{{ $employee->vm_name ?? '—' }}</span>
            <span class="info-label">Сетевой порт:</span>
            <span class="info-value">{{ $employee->network_socket ?? '—' }}</span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Оборудование ({{ $employee->hardware->count() }})</div>
        @if($employee->hardware->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Тип</th>
                        <th>Серийный номер</th>
                        <th>Инв. номер</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($employee->hardware as $hw)
                        <tr>
                            <td>{{ $hw->name }}</td>
                            <td>{{ $hw->type }}</td>
                            <td>{{ $hw->serial_number }}</td>
                            <td>{{ $hw->inventory_number }}</td>
                            <td>
                                <span class="badge {{ match($hw->status) { 'active' => 'badge-green', 'available' => 'badge-blue', 'repair' => 'badge-yellow', default => 'badge-gray' } }">
                                    {{ $hw->status_label }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #9ca3af; font-style: italic;">Нет назначенного оборудования</p>
        @endif
    </div>

    <div class="footer">
        Сформировано системой IT invent &middot; {{ now()->format('d.m.Y') }}
    </div>
</body>
</html>
