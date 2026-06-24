"""
===============================================================================
EVENTY - Admin Dashboard Page Object
===============================================================================
Module: Test et Qualité Logiciel
Description: Page Object pour le tableau de bord administrateur
Auteur: Equipe de Test
Date: Janvier 2026
===============================================================================
"""

from selenium.webdriver.common.by import By
from pages.base_page import BasePage


class DashboardPage(BasePage):
    """
    Page Object pour le tableau de bord admin (/dashboard).
    
    Accès restreint aux administrateurs uniquement.
    """
    
    # =========================================================================
    # LOCATORS
    # =========================================================================
    
    # Navigation admin
    NAV_EVENTS = (By.CSS_SELECTOR, "a[href*='events']")
    NAV_PACKAGES = (By.CSS_SELECTOR, "a[href*='packages']")
    NAV_ORDERS = (By.CSS_SELECTOR, "a[href*='orders']")
    NAV_USERS = (By.CSS_SELECTOR, "a[href*='users']")
    NAV_CATEGORIES = (By.CSS_SELECTOR, "a[href*='categories']")
    NAV_SHOWS = (By.CSS_SELECTOR, "a[href*='shows']")
    NAV_ITEMS = (By.CSS_SELECTOR, "a[href*='items']")
    
    # Statistiques
    STATS_CARDS = (By.CSS_SELECTOR, ".stat-card, .card")
    
    # Titre
    PAGE_TITLE = (By.CSS_SELECTOR, "h1, h2")
    
    # =========================================================================
    # URL
    # =========================================================================
    
    PAGE_URL = "/dashboard"
    
    # =========================================================================
    # MÉTHODES DE NAVIGATION
    # =========================================================================
    
    def navigate(self):
        """Navigue vers le dashboard."""
        super().navigate(self.PAGE_URL)
    
    def is_dashboard_page(self):
        """
        Vérifie si nous sommes sur le dashboard.
        
        Returns:
            bool: True si dashboard affiché
        """
        return "/dashboard" in self.get_current_url()
    
    def go_to_events(self):
        """Navigue vers la gestion des événements."""
        self.click(self.NAV_EVENTS)
    
    def go_to_packages(self):
        """Navigue vers la gestion des packages."""
        self.click(self.NAV_PACKAGES)
    
    def go_to_orders(self):
        """Navigue vers la gestion des commandes."""
        self.click(self.NAV_ORDERS)
    
    def go_to_users(self):
        """Navigue vers la gestion des utilisateurs."""
        self.click(self.NAV_USERS)
    
    def go_to_categories(self):
        """Navigue vers la gestion des catégories."""
        self.click(self.NAV_CATEGORIES)
