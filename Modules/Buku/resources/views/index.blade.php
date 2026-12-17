<x-buku::layouts.master>
    <h1>Hello World</h1>

    <p>Module: {!! config('buku.name') !!}</p>
</x-buku::layouts.master>
@extends('layouts.app')
@section('title','Daftar Buku')
@section('content')
<div class="d-flex justify-content-between mb-3">
<h3>Daftar Buku</h3>
@if(auth()->user()->role === 'admin')<a class="btn btn-primary" href="{{ route('buku.create') }}">Tambah Buku</a>@endif
</div>
<form class="row mb-3"><div class="col-md-4"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari judul, penulis, penerbit"></div><div class="col-md-2"><button class="btn btn-secondary">Cari</button></div></form>
<table class="table table-bordered table-striped"><thead><tr><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Stok</th>@if(auth()->user()->role==='admin')<th>Aksi</th>@endif</tr></thead><tbody>
@forelse($bukus as $buku)<tr><td>{{ $buku->judul }}</td><td>{{ $buku->penulis }}</td><td>{{ $buku->penerbit }}</td><td>{{ $buku->tahun_terbit }}</td><td>{{ $buku->stok }}</td>
@if(auth()->user()->role==='admin')<td><a class="btn btn-warning btn-sm" href="{{ route('buku.edit',$buku) }}">Ubah</a><form class="d-inline" method="POST" action="{{ route('buku.destroy',$buku)}}" onsubmit="return confirm('Hapus buku ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td>@endif
</tr>@empty<tr><td colspan="6">Belum ada data buku.</td></tr>@endforelse
</tbody></table>{{ $bukus->links() }}
@endsection
