#!/bin/bash
# Development Server Starter for Linux/Mac
# Chạy server từ bất kỳ thư mục nào

cd "$(dirname "$0")/public"
echo "Starting server at http://localhost:8000"
echo "Press Ctrl+C to stop"
php -S localhost:8000 router.php

