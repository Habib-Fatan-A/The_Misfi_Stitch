@extends('layouts.master')
@section('content')
    <div class="content-wrapper">
        <h2>Tambah Data </h2>
        <form action="{{ route('Jenisbarang.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="" class="form-label">Nama jenis </label>
                <input type="text" class="form-control" name="Jenisbarang" id="" placeholder=""
                    value="{{ old('Jenisbarang') }}" />
                @error('Jenisbarang')
                    <div class="alert alert-danger mt-2">{{ $message }}
                    </div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">submit</button>
            <a class="btn btn-warning" href="{{ route('Jenisbarang.index') }}">kembali ke index barang </a>
        </form>
    </div>
@endsection
