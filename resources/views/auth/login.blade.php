@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="row justify-content-center"><div class="col-md-5">
<div class="card"><div class="card-body">
<h4>Login SiPustaka</h4>
<form method="POST" action="{{ route('login') }}">
@csrf
<div class="mb-3"><label>Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}">
@error('email')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label>Password</label><input class="form-control" type="password" name="password">
@error('password')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<button class="btn btn-primary">Login</button> <a href="{{ route('register') }}">Daftar</a>
</form></div></div></div></div>
@endsection
