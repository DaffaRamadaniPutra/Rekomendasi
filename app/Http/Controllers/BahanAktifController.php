<?php

namespace App\Http\Controllers;

use App\Models\BahanAktif;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola data master Bahan Aktif di panel admin.
 */
class BahanAktifController extends Controller
{
    public function index()
    {
        $bahanAktifs = BahanAktif::withCount('alternatifs')
            ->orderByRaw('LENGTH(kode_bahan_aktif) ASC, kode_bahan_aktif ASC')
            ->get();

        return view('admin.bahan-aktif.index', compact('bahanAktifs'));
    }

    public function create()
    {
        return view('admin.bahan-aktif.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_bahan_aktif' => 'nullable|max:50|unique:bahan_aktifs,kode_bahan_aktif',
            'nama_bahan_aktif' => 'required|max:255',
            'keterangan' => 'nullable|string'
        ]);

        BahanAktif::create([
            'kode_bahan_aktif' => $request->kode_bahan_aktif,
            'nama_bahan_aktif' => $request->nama_bahan_aktif,
            'keterangan' => $request->keterangan
        ]);

        return redirect()
            ->route('bahan-aktif.index')
            ->with('success', 'Data Bahan Aktif berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bahanAktif = BahanAktif::findOrFail($id);
        return view('admin.bahan-aktif.edit', compact('bahanAktif'));
    }

    public function update(Request $request, $id)
    {
        $bahanAktif = BahanAktif::findOrFail($id);

        $request->validate([
            'kode_bahan_aktif' => 'nullable|max:50|unique:bahan_aktifs,kode_bahan_aktif,' . $id,
            'nama_bahan_aktif' => 'required|max:255',
            'keterangan' => 'nullable|string'
        ]);

        $bahanAktif->update([
            'kode_bahan_aktif' => $request->kode_bahan_aktif,
            'nama_bahan_aktif' => $request->nama_bahan_aktif,
            'keterangan' => $request->keterangan
        ]);

        return redirect()
            ->route('bahan-aktif.index')
            ->with('success', 'Data Bahan Aktif berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bahanAktif = BahanAktif::findOrFail($id);
        $bahanAktif->delete();

        return redirect()
            ->route('bahan-aktif.index')
            ->with('success', 'Data Bahan Aktif berhasil dihapus.');
    }
}
