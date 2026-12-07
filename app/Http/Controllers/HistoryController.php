<?php

namespace App\Http\Controllers;

use App\Models\Decision;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'semua');

        $all = Decision::with(['food', 'rating'])
            ->where('user_id', auth()->id())
            ->whereNotNull('food_id')
            ->latest()->get();

        $topGroup = $all->groupBy('food_id')->sortByDesc(fn ($g) => $g->count())->first();

        $stats = [
            'total' => $all->count(),
            'avg'   => $all->pluck('rating.rating')->filter()->avg() ?? 0,
            'spend' => $all->sum(fn ($d) => $d->harga ?? $d->food->harga ?? 0),
            'top'   => $topGroup ? $topGroup->first()->food->nama.' ('.$topGroup->count().'x)' : '-',
        ];

        $decisions = match ($filter) {
            'belum'  => $all->filter(fn ($d) => ! $d->rating),
            'random' => $all->filter(fn ($d) => $d->via_random),
            default  => $all,
        };

        $groups = $decisions->groupBy(fn ($d) => $d->created_at->toDateString());

        return view('history.index', compact('groups', 'stats', 'filter'));
    }
}