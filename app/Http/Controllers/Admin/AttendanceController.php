<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Division;
use App\Models\JobTitle;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.attendances.index');
    }

    public function report(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date_format:Y-m-d',
            'month' => 'nullable|date_format:Y-m',
            'week' => 'nullable',
            'division' => 'nullable|exists:divisions,id',
            'jobTitle' => 'nullable|exists:job_titles,id',
            'user_id' => 'nullable|exists:users,id',
            'search' => 'nullable|string|max:255',
        ]);

        if (! $request->date && ! $request->month && ! $request->week) {
            return redirect()->back();
        }

        $carbon = new Carbon;

        if ($request->date) {
            $dates = [$carbon->parse($request->date)->settings(['formatFunction' => 'translatedFormat'])];
        } elseif ($request->week) {
            $start = $carbon->parse($request->week)->settings(['formatFunction' => 'translatedFormat'])->startOfWeek();
            $end = $carbon->parse($request->week)->settings(['formatFunction' => 'translatedFormat'])->endOfWeek();
            $dates = $start->range($end)->toArray();
        } elseif ($request->month) {
            $start = $carbon->parse($request->month)->settings(['formatFunction' => 'translatedFormat'])->startOfMonth();
            $end = $carbon->parse($request->month)->settings(['formatFunction' => 'translatedFormat'])->endOfMonth();
            $dates = $start->range($end)->toArray();
        }
        $selectedUser = $request->user_id
            ? User::with(['division', 'jobTitle'])->where('group', 'user')->find($request->user_id)
            : null;

        $employees = User::with(['division', 'jobTitle'])
            ->where('group', 'user')
            ->when($request->user_id, fn (Builder $q) => $q->where('id', $request->user_id))
            ->when($request->search, function (Builder $q) use ($request) {
                $term = '%'.trim($request->search).'%';
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhere('nip', 'like', $term);
                });
            })
            ->when($request->division, fn (Builder $q) => $q->where('division_id', $request->division))
            ->when($request->jobTitle, fn (Builder $q) => $q->where('job_title_id', $request->jobTitle))
            ->get()
            ->map(function ($user) use ($request, $selectedUser) {
                if ($request->date) {
                    $attendances = new Collection(Cache::remember(
                        "attendance-$user->id-$request->date",
                        now()->addSeconds(5),
                        function () use ($user, $request) {
                            $date = Carbon::parse($request->date);

                            /** @var Collection<Attendance> */
                            $attendances = Attendance::with('shift')
                                ->where('user_id', $user->id)
                                ->where('date', $date->toDateString())
                                ->get();

                            return $attendances->map(
                                function (Attendance $v) {
                                    $v->setAttribute('coordinates', $v->lat_lng);
                                    $v->setAttribute('lat', $v->latitude);
                                    $v->setAttribute('lng', $v->longitude);
                                    if ($v->attachment) {
                                        $v->setAttribute('attachment', $v->attachment_url);
                                    }
                                    if ($v->shift) {
                                        $v->setAttribute('shift', $v->shift->name);
                                    }

                                    return $v->getAttributes();
                                }
                            )->toArray();
                        }
                    ) ?? []);
                } elseif ($request->week) {
                    $start = Carbon::parse($request->week)->startOfWeek();
                    $end = Carbon::parse($request->week)->endOfWeek();

                    $attendances = Attendance::with('shift')
                        ->where('user_id', $user->id)
                        ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                        ->get()
                        ->map(function (Attendance $v) {
                            if ($v->shift) {
                                $v->setAttribute('shift', $v->shift->name);
                            }

                            return $v->getAttributes();
                        });
                } elseif ($request->month) {
                    $my = Carbon::parse($request->month);
                    if ($selectedUser) {
                        $attendances = Attendance::with('shift')
                            ->where('user_id', $user->id)
                            ->whereMonth('date', $my->month)
                            ->whereYear('date', $my->year)
                            ->get()
                            ->map(function (Attendance $v) {
                                if ($v->shift) {
                                    $v->setAttribute('shift', $v->shift->name);
                                }

                                return $v->getAttributes();
                            });
                    } else {
                        $attendances = new Collection(Cache::remember(
                            "attendance-$user->id-$my->month-$my->year",
                            now()->addSeconds(5),
                            function () use ($user, $my) {
                                /** @var Collection<Attendance> */
                                $attendances = Attendance::where('user_id', $user->id)
                                    ->whereMonth('date', $my->month)
                                    ->whereYear('date', $my->year)
                                    ->get(['id', 'status', 'date']);

                                return $attendances->map(fn ($v) => $v->getAttributes())->toArray();
                            }
                        ) ?? []);
                    }
                } else {
                    /** @var Collection */
                    $attendances = Attendance::all();
                }
                $user->attendances = $attendances;

                return $user;
            });

        $calendarData = null;
        if ($selectedUser) {
            $calBase = $request->month ?? $request->week ?? $request->date;
            $calCarbon = Carbon::parse($calBase);
            $calStart = $calCarbon->copy()->startOfMonth();
            $calEnd = $calCarbon->copy()->endOfMonth();
            $calDates = $calStart->range($calEnd)->toArray();

            $calAttendances = Attendance::with('shift')
                ->where('user_id', $selectedUser->id)
                ->whereMonth('date', $calCarbon->month)
                ->whereYear('date', $calCarbon->year)
                ->get()
                ->map(function (Attendance $v) {
                    if ($v->shift) {
                        $v->setAttribute('shift', $v->shift->name);
                    }

                    return $v->getAttributes();
                });

            $calendarData = [
                'monthLabel' => $calCarbon->locale('id')->isoFormat('MMMM Y'),
                'start' => $calStart,
                'end' => $calEnd,
                'dates' => $calDates,
                'attendances' => $calAttendances,
            ];
        }

        $paperSize = $selectedUser ? 'a4' : ($request->month ? 'a3' : 'a4');
        $paperOrientation = ($selectedUser || $request->date) ? 'portrait' : 'landscape';

        $pdf = Pdf::loadView('admin.attendances.report', [
            'employees' => $employees,
            'dates' => $dates,
            'date' => $request->date,
            'month' => $request->month,
            'week' => $request->week,
            'division' => $request->division,
            'jobTitle' => $request->jobTitle,
            'search' => $request->search,
            'selectedUser' => $selectedUser,
            'calendarData' => $calendarData,
            'start' => $request->date ? null : $start,
            'end' => $request->date ? null : $end,
        ])->setPaper($paperSize, $paperOrientation);

        $filenameParts = ['laporan-absensi'];
        if ($selectedUser) {
            $filenameParts[] = Str::limit(Str::slug($selectedUser->name), 40, '');
        }
        if ($request->month) {
            $filenameParts[] = Str::slug(Carbon::parse($request->month)->locale('id')->isoFormat('MMMM-Y'));
        } elseif ($request->week) {
            $filenameParts[] = 'minggu-'.$start->format('d-m-Y').'-sd-'.$end->format('d-m-Y');
        } elseif ($request->date) {
            $filenameParts[] = $request->date;
        }
        if ($request->division) {
            $divName = Division::find($request->division)?->name;
            if ($divName) {
                $filenameParts[] = 'divisi-'.Str::limit(Str::slug($divName), 30, '');
            }
        }
        if ($request->jobTitle) {
            $jobName = JobTitle::find($request->jobTitle)?->name;
            if ($jobName) {
                $filenameParts[] = 'jabatan-'.Str::limit(Str::slug($jobName), 30, '');
            }
        }
        $filename = rtrim(Str::limit(implode('-', $filenameParts), 140, ''), '-').'.pdf';

        return $pdf->stream($filename);
        // return $pdf->download();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Attendance $attendance)
    {
        //
    }
}
