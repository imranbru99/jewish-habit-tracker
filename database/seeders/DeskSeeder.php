<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MitzvahCheck::query()->updateOrCreate(
            ['practice_name' => 'Practice 1'],
            [
                'practice_name' => 'Practice 1',
                'checked_on' => '2026-12-02',
                'kept' => true,
                'streak' => 3,
                'missed' => true,
                'sphere' => 'tefilla',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\MitzvahCheck::query()->updateOrCreate(
            ['practice_name' => 'Practice 2'],
            [
                'practice_name' => 'Practice 2',
                'checked_on' => '2026-12-03',
                'kept' => false,
                'streak' => 7,
                'missed' => false,
                'sphere' => 'torah',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\MitzvahCheck::query()->updateOrCreate(
            ['practice_name' => 'Practice 3'],
            [
                'practice_name' => 'Practice 3',
                'checked_on' => '2026-12-04',
                'kept' => true,
                'streak' => 11,
                'missed' => true,
                'sphere' => 'hesed',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Mitzvahabit Shul',
                'reach' => 'desk1@jewish-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Mitzvahabit Shul',
                'reach' => 'desk2@jewish-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Mitzvahabit Shul',
                'reach' => 'desk3@jewish-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
