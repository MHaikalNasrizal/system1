<?php

namespace App\Console\Commands;

use App\Services\SimpleFaceApiService;
use Illuminate\Console\Command;

class ManageFacePersonGroup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'face:person-group 
                            {action : The action to perform (create|train|status|list)}
                            {--group-id=users_group : The person group ID}
                            {--name=Application Users : The person group name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage Azure Face API person groups';

    private $faceApiService;

    public function __construct(SimpleFaceApiService $faceApiService)
    {
        parent::__construct();
        $this->faceApiService = $faceApiService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('This command is currently disabled. Please use the web interface for face management.');
        return 0;
    }
}