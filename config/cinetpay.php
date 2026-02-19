<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CinetPay - Paiement Mobile Money (Togo : XOF, Flooz, T-Money)
    |--------------------------------------------------------------------------
    */

    'apikey' => env('CINETPAY_APIKEY', ''),
    'site_id' => env('CINETPAY_SITE_ID', ''),

    'currency' => env('CINETPAY_CURRENCY', 'XOF'), // Togo = XOF

    /** Canal : MOBILE_MONEY uniquement (Flooz, T-Money, etc.) */
    'channels' => 'MOBILE_MONEY',

    'api_checkout_url' => 'https://api-checkout.cinetpay.com/v2/payment',
    'api_verify_url' => 'https://api-checkout.cinetpay.com/v2/payment/check',

    /** notify_url et return_url sont construits depuis APP_URL dans le contrôleur */
];
