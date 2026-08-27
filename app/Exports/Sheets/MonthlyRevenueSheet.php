<?php

namespace App\Exports\Sheets;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MonthlyRevenueSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as mes")
            ->selectRaw('SUM(total) as ingresos')
            ->selectRaw('COUNT(*) as ordenes')
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();
    }

    public function headings(): array
    {
        return ['Mes', 'Ingresos', 'Órdenes'];
    }

    public function title(): string
    {
        return 'Ingresos Mensuales';
    }
}
