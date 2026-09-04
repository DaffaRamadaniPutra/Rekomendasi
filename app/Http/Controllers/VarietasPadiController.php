<?php

namespace App\Http\Controllers;

use App\Models\VarietasPadi;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola data master Varietas Padi di panel admin.
 */
class VarietasPadiController extends Controller
{
    public function index()
    {
        $varietas = VarietasPadi::withCount('opts')
            ->orderByRaw('LENGTH(kode_varietas) ASC, kode_varietas ASC')
            ->get();

        return view('admin.varietas.index', compact('varietas'));
    }

    public function create()
    {
        return view('admin.varietas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_varietas' => 'required|max:50|unique:varietas_padis,kode_varietas',
            'nama_varietas' => 'required|max:255',
            'keterangan' => 'nullable|string'
        ]);

        VarietasPadi::create([
            'kode_varietas' => $request->kode_varietas,
            'nama_varietas' => $request->nama_varietas,
            'keterangan' => $request->keterangan
        ]);

        return redirect()
            ->route('varietas.index')
            ->with('success', 'Data Varietas Padi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $varietas = VarietasPadi::findOrFail($id);
        return view('admin.varietas.edit', compact('varietas'));
    }

    public function update(Request $request, $id)
    {
        $varietas = VarietasPadi::findOrFail($id);

        $request->validate([
            'kode_varietas' => 'required|max:50|unique:varietas_padis,kode_varietas,' . $id,
            'nama_varietas' => 'required|max:255',
            'keterangan' => 'nullable|string'
        ]);

        $varietas->update([
            'kode_varietas' => $request->kode_varietas,
            'nama_varietas' => $request->nama_varietas,
            'keterangan' => $request->keterangan
        ]);

        return redirect()
            ->route('varietas.index')
            ->with('success', 'Data Varietas Padi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $varietas = VarietasPadi::findOrFail($id);
        $varietas->delete();

        return redirect()
            ->route('varietas.index')
            ->with('success', 'Data Varietas Padi berhasil dihapus.');
    }
}