<?php

namespace App\Exports\Sheets;

use App\Models\OrderItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TopProductsSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize
{
    public function collection()
    {
        return OrderItem::whereHas('order', fn($q) => $q->where('status', 'completed'))
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->selectRaw('products.name as producto')
            ->selectRaw('SUM(order_items.quantity) as unidades_vendidas')
            ->selectRaw('SUM(order_items.subtotal) as ingresos_totales')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('unidades_vendidas')
            ->limit(10)
            ->get();
    }

    public function headings(): array
    {
        return ['Producto', 'Unidades Vendidas', 'Ingresos Totales'];
    }

    public function title(): string
    {
        return 'Top 10 Productos';
    }
}
