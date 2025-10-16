<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Issue;
use Illuminate\Support\Facades\DB;

Route::get('/issues/sample-report', function () {
    // Example: withCount usage
    $issues = Issue::withCount('comments')->get();
    return response()->json($issues);
});

Route::post('/issues/create-transaction', function (Request $request) {
    // Example transaction: create issue, attach labels, add comment
    $data = $request->validate([
        'project_id' => 'required|integer',
        'title' => 'required|string',
        'code' => 'required|string',
        'description' => 'nullable|string',
        'reporter_id' => 'required|integer',
        'labels' => 'array',
        'labels.*' => 'integer',
    ]);

    try {
        DB::transaction(function () use ($data) {
            $issue = Issue::create([
                'project_id'=>$data['project_id'],
                'title'=>$data['title'],
                'code'=>$data['code'],
                'description'=>$data['description'] ?? null,
                'reporter_id'=>$data['reporter_id'],
            ]);

            if (!empty($data['labels'])) {
                $issue->labels()->attach($data['labels']);
            }

            $issue->comments()->create(['user_id'=>$data['reporter_id'],'body'=>'Issue created via transaction']);
        });

        return response()->json(['status'=>'ok']);
    } catch (\Exception $e) {
        return response()->json(['error'=>$e->getMessage()],500);
    }
});

Route::get('/issues/urgent-open', [App\Http\Controllers\Api\IssueController::class, 'index']);
