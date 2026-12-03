<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $event = (string) $request->query('event', '');

        $query = AuditLog::query()->with('user')->latest('created_at');

        if ($q !== '') {
            $query->where(function ($w) use ($q): void {
                $w->where('description', 'like', "%{$q}%")
                    ->orWhere('user_email', 'like', "%{$q}%")
                    ->orWhere('ip_address', 'like', "%{$q}%");
            });
        }
        if ($event !== '') {
            $query->where('event', $event);
        }

        $events = AuditLog::query()->select('event')->distinct()->orderBy('event')->pluck('event');

        return view('admin.audit-logs.index', [
            'logs' => $query->paginate(25)->withQueryString(),
            'events' => $events,
            'q' => $q,
            'event' => $event,
        ]);
    }
}
