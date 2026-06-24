"""
===============================================================================
EVENTY - Book Event Page Object
===============================================================================
Module: Test et Qualité Logiciel
Description: Page Object pour la page de réservation d'événement
Auteur: Equipe de Test
Date: Janvier 2026

Technique de test: Boîte noire - Valeurs limites
===============================================================================
"""

from selenium.webdriver.common.by import By
from pages.base_page import BasePage


class BookEventPage(BasePage):
    """
    Page Object pour la page de réservation d'événement (/bookevent/{id}).
    
    Permet de réserver des places pour un événement.
    
    Éléments de la page:
    - Informations sur l'événement
    - Formulaire de réservation
    - Calcul du prix total
    """
    
    # =========================================================================
    # LOCATORS
    # =========================================================================
    
    # Informations événement
    EVENT_TITLE = (By.CSS_SELECTOR, "h1")
    EVENT_DATE = (By.CSS_SELECTOR, "[class*='calendar'], .date")
    EVENT_PRICE = (By.CSS_SELECTOR, "[class*='ticket'], .price")
    EVENT_PLACES = (By.CSS_SELECTOR, "[class*='user'], .places")
    EVENT_DESCRIPTION = (By.CSS_SELECTOR, ".description, p.text-slate-600")
    
    # Formulaire de réservation
    PEOPLE_INPUT = (By.ID, "people")
    DATE_INPUT = (By.ID, "date")
    EVENT_ID_INPUT = (By.CSS_SELECTOR, "input[name='event_id']")
    
    # Boutons
    SUBMIT_BUTTON = (By.XPATH, "//button[contains(text(), 'Book now')]")
    SUBMIT_BUTTON_ALT = (By.CSS_SELECTOR, "button[type='submit']")
    BACK_BUTTON = (By.CSS_SELECTOR, "a[href*='events']")
    
    # Prix
    TOTAL_PRICE = (By.CSS_SELECTOR, "#total, .total-price")
    
    # Messages d'erreur
    PEOPLE_ERROR = (By.CSS_SELECTOR, "input[name='no_of_people'] ~ p.text-red-500")
    DATE_ERROR = (By.CSS_SELECTOR, "input[name='booking_date'] ~ p.text-red-500")
    GENERAL_ERROR = (By.CSS_SELECTOR, ".alert-danger, .bg-red-100, .text-red-500")
    
    # Messages de succès
    SUCCESS_MESSAGE = (By.CSS_SELECTOR, ".alert-success, .bg-green-100")
    
    # =========================================================================
    # MÉTHODES DE NAVIGATION
    # =========================================================================
    
    def navigate_to_event(self, event_id):
        """
        Navigue vers la page de réservation d'un événement.
        
        Args:
            event_id: ID de l'événement
        """
        super().navigate(f"/bookevent/{event_id}")
    
    def is_book_event_page(self):
        """
        Vérifie si nous sommes sur une page de réservation.
        
        Returns:
            bool: True si page de réservation
        """
        return "/bookevent" in self.get_current_url()
    
    # =========================================================================
    # MÉTHODES D'INFORMATION
    # =========================================================================
    
    def get_event_title(self):
        """
        Récupère le titre de l'événement.
        
        Returns:
            str: Titre de l'événement
        """
        return self.get_text(self.EVENT_TITLE)
    
    def get_event_id(self):
        """
        Récupère l'ID de l'événement.
        
        Returns:
            str: ID de l'événement
        """
        return self.get_attribute(self.EVENT_ID_INPUT, "value")
    
    def get_total_price(self):
        """
        Récupère le prix total affiché.
        
        Returns:
            str: Prix total
        """
        return self.get_text(self.TOTAL_PRICE)
    
    # =========================================================================
    # MÉTHODES D'INTERACTION
    # =========================================================================
    
    def enter_number_of_people(self, number):
        """
        Saisit le nombre de personnes.
        
        Args:
            number: Nombre de personnes
        """
        self.type_text(self.PEOPLE_INPUT, str(number))
    
    def enter_booking_date(self, date):
        """
        Saisit la date de réservation.
        
        Args:
            date: Date au format YYYY-MM-DD
        """
        self.type_text(self.DATE_INPUT, date)
    
    def click_book_now(self):
        """Clique sur le bouton de réservation."""
        import time
        
        time.sleep(1)
        
        try:
            button = self.driver.find_element(By.ID, "btn-book-now")
            self.driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", button)
            time.sleep(0.5)
            self.driver.execute_script("arguments[0].click();", button)
        except:
            try:
                button = self.driver.find_element(By.XPATH, "//button[contains(text(), 'Book now')]")
                self.driver.execute_script("arguments[0].click();", button)
            except:
                self.driver.execute_script("document.querySelector('form').submit();")
    
    def click_back(self):
        """Clique sur le bouton retour."""
        self.click(self.BACK_BUTTON)
    
    # =========================================================================
    # MÉTHODES DE RÉSERVATION COMBINÉES
    # =========================================================================
    
    def book_event(self, people=1, date=None):
        """
        Effectue une réservation complète.
        
        Args:
            people: Nombre de personnes
            date: Date de réservation (optionnel)
        """
        self.enter_number_of_people(people)
        if date:
            self.enter_booking_date(date)
        self.click_book_now()
    
    # =========================================================================
    # MÉTHODES DE VÉRIFICATION
    # =========================================================================
    
    def has_error(self):
        """
        Vérifie si une erreur est affichée.
        
        Returns:
            bool: True si erreur présente
        """
        return (self.is_element_visible(self.PEOPLE_ERROR) or 
                self.is_element_visible(self.GENERAL_ERROR))
    
    def get_people_error(self):
        """
        Récupère le message d'erreur du nombre de personnes.
        
        Returns:
            str: Message d'erreur
        """
        try:
            return self.get_text(self.PEOPLE_ERROR)
        except:
            return ""
    
    def is_booking_successful(self):
        """
        Vérifie si la réservation a réussi.
        
        Returns:
            bool: True si succès (redirection vers checkout)
        """
        import time
        time.sleep(2)
        current_url = self.get_current_url()
        return "/checkout" in current_url or self.is_element_visible(self.SUCCESS_MESSAGE)
    
    def get_max_people_allowed(self):
        """
        Récupère le nombre maximum de personnes autorisé.
        
        Returns:
            int: Nombre maximum ou None
        """
        try:
            element = self.find_element(self.PEOPLE_INPUT)
            max_value = element.get_attribute("max")
            return int(max_value) if max_value else None
        except:
            return None
