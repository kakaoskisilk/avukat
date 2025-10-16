<?php
return [
    'name' => 'Emsal Karar Platformu',
    'base_url' => '', // empty to work regardless of directory
    'timezone' => 'Europe/Istanbul',
    'currency' => 'TRY',
    'email_from' => 'destek@emsalplatform.com',
    'support_phone' => '+90 212 000 00 00',
    'paytr' => [
        'merchant_id' => getenv('PAYTR_MERCHANT_ID') ?: 'PAYTR_MERCHANT_ID',
        'merchant_key' => getenv('PAYTR_MERCHANT_KEY') ?: 'PAYTR_MERCHANT_KEY',
        'merchant_salt' => getenv('PAYTR_MERCHANT_SALT') ?: 'PAYTR_MERCHANT_SALT',
        'callback_url' => '/payment_callback.php',
    ],
];
