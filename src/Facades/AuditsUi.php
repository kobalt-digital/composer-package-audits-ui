<?php

namespace Kobalt\AuditsUi\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Kobalt\AuditsUi\AuditsUi
 */
class AuditsUi extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \Kobalt\AuditsUi\AuditsUi::class;
    }
}
