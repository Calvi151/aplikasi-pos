@extends('template.layout') <!-- pakai layout print khusus -->

@section('content')
<style>
  /* Saat print, sembunyikan semua kecuali konten invoice untuk hasil cetak bersih */
  @media print {
    body * { visibility: hidden; }
    #invoice-content, #invoice-content * { visibility: visible; }
    #invoice-content { position: absolute; left: 0; top: 0; width: 100%; }
  }
  /* Untuk tampilan layar, sembunyikan sidebar agar preview lebih bersih (opsional) */
  @media screen {
    .app-sidebar { display: none; }
    .app-header { display: none; }
    .app-main { margin-left: 0 !important; }
  }
</style>

<div class="container mt-4">
  <div class="card" id="invoice-content">
    <div class="card-body">
      <h4>Invoice: {{ $order->invoice }}</h4>
      <p><strong>Pelanggan:</strong> {{ $order->member->name ?? '-' }}</p>
      <p><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>

      <table class="table table-bordered table-sm mt-3">
        <thead class="table-light">
          <tr>
            <th>Produk</th>
            <th width="60">Qty</th>
            <th width="120">Harga</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order->details as $d)
          <tr>
            <td>{{ $d->product->name ?? 'Produk Tidak Ditemukan' }}</td>
            <td>{{ $d->quantity }}</td>
            <td>{{ number_format($d->price, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
        <tfoot class="table-light">
          <tr>
            <td colspan="2" class="text-end"><strong>Total</strong></td>
            <td><strong>{{ number_format($order->total, 0, ',', '.') }}</strong></td>
          </tr>
        </tfoot>
      </table>

      <div class="mt-3" id="action-buttons">
        <a href="{{ url('order') }}" class="btn btn-secondary btn-sm">Kembali</a>
        <button id="print-now" class="btn btn-primary btn-sm">Print</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
document.addEventListener("DOMContentLoaded", function() {
  // Cetak dengan membuka jendela baru berisi hanya konten invoice.
  function printInvoice() {
    const container = document.getElementById('invoice-content')
    if (!container) return window.print()

    const html = `
      <html>
      <head>
        <meta charset="utf-8">
        <title>Invoice</title>
        <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">
        <style>
          body { font-family: Arial, Helvetica, sans-serif; color: #000; }
          .table { width: 100%; border-collapse: collapse; }
          .table td, .table th { border: 1px solid #666; padding: 6px; }
        </style>
      </head>
      <body>
        ${container.innerHTML}
      </body>
      </html>
    `

    const w = window.open('', '_blank')
    w.document.open()
    w.document.write(html)
    w.document.close()
    // beri waktu agar style dimuat
    setTimeout(() => { w.print(); /* w.close(); */ }, 500)
  }

  // otomatis panggil printInvoice setelah 500ms
  setTimeout(printInvoice, 500)

  const btn = document.getElementById('print-now');
  if (btn) btn.addEventListener('click', printInvoice);
});
</script>
@endpush
