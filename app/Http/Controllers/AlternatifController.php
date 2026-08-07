<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;

/**
 * Controller untuk mengelola data master Alternatif (Pestisida).
 */
class AlternatifController extends Controller
{
    /**
     * Menampilkan daftar semua alternatif pestisida.
     */
    public function index()
    {
        // Mengambil data alternatif diurutkan secara natural berdasarkan kode_alternatif (A1, A2, dst.)
        $alternatif = Alternatif::orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')->get();

        return view(
            'alternatif.index',
            compact('alternatif')
        );
    }

    /**
     * Menampilkan form untuk menambah alternatif pestisida baru.
     */
    public function create()
    {
        return view('alternatif.create');
    }

    /**
     * Menyimpan data alternatif pestisida baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input data
        $request->validate([
            'kode_alternatif' => 'required|unique:alternatifs,kode_alternatif',
            'nama_pestisida' => 'required',
            'jenis_pestisida' => 'required',
            'bahan_aktif' => 'required',
            'sasaran_hama_penyakit' => 'required',
            'produsen' => 'required',
            'dosis' => 'required',
            'satuan' => 'required',
            'keterangan' => 'nullable'
        ]);

        // Membuat record baru di tabel alternatifs
        Alternatif::create([
            'kode_alternatif' => $request->kode_alternatif,
            'nama_pestisida' => $request->nama_pestisida,
            'jenis_pestisida' => $request->jenis_pestisida,
            'bahan_aktif' => $request->bahan_aktif,
            'sasaran_hama_penyakit' => $request->sasaran_hama_penyakit,
            'produsen' => $request->produsen,
            'dosis' => $request->dosis,
            'satuan' => $request->satuan,
            'keterangan' => $request->keterangan
        ]);

        return redirect()
            ->route('alternatif.index')
            ->with(
                'success',
                'Data alternatif pestisida berhasil ditambahkan'
            );
    }

    /**
     * Menampilkan form untuk mengedit alternatif pestisida.
     */
    public function edit($id)
    {
        // Mencari alternatif berdasarkan ID
        $alternatif = Alternatif::findOrFail($id);

        return view(
            'alternatif.edit',
            compact('alternatif')
        );
    }

    /**
     * Memperbarui data alternatif pestisida di database.
     */
    public function update(Request $request, $id)
    {
        // Mencari alternatif berdasarkan ID
        $alternatif = Alternatif::findOrFail($id);

        // Validasi input data (mengecualikan kode_alternatif milik record itu sendiri)
        $request->validate([
            'kode_alternatif' => 'required|unique:alternatifs,kode_alternatif,' . $id,
            'nama_pestisida' => 'required',
            'jenis_pestisida' => 'required',
            'bahan_aktif' => 'required',
            'sasaran_hama_penyakit' => 'required',
            'produsen' => 'required',
            'dosis' => 'required',
            'satuan' => 'required',
            'keterangan' => 'nullable'
        ]);

        // Melakukan update record alternatif
        $alternatif->update([
            'kode_alternatif' => $request->kode_alternatif,
            'nama_pestisida' => $request->nama_pestisida,
            'jenis_pestisida' => $request->jenis_pestisida,
            'bahan_aktif' => $request->bahan_aktif,
            'sasaran_hama_penyakit' => $request->sasaran_hama_penyakit,
            'produsen' => $request->produsen,
            'dosis' => $request->dosis,
            'satuan' => $request->satuan,
            'keterangan' => $request->keterangan
        ]);

        return redirect()
            ->route('alternatif.index')
            ->with(
                'success',
                'Data alternatif pestisida berhasil diperbarui'
            );
    }

    /**
     * Menghapus alternatif pestisida dari database.
     */
    public function destroy($id)
    {
        // Mencari alternatif berdasarkan ID
        $alternatif = Alternatif::findOrFail($id);

        // Menghapus data
        $alternatif->delete();

        return redirect()
            ->route('alternatif.index')
            ->with(
                'success',
                'Data alternatif pestisida berhasil dihapus'
            );
    }
}