"""
===============================================================================
EVENTY - Home Page Object
===============================================================================
Module: Test et Qualité Logiciel
Description: Page Object pour la page d'accueil
Auteur: Equipe de Test
Date: Janvier 2026
===============================================================================
"""

from selenium.webdriver.common.by import By
from selenium.webdriver.common.action_chains import ActionChains
from pages.base_page import BasePage


class HomePage(BasePage):
    """
    Page Object pour la page d'accueil (/).
    
    Éléments de la page:
    - Navigation
    - Bannières
    - Liste des événements
    - Liens vers les différentes sections
    """
    
    # =========================================================================
    # LOCATORS
    # =========================================================================
    
    # Navigation
    NAV_LOGIN = (By.CSS_SELECTOR, "a[href*='login']")
    NAV_REGISTER = (By.CSS_SELECTOR, "a[href*='register']")
    NAV_LOGOUT = (By.CSS_SELECTOR, "form[action*='logout'] button, a[href*='logout']")
    NAV_PROFILE = (By.CSS_SELECTOR, "a[href*='profile']")
    NAV_CART = (By.CSS_SELECTOR, "a[href*='cart']")
    NAV_MY_ORDERS = (By.CSS_SELECTOR, "a[href*='myorders']")
    NAV_DASHBOARD = (By.CSS_SELECTOR, "a[href*='dashboard']")
    
    # Contenu principal
    BANNER_SECTION = (By.CSS_SELECTOR, ".banner, .carousel, .slider")
    EVENT_CARDS = (By.CSS_SELECTOR, "[class*='event'], .card")
    SEARCH_INPUT = (By.CSS_SELECTOR, "input[name='search'], input[type='search']")
    
    # Boutons d'action
    BOOK_EVENT_BUTTONS = (By.CSS_SELECTOR, "a[href*='bookevent'], a[href*='book']")
    VIEW_EVENT_BUTTONS = (By.CSS_SELECTOR, "a[href*='viewshow'], a[href*='view']")
    
    # Messages utilisateur
    SUCCESS_MESSAGE = (By.CSS_SELECTOR, ".alert-success, .bg-green-100, [class*='success']")
    ERROR_MESSAGE = (By.CSS_SELECTOR, ".alert-danger, .bg-red-100, [class*='error']")
    
    # User info
    USER_NAME = (By.CSS_SELECTOR, ".user-name, [class*='username']")
    
    # =========================================================================
    # URL
    # =========================================================================
    
    PAGE_URL = "/"
    
    # =========================================================================
    # MÉTHODES DE NAVIGATION
    # =========================================================================
    
    def navigate(self):
        """Navigue vers la page d'accueil."""
        super().navigate(self.PAGE_URL)
    
    def is_home_page(self):
        """
        Vérifie si nous sommes sur la page d'accueil.
        
        Returns:
            bool: True si la page d'accueil est affichée
        """
        current = self.get_current_url()
        return current.endswith("/") or "/home" in current or current == self.BASE_URL
    
    # =========================================================================
    # MÉTHODES D'AUTHENTIFICATION
    # =========================================================================
    
    def is_user_logged_in(self):
        """
        Vérifie si un utilisateur est connecté.
        
        Returns:
            bool: True si connecté (bouton logout visible)
        """
        return self.is_element_present(self.NAV_LOGOUT) or self.is_element_present(self.NAV_PROFILE)
    
    def is_admin_logged_in(self):
        """
        Vérifie si un admin est connecté.
        
        Returns:
            bool: True si admin (lien dashboard visible)
        """
        return self.is_element_present(self.NAV_DASHBOARD)
    
    def click_login(self):
        """Clique sur le lien de connexion."""
        self.click(self.NAV_LOGIN)
    
    def click_register(self):
        """Clique sur le lien d'inscription."""
        self.click(self.NAV_REGISTER)
    
    def click_logout(self):
        """Clique sur le bouton de déconnexion."""
        import time
        
        # The logout button is inside a dropdown menu that appears on hover
        # First, find and hover over the user menu button
        try:
            user_menu = self.driver.find_element(By.CSS_SELECTOR, ".group button, button.flex.items-center.gap-2")
            ActionChains(self.driver).move_to_element(user_menu).perform()
            time.sleep(0.5)  # Wait for dropdown to appear
        except:
            pass
        
        # Now try to click the logout button
        try:
            self.click(self.NAV_LOGOUT)
        except:
            # Fallback: try to find and submit the logout form directly
            logout_form = self.driver.find_element(By.CSS_SELECTOR, "form[action*='logout']")
            self.driver.execute_script("arguments[0].submit();", logout_form)
    
    def click_profile(self):
        """Clique sur le lien du profil."""
        self.click(self.NAV_PROFILE)
    
    def click_cart(self):
        """Clique sur le lien du panier."""
        self.click(self.NAV_CART)
    
    def click_my_orders(self):
        """Clique sur le lien Mes commandes."""
        self.click(self.NAV_MY_ORDERS)
    
    def click_dashboard(self):
        """Clique sur le lien Dashboard (admin)."""
        self.click(self.NAV_DASHBOARD)
    
    # =========================================================================
    # MÉTHODES DE RECHERCHE
    # =========================================================================
    
    def search(self, query):
        """
        Effectue une recherche.
        
        Args:
            query: Terme de recherche
        """
        self.type_text(self.SEARCH_INPUT, query)
        # Soumettre la recherche (Enter ou clic sur bouton)
        from selenium.webdriver.common.keys import Keys
        self.find_element(self.SEARCH_INPUT).send_keys(Keys.ENTER)
    
    # =========================================================================
    # MÉTHODES ÉVÉNEMENTS
    # =========================================================================
    
    def get_event_count(self):
        """
        Compte le nombre d'événements affichés.
        
        Returns:
            int: Nombre d'événements
        """
        return len(self.find_elements(self.EVENT_CARDS))
    
    def click_first_book_button(self):
        """Clique sur le premier bouton de réservation."""
        buttons = self.find_elements(self.BOOK_EVENT_BUTTONS)
        if buttons:
            buttons[0].click()
    
    def click_book_event_by_index(self, index):
        """
        Clique sur un bouton de réservation par index.
        
        Args:
            index: Index du bouton (0-based)
        """
        buttons = self.find_elements(self.BOOK_EVENT_BUTTONS)
        if index < len(buttons):
            buttons[index].click()
    
    # =========================================================================
    # MÉTHODES DE MESSAGES
    # =========================================================================
    
    def has_success_message(self):
        """
        Vérifie si un message de succès est affiché.
        
        Returns:
            bool: True si message de succès visible
        """
        return self.is_element_visible(self.SUCCESS_MESSAGE)
    
    def has_error_message(self):
        """
        Vérifie si un message d'erreur est affiché.
        
        Returns:
            bool: True si message d'erreur visible
        """
        return self.is_element_visible(self.ERROR_MESSAGE)
    
    def get_success_message(self):
        """
        Récupère le message de succès.
        
        Returns:
            str: Texte du message
        """
        try:
            return self.get_text(self.SUCCESS_MESSAGE)
        except:
            return ""
