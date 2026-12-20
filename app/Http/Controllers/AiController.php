<?php

namespace App\Http\Controllers;

use App\Models\Decision;
use App\Models\Food;
use App\Services\AiFoodAdvisor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AiController extends Controller
{
    public function index()
    {
        return view('ai.index', ['result' => null]);
    }

    public function ask(Request $request, AiFoodAdvisor $advisor)
    {
        $data = $request->validate([
            'pesan'  => 'required|string|min:3|max:300',
            'budget' => 'nullable|integer|min:0|max:1000000',
            'waktu'  => 'nullable|integer|min:0|max:600',
        ]);

        // Batas harian per pengguna supaya token tidak cepat habis
        $key = 'ai-daily:'.$request->user()->id;
        if (RateLimiter::tooManyAttempts($key, 20)) {
            return back()->withInput()->withErrors([
                'pesan' => 'Batas 20 permintaan AI hari ini sudah tercapai. Coba lagi besok, atau pakai Match Score.',
            ]);
        }
        RateLimiter::hit($key, 86400);

        $result = $advisor->recommend(
            $request->user()->id,
            $data['pesan'],
            ! empty($data['budget']) ? (int) $data['budget'] : null,
            ! empty($data['waktu']) ? (int) $data['waktu'] : null,
        );

        return view('ai.index', compact('result'));
    }

    // Tombol "Pilih Ini" di hasil Tanya AI: simpan sebagai keputusan
    public function choose(Request $request, Food $food)
    {
        abort_if($food->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'pesan'  => 'nullable|string|max:300',
            'alasan' => 'nullable|string|max:500',
            'budget' => 'nullable|integer|min:0|max:1000000',
            'waktu'  => 'nullable|integer|min:0|max:600',
        ]);

        Decision::create([
            'user_id' => $request->user()->id,
            'food_id' => $food->id,
            'budget'  => (int) ($data['budget'] ?? 0),
            'pedas'   => 'bebas',
            'waktu'   => (int) ($data['waktu'] ?? 0),
            'mood'    => 'ai', // penanda keputusan dari Tanya AI
            'harga'   => $food->harga,
            'hasil'   => [
                'sumber' => 'ai',
                'pesan'  => $data['pesan'] ?? null,
                'alasan' => $data['alasan'] ?? null,
            ],
        ]);

        return redirect()->route('history.index')
            ->with('success', 'Selamat makan! Jangan lupa beri penilaian setelah mencoba ya.');
    }
}