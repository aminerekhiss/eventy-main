"""
===============================================================================
EVENTY - Admin Events Page Object
===============================================================================
Module: Test et Qualité Logiciel
Description: Page Object pour la gestion des événements (admin)
Auteur: Equipe de Test
Date: Janvier 2026

Technique de test: Tests fonctionnels - CRUD opérations
===============================================================================
"""

from selenium.webdriver.common.by import By
from pages.base_page import BasePage
import os


class AdminEventsPage(BasePage):
    """
    Page Object pour la gestion des événements (/events).
    
    Permet aux administrateurs de:
    - Lister les événements
    - Créer un nouvel événement
    - Modifier un événement
    - Supprimer un événement
    """
    
    # =========================================================================
    # LOCATORS - LISTE DES ÉVÉNEMENTS
    # =========================================================================
    
    # Page liste
    PAGE_TITLE = (By.CSS_SELECTOR, "h1")
    CREATE_BUTTON = (By.CSS_SELECTOR, "a[href*='events/create']")
    EVENT_TABLE = (By.CSS_SELECTOR, "table")
    EVENT_ROWS = (By.CSS_SELECTOR, "table tbody tr")
    
    # Actions sur les événements
    EDIT_BUTTONS = (By.CSS_SELECTOR, "a[href*='edit']")
    DELETE_BUTTONS = (By.CSS_SELECTOR, "a[href*='destroy']")
    
    # Messages
    SUCCESS_MESSAGE = (By.CSS_SELECTOR, ".alert-success, .bg-green-100, [class*='success']")
    ERROR_MESSAGE = (By.CSS_SELECTOR, ".alert-danger, .bg-red-100")
    
    # =========================================================================
    # LOCATORS - FORMULAIRE CRÉATION/ÉDITION
    # =========================================================================
    
    # Champs du formulaire
    NAME_INPUT = (By.CSS_SELECTOR, "input[name='name']")
    CATEGORY_SELECT = (By.CSS_SELECTOR, "select[name='category_id']")
    PRICE_INPUT = (By.CSS_SELECTOR, "input[name='price']")
    DESCRIPTION_INPUT = (By.CSS_SELECTOR, "textarea[name='description']")
    PLACES_INPUT = (By.CSS_SELECTOR, "input[name='places_available']")
    LOCATION_INPUT = (By.CSS_SELECTOR, "input[name='location']")
    DATE_FROM_INPUT = (By.CSS_SELECTOR, "input[name='date_from']")
    DATE_TO_INPUT = (By.CSS_SELECTOR, "input[name='date_to']")
    IMAGE_INPUT = (By.CSS_SELECTOR, "input[name='image']")
    
    # Boutons du formulaire
    SUBMIT_BUTTON = (By.CSS_SELECTOR, "button[type='submit']")
    BACK_BUTTON = (By.CSS_SELECTOR, "a[href*='events'][class*='border']")
    
    # Erreurs de validation
    NAME_ERROR = (By.XPATH, "//input[@name='name']/following-sibling::span[contains(@class,'text-red')]")
    CATEGORY_ERROR = (By.XPATH, "//select[@name='category_id']/following-sibling::span[contains(@class,'text-red')]")
    PRICE_ERROR = (By.XPATH, "//input[@name='price']/following-sibling::span[contains(@class,'text-red')]")
    ANY_ERROR = (By.CSS_SELECTOR, "span.text-red-600, .text-red-500")
    
    # =========================================================================
    # URLs
    # =========================================================================
    
    PAGE_URL = "/events"
    CREATE_URL = "/events/create"
    
    # =========================================================================
    # MÉTHODES DE NAVIGATION
    # =========================================================================
    
    def navigate(self):
        """Navigue vers la liste des événements."""
        super().navigate(self.PAGE_URL)
    
    def navigate_to_create(self):
        """Navigue vers le formulaire de création."""
        super().navigate(self.CREATE_URL)
    
    def is_events_list_page(self):
        """
        Vérifie si nous sommes sur la liste des événements.
        
        Returns:
            bool: True si page liste
        """
        url = self.get_current_url()
        return "/events" in url and "/create" not in url and "/edit" not in url
    
    def is_create_page(self):
        """
        Vérifie si nous sommes sur la page de création.
        
        Returns:
            bool: True si page création
        """
        return "/events/create" in self.get_current_url()
    
    def click_create_event(self):
        """Clique sur le bouton de création."""
        self.click(self.CREATE_BUTTON)
    
    # =========================================================================
    # MÉTHODES DE LISTE
    # =========================================================================
    
    def get_event_count(self):
        """
        Compte le nombre d'événements dans la liste.
        
        Returns:
            int: Nombre d'événements
        """
        return len(self.find_elements(self.EVENT_ROWS))
    
    def click_edit_first_event(self):
        """Clique sur le bouton éditer du premier événement."""
        buttons = self.find_elements(self.EDIT_BUTTONS)
        if buttons:
            buttons[0].click()
    
    def click_delete_first_event(self):
        """Clique sur le bouton supprimer du premier événement."""
        buttons = self.find_elements(self.DELETE_BUTTONS)
        if buttons:
            buttons[0].click()
    
    def click_edit_event_by_index(self, index):
        """
        Clique sur le bouton éditer d'un événement par index.
        
        Args:
            index: Index de l'événement (0-based)
        """
        buttons = self.find_elements(self.EDIT_BUTTONS)
        if index < len(buttons):
            buttons[index].click()
    
    # =========================================================================
    # MÉTHODES DE FORMULAIRE
    # =========================================================================
    
    def enter_event_name(self, name):
        """
        Saisit le nom de l'événement.
        
        Args:
            name: Nom de l'événement
        """
        try:
            self.type_text(self.NAME_INPUT, name)
        except:
            # Fallback: use JavaScript to set value
            element = self.driver.find_element(*self.NAME_INPUT)
            self.driver.execute_script("arguments[0].value = arguments[1];", element, name)
    
    def select_category(self, category_text):
        """
        Sélectionne une catégorie.
        
        Args:
            category_text: Texte de la catégorie à sélectionner
        """
        self.select_dropdown_by_text(self.CATEGORY_SELECT, category_text)
    
    def select_category_by_index(self, index):
        """
        Sélectionne une catégorie par son index.
        
        Args:
            index: Index de l'option (1-based, 0 étant le placeholder)
        """
        from selenium.webdriver.support.ui import Select
        try:
            element = self.wait_for_element(self.CATEGORY_SELECT)
            select = Select(element)
            options = select.options
            if index < len(options):
                select.select_by_index(index)
        except Exception as e:
            print(f"Error selecting category: {e}")
            # Fallback: use JavaScript
            element = self.driver.find_element(*self.CATEGORY_SELECT)
            self.driver.execute_script(f"arguments[0].selectedIndex = {index};", element)
    
    def enter_price(self, price):
        """
        Saisit le prix.
        
        Args:
            price: Prix de l'événement
        """
        try:
            self.type_text(self.PRICE_INPUT, str(price))
        except:
            element = self.driver.find_element(*self.PRICE_INPUT)
            self.driver.execute_script("arguments[0].value = arguments[1];", element, str(price))
    
    def enter_description(self, description):
        """
        Saisit la description.
        
        Args:
            description: Description de l'événement
        """
        try:
            self.type_text(self.DESCRIPTION_INPUT, description)
        except:
            element = self.driver.find_element(*self.DESCRIPTION_INPUT)
            self.driver.execute_script("arguments[0].value = arguments[1];", element, description)
    
    def enter_places_available(self, places):
        """
        Saisit le nombre de places disponibles.
        
        Args:
            places: Nombre de places
        """
        try:
            self.type_text(self.PLACES_INPUT, str(places))
        except:
            element = self.driver.find_element(*self.PLACES_INPUT)
            self.driver.execute_script("arguments[0].value = arguments[1];", element, str(places))
    
    def enter_location(self, location):
        """
        Saisit le lieu.
        
        Args:
            location: Lieu de l'événement
        """
        try:
            self.type_text(self.LOCATION_INPUT, location)
        except:
            element = self.driver.find_element(*self.LOCATION_INPUT)
            self.driver.execute_script("arguments[0].value = arguments[1];", element, location)
    
    def enter_date_from(self, date):
        """
        Saisit la date de début.
        
        Args:
            date: Date au format YYYY-MM-DD
        """
        try:
            element = self.wait_for_element(self.DATE_FROM_INPUT)
            element.clear()
            element.send_keys(date)
        except:
            element = self.driver.find_element(*self.DATE_FROM_INPUT)
            self.driver.execute_script("arguments[0].value = arguments[1];", element, date)
    
    def enter_date_to(self, date):
        """
        Saisit la date de fin.
        
        Args:
            date: Date au format YYYY-MM-DD
        """
        try:
            element = self.wait_for_element(self.DATE_TO_INPUT)
            element.clear()
            element.send_keys(date)
        except:
            element = self.driver.find_element(*self.DATE_TO_INPUT)
            self.driver.execute_script("arguments[0].value = arguments[1];", element, date)
    
    def upload_image(self, file_path):
        """
        Upload une image.
        
        Args:
            file_path: Chemin vers l'image
        """
        if os.path.exists(file_path):
            self.upload_file(self.IMAGE_INPUT, file_path)
    
    def click_submit(self):
        """Clique sur le bouton de soumission."""
        import time
        from selenium.webdriver.support.ui import WebDriverWait
        from selenium.webdriver.support import expected_conditions as EC
        
        try:
            # Find the submit button
            button = WebDriverWait(self.driver, 5).until(
                EC.presence_of_element_located(self.SUBMIT_BUTTON)
            )
            # Scroll into view
            self.driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", button)
            time.sleep(0.5)
            
            # Try regular click first
            try:
                button.click()
            except:
                # Use JavaScript click as fallback
                self.driver.execute_script("arguments[0].click();", button)
        except:
            # Last resort: find any submit button and click it
            buttons = self.driver.find_elements(By.CSS_SELECTOR, "button[type='submit']")
            if buttons:
                self.driver.execute_script("arguments[0].click();", buttons[0])
            else:
                # Try submitting the form directly
                forms = self.driver.find_elements(By.TAG_NAME, "form")
                if forms:
                    self.driver.execute_script("arguments[0].submit();", forms[0])
    
    def click_back(self):
        """Clique sur le bouton retour."""
        self.click(self.BACK_BUTTON)
    
    # =========================================================================
    # MÉTHODES DE CRÉATION COMBINÉES
    # =========================================================================
    
    def create_event(self, name, price, category_index=1, description="", places=100, 
                     location="", date_from=None, date_to=None, image_path=None):
        """
        Crée un événement complet.
        
        Args:
            name: Nom de l'événement
            price: Prix
            category_index: Index de la catégorie
            description: Description
            places: Nombre de places
            location: Lieu
            date_from: Date de début (YYYY-MM-DD)
            date_to: Date de fin (YYYY-MM-DD)
            image_path: Chemin vers l'image
        """
        import time
        
        print(f"Filling event name: {name}")
        self.enter_event_name(name)
        time.sleep(0.3)
        
        print(f"Selecting category index: {category_index}")
        self.select_category_by_index(category_index)
        time.sleep(0.3)
        
        print(f"Entering price: {price}")
        self.enter_price(price)
        time.sleep(0.3)
        
        if description:
            print(f"Entering description")
            self.enter_description(description)
            time.sleep(0.3)
        if places:
            print(f"Entering places: {places}")
            self.enter_places_available(places)
            time.sleep(0.3)
        if location:
            print(f"Entering location: {location}")
            self.enter_location(location)
            time.sleep(0.3)
        if date_from:
            print(f"Entering date_from: {date_from}")
            self.enter_date_from(date_from)
            time.sleep(0.3)
        if date_to:
            print(f"Entering date_to: {date_to}")
            self.enter_date_to(date_to)
            time.sleep(0.3)
        if image_path:
            print(f"Uploading image: {image_path}")
            self.upload_image(image_path)
            time.sleep(0.3)
        
        print("Clicking submit button")
        self.click_submit()
    
    # =========================================================================
    # MÉTHODES DE VÉRIFICATION
    # =========================================================================
    
    def has_success_message(self):
        """
        Vérifie si un message de succès est affiché.
        
        Returns:
            bool: True si succès
        """
        return self.is_element_visible(self.SUCCESS_MESSAGE)
    
    def get_success_message(self):
        """
        Récupère le message de succès.
        
        Returns:
            str: Message de succès
        """
        try:
            return self.get_text(self.SUCCESS_MESSAGE)
        except:
            return ""
    
    def has_validation_error(self):
        """
        Vérifie si des erreurs de validation sont présentes.
        
        Returns:
            bool: True si erreurs
        """
        return (self.is_element_present(self.ANY_ERROR) or
                self.is_element_present(self.NAME_ERROR) or 
                self.is_element_present(self.CATEGORY_ERROR) or 
                self.is_element_present(self.PRICE_ERROR))
    
    def get_name_error(self):
        """
        Récupère l'erreur du champ nom.
        
        Returns:
            str: Message d'erreur
        """
        try:
            return self.get_text(self.NAME_ERROR)
        except:
            return ""
    
    def is_event_created_successfully(self):
        """
        Vérifie si l'événement a été créé avec succès.
        
        Returns:
            bool: True si création réussie
        """
        import time
        time.sleep(1)
        return self.is_events_list_page() and self.has_success_message()
