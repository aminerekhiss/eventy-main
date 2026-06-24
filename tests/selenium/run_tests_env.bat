@echo off
REM ===============================================================================
REM EVENTY - Test Environment Setup and Run Script
REM ===============================================================================
REM This script sets up the testing environment and runs all tests
REM ===============================================================================

echo ===============================================
echo    EVENTY - Testing Environment Setup
echo ===============================================
echo.

REM Store original directory
set ORIGINAL_DIR=%CD%
set PROJECT_ROOT=c:\laragon\www\eventy
set SELENIUM_DIR=%PROJECT_ROOT%\tests\selenium

REM Navigate to project root
cd /d %PROJECT_ROOT%

echo [1/5] Setting up Laravel testing environment...
echo.

REM Check if .env.testing exists
if not exist ".env.testing" (
    echo Creating .env.testing from .env...
    copy .env .env.testing >nul
    echo Created .env.testing - Please configure test database!
)

echo [2/5] Refreshing test database...
echo.

REM Run migrations with testing environment
php artisan migrate:fresh --seed --env=testing 2>nul
if errorlevel 1 (
    echo Warning: Could not refresh test database.
    echo Make sure your .env.testing is configured correctly.
    echo Continuing with existing database...
)

echo [3/5] Starting Laravel test server...
echo.

REM Start Laravel server in background on port 8000
start /B php artisan serve --env=testing --port=8000 >nul 2>&1

REM Wait for server to start
timeout /t 3 /nobreak >nul
echo Laravel server started on http://localhost:8000

echo.
echo [4/5] Installing Python dependencies...
echo.

cd /d %SELENIUM_DIR%
pip install -r requirements.txt -q

echo.
echo [5/5] Running Selenium tests...
echo.

REM Create reports directory
if not exist "reports" mkdir reports
if not exist "screenshots" mkdir screenshots

REM Run tests
python -m pytest tests/ -v -s --html=reports/test_report.html --self-contained-html

echo.
echo ===============================================
echo  Tests completed!
echo  Report: %SELENIUM_DIR%\reports\test_report.html
echo ===============================================

REM Return to original directory
cd /d %ORIGINAL_DIR%

pause
