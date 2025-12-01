<?php

require_once __DIR__ . '/../includes/config.php';

config_set([
    'app' => [
        'name' => 'Fanimation Smart Living',
        'env' => 'local',
        'debug' => true,
        'url' => 'http://localhost:8000',
        'allow_review_without_purchase' => false
    ],
    'database' => [
        'driver' => 'mysql',
        'host' => '127.0.0.1',
        'port' => 3306,
        'database' => 'fanimation_db',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
        'fallback_to_sample' => true
    ],
    'oauth' => [
        'google' => [
            'client_id' => '',
            'client_secret' => '',
            'redirect_uri' => 'http://localhost:8000/auth/google/callback',
            'scope' => 'profile email'
        ],
        'facebook' => [
            'client_id' => '',
            'client_secret' => '',
            'redirect_uri' => 'http://localhost:8000/auth/facebook/callback',
            'scope' => 'public_profile'
        ]
    ],
    'mail' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => 'phantrieuson2@gmail.com',
        'password' => 'qzwczfpxgxzpzjuy',
        'from' => [
            'email' => 'phantrieuson2@gmail.com',
            'name' => 'Fanimation'
        ]
    ],
    'payment' => [
        'momo' => [
            'partner_code' => 'MOMO',
            'access_key' => 'F8BBA842ECF85',
            'secret_key' => 'K951B6PE1waDMi640xX08PD3vg6EkVlz',
            'endpoint' => 'https://test-payment.momo.vn/v2/gateway/api/create',
            'return_url' => 'http://localhost:8000/payment/momo/return',
            'notify_url' => 'http://localhost:8000/payment/momo/notify',
        ]
    ]
]);

