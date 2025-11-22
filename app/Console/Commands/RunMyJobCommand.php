<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\MyJob;

class RunMyJobCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'job:run';

    /**
     * The console command description.
     *
     * @var string
     */
     protected $description = 'Run MyJob';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        MyJob::dispatch();
        $this->info('MyJob has been dispatched to the queue.');  
        return 0;
    }
}
