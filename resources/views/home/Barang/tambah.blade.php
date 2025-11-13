@extends('layouts.master')
@section('content')
    <div class="content-wrapper">
        <h2>Tambah Data </h2>
        <form action="{{ route('Barang.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="" class="form-label">Nama barang </label>
                <input type="text" class="form-control" name="nama_barang" id="" placeholder="Masukan Nama Barang"
                    value="{{ old('nama_barang') }}" />
                @error('nama_barang')
                    <div class="alert alert-danger mt-2">{{ $message }}
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Harga </label>
                <input type="number" class="form-control" name="harga" id="" placeholder="Masukan harga"
                    value="{{ old('harga') }}" />
                @error('harga')
                    <div class="alert alert-danger mt-2">{{ $message }}
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Stok</label>
                <input type="number" class="form-control" name="stok" id="" placeholder="Tentukan Stok"
                    value="{{ old('stok') }}" />
                @error('stok')
                    <div class="alert alert-danger mt-2">{{ $message }}
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Diskon</label>
                <input type="number" class="form-control" name="diskon" id="" placeholder="Tentukan Diskon"
                    value="{{ old('diskon') }}" />
                @error('diskon')
                    <div class="alert alert-danger mt-2">{{ $message }}
                    </div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">Submit</button>
            <a class="btn btn-warning" href="{{ route('Barang.index') }}">Kembali ke index barang </a>
        </form>
    </div>
@endsection
