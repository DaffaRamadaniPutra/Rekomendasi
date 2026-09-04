<?php

namespace App\Http\Controllers;

use App\Models\Opt;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola data master OPT (Hama & Penyakit) di panel admin.
 */
class OptController extends Controller
{
    public function index()
    {
        $opts = Opt::withCount(['varietasPadis', 'alternatifs'])
            ->orderBy('jenis_opt', 'asc')
            ->orderByRaw('LENGTH(kode_opt) ASC, kode_opt ASC')
            ->get();

        return view('admin.opt.index', compact('opts'));
    }

    public function create()
    {
        return view('admin.opt.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_opt' => 'required|max:50|unique:opts,kode_opt',
            'nama_opt' => 'required|max:255',
            'jenis_opt' => 'required|in:Hama,Penyakit',
            'deskripsi' => 'nullable|string'
        ]);

        Opt::create([
            'kode_opt' => $request->kode_opt,
            'nama_opt' => $request->nama_opt,
            'jenis_opt' => $request->jenis_opt,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()
            ->route('opt.index')
            ->with('success', 'Data Hama / Penyakit (OPT) berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $opt = Opt::findOrFail($id);
        return view('admin.opt.edit', compact('opt'));
    }

    public function update(Request $request, $id)
    {
        $opt = Opt::findOrFail($id);

        $request->validate([
            'kode_opt' => 'required|max:50|unique:opts,kode_opt,' . $id,
            'nama_opt' => 'required|max:255',
            'jenis_opt' => 'required|in:Hama,Penyakit',
            'deskripsi' => 'nullable|string'
        ]);

        $opt->update([
            'kode_opt' => $request->kode_opt,
            'nama_opt' => $request->nama_opt,
            'jenis_opt' => $request->jenis_opt,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()
            ->route('opt.index')
            ->with('success', 'Data Hama / Penyakit (OPT) berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $opt = Opt::findOrFail($id);
        $opt->delete();

        return redirect()
            ->route('opt.index')
            ->with('success', 'Data Hama / Penyakit (OPT) berhasil dihapus.');
    }
}
