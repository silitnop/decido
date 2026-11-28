<?php

namespace App\Services;

use App\Models\User;

class MatchScoreService
{
    /** $c = ['budget' => int, 'pedas' => ya|tidak|bebas, 'waktu' => int, 'mood' => lapar|biasa|ngemil] (0 = bebas) */
    public function run(User $user, array $c): array
    {
        $foods  = $user->foods()->withAvg('ratings', 'rating')->get();
        $favIds = $user->favoriteFoods()->pluck('foods.id')->all();

        $ranked = [];
        $excluded = [];

        foreach ($foods as $f) {
            // ---- Tahap 1: filter (hard constraint) ----
            if ($c['budget'] > 0 && $f->harga > $c['budget']) {
                $excluded[] = "{$f->nama}: {$this->rp($f->harga)}, melebihi budget {$this->rp($c['budget'])}";
                continue;
            }
            if ($c['waktu'] > 0 && $f->waktu_menit > $c['waktu']) {
                $excluded[] = "{$f->nama}: butuh {$f->waktu_menit} menit, melebihi {$c['waktu']} menit";
                continue;
            }
            if ($c['pedas'] === 'ya' && $f->tingkat_pedas == 0) {
                $excluded[] = "{$f->nama}: tidak pedas, kamu sedang ingin yang pedas";
                continue;
            }
            if ($c['pedas'] === 'tidak' && $f->tingkat_pedas > 0) {
                $excluded[] = "{$f->nama}: pedas, kamu sedang ingin yang tidak pedas";
                continue;
            }

            // ---- Tahap 2: scoring (maks 100) ----
            $score = 0;
            $reasons = [];
            $note = null;

            // Harga (30)
            if ($c['budget'] > 0) {
                if ($f->harga / $c['budget'] <= 0.8) {
                    $score += 30;
                    $reasons[] = "Harga {$this->rp($f->harga)} masuk budget";
                } else {
                    $score += 20;
                    $reasons[] = "Harga {$this->rp($f->harga)} masih masuk budget";
                    $note = 'pas di batas budget';
                }
            } else {
                $score += 25;
            }

            // Waktu (20)
            if ($c['waktu'] > 0) {
                $score += $f->waktu_menit <= $c['waktu'] * 0.7 ? 20 : 12;
            } else {
                $score += 15;
            }
            $reasons[] = "Siap dalam {$f->waktu_menit} menit";

            // Pedas (5)
            if ($c['pedas'] === 'ya') {
                $score += 5;
                $reasons[] = 'Pedas, sesuai preferensimu';
            } elseif ($c['pedas'] === 'tidak') {
                $score += 5;
                $reasons[] = 'Tidak pedas, sesuai preferensimu';
            } else {
                $score += 3;
            }

            // Mood (20)
            $cocok = match ($c['mood']) {
                'lapar'  => $f->jenis === 'berat',
                'ngemil' => in_array($f->jenis, ['ringan', 'camilan']),
                default  => true,
            };
            if ($c['mood'] === 'biasa') {
                $score += 15;
            } elseif ($cocok) {
                $score += 20;
                $reasons[] = "Cocok untuk mood {$c['mood']}";
            } else {
                $score += 5;
            }

            // Rating dari riwayat (20) - bagian "belajar preferensi"
            $avg = $f->ratings_avg_rating;
            if ($avg) {
                $score += (int) round($avg / 5 * 20);
                if ($avg >= 4) $reasons[] = 'Kamu pernah memberi rating tinggi';
            } else {
                $score += 12;
            }

            // Favorit (5)
            if (in_array($f->id, $favIds)) {
                $score += 5;
                $reasons[] = 'Ada di daftar favoritmu';
            }

            $ranked[] = [
                'id'      => $f->id,
                'score'   => min($score, 100),
                'reasons' => $reasons,
                'note'    => $note ?? ($avg >= 4 ? 'Rating tinggi dari kamu' : 'Cocok dengan kondisimu'),
            ];
        }

        usort($ranked, fn ($a, $b) => $b['score'] <=> $a['score']);

        return ['ranked' => $ranked, 'excluded' => $excluded];
    }

    private function rp(int $n): string
    {
        return 'Rp' . number_format($n, 0, ',', '.');
    }
}