<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Project;
use App\Models\Issue;
use App\Models\Label;
use App\Models\Comment;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create users
        $alice = User::firstOrCreate(['email' => 'alice@example.com'], [
            'name' => 'Alice', 'password' => Hash::make('password')
        ]);

        $bob = User::firstOrCreate(['email' => 'bob@example.com'], [
            'name' => 'Bob', 'password' => Hash::make('password')
        ]);

        // Projects
        $p1 = Project::create(['name'=>'Website Redesign','description'=>'Frontend and backend revamp']);
        $p2 = Project::create(['name'=>'API v2','description'=>'New API platform']);

        // Labels
        $bug = Label::create(['name'=>'bug','color'=>'red']);
        $enh = Label::create(['name'=>'enhancement','color'=>'blue']);

        // Issues
        $i1 = Issue::create([
            'project_id' => $p1->id,
            'title' => 'Home page layout broken on mobile',
            'code' => 'wrd-1',
            'description' => 'Layout shifts on small screens',
            'priority' => 'high',
            'status' => 'open',
            'assignee_id' => $bob->id,
            'reporter_id' => $alice->id,
            'due_window' => ['start'=>'2025-01-10','end'=>'2025-01-20']
        ]);

        $i1->labels()->attach([$bug->id]);
        Comment::create(['issue_id'=>$i1->id,'user_id'=>$alice->id,'body'=>'Initial report']);

        $i2 = Issue::create([
            'project_id' => $p1->id,
            'title' => 'Add accessibility features',
            'code' => 'wrd-2',
            'description' => 'ARIA attributes and font sizes',
            'priority' => 'normal',
            'status' => 'open',
            'assignee_id' => $alice->id,
            'reporter_id' => $bob->id,
        ]);
        $i2->labels()->attach([$enh->id]);
        Comment::create(['issue_id'=>$i2->id,'user_id'=>$bob->id,'body'=>'Will plan in next sprint']);

        // Completed issue
        $i3 = Issue::create([
            'project_id' => $p2->id,
            'title' => 'Deprecation warnings in API',
            'code' => 'api-1',
            'description' => 'Fix deprecated dependencies',
            'priority' => 'normal',
            'status' => 'closed',
            'assignee_id' => $alice->id,
            'reporter_id' => $bob->id,
        ]);
        Comment::create(['issue_id'=>$i3->id,'user_id'=>$alice->id,'body'=>'Fixed and deployed']);
    }
}
