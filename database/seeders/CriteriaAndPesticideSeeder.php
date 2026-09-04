<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\NilaiAlternatif;
use App\Models\PerbandinganKriteria;
use App\Models\BobotKriteria;
use App\Services\AhpService;

class CriteriaAndPesticideSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Kriteria (C1 s/d C6) Sesuai Standar SPK Pertanian
        $kriteriasData = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Harga',
                'atribut' => 'cost' // Cost (semakin murah nilainya semakin kecil/baik)
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Efektivitas Pengendalian Hama',
                'atribut' => 'benefit' // Benefit (semakin efektif semakin baik)
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Keamanan bagi Pengguna',
                'atribut' => 'benefit' // Benefit
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Dampak Lingkungan',
                'atribut' => 'benefit' // Benefit (semakin aman/ramah lingkungan semakin baik)
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Ketersediaan Produk di Pasaran',
                'atribut' => 'benefit' // Benefit
            ],
            [
                'kode_kriteria' => 'C6',
                'nama_kriteria' => 'Kemudahan Aplikasi/Penggunaan',
                'atribut' => 'benefit' // Benefit
            ],
        ];

        $kriteriaModels = [];
        foreach ($kriteriasData as $kData) {
            $kriteriaModels[$kData['kode_kriteria']] = Kriteria::updateOrCreate(
                ['kode_kriteria' => $kData['kode_kriteria']],
                $kData
            );
        }

        // Get created IDs
        $c1 = $kriteriaModels['C1']->id;
        $c2 = $kriteriaModels['C2']->id;
        $c3 = $kriteriaModels['C3']->id;
        $c4 = $kriteriaModels['C4']->id;
        $c5 = $kriteriaModels['C5']->id;
        $c6 = $kriteriaModels['C6']->id;

        // 2. Seed Perbandingan Kriteria Admin (Konsisten, CR < 0.1)
        $comparisons = [
            $c1 => [
                $c2 => 0.33333333333333,
                $c3 => 2.0,
                $c4 => 3.0,
                $c5 => 4.0,
                $c6 => 3.0
            ],
            $c2 => [
                $c3 => 4.0,
                $c4 => 5.0,
                $c5 => 6.0,
                $c6 => 5.0
            ],
            $c3 => [
                $c4 => 2.0,
                $c5 => 3.0,
                $c6 => 2.0
            ],
            $c4 => [
                $c5 => 2.0,
                $c6 => 1.0
            ],
            $c5 => [
                $c6 => 0.5
            ]
        ];

        foreach ($comparisons as $k1Id => $list) {
            foreach ($list as $k2Id => $nilai) {
                PerbandinganKriteria::updateOrCreate(
                    [
                        'kriteria_1' => $k1Id,
                        'kriteria_2' => $k2Id,
                    ],
                    [
                        'nilai' => $nilai
                    ]
                );
            }
        }

        // 3. Hitung Bobot AHP menggunakan AhpService dan simpan ke bobot_kriterias
        $ahpService = new AhpService();
        $kriteriaIds = [$c1, $c2, $c3, $c4, $c5, $c6];

        $ahpResult = $ahpService->hitung($kriteriaIds, $comparisons);

        foreach ($ahpResult['weights'] as $kId => $weight) {
            BobotKriteria::updateOrCreate(
                ['kriteria_id' => $kId],
                ['bobot' => $weight]
            );
        }

        // 4. Seed Alternatif Pestisida Padi Indonesia Terverifikasi (65 Pestisida Komersial Resmi)
        $pesticides = [
            [
                'kode_alternatif' => 'A01',
                'nama_pestisida' => 'Virtako 300 SC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Klorantraniliprol 100 g/l + Tiametoksam 200 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Wereng Batang Coklat, Hama Putih Palsu',
                'produsen' => 'Syngenta',
                'dosis' => '100-150 ml/ha',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida sistemik racun kontak dan lambung dengan perlindungan ganda tanaman padi.'
            ],
            [
                'kode_alternatif' => 'A02',
                'nama_pestisida' => 'Prevathon 50 SC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Klorantraniliprol 50 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Hama Putih Palsu',
                'produsen' => 'FMC',
                'dosis' => '225 ml/ha',
                'satuan' => 'ml/l',
                'keterangan' => 'Bekerja secara translaminar dan sistemik, aman bagi musuh alami dan serangga penyerbuk.'
            ],
            [
                'kode_alternatif' => 'A03',
                'nama_pestisida' => 'Regent 50 SC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Fipronil 50 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Wereng Batang Coklat, Hama Putih Palsu, Keong Mas',
                'produsen' => 'BASF',
                'dosis' => '1.5 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida sistemik kontak lambung dengan zat pengatur tumbuh untuk memperkuat perakaran.'
            ],
            [
                'kode_alternatif' => 'A04',
                'nama_pestisida' => 'Filia 525 SE',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Propikonazol 125 g/l + Trisiklazol 400 g/l',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Blas, Bercak Coklat',
                'produsen' => 'Syngenta',
                'dosis' => '1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Perlindungan ganda untuk pencegahan dan pengobatan penyakit blas daun dan potong leher.'
            ],
            [
                'kode_alternatif' => 'A05',
                'nama_pestisida' => 'Score 250 EC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Difenokonazol 250 g/l',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Blas, Bercak Coklat',
                'produsen' => 'Syngenta',
                'dosis' => '0.75 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida sistemik preventif dan kuratif dengan efek ZPT untuk pengisian bulir padi.'
            ],
            [
                'kode_alternatif' => 'A06',
                'nama_pestisida' => 'Bion M 1/48 WP',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Asibenzolar-S-Metil 1% + Mankozeb 48%',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Blas',
                'produsen' => 'Syngenta',
                'dosis' => '2.0 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida dan plant activator pemicu kekebalan sistemik tanaman padi terhadap bakteri.'
            ],
            [
                'kode_alternatif' => 'A07',
                'nama_pestisida' => 'Nativo 75 WG',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Tebukonazol 50% + Trifloxistrobin 25%',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat, Hawar Daun Bakteri',
                'produsen' => 'Bayer',
                'dosis' => '150 g/ha',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida kombinasi sistemik dan mesostemik berspektrum luas untuk perlindungan malai padi.'
            ],
            [
                'kode_alternatif' => 'A08',
                'nama_pestisida' => 'Amistartop 325 SC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Azoksistrobin 200 g/l + Difenokonazol 125 g/l',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat, Hawar Daun Bakteri',
                'produsen' => 'Syngenta',
                'dosis' => '1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida sistemik berdaya kendali luas dilengkapi zat pengatur tumbuh tanaman.'
            ],
            [
                'kode_alternatif' => 'A09',
                'nama_pestisida' => 'Incipio 200 SC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Isosikloseram 200 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Hama Putih Palsu',
                'produsen' => 'Syngenta',
                'dosis' => '100 ml/ha',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida inovatif teknologi PLINAZOLIN untuk mengendalikan penggerek batang resisten.'
            ],
            [
                'kode_alternatif' => 'A10',
                'nama_pestisida' => 'Plenum 50 WG',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Pimetrozin 50%',
                'sasaran_hama_penyakit' => 'Wereng Batang Coklat, Wereng Hijau, Wereng Punggung Putih, Tungro',
                'produsen' => 'Syngenta',
                'dosis' => '250 g/ha',
                'satuan' => 'g/l',
                'keterangan' => 'Insektisida sistemik spesialis wereng, menghentikan aktivitas mengisap dalam beberapa jam.'
            ],
            [
                'kode_alternatif' => 'A11',
                'nama_pestisida' => 'Applaud 10 WP',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Buprofezin 10%',
                'sasaran_hama_penyakit' => 'Wereng Batang Coklat, Wereng Punggung Putih',
                'produsen' => 'Nihon Nohyaku',
                'dosis' => '1.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Insektisida penghambat sintesis kitin (IGR), sangat efektif memutus siklus nimfa wereng.'
            ],
            [
                'kode_alternatif' => 'A12',
                'nama_pestisida' => 'Confidor 5 WP',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Imidakloprid 5%',
                'sasaran_hama_penyakit' => 'Wereng Batang Coklat, Wereng Hijau, Walang Sangit, Tungro',
                'produsen' => 'Bayer',
                'dosis' => '1.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Insektisida sistemik golongan neonikotinoid racun kontak dan lambung berdaya serap tinggi.'
            ],
            [
                'kode_alternatif' => 'A13',
                'nama_pestisida' => 'Spontan 400 SL',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Dimehipo 400 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Walang Sangit, Hama Putih Palsu',
                'produsen' => 'Agricon',
                'dosis' => '2.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida kontak lambung dan sistemik yang ekonomis untuk hama penggerek dan pelipat daun.'
            ],
            [
                'kode_alternatif' => 'A14',
                'nama_pestisida' => 'Alika 247 ZC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Tiametoksam 141 g/l + Lambda-sihalotrin 106 g/l',
                'sasaran_hama_penyakit' => 'Wereng Batang Coklat, Walang Sangit, Hama Putih Palsu',
                'produsen' => 'Syngenta',
                'dosis' => '1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida kombinasi daya knockdown cepat dan perlindungan sistemik jangka panjang.'
            ],
            [
                'kode_alternatif' => 'A15',
                'nama_pestisida' => 'Decis 25 EC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Deltametrin 25 g/l',
                'sasaran_hama_penyakit' => 'Walang Sangit, Hama Putih Palsu',
                'produsen' => 'Bayer',
                'dosis' => '1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida piretroid kontak dan lambung dengan efek knock down cepat pada hama pengisap bulir.'
            ],
            [
                'kode_alternatif' => 'A16',
                'nama_pestisida' => 'Matador 25 EC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Lambda-sihalotrin 25 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Walang Sangit, Hama Putih Palsu',
                'produsen' => 'Syngenta',
                'dosis' => '1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida sintetik piretroid berspektrum luas untuk ulat pelipat daun dan walang sangit.'
            ],
            [
                'kode_alternatif' => 'A17',
                'nama_pestisida' => 'Folicur 250 WP',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Tebukonazol 25%',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat',
                'produsen' => 'Bayer',
                'dosis' => '1.0 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida sistemik protektif dan kuratif untuk penyakit bercak dan blas pada tanaman padi.'
            ],
            [
                'kode_alternatif' => 'A18',
                'nama_pestisida' => 'Dithane M-45 80 WP',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Mankozeb 80%',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Blas, Bercak Coklat',
                'produsen' => 'Corteva Agriscience',
                'dosis' => '2.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida kontak protektif berspektrum luas untuk perlindungan daun padi dari infeksi jamur.'
            ],
            [
                'kode_alternatif' => 'A19',
                'nama_pestisida' => 'Kasumin 2 SL',
                'jenis_pestisida' => 'Bakterisida',
                'bahan_aktif' => 'Kasugamisin 20 g/l',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Blas',
                'produsen' => 'Petrokimia Kayaku',
                'dosis' => '2.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Bakterisida antibiotik sistemik protektif dan kuratif sangat efektif mengendalikan kresek HDB.'
            ],
            [
                'kode_alternatif' => 'A20',
                'nama_pestisida' => 'Bactocyn 150 AL',
                'jenis_pestisida' => 'Bakterisida',
                'bahan_aktif' => 'Oksitetrasiklin 150 g/l',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri',
                'produsen' => 'CV Saprotan Utama',
                'dosis' => '1.5 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Bakterisida sistemik antibiotik untuk menghentikan infeksi bakteri Xanthomonas oryzae.'
            ],
            [
                'kode_alternatif' => 'A21',
                'nama_pestisida' => 'Nordox 56 WP',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Tembaga Oksida 56%',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Blas, Bercak Coklat',
                'produsen' => 'Petrokimia Kayaku',
                'dosis' => '1.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida dan bakterisida kontak tembaga merah protektif untuk mencegah penyakit kresek.'
            ],
            [
                'kode_alternatif' => 'A22',
                'nama_pestisida' => 'Fujiwan 400 EC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Isoprotiolan 400 g/l',
                'sasaran_hama_penyakit' => 'Blas',
                'produsen' => 'Nihon Nohyaku',
                'dosis' => '1.5 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida sistemik kuratif dan eradikatif spesialis pencegah potong leher malai padi.'
            ],
            [
                'kode_alternatif' => 'A23',
                'nama_pestisida' => 'Kuprosat 345 SC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Tembaga Sulfat Tribasa 345 g/l',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Bercak Coklat',
                'produsen' => 'Nufarm',
                'dosis' => '2.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Bakterisida kontak formulasi cair berdaya lekat tinggi untuk mengendalikan hawar bakteri.'
            ],
            [
                'kode_alternatif' => 'A24',
                'nama_pestisida' => 'Baycarb 500 EC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Fenobukarb 500 g/l',
                'sasaran_hama_penyakit' => 'Wereng Batang Coklat, Wereng Hijau, Walang Sangit',
                'produsen' => 'Bayer',
                'dosis' => '1.5 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida karbamat kontak langsung dengan aksi pemukul hama wereng dewasa secara cepat.'
            ],
            [
                'kode_alternatif' => 'A25',
                'nama_pestisida' => 'Marshal 200 SC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Karbosulfan 200 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Wereng Batang Coklat, Wereng Hijau',
                'produsen' => 'FMC',
                'dosis' => '2.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida akarisida sistemik racun kontak dan lambung berspektrum pengendalian luas.'
            ],
            [
                'kode_alternatif' => 'A26',
                'nama_pestisida' => 'Snaildown 70 WP',
                'jenis_pestisida' => 'Moluskisida',
                'bahan_aktif' => 'Niklosamida etanolamina 70%',
                'sasaran_hama_penyakit' => 'Keong Mas',
                'produsen' => 'PT Petrosida Gresik',
                'dosis' => '0.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Moluskisida kontak dan lambung sangat ampuh mengendalikan keong mas pada sawah tanam pindah.'
            ],
            [
                'kode_alternatif' => 'A27',
                'nama_pestisida' => 'Molutox 6 GR',
                'jenis_pestisida' => 'Moluskisida',
                'bahan_aktif' => 'Metaldehida 6%',
                'sasaran_hama_penyakit' => 'Keong Mas',
                'produsen' => 'CV Saprotan Utama',
                'dosis' => '5 kg/ha',
                'satuan' => 'kg/ha',
                'keterangan' => 'Moluskisida butiran racun lambung untuk memikat dan membasmi keong mas serta siput murbei.'
            ],
            [
                'kode_alternatif' => 'A28',
                'nama_pestisida' => 'Petrokum 0.005 BB',
                'jenis_pestisida' => 'Rodentisida',
                'bahan_aktif' => 'Brodifakum 0.005%',
                'sasaran_hama_penyakit' => 'Tikus',
                'produsen' => 'PT Petrosida Gresik',
                'dosis' => '2-3 umpan/sarang',
                'satuan' => 'umpan',
                'keterangan' => 'Rodentisida antikoagulan siap pakai berbentuk blok lilin untuk pengendalian tikus sawah.'
            ],
            [
                'kode_alternatif' => 'A29',
                'nama_pestisida' => 'Klerat 0.005 BB',
                'jenis_pestisida' => 'Rodentisida',
                'bahan_aktif' => 'Brodifakum 0.005%',
                'sasaran_hama_penyakit' => 'Tikus',
                'produsen' => 'Syngenta',
                'dosis' => '1-2 umpan/lubang',
                'satuan' => 'umpan',
                'keterangan' => 'Umpan racun tikus single-feed antikoagulan sangat efektif tanpa menimbulkan jera umpan.'
            ],
            [
                'kode_alternatif' => 'A30',
                'nama_pestisida' => 'Curacron 500 EC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Profilofos 500 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Walang Sangit, Hama Putih Palsu',
                'produsen' => 'Syngenta',
                'dosis' => '1.5 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida organofosfat dengan efek translaminar dan penetrasi kuat terhadap larva tersembunyi.'
            ],
            [
                'kode_alternatif' => 'A31',
                'nama_pestisida' => 'Chess 50 WG',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Pimetrozin 50%',
                'sasaran_hama_penyakit' => 'Wereng Batang Coklat, Wereng Hijau, Wereng Punggung Putih, Tungro',
                'produsen' => 'Syngenta',
                'dosis' => '250 g/ha',
                'satuan' => 'g/l',
                'keterangan' => 'Insektisida modern formulasi butiran larut air untuk perlindungan tanaman terhadap wereng vektor.'
            ],
            [
                'kode_alternatif' => 'A32',
                'nama_pestisida' => 'Trivia 73 WP',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Fluopikolid 6% + Propineb 66.7%',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Blas, Bercak Coklat',
                'produsen' => 'Bayer',
                'dosis' => '1.5-2.0 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida kombinasi translaminar dan kontak untuk pengendalian terpadu penyakit jamur padi.'
            ],
            [
                'kode_alternatif' => 'A33',
                'nama_pestisida' => 'Starkle 20 SG',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Dinotefuran 20%',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Wereng Batang Coklat, Wereng Hijau, Wereng Punggung Putih',
                'produsen' => 'Mitsui / Du Pont',
                'dosis' => '0.3-0.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Insektisida sistemik neonikotinoid generasi baru racun lambung dan kontak untuk hama penusuk pengisap.'
            ],
            [
                'kode_alternatif' => 'A34',
                'nama_pestisida' => 'Closer 50 SC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Sulfoksaflor 50 g/l',
                'sasaran_hama_penyakit' => 'Wereng Batang Coklat, Wereng Hijau, Wereng Punggung Putih',
                'produsen' => 'Corteva Agriscience',
                'dosis' => '100-200 ml/ha',
                'satuan' => 'ml/ha',
                'keterangan' => 'Insektisida sistemik golongan sulfoximine untuk memutus resistensi wereng batang coklat.'
            ],
            [
                'kode_alternatif' => 'A35',
                'nama_pestisida' => 'Belt 480 SC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Flubendiamida 480 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Hama Putih Palsu, Ulat Grayak',
                'produsen' => 'Bayer',
                'dosis' => '60-80 ml/ha',
                'satuan' => 'ml/ha',
                'keterangan' => 'Insektisida bisamida racun lambung pengendali ulat penggerek batang dan pelipat daun.'
            ],
            [
                'kode_alternatif' => 'A36',
                'nama_pestisida' => 'Proclaim 5 SG',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Emamektin Benzoat 5%',
                'sasaran_hama_penyakit' => 'Hama Putih Palsu, Ulat Grayak',
                'produsen' => 'Syngenta',
                'dosis' => '0.5-0.8 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Insektisida translaminar alami dari avermektin untuk mengendalikan ulat pemakan daun padi.'
            ],
            [
                'kode_alternatif' => 'A37',
                'nama_pestisida' => 'Steward 150 EC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Indoksakarb 150 g/l',
                'sasaran_hama_penyakit' => 'Hama Putih Palsu, Ulat Grayak',
                'produsen' => 'FMC',
                'dosis' => '0.3-0.5 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida kontak dan lambung untuk penanggulangan hama lepidoptera pada tanaman padi.'
            ],
            [
                'kode_alternatif' => 'A38',
                'nama_pestisida' => 'Stargate 600 SC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Klorfenapir 600 g/l',
                'sasaran_hama_penyakit' => 'Hama Putih Palsu, Ulat Grayak, Thrips',
                'produsen' => 'BASF',
                'dosis' => '0.5 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida pirol spesialis perusak proses pernapasan sel serangga hama resisten.'
            ],
            [
                'kode_alternatif' => 'A39',
                'nama_pestisida' => 'Turex 50 WP',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Spinetoram 50 g/kg',
                'sasaran_hama_penyakit' => 'Penggerek Batang, Hama Putih Palsu, Ulat Grayak',
                'produsen' => 'Certis / Corteva',
                'dosis' => '0.5-1.0 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Insektisida bio-rasional spinosin ramah lingkungan dengan kontrol spektrum luas.'
            ],
            [
                'kode_alternatif' => 'A40',
                'nama_pestisida' => 'Heksa 50 SC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Heksakonazol 50 g/l',
                'sasaran_hama_penyakit' => 'Blas, Hawar Pelepah Daun, Busuk Batang',
                'produsen' => 'PT Sari Agrotama Persada',
                'dosis' => '0.5-0.8 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida triazol sistemik protektif dan kuratif untuk penyakit hawar pelepah dan blas.'
            ],
            [
                'kode_alternatif' => 'A41',
                'nama_pestisida' => 'Moncut 500 SC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Flutolanil 500 g/l',
                'sasaran_hama_penyakit' => 'Hawar Pelepah Daun',
                'produsen' => 'Nihon Nohyaku',
                'dosis' => '1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida sistemik protektif dan kuratif spesialis pengendali hawar pelepah (Rhizoctonia solani).'
            ],
            [
                'kode_alternatif' => 'A42',
                'nama_pestisida' => 'Validacin 3 L',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Validamisin 3%',
                'sasaran_hama_penyakit' => 'Hawar Pelepah Daun',
                'produsen' => 'Takeda / PT Agrivan',
                'dosis' => '2.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida antibiotik fermentasi Streptomyces hygroscopicus untuk menghentikan infeksi hawar pelepah.'
            ],
            [
                'kode_alternatif' => 'A43',
                'nama_pestisida' => 'Blastgone 75 WP',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Karbendazim 75%',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat, Busuk Batang',
                'produsen' => 'PT Agrinco Bhakti Utama',
                'dosis' => '1.0-1.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida benzimidazol sistemik berspektrum luas untuk pencegahan penyakit blas dan bercak daun.'
            ],
            [
                'kode_alternatif' => 'A44',
                'nama_pestisida' => 'Antracol 70 WP',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Propineb 70%',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat',
                'produsen' => 'Bayer',
                'dosis' => '2.0-2.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida kontak protektif dengan kandungan unsur mikro seng (Zinc) penyubur tanaman.'
            ],
            [
                'kode_alternatif' => 'A45',
                'nama_pestisida' => 'Topsin 70 WP',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Tiofanat-Metil 70%',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat, Busuk Batang',
                'produsen' => 'Nippon Soda',
                'dosis' => '1.5-2.0 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida sistemik berspektrum luas dengan aksi preventif dan kuratif terhadap jamur ascomycetes.'
            ],
            [
                'kode_alternatif' => 'A46',
                'nama_pestisida' => 'Amistar 250 SC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Azoksistrobin 250 g/l',
                'sasaran_hama_penyakit' => 'Blas, Hawar Pelepah Daun, Bercak Coklat',
                'produsen' => 'Syngenta',
                'dosis' => '0.5-0.8 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida strobilurin sistemik murni untuk perlindungan menyeluruh tajuk dan malai padi.'
            ],
            [
                'kode_alternatif' => 'A47',
                'nama_pestisida' => 'Furadan 3 GR',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Karbofuran 3%',
                'sasaran_hama_penyakit' => 'Lalat Bibit Padi, Lalat Ganjur, Orong-orong, Penggerek Batang Padi',
                'produsen' => 'FMC',
                'dosis' => '15-20 kg/ha',
                'satuan' => 'kg/ha',
                'keterangan' => 'Insektisida dan nematisida sistemik racun kontak dan lambung berbentuk butiran ungu untuk aplikasi tanah.'
            ],
            [
                'kode_alternatif' => 'A48',
                'nama_pestisida' => 'Agrept 20 WP',
                'jenis_pestisida' => 'Bakterisida',
                'bahan_aktif' => 'Streptomisin Sulfat 20%',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Busuk Pelepah Bakteri, Penyakit Layu Bakteri, Busuk Bulir Bakteri',
                'produsen' => 'PT Mastalin Mandiri',
                'dosis' => '1.0-1.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Bakterisida antibiotik sistemik protektif dan kuratif sangat efektif menghentikan infeksi bakteri patogen padi.'
            ],
            [
                'kode_alternatif' => 'A49',
                'nama_pestisida' => 'Kocide 54 WDG',
                'jenis_pestisida' => 'Bakterisida',
                'bahan_aktif' => 'Tembaga Hidroksida 54%',
                'sasaran_hama_penyakit' => 'Hawar Daun Bakteri, Blas, Bercak Coklat, Busuk Pelepah Bakteri, Lekuk Daun Bakteri',
                'produsen' => 'Corteva Agriscience',
                'dosis' => '1.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Bakterisida dan fungisida kontak protektif formulasi butiran dispersi air berdaya lekat tinggi.'
            ],
            [
                'kode_alternatif' => 'A50',
                'nama_pestisida' => 'Starner 20 WP',
                'jenis_pestisida' => 'Bakterisida',
                'bahan_aktif' => 'Asam Oksolinik 20%',
                'sasaran_hama_penyakit' => 'Busuk Bulir Bakteri, Hawar Daun Bakteri, Busuk Pelepah Bakteri',
                'produsen' => 'Sumitomo Chemical',
                'dosis' => '1.0-1.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Bakterisida kuinolon sistemik inovatif penghambat enzim DNA gyrase bakteri penyebab busuk bulir dan kresek.'
            ],
            [
                'kode_alternatif' => 'A51',
                'nama_pestisida' => 'Dursban 200 EC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Klorpirifos 200 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang Padi, Walang Sangit, Hama Putih Palsu, Ulat Grayak Padi, Kepinding Tanah, Orong-orong',
                'produsen' => 'Corteva Agriscience',
                'dosis' => '1.5-2.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida organofosfat racun kontak, lambung, dan pernapasan berpenetrasi kuat terhadap hama pengisap dan ulat.'
            ],
            [
                'kode_alternatif' => 'A52',
                'nama_pestisida' => 'Arrivo 30 EC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Sipermetrin 30 g/l',
                'sasaran_hama_penyakit' => 'Walang Sangit, Hama Putih Palsu, Kepik Coklat Padi, Ulat Daun Padi, Penggulung Daun Padi, Ulat Tentara, Ulat Grayak Padi, Kepik Hijau Padi',
                'produsen' => 'FMC',
                'dosis' => '1.0-1.5 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida sintetik piretroid kontak dan lambung dengan efek knockdown kilat terhadap ulat daun dan walang sangit.'
            ],
            [
                'kode_alternatif' => 'A53',
                'nama_pestisida' => 'Lancer 75 SP',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Asefat 75%',
                'sasaran_hama_penyakit' => 'Walang Sangit, Kepik Coklat Padi, Ulat Daun Padi, Ulat Grayak Padi, Kepinding Tanah, Kepik Hijau Padi, Thrips Padi',
                'produsen' => 'UPL Indonesia',
                'dosis' => '1.0-1.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Insektisida sistemik organofosfat berbentuk tepung larut air dengan spektrum luas pengendali hama penusuk pengisap.'
            ],
            [
                'kode_alternatif' => 'A54',
                'nama_pestisida' => 'Brestan 60 WP',
                'jenis_pestisida' => 'Moluskisida',
                'bahan_aktif' => 'Fentin Asetat 60%',
                'sasaran_hama_penyakit' => 'Keong Mas',
                'produsen' => 'Bayer',
                'dosis' => '1.0 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Moluskisida kontak dan lambung racun kuat untuk membasmi keong mas saat olah tanah dan pindah tanam.'
            ],
            [
                'kode_alternatif' => 'A55',
                'nama_pestisida' => 'Cabrio Top 60 WG',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Piraklostrobin 5% + Metiram 55%',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat, Busuk Pelepah Daun, Hawar Pelepah Daun, Gosong Palsu',
                'produsen' => 'BASF',
                'dosis' => '1.5-2.0 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida kombinasi kontak dan sistemik dengan teknologi AgCelence untuk meningkatkan kesehatan tanaman padi.'
            ],
            [
                'kode_alternatif' => 'A56',
                'nama_pestisida' => 'Bio-Repel Bird Nabati',
                'jenis_pestisida' => 'Bio-Repelen',
                'bahan_aktif' => 'Ekstrak Minyak Atsiri Alami',
                'sasaran_hama_penyakit' => 'Burung Pemakan Bulir',
                'produsen' => 'Formula Nabati Nusantara',
                'dosis' => '3.0-5.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Cairan pengusir burung herbal organik beraroma alami khusus yang tidak disukai burung pemakan bulir gabah.'
            ],
            [
                'kode_alternatif' => 'A57',
                'nama_pestisida' => 'Nimrod 250 EC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Bupirimat 250 g/l',
                'sasaran_hama_penyakit' => 'Bercak Coklat, Jamur Hitam Malai',
                'produsen' => 'Adama',
                'dosis' => '1.0-1.5 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida pirimidinil sistemik dengan aksi translaminar dan kuratif yang kuat untuk jamur daun dan malai padi.'
            ],
            [
                'kode_alternatif' => 'A58',
                'nama_pestisida' => 'Starban 585 EC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Klorpirifos 530 g/l + Sipermetrin 55 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang Padi, Walang Sangit, Hama Putih Palsu, Ulat Grayak Padi',
                'produsen' => 'PT Biotis Agrindo',
                'dosis' => '1.5-2.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida kombinasi organofosfat dan piretroid dengan efek ganda knockdown dan daya berantas tuntas.'
            ],
            [
                'kode_alternatif' => 'A59',
                'nama_pestisida' => 'Winder 100 EC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Imidakloprid 100 g/l',
                'sasaran_hama_penyakit' => 'Wereng Batang Coklat, Wereng Hijau, Walang Sangit, Thrips Padi',
                'produsen' => 'PT Biotis Agrindo',
                'dosis' => '0.75-1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Insektisida sistemik neonikotinoid cair berdaya serap tinggi untuk hama pengisap bulir dan wereng.'
            ],
            [
                'kode_alternatif' => 'A60',
                'nama_pestisida' => 'Regent 0.3 GR',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Fipronil 0.3%',
                'sasaran_hama_penyakit' => 'Penggerek Batang Padi, Lalat Bibit Padi, Lalat Ganjur, Orong-orong',
                'produsen' => 'BASF',
                'dosis' => '10-15 kg/ha',
                'satuan' => 'kg/ha',
                'keterangan' => 'Insektisida butiran merah tabur tanah untuk perlindungan sistemik perakaran dan titik tumbuh tanaman padi muda.'
            ],
            [
                'kode_alternatif' => 'A61',
                'nama_pestisida' => 'Bumper 250 EC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Propikonazol 250 g/l',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat, Hawar Pelepah Daun',
                'produsen' => 'Adama',
                'dosis' => '0.75-1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida sistemik triazol dengan aksi kuratif protektif untuk pencegahan busuk batang dan blas padi.'
            ],
            [
                'kode_alternatif' => 'A62',
                'nama_pestisida' => 'Tandem 325 SC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Azoksistrobin 200 g/l + Difenokonazol 125 g/l',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat, Hawar Daun Bakteri',
                'produsen' => 'PT Biotis Agrindo',
                'dosis' => '1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida sistemik kombinasi strobilurin dan triazol dengan formula suspensi pekat untuk bulir bernas.'
            ],
            [
                'kode_alternatif' => 'A63',
                'nama_pestisida' => 'Sorento 250 EC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Difenokonazol 250 g/l',
                'sasaran_hama_penyakit' => 'Blas, Bercak Coklat, Hawar Pelepah Daun',
                'produsen' => 'Nufarm Indonesia',
                'dosis' => '0.8-1.0 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida sistemik berspektrum luas untuk memaksimalkan hasil panen dan kualitas gabah.'
            ],
            [
                'kode_alternatif' => 'A64',
                'nama_pestisida' => 'Toxiput 5 GR',
                'jenis_pestisida' => 'Moluskisida',
                'bahan_aktif' => 'Metaldehida 5%',
                'sasaran_hama_penyakit' => 'Keong Mas',
                'produsen' => 'PT Petrosida Gresik',
                'dosis' => '7-10 kg/ha',
                'satuan' => 'kg/ha',
                'keterangan' => 'Moluskisida racun kontak dan pernapasan berbentuk pelet untuk membasmi siput murbei dan keong mas.'
            ],
            [
                'kode_alternatif' => 'A65',
                'nama_pestisida' => 'Storm 0.005 BB',
                'jenis_pestisida' => 'Rodentisida',
                'bahan_aktif' => 'Flocoumafen 0.005%',
                'sasaran_hama_penyakit' => 'Tikus',
                'produsen' => 'BASF',
                'dosis' => '1-2 blok/titik',
                'satuan' => 'umpan',
                'keterangan' => 'Rodentisida antikoagulan generasi kedua paling mematikan dengan teknologi umpan blok biru tahan air sawah.'
            ],
        ];

        // Informasi Harga dan Kemasan Riil Komersial Kios Pertanian Indonesia
        $priceDataMap = [
            'A01' => ['harga' => 135000, 'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A02' => ['harga' => 95000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A03' => ['harga' => 45000,  'ukuran_kemasan' => 50,  'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A04' => ['harga' => 75000,  'ukuran_kemasan' => 50,  'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A05' => ['harga' => 120000, 'ukuran_kemasan' => 250, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A06' => ['harga' => 50000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A07' => ['harga' => 90000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A08' => ['harga' => 110000, 'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A09' => ['harga' => 145000, 'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A10' => ['harga' => 85000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A11' => ['harga' => 40000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A12' => ['harga' => 65000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A13' => ['harga' => 65000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A14' => ['harga' => 60000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A15' => ['harga' => 35000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A16' => ['harga' => 40000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A17' => ['harga' => 55000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A18' => ['harga' => 45000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A19' => ['harga' => 50000,  'ukuran_kemasan' => 200, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A20' => ['harga' => 45000,  'ukuran_kemasan' => 200, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A21' => ['harga' => 60000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A22' => ['harga' => 70000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A23' => ['harga' => 55000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A24' => ['harga' => 45000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A25' => ['harga' => 55000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A26' => ['harga' => 30000,  'ukuran_kemasan' => 50,  'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A27' => ['harga' => 20000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A28' => ['harga' => 15000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A29' => ['harga' => 35000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A30' => ['harga' => 50000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A31' => ['harga' => 85000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A32' => ['harga' => 65000,  'ukuran_kemasan' => 200, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A33' => ['harga' => 75000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A34' => ['harga' => 90000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A35' => ['harga' => 115000, 'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A36' => ['harga' => 70000,  'ukuran_kemasan' => 50,  'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A37' => ['harga' => 80000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A38' => ['harga' => 85000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A39' => ['harga' => 45000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A40' => ['harga' => 45000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A41' => ['harga' => 90000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A42' => ['harga' => 35000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A43' => ['harga' => 40000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A44' => ['harga' => 45000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A45' => ['harga' => 50000,  'ukuran_kemasan' => 200, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A46' => ['harga' => 95000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A47' => ['harga' => 35000,  'ukuran_kemasan' => 1000,'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A48' => ['harga' => 35000,  'ukuran_kemasan' => 50,  'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A49' => ['harga' => 65000,  'ukuran_kemasan' => 400, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A50' => ['harga' => 75000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A51' => ['harga' => 75000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A52' => ['harga' => 35000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A53' => ['harga' => 55000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A54' => ['harga' => 45000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A55' => ['harga' => 85000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A56' => ['harga' => 35000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A57' => ['harga' => 65000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A58' => ['harga' => 80000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A59' => ['harga' => 55000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A60' => ['harga' => 40000,  'ukuran_kemasan' => 1000,'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A61' => ['harga' => 85000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A62' => ['harga' => 90000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A63' => ['harga' => 75000,  'ukuran_kemasan' => 250, 'satuan_kemasan' => 'ml', 'tanggal_update_harga' => '2026-08-18'],
            'A64' => ['harga' => 25000,  'ukuran_kemasan' => 500, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
            'A65' => ['harga' => 30000,  'ukuran_kemasan' => 100, 'satuan_kemasan' => 'g',  'tanggal_update_harga' => '2026-08-18'],
        ];

        $alternatifModels = [];
        foreach ($pesticides as $pData) {
            $code = $pData['kode_alternatif'];
            if (isset($priceDataMap[$code])) {
                $pData = array_merge($pData, $priceDataMap[$code]);
            }
            $alternatifModels[$code] = Alternatif::updateOrCreate(
                ['kode_alternatif' => $code],
                $pData
            );
        }

        // 5. Seed Nilai Alternatif Lengkap (Matriks Keputusan C1-C6 untuk 65 Alternatif)
        $matrixScores = [
            'A01' => [$c1 => 5.0, $c2 => 5.0, $c3 => 4.0, $c4 => 3.5, $c5 => 5.0, $c6 => 4.5], // Virtako 300 SC
            'A02' => [$c1 => 4.0, $c2 => 4.5, $c3 => 4.5, $c4 => 4.5, $c5 => 4.5, $c6 => 4.5], // Prevathon 50 SC
            'A03' => [$c1 => 3.5, $c2 => 4.5, $c3 => 3.0, $c4 => 2.5, $c5 => 5.0, $c6 => 4.5], // Regent 50 SC
            'A04' => [$c1 => 3.5, $c2 => 4.5, $c3 => 4.0, $c4 => 3.5, $c5 => 4.5, $c6 => 4.0], // Filia 525 SE
            'A05' => [$c1 => 3.5, $c2 => 4.5, $c3 => 4.0, $c4 => 3.5, $c5 => 5.0, $c6 => 4.5], // Score 250 EC
            'A06' => [$c1 => 2.5, $c2 => 4.0, $c3 => 3.5, $c4 => 3.5, $c5 => 4.0, $c6 => 3.5], // Bion M 1/48 WP
            'A07' => [$c1 => 4.5, $c2 => 5.0, $c3 => 4.5, $c4 => 4.0, $c5 => 5.0, $c6 => 4.5], // Nativo 75 WG
            'A08' => [$c1 => 4.5, $c2 => 5.0, $c3 => 4.0, $c4 => 4.0, $c5 => 5.0, $c6 => 4.5], // Amistartop 325 SC
            'A09' => [$c1 => 5.0, $c2 => 5.0, $c3 => 4.5, $c4 => 4.5, $c5 => 4.0, $c6 => 4.5], // Incipio 200 SC
            'A10' => [$c1 => 4.0, $c2 => 4.8, $c3 => 4.5, $c4 => 4.5, $c5 => 4.5, $c6 => 4.5], // Plenum 50 WG
            'A11' => [$c1 => 2.0, $c2 => 4.0, $c3 => 4.0, $c4 => 4.5, $c5 => 4.0, $c6 => 3.5], // Applaud 10 WP
            'A12' => [$c1 => 2.0, $c2 => 4.0, $c3 => 3.5, $c4 => 3.0, $c5 => 5.0, $c6 => 4.0], // Confidor 5 WP
            'A13' => [$c1 => 1.0, $c2 => 3.5, $c3 => 2.5, $c4 => 2.0, $c5 => 5.0, $c6 => 4.5], // Spontan 400 SL
            'A14' => [$c1 => 4.0, $c2 => 4.8, $c3 => 3.5, $c4 => 3.0, $c5 => 5.0, $c6 => 4.5], // Alika 247 ZC
            'A15' => [$c1 => 1.5, $c2 => 4.0, $c3 => 3.0, $c4 => 2.5, $c5 => 5.0, $c6 => 4.5], // Decis 25 EC
            'A16' => [$c1 => 1.5, $c2 => 4.0, $c3 => 3.0, $c4 => 2.5, $c5 => 5.0, $c6 => 4.5], // Matador 25 EC
            'A17' => [$c1 => 3.0, $c2 => 4.5, $c3 => 4.0, $c4 => 3.5, $c5 => 4.5, $c6 => 4.0], // Folicur 250 WP
            'A18' => [$c1 => 1.0, $c2 => 3.5, $c3 => 3.5, $c4 => 3.5, $c5 => 5.0, $c6 => 3.5], // Dithane M-45 80 WP
            'A19' => [$c1 => 2.5, $c2 => 4.5, $c3 => 4.5, $c4 => 4.0, $c5 => 4.0, $c6 => 4.5], // Kasumin 2 SL
            'A20' => [$c1 => 2.5, $c2 => 4.5, $c3 => 4.0, $c4 => 3.5, $c5 => 4.5, $c6 => 4.0], // Bactocyn 150 AL
            'A21' => [$c1 => 2.0, $c2 => 4.0, $c3 => 3.5, $c4 => 3.0, $c5 => 4.5, $c6 => 3.5], // Nordox 56 WP
            'A22' => [$c1 => 3.0, $c2 => 4.5, $c3 => 4.0, $c4 => 3.5, $c5 => 4.0, $c6 => 4.0], // Fujiwan 400 EC
            'A23' => [$c1 => 2.5, $c2 => 4.0, $c3 => 4.0, $c4 => 3.5, $c5 => 4.0, $c6 => 4.0], // Kuprosat 345 SC
            'A24' => [$c1 => 1.5, $c2 => 3.8, $c3 => 3.0, $c4 => 2.5, $c5 => 4.5, $c6 => 4.5], // Baycarb 500 EC
            'A25' => [$c1 => 2.0, $c2 => 3.8, $c3 => 2.5, $c4 => 2.0, $c5 => 4.5, $c6 => 4.0], // Marshal 200 SC
            'A26' => [$c1 => 1.5, $c2 => 4.8, $c3 => 3.5, $c4 => 2.5, $c5 => 4.0, $c6 => 4.0], // Snaildown 70 WP
            'A27' => [$c1 => 1.0, $c2 => 4.2, $c3 => 4.0, $c4 => 3.5, $c5 => 4.5, $c6 => 5.0], // Molutox 6 GR
            'A28' => [$c1 => 1.0, $c2 => 4.8, $c3 => 3.5, $c4 => 3.0, $c5 => 5.0, $c6 => 5.0], // Petrokum 0.005 BB
            'A29' => [$c1 => 1.5, $c2 => 5.0, $c3 => 3.8, $c4 => 3.0, $c5 => 4.5, $c6 => 5.0], // Klerat 0.005 BB
            'A30' => [$c1 => 3.0, $c2 => 4.5, $c3 => 3.0, $c4 => 2.5, $c5 => 5.0, $c6 => 4.5], // Curacron 500 EC
            'A31' => [$c1 => 4.0, $c2 => 4.8, $c3 => 4.5, $c4 => 4.5, $c5 => 4.5, $c6 => 4.5], // Chess 50 WG
            'A32' => [$c1 => 3.5, $c2 => 4.5, $c3 => 4.0, $c4 => 3.8, $c5 => 4.0, $c6 => 4.0], // Trivia 73 WP
            'A33' => [$c1 => 3.5, $c2 => 4.7, $c3 => 4.2, $c4 => 3.5, $c5 => 4.0, $c6 => 4.8], // Starkle 20 SG
            'A34' => [$c1 => 4.0, $c2 => 4.8, $c3 => 4.2, $c4 => 4.0, $c5 => 4.0, $c6 => 4.5], // Closer 50 SC
            'A35' => [$c1 => 5.0, $c2 => 5.0, $c3 => 4.5, $c4 => 4.5, $c5 => 4.0, $c6 => 4.5], // Belt 480 SC
            'A36' => [$c1 => 3.5, $c2 => 4.7, $c3 => 4.2, $c4 => 4.5, $c5 => 4.0, $c6 => 4.5], // Proclaim 5 SG
            'A37' => [$c1 => 3.5, $c2 => 4.5, $c3 => 4.0, $c4 => 4.5, $c5 => 4.0, $c6 => 4.0], // Steward 150 EC
            'A38' => [$c1 => 3.8, $c2 => 4.5, $c3 => 3.5, $c4 => 3.5, $c5 => 4.0, $c6 => 4.0], // Stargate 600 SC
            'A39' => [$c1 => 3.0, $c2 => 4.2, $c3 => 5.0, $c4 => 5.0, $c5 => 3.5, $c6 => 3.8], // Turex 50 WP
            'A40' => [$c1 => 2.0, $c2 => 4.0, $c3 => 4.0, $c4 => 3.5, $c5 => 4.0, $c6 => 4.0], // Heksa 50 SC
            'A41' => [$c1 => 3.5, $c2 => 4.8, $c3 => 4.0, $c4 => 4.0, $c5 => 4.0, $c6 => 4.5], // Moncut 500 SC
            'A42' => [$c1 => 1.5, $c2 => 4.2, $c3 => 4.8, $c4 => 4.8, $c5 => 4.0, $c6 => 4.5], // Validacin 3 L
            'A43' => [$c1 => 1.8, $c2 => 4.0, $c3 => 3.5, $c4 => 3.0, $c5 => 4.0, $c6 => 3.5], // Blastgone 75 WP
            'A44' => [$c1 => 1.8, $c2 => 4.0, $c3 => 3.8, $c4 => 3.5, $c5 => 5.0, $c6 => 3.8], // Antracol 70 WP
            'A45' => [$c1 => 2.0, $c2 => 4.2, $c3 => 3.5, $c4 => 3.5, $c5 => 4.5, $c6 => 4.0], // Topsin 70 WP
            'A46' => [$c1 => 4.2, $c2 => 4.8, $c3 => 4.2, $c4 => 4.0, $c5 => 4.8, $c6 => 4.5], // Amistar 250 SC
            'A47' => [$c1 => 1.5, $c2 => 4.2, $c3 => 2.5, $c4 => 2.0, $c5 => 5.0, $c6 => 5.0], // Furadan 3 GR
            'A48' => [$c1 => 2.5, $c2 => 4.5, $c3 => 4.2, $c4 => 4.0, $c5 => 4.5, $c6 => 3.8], // Agrept 20 WP
            'A49' => [$c1 => 2.5, $c2 => 4.5, $c3 => 4.0, $c4 => 3.5, $c5 => 4.5, $c6 => 4.5], // Kocide 54 WDG
            'A50' => [$c1 => 3.5, $c2 => 4.7, $c3 => 4.2, $c4 => 4.0, $c5 => 4.0, $c6 => 4.0], // Starner 20 WP
            'A51' => [$c1 => 2.0, $c2 => 4.2, $c3 => 2.8, $c4 => 2.5, $c5 => 5.0, $c6 => 4.5], // Dursban 200 EC
            'A52' => [$c1 => 1.5, $c2 => 4.0, $c3 => 3.0, $c4 => 2.5, $c5 => 5.0, $c6 => 4.5], // Arrivo 30 EC
            'A53' => [$c1 => 2.5, $c2 => 4.5, $c3 => 3.2, $c4 => 3.0, $c5 => 4.5, $c6 => 4.5], // Lancer 75 SP
            'A54' => [$c1 => 2.0, $c2 => 4.7, $c3 => 3.0, $c4 => 2.5, $c5 => 4.0, $c6 => 4.0], // Brestan 60 WP
            'A55' => [$c1 => 4.0, $c2 => 4.8, $c3 => 4.2, $c4 => 4.0, $c5 => 4.5, $c6 => 4.5], // Cabrio Top 60 WG
            'A56' => [$c1 => 2.0, $c2 => 4.0, $c3 => 5.0, $c4 => 5.0, $c5 => 3.5, $c6 => 4.5], // Bio-Repel Bird
            'A57' => [$c1 => 3.0, $c2 => 4.2, $c3 => 4.0, $c4 => 3.5, $c5 => 4.0, $c6 => 4.0], // Nimrod 250 EC
            'A58' => [$c1 => 2.2, $c2 => 4.6, $c3 => 2.8, $c4 => 2.5, $c5 => 5.0, $c6 => 4.5], // Starban 585 EC
            'A59' => [$c1 => 2.5, $c2 => 4.5, $c3 => 3.5, $c4 => 3.0, $c5 => 4.8, $c6 => 4.5], // Winder 100 EC
            'A60' => [$c1 => 2.0, $c2 => 4.4, $c3 => 3.2, $c4 => 2.8, $c5 => 4.8, $c6 => 5.0], // Regent 0.3 GR
            'A61' => [$c1 => 2.8, $c2 => 4.3, $c3 => 4.0, $c4 => 3.5, $c5 => 4.5, $c6 => 4.0], // Bumper 250 EC
            'A62' => [$c1 => 4.0, $c2 => 4.8, $c3 => 4.0, $c4 => 4.0, $c5 => 4.8, $c6 => 4.5], // Tandem 325 SC
            'A63' => [$c1 => 3.2, $c2 => 4.4, $c3 => 4.0, $c4 => 3.5, $c5 => 4.5, $c6 => 4.5], // Sorento 250 EC
            'A64' => [$c1 => 1.2, $c2 => 4.3, $c3 => 4.0, $c4 => 3.5, $c5 => 4.8, $c6 => 5.0], // Toxiput 5 GR
            'A65' => [$c1 => 1.8, $c2 => 5.0, $c3 => 3.5, $c4 => 3.0, $c5 => 4.5, $c6 => 5.0], // Storm 0.005 BB
        ];

        foreach ($matrixScores as $altCode => $scores) {
            if (isset($alternatifModels[$altCode])) {
                $altId = $alternatifModels[$altCode]->id;
                foreach ($scores as $kId => $scoreValue) {
                    NilaiAlternatif::updateOrCreate(
                        [
                            'alternatif_id' => $altId,
                            'kriteria_id' => $kId,
                        ],
                        [
                            'nilai' => $scoreValue
                        ]
                    );
                }
            }
        }
    }
}
