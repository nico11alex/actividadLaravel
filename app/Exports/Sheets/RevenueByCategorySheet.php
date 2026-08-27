<?php

namespace App\Exports\Sheets;

use App\Models\OrderItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RevenueByCategorySheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return OrderItem::whereHas('order', fn($q) => $q->where('status', 'completed'))
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as categoria')
            ->selectRaw('SUM(order_items.subtotal) as ingresos')
            ->selectRaw('SUM(order_items.quantity) as unidades_vendidas')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('ingresos')
            ->get();
    }

    public function headings(): array
    {
        return ['Categoría', 'Ingresos', 'Unidades Vendidas'];
    }

    public function title(): string
    {
        return 'Ingresos por Categoría';
    }
}
