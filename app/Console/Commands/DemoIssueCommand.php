<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Issue;
use Illuminate\Support\Facades\DB;

class DemoIssueCommand extends Command
{
    protected $signature = 'demo:issue';
    protected $description = 'Demo create issue with transaction and show queries';

    public function handle()
    {
        $this->info('Running demo transaction...');

        try {
            DB::transaction(function () {
                $issue = Issue::create([
                    'project_id' => 1,
                    'title' => 'Demo from command',
                    'code' => 'demo-1',
                    'reporter_id' => 1,
                ]);
                $issue->comments()->create(['user_id'=>1,'body'=>'Created by demo command']);
            });
            $this->info('Transaction completed.');
        } catch (\Exception $e) {
            $this->error('Transaction failed: '.$e->getMessage());
        }
    }
}
