<?php

namespace App\Http\Controllers;

use App\Models\Decision;

class HistoryController extends Controller
{
    public function index()
    {
        $decisions = Decision::with(['food', 'rating'])
            ->where('user_id', auth()->id())
            ->whereNotNull('food_id')
            ->latest()->get();

        return view('history.index', compact('decisions'));
    }
}