<?php

namespace Modules\Peminjaman\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Peminjaman\Models\Peminjaman;
use Modules\Peminjaman\Http\Requests\StorePeminjamanRequest;
use Modules\Peminjaman\Http\Requests\UpdatePeminjamanRequest;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peminjamen = Peminjaman::latest()->paginate(5);
        return view('peminjaman::index', compact('peminjamen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peminjaman::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePeminjamanRequest $request)
    {
        $data = $request->validated();
        $data['file_path'] = $request->file('file')->store('peminjaman', 'public');
        unset($data['file']);
        $peminjaman = Peminjaman::create($data);
        return response()->json(['success' => true, 'message' => 'Peminjaman berhasil ditambahkan.', 'data' => $this->payload($peminjaman)], 201);
    }

    /**
     * Show the specified resource.
     */
    public function show(Peminjaman $peminjaman)
    {
        return response()->json(['data' => $this->payload($peminjaman)]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('peminjaman::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePeminjamanRequest $request, Peminjaman $peminjaman)
    {
        $data = $request->validated();
        if ($request->hasFile('file')) {
            if ($peminjaman->file_path) Storage::disk('public')->delete($peminjaman->file_path);
            $data['file_path'] = $request->file('file')->store('peminjaman', 'public');
        }
        unset($data['file']);
        $peminjaman->update($data);
        return response()->json(['success' => true, 'message' => 'Peminjaman berhasil diubah.', 'data' => $this->payload($peminjaman)]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->file_path) Storage::disk('public')->delete($peminjaman->file_path);
        $peminjaman->delete();
        return response()->json(['success' => true, 'message' => 'Peminjaman berhasil dihapus.', 'id' => $peminjaman->id]);
    }

    private function payload(Peminjaman $peminjaman): array
    {
        return [
            'id' => $peminjaman->id,
            'nama_peminjam' => $peminjaman->nama_peminjam,
            'judul_buku' => $peminjaman->judul_buku,
            'tanggal_pinjam' => $peminjaman->tanggal_pinjam,
            'tanggal_kembali' => $peminjaman->tanggal_kembali,
            'status' => $peminjaman->status,
            'file_url' => $peminjaman->file_path ? Storage::url($peminjaman->file_path) : null,
        ];
    }
}
