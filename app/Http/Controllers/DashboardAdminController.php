<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\User;
use App\Models\NilaiAlternatif;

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
        // Menghitung jumlah masing-masing entitas di database
        $totalKriteria = Kriteria::count();
        $totalAlternatif = Alternatif::count();
        $totalUser = User::count();
        $totalNilai = NilaiAlternatif::count();

        return view('dashboardadmin.index', compact(
            'totalKriteria',
            'totalAlternatif',
            'totalUser',
            'totalNilai'
        ));
    }
}