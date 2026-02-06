@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Alat</h3>

    <form action="{{ route('tools.update', $tool->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category_id" class="form-control" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $tool->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nama Alat</label>
            <input type="text" name="name" value="{{ $tool->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kondisi</label>
            <input type="text" name="condition" value="{{ $tool->condition }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Denda</label>
            <input type="number" name="fine" value="{{ $tool->fine }}" class="form-control" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('tools.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
