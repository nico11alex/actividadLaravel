@extends('layouts.app')

@section('title', $product->name)

@section('content')
<a href="{{ route('catalog.index') }}" class="back-link">← Volver al catálogo</a>

<div class="product-grid">
    <div>
        <div class="product-image">
            @if($product->primaryImage)
                <img id="mainImage" src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}">
            @else
                <span style="color: #8A9AB5;">Sin imagen</span>
            @endif
        </div>

        @if($product->images->count() > 1)
            <div style="display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap;">
                @foreach($product->images as $image)
                    <div onclick="document.getElementById('mainImage').src='{{ $image->url }}'"
                         style="width: 72px; height: 72px; border-radius: 8px; overflow: hidden; border: 2px solid {{ $image->is_primary ? '#0039A6' : '#E8EDF7' }}; cursor: pointer; background: #F4F6FB;">
                        <img src="{{ $image->url }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div>
        <p class="card-category">{{ $product->category->name }}</p>
        <h1 class="product-title">{{ $product->name }}</h1>
        <p class="product-brand">{{ $product->brand->name }}</p>

        <div class="product-price-box">
            <p class="availability-label">PRECIO</p>
            <p class="product-price">${{ number_format($product->price, 0, ',', '.') }}</p>
        </div>

        <p class="product-description">{{ $product->description }}</p>

        <div class="product-availability">
            <p class="availability-label">DISPONIBILIDAD</p>
            <p class="availability-status @if($product->stock > 0) in-stock @else out-stock @endif">
                {{ $product->stock > 0 ? "En stock ($product->stock disponibles)" : 'Agotado' }}
            </p>
        </div>

        @auth
            @if($product->stock > 0)
                <form action="{{ route('orders.create') }}" method="GET">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 1rem;">Comprar Ahora</button>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn" style="width: 100%; padding: 15px; font-size: 1rem; text-align: center; display: block;">Inicia sesión para comprar</a>
        @endauth
    </div>
</div>
@endsection
