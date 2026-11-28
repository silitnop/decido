<?php

namespace App\Http\Controllers;

use App\Models\Food;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = auth()->user()->favoriteFoods()
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Food $food)
    {
        abort_if($food->user_id !== auth()->id(), 403);

        auth()->user()->favoriteFoods()->toggle($food->id);

        return back();
    }
}