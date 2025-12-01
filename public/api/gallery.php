<?php

// All includes are already loaded by public/index.php
// Only require the specific function file needed
require_once __DIR__ . '/../../functions/gallery.php';

$gallery = gallery_all();
response_json(['data' => $gallery]);

