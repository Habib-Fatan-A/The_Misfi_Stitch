@extends('layouts.master')
@section('content')
    <h2>Edit Data user</h2>

    <div class="content-wrapper">
        <form action="{{ route('User.update', $User->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="" class="form-label">email</label>
                <input type="email" class="form-control" name="email" id="" placeholder=""
                    value="{{ $User->email }}" />
                @error('email')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="" class="form-label">password</label>
                <input type="password" class="form-control" name="password" id="" placeholder=""
                    value="{{ $User->password }}" />
                @error('password')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-face-dizzy"></i>Submit</button>
            <a class="btn btn-warning" href="{{ route('User.index') }}">Kembali ke index User</a>
    </div>
    </form>
@endsection
