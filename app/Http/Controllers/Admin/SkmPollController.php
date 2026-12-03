<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poll;
use App\Models\SkmSurvey;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SkmPollController extends Controller
{
    public function index(): View
    {
        $total = SkmSurvey::count();
        $unsurStats = [];
        $sumAvg = 0;

        foreach (SkmSurvey::UNSUR_LABELS as $col => $label) {
            $avg = $total > 0 ? round((float) SkmSurvey::avg($col), 2) : 0;
            $unsurStats[$col] = ['label' => $label, 'avg' => $avg, 'konversi' => round($avg * 25, 1)];
            $sumAvg += $avg;
        }
        $ikmScore = $total > 0 ? round(($sumAvg / count(SkmSurvey::UNSUR_LABELS)) * 25, 2) : 0;

        return view('admin.skm-poll.index', [
            'totalResponden' => $total,
            'ikmScore' => $ikmScore,
            'unsurStats' => $unsurStats,
            'surveys' => SkmSurvey::query()->latest()->paginate(15),
            'polls' => Poll::with('options')->latest()->get(),
        ]);
    }

    public function storePoll(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:255'],
            'options' => ['required', 'array', 'min:2'],
            'options.*' => ['required', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $poll = DB::transaction(function () use ($data, $request): Poll {
            if ($request->boolean('is_active', true)) {
                Poll::query()->update(['is_active' => false]);
            }

            $poll = Poll::create([
                'pertanyaan' => $data['pertanyaan'],
                'is_active' => $request->boolean('is_active', true),
                'created_by' => Auth::id(),
            ]);

            foreach (array_values($data['options']) as $i => $label) {
                $poll->options()->create([
                    'label' => trim($label),
                    'votes_count' => 0,
                    'urutan' => $i + 1,
                ]);
            }

            return $poll;
        });

        AuditLogger::log('created', "Membuat jajak pendapat: {$poll->pertanyaan}", $poll);

        return redirect()->route('admin.skm-poll.index')->with('success', 'Jajak pendapat baru berhasil ditambahkan.');
    }

    public function activatePoll(Poll $poll): RedirectResponse
    {
        DB::transaction(function () use ($poll): void {
            Poll::query()->update(['is_active' => false]);
            $poll->update(['is_active' => true]);
        });

        AuditLogger::log('updated', "Mengaktifkan jajak pendapat: {$poll->pertanyaan}", $poll);

        return redirect()->route('admin.skm-poll.index')->with('success', 'Jajak pendapat diaktifkan di sidebar situs.');
    }

    public function destroyPoll(Poll $poll): RedirectResponse
    {
        $q = $poll->pertanyaan;
        $poll->delete();
        AuditLogger::log('deleted', "Menghapus jajak pendapat: {$q}", $poll);

        return redirect()->route('admin.skm-poll.index')->with('success', 'Jajak pendapat dihapus.');
    }
}
