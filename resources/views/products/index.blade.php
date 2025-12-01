@extends('template.layout')

@section('title', 'Daftar Produk')

@section('content')

<h2 class="mb-4 text-center">Daftar Produk</h2>

<div class="row g-4">
    {{-- BUG FIX: Ubah variabel loop dari $product jadi $item --}}
    @forelse ($product as $item)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                {{-- BUG FIX: Ganti path dari images/product jadi product (sesuai updateImage di controller) --}}
                @if($item->image && file_exists(public_path('product/' . $item->image)))
                    <img src="{{ asset('product/' . $item->image) }}" 
                        class="card-img-top" alt="{{ $item->name }}" 
                        style="height:200px; object-fit:cover;">
                @else
                    <div style="height:200px; background:#f0f0f0; display:flex; align-items:center; justify-content:center;">
                        <span class="text-muted">Tidak ada gambar</span>
                    </div>
                @endif

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $item->name }}</h5>
                    {{-- BUG FIX: Ubah Description jadi description (huruf kecil) --}}
                    <p class="card-text text-muted">{{ $item->description ?? 'Tidak ada deskripsi' }}</p>
                    <p class="mt-auto"><strong>Harga:</strong> Rp{{ number_format($item->price ?? 0, 0, ',', '.') }}</p>
                    
                    {{-- Optional: Tambahkan tombol edit gambar --}}
                    <a href="{{ route('product.image', $item->id) }}" class="btn btn-sm btn-primary mt-2">
                        Edit Gambar
                    </a>
                </div>
            </div>
        </div>
    @empty
        {{-- Handle jika tidak ada produk --}}
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <strong>Belum ada produk.</strong> Silakan tambahkan produk terlebih dahulu.
            </div>
        </div>
    @endforelse
</div>

@endsection

@section('scripts')
<script src="{{ asset('js/cart.js') }}"></script>
@endsection

@section('styles')
<style>
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}
.card .btn {
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.card .btn:hover {
    background-color: #0d6efdcc;
    transform: scale(1.05);
}
</style>
@endsection