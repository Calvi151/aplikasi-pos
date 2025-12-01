@extends('template.layout')

@section('content')
<div class="container">

    <h2>Tambah / Update Gambar Produk</h2>

    <p><b>Nama Produk:</b> {{ $product->name }}</p>

    @if($product->image)
        <p>Gambar sekarang:</p>
        <img src="{{ asset('product/'.$product->image) }}" width="200">
    @endif

    <form action="{{ route('product.image.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Upload Gambar Baru</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>

</div>
@endsection
