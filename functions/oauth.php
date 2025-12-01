<?php

require_once __DIR__ . '/../includes/config.php';

function oauth_get_google_url() {
    $config = config_get('oauth.google');
    $params = [
        'client_id' => $config['client_id'],
        'redirect_uri' => $config['redirect_uri'],
        'response_type' => 'code',
        'scope' => $config['scope'],
        'access_type' => 'offline',
        'prompt' => 'consent'
    ];
    
    return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
}

function oauth_get_facebook_url() {
    $config = config_get('oauth.facebook');
    $params = [
        'client_id' => $config['client_id'],
        'redirect_uri' => $config['redirect_uri'],
        'scope' => $config['scope'],
        'response_type' => 'code',
        'state' => bin2hex(random_bytes(16))
    ];
    
    return 'https://www.facebook.com/v18.0/dialog/oauth?' . http_build_query($params);
}

function oauth_handle_google_callback($code) {
    require_once __DIR__ . '/../includes/services/OAuthService.php';
    $service = new \App\Support\OAuthService();
    return $service->handleGoogleCallback($code);
}

function oauth_handle_facebook_callback($code) {
    require_once __DIR__ . '/../includes/services/OAuthService.php';
    $service = new \App\Support\OAuthService();
    return $service->handleFacebookCallback($code);
}

