@php
    $estados = ['pending' => 'Pendiente', 'in_progress' => 'En proceso', 'resolved' => 'Resuelta'];
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Revisá los siguientes errores:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Título</label>
    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $solicitud->title ?? '') }}">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $solicitud->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Categoría</label>
    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
        <option value="">-- Seleccione una categoría --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $solicitud->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Estado</label>
    <select name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach ($estados as $valor => $etiqueta)
            <option value="{{ $valor }}" @selected(old('status', $solicitud->status ?? 'pending') === $valor)>
                {{ $etiqueta }}
            </option>
        @endforeach
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">Guardar</button>
<a href="{{ route('solicitudes.index') }}" class="btn btn-secondary">Cancelar</a>