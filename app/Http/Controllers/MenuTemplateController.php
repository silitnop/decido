<?php

namespace App\Http\Controllers;

use App\Models\MenuTemplate;
use Illuminate\Http\Request;

class MenuTemplateController extends Controller
{
    public function index(Request $request)
    {
        // Tandai sudah pernah dilihat, supaya Beranda tidak mengalihkan terus
        session(['seen_templates' => true]);

        return view('foods.templates', [
            'templates' => MenuTemplate::orderBy('name')->get(),
            'owned'     => $request->user()->foods()->pluck('nama')
                ->map(fn ($n) => mb_strtolower($n))->all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ids'     => ['required', 'array', 'min:1'],
            'ids.*'   => ['integer', 'exists:menu_templates,id'],
            'price'   => ['nullable', 'array'],
            'price.*' => ['nullable', 'integer', 'min:0', 'max:1000000'],
        ], [
            'ids.required' => 'Pilih minimal satu makanan dulu.',
            'ids.min'      => 'Pilih minimal satu makanan dulu.',
            'price.*.integer' => 'Harga harus berupa angka.',
        ]);

        $added = 0;
        foreach (MenuTemplate::whereIn('id', $data['ids'])->get() as $t) {
            $food = $request->user()->foods()->firstOrCreate(
                ['nama' => $t->name],
                [
                    'harga'         => $data['price'][$t->id] ?? $t->avg_price,
                    'waktu_menit'   => $t->prep_time,
                    'jenis'         => 'berat',
                    'kategori'      => $t->category,
                    'tingkat_pedas' => $t->spicy_level,
                ]
            );

            if ($food->wasRecentlyCreated) {
                $added++;
            }
        }

        return redirect()->route('foods.index')
            ->with('success', "$added makanan ditambahkan. Harga bisa kamu ubah kapan saja.");
    }
}