<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Stateful Domains — uniquement pour SPA web
    | Pour Flutter mobile, cette liste ne sert à rien (on utilise les tokens)
    |--------------------------------------------------------------------------
    */
    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', '')),

    'guard' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Expiration des tokens
    | null = jamais (déconseillé en prod)
    | 525600 = 1 an en minutes
    | 10080  = 7 jours
    | 1440   = 24h
    |--------------------------------------------------------------------------
    */
    'expiration' => env('SANCTUM_TOKEN_EXPIRATION', 10080), // 7 jours par défaut

    /*
    |--------------------------------------------------------------------------
    | Token prefix (optionnel, améliore la lisibilité des logs)
    |--------------------------------------------------------------------------
    */
    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies'      => Illuminate\Cookie\Middleware\EncryptCookies::class,
        'verify_csrf_token' => App\Http\Middleware\VerifyCsrfToken::class,
    ],

];
