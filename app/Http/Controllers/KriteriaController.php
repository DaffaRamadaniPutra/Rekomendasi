<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;

/**
 * Controller untuk mengelola data master Kriteria SPK (misal: Harga, Efektivitas, Keamanan).
 */
class KriteriaController extends Controller
{
    /**
     * Menampilkan daftar semua kriteria diurutkan berdasarkan kode.
     */
    public function index()
    {
        // Ambil kriteria diurutkan secara ascending (C1, C2, dst.)
        $kriteria = Kriteria::orderBy('kode_kriteria', 'asc')->get();

        return view(
            'kriteria.index',
            compact('kriteria')
        );
    }

    /**
     * Menampilkan form input kriteria baru.
     */
    public function create()
    {
        return view('kriteria.create');
    }

    /**
     * Menyimpan data kriteria baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input data kriteria
        $request->validate([
            'kode_kriteria' => 'required|unique:kriterias,kode_kriteria',
            'nama_kriteria' => 'required',
            'atribut' => 'required' // benefit atau cost
        ]);

        // Menyimpan kriteria baru
        Kriteria::create([
            'kode_kriteria' => $request->kode_kriteria,
            'nama_kriteria' => $request->nama_kriteria,
            'atribut' => $request->atribut
        ]);

        return redirect()
            ->route('kriteria.index')
            ->with(
                'success',
                'Data kriteria berhasil ditambahkan'
            );
    }

    /**
     * Menampilkan form edit kriteria berdasarkan ID.
     */
    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);

        return view(
            'kriteria.edit',
            compact('kriteria')
        );
    }

    /**
     * Memperbarui data kriteria di database.
     */
    public function update(Request $request, $id)
    {
        $kriteria = Kriteria::findOrFail($id);

        // Validasi input edit kriteria
        $request->validate([
            'kode_kriteria' => 'required|unique:kriterias,kode_kriteria,' . $id,
            'nama_kriteria' => 'required',
            'atribut' => 'required'
        ]);

        // Proses update data
        $kriteria->update([
            'kode_kriteria' => $request->kode_kriteria,
            'nama_kriteria' => $request->nama_kriteria,
            'atribut' => $request->atribut
        ]);

        return redirect()
            ->route('kriteria.index')
            ->with(
                'success',
                'Data kriteria berhasil diperbarui'
            );
    }

    /**
     * Menghapus kriteria dari database.
     */
    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);

        // Hapus record kriteria
        $kriteria->delete();

        return redirect()
            ->route('kriteria.index')
            ->with(
                'success',
                'Data kriteria berhasil dihapus'
            );
    }
}