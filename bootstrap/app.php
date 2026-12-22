<?php

use App\Providers\BotServiceProvider;
use Laracord\Application;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        BotServiceProvider::class,
    ])
    ->create();
