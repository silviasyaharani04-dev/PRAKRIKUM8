@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<h3>Selamat datang, {{ auth()->user()->name }}</h3>
<p>Role: <strong>{{ auth()->user()->role }}</strong></p>
<div class="row g-3">
<div class="col-md-4"><div class="card"><div class="card-body"><h5>Data Buku</h5><a class="btn btn-primary" href="{{ route('buku.index') }}">Buka</a></div></div></div>
<div class="col-md-4"><div class="card"><div class="card-body"><h5>Peminjaman</h5><a class="btn btn-primary" href="{{ route('peminjaman.index') }}">Buka</a></div></div></div>
@if(auth()->user()->role === 'admin')
<div class="col-md-4"><div class="card"><div class="card-body"><h5>User Management</h5><a class="btn btn-primary" href="{{ route('users.index') }}">Buka</a></div></div></div>
@endif
</div>
@endsection
