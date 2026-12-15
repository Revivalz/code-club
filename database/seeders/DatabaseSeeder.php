<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/** Demo data: 600 members, 5 admins, 3 events with registrations. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hash once and reuse (hashing 600 times would take minutes).
        $memberHash = Hash::make('parole123');
        $adminHash  = Hash::make('admin123');

        $fn = ['Anna', 'Jānis', 'Līga', 'Mārtiņš', 'Elīna', 'Kristaps', 'Laura', 'Rihards', 'Dace', 'Artūrs'];
        $ln = ['Bērziņš', 'Kalniņš', 'Ozols', 'Liepa', 'Krūmiņš', 'Vītols', 'Eglīte', 'Sproģis', 'Zariņš', 'Rudzīte'];

        $members = [];
        for ($i = 0; $i < 600; $i++) {
            $members[] = [
                'first_name'    => $fn[$i % 10],
                'last_name'     => $ln[($i * 7 + 3) % 10],
                'email'         => 'biedrs' . ($i + 1) . '@codeclub.lv',
                'password_hash' => $memberHash,
            ];
        }
        foreach (array_chunk($members, 100) as $chunk) {
            DB::table('members')->insert($chunk);
        }

        $adminIds = [];
        foreach ([
            ['Ilze Roze', 'ilze', 'superadmin'],
            ['Pēteris Ābols', 'peteris', 'editor'],
            ['Sandra Vāvere', 'sandra', 'editor'],
            ['Gatis Lapiņš', 'gatis', 'viewer'],
            ['Inese Priede', 'inese', 'viewer'],
        ] as [$name, $user, $role]) {
            $adminIds[] = DB::table('admins')->insertGetId([
                'full_name' => $name, 'email' => $user . '@codeclub.lv',
                'password_hash' => $adminHash, 'role' => $role,
            ], 'admin_id');
        }

        $events = [
            ['Python iesācējiem', 'Rīga, Brīvības 10', '2027-01-18 18:00', 30, 24],
            ['Hakatons: Web 24h', 'Valmiera, Saules 21', '2027-02-06 10:00', 12, 12],
            ['SQL un PostgreSQL darbnīca', 'Tiešsaistē', '2027-02-20 17:30', 20, 5],
        ];
        foreach ($events as $i => [$title, $loc, $date, $max, $taken]) {
            $eventId = DB::table('events')->insertGetId([
                'title'      => $title,
                'location'   => $loc,
                'starts_at'  => Carbon::parse($date, 'Europe/Riga')->toIso8601String(),
                'max_seats'  => $max,
                'created_by' => $adminIds[1],
            ], 'event_id');

            for ($k = 0; $k < $taken; $k++) {
                DB::table('registrations')->insert([
                    'member_id' => ($k * 13 + $i * 5) % 600 + 1,
                    'event_id'  => $eventId,
                ]);
            }
        }
    }
}
