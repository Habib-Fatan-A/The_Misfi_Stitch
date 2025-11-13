@extends('layouts.master')
@section('content')
    <h2>Edit Data Kasir</h2>

    <div class="content-wrapper">
        <form action="{{ route('Jenisbarang.update', $Jenisbarang->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="" class="form-label">Nama jenis</label>
                <input type="text" class="form-control" name="Jenisbarang" id="" placeholder=""
                    value="{{ $Jenisbarang->Jenisbarang }}" />
                @error('Jenisbarang')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-face-dizzy"></i>Submit</button>
            <a class="btn btn-warning" href="{{ route('Jenisbarang.index') }}">Kembali ke index Kasir</a>
    </div>
    </form>
@endsection
