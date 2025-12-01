<div class="item-product row row-cols-1 row-cols-md-2 g-3">
    @foreach ($products as $product)
        <div class="col">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text text-muted">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <input type="hidden" name="id_product" class="id_product" value="{{ $product->id }}" data-price="{{ $product->price }}">
                    <button type="button" class="btn btn-success btn-add">Tambah</button>
                </div>
            </div>
        </div>
    @endforeach
</div>
