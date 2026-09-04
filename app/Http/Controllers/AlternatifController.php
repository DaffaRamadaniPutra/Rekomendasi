<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\Opt;
use App\Models\BahanAktif;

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
        $alternatif = Alternatif::with(['opts', 'bahanAktifs'])
            ->orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')
            ->get();

        return view('alternatif.index', compact('alternatif'));
    }

    /**
     * Menampilkan form untuk menambah alternatif pestisida baru.
     */
    public function create()
    {
        $opts = Opt::orderBy('jenis_opt', 'asc')->orderBy('nama_opt', 'asc')->get();
        $bahanAktifs = BahanAktif::orderBy('nama_bahan_aktif', 'asc')->get();

        return view('alternatif.create', compact('opts', 'bahanAktifs'));
    }

    /**
     * Menyimpan data alternatif pestisida baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_alternatif'      => 'required|unique:alternatifs,kode_alternatif',
            'nama_pestisida'       => 'required',
            'jenis_pestisida'      => 'required',
            'bahan_aktif'          => 'nullable',
            'sasaran_hama_penyakit'=> 'nullable',
            'produsen'             => 'required',
            'dosis'                => 'required',
            'satuan'               => 'required',
            'keterangan'           => 'nullable',
            // Kolom Harga (semua opsional)
            'harga'                => 'nullable|integer|min:0',
            'ukuran_kemasan'       => 'nullable|numeric|min:0',
            'satuan_kemasan'       => 'nullable|string|max:20',
            'tanggal_update_harga' => 'nullable|date',
            'opt_ids'              => 'nullable|array',
            'opt_ids.*'            => 'exists:opts,id',
            'bahan_aktif_ids'      => 'nullable|array',
            'bahan_aktif_ids.*'    => 'exists:bahan_aktifs,id',
        ]);

        // Auto-generate bahan_aktif & sasaran string jika memilih dari master
        $bahanAktifText = $request->bahan_aktif;
        if ($request->has('bahan_aktif_ids') && !empty($request->bahan_aktif_ids)) {
            $selectedBaNames = BahanAktif::whereIn('id', $request->bahan_aktif_ids)->pluck('nama_bahan_aktif')->implode(', ');
            if (empty($bahanAktifText)) {
                $bahanAktifText = $selectedBaNames;
            }
        }

        $sasaranText = $request->sasaran_hama_penyakit;
        if ($request->has('opt_ids') && !empty($request->opt_ids)) {
            $selectedOptNames = Opt::whereIn('id', $request->opt_ids)->pluck('nama_opt')->implode(', ');
            if (empty($sasaranText)) {
                $sasaranText = $selectedOptNames;
            }
        }

        // Membuat record baru di tabel alternatifs
        $alternatif = Alternatif::create([
            'kode_alternatif'       => $request->kode_alternatif,
            'nama_pestisida'        => $request->nama_pestisida,
            'jenis_pestisida'       => $request->jenis_pestisida,
            'bahan_aktif'           => $bahanAktifText ?? '-',
            'sasaran_hama_penyakit' => $sasaranText ?? '-',
            'produsen'              => $request->produsen,
            'dosis'                 => $request->dosis,
            'satuan'                => $request->satuan,
            'keterangan'            => $request->keterangan,
            // Kolom Harga (nullable)
            'harga'                 => $request->harga ?: null,
            'ukuran_kemasan'        => $request->ukuran_kemasan ?: null,
            'satuan_kemasan'        => $request->satuan_kemasan ?: null,
            'tanggal_update_harga'  => $request->tanggal_update_harga ?: null,
        ]);

        // Sinkronisasi relasi pivot
        if ($request->has('opt_ids')) {
            $alternatif->opts()->sync($request->opt_ids);
        }
        if ($request->has('bahan_aktif_ids')) {
            $alternatif->bahanAktifs()->sync($request->bahan_aktif_ids);
        }

        return redirect()
            ->route('alternatif.index')
            ->with('success', 'Data alternatif pestisida berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit alternatif pestisida.
     */
    public function edit($id)
    {
        $alternatif = Alternatif::with(['opts', 'bahanAktifs'])->findOrFail($id);
        $opts = Opt::orderBy('jenis_opt', 'asc')->orderBy('nama_opt', 'asc')->get();
        $bahanAktifs = BahanAktif::orderBy('nama_bahan_aktif', 'asc')->get();

        return view('alternatif.edit', compact('alternatif', 'opts', 'bahanAktifs'));
    }

    /**
     * Memperbarui data alternatif pestisida di database.
     */
    public function update(Request $request, $id)
    {
        $alternatif = Alternatif::findOrFail($id);

        $request->validate([
            'kode_alternatif'       => 'required|unique:alternatifs,kode_alternatif,' . $id,
            'nama_pestisida'        => 'required',
            'jenis_pestisida'       => 'required',
            'bahan_aktif'           => 'nullable',
            'sasaran_hama_penyakit' => 'nullable',
            'produsen'              => 'required',
            'dosis'                 => 'required',
            'satuan'                => 'required',
            'keterangan'            => 'nullable',
            // Kolom Harga (semua opsional)
            'harga'                 => 'nullable|integer|min:0',
            'ukuran_kemasan'        => 'nullable|numeric|min:0',
            'satuan_kemasan'        => 'nullable|string|max:20',
            'tanggal_update_harga'  => 'nullable|date',
            'opt_ids'               => 'nullable|array',
            'opt_ids.*'             => 'exists:opts,id',
            'bahan_aktif_ids'       => 'nullable|array',
            'bahan_aktif_ids.*'     => 'exists:bahan_aktifs,id',
        ]);

        $bahanAktifText = $request->bahan_aktif;
        if ($request->has('bahan_aktif_ids') && !empty($request->bahan_aktif_ids)) {
            $selectedBaNames = BahanAktif::whereIn('id', $request->bahan_aktif_ids)->pluck('nama_bahan_aktif')->implode(', ');
            if (empty($bahanAktifText)) {
                $bahanAktifText = $selectedBaNames;
            }
        }

        $sasaranText = $request->sasaran_hama_penyakit;
        if ($request->has('opt_ids') && !empty($request->opt_ids)) {
            $selectedOptNames = Opt::whereIn('id', $request->opt_ids)->pluck('nama_opt')->implode(', ');
            if (empty($sasaranText)) {
                $sasaranText = $selectedOptNames;
            }
        }

        $alternatif->update([
            'kode_alternatif'       => $request->kode_alternatif,
            'nama_pestisida'        => $request->nama_pestisida,
            'jenis_pestisida'       => $request->jenis_pestisida,
            'bahan_aktif'           => $bahanAktifText ?? $alternatif->bahan_aktif,
            'sasaran_hama_penyakit' => $sasaranText ?? $alternatif->sasaran_hama_penyakit,
            'produsen'              => $request->produsen,
            'dosis'                 => $request->dosis,
            'satuan'                => $request->satuan,
            'keterangan'            => $request->keterangan,
            // Kolom Harga (nullable)
            'harga'                 => $request->has('harga') ? ($request->harga ?: null) : $alternatif->harga,
            'ukuran_kemasan'        => $request->has('ukuran_kemasan') ? ($request->ukuran_kemasan ?: null) : $alternatif->ukuran_kemasan,
            'satuan_kemasan'        => $request->has('satuan_kemasan') ? ($request->satuan_kemasan ?: null) : $alternatif->satuan_kemasan,
            'tanggal_update_harga'  => $request->has('tanggal_update_harga') ? ($request->tanggal_update_harga ?: null) : $alternatif->tanggal_update_harga,
        ]);

        if ($request->has('opt_ids')) {
            $alternatif->opts()->sync($request->opt_ids);
        }
        if ($request->has('bahan_aktif_ids')) {
            $alternatif->bahanAktifs()->sync($request->bahan_aktif_ids);
        }

        return redirect()
            ->route('alternatif.index')
            ->with('success', 'Data alternatif pestisida berhasil diperbarui.');
    }

    /**
     * Menghapus alternatif pestisida dari database.
     */
    public function destroy($id)
    {
        $alternatif = Alternatif::findOrFail($id);
        $alternatif->delete();

        return redirect()
            ->route('alternatif.index')
            ->with('success', 'Data alternatif pestisida berhasil dihapus.');
    }
}