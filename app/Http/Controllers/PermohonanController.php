<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use App\Services\PermohonanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermohonanController extends Controller
{
    public function create(): View
    {
        return view('pages.permohonan');
    }

    public function store(Request $request, PermohonanService $service): RedirectResponse
    {
        $data = $request->validate([
            'kategori' => ['required', Rule::in(Permohonan::KATEGORI)],
            'nama' => ['required', 'string', 'max:150'],
            'nik' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
            'rincian' => ['required', 'string', 'max:3000'],
            'tujuan' => ['required', 'string', 'max:255'],
        ]);

        $result = $service->createWithTracking(
            data: $data,
            createdByUserId: null,
            sendEmail: true,
        );

        $permohonan = $result['permohonan'];
        $token = $result['plain_token'];
        $emailNote = ($result['email_log']?->status === 'sent')
            ? ' Salinan nomor registrasi & token telah dikirim ke email Anda.'
            : '';

        return redirect()
            ->route('tracking', ['kode' => $permohonan->reg, 'token' => $token])
            ->with('success', "Permohonan berhasil dikirim! Nomor Registrasi: {$permohonan->reg} | Token Tracking: {$token}. Simpan token ini dengan aman.{$emailNote}");
    }
}
