<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookmarkController extends Controller
{
    /** AJAX: toggles a bookmark. 401 for guests so the UI can prompt them to log in. */
    public function toggle(Request $request, Question $question)
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Log in to save questions for later.'], 401);
        }

        $where = ['user_id' => $user->id, 'question_id' => $question->id];
        $exists = DB::table('bookmarks')->where($where)->exists();
        // Removing always works; adding only for live questions (pending/rejected ones aren't public).
        if (! $exists && $question->status !== 'Approved') {
            return response()->json(['message' => 'This question is not available.'], 404);
        }
        if ($exists) {
            DB::table('bookmarks')->where($where)->delete();
        } else {
            DB::table('bookmarks')->insert($where + ['created_at' => now()]);
        }

        return response()->json(['bookmarked' => ! $exists]);
    }
}
