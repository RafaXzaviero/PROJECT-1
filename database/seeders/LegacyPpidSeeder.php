<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\DipItem;
use App\Models\Dokumen;
use App\Models\Faq;
use App\Models\Poll;
use App\Models\SkmSurvey;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class LegacyPpidSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/legacy_ppid.json');
        $data = File::exists($jsonPath)
            ? json_decode((string) File::get($jsonPath), true)
            : [];

        $pdfs = $data['copied_pdfs'] ?? [];

        // 1. Dokumen resmi dari arsip PPID lama (PDF fisik yang bersih)
        $officialDocs = [
            ['laporan', 'PDF', 'Laporan Akhir PPID Bappeda Provinsi Jawa Tengah Tahun 2020', 2020, '⬇ Unduh Laporan 2020', 'laporan-PPID-2020.pdf', 1],
            ['laporan', 'PDF', 'Laporan Akhir PPID Bappeda Provinsi Jawa Tengah Tahun 2019', 2019, '⬇ Unduh Laporan 2019', 'laporan-PPID-2019.pdf', 2],
            ['laporan', 'PDF', 'Bukti Serah Terima Laporan Akhir PPID Tahun 2019/2020', 2020, '⬇ Unduh Bukti', 'buktiserahterimaLaporanPPID.pdf', 3],
            ['sop', 'SOP-PPID-01', 'SOP Pelayanan Permohonan Informasi Publik', 2022, '⬇ Unduh SOP', 'SOP-Permohonan-Informasi-Publik.pdf', 1],
            ['sop', 'SOP-PPID-02', 'SOP Penanganan Keberatan Informasi Publik', 2022, '⬇ Unduh SOP', 'SOP-Penanganan-Keberatan-Informasi-Publik.pdf', 2],
            ['sop', 'SOP-PPID-03', 'SOP Penyusunan Daftar Informasi dan Dokumentasi Publik', 2022, '⬇ Unduh SOP', 'SOP-Penyusunan-daftar-Informasi-dan-Dokumentasi-Publik.pdf', 3],
            ['sop', 'SOP-PPID-04', 'SOP Uji Konsekuensi Informasi Publik', 2022, '⬇ Unduh SOP', 'SOP-Uji-Konsekuensi-Informasi-Publik.pdf', 4],
            ['sop', 'SOP-PPID-05', 'SOP Fasilitasi Sengketa Informasi Publik', 2022, '⬇ Unduh SOP', 'SOP-Fasilitasi-Sengketa-Informasi-Publik.pdf', 5],
            ['sk', 'REGULASI', 'Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik', 2008, '⬇ Unduh UU 14/2008', 'UU_No_14_Tahun_2008.pdf', 1],
            ['sk', 'SK-SPP', 'SK Standar Pelayanan Publik Bappeda Provinsi Jawa Tengah', 2021, '⬇ Unduh SK SPP', 'SK-SPP-2021.pdf', 2],
            ['dip', 'BERKALA', 'Daftar Informasi Publik (DIP) Informasi Berkala Bappeda', 2020, '⬇ Unduh PDF', 'dip-berkala-2020.pdf', 10],
            ['dip', 'SETIAP SAAT', 'Daftar Informasi Publik (DIP) Informasi Tersedia Setiap Saat', 2020, '⬇ Unduh PDF', 'dip-setiap-saat-2020.pdf', 11],
            ['dip', 'DIKECUALIKAN', 'Daftar Informasi yang Dikecualikan Bappeda', 2020, '⬇ Unduh PDF', 'dip-dikecualikan-2020.pdf', 12],
            ['materi', 'MATERI', 'Kebijakan Penanganan dan Pencegahan COVID-19 Provinsi Jawa Tengah', 2021, '⬇ Unduh Materi', 'kebijakan-covid19.pdf', 1],
        ];

        foreach ($officialDocs as [$kategori, $badge, $judul, $tahun, $tombol, $pdfKey, $urutan]) {
            $pdfInfo = $pdfs[$pdfKey] ?? null;
            Dokumen::updateOrCreate(
                ['kategori' => $kategori, 'judul' => $judul],
                [
                    'badge' => $badge,
                    'tahun' => $tahun,
                    'tombol' => $tombol,
                    'urutan' => $urutan,
                    'file_path' => $pdfInfo['path'] ?? null,
                    'file_name' => $pdfInfo ? $pdfKey : null,
                    'file_size' => $pdfInfo['size'] ?? null,
                    'is_active' => true,
                ]
            );
        }

        // 2. DIP Terstruktur (dari wpDataTables 2023 + Informasi Dikecualikan)
        foreach ($data['dip_items'] ?? [] as $row) {
            DipItem::firstOrCreate(
                [
                    'klasifikasi' => $row['klasifikasi'],
                    'judul' => trim(preg_replace('/\s+/', ' ', (string) $row['judul']) ?? ''),
                ],
                [
                    'kode' => $row['kode'] ?? null,
                    'kelompok' => $row['kelompok'] ?? null,
                    'ringkasan' => $row['ringkasan'] ?? null,
                    'tahun_pembuatan' => $row['tahun_pembuatan'] ?? null,
                    'jangka_waktu' => $row['jangka_waktu'] ?? null,
                    'format_tersedia' => $row['format_tersedia'] ?? null,
                    'pejabat_penguasa' => $row['pejabat_penguasa'] ?? null,
                    'penanggung_jawab' => $row['penanggung_jawab'] ?? null,
                    'media_url' => $row['media_url'] ?? null,
                    'urutan' => $row['urutan'] ?? 0,
                    'is_active' => true,
                ]
            );
        }

        $dikecualikanItems = [
            [
                'kode' => '1',
                'kelompok' => 'Informasi yang Dikecualikan (UU 14/2008 Pasal 17)',
                'judul' => 'Dokumen Hasil Uji Konsekuensi Informasi Publik Bappeda Provinsi Jawa Tengah',
                'ringkasan' => 'Informasi yang apabila dibuka dapat menghambat proses penegakan hukum, mengganggu perlindungan hak atas kekayaan intelektual, atau mengungkap rahasia pribadi pegawai/pemohon.',
                'tahun_pembuatan' => '2023',
                'jangka_waktu' => 'Sesuai Ketetapan Uji Konsekuensi',
                'format_tersedia' => 'Hardcopy (Terbatas)',
                'pejabat_penguasa' => 'Atasan PPID / Sekretaris Bappeda',
                'penanggung_jawab' => 'Tim Pertimbangan Pelayanan Informasi',
                'urutan' => 1,
            ],
            [
                'kode' => '2',
                'kelompok' => 'Informasi yang Dikecualikan (UU 14/2008 Pasal 17 huruf h)',
                'judul' => 'Data Pribadi Pegawai dan Pemohon Informasi (NIK, Rekening, Riwayat Kesehatan)',
                'ringkasan' => 'Data identitas pribadi yang dilindungi kerahasiaannya sesuai peraturan perlindungan data pribadi dan Keterbukaan Informasi Publik.',
                'tahun_pembuatan' => '2023',
                'jangka_waktu' => 'Selama Masa Perlindungan Data Pribadi',
                'format_tersedia' => 'Terbatas / Rahasia',
                'pejabat_penguasa' => 'Sekretaris Bappeda',
                'penanggung_jawab' => 'Kasubbag Umum dan Kepegawaian',
                'urutan' => 2,
            ],
        ];
        foreach ($dikecualikanItems as $item) {
            DipItem::firstOrCreate(
                ['klasifikasi' => 'dikecualikan', 'judul' => $item['judul']],
                $item + ['is_active' => true]
            );
        }

        // 3. Artikel Berita & Kegiatan bersih dari arsip PPID lama
        foreach ($data['articles'] ?? [] as $art) {
            $slug = $art['slug'] ?: Str::slug($art['judul']);
            Artikel::firstOrCreate(
                ['slug' => $slug],
                [
                    'kategori' => $art['kategori'] ?? 'berita',
                    'judul' => $art['judul'],
                    'ringkasan' => $art['ringkasan'] ?? null,
                    'konten' => $art['konten'],
                    'is_published' => true,
                    'published_at' => ! empty($art['published_at']) ? Carbon::parse($art['published_at']) : now(),
                ]
            );
        }

        // 4. FAQ (Pertanyaan & Jawaban dari halaman FAQ asli)
        $faqs = [
            ['Umum', 'Apa itu PPID Pelaksana Bappeda Provinsi Jawa Tengah?', 'PPID adalah pejabat yang bertanggung jawab di bidang penyimpanan, pendokumentasian, penyediaan, dan pelayanan informasi di Bappeda Provinsi Jawa Tengah sesuai amanat UU Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik.'],
            ['Umum', 'Apa saja tugas dan fungsi PPID?', 'PPID bertugas merencanakan, mengorganisasikan, melaksanakan, mengawasi, dan mengevaluasi pelayanan informasi; menghimpun informasi dari seluruh unit kerja; melakukan uji konsekuensi informasi dikecualikan; serta memfasilitasi penyelesaian sengketa informasi.'],
            ['Layanan Permohonan', 'Berapa lama waktu penyelesaian permohonan informasi publik?', 'Sesuai UU KIP, PPID memberikan pemberitahuan tertulis paling lambat 10 (sepuluh) hari kerja sejak permohonan diterima lengkap, dan dapat diperpanjang paling lama 7 (tujuh) hari kerja dengan alasan tertulis.'],
            ['Layanan Permohonan', 'Apakah pengajuan permohonan informasi dikenakan biaya?', 'Tidak. Layanan permohonan informasi publik di PPID Bappeda Provinsi Jawa Tengah diberikan secara gratis (Rp 0) untuk salinan elektronik.'],
            ['Keberatan & Sengketa', 'Bagaimana jika permohonan informasi saya ditolak atau tidak ditanggapi?', 'Pemohon berhak mengajukan keberatan secara tertulis kepada Atasan PPID paling lambat 30 hari kerja sejak diterimanya alasan penolakan atau berakhirnya jangka waktu tanggapan, melalui menu Pengajuan Keberatan Online.'],
            ['Tracking & SMTP', 'Bagaimana cara melacak status permohonan saya?', 'Gunakan Nomor Registrasi (REG-...) dan Token Tracking (TK-...) yang dikirimkan otomatis ke email Anda melalui sistem SMTP PPID pada halaman Tracking Status.'],
        ];
        foreach ($faqs as $i => [$kat, $tanya, $jawab]) {
            Faq::firstOrCreate(
                ['pertanyaan' => $tanya],
                ['kategori' => $kat, 'jawaban' => $jawab, 'urutan' => $i + 1, 'is_active' => true]
            );
        }

        // 5. Polling / Jajak Pendapat (dari YOP Poll asli)
        $poll = Poll::firstOrCreate(
            ['pertanyaan' => 'Bagaimana Kelengkapan Data di PPID BAPPEDA JATENG?'],
            ['is_active' => true]
        );
        if ($poll->options()->count() === 0) {
            $poll->options()->createMany([
                ['label' => 'Sangat Lengkap', 'votes_count' => 42, 'urutan' => 1],
                ['label' => 'Cukup Lengkap', 'votes_count' => 23, 'urutan' => 2],
                ['label' => 'Kurang Lengkap', 'votes_count' => 5, 'urutan' => 3],
            ]);
        }

        // 6. Contoh Survey Kepuasan Masyarakat awal bila masih kosong
        if (SkmSurvey::count() === 0) {
            SkmSurvey::create([
                'nama_responden' => 'Responden Akademisi',
                'usia' => '26-35 Tahun',
                'jenis_kelamin' => 'Laki-laki',
                'pendidikan' => 'S2',
                'pekerjaan' => 'Peneliti / Mahasiswa',
                'jenis_layanan' => 'Permohonan Informasi Publik',
                'q_persyaratan' => 4,
                'q_prosedur' => 4,
                'q_waktu' => 4,
                'q_biaya' => 4,
                'q_produk' => 4,
                'q_kompetensi' => 4,
                'q_perilaku' => 4,
                'q_sarana' => 3,
                'q_pengaduan' => 4,
                'saran' => 'Layanan informasi perencanaan daerah cepat dan transparan.',
            ]);
        }
    }
}
