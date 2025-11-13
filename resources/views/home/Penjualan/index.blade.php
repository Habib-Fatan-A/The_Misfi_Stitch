@extends('layouts.master')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">penjualan</h1>
                        <a class="btn btn-primary" href="{{ route('Penjualan.create') }}"> <i class="fa-solid fa-circle-plus"></i>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-file-plus-fill" viewBox="0 0 16 16">
                                <path
                                    d="M12 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M8.5 6v1.5H10a.5.5 0 0 1 0 1H8.5V10a.5.5 0 0 1-1 0V8.5H6a.5.5 0 0 1 0-1h1.5V6a.5.5 0 0 1 1 0" />
                            </svg> tambah</a>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Sample Table</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal Penjualan</th>
                                            <th>Nama Barang</th>
                                            <th>Nama Pembeli</th>
                                            <th>Total Harga</th>
                                            <th>Nama Kasir</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($Penjualan as $P)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $P->tanggal_penjualan }}</td>
                                                <td>{{ $P->barang->nama_barang }}</td>
                                                <td>{{ $P->nama_pembeli }}</td>
                                                <td>{{ $P->total_harga }}</td>
                                                <td>{{ $P->User->nama }}</td>
                                                <td>
    <a class="btn btn-success" target="_blank"
        href="{{ route('Penjualan.cetak', $P->id) }}">
        <i class="fa fa-print"></i> Cetak Struk
    </a>
    <a class="btn btn-danger" onclickf="return confirm('Yakin ingin hapus?')"
        href="{{ route('Penjualan.destroy', $P->id) }}">
        <i class="fa fa-trash"></i> Hapus
    </a>
</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
