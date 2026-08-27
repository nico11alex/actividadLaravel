@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="page-header">
    <h1>Productos</h1>
    <a href="{{ route('admin.products.create') }}" class="btn">+ Nuevo Producto</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Marca</th>
                    <th class="text-right">Precio</th>
                    <th>Stock</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->brand->name }}</td>
                        <td class="text-right">${{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm">Ver</a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-secondary btn-sm">Editar</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="color: #8A9AB5;">No hay productos</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer-actions">
        {{ $products->links() }}
    </div>
</div>
@endsection
