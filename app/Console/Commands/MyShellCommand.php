<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MyShellCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'directory:create {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new directory';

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
        $name = $this->argument('name');

        $command = "mkdir {$name}";
        $output = shell_exec($command);

        $this->info("Directory '{$name}' created successfully.");
        return 0;
    }

}
