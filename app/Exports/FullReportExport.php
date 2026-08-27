<?php

namespace App\Exports;

use App\Exports\Sheets\MonthlyRevenueSheet;
use App\Exports\Sheets\DailyRevenueSheet;
use App\Exports\Sheets\RevenueByCategorySheet;
use App\Exports\Sheets\RevenueByBrandSheet;
use App\Exports\Sheets\TopProductsSheet;
use App\Exports\Sheets\OrdersByStatusSheet;
use App\Exports\Sheets\LowStockSheet;
use App\Exports\Sheets\ProductsByCategorySheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class FullReportExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new MonthlyRevenueSheet(),
            new DailyRevenueSheet(),
            new RevenueByCategorySheet(),
            new RevenueByBrandSheet(),
            new TopProductsSheet(),
            new OrdersByStatusSheet(),
            new LowStockSheet(),
            new ProductsByCategorySheet(),
        ];
    }
}
