<?php

namespace SwitchNetwork\MultiDbModels\Commands;

use Illuminate\Console\Command;

class MultiDbModelsCommand extends Command
{
    public $signature = 'multi-db-models';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
