<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Issue;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function index()
    {
        // Example: only open urgent issues with comments count
        $issues = Issue::open()->urgent()->withCount('comments')->get();
        return response()->json($issues);
    }
}
