@php($p = $profil ?? app(\App\Services\ProfilService::class)->all())
<div class="profil-ringkas">
    <div class="profil-ringkas-text">
        <span class="profil-tag">PROFIL</span>
        <h3>{{ $p['nama'] ?? '' }}</h3>
        <p>{{ $p['tentang'] ?? '' }}</p>
        <a class="profil-link" href="{{ route('profil') }}#konten">Lihat Profil Lengkap →</a>
    </div>
    <div class="profil-ringkas-side">
        <div class="mini-label">Visi</div>
        <p>{{ $p['visi'] ?? '' }}</p>
        <div class="mini-label" style="margin-top:12px">Alamat</div>
        <p>{{ $p['kontak']['alamat'] ?? '' }}</p>
    </div>
</div>
