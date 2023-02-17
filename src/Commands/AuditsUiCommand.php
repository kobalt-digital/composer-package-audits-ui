<?php

namespace Kobalt\AuditsUi\Commands;

use Illuminate\Console\Command;

class AuditsUiCommand extends Command
{
    public $signature = 'audits-ui';

    public $description = 'My command';

    public function handle(): int
    {
        $this->comment('All done');

        return self::SUCCESS;
    }
}
