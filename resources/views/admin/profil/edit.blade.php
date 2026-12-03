@extends('layouts.admin')
@section('title', 'Kelola Profil PPID Dinamis')
@section('content')
    <div class="page-head">
        <h1>Pengaturan Profil PPID Dinamis</h1>
        <a class="btn light" href="{{ route('profil') }}" target="_blank" rel="noopener">Lihat Halaman Profil ↗</a>
    </div>

    <div class="panel">
        <form method="POST" action="{{ route('admin.profil.update') }}" class="f">
            @csrf @method('PUT')

            <label for="nama">Nama PPID / Instansi *</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama', $profil['nama'] ?? '') }}" required>

            <label for="tentang">Deskripsi Tentang PPID *</label>
            <textarea id="tentang" name="tentang" rows="3" required>{{ old('tentang', $profil['tentang'] ?? '') }}</textarea>

            <label for="visi">Visi *</label>
            <textarea id="visi" name="visi" rows="2" required>{{ old('visi', $profil['visi'] ?? '') }}</textarea>

            <div class="row2">
                <div>
                    <label for="dasar_hukum_text">Dasar Hukum (satu poin per baris) *</label>
                    <textarea id="dasar_hukum_text" name="dasar_hukum_text" rows="5" required>{{ old('dasar_hukum_text', implode("\n", $profil['dasar_hukum'] ?? [])) }}</textarea>
                </div>
                <div>
                    <label for="misi_text">Misi (satu poin per baris) *</label>
                    <textarea id="misi_text" name="misi_text" rows="5" required>{{ old('misi_text', implode("\n", $profil['misi'] ?? [])) }}</textarea>
                </div>
            </div>

            <label for="tugas_text">Tugas &amp; Fungsi (satu poin per baris) *</label>
            <textarea id="tugas_text" name="tugas_text" rows="5" required>{{ old('tugas_text', implode("\n", $profil['tugas'] ?? [])) }}</textarea>

            <h2 style="margin-top:20px;">Struktur Organisasi PPID</h2>
            <div id="struktur-rows">
                @php($strukturList = old('struktur_jabatan') ? collect(old('struktur_jabatan'))->map(fn ($j, $i) => ['jabatan' => $j, 'nama' => old('struktur_nama')[$i] ?? ''])->all() : ($profil['struktur'] ?? []))
                @foreach ($strukturList as $s)
                    <div class="row2 struktur-row" style="margin-bottom:8px;align-items:end;">
                        <div>
                            <label>Jabatan</label>
                            <input type="text" name="struktur_jabatan[]" value="{{ $s['jabatan'] ?? '' }}" required>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <div style="flex:1;">
                                <label>Nama Pejabat / Bidang</label>
                                <input type="text" name="struktur_nama[]" value="{{ $s['nama'] ?? '' }}" required>
                            </div>
                            <button type="button" class="btn danger sm" style="align-self:end;height:38px;" onclick="this.closest('.struktur-row').remove()">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn light sm" onclick="addStrukturRow()" style="margin-top:6px;">+ Tambah Jabatan</button>

            <h2 style="margin-top:20px;">Kontak &amp; Alamat</h2>
            <div class="row2">
                <div>
                    <label for="kontak_alamat">Alamat *</label>
                    <input id="kontak_alamat" type="text" name="kontak_alamat" value="{{ old('kontak_alamat', $profil['kontak']['alamat'] ?? '') }}" required>
                </div>
                <div>
                    <label for="kontak_email">Email Resmi *</label>
                    <input id="kontak_email" type="text" name="kontak_email" value="{{ old('kontak_email', $profil['kontak']['email'] ?? '') }}" required>
                </div>
            </div>
            <div class="row2">
                <div>
                    <label for="kontak_telepon">Telepon *</label>
                    <input id="kontak_telepon" type="text" name="kontak_telepon" value="{{ old('kontak_telepon', $profil['kontak']['telepon'] ?? '') }}" required>
                </div>
                <div>
                    <label for="kontak_jam">Jam Layanan *</label>
                    <input id="kontak_jam" type="text" name="kontak_jam" value="{{ old('kontak_jam', $profil['kontak']['jam'] ?? '') }}" required>
                </div>
            </div>

            <div style="margin-top:18px;">
                <button class="btn" type="submit">Simpan Profil PPID</button>
            </div>
        </form>
    </div>

    <script>
        function addStrukturRow() {
            const container = document.getElementById('struktur-rows');
            const div = document.createElement('div');
            div.className = 'row2 struktur-row';
            div.style.cssText = 'margin-bottom:8px;align-items:end;';
            div.innerHTML = `
                <div>
                    <label>Jabatan</label>
                    <input type="text" name="struktur_jabatan[]" required placeholder="Contoh: Sekretaris PPID">
                </div>
                <div style="display:flex;gap:8px;">
                    <div style="flex:1;">
                        <label>Nama Pejabat / Bidang</label>
                        <input type="text" name="struktur_nama[]" required placeholder="Nama pejabat / unit">
                    </div>
                    <button type="button" class="btn danger sm" style="align-self:end;height:38px;" onclick="this.closest('.struktur-row').remove()">Hapus</button>
                </div>
            `;
            container.appendChild(div);
        }
    </script>
@endsection
