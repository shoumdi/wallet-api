<?php

use App\Providers\AuthServiceProvider;
use JwtAuth\JwtGuardServiceProvider;

return [
    App\Providers\AppServiceProvider::class,
    JwtGuardServiceProvider::class,
];
