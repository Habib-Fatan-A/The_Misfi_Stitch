@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Struk Detail Penjualan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('Detailpenjualan.index') }}">Data Penjualan</a></li>
                        <li class="breadcrumb-item active">Struk</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white text-center">
                            <h4 class="m-0">THE_MISFI_STITCH</h4>
                            <small>Jl. Merdeka No. 123, Bandung</small>
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <p><strong>No. Transaksi:</strong> {{ $penjualan->kode_penjualan }}</p>
                                    <p><strong>Tanggal:</strong> {{ $penjualan->tanggal }}</p>
                                </div>
                                <div class="text-right">
                                    <p><strong>Kasir:</strong> {{ $penjualan->kasir }}</p>
                                </div>
                            </div>

                            <table class="table table-bordered">
                                <thead class="text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($penjualan->detailpenjualan as $d)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $d->barang->nama_barang }}</td>
                                        <td class="text-end">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $d->jumlah }}</td>
                                        <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="mt-4">
                                <div class="d-flex justify-content-between">
                                    <strong>Total:</strong>
                                    <strong>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Bayar:</span>
                                    <span>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Kembalian:</span>
                                    <span>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <hr>
                            <div class="text-center mt-3">
                                <p>Terima kasih telah berbelanja!</p>
                                <p><small>Barang yang sudah dibeli tidak dapat dikembalikan.</small></p>
                            </div>
                        </div>

                        <div class="card-footer text-center">
                            <button class="btn btn-success" onclick="window.print()">
                                <i class="fa fa-print"></i> Cetak Struk
                            </button>
                            <a href="{{ route('Detailpenjualan.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
