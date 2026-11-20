<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JuniorScienceProgramsSeeder extends Seeder
{
    /**
     * Run all InternProven Junior Science Curriculum Seeders.
     * Idempotent and safe for live production execution.
     */
    public function run(): void
    {
        $this->command->info('Seeding InternProven Junior Science Programs...');

        $this->call([
            JuniorEnvironmentalScienceCurriculumSeeder::class,
            JuniorMathematicsDataAnalyticsCurriculumSeeder::class,
            JuniorBiologyLifeScienceCurriculumSeeder::class,
        ]);

        $this->command->info('InternProven Junior Science Programs & 30 Tasks Seeded Successfully!');
    }
}
