<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = auth()->user()->orders()->whereIn('status',['completed','pending'])->with('orderItems.product')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('is_active',true)->get();
        $productId = request('product_id');
        $product = $productId ? Product::find($productId) : null;
        return view('orders.create', compact('products', 'product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $product = Product::find($request->product_id);

        $validated = $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => [
            'required',
            'integer',
            'min:1',
            function ($attribute, $value, $fail) use ($product) {
                if ($product && $value > $product->stock) {
                        $fail("Lo sentimos, solo quedan {$product->stock} unidades disponibles de este producto.");
                    }
                },
            ],
        ]);

        $order = Order::create([
            'user_id' => auth()->id(),
            'status' => 'pending',
            'total' => 0,

        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'unit_price' => $product->price,
            'subtotal' => $product->price * $validated['quantity'],
        ]);

        $product->decrement('stock', $validated['quantity']);

        $order->total = $order->orderItems()->sum('subtotal');
        $order->save();

        return redirect()->route('orders.show', $order)->with('success', 'Order creada');

    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()){
            abort(403);
        }

        $order->load('orderItems.product');
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        if ($order->user_id !== auth()->id()){
            abort(403);
        }

        $order->load('orderItems.product');
        return view('orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
       
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'No puedes editar una orden que ya fue procesada');
        }

        foreach ($request->items as $itemId => $data) {
            $orderItem = OrderItem::find($itemId);
            $product = $orderItem->product;
            
            $stockDisponible = $product->stock + $orderItem->quantity;
            
            if ($data['quantity'] > $stockDisponible) {
                return back()->with('error', "No hay suficiente stock de {$product->name}. Disponible: {$stockDisponible}");
            }
        }

        foreach ($order->orderItems as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        foreach ($request->items as $itemId => $data) {
            OrderItem::find($itemId)->update([
                'quantity' => $data['quantity'],
                'subtotal' => $data['quantity'] * OrderItem::find($itemId)->unit_price,
            ]);

            $product = Product::find(OrderItem::find($itemId)->product_id);
            $product->decrement('stock', $data['quantity']);
        }

        $order->total = $order->orderItems()->sum('subtotal');
        $order->save();

        return redirect()->route('orders.show', $order)
                    ->with('success', 'Orden actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending'){
            return back()->with('error', 'No puedes cancelar una orden que ya fue procesada');
        }

        foreach ($order->orderItems as $item){
            $item->product->increment('stock', $item->quantity);
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()->route('orders.index')->with('success', 'Orden cancelada');
    }

    public function payment(Order $order)
{
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }
 
    if ($order->status !== 'pending') {
        return back()->with('error', 'Esta orden ya fue pagada');
    }
 
    return view('orders.payment', compact('order'));
}
 
/**
 * Procesar pago simulado
 */
public function processPayment(Request $request, Order $order)
{
    if ($order->user_id !== auth()->id()) {
        abort(403);
    }
 
    $validated = $request->validate([
        'card_number' => 'required|regex:/^\d{16}$/',
        'cvv' => 'required|regex:/^\d{3}$/',
        'expiry' => 'required|regex:/^\d{2}\/\d{2}$/',
    ]);
 
    // Simular respuesta del banco (90% éxito, 10% fallo)
    $success = rand(1, 10) > 1; // 90% de probabilidad
 
    if ($success) {
        // Pago exitoso
        $order->update([
            'status' => 'completed',
        ]);
 
        return redirect()->route('orders.show', $order)
                       ->with('success', '✅ Pago procesado exitosamente. Tu orden está confirmada.');
    } else {
        // Pago rechazado
        return back()->with('error', '❌ Pago rechazado. Intenta nuevamente.');
    }
}
}
