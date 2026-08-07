<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\NilaiAlternatif;

/**
 * Controller untuk menginput dan menyimpan matriks keputusan (nilai performa alternatif terhadap kriteria).
 */
class NilaiAlternatifController extends Controller
{
    /**
     * Menampilkan form matriks keputusan alternatif vs kriteria.
     */
    public function index()
    {
        // Ambil semua alternatif dan kriteria
        $alternatif = Alternatif::orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')->get();
        $kriteria = Kriteria::all();

        // Ambil semua nilai yang sudah tersimpan, lalu di-key berdasarkan alternatif_id dan kriteria_id
        $nilaiAlternatif = NilaiAlternatif::all()
            ->keyBy(function ($item) {
                return $item->alternatif_id . '_' . $item->kriteria_id;
            });

        return view(
            'nilai-alternatif.index',
            compact(
                'alternatif',
                'kriteria',
                'nilaiAlternatif'
            )
        );
    }

    /**
     * Menyimpan matriks performa alternatif ke database.
     */
    public function store(Request $request)
    {
        // Mengambil array input nilai form
        $nilaiInput = $request->input('nilai', []);

        // Looping untuk menyimpan atau mengupdate (updateOrCreate) nilai kriteria alternatif
        foreach ($nilaiInput as $altId => $kriteriaScores) {
            foreach ($kriteriaScores as $kritId => $val) {
                NilaiAlternatif::updateOrCreate(
                    [
                        'alternatif_id' => $altId,
                        'kriteria_id' => $kritId
                    ],
                    [
                        'nilai' => (float) $val
                    ]
                );
            }
        }

        return redirect()
            ->route('nilai-alternatif.index')
            ->with(
                'success',
                'Nilai alternatif berhasil disimpan'
            );
    }
}