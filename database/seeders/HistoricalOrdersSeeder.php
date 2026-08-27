<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class HistoricalOrdersSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Obtener usuarios válidos (excluir admin, incluir clientes)
        $users = User::whereDoesntHave('roles', fn($q) => $q->where('name', 'admin'))
                     ->get();

        if ($users->isEmpty()) {
            $this->command?->warn('No hay usuarios clientes. Ejecuta CreateAdminSeeder primero.');
            return;
        }

        // 2. Obtener productos activos
        $products = Product::where('is_active', true)->get();
        if ($products->isEmpty()) {
            $this->command?->warn('No hay productos activos. Ejecuta seeders de catálogo primero.');
            return;
        }

        // 3. Configuración
        $statuses = ['pending', 'completed', 'cancelled'];
        $startDate = Carbon::now()->subMonths(4); // 4 meses atrás
        $totalOrders = 80; // cantidad a crear

        // 4. Limpiar órdenes e items anteriores para idempotencia
        OrderItem::query()->delete();
        Order::query()->delete();

        $created = 0;

        for ($i = 0; $i < $totalOrders; $i++) {
            // Fecha aleatoria en los últimos 120 días
            $date = $startDate->copy()->addDays(rand(0, 120))
                              ->addHours(rand(0, 23))
                              ->addMinutes(rand(0, 59));

            $user = $users->random();
            $product = $products->random();
            $qty = rand(1, 3);
            $unitPrice = $product->price;
            $status = $statuses[array_rand($statuses)];

            // 5. Crear orden
            $order = Order::create([
                'user_id'  => $user->id,
                'status'   => $status,
                'total'    => $unitPrice * $qty,
                'notes'    => null,
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            // 6. Crear order_item (usa subtotal generado por BD)
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'quantity'   => $qty,
                'unit_price' => $unitPrice,
            ]);

            // 7. Ajustar stock solo si completed (evita stock negativo)
            if ($status === 'completed') {
                $newStock = max(0, $product->stock - $qty);
                $product->update(['stock' => $newStock]);
            }

            $created++;
        }

        $this->command?->info("Creadas {$created} órdenes históricas distribuidas en 4 meses.");
    }
}