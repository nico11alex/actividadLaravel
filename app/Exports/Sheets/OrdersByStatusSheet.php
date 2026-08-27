<?php

namespace App\Exports\Sheets;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class OrdersByStatusSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return Order::selectRaw('status as estado')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->get();
    }

    public function headings(): array
    {
        return ['Estado', 'Total'];
    }

    public function title(): string
    {
        return 'Órdenes por Estado';
    }
}
