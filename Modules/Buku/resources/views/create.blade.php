@extends('layouts.app')
@section('title','Tambah Buku')
@section('content')
<h3>Tambah Buku</h3>
<form method="POST" action="{{ route('buku.store') }}" class="col-md-6">@csrf
@foreach(['judul'=>'Judul','penulis'=>'Penulis','penerbit'=>'Penerbit','tahun_terbit'=>'Tahun Terbit','stok'=>'Stok'] as $name=>$label)
<div class="mb-3"><label>{{ $label }}</label><input class="form-control" name="{{ $name }}" type="{{ in_array($name,['tahun_terbit','stok'])?'number':'text' }}" value="{{ old($name) }}">@error($name)<div class="text-danger small">{{ $message }}</div>@enderror</div>
@endforeach
<button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="{{ route('buku.index') }}">Batal</a>
</form>
@endsection
