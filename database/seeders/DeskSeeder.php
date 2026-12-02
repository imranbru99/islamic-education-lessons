<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MadrasaLesson::query()->updateOrCreate(
            ['class_name' => 'Class 1'],
            [
                'class_name' => 'Class 1',
                'book_name' => 'Book 1',
                'teacher_name' => 'Teacher 1',
                'taught_on' => '2026-12-02',
                'homework_ayah' => 'Homework ayah 1',
                'ready' => true,
                'plan' => 'Notes for plan on record 1.'
            ]
        );
        \App\Models\MadrasaLesson::query()->updateOrCreate(
            ['class_name' => 'Class 2'],
            [
                'class_name' => 'Class 2',
                'book_name' => 'Book 2',
                'teacher_name' => 'Teacher 2',
                'taught_on' => '2026-12-03',
                'homework_ayah' => 'Homework ayah 2',
                'ready' => false,
                'plan' => 'Notes for plan on record 2.'
            ]
        );
        \App\Models\MadrasaLesson::query()->updateOrCreate(
            ['class_name' => 'Class 3'],
            [
                'class_name' => 'Class 3',
                'book_name' => 'Book 3',
                'teacher_name' => 'Teacher 3',
                'taught_on' => '2026-12-04',
                'homework_ayah' => 'Homework ayah 3',
                'ready' => true,
                'plan' => 'Notes for plan on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Madrasahour Masjid',
                'reach' => 'desk1@islamic-education-lessons.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Madrasahour Masjid',
                'reach' => 'desk2@islamic-education-lessons.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Madrasahour Masjid',
                'reach' => 'desk3@islamic-education-lessons.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
