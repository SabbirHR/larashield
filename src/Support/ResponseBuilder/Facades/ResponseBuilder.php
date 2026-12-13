<?php

namespace Larashield\Support\ResponseBuilder\Facades;

use Illuminate\Support\Facades\Facade;

class ResponseBuilder extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'responsebuilder';
    }
}
