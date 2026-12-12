<?php

namespace App\Services;

use App\Models\Decision;
use App\Models\Rating;
use App\Models\User;

class MatchScoreService
{
    // Bobot komponen (total 100)
    private const W = ['harga' => 25, 'waktu' => 15, 'mood' => 20, 'pedas' => 10, 'riwayat' => 30];

    private const MOOD = [
        'lapar'  => ['berat' => 1.0, 'ringan' => 0.5, 'camilan' => 0.2],
        'biasa'  => ['berat' => 0.8, 'ringan' => 0.9, 'camilan' => 0.5],
        'ngemil' => ['berat' => 0.2, 'ringan' => 0.7, 'camilan' => 1.0],
    ];

    private const PEDAS = ['Tidak pedas', 'Sedikit pedas', 'Pedas', 'Sangat pedas'];

    /** $c = ['budget' => int, 'pedas' => ya|tidak|bebas, 'waktu' => int, 'mood' => lapar|biasa|ngemil] (0 = bebas) */
    public function run(User $user, array $c): array
    {
        $foods = $user->foods()->get();
        if ($foods->isEmpty()) {
            return ['ranked' => [], 'excluded' => []];
        }

        $budget = (int) ($c['budget'] ?? 0);
        $waktu  = (int) ($c['waktu'] ?? 0);
        $pedas  = $c['pedas'] ?? 'bebas';
        $mood   = $c['mood'] ?? 'biasa';

        $ratings   = Rating::where('user_id', $user->id)->orderByDesc('created_at')->get()->groupBy('food_id');
        $lastEaten = Decision::where('user_id', $user->id)->whereNotNull('food_id')
            ->latest()->get()->groupBy('food_id')->map(fn ($g) => $g->first()->created_at);
        $favIds    = $user->favoriteFoods()->pluck('foods.id')->all();

        $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');

        $ranked = [];
        $excluded = [];

        foreach ($foods as $f) {
            $tp = min(3, max(0, (int) $f->tingkat_pedas));

            // ---- Tahap 1: penyaringan (batas keras) ----
            if ($budget > 0 && $f->harga > $budget) {
                $excluded[] = "{$f->nama}: {$rp($f->harga)}, melebihi budget {$rp($budget)}";
                continue;
            }
            if ($waktu > 0 && $f->waktu_menit > $waktu) {
                $excluded[] = "{$f->nama}: butuh {$f->waktu_menit} menit, melebihi {$waktu} menit";
                continue;
            }
            if ($pedas === 'ya' && $tp === 0) {
                $excluded[] = "{$f->nama}: tidak pedas, kamu sedang ingin yang pedas";
                continue;
            }
            if ($pedas === 'tidak' && $tp > 0) {
                $excluded[] = "{$f->nama}: " . strtolower(self::PEDAS[$tp]) . ', kamu sedang ingin yang tidak pedas';
                continue;
            }

            // ---- Tahap 2: penilaian (maks 100) ----
            $rs = $ratings->get($f->id, collect());
            $reasons = [];
            $caution = null;
            $adj = 0;

            // Harga (25)
            $h = $budget > 0 ? 1 - 0.4 * min(1, $f->harga / $budget) : 0.75;
            if ($rs->count() >= 2 && $rs->where('harga_sepadan', false)->count() / $rs->count() >= 0.5) {
                $h *= 0.7;
                $caution = 'Kamu pernah merasa harganya kurang sepadan';
            }
            $reasons[] = $budget > 0 ? "Harga {$rp($f->harga)} masuk budget" : "Harga {$rp($f->harga)}";

            // Waktu (15)
            $w = $waktu > 0 ? 1 - 0.3 * min(1, $f->waktu_menit / $waktu) : 0.75;
            if ($waktu > 0 || $f->waktu_menit <= 15) {
                $reasons[] = "Siap dalam {$f->waktu_menit} menit";
            }

            // Pedas (10)
            $p = match ($pedas) {
                'ya'    => [0, 0.6, 0.85, 1.0][$tp],
                'tidak' => 1.0,
                default => 0.75,
            };
            if ($pedas === 'ya') {
                $reasons[] = 'Pedas, sesuai preferensimu';
            } elseif ($pedas === 'tidak') {
                $reasons[] = 'Tidak pedas, sesuai preferensimu';
            }

            // Mood (20)
            $m = self::MOOD[$mood][$f->jenis] ?? 0.5;
            if ($m >= 0.9) {
                $reasons[] = match ($mood) {
                    'lapar'  => 'Mengenyangkan, cocok saat lapar',
                    'ngemil' => 'Cocok untuk ngemil',
                    default  => 'Porsinya pas untuk makan biasa',
                };
            }

            // Riwayat penilaian (30): rating meluruh 30 hari, dihaluskan, digeser "mau pilih lagi"
            if ($rs->isEmpty()) {
                $r = 0.6; // netral untuk yang belum dinilai
            } else {
                $sum = 0;
                $sumW = 0;
                foreach ($rs as $x) {
                    $wt = 0.5 ** (abs($x->created_at->diffInDays(now())) / 30);
                    $sum += $wt * $x->rating;
                    $sumW += $wt;
                }
                $avg  = ($sum + 2 * 3.4) / ($sumW + 2);   // nilai awal 3,4 dengan bobot 2
                $norm = ($avg - 1) / 4;

                $again = $rs->take(3)
                    ->map(fn ($x) => ['ya' => 1, 'mungkin' => 0, 'tidak' => -1][$x->pilih_lagi] ?? 0)
                    ->avg();
                $r = max(0, min(1, $norm + 0.2 * $again));

                $raw = round($rs->avg('rating'), 1);
                if ($raw >= 4) {
                    $reasons[] = 'Rating rata-ratamu ' . number_format($raw, 1, ',', '.') . ' dari 5';
                }
                if ($rs->first()->pilih_lagi === 'ya') {
                    $reasons[] = 'Kamu bilang mau pilih ini lagi';
                }
                $lastTwo = $rs->take(2);
                if ($lastTwo->count() === 2 && $lastTwo->every(fn ($x) => $x->pilih_lagi === 'tidak')) {
                    $adj -= 10;
                    $caution = 'Kamu bilang tidak mau pilih ini lagi';
                }
            }

            // Favorit (+8)
            if (in_array($f->id, $favIds)) {
                $adj += 8;
                $reasons[] = 'Ada di daftar favoritmu';
            }

            // Variasi
            $last = $lastEaten->get($f->id);
            if ($last) {
                $hours = (int) abs($last->diffInHours(now()));
                if ($hours < 24) {
                    $adj -= 10;
                    $caution = 'Baru kamu pilih kurang dari sehari lalu';
                } elseif ($hours < 72) {
                    $adj -= 5;
                    $caution ??= 'Baru kamu pilih beberapa hari lalu';
                } elseif ($hours >= 24 * 7) {
                    $adj += 4;
                    $reasons[] = 'Sudah ' . intdiv($hours, 24) . ' hari tidak kamu makan';
                }
            } else {
                $adj += 3;
                $reasons[] = 'Belum pernah kamu pilih, saatnya mencoba';
            }

            $score = self::W['harga'] * $h + self::W['waktu'] * $w + self::W['mood'] * $m
                   + self::W['pedas'] * $p + self::W['riwayat'] * $r + $adj;
            $score = (int) max(1, min(99, round($score)));

            $reasons = array_slice($reasons, 0, 4);

            $ranked[] = [
                'id'      => $f->id,
                'score'   => $score,
                'reasons' => $reasons,
                'note'    => $caution ?? implode(' · ', array_slice($reasons, 0, 2)),
            ];
        }

        usort($ranked, fn ($a, $b) => $b['score'] <=> $a['score']);

        return ['ranked' => $ranked, 'excluded' => $excluded];
    }

    /** Pilih satu dari kandidat teratas. Peluang sebanding dengan kuadrat skor. */
    public function pick(array $ranked, int $top = 3): array
    {
        $pool = array_slice($ranked, 0, $top);
        $weights = array_map(fn ($r) => max(1, $r['score']) ** 2, $pool);
        $roll = mt_rand() / mt_getrandmax() * array_sum($weights);

        foreach ($pool as $i => $r) {
            $roll -= $weights[$i];
            if ($roll <= 0) {
                return $r;
            }
        }

        return $pool[array_key_last($pool)];
    }
}