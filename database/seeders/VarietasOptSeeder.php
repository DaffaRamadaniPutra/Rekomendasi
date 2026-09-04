<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Models\VarietasOpt;
use App\Models\BahanAktif;
use App\Models\Alternatif;
use App\Models\PestisidaOpt;
use App\Models\PestisidaBahanAktif;

class VarietasOptSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Bersihkan entri legacy tidak standar
        Opt::where('kode_opt', 'LIKE', 'OPT%')->delete();
        BahanAktif::where('kode_bahan_aktif', '>', 'BA56')->delete();

        // 1. Seed 60 Varietas Padi Asli Terpopuler & Resmi Kementan / BRIN (V01 - V60)
        $varietasList = [
            // Varietas Sawah Irigasi Utama & Populer (V01 - V16)
            ['kode_varietas' => 'V01', 'nama_varietas' => 'Inpari 32 HDB', 'keterangan' => 'Varietas inbrida sawah irigasi paling populer di Indonesia, tahan hawar daun bakteri (HDB) patotipe III, IV, dan VIII. Rentan terhadap wereng batang coklat biotipe 1, 2, 3.'],
            ['kode_varietas' => 'V02', 'nama_varietas' => 'Ciherang', 'keterangan' => 'Varietas legendaris nasional umur 116-125 hari dengan rasa nasi pulen disukai pasar. Agak rentan terhadap hawar daun bakteri dan wereng coklat.'],
            ['kode_varietas' => 'V03', 'nama_varietas' => 'Mekongga', 'keterangan' => 'Varietas persilangan Galur A2970 dan IR64. Tahan wereng batang coklat biotipe 2 dan 3, agak tahan hawar daun bakteri strain IV.'],
            ['kode_varietas' => 'V04', 'nama_varietas' => 'IR 64', 'keterangan' => 'Varietas tonggak revolusi hijau rasa pulen standar nasional. Agak rentan wereng coklat biotipe baru dan hawar daun bakteri.'],
            ['kode_varietas' => 'V05', 'nama_varietas' => 'Inpari 42 Agritan GSR', 'keterangan' => 'Green Super Rice tahan kekeringan dan hemat pupuk, tahan hawar daun bakteri patotipe III, agak tahan blas.'],
            ['kode_varietas' => 'V06', 'nama_varietas' => 'Inpari 30 Ciherang Sub 1', 'keterangan' => 'Varietas ciherang dengan gen Sub1 yang tahan rendaman banjir total hingga 14 hari pada fase vegetatif.'],
            ['kode_varietas' => 'V07', 'nama_varietas' => 'Situ Bagendit', 'keterangan' => 'Varietas padi gogo/lahan kering toleran kekeringan dan tahan penyakit blas daun ras 033.'],
            ['kode_varietas' => 'V08', 'nama_varietas' => 'Inpari IR Nutri Zinc', 'keterangan' => 'Varietas biofortifikasi tinggi kandungan Zn (zinc) untuk pencegahan stunting nasional. Agak tahan tungro dan blas.'],
            ['kode_varietas' => 'V09', 'nama_varietas' => 'Cigeulis', 'keterangan' => 'Varietas inbrida sawah pulen, tahan wereng batang coklat biotipe 2, agak tahan hawar daun bakteri strain IV.'],
            ['kode_varietas' => 'V10', 'nama_varietas' => 'Inpari 43 Agritan GSR', 'keterangan' => 'Varietas Green Super Rice efisiensi hara tinggi, tahan hawar daun bakteri patotipe III dan VIII, serta tahan blas.'],
            ['kode_varietas' => 'V11', 'nama_varietas' => 'Inpari 33', 'keterangan' => 'Varietas spesialis tahan wereng batang coklat biotipe 1, 2, 3 dan tahan hawar daun bakteri strain III.'],
            ['kode_varietas' => 'V12', 'nama_varietas' => 'PB 42 (IR 42)', 'keterangan' => 'Varietas tipe pera favorit untuk bahan baku olahan nasi goreng, lontong, dan ketupat di Sumatera dan Kalimantan.'],
            ['kode_varietas' => 'V13', 'nama_varietas' => 'Cisokan', 'keterangan' => 'Varietas lokal pera unggul berumur 110 hari yang digemari industri kuliner nusantara.'],
            ['kode_varietas' => 'V14', 'nama_varietas' => 'Batang Piaman', 'keterangan' => 'Varietas spesifik lahan pasang surut dan rawa pesisir dengan adaptasi salinitas moderat.'],
            ['kode_varietas' => 'V15', 'nama_varietas' => 'Memberamo', 'keterangan' => 'Varietas tahan wereng coklat biotipe 1 dan 2, tahan hawar daun bakteri strain III.'],
            ['kode_varietas' => 'V16', 'nama_varietas' => 'Inpari 49 Jembar', 'keterangan' => 'Varietas inbrida potensi hasil mencapai 11.2 ton/ha, berpostur tegak dan agak tahan HDB.'],

            // Varietas Khusus & Aromatik (V17 - V30)
            ['kode_varietas' => 'V17', 'nama_varietas' => 'Sintanur', 'keterangan' => 'Varietas padi sawah inbrida aromatik beraroma wangi pandan alami dengan rasa nasi sangat pulen.'],
            ['kode_varietas' => 'V18', 'nama_varietas' => 'Pandan Wangi Cianjur', 'keterangan' => 'Varietas padi lokal unggul khas Cianjur beraroma pandan kuat dengan nilai ekonomis sangat tinggi.'],
            ['kode_varietas' => 'V19', 'nama_varietas' => 'Inpari 13', 'keterangan' => 'Varietas umur sangat genjah (103 hari), tahan wereng batang coklat biotipe 1, 2, dan 3.'],
            ['kode_varietas' => 'V20', 'nama_varietas' => 'Inpari 18', 'keterangan' => 'Varietas inbrida sawah irigasi tahan hawar daun bakteri patotipe III dan VIII.'],
            ['kode_varietas' => 'V21', 'nama_varietas' => 'Inpari 19', 'keterangan' => 'Varietas sawah tahan wereng batang coklat biotipe 1 dan 2, agak tahan hawar daun bakteri.'],
            ['kode_varietas' => 'V22', 'nama_varietas' => 'Inpari 20', 'keterangan' => 'Varietas toleran rendaman air pada fase vegetatif dan agak tahan blas.'],
            ['kode_varietas' => 'V23', 'nama_varietas' => 'Inpari 22', 'keterangan' => 'Varietas sawah irigasi tahan terhadap penyakit blas daun dan busuk leher malai.'],
            ['kode_varietas' => 'V24', 'nama_varietas' => 'Inpari 23 Bantul', 'keterangan' => 'Varietas inbrida sawah irigasi tahan penyakit blas ras 073 dan 133.'],
            ['kode_varietas' => 'V25', 'nama_varietas' => 'Inpari 28 Kerinci', 'keterangan' => 'Varietas adaptif dataran tinggi (hingga 1000 mdpl) tahan hawar pelepah daun.'],
            ['kode_varietas' => 'V26', 'nama_varietas' => 'Inpari 29', 'keterangan' => 'Varietas sawah tahan kekeringan, tahan penyakit blas, dan toleran keracunan zat besi (Fe).'],
            ['kode_varietas' => 'V27', 'nama_varietas' => 'Inpari 36 Lanang', 'keterangan' => 'Varietas inbrida spesialis tahan penyakit blas daun ras 033, 073, 133, dan 173.'],
            ['kode_varietas' => 'V28', 'nama_varietas' => 'Inpari 37 Hawar', 'keterangan' => 'Varietas spesialis tahan hawar daun bakteri (HDB) patotipe III, IV, dan VIII.'],
            ['kode_varietas' => 'V29', 'nama_varietas' => 'Inpari 46', 'keterangan' => 'Varietas inbrida sawah berdaya hasil tinggi dan tahan wereng batang coklat biotipe 1.'],
            ['kode_varietas' => 'V30', 'nama_varietas' => 'Inpari 47', 'keterangan' => 'Varietas tahan hawar daun bakteri strain IV dan tahan penyakit blas daun.'],

            // Varietas Tahan Cekaman Biotik & Abiotik (V31 - V45)
            ['kode_varietas' => 'V31', 'nama_varietas' => 'Inpari 48 Blas', 'keterangan' => 'Varietas inbrida sawah irigasi tahan penyakit blas daun & leher (ras 033, 073, 133), tahan hawar daun bakteri patotipe III.'],
            ['kode_varietas' => 'V32', 'nama_varietas' => 'Inpari 31', 'keterangan' => 'Varietas inbrida sawah tahan rendaman banjir (submergence) hingga 14 hari dan tahan wereng batang coklat biotipe 1 & 2.'],
            ['kode_varietas' => 'V33', 'nama_varietas' => 'Inpago 8', 'keterangan' => 'Varietas padi gogo lahan kering toleran kekeringan dan keracunan Al, tahan penyakit blas ras 033.'],
            ['kode_varietas' => 'V34', 'nama_varietas' => 'Inpago 9', 'keterangan' => 'Varietas padi gogo toleran kekeringan, tahan penyakit blas ras 073, dan agak tahan hawar daun bakteri strain III.'],
            ['kode_varietas' => 'V35', 'nama_varietas' => 'Inpago 12 Agritan', 'keterangan' => 'Varietas padi gogo aromatik berdaya hasil tinggi, toleran kekeringan, dan tahan terhadap 4 ras utama jamur blas.'],
            ['kode_varietas' => 'V36', 'nama_varietas' => 'Inpago Unsoed 1', 'keterangan' => 'Varietas padi gogo lahan kering berdaya adaptasi tinggi terhadap salinitas dan kekeringan dengan rasa nasi pulen.'],
            ['kode_varietas' => 'V37', 'nama_varietas' => 'Inpara 2', 'keterangan' => 'Varietas lahan rawa pasang surut toleran rendaman banjir dan keracunan zat besi (Fe), tahan hawar daun bakteri.'],
            ['kode_varietas' => 'V38', 'nama_varietas' => 'Inpara 3', 'keterangan' => 'Varietas lahan rawa lebak dengan toleransi tinggi terhadap genangan air fase vegetatif dan tahan penyakit blas.'],
            ['kode_varietas' => 'V39', 'nama_varietas' => 'Inpara 8', 'keterangan' => 'Varietas lahan rawa pasang surut toleran salinitas tinggi (intrusi air asin), agak tahan wereng coklat dan HDB.'],
            ['kode_varietas' => 'V40', 'nama_varietas' => 'Inpari Sidenuk', 'keterangan' => 'Varietas unggul mutasi radiasi BATAN, anakan produktif banyak, tahan wereng batang coklat biotipe 1 & 2.'],
            ['kode_varietas' => 'V41', 'nama_varietas' => 'Mapan P-05', 'keterangan' => 'Varietas padi hibrida performa tinggi dengan malai lebat, adaptif di dataran rendah hingga menengah.'],
            ['kode_varietas' => 'V42', 'nama_varietas' => 'Sembada 168', 'keterangan' => 'Varietas padi hibrida berbatang kokoh tahan rebah, rendemen beras kepala tinggi, adaptasi luas sawah irigasi.'],
            ['kode_varietas' => 'V43', 'nama_varietas' => 'Hipa 18', 'keterangan' => 'Varietas padi hibrida toleran kekeringan pada fase generatif, tahan hawar daun bakteri patotipe III.'],
            ['kode_varietas' => 'V44', 'nama_varietas' => 'Inpari 24 Gabus', 'keterangan' => 'Varietas padi beras merah inbrida kaya antioksidan dan antosianin, tahan hawar daun bakteri patotipe III & IV.'],
            ['kode_varietas' => 'V45', 'nama_varietas' => 'Inpari 34 Salin Agritan', 'keterangan' => 'Varietas sawah pesisir toleran salinitas tinggi (kadar garam 12 dS/m), agak tahan wereng batang coklat biotipe 1.'],

            // Varietas Unggul Lanjutan & Lokal Pilihan (V46 - V60)
            ['kode_varietas' => 'V46', 'nama_varietas' => 'Rojolele Srinuk', 'keterangan' => 'Varietas mutasi unggul pemuliaan BATAN dan Pemkab Klaten, wangi pulen istimewa, batang kokoh dan tahan HDB.'],
            ['kode_varietas' => 'V47', 'nama_varietas' => 'Mentik Wangi Susu', 'keterangan' => 'Varietas lokal premium beraroma wangi legit mirip ketan, harga jual tinggi, agak rentan wereng coklat.'],
            ['kode_varietas' => 'V48', 'nama_varietas' => 'Ciliwung', 'keterangan' => 'Varietas sawah irigasi rasa pulen tahan wereng coklat biotipe 1 & 2, agak tahan hawar daun bakteri.'],
            ['kode_varietas' => 'V49', 'nama_varietas' => 'Way Apo Buru', 'keterangan' => 'Varietas sawah tahan wereng batang coklat biotipe 2 dan agak tahan hawar daun bakteri patotipe III.'],
            ['kode_varietas' => 'V50', 'nama_varietas' => 'Dodokan', 'keterangan' => 'Varietas padi gogo umur genjah (100 hari), toleran naungan dan tahan penyakit blas daun.'],
            ['kode_varietas' => 'V51', 'nama_varietas' => 'Towuti', 'keterangan' => 'Varietas padi gogo adaptif lahan masam podsolik merah kuning, tahan penyakit blas ras 033.'],
            ['kode_varietas' => 'V52', 'nama_varietas' => 'Inpago 7', 'keterangan' => 'Varietas padi gogo lahan kering toleran keracunan aluminium, tahan blas ras 133.'],
            ['kode_varietas' => 'V53', 'nama_varietas' => 'Inpago 10', 'keterangan' => 'Varietas padi gogo toleran kekeringan berdaya hasil 7.3 ton/ha, tahan penyakit blas.'],
            ['kode_varietas' => 'V54', 'nama_varietas' => 'Inpago Lipigo 4', 'keterangan' => 'Varietas padi gogo spesifik tumpangsari naungan perkebunan sawit/karet, tahan penyakit blas.'],
            ['kode_varietas' => 'V55', 'nama_varietas' => 'Inpari 45 Dirgahayu', 'keterangan' => 'Varietas inbrida sawah tahan rebah dengan anakan produktif banyak dan tahan HDB patotipe III.'],
            ['kode_varietas' => 'V56', 'nama_varietas' => 'Inpari 10 Laeya', 'keterangan' => 'Varietas sawah tahan wereng batang coklat biotipe 2 dan tahan hawar daun bakteri patotipe IV.'],
            ['kode_varietas' => 'V57', 'nama_varietas' => 'Inpari Blas', 'keterangan' => 'Varietas inbrida sawah spesialis tahan multi-ras penyakit blas jamur Pyricularia oryzae.'],
            ['kode_varietas' => 'V58', 'nama_varietas' => 'Inpari Mugibat', 'keterangan' => 'Varietas padi sawah hasil iradiasi gamma BATAN umur 105 hari tahan wereng coklat biotipe 1 & 2.'],
            ['kode_varietas' => 'V59', 'nama_varietas' => 'Hipa 8', 'keterangan' => 'Varietas padi hibrida potensi hasil 10.8 ton/ha, berbulir lebat dan agak tahan wereng coklat.'],
            ['kode_varietas' => 'V60', 'nama_varietas' => 'Suppadi 56', 'keterangan' => 'Varietas padi hibrida unggul dengan malai panjang mencapai 350 butir per malai, adaptasi luas sawah irigasi.']
        ];

        $varietasModels = [];
        foreach ($varietasList as $v) {
            $varietasModels[$v['kode_varietas']] = VarietasPadi::updateOrCreate(
                ['kode_varietas' => $v['kode_varietas']],
                $v
            );
        }

        // 2. Seed 45 OPT (25 Hama: H01-H25, 20 Penyakit: P01-P20) Sesuai Standar BBPOPT Kementan
        $optsList = [
            // --- HAMA (H01 - H25) ---
            ['kode_opt' => 'H01', 'nama_opt' => 'Penggerek Batang Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Scirpophaga innotata / Chilo suppressalis) penyebab gejala sundep pada fase vegetatif dan beluk pada fase generatif.'],
            ['kode_opt' => 'H02', 'nama_opt' => 'Wereng Batang Coklat', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Nilaparvata lugens) pengisap cairan batang penyebab tanaman kering terbakar (hopperburn) dan vektor virus kerdil.'],
            ['kode_opt' => 'H03', 'nama_opt' => 'Wereng Hijau', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Nephotettix virescens) vektor penular utama virus penyakit Tungro pada tanaman padi.'],
            ['kode_opt' => 'H04', 'nama_opt' => 'Wereng Punggung Putih', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Sogatella furcifera) pengisap cairan tanaman padi muda pada pelepah dan daun.'],
            ['kode_opt' => 'H05', 'nama_opt' => 'Walang Sangit', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Leptocorisa oratorius) perusak bulir padi muda pada fase masak susu, menyebabkan gabah hampa berbintik.'],
            ['kode_opt' => 'H06', 'nama_opt' => 'Hama Putih Palsu', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Cnaphalocrocis medinalis) pelipat daun yang memakan klorofil helai daun hingga menyisakan selaput putih.'],
            ['kode_opt' => 'H07', 'nama_opt' => 'Keong Mas', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama moluska (Pomacea canaliculata) pemotong dan pemakan bibit padi muda pada awal pindah tanam.'],
            ['kode_opt' => 'H08', 'nama_opt' => 'Tikus Sawah', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama mamalia pengerat (Rattus argentiventer) pemotong anakan dan malai padi di segala fase pertumbuhan.'],
            ['kode_opt' => 'H09', 'nama_opt' => 'Burung Pemakan Bulir', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama pemakan bulir gabah (Lonchura spp.) pada fase pengisian biji hingga menjelang panen.'],
            ['kode_opt' => 'H10', 'nama_opt' => 'Kepik Coklat Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Eysarcoris ventralis) pengisap bulir padi muda yang menyebabkan kualitas beras turun.'],
            ['kode_opt' => 'H11', 'nama_opt' => 'Ulat Daun Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Larva pemakan daun padi di persemaian dan awal vegetatif.'],
            ['kode_opt' => 'H12', 'nama_opt' => 'Penggulung Daun Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama penggulung helai daun padi dan merusak klorofil bagian dalam gulungan daun.'],
            ['kode_opt' => 'H13', 'nama_opt' => 'Ulat Tentara', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Mythimna separata) pemakan tajuk daun padi secara serempak saat kondisi lembab.'],
            ['kode_opt' => 'H14', 'nama_opt' => 'Kutu Putih Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Brevennia rehi) pengisap cairan pada pelepah dan pangkal batang padi.'],
            ['kode_opt' => 'H15', 'nama_opt' => 'Rayap Tanah', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Macrotermes spp.) perusak perakaran padi gogo di lahan kering marginal.'],
            ['kode_opt' => 'H16', 'nama_opt' => 'Kumbang Daun Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Dicladispa armigera / Hispa) pemakan jaringan daun muda padi pada awal tanam.'],
            ['kode_opt' => 'H17', 'nama_opt' => 'Tungau Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama renik (Steneotarsonemus spinki) pengisap cairan daun yang menyebabkan daun berbercak coklat kemerahan.'],
            ['kode_opt' => 'H18', 'nama_opt' => 'Lalat Bibit Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Atherigona oryzae) pemakan titik tumbuh bibit padi pada persemaian hingga 2 MST, menyebabkan pucuk mati.'],
            ['kode_opt' => 'H19', 'nama_opt' => 'Lalat Ganjur', 'jenis_opt' => 'Hama', 'deskripsi' => 'Larva (Orseolia oryzae) merangsang pembentukan tabung silinder seperti daun bawang (gall/silver shoot).'],
            ['kode_opt' => 'H20', 'nama_opt' => 'Ulat Grayak Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Larva (Spodoptera litura / S. mauritia) pemakan helai daun dan tangkai malai secara rakus saat malam hari.'],
            ['kode_opt' => 'H21', 'nama_opt' => 'Kepinding Tanah', 'jenis_opt' => 'Hama', 'deskripsi' => 'Kepik hitam (Scotinophara coarctata) pengisap cairan pangkal batang padi di dekat permukaan air.'],
            ['kode_opt' => 'H22', 'nama_opt' => 'Kepik Hijau Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Nezara viridula) pengisap cairan bulir padi muda pada fase masak susu.'],
            ['kode_opt' => 'H23', 'nama_opt' => 'Thrips Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Serangga renik (Stenchaetothrips biformis) pengisap cairan daun muda, menyebabkan daun menggulung.'],
            ['kode_opt' => 'H24', 'nama_opt' => 'Hama Putih Padi', 'jenis_opt' => 'Hama', 'deskripsi' => 'Larva (Nymphula depunctalis / Caseworm) pembuat kantung silinder dari potongan daun padi terapung.'],
            ['kode_opt' => 'H25', 'nama_opt' => 'Orong-orong', 'jenis_opt' => 'Hama', 'deskripsi' => 'Hama (Gryllotalpa orientalis / Anjing Tanah) pemotong perakaran dan pangkal batang padi muda.'],

            // --- PENYAKIT (P01 - P20) ---
            ['kode_opt' => 'P01', 'nama_opt' => 'Hawar Daun Bakteri', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit bakteri (Xanthomonas oryzae pv. oryzae) penyebab kresek pada bibit dan hawar daun basah.'],
            ['kode_opt' => 'P02', 'nama_opt' => 'Blas', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur (Pyricularia oryzae) penyebab bercak belah ketupat pada daun dan busuk leher malai (potong leher).'],
            ['kode_opt' => 'P03', 'nama_opt' => 'Tungro', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit virus yang ditularkan oleh wereng hijau, menyebabkan tanaman kerdil dan daun berwarna kuning jingga.'],
            ['kode_opt' => 'P04', 'nama_opt' => 'Bercak Coklat', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur (Helminthosporium oryzae / Bipolaris oryzae) penyebab bercak oval coklat pada daun dan gabah kotor.'],
            ['kode_opt' => 'P05', 'nama_opt' => 'Busuk Pelepah Daun', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur (Sarocladium oryzae) penyebab pelepah daun bendera membusuk dan malai terhambat.'],
            ['kode_opt' => 'P06', 'nama_opt' => 'Kerdil Kuning', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit virus tular wereng yang menyebabkan daun padi menguning dan anakan berkurang.'],
            ['kode_opt' => 'P07', 'nama_opt' => 'Kerdil Rumput', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit virus tular wereng coklat yang menyebabkan anakan rimbun kerdil seperti rumput.'],
            ['kode_opt' => 'P08', 'nama_opt' => 'Kerdil Hampa', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit virus tular wereng coklat yang menyebabkan helai daun bergerigi dan malai hampa terpilin.'],
            ['kode_opt' => 'P09', 'nama_opt' => 'Hawar Pelepah Bergaris', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur (Rhizoctonia oryzae) yang menimbulkan garis-garis hawar pada pelepah padi.'],
            ['kode_opt' => 'P10', 'nama_opt' => 'Bercak Daun Coklat Bergaris', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur penyebab bercak garis sempit memanjang pada daun.'],
            ['kode_opt' => 'P11', 'nama_opt' => 'Busuk Pelepah Bakteri', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit bakteri (Pseudomonas fuscovaginae) pembusuk pelepah daun bendera padi.'],
            ['kode_opt' => 'P12', 'nama_opt' => 'Jamur Hitam Malai', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur saprofit (Tilletia horrida / Cladosporium) perusak kualitas butir beras saat musim hujan.'],
            ['kode_opt' => 'P13', 'nama_opt' => 'Penyakit Layu Bakteri', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit bakteri penyebab pembuluh tanaman tersumbat dan tanaman layu mendadak.'],
            ['kode_opt' => 'P14', 'nama_opt' => 'Hawar Pelepah Daun', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur (Rhizoctonia solani) penyebab bercak oval keabu-abuan bertepi coklat pada pelepah.'],
            ['kode_opt' => 'P15', 'nama_opt' => 'Busuk Batang Padi', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur (Sclerotium oryzae) penyebab pelepah membusuk kehitaman dan batang mudah rebah.'],
            ['kode_opt' => 'P16', 'nama_opt' => 'Gosong Palsu', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur (Ustilaginoidea virens / False Smut) perusak bulir gabah menjadi massa spora hijau beludru.'],
            ['kode_opt' => 'P17', 'nama_opt' => 'Bercak Daun Sempit', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur (Cercospora janseana) penyebab bercak garis linier sempit sejajar tulang daun.'],
            ['kode_opt' => 'P18', 'nama_opt' => 'Busuk Bulir Bakteri', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit bakteri (Burkholderia glumae) penyebab malai tegak karena gabah hampa.'],
            ['kode_opt' => 'P19', 'nama_opt' => 'Lekuk Daun Bakteri', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit bakteri (Xanthomonas oryzae pv. oryzicola) penyebab garis tembus cahaya di antara tulang daun.'],
            ['kode_opt' => 'P20', 'nama_opt' => 'Penyakit Bakanae', 'jenis_opt' => 'Penyakit', 'deskripsi' => 'Penyakit jamur tular benih (Fusarium fujikuroi) penyebab bibit tumbuh jangkung kurus abnormal.']
        ];

        $optModels = [];
        foreach ($optsList as $opt) {
            $optModels[$opt['kode_opt']] = Opt::updateOrCreate(
                ['kode_opt' => $opt['kode_opt']],
                $opt
            );
        }

        // 3. Seed Master 56 Bahan Aktif Lengkap (BA01 - BA56) Terdaftar Kementan
        $bahanAktifList = [
            ['kode_bahan_aktif' => 'BA01', 'nama_bahan_aktif' => 'Klorantraniliprol', 'keterangan' => 'Insektisida golongan diamida antranilat, aktivator reseptor ryanodine.'],
            ['kode_bahan_aktif' => 'BA02', 'nama_bahan_aktif' => 'Tiametoksam', 'keterangan' => 'Insektisida sistemik golongan neonikotinoid untuk hama pengisap dan penggerek.'],
            ['kode_bahan_aktif' => 'BA03', 'nama_bahan_aktif' => 'Fipronil', 'keterangan' => 'Insektisida kontak dan lambung golongan fenilpirazol, memblokade reseptor GABA.'],
            ['kode_bahan_aktif' => 'BA04', 'nama_bahan_aktif' => 'Propikonazol', 'keterangan' => 'Fungisida sistemik golongan triazol penghambat biosintesis ergosterol.'],
            ['kode_bahan_aktif' => 'BA05', 'nama_bahan_aktif' => 'Trisiklazol', 'keterangan' => 'Fungisida sistemik protektif spesifik untuk pencegahan penyakit blas padi.'],
            ['kode_bahan_aktif' => 'BA06', 'nama_bahan_aktif' => 'Difenokonazol', 'keterangan' => 'Fungisida sistemik spektrum luas dengan aksi kuratif dan preventif plus ZPT.'],
            ['kode_bahan_aktif' => 'BA07', 'nama_bahan_aktif' => 'Asibenzolar-S-Metil', 'keterangan' => 'Aktivator pertahanan sistemik tanaman (Plant Activator) melawan infeksi bakteri dan jamur.'],
            ['kode_bahan_aktif' => 'BA08', 'nama_bahan_aktif' => 'Mankozeb', 'keterangan' => 'Fungisida kontak berspektrum luas golongan ditiokarbamat.'],
            ['kode_bahan_aktif' => 'BA09', 'nama_bahan_aktif' => 'Tebukonazol', 'keterangan' => 'Fungisida sistemik triazol untuk mengendalikan jamur ascomycetes dan basidiomycetes.'],
            ['kode_bahan_aktif' => 'BA10', 'nama_bahan_aktif' => 'Trifloxistrobin', 'keterangan' => 'Fungisida mesostemik golongan strobilurin penghambat respirasi mitokondria jamur.'],
            ['kode_bahan_aktif' => 'BA11', 'nama_bahan_aktif' => 'Azoksistrobin', 'keterangan' => 'Fungisida sistemik berspektrum luas golongan strobilurin pencegah spora jamur.'],
            ['kode_bahan_aktif' => 'BA12', 'nama_bahan_aktif' => 'Isosikloseram', 'keterangan' => 'Insektisida isoxazoline (PLINAZOLIN technology) dengan kontrol spektrum sangat luas.'],
            ['kode_bahan_aktif' => 'BA13', 'nama_bahan_aktif' => 'Pimetrozin', 'keterangan' => 'Insektisida sistemik penghambat saraf makan homopteran (wereng/kutu daun).'],
            ['kode_bahan_aktif' => 'BA14', 'nama_bahan_aktif' => 'Buprofezin', 'keterangan' => 'Insektisida pengatur tumbuh serangga (IGR) penghambat sintesis kitin nimfa wereng.'],
            ['kode_bahan_aktif' => 'BA15', 'nama_bahan_aktif' => 'Imidakloprid', 'keterangan' => 'Insektisida sistemik neonikotinoid racun kontak dan lambung berdaya serap tinggi.'],
            ['kode_bahan_aktif' => 'BA16', 'nama_bahan_aktif' => 'Dimehipo', 'keterangan' => 'Insektisida sistemik racun kontak dan lambung golongan nereistoksin.'],
            ['kode_bahan_aktif' => 'BA17', 'nama_bahan_aktif' => 'Lambda-sihalotrin', 'keterangan' => 'Insektisida piretroid sintetis dengan daya knock down cepat.'],
            ['kode_bahan_aktif' => 'BA18', 'nama_bahan_aktif' => 'Deltametrin', 'keterangan' => 'Insektisida piretroid kontak dan lambung berdaya berantas tinggi.'],
            ['kode_bahan_aktif' => 'BA19', 'nama_bahan_aktif' => 'Kasugamisin', 'keterangan' => 'Bakterisida/fungisida antibiotik sistemik untuk pengendalian bakteri Xanthomonas.'],
            ['kode_bahan_aktif' => 'BA20', 'nama_bahan_aktif' => 'Oksitetrasiklin', 'keterangan' => 'Bakterisida antibiotik sistemik penghambat sintesis protein bakteri patogen.'],
            ['kode_bahan_aktif' => 'BA21', 'nama_bahan_aktif' => 'Tembaga Oksida', 'keterangan' => 'Bakterisida dan fungisida kontak tembaga merah protektif.'],
            ['kode_bahan_aktif' => 'BA22', 'nama_bahan_aktif' => 'Isoprotiolan', 'keterangan' => 'Fungisida sistemik protektif dan kuratif spesialis penyakit blas padi.'],
            ['kode_bahan_aktif' => 'BA23', 'nama_bahan_aktif' => 'Tembaga Sulfat Tribasa', 'keterangan' => 'Bakterisida fungisida kontak formulasi cair berdaya lekat tinggi.'],
            ['kode_bahan_aktif' => 'BA24', 'nama_bahan_aktif' => 'Fenobukarb (BPMC)', 'keterangan' => 'Insektisida karbamat racun kontak dan pernapasan untuk penanganan hama wereng.'],
            ['kode_bahan_aktif' => 'BA25', 'nama_bahan_aktif' => 'Karbosulfan', 'keterangan' => 'Insektisida dan akarisida sistemik racun kontak dan lambung.'],
            ['kode_bahan_aktif' => 'BA26', 'nama_bahan_aktif' => 'Niklosamida', 'keterangan' => 'Moluskisida kontak dan lambung spesifik pembasmi keong mas.'],
            ['kode_bahan_aktif' => 'BA27', 'nama_bahan_aktif' => 'Metaldehida', 'keterangan' => 'Moluskisida racun lambung dan kontak berbentuk umpan butiran.'],
            ['kode_bahan_aktif' => 'BA28', 'nama_bahan_aktif' => 'Brodifakum', 'keterangan' => 'Rodentisida antikoagulan generasi kedua pembasmi tikus sawah.'],
            ['kode_bahan_aktif' => 'BA29', 'nama_bahan_aktif' => 'Profilofos', 'keterangan' => 'Insektisida organofosfat dengan efek translaminar dan ovicidal kuat.'],
            ['kode_bahan_aktif' => 'BA30', 'nama_bahan_aktif' => 'Fluopikolid', 'keterangan' => 'Fungisida translaminar penghambat protein spectrin-like patogen oomycetes.'],
            ['kode_bahan_aktif' => 'BA31', 'nama_bahan_aktif' => 'Propineb', 'keterangan' => 'Fungisida kontak ditiokarbamat dengan kandungan seng (zinc) untuk tanaman.'],
            ['kode_bahan_aktif' => 'BA32', 'nama_bahan_aktif' => 'Klorpirifos', 'keterangan' => 'Insektisida organofosfat racun kontak, lambung, dan pernapasan.'],
            ['kode_bahan_aktif' => 'BA33', 'nama_bahan_aktif' => 'Sipermetrin', 'keterangan' => 'Insektisida piretroid sintetis racun kontak dan lambung.'],
            ['kode_bahan_aktif' => 'BA34', 'nama_bahan_aktif' => 'Bupirimat', 'keterangan' => 'Fungisida pirimidinil sistemik untuk mengendalikan jamur ascomycetes.'],
            ['kode_bahan_aktif' => 'BA35', 'nama_bahan_aktif' => 'Streptomisin Sulfat', 'keterangan' => 'Bakterisida antibiotik sistemik untuk mengendalikan infeksi bakteri Xanthomonas dan Burkholderia.'],
            ['kode_bahan_aktif' => 'BA36', 'nama_bahan_aktif' => 'Tembaga Hidroksida', 'keterangan' => 'Bakterisida anorganik kontak protektif berspektrum luas pelindung daun dari HDB.'],
            ['kode_bahan_aktif' => 'BA37', 'nama_bahan_aktif' => 'Asam Oksolinik', 'keterangan' => 'Bakterisida kuinolon sintetis penghambat DNA gyrase bakteri patogen busuk bulir dan HDB.'],
            ['kode_bahan_aktif' => 'BA38', 'nama_bahan_aktif' => 'Fentin Asetat', 'keterangan' => 'Moluskisida organotin racun kontak pembasmi keong mas sawah.'],
            ['kode_bahan_aktif' => 'BA39', 'nama_bahan_aktif' => 'Dinotefuran', 'keterangan' => 'Insektisida neonikotinoid generasi ke-3 sistemik berdaya serap cepat untuk wereng batang coklat.'],
            ['kode_bahan_aktif' => 'BA40', 'nama_bahan_aktif' => 'Sulfoksaflor', 'keterangan' => 'Insektisida sulfoximine penarget reseptor nAChR, sangat efektif memutus siklus wereng resisten.'],
            ['kode_bahan_aktif' => 'BA41', 'nama_bahan_aktif' => 'Flubendiamida', 'keterangan' => 'Insektisida bisamida aktivator reseptor ryanodine spesifik ulat penggerek batang padi.'],
            ['kode_bahan_aktif' => 'BA42', 'nama_bahan_aktif' => 'Emamektin Benzoat', 'keterangan' => 'Insektisida avermektin translaminar pengendali transmisi GABA untuk hama putih palsu dan ulat.'],
            ['kode_bahan_aktif' => 'BA43', 'nama_bahan_aktif' => 'Klorfenapir', 'keterangan' => 'Insektisida-akarisida pirol pengganggu fosforilasi oksidatif mitokondria untuk thrips dan ulat.'],
            ['kode_bahan_aktif' => 'BA44', 'nama_bahan_aktif' => 'Spinetoram', 'keterangan' => 'Insektisida spinosin bio-rasional ramah lingkungan untuk thrips dan penggerek batang.'],
            ['kode_bahan_aktif' => 'BA45', 'nama_bahan_aktif' => 'Asefat', 'keterangan' => 'Insektisida organofosfat sistemik kontak lambung untuk walang sangit dan kepinding tanah.'],
            ['kode_bahan_aktif' => 'BA46', 'nama_bahan_aktif' => 'Karbofuran', 'keterangan' => 'Insektisida karbamat sistemik formulasi granul tanah untuk lalat bibit, ganjur, dan orong-orong.'],
            ['kode_bahan_aktif' => 'BA47', 'nama_bahan_aktif' => 'Heksakonazol', 'keterangan' => 'Fungisida triazol sistemik protektif dan kuratif spesialis hawar pelepah dan bercak daun.'],
            ['kode_bahan_aktif' => 'BA48', 'nama_bahan_aktif' => 'Flutolanil', 'keterangan' => 'Fungisida benzanilida sistemik protektif spesifik pencegahan dan kuratif hawar pelepah.'],
            ['kode_bahan_aktif' => 'BA49', 'nama_bahan_aktif' => 'Validamisin', 'keterangan' => 'Fungisida antibiotik Streptomyces hygroscopicus standar emas pengendali hawar pelepah.'],
            ['kode_bahan_aktif' => 'BA50', 'nama_bahan_aktif' => 'Karbendazim', 'keterangan' => 'Fungisida benzimidazol sistemik spektrum luas untuk busuk batang, bercak coklat, dan blas.'],
            ['kode_bahan_aktif' => 'BA51', 'nama_bahan_aktif' => 'Tiofanat-Metil', 'keterangan' => 'Fungisida allophanate sistemik protektif dan kuratif untuk busuk batang dan blas.'],
            ['kode_bahan_aktif' => 'BA52', 'nama_bahan_aktif' => 'Piraklostrobin', 'keterangan' => 'Fungisida strobilurin mesostemik berdaya lekat tinggi dengan efek plant health.'],
            ['kode_bahan_aktif' => 'BA53', 'nama_bahan_aktif' => 'Metiram', 'keterangan' => 'Fungisida kontak ditiokarbamat berspektrum luas pelindung daun dan bulir.'],
            ['kode_bahan_aktif' => 'BA54', 'nama_bahan_aktif' => 'Ekstrak Minyak Atsiri Alami', 'keterangan' => 'Bahan aktif nabati beraroma alami pengusir hama burung (bio-repelen) tanpa residu sintetis.'],
            ['kode_bahan_aktif' => 'BA55', 'nama_bahan_aktif' => 'Flocoumafen', 'keterangan' => 'Rodentisida antikoagulan generasi kedua berpotensi tinggi pengendali tikus sawah resisten.'],
            ['kode_bahan_aktif' => 'BA56', 'nama_bahan_aktif' => 'Indoksakarb', 'keterangan' => 'Insektisida oksadiazin penghambat saluran natrium saraf serangga untuk ulat pemakan daun.']
        ];

        $baModels = [];
        foreach ($bahanAktifList as $ba) {
            $baModels[$ba['kode_bahan_aktif']] = BahanAktif::updateOrCreate(
                ['kode_bahan_aktif' => $ba['kode_bahan_aktif']],
                $ba
            );
        }

        // 4. Seed Relasi Varietas - OPT (Seluruh 60 Varietas x Seluruh 45 OPT = 2.700 Relasi)
        // Data Spesifik Karakteristik Ketahanan Resmi Balitbangtan / BRIN / BATAN
        $specificRelations = [
            // Inpari 32 HDB (V01)
            ['v' => 'V01', 'opt' => 'P01', 'status' => 'tahan', 'ket' => 'Tahan HDB patotipe III, IV, dan VIII', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V01', 'opt' => 'P02', 'status' => 'agak tahan', 'ket' => 'Agak tahan blas ras 033', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V01', 'opt' => 'H02', 'status' => 'rentan', 'ket' => 'Rentan wereng batang coklat biotipe 1, 2, 3', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Ciherang (V02)
            ['v' => 'V02', 'opt' => 'H02', 'status' => 'agak rentan', 'ket' => 'Tahan WBC biotipe 2, agak tahan biotipe 3', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V02', 'opt' => 'P01', 'status' => 'agak rentan', 'ket' => 'Tahan HDB strain III, rentan strain IV', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Mekongga (V03)
            ['v' => 'V03', 'opt' => 'H02', 'status' => 'tahan', 'ket' => 'Tahan WBC biotipe 2 dan 3', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V03', 'opt' => 'P01', 'status' => 'agak tahan', 'ket' => 'Agak tahan HDB strain IV', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // IR 64 (V04)
            ['v' => 'V04', 'opt' => 'H01', 'status' => 'rentan', 'ket' => 'Rentan penggerek batang padi', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V04', 'opt' => 'H02', 'status' => 'agak rentan', 'ket' => 'Tahan WBC biotipe 1 & 2, rentan biotipe 3', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V04', 'opt' => 'P01', 'status' => 'rentan', 'ket' => 'Rentan hawar daun bakteri', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V04', 'opt' => 'P03', 'status' => 'agak tahan', 'ket' => 'Agak tahan virus tungro', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari 42 GSR (V05)
            ['v' => 'V05', 'opt' => 'P01', 'status' => 'tahan', 'ket' => 'Tahan HDB patotipe III dan VIII', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V05', 'opt' => 'P02', 'status' => 'tahan', 'ket' => 'Tahan blas ras 073 dan 133', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V05', 'opt' => 'H02', 'status' => 'agak tahan', 'ket' => 'Agak tahan WBC biotipe 1', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Situ Bagendit (V07)
            ['v' => 'V07', 'opt' => 'P02', 'status' => 'tahan', 'ket' => 'Tahan penyakit blas daun ras 033', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari Nutri Zinc (V08)
            ['v' => 'V08', 'opt' => 'P03', 'status' => 'agak tahan', 'ket' => 'Agak tahan penyakit virus tungro', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V08', 'opt' => 'P02', 'status' => 'agak tahan', 'ket' => 'Agak tahan blas ras 033', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Cigeulis (V09)
            ['v' => 'V09', 'opt' => 'H02', 'status' => 'tahan', 'ket' => 'Tahan WBC biotipe 2', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V09', 'opt' => 'P01', 'status' => 'agak tahan', 'ket' => 'Agak tahan HDB strain IV', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari 33 (V11)
            ['v' => 'V11', 'opt' => 'H02', 'status' => 'tahan', 'ket' => 'Tahan wereng batang coklat biotipe 1, 2, dan 3', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V11', 'opt' => 'P01', 'status' => 'tahan', 'ket' => 'Tahan hawar daun bakteri strain III', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari 13 (V19)
            ['v' => 'V19', 'opt' => 'H02', 'status' => 'tahan', 'ket' => 'Tahan WBC biotipe 1, 2, dan 3', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari 28 Kerinci (V25)
            ['v' => 'V25', 'opt' => 'P14', 'status' => 'tahan', 'ket' => 'Tahan hawar pelepah daun dataran tinggi', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari 36 Lanang (V27)
            ['v' => 'V27', 'opt' => 'P02', 'status' => 'tahan', 'ket' => 'Sangat tahan penyakit blas ras 033, 073, 133, dan 173', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari 37 Hawar (V28)
            ['v' => 'V28', 'opt' => 'P01', 'status' => 'tahan', 'ket' => 'Sangat tahan HDB patotipe III, IV, dan VIII', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari 48 Blas (V31)
            ['v' => 'V31', 'opt' => 'P02', 'status' => 'tahan', 'ket' => 'Sangat tahan penyakit blas ras 033, 073, dan 133', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V31', 'opt' => 'P01', 'status' => 'tahan', 'ket' => 'Tahan hawar daun bakteri patotipe III', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V31', 'opt' => 'H02', 'status' => 'agak tahan', 'ket' => 'Agak tahan wereng batang coklat biotipe 1 & 2', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari 31 (V32)
            ['v' => 'V32', 'opt' => 'H02', 'status' => 'tahan', 'ket' => 'Tahan wereng batang coklat biotipe 1 dan 2', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V32', 'opt' => 'P01', 'status' => 'agak tahan', 'ket' => 'Agak tahan hawar daun bakteri patotipe III', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpago 8 & Inpago 9 (V33 & V34)
            ['v' => 'V33', 'opt' => 'P02', 'status' => 'tahan', 'ket' => 'Tahan penyakit blas ras 033 pada lahan gogo', 'ref' => 'Deskripsi Varietas Balitbangtan'],
            ['v' => 'V34', 'opt' => 'P02', 'status' => 'tahan', 'ket' => 'Tahan penyakit blas ras 073', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpago 12 (V35)
            ['v' => 'V35', 'opt' => 'P02', 'status' => 'tahan', 'ket' => 'Tahan terhadap 4 ras utama penyakit blas lahan gogo', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpara 2 (V37)
            ['v' => 'V37', 'opt' => 'P01', 'status' => 'tahan', 'ket' => 'Tahan hawar daun bakteri strain III dan IV pada lahan rawa', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpara 3 (V38)
            ['v' => 'V38', 'opt' => 'P02', 'status' => 'tahan', 'ket' => 'Tahan penyakit blas pada lahan rawa lebak', 'ref' => 'Deskripsi Varietas Balitbangtan'],

            // Inpari Sidenuk (V40)
            ['v' => 'V40', 'opt' => 'H02', 'status' => 'tahan', 'ket' => 'Tahan wereng batang coklat biotipe 1 dan 2', 'ref' => 'Deskripsi BATAN / Balitbangtan'],

            // Inpari 24 Gabus (V44)
            ['v' => 'V44', 'opt' => 'P01', 'status' => 'tahan', 'ket' => 'Tahan hawar daun bakteri patotipe III dan IV', 'ref' => 'Deskripsi Balitbangtan'],

            // Rojolele Srinuk (V46)
            ['v' => 'V46', 'opt' => 'P01', 'status' => 'tahan', 'ket' => 'Tahan hawar daun bakteri patotipe III dan tahan rebah', 'ref' => 'Deskripsi BATAN / Pemkab Klaten'],

            // Ciliwung (V48)
            ['v' => 'V48', 'opt' => 'H02', 'status' => 'tahan', 'ket' => 'Tahan WBC biotipe 1 dan 2', 'ref' => 'Deskripsi Balitbangtan'],

            // Inpari Blas (V57)
            ['v' => 'V57', 'opt' => 'P02', 'status' => 'tahan', 'ket' => 'Sangat tahan multi-ras penyakit blas Pyricularia', 'ref' => 'Deskripsi Balitbangtan'],
        ];

        $specificMap = [];
        foreach ($specificRelations as $sr) {
            $specificMap[$sr['v'] . '_' . $sr['opt']] = $sr;
        }

        // Sinkronkan seluruh 60 Varietas x 45 OPT ke tabel varietas_opt (Total 2.700 relasi)
        $allVarietasCodes = array_keys($varietasModels);
        $allOptCodes = array_keys($optModels);

        foreach ($allVarietasCodes as $vCode) {
            foreach ($allOptCodes as $optCode) {
                $key = $vCode . '_' . $optCode;
                if (isset($specificMap[$key])) {
                    $relData = $specificMap[$key];
                    $status = $relData['status'];
                    $ket = $relData['ket'];
                    $ref = $relData['ref'];
                } else {
                    $status = 'dapat terserang';
                    $ket = 'Potensi serangan dapat diantisipasi sesuai kondisi agroekosistem lahan.';
                    $ref = 'Standar Rekomendasi Padi Nasional Kementan';
                }

                VarietasOpt::updateOrCreate(
                    [
                        'varietas_id' => $varietasModels[$vCode]->id,
                        'opt_id' => $optModels[$optCode]->id
                    ],
                    [
                        'status' => $status,
                        'keterangan' => $ket,
                        'sumber_referensi' => $ref
                    ]
                );
            }
        }

        // 5. Hubungkan Seluruh 65 Pestisida ke Tabel Pivot (pestisida_opt & pestisida_bahan_aktif)
        $pesticidesOptMap = [
            'A01' => ['H01', 'H02', 'H03', 'H04', 'H05', 'H06', 'H10', 'H11', 'H12', 'H13', 'H20', 'H22', 'H23', 'H24'],
            'A02' => ['H01', 'H06', 'H11', 'H12', 'H13', 'H20', 'H24'],
            'A03' => ['H01', 'H02', 'H03', 'H04', 'H05', 'H06', 'H07', 'H10', 'H14', 'H15', 'H16', 'H18', 'H19', 'H21', 'H22', 'H23', 'H25'],
            'A04' => ['P01', 'P02', 'P04', 'P09', 'P10', 'P14', 'P16', 'P17', 'P20'],
            'A05' => ['P01', 'P02', 'P04', 'P05', 'P09', 'P10', 'P12', 'P14', 'P15', 'P16', 'P17', 'P20'],
            'A06' => ['P01', 'P02', 'P04', 'P11', 'P13', 'P18', 'P19'],
            'A07' => ['P01', 'P02', 'P04', 'P05', 'P09', 'P10', 'P12', 'P14', 'P15', 'P16', 'P17', 'P20'],
            'A08' => ['P01', 'P02', 'P04', 'P05', 'P09', 'P10', 'P12', 'P14', 'P15', 'P16', 'P17', 'P20'],
            'A09' => ['H01', 'H06', 'H11', 'H12', 'H13', 'H20', 'H23', 'H24'],
            'A10' => ['H02', 'H03', 'H04', 'H14', 'P03', 'P06', 'P07', 'P08'],
            'A11' => ['H02', 'H03', 'H04', 'H14', 'P07', 'P08'],
            'A12' => ['H02', 'H03', 'H04', 'H05', 'H10', 'H14', 'H22', 'H23', 'P03', 'P06', 'P07', 'P08'],
            'A13' => ['H01', 'H05', 'H06', 'H10', 'H11', 'H13', 'H18', 'H19', 'H21', 'H24', 'H25'],
            'A14' => ['H01', 'H02', 'H03', 'H04', 'H05', 'H06', 'H10', 'H11', 'H12', 'H13', 'H20', 'H22', 'H23', 'H24'],
            'A15' => ['H05', 'H06', 'H10', 'H11', 'H12', 'H13', 'H16', 'H20', 'H22', 'H24'],
            'A16' => ['H01', 'H05', 'H06', 'H10', 'H11', 'H12', 'H13', 'H16', 'H18', 'H20', 'H21', 'H22', 'H24', 'H25'],
            'A17' => ['P02', 'P04', 'P05', 'P09', 'P10', 'P14', 'P15', 'P16', 'P17', 'P20'],
            'A18' => ['P01', 'P02', 'P04', 'P05', 'P09', 'P10', 'P12', 'P14', 'P17'],
            'A19' => ['P01', 'P02', 'P11', 'P13', 'P18', 'P19'],
            'A20' => ['P01', 'P11', 'P13', 'P18', 'P19'],
            'A21' => ['P01', 'P02', 'P04', 'P11', 'P13', 'P14', 'P18', 'P19'],
            'A22' => ['P02', 'P04', 'P14'],
            'A23' => ['P01', 'P04', 'P10', 'P11', 'P13', 'P18', 'P19'],
            'A24' => ['H02', 'H03', 'H04', 'H05', 'H10', 'H21', 'H22'],
            'A25' => ['H01', 'H02', 'H03', 'H04', 'H06', 'H18', 'H19', 'H23', 'H25'],
            'A26' => ['H07'],
            'A27' => ['H07'],
            'A28' => ['H08'],
            'A29' => ['H08'],
            'A30' => ['H01', 'H05', 'H06', 'H10', 'H11', 'H12', 'H13', 'H17', 'H20', 'H22', 'H23', 'H24'],
            'A31' => ['H02', 'H03', 'H04', 'H14', 'P03', 'P06', 'P07', 'P08'],
            'A32' => ['P01', 'P02', 'P04', 'P05', 'P09', 'P10', 'P14', 'P15', 'P16', 'P17'],
            'A33' => ['H01', 'H02', 'H03', 'H04', 'H05', 'H10', 'H14', 'H21', 'H22', 'H23', 'P03', 'P07'],
            'A34' => ['H02', 'H03', 'H04', 'H14', 'H23', 'P03', 'P07', 'P08'],
            'A35' => ['H01', 'H06', 'H11', 'H12', 'H13', 'H20', 'H24'],
            'A36' => ['H01', 'H06', 'H11', 'H12', 'H13', 'H20', 'H24'],
            'A37' => ['H01', 'H06', 'H11', 'H12', 'H13', 'H20', 'H24'],
            'A38' => ['H01', 'H06', 'H11', 'H13', 'H17', 'H20', 'H23', 'H24'],
            'A39' => ['H01', 'H06', 'H11', 'H12', 'H13', 'H20', 'H23', 'H24'],
            'A40' => ['P02', 'P04', 'P05', 'P09', 'P10', 'P14', 'P15', 'P17'],
            'A41' => ['P05', 'P09', 'P14', 'P15'],
            'A42' => ['P05', 'P09', 'P14'],
            'A43' => ['P02', 'P04', 'P05', 'P10', 'P12', 'P15', 'P16', 'P17', 'P20'],
            'A44' => ['P01', 'P02', 'P04', 'P05', 'P09', 'P10', 'P12', 'P14', 'P16', 'P17'],
            'A45' => ['P02', 'P04', 'P05', 'P09', 'P10', 'P12', 'P14', 'P15', 'P16', 'P17', 'P20'],
            'A46' => ['P01', 'P02', 'P04', 'P05', 'P09', 'P10', 'P12', 'P14', 'P15', 'P16', 'P17', 'P20'],
            'A47' => ['H01', 'H18', 'H19', 'H25'],
            'A48' => ['P01', 'P11', 'P13', 'P18', 'P19'],
            'A49' => ['P01', 'P02', 'P04', 'P11', 'P19'],
            'A50' => ['P01', 'P11', 'P18', 'P19'],
            'A51' => ['H01', 'H05', 'H06', 'H20', 'H21', 'H25'],
            'A52' => ['H05', 'H06', 'H10', 'H11', 'H12', 'H13', 'H20', 'H22'],
            'A53' => ['H05', 'H10', 'H11', 'H20', 'H21', 'H22', 'H23'],
            'A54' => ['H07'],
            'A55' => ['P02', 'P04', 'P05', 'P14', 'P16'],
            'A56' => ['H09'], // Burung Pemakan Bulir
            'A57' => ['P04', 'P12'], // Nimrod
            'A58' => ['H01', 'H05', 'H06', 'H11', 'H13', 'H20', 'H21'], // Starban 585 EC
            'A59' => ['H02', 'H03', 'H04', 'H05', 'H10', 'H14', 'H22', 'H23', 'P03'], // Winder 100 EC
            'A60' => ['H01', 'H18', 'H19', 'H25'], // Regent 0.3 GR
            'A61' => ['P02', 'P04', 'P05', 'P09', 'P14', 'P15'], // Bumper 250 EC
            'A62' => ['P01', 'P02', 'P04', 'P05', 'P09', 'P10', 'P14', 'P16'], // Tandem 325 SC
            'A63' => ['P02', 'P04', 'P05', 'P14', 'P15', 'P17'], // Sorento 250 EC
            'A64' => ['H07'], // Toxiput 5 GR
            'A65' => ['H08'], // Storm 0.005 BB
        ];

        $pesticidesBaMap = [
            'A01' => [['BA01', '100 g/l'], ['BA02', '200 g/l']],
            'A02' => [['BA01', '50 g/l']],
            'A03' => [['BA03', '50 g/l']],
            'A04' => [['BA04', '125 g/l'], ['BA05', '400 g/l']],
            'A05' => [['BA06', '250 g/l']],
            'A06' => [['BA07', '1%'], ['BA08', '48%']],
            'A07' => [['BA09', '50%'], ['BA10', '25%']],
            'A08' => [['BA11', '200 g/l'], ['BA06', '125 g/l']],
            'A09' => [['BA12', '200 g/l']],
            'A10' => [['BA13', '50%']],
            'A11' => [['BA14', '10%']],
            'A12' => [['BA15', '5%']],
            'A13' => [['BA16', '400 g/l']],
            'A14' => [['BA02', '141 g/l'], ['BA17', '106 g/l']],
            'A15' => [['BA18', '25 g/l']],
            'A16' => [['BA17', '25 g/l']],
            'A17' => [['BA09', '25%']],
            'A18' => [['BA08', '80%']],
            'A19' => [['BA19', '20 g/l']],
            'A20' => [['BA20', '150 g/l']],
            'A21' => [['BA21', '56%']],
            'A22' => [['BA22', '400 g/l']],
            'A23' => [['BA23', '345 g/l']],
            'A24' => [['BA24', '500 g/l']],
            'A25' => [['BA25', '200 g/l']],
            'A26' => [['BA26', '70%']],
            'A27' => [['BA27', '6%']],
            'A28' => [['BA28', '0.005%']],
            'A29' => [['BA28', '0.005%']],
            'A30' => [['BA29', '500 g/l']],
            'A31' => [['BA13', '50%']],
            'A32' => [['BA30', '6%'], ['BA31', '66.7%']],
            'A33' => [['BA39', '20%']],
            'A34' => [['BA40', '50 g/l']],
            'A35' => [['BA41', '480 g/l']],
            'A36' => [['BA42', '5%']],
            'A37' => [['BA56', '150 g/l']],
            'A38' => [['BA43', '600 g/l']],
            'A39' => [['BA44', '50 g/kg']],
            'A40' => [['BA47', '50 g/l']],
            'A41' => [['BA48', '500 g/l']],
            'A42' => [['BA49', '3%']],
            'A43' => [['BA50', '75%']],
            'A44' => [['BA31', '70%']],
            'A45' => [['BA51', '70%']],
            'A46' => [['BA11', '250 g/l']],
            'A47' => [['BA46', '3%']],
            'A48' => [['BA35', '20%']],
            'A49' => [['BA36', '54%']],
            'A50' => [['BA37', '20%']],
            'A51' => [['BA32', '200 g/l']],
            'A52' => [['BA33', '30 g/l']],
            'A53' => [['BA45', '75%']],
            'A54' => [['BA38', '60%']],
            'A55' => [['BA52', '5%'], ['BA53', '55%']],
            'A56' => [['BA54', '100%']],
            'A57' => [['BA34', '250 g/l']],
            'A58' => [['BA32', '530 g/l'], ['BA33', '55 g/l']],
            'A59' => [['BA15', '100 g/l']],
            'A60' => [['BA03', '0.3%']],
            'A61' => [['BA04', '250 g/l']],
            'A62' => [['BA11', '200 g/l'], ['BA06', '125 g/l']],
            'A63' => [['BA06', '250 g/l']],
            'A64' => [['BA27', '5%']],
            'A65' => [['BA55', '0.005%']],
        ];

        // Hapus mapping pivot lama agar bersih dan sinkron total
        PestisidaOpt::truncate();
        PestisidaBahanAktif::truncate();

        foreach ($pesticidesOptMap as $altCode => $targetOpts) {
            $alt = Alternatif::where('kode_alternatif', $altCode)->first();
            if ($alt) {
                $optNames = [];
                foreach ($targetOpts as $oCode) {
                    if (isset($optModels[$oCode])) {
                        PestisidaOpt::updateOrCreate([
                            'alternatif_id' => $alt->id,
                            'opt_id' => $optModels[$oCode]->id
                        ]);
                        $optNames[] = $optModels[$oCode]->nama_opt;
                    }
                }
                // Update teks sasaran_hama_penyakit di tabel alternatifs agar konsisten
                if (!empty($optNames)) {
                    $alt->update([
                        'sasaran_hama_penyakit' => implode(', ', array_unique($optNames))
                    ]);
                }
            }
        }

        foreach ($pesticidesBaMap as $altCode => $baPairs) {
            $alt = Alternatif::where('kode_alternatif', $altCode)->first();
            if ($alt) {
                $baTextParts = [];
                foreach ($baPairs as $pair) {
                    $baCode = $pair[0];
                    $konsentrasi = $pair[1];
                    if (isset($baModels[$baCode])) {
                        PestisidaBahanAktif::updateOrCreate(
                            [
                                'alternatif_id' => $alt->id,
                                'bahan_aktif_id' => $baModels[$baCode]->id
                            ],
                            [
                                'konsentrasi' => $konsentrasi
                            ]
                        );
                        $baTextParts[] = $baModels[$baCode]->nama_bahan_aktif . ' ' . $konsentrasi;
                    }
                }
                // Update teks bahan_aktif di tabel alternatifs agar konsisten
                if (!empty($baTextParts)) {
                    $alt->update([
                        'bahan_aktif' => implode(' + ', $baTextParts)
                    ]);
                }
            }
        }
    }
}
