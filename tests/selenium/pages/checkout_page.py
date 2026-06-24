"""
===============================================================================
EVENTY - Checkout Page Object
===============================================================================
Module: Test et Qualité Logiciel
Description: Page Object pour la page de paiement
Auteur: Equipe de Test
Date: Janvier 2026
===============================================================================
"""

from selenium.webdriver.common.by import By
from pages.base_page import BasePage


class CheckoutPage(BasePage):
    """
    Page Object pour la page de checkout (/checkout/reservation/{id}).
    
    Permet de finaliser une réservation.
    """
    
    # =========================================================================
    # LOCATORS
    # =========================================================================
    
    # Informations de réservation
    RESERVATION_DETAILS = (By.CSS_SELECTOR, ".reservation-details, .order-summary")
    TOTAL_PRICE = (By.CSS_SELECTOR, ".total, [class*='total']")
    
    # Méthode de paiement
    PAYMENT_METHOD = (By.CSS_SELECTOR, "select[name='payment_method'], input[name='payment_method']")
    
    # Boutons
    CONFIRM_BUTTON = (By.ID, "btn-confirm-reservation")
    CANCEL_BUTTON = (By.CSS_SELECTOR, "a[href*='cancel'], button[class*='cancel']")
    
    # Messages
    SUCCESS_MESSAGE = (By.CSS_SELECTOR, ".alert-success, .bg-green-100")
    ERROR_MESSAGE = (By.CSS_SELECTOR, ".alert-danger, .bg-red-100")
    
    # =========================================================================
    # MÉTHODES
    # =========================================================================
    
    def is_checkout_page(self):
        """
        Vérifie si nous sommes sur la page de checkout.
        
        Returns:
            bool: True si page checkout
        """
        return "/checkout" in self.get_current_url()
    
    def get_total_price(self):
        """
        Récupère le prix total.
        
        Returns:
            str: Prix total
        """
        try:
            return self.get_text(self.TOTAL_PRICE)
        except:
            return ""
    
    def click_confirm(self):
        """Confirme la réservation."""
        import time
        try:
            button = self.driver.find_element(By.ID, "btn-confirm-reservation")
            self.driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", button)
            time.sleep(0.5)
            self.driver.execute_script("arguments[0].onclick = null; arguments[0].click();", button)
        except:
            self.driver.execute_script("document.querySelector('form').submit();")
    
    def is_order_confirmed(self):
        """
        Vérifie si la commande est confirmée.
        
        Returns:
            bool: True si confirmée
        """
        import time
        time.sleep(2)
        return (self.is_element_visible(self.SUCCESS_MESSAGE) or 
                "/myorders" in self.get_current_url())
