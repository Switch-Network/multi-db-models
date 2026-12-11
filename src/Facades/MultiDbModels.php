<?php

namespace SwitchNetwork\MultiDbModels\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \SwitchNetwork\MultiDbModels\MultiDbModels
 */
class MultiDbModels extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \SwitchNetwork\MultiDbModels\MultiDbModels::class;
    }
}
