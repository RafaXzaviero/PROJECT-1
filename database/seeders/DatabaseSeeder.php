<?php

namespace Database\Seeders;

use App\Models\AnggaranProgram;
use App\Models\Dokumen;
use App\Models\Permohonan;
use App\Services\ProfilService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            LegacyPpidSeeder::class,
        ]);
        app(ProfilService::class)->seedDefaults();

        // ---------- Laporan Layanan ----------
        foreach ([2025, 2024, 2023, 2022] as $i => $th) {
            Dokumen::firstOrCreate(
                ['kategori' => 'laporan', 'tahun' => $th, 'judul' => "Laporan Tahunan Layanan Informasi Publik PPID Tahun $th"],
                [
                    'badge' => 'PDF',
                    'urutan' => $i,
                    'tombol' => '⬇ Unduh Dokumen',
                    'is_active' => true,
                ]
            );
        }

        // ---------- Daftar Informasi Publik ----------
        $dip = [
            ['BERKALA', 'Dokumen RPJPD, RPJMD, dan RKPD Provinsi Jawa Tengah', 'Akses Data →', null],
            ['BERKALA', 'Dokumen Pelaksanaan Anggaran (DPA) & Laporan Realisasi Anggaran (LRA)', 'Akses Data →', '/anggaran'],
            ['SETIAP SAAT', 'Daftar Informasi Publik (DIP) & SK Penetapan PPID Pelaksana', '⬇ Unduh SK', null],
            ['SERTA-MERTA', 'Informasi Kebencanaan & Mitigasi Darurat Pembangunan Daerah', 'Akses Data →', null],
        ];
        foreach ($dip as $i => [$badge, $judul, $tombol, $url]) {
            Dokumen::firstOrCreate(
                ['kategori' => 'dip', 'judul' => $judul],
                compact('badge', 'tombol', 'url') + ['urutan' => $i, 'is_active' => true]
            );
        }

        // ---------- SOP ----------
        $sop = [
            ['SOP-PPID-01', 'SOP Pelayanan Permohonan Informasi Publik', '⬇ Unduh SOP'],
            ['SOP-PPID-02', 'SOP Pengelolaan Keberatan Atas Layanan Informasi Publik', '⬇ Unduh SOP'],
            ['SOP-PPID-03', 'SOP Penyusunan Daftar Informasi Publik (DIP) & Uji Konsekuensi', '⬇ Unduh SOP'],
            ['MAKLUMAT', 'Maklumat Pelayanan Informasi Publik Bappeda Provinsi Jawa Tengah', '⬇ Unduh Dokumen'],
        ];
        foreach ($sop as $i => [$badge, $judul, $tombol]) {
            Dokumen::firstOrCreate(
                ['kategori' => 'sop', 'judul' => $judul],
                ['urutan' => $i, 'is_active' => true] + compact('badge', 'tombol')
            );
        }

        // ---------- Dokumen Anggaran ----------
        foreach ([2026, 2025, 2024] as $i => $th) {
            Dokumen::firstOrCreate(
                ['kategori' => 'anggaran', 'tahun' => $th, 'badge' => 'DPA'],
                ['urutan' => $i * 3, 'is_active' => true, 'judul' => "Dokumen Pelaksanaan Anggaran (DPA) Bappeda Provinsi Jawa Tengah TA $th"]
            );
            Dokumen::firstOrCreate(
                ['kategori' => 'anggaran', 'tahun' => $th, 'badge' => 'LRA'],
                ['urutan' => $i * 3 + 1, 'is_active' => true, 'judul' => "Laporan Realisasi Anggaran (LRA) Bappeda Provinsi Jawa Tengah TA $th"]
            );
            Dokumen::firstOrCreate(
                ['kategori' => 'anggaran', 'tahun' => $th, 'badge' => 'RKA'],
                ['urutan' => $i * 3 + 2, 'is_active' => true, 'judul' => "Rencana Kerja dan Anggaran (RKA) Bappeda Provinsi Jawa Tengah TA $th"]
            );
        }

        // ---------- Anggaran per Program ----------
        $programs = [
            2026 => [
                ['Program Penunjang Urusan Pemerintahan Daerah Provinsi', 18_500_000_000, 16_850_000_000],
                ['Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah', 24_200_000_000, 21_300_000_000],
                ['Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan', 9_800_000_000, 8_450_000_000],
                ['Program Penelitian dan Pengembangan Daerah', 6_400_000_000, 5_120_000_000],
                ['Program Pengelolaan Data dan Informasi Perencanaan', 4_100_000_000, 3_790_000_000],
            ],
            2025 => [
                ['Program Penunjang Urusan Pemerintahan Daerah Provinsi', 17_900_000_000, 17_420_000_000],
                ['Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah', 22_700_000_000, 21_950_000_000],
                ['Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan', 9_100_000_000, 8_830_000_000],
                ['Program Penelitian dan Pengembangan Daerah', 5_800_000_000, 5_410_000_000],
                ['Program Pengelolaan Data dan Informasi Perencanaan', 3_700_000_000, 3_640_000_000],
            ],
            2024 => [
                ['Program Penunjang Urusan Pemerintahan Daerah Provinsi', 17_200_000_000, 16_910_000_000],
                ['Program Perencanaan, Pengendalian dan Evaluasi Pembangunan Daerah', 21_400_000_000, 20_780_000_000],
                ['Program Koordinasi dan Sinkronisasi Perencanaan Pembangunan', 8_600_000_000, 8_310_000_000],
                ['Program Penelitian dan Pengembangan Daerah', 5_300_000_000, 4_960_000_000],
                ['Program Pengelolaan Data dan Informasi Perencanaan', 3_400_000_000, 3_350_000_000],
            ],
        ];
        foreach ($programs as $tahun => $rows) {
            foreach ($rows as $i => [$program, $pagu, $realisasi]) {
                AnggaranProgram::firstOrCreate(
                    ['tahun' => $tahun, 'program' => $program],
                    ['pagu' => $pagu, 'realisasi' => $realisasi, 'urutan' => $i]
                );
            }
        }

        // ---------- Contoh permohonan untuk uji tracking (dengan token demo) ----------
        $demoToken = Permohonan::issueTrackingToken('TK-DEMO-2026-0001');
        $p = Permohonan::firstOrCreate(
            ['reg' => 'REG-2026-001'],
            [
                'tracking_token_hash' => $demoToken['hash'],
                'tracking_token_hint' => $demoToken['hint'],
                'kategori' => 'Perorangan',
                'nama' => 'Budi Santoso',
                'nik' => '3374000000000001',
                'email' => 'budi@example.com',
                'rincian' => 'Laporan Realisasi Anggaran (LRA) TA 2020 - 2025',
                'tujuan' => 'Penelitian Akademik',
                'status' => 'Selesai - Informasi Diberikan',
                'sla_date' => '2026-11-16',
            ]
        );

        if (empty($p->tracking_token_hash)) {
            $p->update([
                'tracking_token_hash' => $demoToken['hash'],
                'tracking_token_hint' => $demoToken['hint'],
            ]);
        }

        if ($p->logs()->count() === 0) {
            $p->logs()->createMany([
                ['title' => 'Permohonan Diterima & Diregistrasi', 'description' => 'Berkas formulir dan fotokopi KTP dinyatakan lengkap.', 'logged_at' => '2026-11-02 09:15:00'],
                ['title' => 'Verifikasi & Klasifikasi Informasi', 'description' => 'Dokumen LRA masuk kategori Informasi Berkala dan dikuasai oleh Badan Publik.', 'logged_at' => '2026-11-02 13:40:00'],
                ['title' => 'Pemberitahuan Tertulis & Penyerahan File', 'description' => 'Salinan elektronik telah dikirim ke email pemohon dengan biaya Rp 0.', 'logged_at' => '2026-11-03 10:20:00'],
            ]);
        }
    }
}
