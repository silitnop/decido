<?php

namespace App\Http\Controllers;

use App\Models\Decision;
use App\Models\Food;
use App\Services\MatchScoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class DecisionController extends Controller
{
    public function form(Request $request)
    {
        $foods = $request->user()->foods()
            ->get(['id', 'nama', 'harga', 'waktu_menit', 'tingkat_pedas']);

        // Keputusan dari Tanya AI tidak punya kondisi chip, jadi dilewati
        $last = Decision::where('user_id', $request->user()->id)
            ->where('mood', '!=', 'ai')->latest()->first();

        return view('decision.form', compact('foods', 'last'));
    }
    public function search(Request $request, MatchScoreService $service)
    {
        $c = $request->validate([
            'budget' => 'required|integer|min:0',
            'pedas'  => 'required|in:ya,tidak,bebas',
            'waktu'  => 'required|integer|min:0',
            'mood'   => 'required|in:lapar,biasa,ngemil',
        ]);

        $hasil = $service->run($request->user(), $c);

        if (empty($hasil['ranked'])) {
            return back()->withInput()->withErrors([
                'kondisi' => 'Belum ada makanan yang cocok dengan kondisi ini. Longgarkan budget, waktu, atau rasa pedas, atau tambah makanan di Pilihanku.',
            ]);
        }

        $decision = Decision::create($c + [
            'user_id' => $request->user()->id,
            'hasil'   => $hasil,
        ]);

        session(['last_decision' => $decision->id]);

        return $this->render($decision);
    }

    // Halaman hitung mundur
    // Halaman animasi: pilihan acak ditentukan di sini
    // Halaman animasi: pilihan ditentukan di sini (berbobot skor)
    public function random(Request $request, MatchScoreService $service)
    {
        if (! session('last_decision')) {
            return redirect()->route('decision.form')
                ->withErrors(['kondisi' => 'Isi kondisimu dulu, baru Decide For Me bisa memilihkan.']);
    }

        $decision = Decision::where('user_id', $request->user()->id)
            ->findOrFail(session('last_decision'));

        $ranked = $decision->hasil['ranked'];
        $pick   = $service->pick($ranked,5);
        session(['random_pick' => $pick['id']]);

        $foods = Food::whereIn('id', collect($ranked)->pluck('id'))->pluck('nama', 'id');

        $top = collect(array_slice($ranked, 0, 5))->map(fn ($r) => [
            'nama'  => $foods[$r['id']] ?? '',
            'score' => $r['score'],
        ])->values();

        return view('decision.random', [
            'next'          => route('decision.random.result'),
            'names'         => $foods->values()->all(),
            'pick'          => $foods[$pick['id']] ?? '',
            'decision'      => $decision,
            'top'           => $top,
            'excludedCount' => count($decision->hasil['excluded'] ?? []),
        ]);
    }

    // Pilih acak dari 3 rekomendasi teratas
    public function randomResult(Request $request)
    {
        $decision = Decision::where('user_id', $request->user()->id)
            ->findOrFail(session('last_decision'));

        $top    = array_slice($decision->hasil['ranked'], 0, 3);
        $pickId = session()->pull('random_pick');
        $pick   = collect($top)->firstWhere('id', $pickId) ?? Arr::random($top);

        $hasil = $decision->hasil;
        $hasil['picked'] = $pick['id'];
        $decision->update(['hasil' => $hasil, 'via_random' => true]);

        return $this->render($decision, $pick['id']);
    }

    // Tombol "Pilih Ini"
    public function choose(Decision $decision)
    {
        abort_if($decision->user_id !== auth()->id(), 403);

        $hasil = $decision->hasil;
        $id    = $hasil['picked'] ?? $hasil['ranked'][0]['id'];
        $score = collect($hasil['ranked'])->firstWhere('id', $id)['score'];
        $food  = Food::findOrFail($id);

        $decision->update([
        'food_id'     => $id,
        'match_score' => $score,
        'harga'       => $food->harga,
    ]);

    return redirect()->route('history.index')
        ->with('success', 'Selamat makan! Jangan lupa beri penilaian setelah mencoba ya.');
    }

    private function render(Decision $decision, ?int $bestId = null)
    {
        $ranked = collect($decision->hasil['ranked']);
        $foods  = Food::withAvg('ratings', 'rating')
            ->whereIn('id', $ranked->pluck('id'))->get()->keyBy('id');

        $items = $ranked->map(function ($r) use ($foods) {
            $f = $foods[$r['id']] ?? null;
            if (! $f) return null;
            $f->score   = $r['score'];
            $f->reasons = $r['reasons'];
            $f->note    = $r['note'];
            return $f;
        })->filter()->values();

        $best   = $bestId ? $items->firstWhere('id', $bestId) : $items->first();
        $others = $items->where('id', '!=', $best->id)->take(4);

        return view('decision.result', [
            'best'     => $best,
            'others'   => $others,
            'excluded' => $decision->hasil['excluded'],
            'decision' => $decision,
        ]);
    }
}