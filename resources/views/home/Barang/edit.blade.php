@extends('layouts.master')
@section('content')
    <h2>Edit Data Barang</h2>

    <div class="content-wrapper">
        <form action="{{ route('Barang.update', $Barang->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="" class="form-label">Barang</label>
                <input type="text" class="form-control" name="nama_barang" id="" placeholder=""
                    value="{{ $Barang->nama_barang }}" />
                @error('nama_barang')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">harga</label>
                <input type="number" class="form-control" name="harga" id="" placeholder=""
                    value="{{ $Barang->harga }}" />
                @error('harga')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">stok</label>
                <input type="number" class="form-control" name="stok" id="" placeholder=""
                    value="{{ $Barang->stok }}" />
                @error('stok')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">diskon</label>
                <input type="number" class="form-control" name="diskon" id="" placeholder=""
                    value="{{ $Barang->diskon }}" />
                @error('diskon')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-face-dizzy"></i>Submit</button>
            <a class="btn btn-warning" href="{{ route('Barang.index') }}">Kembali ke index Barang</a>
    </div>
    </form>
@endsection
