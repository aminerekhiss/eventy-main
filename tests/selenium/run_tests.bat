# ===============================================================================
# EVENTY - Script d'exécution des tests
# ===============================================================================
# Module: Test et Qualité Logiciel
# Description: Script batch pour exécuter les tests automatisés
# ===============================================================================

@echo off
echo ===============================================
echo    EVENTY - Exécution des Tests Automatisés
echo ===============================================
echo.

:: Vérifier si Python est installé
python --version >nul 2>&1
if errorlevel 1 (
    echo ERREUR: Python n'est pas installé ou pas dans le PATH
    pause
    exit /b 1
)

:: Se positionner dans le bon répertoire
cd /d "%~dp0"

:: Créer le répertoire de rapports
if not exist "reports" mkdir reports
if not exist "screenshots" mkdir screenshots

:: Installer les dépendances si nécessaire
echo Installation des dépendances...
pip install -r requirements.txt -q

echo.
echo ===============================================
echo  Choix du type de test:
echo ===============================================
echo  1. Tous les tests
echo  2. Tests de connexion uniquement
echo  3. Tests de réservation uniquement
echo  4. Tests admin uniquement
echo  5. Tests avec rapport HTML
echo  6. Tests marqués "smoke" (rapides)
echo ===============================================
echo.

set /p choice="Entrez votre choix (1-6): "

if "%choice%"=="1" (
    echo Exécution de tous les tests...
    pytest tests/ -v --tb=short
)
if "%choice%"=="2" (
    echo Exécution des tests de connexion...
    pytest tests/test_login.py -v --tb=short
)
if "%choice%"=="3" (
    echo Exécution des tests de réservation...
    pytest tests/test_booking.py -v --tb=short
)
if "%choice%"=="4" (
    echo Exécution des tests admin...
    pytest tests/test_admin_events.py -v --tb=short
)
if "%choice%"=="5" (
    echo Exécution avec rapport HTML...
    pytest tests/ -v --html=reports/test_report.html --self-contained-html
    echo Rapport généré: reports/test_report.html
)
if "%choice%"=="6" (
    echo Exécution des tests smoke...
    pytest tests/ -v -m smoke --tb=short
)

echo.
echo ===============================================
echo  Tests terminés
echo ===============================================
pause
