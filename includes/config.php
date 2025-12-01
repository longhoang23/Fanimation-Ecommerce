<?php

$GLOBALS['app_config'] = [];

function config_set($items) {
    $GLOBALS['app_config'] = array_replace_recursive($GLOBALS['app_config'], $items);
}

function config_get($key, $default = null) {
    $segments = explode('.', $key);
    $value = $GLOBALS['app_config'];
    
    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }
    
    return $value;
}

