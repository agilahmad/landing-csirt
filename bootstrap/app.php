<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Http\Middleware\ForceHttps;
use App\Http\Middleware\SecurityHeader;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\ThrottleRequests;
// use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        
        $middleware->web(append: [SecurityHeader::class]);

        $middleware->alias([
            'throttle.login' => ThrottleRequests::class, 
             'api.key' => ApiKeyMiddleware::class,
            'admin' => AdminMiddleware::class]);

        $middleware->web(append: [ForceHttps::class]);


    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
