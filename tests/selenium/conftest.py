

import pytest
import os
import time
from datetime import datetime
from selenium import webdriver
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.chrome.options import Options
from webdriver_manager.chrome import ChromeDriverManager
from dotenv import load_dotenv

# Charger les variables d'environnement du fichier .env.test
env_path = os.path.join(os.path.dirname(__file__), '.env.test')
if os.path.exists(env_path):
    load_dotenv(env_path)

class Config:
    """
    Configuration centralisée pour les tests.
    
    Les valeurs peuvent être surchargées via le fichier .env.test
    ou les variables d'environnement système.
    """
    
    # URL de base de l'application (environnement de test)
    BASE_URL = os.getenv("BASE_URL", "http://localhost:8000")
    
    # Identifiants de test
    USER_EMAIL = os.getenv("TEST_USER_EMAIL", "user1@example.com")
    USER_PASSWORD = os.getenv("TEST_USER_PASSWORD", "password")
    ADMIN_EMAIL = os.getenv("TEST_ADMIN_EMAIL", "admin@admin.com")
    ADMIN_PASSWORD = os.getenv("TEST_ADMIN_PASSWORD", "password")
    
    # Timeouts
    IMPLICIT_WAIT = int(os.getenv("IMPLICIT_WAIT", "10"))
    EXPLICIT_WAIT = int(os.getenv("EXPLICIT_WAIT", "15"))
    PAGE_LOAD_TIMEOUT = int(os.getenv("PAGE_LOAD_TIMEOUT", "30"))
    
    # Répertoire des captures d'écran
    SCREENSHOT_DIR = os.getenv("SCREENSHOT_DIR", os.path.join(os.path.dirname(__file__), "screenshots"))
    
    # Mode headless (sans interface graphique) - utile pour CI/CD
    HEADLESS = os.getenv("HEADLESS", "false").lower() == "true"
    
    # Environnement
    ENV = os.getenv("APP_ENV", "testing")

@pytest.fixture(scope="function")
def driver():
    """
    Fixture principale pour le WebDriver Chrome.
    
    Crée une nouvelle instance du navigateur pour chaque test.
    Configure les options Chrome et gère la fermeture automatique.
    
    Yields:
        WebDriver: Instance du navigateur Chrome configurée
    """
    # Configuration des options Chrome
    chrome_options = Options()
    
    if Config.HEADLESS:
        chrome_options.add_argument("--headless=new")
    
    chrome_options.add_argument("--no-sandbox")
    chrome_options.add_argument("--disable-dev-shm-usage")
    chrome_options.add_argument("--window-size=1920,1080")
    chrome_options.add_argument("--disable-gpu")
    chrome_options.add_argument("--disable-extensions")
    chrome_options.add_argument("--disable-popup-blocking")
    
    # Initialisation du driver avec WebDriver Manager
    # Utilise le chemin correct vers chromedriver.exe
    chromedriver_path = ChromeDriverManager().install()
    # Fix pour Windows: s'assurer qu'on pointe vers chromedriver.exe
    if "THIRD_PARTY_NOTICES" in chromedriver_path:
        import os
        chromedriver_path = os.path.join(os.path.dirname(chromedriver_path), "chromedriver.exe")
    service = Service(chromedriver_path)
    driver = webdriver.Chrome(service=service, options=chrome_options)
    
    # Configuration des timeouts
    driver.implicitly_wait(Config.IMPLICIT_WAIT)
    driver.set_page_load_timeout(Config.PAGE_LOAD_TIMEOUT)
    
    # Maximiser la fenêtre
    driver.maximize_window()
    
    yield driver
    
    # Nettoyage après le test
    driver.quit()


@pytest.fixture(scope="session")
def shared_driver():
    """
    Fixture pour un WebDriver partagé entre plusieurs tests.
    
    Utile pour les tests qui nécessitent de maintenir une session.
    
    Yields:
        WebDriver: Instance du navigateur Chrome partagée
    """
    chrome_options = Options()
    
    if Config.HEADLESS:
        chrome_options.add_argument("--headless")
    
    chrome_options.add_argument("--no-sandbox")
    chrome_options.add_argument("--disable-dev-shm-usage")
    chrome_options.add_argument("--window-size=1920,1080")
    
    service = Service(ChromeDriverManager().install())
    driver = webdriver.Chrome(service=service, options=chrome_options)
    driver.implicitly_wait(Config.IMPLICIT_WAIT)
    driver.maximize_window()
    
    yield driver
    
    driver.quit()


@pytest.fixture
def config():
    """
    Fixture pour accéder à la configuration.
    
    Returns:
        Config: Classe de configuration
    """
    return Config


@pytest.fixture
def base_url():
    """
    Fixture pour l'URL de base.
    
    Returns:
        str: URL de base de l'application
    """
    return Config.BASE_URL

@pytest.fixture
def authenticated_user(driver):
    """
    Fixture qui retourne un driver avec un utilisateur connecté.
    
    Args:
        driver: Instance WebDriver
        
    Returns:
        WebDriver: Driver avec session utilisateur authentifiée
    """
    from pages.login_page import LoginPage
    
    login_page = LoginPage(driver)
    login_page.navigate()
    login_page.login(Config.USER_EMAIL, Config.USER_PASSWORD)
    
    # Attendre que la connexion soit effective
    time.sleep(1)
    
    return driver


@pytest.fixture
def authenticated_admin(driver):
    """
    Fixture qui retourne un driver avec un admin connecté.
    
    Args:
        driver: Instance WebDriver
        
    Returns:
        WebDriver: Driver avec session admin authentifiée
    """
    from pages.login_page import LoginPage
    
    login_page = LoginPage(driver)
    login_page.navigate()
    login_page.login(Config.ADMIN_EMAIL, Config.ADMIN_PASSWORD)
    
    # Attendre que la connexion soit effective
    time.sleep(1)
    
    return driver

@pytest.fixture
def screenshot_on_failure(driver, request):
    """
    Fixture pour capturer une capture d'écran en cas d'échec.
    
    Args:
        driver: Instance WebDriver
        request: Objet de requête pytest
    """
    yield
    
    # Vérifier si le test a échoué
    if request.node.rep_call.failed:
        take_screenshot(driver, request.node.name)


def take_screenshot(driver, name):
    """
    Capture une capture d'écran et la sauvegarde.
    
    Args:
        driver: Instance WebDriver
        name: Nom du fichier de capture
    """
    # Créer le répertoire si nécessaire
    os.makedirs(Config.SCREENSHOT_DIR, exist_ok=True)
    
    # Générer le nom du fichier
    timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")
    filename = f"{name}_{timestamp}.png"
    filepath = os.path.join(Config.SCREENSHOT_DIR, filename)
    
    # Sauvegarder la capture
    driver.save_screenshot(filepath)
    print(f"Screenshot saved: {filepath}")


@pytest.hookimpl(hookwrapper=True)
def pytest_runtest_makereport(item, call):
    """
    Hook pour ajouter le résultat du test à l'objet request.
    
    Permet d'accéder au résultat du test dans les fixtures.
    """
    outcome = yield
    rep = outcome.get_result()
    setattr(item, f"rep_{rep.when}", rep)


def pytest_configure(config):
    """
    Configuration initiale de pytest.
    
    Crée les répertoires nécessaires.
    """
    os.makedirs(Config.SCREENSHOT_DIR, exist_ok=True)


def pytest_html_report_title(report):
    """
    Définit le titre du rapport HTML.
    """
    report.title = "Eventy - Rapport de Tests Automatisés"
