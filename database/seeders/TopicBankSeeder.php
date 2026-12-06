<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Subject;
use App\Support\QuestionImporter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Base for subject-bank seeders: each child defines CATEGORIES = [slug => [name, icon, color, description, topics]].
 * A category is created (with its topics) only once data/{slug}-topics-mcqs.csv exists, then the CSV is imported.
 * Safe to run again: existing questions are skipped as duplicates.
 */
abstract class TopicBankSeeder extends Seeder
{
    public const CATEGORIES = [];

    /** Every subject-bank seeder, for tests and tooling. */
    public const SEEDERS = [SciencesUrduSeeder::class, SocialSciencesSeeder::class, ManagementSeeder::class, SpecialistSubjectsSeeder::class, EngineeringSeeder::class];

    public function run(): void
    {
        foreach (static::CATEGORIES as $slug => $c) {
            $file = database_path("seeders/data/{$slug}-topics-mcqs.csv");
            if (! is_file($file)) {
                continue; // don't show an empty category on the site
            }
            $category = Category::firstOrCreate(['slug' => $slug], [
                'name' => $c['name'], 'description' => $c['description'], 'icon' => $c['icon'], 'color' => $c['color'],
            ]);
            foreach ($c['topics'] as $topic) {
                Subject::firstOrCreate(['category_id' => $category->id, 'name' => $topic], ['slug' => Str::slug($topic)]);
            }

            $report = (new QuestionImporter())->import($file);
            $this->command?->info("{$slug}: imported {$report['imported']}, duplicates skipped {$report['duplicates']}, errors " . count($report['errors']));
        }
    }

    /** All categories from every subject-bank seeder: slug => config. */
    public static function allCategories(): array
    {
        $all = [];
        foreach (self::SEEDERS as $seeder) {
            $all += $seeder::CATEGORIES;
        }

        return $all;
    }
}
