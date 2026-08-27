@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="page-header">
    <h1>Editar Producto</h1>
</div>

<div class="card" style="max-width: 720px;">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Nombre del Producto *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="form-control" placeholder="Ej: MTB Pro X-3000">
            @error('name') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Descripción</label>
            <textarea name="description" rows="4" class="form-control" placeholder="Describe el producto...">{{ old('description', $product->description) }}</textarea>
            @error('description') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Categoría *</label>
                <select name="category_id" required class="form-control">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Marca *</label>
                <select name="brand_id" required class="form-control">
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
                @error('brand_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Precio *</label>
                <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}" required class="form-control" placeholder="0.00">
                @error('price') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Stock *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="form-control" placeholder="0">
                @error('stock') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Existing Images --}}
        @if($product->images->isNotEmpty())
            <div class="form-group">
                <label class="form-label">Imágenes Actuales</label>
                <div class="image-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px; margin-top: 8px;">
                    @foreach($product->images as $image)
                        <div class="image-card" style="position: relative; border-radius: 8px; overflow: hidden; border: 2px solid {{ $image->is_primary ? 'var(--blue)' : 'var(--gray-light)' }};">
                            <img src="{{ $image->url }}" alt="" style="width: 100%; height: 120px; object-fit: cover; display: block;">
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.6); padding: 6px 8px; display: flex; align-items: center; justify-content: space-between;">
                                <label style="color: white; font-size: 0.7rem; cursor: pointer; display: flex; align-items: center; gap: 4px; margin: 0;">
                                    <input type="radio" name="primary_image_id" value="{{ $image->id }}" @checked($image->is_primary) style="width: auto; margin: 0;">
                                    Principal
                                </label>
                                <label style="color: #FCA5A5; font-size: 0.7rem; cursor: pointer; display: flex; align-items: center; gap: 3px; margin: 0;">
                                    <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" style="width: auto; margin: 0;">
                                    Eliminar
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="form-hint">Selecciona "Principal" para definir la imagen destacada. Marca las que quieras eliminar.</p>
            </div>
        @endif

        <div class="form-group">
            <label class="form-label">Agregar Nuevas Imágenes</label>
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control" style="padding: 0.5rem;">
            <p class="form-hint">Formatos: JPEG, PNG, WebP — Máx 4MB por imagen.</p>
            @error('images.*') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="card-footer-actions">
            <button type="submit" class="btn">Guardar Cambios</button>
            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
