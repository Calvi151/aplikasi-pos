@extends('template.layout')

@section('content')
<div class="container py-4">

    <!-- Judul Halaman -->
    <div class="mb-4">
        <h2 class="fw-bold text-primary border-bottom pb-2">
            Form Pemesanan
        </h2>
    </div>

    <div class="row g-4">

        <!-- Daftar Produk -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Daftar Produk</h5>
                </div>

                <div class="card-body">
                    @include('order.index')
                </div>
            </div>
        </div>

        <!-- Keranjang -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Keranjang</h5>
                </div>

                <div class="card-body">
                    @include('order.cart')
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Script -->
@include('order.script')

@endsection
