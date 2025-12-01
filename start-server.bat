@echo off
REM Development Server Starter for Windows
REM Chạy server từ bất kỳ thư mục nào

REM Lấy đường dẫn thư mục chứa file batch này
cd /d "%~dp0"

REM Kiểm tra thư mục public có tồn tại không
if not exist "public\" (
    echo Error: Thư mục 'public' không tồn tại!
    echo Vui lòng chạy script này từ thư mục gốc của project.
    pause
    exit /b 1
)

REM Chuyển vào thư mục public
cd public

REM Kiểm tra router.php có tồn tại không
if not exist "router.php" (
    echo Error: File 'router.php' không tồn tại trong thư mục public!
    pause
    exit /b 1
)

echo ========================================
echo   Fanimation Development Server
echo ========================================
echo.
echo Starting server at http://localhost:8000
echo Document root: %CD%
echo Router: router.php
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

REM Chạy server
php -S localhost:8000 router.php

