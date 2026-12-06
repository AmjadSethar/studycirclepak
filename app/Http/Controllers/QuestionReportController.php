<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionReport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionReportController extends Controller
{
    /** AJAX: anyone (guest or member) can flag a live question. Repeat reports from the same person are merged. */
    public function store(Request $request, Question $question)
    {
        abort_unless($question->status === 'Approved', 404);

        $data = $request->validate([
            'reason' => ['required', Rule::in(array_keys(QuestionReport::REASONS))],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $reporter = $request->user()
            ? ['user_id' => $request->user()->id]
            : ['user_id' => null, 'ip_address' => $request->ip()];

        QuestionReport::updateOrCreate(
            ['question_id' => $question->id, 'status' => 'Open'] + $reporter,
            ['reason' => $data['reason'], 'details' => trim((string) ($data['details'] ?? '')) ?: null, 'ip_address' => $request->ip()],
        );

        return response()->json(['message' => 'Thanks — this question has been reported for review.'], 201);
    }
}
