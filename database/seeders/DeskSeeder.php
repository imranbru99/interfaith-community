<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TableNight::query()->updateOrCreate(
            ['gathering_name' => 'Gathering 1'],
            [
                'gathering_name' => 'Gathering 1',
                'host_name' => 'Host 1',
                'meets_on' => '2026-12-02',
                'traditions' => 'Traditions present 1',
                'seats' => 3,
                'debate_off' => true,
                'question' => 'Notes for shared question on record 1.'
            ]
        );
        \App\Models\TableNight::query()->updateOrCreate(
            ['gathering_name' => 'Gathering 2'],
            [
                'gathering_name' => 'Gathering 2',
                'host_name' => 'Host 2',
                'meets_on' => '2026-12-03',
                'traditions' => 'Traditions present 2',
                'seats' => 7,
                'debate_off' => false,
                'question' => 'Notes for shared question on record 2.'
            ]
        );
        \App\Models\TableNight::query()->updateOrCreate(
            ['gathering_name' => 'Gathering 3'],
            [
                'gathering_name' => 'Gathering 3',
                'host_name' => 'Host 3',
                'meets_on' => '2026-12-04',
                'traditions' => 'Traditions present 3',
                'seats' => 11,
                'debate_off' => true,
                'question' => 'Notes for shared question on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Tableshare Community',
                'reach' => 'desk1@interfaith-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'guide',
                'place_name' => 'Tableshare Community',
                'reach' => 'desk2@interfaith-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'host',
                'place_name' => 'Tableshare Community',
                'reach' => 'desk3@interfaith-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
    }
}
