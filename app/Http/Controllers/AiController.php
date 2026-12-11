<?php

namespace App\Http\Controllers;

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
}