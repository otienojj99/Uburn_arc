<?php

return [
    'relying_party' => [
        'id'   => env('WEBAUTHN_RELYING_PARTY_ID', parse_url(config('app.url'), PHP_URL_HOST)),
        'name' => env('WEBAUTHN_RELYING_PARTY_NAME', config('app.name')),
        'origin' => env('WEBAUTHN_ORIGIN', config('app.url')),
    ],
    // ...
];
