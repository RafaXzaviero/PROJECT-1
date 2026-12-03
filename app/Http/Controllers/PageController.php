<?php

namespace App\Http\Controllers;

use App\Models\AnggaranProgram;
use App\Models\Artikel;
use App\Models\DipItem;
use App\Models\Dokumen;
use App\Models\Faq;
use App\Models\Permohonan;
use App\Services\ProfilService;
use App\Services\TrackingNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PageController extends Controller
{
    public function __construct(
        private ProfilService $profilService,
    ) {}

    /** Beranda PPID yang bersih (bebas konten hack/kasino): ringkasan layanan, berita terbaru, DIP & statistik. */
    public function home(): View
    {
        return view('pages.home', [
            'profil' => $this->profilService->all(),
            'beritaTerbaru' => Artikel::published()->where('kategori', 'berita')->limit(3)->get(),
            'dokumenUnggulan' => Dokumen::where('is_active', true)->orderBy('urutan')->limit(6)->get(),
            'totalDip' => DipItem::where('is_active', true)->count(),
            'totalPermohonan' => Permohonan::count(),
            'totalSelesai' => Permohonan::where('status', 'Selesai - Informasi Diberikan')->count(),
        ]);
    }

    public function profil(): View
    {
        return view('pages.profil', [
            'profil' => $this->profilService->all(),
        ]);
    }

    public function dip(Request $request): View
    {
        $klasifikasi = (string) $request->query('klasifikasi', '');
        $q = trim((string) $request->query('q', ''));
        $perPageParam = (string) $request->query('per_page', '5');
        $allowedPerPage = ['5', '10', '25', 'all'];
        if (! in_array($perPageParam, $allowedPerPage, true)) {
            $perPageParam = '5';
        }

        $dipQuery = DipItem::query()->where('is_active', true)->orderBy('klasifikasi')->orderBy('urutan');
        if ($klasifikasi !== '' && array_key_exists($klasifikasi, DipItem::KLASIFIKASI_LABELS)) {
            $dipQuery->where('klasifikasi', $klasifikasi);
        }
        if ($q !== '') {
            $dipQuery->where(function ($w) use ($q): void {
                $w->where('judul', 'like', "%{$q}%")
                    ->orWhere('ringkasan', 'like', "%{$q}%")
                    ->orWhere('kelompok', 'like', "%{$q}%");
            });
        }

        $totalDip = (clone $dipQuery)->count();
        $dipItems = $perPageParam === 'all'
            ? $dipQuery->paginate(max(1, $totalDip))->withQueryString()
            : $dipQuery->paginate((int) $perPageParam)->withQueryString();

        return view('pages.dip', [
            'dipItems' => $dipItems,
            'totalDip' => $totalDip,
            'perPage' => $perPageParam,
            'dokumen' => Dokumen::kategori('dip')->get(),
            'klasifikasi' => $klasifikasi,
            'q' => $q,
            'profil' => $this->profilService->all(),
        ]);
    }

    public function dokumen(Request $request): View
    {
        $kategori = (string) $request->query('kategori', '');
        $query = Dokumen::query()->where('is_active', true)->orderBy('kategori')->orderBy('urutan')->orderByDesc('tahun');

        if ($kategori !== '' && array_key_exists($kategori, Dokumen::KATEGORI_LABELS)) {
            $query->where('kategori', $kategori);
        }

        return view('pages.dokumen', [
            'dokumen' => $query->get(),
            'kategori' => $kategori,
        ]);
    }

    public function laporan(): View
    {
        return view('pages.laporan', [
            'dokumen' => Dokumen::kategori('laporan')->get(),
        ]);
    }

    public function sop(): View
    {
        return view('pages.sop', [
            'dokumen' => Dokumen::kategori('sop')->get(),
        ]);
    }

    public function standarLayanan(): View
    {
        return view('pages.standar-layanan', [
            'dokumenSop' => Dokumen::kategori('sop')->get(),
            'dokumenSk' => Dokumen::kategori('sk')->get(),
        ]);
    }

    public function berita(Request $request): View
    {
        $kategori = (string) $request->query('kategori', '');
        $q = trim((string) $request->query('q', ''));

        $query = Artikel::published();
        if ($kategori !== '' && array_key_exists($kategori, Artikel::KATEGORI_LABELS)) {
            $query->where('kategori', $kategori);
        }
        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->where('judul', 'like', "%{$q}%")
                    ->orWhere('ringkasan', 'like', "%{$q}%")
                    ->orWhere('konten', 'like', "%{$q}%");
            });
        }

        return view('pages.berita', [
            'artikels' => $query->paginate(9)->withQueryString(),
            'kategori' => $kategori,
            'q' => $q,
        ]);
    }

    public function beritaDetail(Artikel $artikel): View
    {
        if (! $artikel->is_published) {
            abort(404);
        }

        $artikel->increment('views_count');

        return view('pages.berita-detail', [
            'artikel' => $artikel,
            'terkait' => Artikel::published()->where('id', '!=', $artikel->id)->limit(4)->get(),
        ]);
    }

    public function faq(): View
    {
        $faqs = Faq::query()->where('is_active', true)->orderBy('urutan')->get()->groupBy('kategori');

        return view('pages.faq', [
            'faqGroups' => $faqs,
        ]);
    }

    public function registerPemohon(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $query = Permohonan::query()->latest();
        if ($status !== '' && in_array($status, Permohonan::STATUSES, true)) {
            $query->where('status', $status);
        }

        return view('pages.register-pemohon', [
            'items' => $query->paginate(15)->withQueryString(),
            'status' => $status,
            'total' => Permohonan::count(),
            'selesai' => Permohonan::where('status', 'Selesai - Informasi Diberikan')->count(),
            'proses' => Permohonan::whereIn('status', ['Diterima - Menunggu Verifikasi', 'Dalam Verifikasi', 'Sedang Diproses'])->count(),
        ]);
    }

    public function anggaran(Request $request): View
    {
        $tahunList = AnggaranProgram::query()->select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');
        $tahun = (int) $request->query('tahun', $tahunList->first() ?? now()->year);
        if (! $tahunList->contains($tahun)) {
            $tahun = (int) ($tahunList->first() ?? now()->year);
        }

        $programs = AnggaranProgram::where('tahun', $tahun)->orderBy('urutan')->get();
        $pagu = $programs->sum('pagu');
        $realisasi = $programs->sum('realisasi');

        return view('pages.anggaran', [
            'tahun' => $tahun,
            'tahunList' => $tahunList,
            'programs' => $programs,
            'pagu' => $pagu,
            'realisasi' => $realisasi,
            'sisa' => $pagu - $realisasi,
            'persen' => $pagu > 0 ? round($realisasi / $pagu * 100, 1) : 0,
            'dokumen' => Dokumen::kategori('anggaran')->get(),
        ]);
    }

    public function downloadDokumen(Dokumen $dokumen): BinaryFileResponse
    {
        if (! $dokumen->is_active || empty($dokumen->file_path) || ! Storage::disk('public')->exists($dokumen->file_path)) {
            abort(404, 'Berkas dokumen tidak tersedia.');
        }

        $dokumen->increment('download_count');

        return response()->download(
            Storage::disk('public')->path($dokumen->file_path),
            $dokumen->file_name ?: basename($dokumen->file_path)
        );
    }

    public function tracking(Request $request): View
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $tokenInput = trim((string) $request->query('token', ''));
        $found = null;
        $verified = false;
        $error = null;

        if ($kode !== '' && $tokenInput !== '') {
            $candidate = Permohonan::with('publicLogs')->where('reg', $kode)->first();
            if ($candidate !== null && $candidate->verifyTrackingToken($tokenInput)) {
                $found = $candidate;
                $verified = true;
            } else {
                $error = 'Nomor Registrasi atau Token Tracking tidak sesuai. Pastikan keduanya diisi dengan benar.';
            }
        } elseif ($kode !== '') {
            $error = 'Masukkan Token Tracking untuk memverifikasi dan melihat detail permohonan Anda.';
        }

        return view('pages.tracking', [
            'kode' => $kode,
            'token' => Permohonan::normalizeToken($tokenInput),
            'found' => $found,
            'verified' => $verified,
            'trackingError' => $error,
        ]);
    }

    public function resendToken(Request $request, TrackingNotificationService $notifier): RedirectResponse
    {
        $data = $request->validate([
            'reg' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
        ]);

        $reg = strtoupper(trim($data['reg']));
        $email = strtolower(trim($data['email']));

        $permohonan = Permohonan::where('reg', $reg)->first();
        if ($permohonan !== null && strtolower($permohonan->email) === $email) {
            $tokenData = Permohonan::issueTrackingToken();

            DB::transaction(function () use ($permohonan, $tokenData): void {
                $permohonan->update([
                    'tracking_token_hash' => $tokenData['hash'],
                    'tracking_token_hint' => $tokenData['hint'],
                ]);

                $permohonan->logs()->create([
                    'status_sebelum' => $permohonan->status,
                    'status_sesudah' => $permohonan->status,
                    'title' => 'Token Tracking Dikirim Ulang ke Email Pemohon',
                    'description' => 'Pemohon meminta pengiriman ulang token tracking melalui halaman pelacakan.',
                    'is_public' => false,
                    'logged_at' => now(),
                ]);
            });

            $notifier->sendTokenResetEmail($permohonan, $tokenData['plain']);
        }

        return redirect()
            ->route('tracking', ['kode' => $reg])
            ->with('success', 'Jika Nomor Registrasi dan Email terdaftar cocok, Token Tracking baru telah dikirimkan ke alamat email tersebut.');
    }

    public function downloadTrackingAttachment(Request $request, Permohonan $permohonan): BinaryFileResponse
    {
        $token = (string) $request->query('token', '');
        if (! $permohonan->verifyTrackingToken($token)) {
            abort(403, 'Token tracking tidak valid.');
        }

        if (empty($permohonan->response_file_path) || ! Storage::disk('local')->exists($permohonan->response_file_path)) {
            abort(404, 'Lampiran jawaban tidak ditemukan.');
        }

        return response()->download(
            Storage::disk('local')->path($permohonan->response_file_path),
            $permohonan->response_file_name ?: basename($permohonan->response_file_path)
        );
    }
}
