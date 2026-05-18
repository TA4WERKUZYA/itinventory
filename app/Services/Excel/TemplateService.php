<?php

declare(strict_types=1);

namespace App\Services\Excel;

class TemplateService
{
    public function __construct(private ExcelWriter $writer) {}

    public function downloadEmployeesTemplate(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $headers = ['Логин', 'ФИО', 'Должность', 'Отдел', 'Телефон', 'Адрес', 'Корпус', 'Кабинет', 'Имя ПК', 'Имя ВМ', 'Сетевая розетка'];
        return $this->writer->writeAndDownload('employees_template.xlsx', [$headers], []);
    }

    public function downloadHardwareTemplate(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $headers = ['Тип', 'Наименование', 'Серийный номер', 'Инвентарный номер', 'Статус', 'Логин сотрудника', 'Описание'];
        return $this->writer->writeAndDownload('hardware_template.xlsx', [$headers], []);
    }
}
