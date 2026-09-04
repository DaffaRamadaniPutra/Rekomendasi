<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Opt;
use App\Models\PestisidaOpt;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola relasi Pestisida (Alternatif) ↔ OPT.
 */
class PestisidaOptController extends Controller
{
    public function index(Request $request)
    {
        $alternatifs = Alternatif::orderBy('nama_pestisida', 'asc')->get();
        $opts = Opt::orderBy('nama_opt', 'asc')->get();

        $selectedAlternatifId = $request->input('alternatif_id');
        $selectedOptId = $request->input('opt_id');

        $query = PestisidaOpt::with(['alternatif', 'opt']);

        if ($selectedAlternatifId) {
            $query->where('alternatif_id', $selectedAlternatifId);
        }
        if ($selectedOptId) {
            $query->where('opt_id', $selectedOptId);
        }

        $relations = $query->latest()->get();

        return view('admin.pestisida-opt.index', compact(
            'relations',
            'alternatifs',
            'opts',
            'selectedAlternatifId',
            'selectedOptId'
        ));
    }

    public function create()
    {
        $alternatifs = Alternatif::orderBy('nama_pestisida', 'asc')->get();
        $opts = Opt::orderBy('jenis_opt', 'asc')->orderBy('nama_opt', 'asc')->get();

        return view('admin.pestisida-opt.create', compact('alternatifs', 'opts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alternatif_id' => 'required|exists:alternatifs,id',
            'opt_id' => 'required|exists:opts,id',
            'keterangan' => 'nullable|string'
        ]);

        $exists = PestisidaOpt::where('alternatif_id', $request->alternatif_id)
            ->where('opt_id', $request->opt_id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', 'Relasi antara Pestisida dan OPT tersebut sudah ada.');
        }

        PestisidaOpt::create([
            'alternatif_id' => $request->alternatif_id,
            'opt_id' => $request->opt_id,
            'keterangan' => $request->keterangan
        ]);

        // Sinkronisasi teks sasaran_hama_penyakit di tabel alternatifs
        $this->syncAlternatifSasaranText($request->alternatif_id);

        return redirect()
            ->route('pestisida-opt.index', ['alternatif_id' => $request->alternatif_id])
            ->with('success', 'Relasi Pestisida - OPT berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $relation = PestisidaOpt::findOrFail($id);
        $altId = $relation->alternatif_id;
        $relation->delete();

        $this->syncAlternatifSasaranText($altId);

        return redirect()
            ->route('pestisida-opt.index', ['alternatif_id' => $altId])
            ->with('success', 'Relasi Pestisida - OPT berhasil dihapus.');
    }

    /**
     * Memperbarui string sasaran_hama_penyakit di model Alternatif agar konsisten dengan pivot
     */
    protected function syncAlternatifSasaranText($alternatifId): void
    {
        $alt = Alternatif::with('opts')->find($alternatifId);
        if ($alt && $alt->opts->isNotEmpty()) {
            $optNames = $alt->opts->pluck('nama_opt')->implode(', ');
            $alt->update(['sasaran_hama_penyakit' => $optNames]);
        }
    }
}
