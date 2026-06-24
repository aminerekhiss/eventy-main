#!/bin/bash
# ===============================================================================
# EVENTY - Test Environment Setup and Run Script (Linux/Mac)
# ===============================================================================

echo "==============================================="
echo "   EVENTY - Testing Environment Setup"
echo "==============================================="
echo ""

PROJECT_ROOT="$(dirname "$(dirname "$(dirname "$(realpath "$0")")")")"
SELENIUM_DIR="$PROJECT_ROOT/tests/selenium"

cd "$PROJECT_ROOT"

echo "[1/5] Setting up Laravel testing environment..."

# Check if .env.testing exists
if [ ! -f ".env.testing" ]; then
    echo "Creating .env.testing from .env..."
    cp .env .env.testing
    echo "Created .env.testing - Please configure test database!"
fi

echo "[2/5] Refreshing test database..."

# Run migrations with testing environment
php artisan migrate:fresh --seed --env=testing 2>/dev/null || {
    echo "Warning: Could not refresh test database."
    echo "Continuing with existing database..."
}

echo "[3/5] Starting Laravel test server..."

# Start Laravel server in background
php artisan serve --env=testing --port=8000 &
LARAVEL_PID=$!
sleep 3
echo "Laravel server started on http://localhost:8000 (PID: $LARAVEL_PID)"

echo ""
echo "[4/5] Installing Python dependencies..."

cd "$SELENIUM_DIR"
pip install -r requirements.txt -q

echo ""
echo "[5/5] Running Selenium tests..."

# Create directories
mkdir -p reports screenshots

# Run tests
python -m pytest tests/ -v -s --html=reports/test_report.html --self-contained-html

# Cleanup: Stop Laravel server
echo ""
echo "Stopping Laravel server..."
kill $LARAVEL_PID 2>/dev/null

echo ""
echo "==============================================="
echo " Tests completed!"
echo " Report: $SELENIUM_DIR/reports/test_report.html"
echo "==============================================="
