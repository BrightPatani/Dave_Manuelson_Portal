<?php

namespace Database\Seeders;

use App\Enums\Section;
use App\Models\SectionSetting;
use Illuminate\Database\Seeder;

class SectionSettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Section::cases() as $section) {
            SectionSetting::firstOrCreate(
                ['section' => $section->value],
                ['ca_max' => 40, 'exam_max' => 60]
            );
        }
    }
}