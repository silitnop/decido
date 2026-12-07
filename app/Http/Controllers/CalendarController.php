<?php

namespace App\Http\Controllers;

use App\Models\Decision;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $this->parseMonth($request->query('month'));
        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $meals = Decision::with(['food', 'rating'])
            ->where('user_id', $request->user()->id)
            ->whereNotNull('food_id')
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->get()
            ->each(fn ($d) => $d->price = $d->harga ?? $d->food?->harga ?? 0)
            ->groupBy(fn ($d) => $d->created_at->toDateString());

        $days = $meals->map(fn ($g) => [
            'count' => $g->count(),
            'total' => $g->sum('price'),
        ]);

        $selected = rescue(fn () => Carbon::parse($request->query('date')), null, false);
        if (! $selected || ! $selected->between($start, $end)) {
            $selected = now()->between($start, $end) ? now()->startOfDay() : $start->copy();
        }
        $selectedMeals = $meals->get($selected->toDateString(), collect());

        return view('calendar.index', [
            'month'         => $start,
            'prev'          => $start->copy()->subMonth()->format('Y-m'),
            'next'          => $start->copy()->addMonth()->format('Y-m'),
            'offset'        => $start->dayOfWeekIso - 1,   // kalender mulai hari Senin
            'daysInMonth'   => $start->daysInMonth,
            'days'          => $days,
            'selected'      => $selected,
            'selectedMeals' => $selectedMeals,
            'selectedTotal' => $selectedMeals->sum('price'),
            'monthTotal'    => $days->sum('total'),
            'monthCount'    => $days->sum('count'),
            'activeDays'    => $days->count(),
        ]);
    }

    private function parseMonth(?string $value): Carbon
    {
        if ($value && preg_match('/^\d{4}-\d{2}$/', $value)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $value.'-01')->startOfDay();
            } catch (\Throwable $e) {
                // jatuh ke bulan ini
            }
        }
        return now()->startOfMonth();
    }
}