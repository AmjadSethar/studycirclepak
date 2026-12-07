<?php

namespace Tests\Feature;

use App\Support\QuestionBatch;
use App\Support\QuestionImporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class QuestionBatchTest extends TestCase
{
    use DatabaseTransactions;

    public function test_every_batch_is_valid_and_imported(): void
    {
        $files = QuestionBatch::files();
        $this->assertNotEmpty($files);

        foreach ($files as $file) {
            $report = (new QuestionImporter(dryRun: true))->import(QuestionBatch::path($file));
            $this->assertSame([], $report['errors'], $file);
            $this->assertGreaterThan(0, $report['total'], $file);
            $this->assertSame($report['total'], $report['duplicates'], "$file is not imported yet. Run: php artisan migrate");
        }
    }

    public function test_every_batch_has_a_migration(): void
    {
        $migrations = implode("\n", array_map('file_get_contents', glob(database_path('migrations/*.php'))));
        foreach (QuestionBatch::files() as $file) {
            $this->assertStringContainsString("QuestionBatch::import('$file')", $migrations, "$file needs a migration so it reaches the live site");
        }
    }

    public function test_general_knowledge_batch_1_is_original_and_tagged(): void
    {
        $handle = fopen(QuestionBatch::path('general-knowledge-batch-1.csv'), 'r');
        $header = fgetcsv($handle);
        $rows = [];
        while (($r = fgetcsv($handle)) !== false) {
            $rows[] = array_combine($header, $r);
        }
        fclose($handle);

        $this->assertCount(383, $rows);
        foreach ($rows as $r) {
            $this->assertSame('general-knowledge', $r['category']);
            $this->assertSame('StudyCirclePak Team', $r['source']);
            $this->assertStringContainsString('batch-2026-12-gk1', $r['tags']);
            $this->assertCount(4, array_unique([$r['option_a'], $r['option_b'], $r['option_c'], $r['option_d']]), $r['question']);
        }
    }
}
