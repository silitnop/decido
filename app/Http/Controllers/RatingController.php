<?php

namespace App\Http\Controllers;

use App\Models\Decision;
use App\Models\Food;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function create(Decision $decision)
    {
        abort_if($decision->user_id !== auth()->id(), 403);
        abort_if(! $decision->food, 404);

        $food = $decision->food;

        return view('ratings.create', compact('food', 'decision'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'food_id'       => 'required|exists:foods,id',
            'decision_id'   => 'nullable|exists:decisions,id',
            'rating'        => 'required|integer|between:1,5',
            'pilih_lagi'    => 'required|in:ya,mungkin,tidak',
            'harga_sepadan' => 'required|boolean',
            'feedback'      => 'nullable|string|max:1000',
        ]);

        abort_if(Food::findOrFail($data['food_id'])->user_id !== auth()->id(), 403);

        $data['user_id'] = auth()->id();
        $data['decision_id'] = $data['decision_id'] ?: null;

        Rating::create($data);

        return redirect()->route('history.index')
            ->with('success', 'Terima kasih, penilaianmu tersimpan.');
    }
}