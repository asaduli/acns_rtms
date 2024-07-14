<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel {

    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        \Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
        \App\Http\Middleware\TrustProxies::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
        'api' => [
            //'throttle:60,1',
            'bindings',
        ],
        'HqArtdocAllUser' => [
            //'throttle:60,1',
            \App\Http\Middleware\HqArtdocAllUser::class, //group id = 1 2 3
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth' => \Illuminate\Auth\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        //add security middleware
        'ahqpaobserver' => \App\Http\Middleware\ahqPaObserver::class, //group id = 1
        'hqartdocobserver' => \App\Http\Middleware\hqArtdocObserver::class, //group id = 2
        'superadmin' => \App\Http\Middleware\superAdmin::class, //group id = 3
        'trgcelloic' => \App\Http\Middleware\trgCellOic::class, //group id = 4
        'centeradmin' => \App\Http\Middleware\centerAdmin::class, //group id = 5
        'centerci' => \App\Http\Middleware\centerCi::class, //group id = 6
        'centeroic' => \App\Http\Middleware\centerOic::class, //group id = 7
        'centerplcmdr' => \App\Http\Middleware\centerPlCmdr::class, //group id = 8
        'coyclerk' => \App\Http\Middleware\coyClerk::class, //group id = 9
        'trgncoclerk' => \App\Http\Middleware\trgNcoClerk::class, //group id = 10
        'cellclerk' => \App\Http\Middleware\cellClerk::class, //group id = 11
        'comdt' => \App\Http\Middleware\comdt::class, //group id = 1
        'dyComdt' => \App\Http\Middleware\dyComdt::class, //group id = 12
        'recordObserver' => \App\Http\Middleware\recordObserver::class, //group id = 13
        'allusersreport' => \App\Http\Middleware\allUsersReport::class, //group id = 1,2,3,5
        'documentuser' => \App\Http\Middleware\documentUser::class, //group id = 3,4,5,6,7,8
        'canAny'=>\App\Http\Middleware\AuthorizeCanAny::class,
    ];

}
