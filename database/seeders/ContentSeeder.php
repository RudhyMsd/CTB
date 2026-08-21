<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Berita;
use App\Models\DokumenPpid;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\Setting;
use App\Models\SlideBanner;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('role', User::ROLE_ADMIN)->first() ?? User::first();

        $this->seedSettings();
        $this->seedBerita($author);
        $this->seedLayanan($author);
        $this->seedSlideBanners($author);
        $this->seedDokumen($author);
        $this->seedAgenda($author);
        $this->seedGaleri($author);
    }

    private function seedSettings(): void
    {
        $settings = [
            'site_name' => 'Kecamatan Tarakan Barat',
            'tagline' => 'Mewujudkan pelayanan publik yang prima, transparan, dan inovatif untuk seluruh masyarakat Tarakan Barat.',
            'description' => 'Mewujudkan pelayanan publik yang prima, transparan, dan akuntabel untuk kesejahteraan masyarakat Tarakan Barat.',
            'logo' => 'uploads/settings/lambang-kota-tarakan.gif',
            'email' => 'info@tarakanbarat.go.id',
            'phone' => '(0551) 123456',
            'address' => 'Jl. Mulawarman No. 1, Karang Anyar, Kec. Tarakan Barat, Kota Tarakan, Kalimantan Utara 77113',
            'maps_url' => '',
            'jumlah_penduduk' => '82104',
            'jumlah_kk' => '24512',
            'jumlah_kelurahan' => '5',
            'jumlah_rt' => '142',
            'camat_name' => 'Drs. H. Muhammad Ali, M.M.',
            'camat_photo' => '',
            'sambutan_quote' => 'Kami berkomitmen menghadirkan pelayanan publik yang cepat, mudah, dan transparan bagi seluruh masyarakat Tarakan Barat.',
            'sambutan_text' => "Selamat datang di laman resmi Kecamatan Tarakan Barat. Website ini kami hadirkan sebagai wujud keterbukaan informasi dan komitmen kami dalam memberikan pelayanan yang prima, transparan, dan melibatkan partisipasi masyarakat dalam pembangunan.\n\nMelalui kanal ini, masyarakat dapat mengakses informasi layanan, berita terkini, serta menyampaikan aspirasi dan pengaduan. Kami berharap media ini dapat menjadi jembatan komunikasi yang baik antara pemerintah kecamatan dan masyarakat.",
            'profil_description' => "Kecamatan Tarakan Barat merupakan salah satu kecamatan di Kota Tarakan, Kalimantan Utara, yang terbagi menjadi 5 kelurahan: Karang Anyar, Karang Anyar Pantai, Kampung Baru, Karang Balik, dan Karang Harapan.\n\nSebagai pusat pemerintahan dan pelayanan publik di wilayah barat Kota Tarakan, kami berupaya meningkatkan kualitas layanan administrasi dan kesejahteraan masyarakat melalui tata kelola pemerintahan yang bersih, transparan, dan responsif terhadap kebutuhan warga.",
            'visi' => 'Terwujudnya Kecamatan Tarakan Barat sebagai kawasan pelayanan publik yang prima, berdaya saing, dan berkelanjutan berbasis partisipasi masyarakat.',
            'misi' => "Meningkatkan kualitas tata kelola pemerintahan yang bersih, transparan, dan akuntabel di tingkat kecamatan dan kelurahan\nMengembangkan sistem pelayanan masyarakat yang cepat, tepat, dan terintegrasi berbasis teknologi informasi\nMendorong partisipasi aktif masyarakat dalam pembangunan ekonomi lokal dan pelestarian nilai-nilai sosial budaya",
            'stat_laporan_masuk' => '128',
            'stat_laporan_selesai' => '115',
            'stat_laporan_proses' => '13',
            'stat_tahun' => '2025',
            'jam_operasional' => 'Senin - Jumat, 08:00 - 15:00 WITA',
            'about_hero_image' => 'uploads/settings/about-hero.png',
            'about_office_image' => 'uploads/settings/about-office.png',
            'ppid_hero_image' => 'uploads/settings/ppid-hero.png',
            'sp4n_hero_image' => 'uploads/settings/sp4n-hero.png',
            'sp4n_title' => 'SP4N-LAPOR!',
            'sp4n_subtitle' => 'Sampaikan Aspirasi dan Pengaduan Anda',
            'sp4n_description' => 'Layanan Aspirasi dan Pengaduan Online Rakyat (LAPOR!) adalah layanan penyampaian semua aspirasi dan pengaduan masyarakat Indonesia melalui beberapa kanal pengaduan.',
            'sp4n_intro_title' => 'Apa itu SP4N-LAPOR!?',
            'sp4n_intro_text' => "Sistem Pengelolaan Pengaduan Pelayanan Publik Nasional (SP4N) - Layanan Aspirasi dan Pengaduan Online Rakyat (LAPOR!) dibentuk untuk merealisasikan kebijakan \"no wrong door policy\" yang menjamin hak masyarakat agar pengaduan dari manapun dan jenis apapun akan disalurkan kepada penyelenggara pelayanan publik yang berwenang menanganinya.\n\nTujuannya adalah agar masyarakat memiliki satu saluran pengaduan secara Nasional, dan agar instansi pemerintah dapat mengelola pengaduan secara terintegrasi dan efektif.",
            'sp4n_lapor_url' => 'https://www.lapor.go.id',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Generate local placeholder images for hero/office sections so the
        // public pages never rely on hard-coded remote URLs.
        Storage::disk('public')->put('uploads/settings/about-hero.png', $this->placeholder('Kecamatan Tarakan Barat'));
        Storage::disk('public')->put('uploads/settings/about-office.png', $this->placeholder('Kantor', '#0b2347'));
        Storage::disk('public')->put('uploads/settings/ppid-hero.png', $this->placeholder('PPID', '#8a5000'));
        Storage::disk('public')->put('uploads/settings/sp4n-hero.png', $this->placeholder('SP4N-LAPOR!', '#00608f'));
    }

    private function seedBerita(User $author): void
    {
        $items = [
            [
                'title' => 'Peresmian Pusat Pelayanan Publik Terpadu Kecamatan Tarakan Barat',
                'category' => 'Pemerintahan',
                'excerpt' => 'Pemerintah Kecamatan Tarakan Barat resmi membuka Pusat Pelayanan Terpadu untuk mempermudah akses warga terhadap berbagai dokumen administrasi kependudukan dan perizinan.',
                'content' => "Pemerintah Kecamatan Tarakan Barat resmi membuka Pusat Pelayanan Terpadu untuk mempermudah akses warga terhadap berbagai dokumen administrasi kependudukan dan perizinan.\n\nInisiatif ini merupakan langkah konkret mewujudkan tata kelola pemerintahan yang bersih dan responsif. Seluruh layanan dilayani secara cepat dan transparan di satu loket.\n\nMasyarakat diharapkan dapat memanfaatkan layanan ini dengan baik dan menyampaikan masukan apabila menemukan kendala.",
            ],
            [
                'title' => 'Penyaluran Bantuan Sosial Tahap III Berjalan Lancar di Kelurahan Karang Anyar',
                'category' => 'Sosial & Budaya',
                'excerpt' => 'Tim satgas Kecamatan Tarakan Barat memastikan proses distribusi bantuan sosial berupa kebutuhan pokok berjalan tertib dan tepat sasaran.',
                'content' => "Tim satgas Kecamatan Tarakan Barat memastikan proses distribusi bantuan sosial berupa kebutuhan pokok berjalan tertib dan tepat sasaran kepada ratusan Kepala Keluarga.\n\nPenyaluran dilakukan secara bergilir dengan protokol kesehatan dan pendampingan dari pendamping sosial setempat.\n\nDiharapkan bantuan dapat meringankan beban warga terdampak.",
            ],
            [
                'title' => 'Perbaikan Infrastruktur Drainase Jalan Sungai Kapuas Selesai Tepat Waktu',
                'category' => 'Infrastruktur',
                'excerpt' => 'Antisipasi musim penghujan, proyek rehabilitasi saluran air utama di sepanjang koridor Jalan Sungai Kapuas telah rampung.',
                'content' => "Antisipasi musim penghujan, proyek rehabilitasi saluran air utama di sepanjang koridor Jalan Sungai Kapuas telah rampung.\n\nPerbaikan ini diharapkan mampu mengurangi genangan air secara signifikan di kawasan tersebut.\n\nPemerintah kecamatan mengimbau warga untuk ikut menjaga kebersihan saluran air.",
            ],
            [
                'title' => 'Perekaman e-KTP Jemput Bola Sasar Pemilih Pemula',
                'category' => 'Pelayanan',
                'excerpt' => 'Tim pelayanan Kecamatan Tarakan Barat melakukan layanan jemput bola ke sekolah-sekolah untuk mempercepat perekaman KTP elektronik.',
                'content' => "Tim pelayanan Kecamatan Tarakan Barat melakukan layanan jemput bola ke sekolah-sekolah untuk mempercepat perekaman KTP elektronik bagi pemilih pemula.\n\nLayanan ini dilakukan agar seluruh warga yang telah memenuhi syarat dapat segera memiliki KTP elektronik.\n\nSiswa yang belum berulang tahun tetap dapat mengikuti perekaman sesuai jadwal yang ditentukan.",
            ],
            [
                'title' => 'Evaluasi Program Penurunan Stunting Tingkat Kecamatan',
                'category' => 'Kesehatan',
                'excerpt' => 'Rapat koordinasi dan evaluasi progres program intervensi gizi spesifik dan sensitif dalam rangka percepatan penurunan angka stunting.',
                'content' => "Rapat koordinasi dan evaluasi progres program intervensi gizi spesifik dan sensitif dalam rangka percepatan penurunan angka stunting.\n\nSeluruh pihak terkait diharapkan berkomitmen mempercepat pelaksanaan program di lapangan.\n\nKeterlibatan kader kesehatan dan orang tua sangat menentukan keberhasilan program ini.",
            ],
        ];

        foreach ($items as $item) {
            $slug = \Illuminate\Support\Str::slug($item['title']);
            $thumbPath = 'uploads/berita/'.$slug.'.png';
            Storage::disk('public')->put($thumbPath, $this->placeholder(mb_substr($item['title'], 0, 24)));

            Berita::updateOrCreate(
                ['slug' => $slug],
                $item + ['user_id' => $author->id, 'status' => 'published', 'thumbnail' => $thumbPath]
            );
        }
    }

    private function seedLayanan(User $author): void
    {
        $items = [
            [
                'title' => 'Administrasi Kependudukan',
                'icon' => 'contact_page',
                'description' => 'Layanan pembuatan KTP, Kartu Keluarga, Akta Kelahiran, dan dokumen pencatatan sipil lainnya.',
                'requirements' => "Surat pengantar dari RT/RW setempat\nFotokopi KTP elektronik suami dan istri\nFotokopi buku nikah / akta perkawinan\nSurat keterangan pindah (bagi pendatang)",
                'prosedur' => "Menyiapkan seluruh berkas persyaratan\nMengunduh dan mengisi formulir permohonan\nMenyerahkan berkas ke loket Pelayanan Terpadu\nMenunggu proses verifikasi dan validasi berkas\nMenerima dokumen yang telah selesai",
                'estimasi_waktu' => '3 - 7 Hari Kerja',
                'biaya' => 'Gratis (Rp 0,-)',
            ],
            [
                'title' => 'Surat Keterangan Pindah (SKPWNI)',
                'icon' => 'assignment',
                'description' => 'Pengurusan surat pengantar pindah domisili antar kelurahan, kecamatan, atau provinsi.',
                'requirements' => "Fotokopi KTP dan KK\nSurat pengantar RT/RW\nFotokopi bukti kepemilikan rumah baru (jika ada)",
                'prosedur' => "Menyiapkan berkas persyaratan\nMengisi formulir permohonan pindah\nVerifikasi berkas oleh petugas loket\nMenerima Surat Keterangan Pindah",
                'estimasi_waktu' => '2 - 3 Hari Kerja',
                'biaya' => 'Gratis (Rp 0,-)',
            ],
            [
                'title' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'icon' => 'description',
                'description' => 'Digunakan untuk keperluan pendaftaran sekolah, rumah sakit, atau bantuan sosial lainnya.',
                'requirements' => "Surat pengantar RT/RW\nFotokopi KTP dan KK\nPas foto 3x4",
                'prosedur' => "Menyiapkan berkas persyaratan\nMengisi formulir permohonan SKTM\nVerifikasi keabsahan berkas\nMenerima Surat Keterangan Tidak Mampu",
                'estimasi_waktu' => '1 - 2 Hari Kerja',
                'biaya' => 'Gratis (Rp 0,-)',
            ],
            [
                'title' => 'Surat Keterangan Usaha (SKU)',
                'icon' => 'storefront',
                'description' => 'Surat pengantar untuk pengajuan kredit usaha atau keperluan administrasi bisnis mikro.',
                'requirements' => "Surat pengantar RT/RW\nFotokopi KTP\nFoto lokasi usaha",
                'prosedur' => "Menyiapkan berkas persyaratan\nMengisi formulir permohonan SKU\nVerifikasi usaha oleh petugas\nMenerima Surat Keterangan Usaha",
                'estimasi_waktu' => '2 - 4 Hari Kerja',
                'biaya' => 'Gratis (Rp 0,-)',
            ],
            [
                'title' => 'Perizinan Bangunan (IMB)',
                'icon' => 'home_work',
                'description' => 'Informasi dan pendaftaran Izin Mendirikan Bangunan (IMB) tingkat kecamatan.',
                'requirements' => "Fotokopi KTP pemohon\nSertifikat tanah / bukti kepemilikan lahan\nGambar rencana bangunan",
                'prosedur' => "Menyiapkan dokumen kelengkapan IMB\nMengisi formulir permohonan IMB\nPemeriksaan dan verifikasi berkas\nPenerbitan IMB oleh instansi terkait",
                'estimasi_waktu' => '10 - 14 Hari Kerja',
                'biaya' => 'Sesuai ketentuan tarif retribusi',
            ],
            [
                'title' => 'Layanan Sosial & Kesra',
                'icon' => 'handshake',
                'description' => 'Pendaftaran bantuan sosial, BPJS Kesehatan PBI, dan layanan kesejahteraan rakyat lainnya.',
                'requirements' => "Fotokopi KTP dan KK\nSurat keterangan tidak mampu\nRekomendasi kelurahan setempat",
                'prosedur' => "Menyiapkan berkas persyaratan\nMengisi formulir pendaftaran\nVerifikasi kelurahan dan kecamatan\nProses pengajuan ke instansi terkait",
                'estimasi_waktu' => '4 - 8 Hari Kerja',
                'biaya' => 'Gratis (Rp 0,-)',
            ],
        ];

        foreach ($items as $item) {
            Layanan::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['title'])],
                $item + ['user_id' => $author->id, 'status' => 'active']
            );
        }
    }

    private function seedSlideBanners(User $author): void
    {
        $path = 'uploads/slide-banner/hero.png';
        Storage::disk('public')->put($path, $this->placeholder('Kecamatan Tarakan Barat', '#002045'));

        SlideBanner::updateOrCreate(
            ['order' => 1],
            [
                'user_id' => $author->id,
                'title' => 'Selamat datang di portal resmi Kecamatan Tarakan Barat',
                'image' => $path,
                'is_active' => true,
            ]
        );
    }

    private function seedDokumen(User $author): void
    {
        $items = [
            ['title' => 'Laporan Kinerja Instansi Pemerintah (LKIP) Kecamatan Tarakan Barat', 'category' => 'berkala', 'year' => '2024'],
            ['title' => 'Rencana Strategis (Renstra) Kecamatan Tarakan Barat 2021-2026', 'category' => 'setiap-saat', 'year' => '2021'],
            ['title' => 'Daftar Isian Pelaksanaan Anggaran (DIPA) Tahun 2024', 'category' => 'serta-merta', 'year' => '2024'],
            ['title' => 'Standar Operasional Prosedur (SOP) Pelayanan Administrasi Terpadu', 'category' => 'setiap-saat', 'year' => '2022'],
        ];

        foreach ($items as $item) {
            $slug = \Illuminate\Support\Str::slug($item['title']);
            $path = 'uploads/dokumen/'.$slug.'.pdf';
            Storage::disk('public')->put($path, $this->makePdf($item['title']));

            DokumenPpid::updateOrCreate(
                ['title' => $item['title']],
                $item + ['user_id' => $author->id, 'file' => $path]
            );
        }
    }

    private function seedAgenda(User $author): void
    {
        $items = [
            [
                'title' => 'Rapat Koordinasi Camat se-Kota Tarakan',
                'event_date' => now()->addDays(3)->setTime(9, 0),
                'location' => 'Aula Kantor Kecamatan Tarakan Barat',
                'description' => 'Rapat koordinasi rutin untuk membahas program layanan dan pembangunan di wilayah Kecamatan Tarakan Barat.',
            ],
            [
                'title' => 'Layanan Administrasi Terpadu Keliling',
                'event_date' => now()->addDays(10)->setTime(8, 30),
                'location' => 'Kelurahan Karang Anyar',
                'description' => 'Pelayanan jemput bola administrasi kependudukan berupa KTP-el, KK, dan akta-akta untuk mendekatkan layanan kepada warga.',
            ],
            [
                'title' => 'Musyawarah Perencanaan Pembangunan (Musrenbang)',
                'event_date' => now()->addDays(18)->setTime(9, 0),
                'location' => 'Aula Kecamatan Tarakan Barat',
                'description' => 'Musyawarah penyusunan usulan program pembangunan tahun mendatang bersama perwakilan kelurahan dan masyarakat.',
            ],
        ];

        foreach ($items as $item) {
            Agenda::updateOrCreate(
                ['title' => $item['title']],
                $item + ['user_id' => $author->id, 'status' => 'published']
            );
        }
    }

    private function seedGaleri(User $author): void
    {
        $items = [
            ['title' => 'Peresmian Pusat Pelayanan Terpadu', 'category' => 'Kegiatan', 'caption' => 'Pembukaan resmi layanan terpadu Kecamatan Tarakan Barat.'],
            ['title' => 'Kerja Bakti Pembersihan Pantai', 'category' => 'Kegiatan', 'caption' => 'Bersama masyarakat menjaga kebersihan kawasan Karang Anyar Pantai.'],
            ['title' => 'Pelatihan UMKM Kelurahan', 'category' => 'Kegiatan', 'caption' => 'Pemberdayaan ekonomi masyarakat melalui pelatihan usaha mikro.'],
            ['title' => 'Layanan KTP-el Jemput Bola', 'category' => 'Pelayanan', 'caption' => 'Perekaman KTP elektronik di sekolah-sekolah wilayah Tarakan Barat.'],
            ['title' => 'Peringatan Hari Kemerdekaan', 'category' => 'Kegiatan', 'caption' => 'Perayaan HUT RI bersama seluruh elemen masyarakat Tarakan Barat.'],
            ['title' => 'Donor Darah Kecamatan', 'category' => 'Kegiatan', 'caption' => 'Aksi sosial donor darah yang diikuti pegawai dan masyarakat.'],
        ];

        foreach ($items as $item) {
            $slug = \Illuminate\Support\Str::slug($item['title']);
            $path = 'uploads/galeri/'.$slug.'.png';
            Storage::disk('public')->put($path, $this->makePlaceholderImage());

            Galeri::updateOrCreate(
                ['title' => $item['title']],
                $item + ['user_id' => $author->id, 'image' => $path]
            );
        }
    }

    private function makePlaceholderImage(): string
    {
        return $this->placeholder('Galeri Tarakan Barat');
    }

    private function placeholder(string $text, string $hex = '#166534'): string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');
        }

        $w = 800;
        $h = 600;
        [$r, $g, $b] = array_map('hexdec', str_split(ltrim($hex, '#'), 2));
        $img = imagecreatetruecolor($w, $h);
        $bg = imagecolorallocate($img, $r, $g, $b);
        $white = imagecolorallocate($img, 255, 255, 255);
        imagefill($img, 0, 0, $bg);
        $label = mb_substr($text, 0, 24);
        imagestring($img, 5, intdiv($w - imagefontwidth(5) * mb_strlen($label), 2), intdiv($h - 16, 2), $label, $white);

        ob_start();
        imagepng($img);
        $data = ob_get_clean();
        imagedestroy($img);

        return $data;
    }

    private function makePdf(string $title): string
    {
        $safeTitle = str_replace(['(', ')', '\\'], '', $title);
        $content = "BT /F1 20 Tf 72 720 Td (".$safeTitle.") Tj 0 -40 Td (Contoh dokumen publik PPID Kecamatan Tarakan Barat.) Tj ET";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($content).' >>'."\nstream\n".$content."\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[$index + 1] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object."\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= str_pad((string) $offset, 10, '0', STR_PAD_LEFT)." 00000 n \n";
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xrefOffset."\n%%EOF";

        return $pdf;
    }
}