<?php

namespace App\Support;

use App\Models\Category;

/**
 * New question batches live in database/seeders/data/batches/*.csv (same format as the admin importer).
 *
 * The live site never runs seeders, so each batch gets a small migration that calls QuestionBatch::import().
 * On a fresh install the migration runs before the categories exist and does nothing; DatabaseSeeder then
 * imports every batch with QuestionBatch::importAll(). Questions that are already in the bank are skipped,
 * so running either step twice is harmless.
 */
class QuestionBatch
{
    public static function path(string $file = ''): string
    {
        return database_path('seeders/data/batches' . ($file !== '' ? '/' . $file : ''));
    }

    /** @return array{imported:int, duplicates:int, errors:array<int,string>, subjects_created:array<int,string>, total:int}|null null when skipped */
    public static function import(string $file): ?array
    {
        $path = self::path($file);
        $slug = self::categorySlug($path);
        if ($slug === null || ! Category::where('slug', $slug)->exists()) {
            return null;
        }

        return (new QuestionImporter())->import($path);
    }

    public static function importAll(): void
    {
        foreach (self::files() as $file) {
            self::import($file);
        }
    }

    /** @return array<int,string> batch file names, oldest first */
    public static function files(): array
    {
        $files = array_map('basename', glob(self::path('*.csv')) ?: []);
        natsort($files);

        return array_values($files);
    }

    /** The category slug of the first data row (every batch holds one category). */
    private static function categorySlug(string $path): ?string
    {
        $handle = @fopen($path, 'r');
        if (! $handle) {
            return null;
        }
        try {
            $header = array_map(fn ($h) => strtolower(trim((string) $h, "\xEF\xBB\xBF \t")), fgetcsv($handle) ?: []);
            $row = fgetcsv($handle) ?: [];
            $i = array_search('category', $header, true);

            return $i === false || ! isset($row[$i]) ? null : trim($row[$i]);
        } finally {
            fclose($handle);
        }
    }
}
