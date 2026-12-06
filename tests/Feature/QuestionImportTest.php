<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class QuestionImportTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(): User
    {
        return User::where('role', 'Admin')->firstOrFail();
    }

    private function csv(string $body): UploadedFile
    {
        $header = "question,option_a,option_b,option_c,option_d,correct_answer,explanation,category,subject,difficulty,tags\n";

        return UploadedFile::fake()->createWithContent('mcqs.csv', "\u{FEFF}" . $header . $body);
    }

    public function test_import_page_and_template_load(): void
    {
        $this->actingAs($this->admin())->get('/admin/questions/import')->assertOk()->assertSee('Import MCQs');
        $this->actingAs($this->admin())->get('/admin/questions/import/template')->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_imports_valid_rows_and_reports_bad_ones(): void
    {
        $before = Question::count();
        $file = $this->csv(
            "\"Test Q one, with comma?\",A1,B1,C1,D1,b,Because.,general-knowledge,World Geography,Easy,x|y\n" .
            "Test Q two?,A2,B2,C2,D2,4,Because.,English,Brand New Subject,Hard,\n" .
            "Test Q bad answer?,A3,B3,C3,D3,E,Because.,english,Grammar,,\n" .
            "Test Q bad category?,A4,B4,C4,D4,A,Because.,nope,Grammar,,\n" .
            "\"Test Q one, with comma?\",A1,B1,C1,D1,B,Because.,general-knowledge,World Geography,Easy,\n"
        );

        $this->actingAs($this->admin())
            ->post('/admin/questions/import', ['file' => $file, 'status' => 'Pending', 'source' => 'Unit Test'])
            ->assertRedirect('/admin/questions/import')
            ->assertSessionHas('importReport', fn ($r) => $r['imported'] === 2 && $r['duplicates'] === 1
                && count($r['errors']) === 2 && $r['subjects_created'] === ['Brand New Subject']);

        $this->assertSame($before + 2, Question::count());
        $q = Question::where('text', 'Test Q one, with comma?')->firstOrFail();
        $this->assertSame('B', $q->correct_answer);
        $this->assertSame('Pending', $q->status);
        $this->assertSame('Unit Test', $q->source);
        $this->assertSame(['x', 'y'], $q->tags);
        $this->assertSame('D', Question::where('text', 'Test Q two?')->value('correct_answer'));
    }

    public function test_dry_run_saves_nothing(): void
    {
        $before = Question::count();
        $this->actingAs($this->admin())->post('/admin/questions/import', [
            'file' => $this->csv("Dry run Q?,A,B,C,D,A,Because.,english,Grammar,,\n"), 'status' => 'Approved', 'dry_run' => '1',
        ])->assertSessionHas('importReport', fn ($r) => $r['imported'] === 1 && $r['dry_run'] === true);

        $this->assertSame($before, Question::count());
    }

    public function test_missing_columns_are_reported(): void
    {
        $file = UploadedFile::fake()->createWithContent('bad.csv', "question,answer\nWhat?,A\n");
        $this->actingAs($this->admin())->post('/admin/questions/import', ['file' => $file, 'status' => 'Approved'])
            ->assertSessionHas('importReport', fn ($r) => $r['imported'] === 0 && str_contains($r['errors'][0], 'Missing required column'));
    }
}
