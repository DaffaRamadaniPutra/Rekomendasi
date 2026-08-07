<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Models\Alternatif;

/**
 * Controller untuk halaman utama (landing page) bagi Petani/User.
 * Menampilkan statistik, filter sasaran hama, dan navigasi ke analisis.
 */
class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama beserta filter sasaran hama.
     */
    public function index(Request $request)
    {
        // Menghitung jumlah kriteria dan alternatif untuk ditampilkan di statistik
        $jumlahKriteria = Kriteria::count();
        $jumlahAlternatif = Alternatif::count();

        // Ambil semua sasaran hama unik secara dinamis dari database
        // (memisahkan nilai yang dipisah koma, lalu deduplikasi)
        $sasarans = Alternatif::pluck('sasaran_hama_penyakit')
            ->flatMap(function ($item) {
                return array_map('trim', explode(',', $item));
            })
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        // Membaca filter sasaran dari query string atau session sebelumnya
        $selectedSasaran = $request->input('sasaran', session('selected_sasaran'));
        $alternatifs = collect();

        if ($selectedSasaran) {
            // Simpan pilihan sasaran ke session agar tetap diingat antar halaman
            session(['selected_sasaran' => $selectedSasaran]);
            // Filter alternatif yang mengandung sasaran terpilih
            $alternatifs = Alternatif::where('sasaran_hama_penyakit', 'LIKE', '%' . $selectedSasaran . '%')
                ->orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')
                ->get();
        } else {
            // Hapus filter dari session jika tidak ada sasaran yang dipilih
            session()->forget('selected_sasaran');
        }

        return view(
            'dashboard.index',
            compact(
                'jumlahKriteria',
                'jumlahAlternatif',
                'sasarans',
                'selectedSasaran',
                'alternatifs'
            )
        );
    }

    /**
     * Menghapus filter sasaran hama dari session dan mengalihkan kembali ke dashboard.
     */
    public function resetFilter()
    {
        session()->forget('selected_sasaran');
        return redirect()->route('dashboard');
    }

    /**
     * Menampilkan halaman informasi cara penggunaan sistem.
     */
    public function informasi()
    {
        return view('dashboard.informasi');
    }

    /**
     * Menampilkan halaman tentang sistem SPK Pestisida.
     */
    public function tentang()
    {
        return view('dashboard.tentang');
    }
}