<?php

namespace App\Http\Controllers;

use App\Models\Decision;
use App\Models\Rating;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('dashboard', [
            'totalFoods'      => $user->foods()->count(),
            'totalDecisions'  => Decision::where('user_id', $user->id)->count(),
            'avgRating'       => Rating::where('user_id', $user->id)->avg('rating') ?? 0,
            'totalFavorites'  => $user->favoriteFoods()->count(),
            'recentDecisions' => Decision::with(['food', 'rating'])
                ->where('user_id', $user->id)
                ->whereNotNull('food_id')
                ->latest()->take(3)->get(),
        ]);
    }
}