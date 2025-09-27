protected $routeMiddleware = [
    // existing...
    'auth' => \App\Http\Middleware\Authenticate::class,
    'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

    // add this:
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
];
