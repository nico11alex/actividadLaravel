@extends('layouts.app')

@section('title', $product->name)

@section('content')
<a href="{{ route('admin.products.index') }}" class="back-link">← Volver</a>

<div class="product-grid">
    <div>
        <div class="card">
            <div class="product-image" style="height: 320px;">
                @if($product->primaryImage)
                    <img id="mainImage" src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" style="object-fit: contain; padding: 10px;">
                @else
                    <span style="color: #8A9AB5;">Sin imagen</span>
                @endif
            </div>
        </div>

        @if($product->images->count() > 1)
            <div class="image-thumbs" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 8px;">
                @foreach($product->images as $image)
                    <div class="thumb" style="border-radius: 6px; overflow: hidden; border: 2px solid {{ $image->is_primary ? 'var(--blue)' : 'var(--gray-light)' }}; height: 70px; cursor: pointer;"
                         onclick="document.getElementById('mainImage').src='{{ $image->url }}';">
                        <img src="{{ $image->url }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="card">
        <h1 class="product-title" style="margin-bottom: 0.25rem;">{{ $product->name }}</h1>
        <p class="product-brand">{{ $product->category->name }} • {{ $product->brand->name }}</p>

        <div class="product-price-box">
            <p class="availability-label">PRECIO</p>
            <p class="product-price">${{ number_format($product->price, 0, ',', '.') }}</p>
        </div>

        <div class="product-availability">
            <p class="availability-label">DESCRIPCIÓN</p>
            <p>{{ $product->description ?? 'Sin descripción' }}</p>
        </div>

        <div class="form-row" style="margin-bottom: 1.25rem;">
            <div class="product-availability">
                <p class="availability-label">STOCK</p>
                <p style="font-size: 1.5rem; font-weight: 900;">{{ $product->stock }}</p>
            </div>
            <div class="product-availability">
                <p class="availability-label">ESTADO</p>
                <p style="font-weight: 900; color: {{ $product->is_active ? '#2E7D32' : '#DC2626' }};">{{ $product->is_active ? 'Activo' : 'Inactivo' }}</p>
            </div>
        </div>

        <div class="card-footer-actions" style="margin-top: 0;">
            <a href="{{ route('admin.products.edit', $product) }}" class="btn">Editar</a>
            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="flex: 1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" style="width: 100%;" onclick="return confirm('¿Eliminar?')">Eliminar</button>
            </form>
        </div>
    </div>
</div>
@endsection
