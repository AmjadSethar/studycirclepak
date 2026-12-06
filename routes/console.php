<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('questions:import {file : Path to a CSV file} {--status=Approved : Status for rows without one} {--source=StudyCirclePak Team : Source for rows without one} {--dry-run : Validate only, save nothing}', function (string $file) {
    if (! is_file($file)) {
        $this->error("File not found: {$file}");

        return 1;
    }
    $report = (new \App\Support\QuestionImporter(
        defaultStatus: $this->option('status'),
        defaultSource: $this->option('source'),
        dryRun: (bool) $this->option('dry-run'),
    ))->import($file);

    foreach ($report['errors'] as $line => $message) {
        $this->warn(($line ? "Line {$line}: " : '') . $message);
    }
    if ($report['subjects_created']) {
        $this->line('New subjects: ' . implode(', ', array_unique($report['subjects_created'])));
    }
    $this->info(sprintf('%s: %d · duplicates skipped: %d · errors: %d · rows read: %d',
        $this->option('dry-run') ? 'Ready to import' : 'Imported',
        $report['imported'], $report['duplicates'], count($report['errors']), $report['total']));

    return 0;
})->purpose('Bulk-import MCQs from a CSV file');
