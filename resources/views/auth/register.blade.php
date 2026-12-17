@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
<div class="card"><div class="card-body">
<h4>Registrasi Anggota</h4>
<form method="POST" action="{{ route('register') }}">
@csrf
<div class="mb-3"><label>Nama</label><input class="form-control" name="name" value="{{ old('name') }}">@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label>Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}">@error('email')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label>Password</label><input class="form-control" type="password" name="password">@error('password')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label>Konfirmasi Password</label><input class="form-control" type="password" name="password_confirmation"></div>
<button class="btn btn-primary">Daftar</button> <a href="{{ route('login') }}">Login</a>
</form></div></div></div></div>
@endsection
