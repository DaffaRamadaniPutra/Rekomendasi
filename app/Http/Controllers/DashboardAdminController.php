<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\User;
use App\Models\NilaiAlternatif;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Models\BahanAktif;

/**
 * Controller untuk halaman dashboard admin.
 * Menampilkan ringkasan statistik jumlah data master yang ada di sistem.
 */
class DashboardAdminController extends Controller
{
    /**
     * Menampilkan halaman utama panel admin dengan statistik jumlah data.
     */
    public function index()
    {
        $totalKriteria = Kriteria::count();
        $totalAlternatif = Alternatif::count();
        $totalVarietas = VarietasPadi::count();
        $totalOpt = Opt::count();
        $totalBahanAktif = BahanAktif::count();
        $totalUser = User::count();
        $totalNilai = NilaiAlternatif::count();

        return view('dashboardadmin.index', compact(
            'totalKriteria',
            'totalAlternatif',
            'totalVarietas',
            'totalOpt',
            'totalBahanAktif',
            'totalUser',
            'totalNilai'
        ));
    }
}