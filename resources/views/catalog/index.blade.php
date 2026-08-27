@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
<div class="page-header">
    <h1>Catálogo de Bicicletas</h1>
</div>

<div class="grid">
    @forelse($products as $product)
        <div class="card" style="display: flex; flex-direction: column;">
            <div class="card-image" style="height: 220px; flex-shrink: 0;">
                @if($product->primaryImage)
                    <img src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" style="object-fit: contain; padding: 10px;">
                @else
                    <span style="color: #8A9AB5;">Sin imagen</span>
                @endif
            </div>

            <p class="card-category">{{ $product->category->name }}</p>
            <h3 class="card-title">{{ $product->name }}</h3>
            <p class="card-brand">{{ $product->brand->name }}</p>
            <p class="card-description">{{ Str::limit($product->description, 80) }}</p>

            <div class="card-footer">
                <span class="card-price">${{ number_format($product->price, 0, ',', '.') }}</span>
                <span class="badge @if($product->stock > 0) badge-completed @else badge-pending @endif">
                    {{ $product->stock > 0 ? 'En stock' : 'Agotado' }}
                </span>
            </div>

            <a href="{{ route('catalog.show', $product) }}" class="btn" style="width: 100%; text-align: center; margin-top: auto;">Ver Detalle</a>
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-state-icon">
                <svg viewBox="0 0 24 24" width="24" height="24" stroke="#8A9AB5" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M16 16s-1.5-2-4-2-4 2-4 2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
            </div>
            <h3>Sin productos disponibles</h3>
            <p>No hay bicicletas en este momento. Vuelve pronto.</p>
        </div>
    @endforelse
</div>

<div style="margin-top: 2rem;">
    {{ $products->links() }}
</div>
@endsection
