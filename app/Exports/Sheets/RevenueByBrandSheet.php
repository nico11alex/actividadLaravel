<?php

namespace App\Exports\Sheets;

use App\Models\OrderItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RevenueByBrandSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return OrderItem::whereHas('order', fn($q) => $q->where('status', 'completed'))
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->selectRaw('brands.name as marca')
            ->selectRaw('SUM(order_items.subtotal) as ingresos')
            ->selectRaw('SUM(order_items.quantity) as unidades_vendidas')
            ->groupBy('brands.id', 'brands.name')
            ->orderByDesc('ingresos')
            ->get();
    }

    public function headings(): array
    {
        return ['Marca', 'Ingresos', 'Unidades Vendidas'];
    }

    public function title(): string
    {
        return 'Ingresos por Marca';
    }
}
