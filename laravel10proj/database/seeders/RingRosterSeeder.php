<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gym;
use App\Models\Boxer;
use App\Models\Bout;

class RingRosterSeeder extends Seeder
{
    public function run(): void
    {
        $gym1 = Gym::firstOrCreate(
            ['name' => 'North Corner Boxing'],
            ['city' => 'Birkirkara', 'description' => 'Local boxing gym']
        );

        $gym2 = Gym::firstOrCreate(
            ['name' => 'Elite Boxing Academy'],
            ['city' => 'Mosta', 'description' => 'Competitive boxing academy']
        );

        $boxer1 = Boxer::firstOrCreate(
            ['name' => 'Alex Stone', 'gym_id' => $gym1->id],
            [
                'nickname' => 'The Hammer',
                'weight_class' => 'Welterweight',
                'stance' => 'Orthodox'
            ]
        );

        $boxer2 = Boxer::firstOrCreate(
            ['name' => 'Daniel Cruz', 'gym_id' => $gym1->id],
            [
                'nickname' => 'The Warrior',
                'weight_class' => 'Middleweight',
                'stance' => 'Southpaw'
            ]
        );

        $boxer3 = Boxer::firstOrCreate(
            ['name' => 'Ryan Cole', 'gym_id' => $gym2->id],
            [
                'nickname' => 'Lightning',
                'weight_class' => 'Lightweight',
                'stance' => 'Orthodox'
            ]
        );

        $bouts = [
            [$boxer1->id, 'Jordan Vale', '2026-11-12', 'Win', 6],
            [$boxer1->id, 'Leo Smith', '2026-10-15', 'Win', 4],
            [$boxer1->id, 'Jake Wilson', '2026-09-20', 'Loss', 6],
            [$boxer2->id, 'Tom White', '2026-11-20', 'Draw', 6],
            [$boxer3->id, 'Adam Brown', '2026-12-10', 'Win', 4],
        ];

        foreach ($bouts as $bout) {
            Bout::firstOrCreate(
                [
                    'boxer_id' => $bout[0],
                    'opponent' => $bout[1],
                    'bout_date' => $bout[2]
                ],
                [
                    'result' => $bout[3],
                    'rounds' => $bout[4],
                    'venue' => 'Malta'
                ]
            );
        }
    }
}