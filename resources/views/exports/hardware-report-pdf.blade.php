<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Отчет по оборудованию - {{ $office->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; line-height: 1.4; color: #374151; background: #fff; padding: 30px; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 12px; margin-bottom: 20px; }
        .header h1 { font-size: 18px; color: #111827; font-weight: bold; }
        .header p { color: #6b7280; font-size: 10px; margin-top: 3px; }
        .stats { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 20px; }
        .stat-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; text-align: center; }
        .stat-value { font-size: 18px; font-weight: bold; color: #111827; }
        .stat-label { font-size: 9px; color: #6b7280; margin-top: 2px; text-transform: uppercase; }
        .section-title { font-size: 12px; font-weight: bold; color: #374151; margin-bottom: 8px; padding-bottom: 4px; border-bottom: 1px solid #e5e7eb; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th, td { padding: 6px 8px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f3f4f6; font-weight: 600; color: #4b5563; position: sticky; top: 0; }
        .badge { display: inline-block; padding: 1px 6px; border-radius: 9999px; font-size: 9px; font-weight: 600; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-yellow { background: #fef3c7; color: #92400e; }
        .badge-gray { background: #f3f4f6; color: #4b5563; }
        .footer { margin-top: 30px; padding-top: 10px; border-top: 1px solid #e5e7eb; font-size: 9px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Отчет по оборудованию</h1>
        <p>{{ $office->name }} &middot; Сформировано: {{ now()->format('d.m.Y H:i') }} &middot; Всего: {{ $stats['total'] }} единиц</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Всего</div>
        </div>
        <div class="stat-box">
            <div class="stat-value" style="color: #059669;">{{ $stats['assigned'] }}</div>
            <div class="stat-label">Назначено</div>
        </div>
        <div class="stat-box">
            <div class="stat-value" style="color: #2563eb;">{{ $stats['available'] }}</div>
            <div class="stat-label">Свободно</div>
        </div>
        <div class="stat-box">
            <div class="stat-value" style="color: #d97706;">{{ $stats['repair'] }}</div>
            <div class="stat-label">В ремонте</div>
        </div>
        <div class="stat-box">
            <div class="stat-value" style="color: #6b7280;">{{ $stats['decommissioned'] }}</div>
            <div class="stat-label">Списано</div>
        </div>
    </div>

    <div class="section-title">Список оборудования</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Название</th>
                <th>Тип</th>
                <th>Серийный номер</th>
                <th>Инв. номер</th>
                <th>Статус</th>
                <th>Сотрудник</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hardware as $i => $hw)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $hw->name }}</td>
                    <td>{{ $hw->type }}</td>
                    <td>{{ $hw->serial_number }}</td>
                    <td>{{ $hw->inventory_number }}</td>
                    <td>
                        <span class="badge {{ match($hw->status) { 'active' => 'badge-green', 'available' => 'badge-blue', 'repair' => 'badge-yellow', default => 'badge-gray' } }">
                            {{ $hw->status_label }}
                        </span>
                    </td>
                    <td>{{ $hw->employee->full_name ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Сформировано системой IT invent &middot; {{ now()->format('d.m.Y') }}
    </div>
</body>
</html>
