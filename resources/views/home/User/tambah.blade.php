@extends('layouts.master')
@section('content')
    <div class="content-wrapper">
        <h2>Tambah Data </h2>
        <form action="{{ route('User.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="" class="form-label">nama</label>
                <input type="text" class="form-control" name="email" id="" placeholder=""
                    value="{{ old('nama') }}" />
                @error('nama')
                    <div class="alert alert-danger mt-2">{{ $message }}
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="text" class="form-control" name="email" id="" placeholder=""
                    value="{{ old('email') }}" />
                @error('email')
                    <div class="alert alert-danger mt-2">{{ $message }}
                    </div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="" placeholder=""
                    value="{{ old('password') }}" />
                @error('password')
                    <div class="alert alert-danger mt-2">{{ $message }}
                    </div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">submit</button>
            <a class="btn btn-warning" href="{{ route('User.index') }}">kembali ke index barang </a>
        </form>
    </div>
@endsection
