<?php

namespace App\Exports\Sheets;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LowStockSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return Product::where('is_active', true)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get(['name', 'stock']);
    }

    public function headings(): array
    {
        return ['Producto', 'Stock'];
    }

    public function title(): string
    {
        return 'Stock Bajo';
    }
}
