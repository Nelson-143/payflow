<?php

return [
    'trial_days' => (int) env('PAYFLOW_TRIAL_DAYS', 7),
    'grace_days' => (int) env('PAYFLOW_GRACE_DAYS', 5),
    'currency' => env('PAYFLOW_CURRENCY', 'TZS'),
    'payment' => [
        'provider' => env('PAYFLOW_PAYMENT_PROVIDER', 'YAS'),
        'number' => env('PAYFLOW_PAYMENT_NUMBER', '45880346'),
        'beneficiary' => env('PAYFLOW_PAYMENT_BENEFICIARY', 'Romansofts'),
    ],
];
