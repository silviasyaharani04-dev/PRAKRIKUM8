<x-usermanagement::layouts.master>
    <h1>Hello World</h1>

    <p>Module: {!! config('usermanagement.name') !!}</p>
</x-usermanagement::layouts.master>
@extends('layouts.app')
@section('title','Pengguna')
@section('content')
<h3>Manajemen Pengguna</h3>
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('users.store') }}" class="card card-body mb-4 col-md-8">@csrf
<h5>Tambah User</h5>
<div class="row"><div class="col-md-6 mb-3"><label>Nama</label><input class="form-control" name="name" value="{{ old('name') }}">@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="col-md-6 mb-3"><label>Email</label><input class="form-control" type="email" name="email" value="{{ old('email') }}">@error('email')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="col-md-4 mb-3"><label>Password</label><input class="form-control" type="password" name="password">@error('password')<div class="text-danger small">{{ $message }}</div>@enderror</div>
<div class="col-md-4 mb-3"><label>Konfirmasi</label><input class="form-control" type="password" name="password_confirmation"></div>
<div class="col-md-4 mb-3"><label>Role</label><select class="form-control" name="role"><option value="user">user</option><option value="admin">admin</option></select>@error('role')<div class="text-danger small">{{ $message }}</div>@enderror</div></div>
<button class="btn btn-primary">Tambah</button></form>
<table class="table table-bordered table-striped"><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead><tbody>
@foreach($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td><td>
<form method="POST" action="{{ route('users.update',$user) }}" class="row g-2 align-items-end">@csrf @method('PUT')
<div class="col"><input class="form-control form-control-sm" name="name" value="{{ $user->name }}"></div><div class="col"><input class="form-control form-control-sm" name="email" value="{{ $user->email }}"></div>
<div class="col"><select class="form-control form-control-sm" name="role"><option value="admin" @selected($user->role==='admin')>admin</option><option value="user" @selected($user->role==='user')>user</option></select></div>
<input type="hidden" name="password"><input type="hidden" name="password_confirmation">
<div class="col-auto"><button class="btn btn-warning btn-sm">Ubah</button></div></form>
@if(! $user->is(auth()->user()))<form method="POST" action="{{ route('users.destroy',$user) }}" onsubmit="return confirm('Hapus user ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm mt-1">Hapus</button></form>@endif
</td></tr>@endforeach
</tbody></table>{{ $users->links() }}
@endsection
