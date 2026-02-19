<?php

return [

    /*
    |--------------------------------------------------------------------------
    | PayGateGlobal / PayGate.Africa - Paiement Mobile Money (Togo : XOF)
    | https://paygateglobal.com | https://api.paygate.africa
    |--------------------------------------------------------------------------
    */

    'api_key' => env('PAYGATE_API_KEY', ''),
    'app_id' => env('PAYGATE_APP_ID', ''), // optionnel, sinon = api_key

    'currency' => env('PAYGATE_CURRENCY', 'XOF'),

    'base_url' => 'https://api.paygate.africa',

    /*
    |--------------------------------------------------------------------------
    | Webhook secret (optionnel)
    | Si PayGate envoie une signature (ex: X-PayGate-Signature), définir
    | PAYGATE_WEBHOOK_SECRET dans .env pour vérifier les notifications.
    |--------------------------------------------------------------------------
    */
    'webhook_secret' => env('PAYGATE_WEBHOOK_SECRET', ''),

];
