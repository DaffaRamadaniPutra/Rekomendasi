<?php

namespace App\Http\Controllers;

use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Models\VarietasOpt;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola relasi Varietas Padi ↔ OPT beserta status ketahanan/kerentanan.
 */
class VarietasOptController extends Controller
{
    public function index(Request $request)
    {
        $varietasList = VarietasPadi::orderBy('nama_varietas', 'asc')->get();
        $selectedVarietasId = $request->input('varietas_id');

        $query = VarietasOpt::with(['varietasPadi', 'opt']);

        if ($selectedVarietasId) {
            $query->where('varietas_id', $selectedVarietasId);
        }

        $relations = $query->latest()->get();

        return view('admin.varietas-opt.index', compact('relations', 'varietasList', 'selectedVarietasId'));
    }

    public function create()
    {
        $varietasList = VarietasPadi::orderBy('nama_varietas', 'asc')->get();
        $opts = Opt::orderBy('jenis_opt', 'asc')->orderBy('nama_opt', 'asc')->get();

        return view('admin.varietas-opt.create', compact('varietasList', 'opts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'varietas_id' => 'required|exists:varietas_padis,id',
            'opt_id' => 'required|exists:opts,id',
            'status' => 'required|in:dapat terserang,dilaporkan terserang,rentan,agak tahan,tahan',
            'keterangan' => 'nullable|string',
            'sumber_referensi' => 'nullable|string'
        ]);

        // Cek duplikasi
        $exists = VarietasOpt::where('varietas_id', $request->varietas_id)
            ->where('opt_id', $request->opt_id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'Relasi antara Varietas Padi dan OPT tersebut sudah ada. Silakan edit data yang sudah ada.');
        }

        VarietasOpt::create([
            'varietas_id' => $request->varietas_id,
            'opt_id' => $request->opt_id,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'sumber_referensi' => $request->sumber_referensi
        ]);

        return redirect()
            ->route('varietas-opt.index', ['varietas_id' => $request->varietas_id])
            ->with('success', 'Relasi Varietas - OPT berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $relation = VarietasOpt::with(['varietasPadi', 'opt'])->findOrFail($id);
        $varietasList = VarietasPadi::orderBy('nama_varietas', 'asc')->get();
        $opts = Opt::orderBy('jenis_opt', 'asc')->orderBy('nama_opt', 'asc')->get();

        return view('admin.varietas-opt.edit', compact('relation', 'varietasList', 'opts'));
    }

    public function update(Request $request, $id)
    {
        $relation = VarietasOpt::findOrFail($id);

        $request->validate([
            'varietas_id' => 'required|exists:varietas_padis,id',
            'opt_id' => 'required|exists:opts,id',
            'status' => 'required|in:dapat terserang,dilaporkan terserang,rentan,agak tahan,tahan',
            'keterangan' => 'nullable|string',
            'sumber_referensi' => 'nullable|string'
        ]);

        // Cek duplikasi jika mengubah varietas/opt
        $exists = VarietasOpt::where('varietas_id', $request->varietas_id)
            ->where('opt_id', $request->opt_id)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'Relasi antara Varietas Padi dan OPT tersebut sudah ada.');
        }

        $relation->update([
            'varietas_id' => $request->varietas_id,
            'opt_id' => $request->opt_id,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
            'sumber_referensi' => $request->sumber_referensi
        ]);

        return redirect()
            ->route('varietas-opt.index', ['varietas_id' => $request->varietas_id])
            ->with('success', 'Relasi Varietas - OPT berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $relation = VarietasOpt::findOrFail($id);
        $varietasId = $relation->varietas_id;
        $relation->delete();

        return redirect()
            ->route('varietas-opt.index', ['varietas_id' => $varietasId])
            ->with('success', 'Relasi Varietas - OPT berhasil dihapus.');
    }
}
