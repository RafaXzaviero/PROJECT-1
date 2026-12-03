@extends('layouts.app', ['active' => 'sop'])
@section('title', 'SOP Layanan')
@section('content')
    <div class="panel-header"><h3>Standar Operasional Prosedur (SOP) Layanan PPID</h3></div>
    <p class="panel-desc">Pedoman baku tata cara pelayanan permohonan informasi, pengelolaan keberatan, dan fasilitasi sengketa informasi publik (Biaya Layanan: GRATIS / Rp 0).</p>

    <div class="sop-grid">
        <div class="sop-step-card">
            <span class="sop-step-num">Tahap 1 • Hari ke-1</span>
            <h4>Registrasi Permohonan</h4>
            <p>Pemohon mengisi formulir dan melampirkan identitas; petugas memberikan nomor registrasi.</p>
        </div>
        <div class="sop-step-card">
            <span class="sop-step-num">Tahap 2 • Maks 3 HK</span>
            <h4>Verifikasi Kelengkapan</h4>
            <p>PPID memeriksa kelengkapan syarat administratif dan penguasaan informasi oleh bidang teknis.</p>
        </div>
        <div class="sop-step-card">
            <span class="sop-step-num">Tahap 3 • Maks 10 HK</span>
            <h4>Pemberitahuan Tertulis</h4>
            <p>PPID menyampaikan pemberitahuan tertulis dan menyerahkan salinan informasi kepada pemohon.</p>
        </div>
        <div class="sop-step-card">
            <span class="sop-step-num">Tahap 4 • +7 HK (Opsional)</span>
            <h4>Perpanjangan Waktu</h4>
            <p>Apabila dokumen bervolume besar atau memerlukan penelusuran lanjutan dengan pemberitahuan resmi.</p>
        </div>
    </div>

    @include('pages._doclist')
@endsection
