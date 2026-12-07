<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'          => 'required|string|max:255',
            'harga'         => 'required|integer|min:0',
            'waktu_menit'   => 'required|integer|min:1',
            'jenis'         => 'required|in:berat,ringan,camilan',
            'kategori'      => 'nullable|string|max:100',
            'tingkat_pedas' => 'required|integer|between:0,3',
            'lokasi'        => 'nullable|string|max:255',
            'gambar'        => 'nullable|image|max:2048',
        ];
    }

    public function index()
    {
        $foods = Food::where('user_id', auth()->id())
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->latest()->get();

        $favIds = auth()->user()->favoriteFoods()->pluck('foods.id')->all();

        return view('foods.index', compact('foods', 'favIds'));
    }

    public function create()
    {
        $foods = auth()->user()->foods;
        return view('foods.create', compact('foods'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('foods', 'public');
        }

        $food = $request->user()->foods()->create($data);

        if ($request->input('after') === 'favorite') {
            $request->user()->favoriteFoods()->syncWithoutDetaching([$food->id]);
        }

        return redirect()->route('foods.create')->with('success', 'Makanan berhasil ditambahkan');
    }

    public function edit(Food $food)
    {
        abort_if($food->user_id !== auth()->id(), 403);
        return view('foods.edit', compact('food'));
    }

    public function update(Request $request, Food $food)
    {
        abort_if($food->user_id !== auth()->id(), 403);

        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('foods', 'public');
        } else {
            unset($data['gambar']);
        }

        $food->update($data);

        return redirect()->route('foods.index')->with('success', 'Makanan berhasil diperbarui');
    }

    public function destroy(Food $food)
    {
        abort_if($food->user_id !== auth()->id(), 403);

        $food->delete();

        return redirect()->route('foods.index')->with('success', 'Makanan berhasil dihapus');
    }
}