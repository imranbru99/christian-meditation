<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\QuietSit::query()->updateOrCreate(
            ['sit_name' => 'Sit 1'],
            [
                'sit_name' => 'Sit 1',
                'sat_on' => '2026-12-02',
                'verse_line' => 'Repeated verse 1',
                'minutes' => 3,
                'alone' => true,
                'method' => 'jesus prayer',
                'afterword' => 'Notes for afterword on record 1.'
            ]
        );
        \App\Models\QuietSit::query()->updateOrCreate(
            ['sit_name' => 'Sit 2'],
            [
                'sit_name' => 'Sit 2',
                'sat_on' => '2026-12-03',
                'verse_line' => 'Repeated verse 2',
                'minutes' => 7,
                'alone' => false,
                'method' => 'lectio',
                'afterword' => 'Notes for afterword on record 2.'
            ]
        );
        \App\Models\QuietSit::query()->updateOrCreate(
            ['sit_name' => 'Sit 3'],
            [
                'sit_name' => 'Sit 3',
                'sat_on' => '2026-12-04',
                'verse_line' => 'Repeated verse 3',
                'minutes' => 11,
                'alone' => true,
                'method' => 'silence',
                'afterword' => 'Notes for afterword on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Quietnave Ministry',
                'reach' => 'desk1@christian-meditation.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Quietnave Ministry',
                'reach' => 'desk2@christian-meditation.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Quietnave Ministry',
                'reach' => 'desk3@christian-meditation.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
