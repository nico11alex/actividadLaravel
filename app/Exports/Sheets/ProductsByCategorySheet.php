<?php

namespace App\Exports\Sheets;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProductsByCategorySheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return Category::withCount('products')
            ->orderByDesc('products_count')
            ->get(['name', 'products_count']);
    }

    public function headings(): array
    {
        return ['Categoría', 'Total Productos'];
    }

    public function title(): string
    {
        return 'Productos por Categoría';
    }
}
