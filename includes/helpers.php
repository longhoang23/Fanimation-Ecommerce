<?php

require_once __DIR__ . '/database.php';

function load_sample_data() {
    static $sampleData = null;
    if ($sampleData === null) {
        $sampleData = require __DIR__ . '/../database/sample-data.php';
    }
    return $sampleData;
}

function render_view($view, $data = []) {
    extract($data);
    ob_start();
    include __DIR__ . "/../resources/views/{$view}.php";
    return ob_get_clean();
}

