@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<div class="page-header">
    <h1>Crear Nuevo Producto</h1>
</div>

<div class="card" style="max-width: 640px;">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label class="form-label">Nombre del Producto *</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="form-control" placeholder="Ej: MTB Pro X-3000">
            @error('name') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Descripción</label>
            <textarea name="description" rows="4" class="form-control" placeholder="Describe el producto...">{{ old('description') }}</textarea>
            @error('description') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Categoría *</label>
                <select name="category_id" required class="form-control">
                    <option value="">Selecciona una categoría</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Marca *</label>
                <select name="brand_id" required class="form-control">
                    <option value="">Selecciona una marca</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" @selected(old('brand_id') == $brand->id)>{{ $brand->name }}</option>
                    @endforeach
                </select>
                @error('brand_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Precio *</label>
                <input type="number" name="price" step="0.01" value="{{ old('price') }}" required class="form-control" placeholder="0.00">
                @error('price') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Stock *</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" required class="form-control" placeholder="0">
                @error('stock') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Imágenes del Producto</label>
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control" style="padding: 0.5rem;">
            <p class="form-hint">Formatos: JPEG, PNG, WebP — Máx 4MB por imagen. La primera será la imagen principal.</p>
            @error('images.*') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) style="width: auto;">
                Producto Activo
            </label>
        </div>

        <div class="card-footer-actions">
            <button type="submit" class="btn">Guardar Producto</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
