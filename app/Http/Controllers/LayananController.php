<?php

namespace App\Http\Controllers;

use App\Models\Keberatan;
use App\Models\KontakPesan;
use App\Models\Pengaduan;
use App\Models\Permohonan;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\SkmSurvey;
use App\Services\ProfilService;
use App\Services\TrackingNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function __construct(
        private ProfilService $profilService,
    ) {}

    public function keberatan(Request $request): View
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $tokenInput = trim((string) $request->query('token', ''));
        $found = null;
        $verified = false;
        $error = null;

        if ($kode !== '' && $tokenInput !== '') {
            $candidate = Keberatan::where('reg_keberatan', $kode)->first();
            if ($candidate !== null && $candidate->verifyTrackingToken($tokenInput)) {
                $found = $candidate;
                $verified = true;
            } else {
                $error = 'Nomor Registrasi Keberatan atau Token Tracking tidak sesuai.';
            }
        } elseif ($kode !== '') {
            $error = 'Masukkan Token Tracking Keberatan untuk melihat tanggapan.';
        }

        return view('pages.keberatan', [
            'kode' => $kode,
            'token' => Permohonan::normalizeToken($tokenInput),
            'found' => $found,
            'verified' => $verified,
            'trackingError' => $error,
        ]);
    }

    public function storeKeberatan(Request $request, TrackingNotificationService $notifier): RedirectResponse
    {
        $data = $request->validate([
            'reg_permohonan' => ['nullable', 'string', 'max:40'],
            'nama' => ['required', 'string', 'max:150'],
            'nik' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:40'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'alasan' => ['required', Rule::in(Keberatan::ALASAN_OPTIONS)],
            'kronologi' => ['required', 'string', 'max:4000'],
        ]);

        $tokenData = Permohonan::issueTrackingToken();
        $permohonanId = null;
        if (! empty($data['reg_permohonan'])) {
            $permohonanId = Permohonan::where('reg', strtoupper(trim($data['reg_permohonan'])))->value('id');
        }

        $keberatan = DB::transaction(function () use ($data, $tokenData, $permohonanId): Keberatan {
            $now = now();
            $prefix = 'KEB-'.$now->year.'-';
            $existing = Keberatan::withTrashed()->where('reg_keberatan', 'like', $prefix.'%')->lockForUpdate()->pluck('reg_keberatan');
            $max = 0;
            foreach ($existing as $r) {
                $n = (int) substr((string) $r, strlen($prefix));
                if ($n > $max) {
                    $max = $n;
                }
            }

            return Keberatan::create([
                'reg_keberatan' => $prefix.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT),
                'permohonan_id' => $permohonanId,
                'reg_permohonan' => ! empty($data['reg_permohonan']) ? strtoupper(trim($data['reg_permohonan'])) : null,
                'tracking_token_hash' => $tokenData['hash'],
                'tracking_token_hint' => $tokenData['hint'],
                'nama' => $data['nama'],
                'nik' => $data['nik'],
                'email' => $data['email'],
                'telepon' => $data['telepon'] ?? null,
                'pekerjaan' => $data['pekerjaan'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'alasan' => $data['alasan'],
                'kronologi' => $data['kronologi'],
                'status' => 'Diterima - Menunggu Tanggapan',
                'sla_date' => $now->copy()->addWeekdays(30)->toDateString(),
            ]);
        });

        $emailLog = $notifier->sendKeberatanRegistrationEmail($keberatan, $tokenData['plain']);
        $emailNote = $emailLog->status === 'sent' ? ' Salinan bukti & token telah dikirim ke email Anda.' : '';

        return redirect()
            ->route('keberatan', ['kode' => $keberatan->reg_keberatan, 'token' => $tokenData['plain']])
            ->with('success', "Pengajuan keberatan berhasil dicatat! Nomor: {$keberatan->reg_keberatan} | Token: {$tokenData['plain']}.{$emailNote}");
    }

    public function pengaduan(Request $request): View
    {
        $rekapTahunan = Pengaduan::query()
            ->selectRaw('strftime("%Y", created_at) as tahun, count(*) as total')
            ->groupBy('tahun')
            ->orderByDesc('tahun')
            ->get();

        // Fallback if MySQL is used instead of SQLite
        if ($rekapTahunan->isEmpty()) {
            $rekapTahunan = collect();
        }

        return view('pages.pengaduan', [
            'jenis' => (string) $request->query('jenis', 'pengaduan_layanan'),
            'rekap' => Pengaduan::query()->latest()->limit(10)->get(),
            'totalPengaduan' => Pengaduan::count(),
        ]);
    }

    public function storePengaduan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis' => ['required', Rule::in(array_keys(Pengaduan::JENIS_LABELS))],
            'nama_pelapor' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:40'],
            'terlapor' => ['nullable', 'string', 'max:150'],
            'uraian' => ['required', 'string', 'max:4000'],
            'is_anonim' => ['nullable', 'boolean'],
            'bukti' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
        ]);

        $buktiPath = null;
        $buktiName = null;
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $buktiPath = $file->store('pengaduan_bukti', 'local');
            $buktiName = $file->getClientOriginalName();
        }

        $pengaduan = DB::transaction(function () use ($data, $request, $buktiPath, $buktiName): Pengaduan {
            $prefix = 'ADU-'.now()->year.'-';
            $existing = Pengaduan::withTrashed()->where('kode', 'like', $prefix.'%')->lockForUpdate()->pluck('kode');
            $max = 0;
            foreach ($existing as $k) {
                $n = (int) substr((string) $k, strlen($prefix));
                if ($n > $max) {
                    $max = $n;
                }
            }

            return Pengaduan::create([
                'kode' => $prefix.str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT),
                'jenis' => $data['jenis'],
                'nama_pelapor' => $data['nama_pelapor'],
                'email' => $data['email'] ?? null,
                'telepon' => $data['telepon'] ?? null,
                'terlapor' => $data['terlapor'] ?? null,
                'uraian' => $data['uraian'],
                'bukti_path' => $buktiPath,
                'bukti_name' => $buktiName,
                'status' => 'Diterima',
                'is_anonim' => $request->boolean('is_anonim'),
            ]);
        });

        return redirect()->route('pengaduan')
            ->with('success', "Laporan pengaduan Anda telah diterima dengan kode {$pengaduan->kode}. Terima kasih atas partisipasi Anda.");
    }

    public function skm(): View
    {
        $total = SkmSurvey::count();
        $unsurStats = [];
        $totalAvg = 0;

        foreach (SkmSurvey::UNSUR_LABELS as $col => $label) {
            $avg = $total > 0 ? round((float) SkmSurvey::avg($col), 2) : 0;
            $unsurStats[$col] = [
                'label' => $label,
                'avg' => $avg,
                'konversi' => round($avg * 25, 1),
            ];
            $totalAvg += $avg;
        }

        $ikmScore = count(SkmSurvey::UNSUR_LABELS) > 0 && $total > 0
            ? round(($totalAvg / count(SkmSurvey::UNSUR_LABELS)) * 25, 2)
            : 0;

        $mutu = match (true) {
            $ikmScore >= 88.31 => 'A (Sangat Baik)',
            $ikmScore >= 76.61 => 'B (Baik)',
            $ikmScore >= 65.00 => 'C (Kurang Baik)',
            $total > 0 => 'D (Tidak Baik)',
            default => '-',
        };

        return view('pages.skm', [
            'totalResponden' => $total,
            'ikmScore' => $ikmScore,
            'mutu' => $mutu,
            'unsurStats' => $unsurStats,
            'saranTerbaru' => SkmSurvey::whereNotNull('saran')->where('saran', '!=', '')->latest()->limit(5)->get(),
        ]);
    }

    public function storeSkm(Request $request): RedirectResponse
    {
        $rules = [
            'nama_responden' => ['nullable', 'string', 'max:120'],
            'usia' => ['nullable', 'string', 'max:32'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'pendidikan' => ['nullable', 'string', 'max:40'],
            'pekerjaan' => ['nullable', 'string', 'max:80'],
            'jenis_layanan' => ['required', 'string', 'max:100'],
            'saran' => ['nullable', 'string', 'max:1000'],
        ];
        foreach (array_keys(SkmSurvey::UNSUR_LABELS) as $col) {
            $rules[$col] = ['required', 'integer', 'min:1', 'max:4'];
        }

        $data = $request->validate($rules);
        $data['ip_hash'] = hash('sha256', (string) $request->ip());

        SkmSurvey::create($data);

        return redirect()->route('skm')->with('success', 'Terima kasih! Penilaian Survey Kepuasan Masyarakat Anda berhasil disimpan.');
    }

    public function kontak(): View
    {
        return view('pages.kontak', [
            'profil' => $this->profilService->all(),
        ]);
    }

    public function storeKontak(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:40'],
            'subjek' => ['required', 'string', 'max:200'],
            'pesan' => ['required', 'string', 'max:3000'],
        ]);

        KontakPesan::create($data);

        return redirect()->route('kontak')->with('success', 'Pesan Anda telah terkirim ke Sekretariat PPID Bappeda Provinsi Jawa Tengah.');
    }

    public function votePoll(Request $request, Poll $poll): RedirectResponse
    {
        if (! $poll->is_active) {
            return back()->withErrors(['poll' => 'Jajak pendapat ini sudah ditutup.']);
        }

        $data = $request->validate([
            'option_id' => ['required', 'integer'],
        ]);

        $option = PollOption::where('poll_id', $poll->id)->where('id', $data['option_id'])->firstOrFail();
        $voterHash = hash('sha256', $poll->id.'|'.$request->ip());

        $already = $request->session()->has("voted_poll_{$poll->id}")
            || PollVote::where('poll_id', $poll->id)->where('voter_hash', $voterHash)->exists();
        if ($already) {
            return back()->withErrors(['poll' => 'Anda sudah memberikan suara pada jajak pendapat ini.']);
        }

        DB::transaction(function () use ($poll, $option, $voterHash): void {
            PollVote::create([
                'poll_id' => $poll->id,
                'poll_option_id' => $option->id,
                'voter_hash' => $voterHash,
                'created_at' => now(),
            ]);
            $option->increment('votes_count');
        });

        $request->session()->put("voted_poll_{$poll->id}", true);

        return back()->with('poll_success', 'Terima kasih! Suara Anda pada jajak pendapat telah dicatat.');
    }
}
