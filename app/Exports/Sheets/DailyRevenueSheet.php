<?php

namespace App\Exports\Sheets;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DailyRevenueSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m-%d') as fecha")
            ->selectRaw('SUM(total) as ingresos')
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();
    }

    public function headings(): array
    {
        return ['Fecha', 'Ingresos'];
    }

    public function title(): string
    {
        return 'Ingresos Diarios';
    }
}
