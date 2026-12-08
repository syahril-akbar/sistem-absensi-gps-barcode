<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class LeaveRequestController extends Controller
{
    public function index()
    {
        return view('admin.leave-requests.index');
    }

    public function report(Request $request)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:pending,approved,rejected,all',
            'type' => 'nullable|in:excused,sick,all',
            'date' => 'nullable|date_format:Y-m-d',
            'month' => 'nullable|date_format:Y-m',
            'week' => 'nullable|string',
            'division' => 'nullable|exists:divisions,id',
            'jobTitle' => 'nullable|exists:job_titles,id',
            'user_id' => 'nullable|exists:users,id',
            'search' => 'nullable|string|max:255',
        ]);

        $status = $validated['status'] ?? 'all';
        $type = $validated['type'] ?? null;
        $date = $validated['date'] ?? null;
        $month = $validated['month'] ?? null;
        $week = $validated['week'] ?? null;
        $division = $validated['division'] ?? null;
        $jobTitle = $validated['jobTitle'] ?? null;
        $userId = $validated['user_id'] ?? null;
        $search = $validated['search'] ?? null;

        $selectedUser = $userId
            ? User::with(['division', 'jobTitle'])->where('group', 'user')->find($userId)
            : null;

        $requests = LeaveRequest::with(['user.division', 'user.jobTitle', 'reviewer'])
            ->filter(
                status: $status,
                type: $type,
                month: $month,
                week: $week,
                date: $date,
                division: $division,
                jobTitle: $jobTitle,
                userId: $userId,
                search: $search,
            )
            ->orderByDesc('from_date')
            ->orderByDesc('created_at')
            ->get();

        $start = null;
        $end = null;
        if ($week) {
            try {
                $start = Carbon::parse($week)->settings(['formatFunction' => 'translatedFormat'])->startOfWeek();
                $end = Carbon::parse($week)->settings(['formatFunction' => 'translatedFormat'])->endOfWeek();
            } catch (\Throwable) {
                $week = null;
            }
        }

        $summary = [
            'total' => $requests->count(),
            'pending' => $requests->where('status', 'pending')->count(),
            'approved' => $requests->where('status', 'approved')->count(),
            'rejected' => $requests->where('status', 'rejected')->count(),
            'excused' => $requests->where('type', 'excused')->count(),
            'sick' => $requests->where('type', 'sick')->count(),
            'total_days' => $requests->sum('duration_days'),
        ];

        $calendarData = null;
        if ($selectedUser) {
            $calBase = $month ?? $week ?? $date ?? ($requests->first()?->from_date?->toDateString() ?? date('Y-m-d'));
            $calCarbon = Carbon::parse($calBase);
            $calStart = $calCarbon->copy()->startOfMonth();
            $calEnd = $calCarbon->copy()->endOfMonth();
            $calDates = $calStart->range($calEnd)->toArray();

            $monthLeaves = LeaveRequest::where('user_id', $selectedUser->id)
                ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
                ->when($type && $type !== 'all', fn ($q) => $q->where('type', $type))
                ->whereDate('from_date', '<=', $calEnd->toDateString())
                ->whereDate('to_date', '>=', $calStart->toDateString())
                ->orderBy('from_date')
                ->get();

            $leaveDayMap = [];
            foreach ($monthLeaves as $lr) {
                $rangeStart = $lr->from_date->copy()->max($calStart);
                $rangeEnd = ($lr->to_date ?? $lr->from_date)->copy()->min($calEnd);
                foreach ($rangeStart->range($rangeEnd) as $d) {
                    $leaveDayMap[$d->format('Y-m-d')] = [
                        'type' => $lr->type,
                        'status' => $lr->status,
                    ];
                }
            }

            $calendarData = [
                'monthLabel' => $calCarbon->locale('id')->isoFormat('MMMM Y'),
                'start' => $calStart,
                'end' => $calEnd,
                'dates' => $calDates,
                'leaveDayMap' => $leaveDayMap,
            ];
        }

        $pdf = Pdf::loadView('admin.leave-requests.report', [
            'requests' => $requests,
            'status' => $status,
            'type' => $type,
            'date' => $date,
            'month' => $month,
            'week' => $week,
            'start' => $start,
            'end' => $end,
            'division' => $division,
            'jobTitle' => $jobTitle,
            'search' => $search,
            'selectedUser' => $selectedUser,
            'calendarData' => $calendarData,
            'summary' => $summary,
        ])->setPaper('a4', $selectedUser ? 'portrait' : 'landscape');

        $filename = $selectedUser
            ? 'laporan-pengajuan-izin-'.Str::limit(Str::slug($selectedUser->name), 40, '').'.pdf'
            : 'laporan-pengajuan-izin.pdf';

        return $pdf->stream($filename);
    }
}
