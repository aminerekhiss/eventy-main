"""
===============================================================================
EVENTY - Base Page Object (Page Object Model)
===============================================================================
Module: Test et Qualité Logiciel
Description: Classe de base pour tous les Page Objects
Auteur: Equipe de Test
Date: Janvier 2026
===============================================================================

Ce fichier implémente le pattern Page Object Model (POM):
- Séparation entre logique de test et interactions avec l'interface
- Réutilisabilité du code
- Maintenance facilitée
===============================================================================
"""

from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.webdriver.common.by import By
from selenium.webdriver.common.action_chains import ActionChains
from selenium.common.exceptions import TimeoutException, NoSuchElementException
from dotenv import load_dotenv
import os
import time

# Load environment variables from .env.test
env_path = os.path.join(os.path.dirname(os.path.dirname(__file__)), '.env.test')
load_dotenv(env_path)


class BasePage:
    """
    Classe de base pour tous les Page Objects.
    
    Fournit des méthodes communes pour interagir avec les pages web:
    - Navigation
    - Attente d'éléments
    - Actions sur les éléments
    - Capture d'écran
    
    Attributes:
        driver: Instance Selenium WebDriver
        base_url: URL de base de l'application
        timeout: Timeout par défaut pour les attentes
    """
    
    # URL de base de l'application - loaded from environment
    BASE_URL = os.getenv('BASE_URL', 'http://localhost:8000')
    
    def __init__(self, driver, timeout=10):
        """
        Initialise le Page Object.
        
        Args:
            driver: Instance Selenium WebDriver
            timeout: Timeout par défaut pour les attentes explicites (secondes)
        """
        self.driver = driver
        self.timeout = timeout
        self.wait = WebDriverWait(driver, timeout)
    
    # =========================================================================
    # MÉTHODES DE NAVIGATION
    # =========================================================================
    
    def navigate(self, path=""):
        """
        Navigue vers une URL.
        
        Args:
            path: Chemin relatif (ex: "/login")
        """
        url = f"{self.BASE_URL}{path}"
        self.driver.get(url)
        self.wait_for_page_load()
    
    def navigate_to_url(self, url):
        """
        Navigue vers une URL absolue.
        
        Args:
            url: URL complète
        """
        self.driver.get(url)
        self.wait_for_page_load()
    
    def refresh(self):
        """Rafraîchit la page courante."""
        self.driver.refresh()
        self.wait_for_page_load()
    
    def go_back(self):
        """Retourne à la page précédente."""
        self.driver.back()
        self.wait_for_page_load()
    
    def get_current_url(self):
        """
        Retourne l'URL courante.
        
        Returns:
            str: URL de la page actuelle
        """
        return self.driver.current_url
    
    def get_title(self):
        """
        Retourne le titre de la page.
        
        Returns:
            str: Titre de la page
        """
        return self.driver.title
    
    # =========================================================================
    # MÉTHODES D'ATTENTE
    # =========================================================================
    
    def wait_for_page_load(self, timeout=None):
        """
        Attend que la page soit complètement chargée.
        
        Args:
            timeout: Timeout personnalisé (secondes)
        """
        timeout = timeout or self.timeout
        WebDriverWait(self.driver, timeout).until(
            lambda d: d.execute_script("return document.readyState") == "complete"
        )
    
    def wait_for_element(self, locator, timeout=None):
        """
        Attend qu'un élément soit visible.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            timeout: Timeout personnalisé
            
        Returns:
            WebElement: L'élément trouvé
            
        Raises:
            TimeoutException: Si l'élément n'apparaît pas
        """
        timeout = timeout or self.timeout
        return WebDriverWait(self.driver, timeout).until(
            EC.visibility_of_element_located(locator)
        )
    
    def wait_for_element_clickable(self, locator, timeout=None):
        """
        Attend qu'un élément soit cliquable.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            timeout: Timeout personnalisé
            
        Returns:
            WebElement: L'élément cliquable
        """
        timeout = timeout or self.timeout
        return WebDriverWait(self.driver, timeout).until(
            EC.element_to_be_clickable(locator)
        )
    
    def wait_for_element_invisible(self, locator, timeout=None):
        """
        Attend qu'un élément disparaisse.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            timeout: Timeout personnalisé
            
        Returns:
            bool: True si l'élément a disparu
        """
        timeout = timeout or self.timeout
        return WebDriverWait(self.driver, timeout).until(
            EC.invisibility_of_element_located(locator)
        )
    
    def wait_for_text_present(self, locator, text, timeout=None):
        """
        Attend qu'un texte soit présent dans un élément.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            text: Texte attendu
            timeout: Timeout personnalisé
            
        Returns:
            bool: True si le texte est présent
        """
        timeout = timeout or self.timeout
        return WebDriverWait(self.driver, timeout).until(
            EC.text_to_be_present_in_element(locator, text)
        )
    
    def wait_for_url_contains(self, text, timeout=None):
        """
        Attend que l'URL contienne un texte.
        
        Args:
            text: Texte à rechercher dans l'URL
            timeout: Timeout personnalisé
            
        Returns:
            bool: True si le texte est dans l'URL
        """
        timeout = timeout or self.timeout
        return WebDriverWait(self.driver, timeout).until(
            EC.url_contains(text)
        )
    
    # =========================================================================
    # MÉTHODES DE RECHERCHE D'ÉLÉMENTS
    # =========================================================================
    
    def find_element(self, locator):
        """
        Trouve un élément sur la page.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            
        Returns:
            WebElement: L'élément trouvé
        """
        return self.driver.find_element(*locator)
    
    def find_elements(self, locator):
        """
        Trouve tous les éléments correspondant au locator.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            
        Returns:
            list: Liste de WebElements
        """
        return self.driver.find_elements(*locator)
    
    def is_element_present(self, locator):
        """
        Vérifie si un élément est présent.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            
        Returns:
            bool: True si l'élément est présent
        """
        try:
            self.driver.find_element(*locator)
            return True
        except NoSuchElementException:
            return False
    
    def is_element_visible(self, locator):
        """
        Vérifie si un élément est visible.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            
        Returns:
            bool: True si l'élément est visible
        """
        try:
            element = self.driver.find_element(*locator)
            return element.is_displayed()
        except NoSuchElementException:
            return False
    
    # =========================================================================
    # MÉTHODES D'INTERACTION
    # =========================================================================
    
    def click(self, locator):
        """
        Clique sur un élément.
        
        Args:
            locator: Tuple (By.XX, "valeur")
        """
        element = self.wait_for_element_clickable(locator)
        element.click()
    
    def type_text(self, locator, text, clear=True):
        """
        Saisit du texte dans un champ.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            text: Texte à saisir
            clear: Effacer le champ avant la saisie
        """
        element = self.wait_for_element(locator)
        if clear:
            element.clear()
        element.send_keys(text)
    
    def get_text(self, locator):
        """
        Récupère le texte d'un élément.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            
        Returns:
            str: Texte de l'élément
        """
        element = self.wait_for_element(locator)
        return element.text
    
    def get_attribute(self, locator, attribute):
        """
        Récupère un attribut d'un élément.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            attribute: Nom de l'attribut
            
        Returns:
            str: Valeur de l'attribut
        """
        element = self.wait_for_element(locator)
        return element.get_attribute(attribute)
    
    def select_dropdown_by_value(self, locator, value):
        """
        Sélectionne une option par sa valeur.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            value: Valeur de l'option
        """
        from selenium.webdriver.support.ui import Select
        element = self.wait_for_element(locator)
        select = Select(element)
        select.select_by_value(value)
    
    def select_dropdown_by_text(self, locator, text):
        """
        Sélectionne une option par son texte visible.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            text: Texte de l'option
        """
        from selenium.webdriver.support.ui import Select
        element = self.wait_for_element(locator)
        select = Select(element)
        select.select_by_visible_text(text)
    
    def scroll_to_element(self, locator):
        """
        Scroll jusqu'à un élément.
        
        Args:
            locator: Tuple (By.XX, "valeur")
        """
        element = self.find_element(locator)
        self.driver.execute_script("arguments[0].scrollIntoView(true);", element)
        time.sleep(0.5)  # Petit délai pour laisser le scroll se terminer
    
    def hover(self, locator):
        """
        Survole un élément.
        
        Args:
            locator: Tuple (By.XX, "valeur")
        """
        element = self.wait_for_element(locator)
        ActionChains(self.driver).move_to_element(element).perform()
    
    def upload_file(self, locator, file_path):
        """
        Upload un fichier.
        
        Args:
            locator: Tuple (By.XX, "valeur") pour l'input file
            file_path: Chemin absolu du fichier
        """
        element = self.find_element(locator)
        element.send_keys(file_path)
    
    # =========================================================================
    # MÉTHODES D'ASSERTIONS
    # =========================================================================
    
    def assert_element_present(self, locator, message=""):
        """
        Vérifie qu'un élément est présent.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            message: Message d'erreur personnalisé
        """
        assert self.is_element_present(locator), message or f"Element {locator} not found"
    
    def assert_text_equals(self, locator, expected_text, message=""):
        """
        Vérifie que le texte d'un élément correspond.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            expected_text: Texte attendu
            message: Message d'erreur personnalisé
        """
        actual_text = self.get_text(locator)
        assert actual_text == expected_text, message or f"Expected '{expected_text}', got '{actual_text}'"
    
    def assert_text_contains(self, locator, expected_text, message=""):
        """
        Vérifie que le texte d'un élément contient une chaîne.
        
        Args:
            locator: Tuple (By.XX, "valeur")
            expected_text: Texte à chercher
            message: Message d'erreur personnalisé
        """
        actual_text = self.get_text(locator)
        assert expected_text in actual_text, message or f"'{expected_text}' not found in '{actual_text}'"
    
    def assert_url_contains(self, expected_text, message=""):
        """
        Vérifie que l'URL contient un texte.
        
        Args:
            expected_text: Texte à chercher dans l'URL
            message: Message d'erreur personnalisé
        """
        current_url = self.get_current_url()
        assert expected_text in current_url, message or f"'{expected_text}' not found in URL '{current_url}'"
    
    # =========================================================================
    # UTILITAIRES
    # =========================================================================
    
    def take_screenshot(self, name):
        """
        Capture une capture d'écran.
        
        Args:
            name: Nom du fichier
        """
        import os
        from datetime import datetime
        
        screenshot_dir = os.path.join(os.path.dirname(__file__), "..", "screenshots")
        os.makedirs(screenshot_dir, exist_ok=True)
        
        timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")
        filename = f"{name}_{timestamp}.png"
        filepath = os.path.join(screenshot_dir, filename)
        
        self.driver.save_screenshot(filepath)
        return filepath
    
    def execute_script(self, script, *args):
        """
        Exécute du JavaScript.
        
        Args:
            script: Code JavaScript
            *args: Arguments du script
            
        Returns:
            Résultat de l'exécution
        """
        return self.driver.execute_script(script, *args)
    
    def get_page_source(self):
        """
        Récupère le code source de la page.
        
        Returns:
            str: Code HTML de la page
        """
        return self.driver.page_source
