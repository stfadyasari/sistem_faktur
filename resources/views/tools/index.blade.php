@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Data Alat</h3>

    <a href="{{ route('tools.create') }}" class="btn btn-primary mb-3">
        Tambah Alat
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th>Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tools as $i => $tool)
            <tr>
                <td>{{ $tools->firstItem() + $i }}</td>
                <td>{{ $tool->name }}</td>
                <td>{{ $tool->category->name }}</td>
                <td>{{ $tool->condition }}</td>
                <td>Rp {{ number_format($tool->fine) }}</td>
                <td>
                    <a href="{{ route('tools.edit', $tool->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('tools.destroy', $tool->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus data?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $tools->links() }}
</div>
@endsection
