<?php

namespace App\Console\Commands;

use App\Support\TemplateCopies;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class MarkTemplateCopies extends Command
{
    protected $signature = 'questions:mark-template-copies';

    protected $description = 'Recompute which calculation questions are template copies (noindex, left out of the sitemaps)';

    public function handle(): int
    {
        $n = TemplateCopies::refresh();
        // Drop the cached sitemaps so they are rebuilt without the flagged questions.
        Cache::forget('sitemap:index');
        for ($i = 1; $i <= 50; $i++) {
            Cache::forget("sitemap:questions-$i");
        }
        $this->info("$n questions flagged as template copies.");

        return self::SUCCESS;
    }
}
