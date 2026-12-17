<x-peminjaman::layouts.master>
    <h1>Hello World</h1>

    <p>Module: {!! config('peminjaman.name') !!}</p>
</x-peminjaman::layouts.master>
@extends('layouts.app')
@section('title','Peminjaman')
@section('content')
<h3>Data Peminjaman</h3>
<div id="ajax-alert"></div>
<form id="peminjaman-form" enctype="multipart/form-data" class="card card-body mb-4">
@csrf
<input type="hidden" id="record-id">
<div class="row">
<div class="col-md-6 mb-3"><label>Nama Peminjam</label><input class="form-control" name="nama_peminjam" id="nama_peminjam"><div class="text-danger small" data-error="nama_peminjam"></div></div>
<div class="col-md-6 mb-3"><label>Judul Buku</label><input class="form-control" name="judul_buku" id="judul_buku"><div class="text-danger small" data-error="judul_buku"></div></div>
<div class="col-md-4 mb-3"><label>Tanggal Pinjam</label><input class="form-control" type="date" name="tanggal_pinjam" id="tanggal_pinjam"><div class="text-danger small" data-error="tanggal_pinjam"></div></div>
<div class="col-md-4 mb-3"><label>Tanggal Kembali</label><input class="form-control" type="date" name="tanggal_kembali" id="tanggal_kembali"><div class="text-danger small" data-error="tanggal_kembali"></div></div>
<div class="col-md-4 mb-3"><label>Status</label><select class="form-control" name="status" id="status"><option>Dipinjam</option><option>Dikembalikan</option></select><div class="text-danger small" data-error="status"></div></div>
<div class="col-md-8 mb-3"><label>Bukti (jpg/png/pdf, maks 2 MB)</label><input class="form-control" type="file" name="file" id="file"><div class="text-danger small" data-error="file"></div><div id="current-file"></div></div>
</div>
<button class="btn btn-primary" type="submit" id="submit-button">Simpan Peminjaman</button>
</form>
<table class="table table-bordered table-striped"><thead><tr><th>Nama</th><th>Judul</th><th>Pinjam</th><th>Kembali</th><th>Status</th><th>Bukti</th><th>Aksi</th></tr></thead><tbody id="peminjaman-body">
@foreach($peminjamen as $item)<tr id="row-{{ $item->id }}">
<td>{{ $item->nama_peminjam }}</td><td>{{ $item->judul_buku }}</td><td>{{ $item->tanggal_pinjam }}</td><td>{{ $item->tanggal_kembali ?? '-' }}</td><td>{{ $item->status }}</td>
<td>@if($item->file_path)<a target="_blank" href="{{ Storage::url($item->file_path) }}">Buka file</a>@endif</td>
<td><button class="btn btn-warning btn-sm" onclick='editRow({{ json_encode($item) }})'>Ubah</button> <button class="btn btn-danger btn-sm" onclick="deleteRow({{ $item->id }})">Hapus</button></td></tr>@endforeach
</tbody></table>{{ $peminjamen->links() }}

<script>
const form = document.getElementById('peminjaman-form');
const alertBox = document.getElementById('ajax-alert');

function clearErrors() { document.querySelectorAll('[data-error]').forEach(el => el.textContent=''); }
function showErrors(errors) { clearErrors(); Object.entries(errors).forEach(([key,messages]) => { const el=document.querySelector(`[data-error="${key}"]`); if(el) el.textContent=messages.join(' '); }); }
function editRow(item) {
    document.getElementById('record-id').value=item.id;
    ['nama_peminjam','judul_buku','tanggal_pinjam','tanggal_kembali','status'].forEach(k => document.getElementById(k).value=item[k] ?? '');
    const fileUrl=item.file_url || (item.file_path ? `/storage/${item.file_path}` : '');
    document.getElementById('current-file').innerHTML=fileUrl ? `<a target="_blank" href="${fileUrl}">Bukti saat ini</a>` : '';
    document.getElementById('submit-button').textContent='Ubah Peminjaman';
    clearErrors();
}
async function deleteRow(id) {
    if(!confirm('Hapus peminjaman ini?')) return;
    const response=await fetch(`/peminjaman/${id}`,{method:'DELETE',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'}});
    const result=await response.json();
    if(response.ok){document.getElementById(`row-${id}`)?.remove(); alertBox.innerHTML=`<div class="alert alert-success">${result.message}</div>`;}
    else alertBox.innerHTML='<div class="alert alert-danger">Gagal menghapus data.</div>';
}
form.addEventListener('submit',async function(e){
    e.preventDefault();
    clearErrors();
    const id=document.getElementById('record-id').value;
    const data=new FormData(form);
    let url='/peminjaman';
    let method='POST';
    if(id){ url=`/peminjaman/${id}`; data.append('_method','PUT'); }
    const response=await fetch(url,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},body:data});
    const result=await response.json();
    if(response.status===422){showErrors(result.errors || {}); return;}
    if(!response.ok){alertBox.innerHTML='<div class="alert alert-danger">Terjadi kesalahan pada permintaan.</div>'; return;}
    alertBox.innerHTML=`<div class="alert alert-success">${result.message}</div>`;
    form.reset();
    document.getElementById('record-id').value='';
    document.getElementById('current-file').innerHTML='';
    document.getElementById('submit-button').textContent='Simpan Peminjaman';
    const item=result.data;
    let row=document.getElementById(`row-${item.id}`);
    if(!row){row=document.createElement('tr');row.id=`row-${item.id}`;document.getElementById('peminjaman-body').prepend(row);}
    row.innerHTML=`<td>${item.nama_peminjam}</td><td>${item.judul_buku}</td><td>${item.tanggal_pinjam}</td><td>${item.tanggal_kembali || '-'}</td><td>${item.status}</td><td>${item.file_url ? `<a target="_blank" href="${item.file_url}">Buka file</a>` : ''}</td><td><button type="button" class="btn btn-warning btn-sm" onclick='editRow(${JSON.stringify(item).replaceAll("'","&#39;")})'>Ubah</button> <button type="button" class="btn btn-danger btn-sm" onclick="deleteRow(${item.id})">Hapus</button></td>`;
});
</script>
@endsection
