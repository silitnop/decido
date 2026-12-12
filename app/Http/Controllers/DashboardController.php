<?php

namespace App\Http\Controllers;

use App\Models\Decision;
use App\Models\Rating;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->foods()->count() === 0 && ! session('seen_templates')) {
            return redirect()->route('foods.templates');
        }

        // Hanya keputusan yang sudah dipilih (sama dengan Riwayat)
        $chosen = Decision::with(['food', 'rating'])
            ->where('user_id', $user->id)
            ->whereNotNull('food_id')
            ->latest()->get()
            ->filter(fn ($d) => $d->food)   // lewati jika makanannya sudah dihapus
            ->values();

        // Pengeluaran 7 hari terakhir
        $week = collect(range(6, 0))->map(function ($i) use ($chosen) {
            $date = now()->subDays($i)->startOfDay();
            return [
                'date'  => $date->toDateString(),
                'label' => $date->translatedFormat('D'),
                'long'  => $date->translatedFormat('l, j F'),
                'total' => $chosen->filter(fn ($d) => $d->created_at->isSameDay($date))
                    ->sum(fn ($d) => $d->harga ?? $d->food->harga ?? 0),
            ];
        });

        // Terakhir kali tiap makanan dipilih
        $lastEaten = $chosen->groupBy('food_id')->map(fn ($g) => $g->first()->created_at);

        $stale = $user->foods()->get()
            ->map(fn ($f) => ['food' => $f, 'last' => $lastEaten->get($f->id)])
            ->filter(fn ($x) => ! $x['last'] || $x['last']->lt(now()->subDays(7)))
            ->sortBy(fn ($x) => $x['last']?->timestamp ?? 0)
            ->take(3);

        // Makanan yang paling sering dipilih
        $topFoods = $chosen->groupBy('food_id')
            ->map(fn ($g) => ['food' => $g->first()->food, 'count' => $g->count()])
            ->sortByDesc('count')
            ->take(3)
            ->values();

        return view('dashboard', [
            'totalFoods'      => $user->foods()->count(),
            'totalDecisions'  => $chosen->count(),
            'avgRating'       => Rating::where('user_id', $user->id)->avg('rating') ?? 0,
            'totalFavorites'  => $user->favoriteFoods()->count(),
            'recentDecisions' => $chosen->take(3),
            'pending'         => $chosen->filter(fn ($d) => ! $d->rating)->take(3),
            'week'            => $week,
            'weekSpend'       => $week->sum('total'),
            'stale'           => $stale,
            'topFoods'        => $topFoods,
        ]);
    }
}