<?php

namespace Modules\QrVerification\Console\Commands;

use Illuminate\Console\Command;

class QrVerificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:QrVerificationCommand';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'QrVerification Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        return Command::SUCCESS;
    }
}
