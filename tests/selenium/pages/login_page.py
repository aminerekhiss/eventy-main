"""
===============================================================================
EVENTY - Login Page Object
===============================================================================
Module: Test et Qualité Logiciel
Description: Page Object pour la page de connexion
Auteur: Equipe de Test
Date: Janvier 2026

Technique de test: Boîte noire - Partitionnement en classes d'équivalence
===============================================================================
"""

from selenium.webdriver.common.by import By
from pages.base_page import BasePage


class LoginPage(BasePage):
    """
    Page Object pour la page de connexion (/login).
    
    Cette classe encapsule toutes les interactions possibles
    avec la page de connexion de l'application Eventy.
    
    Éléments de la page:
    - Champ email
    - Champ mot de passe
    - Bouton de connexion
    - Liens vers inscription et récupération de mot de passe
    - Messages d'erreur
    """
    
    # =========================================================================
    # LOCATORS (Sélecteurs CSS/XPath)
    # =========================================================================
    
    # Champs de formulaire
    EMAIL_INPUT = (By.CSS_SELECTOR, "input[name='email']")
    PASSWORD_INPUT = (By.CSS_SELECTOR, "input[name='password']")
    SUBMIT_BUTTON = (By.CSS_SELECTOR, "button[type='submit']")
    
    # Messages d'erreur
    EMAIL_ERROR = (By.CSS_SELECTOR, "input[name='email'] + p.text-red-500, input[name='email'] ~ p.text-red-500")
    PASSWORD_ERROR = (By.CSS_SELECTOR, "input[name='password'] + p.text-red-500, input[name='password'] ~ p.text-red-500")
    GENERAL_ERROR = (By.CSS_SELECTOR, ".text-red-500, .text-red-600")
    
    # Liens
    REGISTER_LINK = (By.CSS_SELECTOR, "a[href*='register']")
    FORGOT_PASSWORD_LINK = (By.CSS_SELECTOR, "a[href*='forgot-password']")
    
    # Éléments de la page
    PAGE_TITLE = (By.CSS_SELECTOR, "h1")
    LOGIN_FORM = (By.CSS_SELECTOR, "form[action*='login']")
    
    # =========================================================================
    # URL DE LA PAGE
    # =========================================================================
    
    PAGE_URL = "/login"
    
    # =========================================================================
    # MÉTHODES DE NAVIGATION
    # =========================================================================
    
    def navigate(self):
        """
        Navigue vers la page de connexion.
        """
        super().navigate(self.PAGE_URL)
    
    def is_login_page(self):
        """
        Vérifie si nous sommes sur la page de connexion.
        
        Returns:
            bool: True si la page de connexion est affichée
        """
        return "/login" in self.get_current_url() and self.is_element_present(self.LOGIN_FORM)
    
    # =========================================================================
    # MÉTHODES D'INTERACTION
    # =========================================================================
    
    def enter_email(self, email):
        """
        Saisit l'email dans le champ correspondant.
        
        Args:
            email: Adresse email à saisir
        """
        self.type_text(self.EMAIL_INPUT, email)
    
    def enter_password(self, password):
        """
        Saisit le mot de passe dans le champ correspondant.
        
        Args:
            password: Mot de passe à saisir
        """
        self.type_text(self.PASSWORD_INPUT, password)
    
    def click_submit(self):
        """
        Clique sur le bouton de connexion.
        """
        self.click(self.SUBMIT_BUTTON)
    
    def click_register_link(self):
        """
        Clique sur le lien d'inscription.
        """
        self.click(self.REGISTER_LINK)
    
    def click_forgot_password_link(self):
        """
        Clique sur le lien "Mot de passe oublié".
        """
        self.click(self.FORGOT_PASSWORD_LINK)
    
    # =========================================================================
    # MÉTHODES DE LOGIN COMBINÉES
    # =========================================================================
    
    def login(self, email, password):
        """
        Effectue une tentative de connexion complète.
        
        Args:
            email: Adresse email
            password: Mot de passe
            
        Cette méthode combine:
        1. Saisie de l'email
        2. Saisie du mot de passe
        3. Clic sur le bouton de connexion
        """
        self.enter_email(email)
        self.enter_password(password)
        self.click_submit()
    
    def login_as_user(self):
        """
        Connecte avec les identifiants utilisateur par défaut.
        
        Utilise: user1@example.com / password
        """
        self.login("user1@example.com", "password")
    
    def login_as_admin(self):
        """
        Connecte avec les identifiants admin par défaut.
        
        Utilise: admin@admin.com / password
        """
        self.login("admin@admin.com", "password")
    
    # =========================================================================
    # MÉTHODES DE VÉRIFICATION
    # =========================================================================
    
    def get_email_error(self):
        """
        Récupère le message d'erreur du champ email.
        
        Returns:
            str: Message d'erreur ou chaîne vide
        """
        try:
            return self.get_text(self.EMAIL_ERROR)
        except:
            return ""
    
    def get_password_error(self):
        """
        Récupère le message d'erreur du champ mot de passe.
        
        Returns:
            str: Message d'erreur ou chaîne vide
        """
        try:
            return self.get_text(self.PASSWORD_ERROR)
        except:
            return ""
    
    def has_error_message(self):
        """
        Vérifie si un message d'erreur est affiché.
        
        Returns:
            bool: True si une erreur est visible
        """
        return self.is_element_visible(self.GENERAL_ERROR)
    
    def get_error_messages(self):
        """
        Récupère tous les messages d'erreur.
        
        Returns:
            list: Liste des messages d'erreur
        """
        errors = []
        elements = self.find_elements(self.GENERAL_ERROR)
        for element in elements:
            if element.text:
                errors.append(element.text)
        return errors
    
    def is_login_successful(self):
        """
        Vérifie si la connexion a réussi.
        
        La connexion est réussie si:
        - L'URL ne contient plus "/login"
        - Ou si nous sommes redirigés vers la page d'accueil
        
        Returns:
            bool: True si la connexion a réussi
        """
        import time
        time.sleep(2)  # Attendre la redirection
        current_url = self.get_current_url()
        return "/login" not in current_url
    
    def is_email_field_highlighted(self):
        """
        Vérifie si le champ email est mis en évidence (erreur).
        
        Returns:
            bool: True si le champ a une bordure rouge
        """
        element = self.find_element(self.EMAIL_INPUT)
        classes = element.get_attribute("class")
        return "border-red" in classes
    
    def is_password_field_highlighted(self):
        """
        Vérifie si le champ mot de passe est mis en évidence (erreur).
        
        Returns:
            bool: True si le champ a une bordure rouge
        """
        element = self.find_element(self.PASSWORD_INPUT)
        classes = element.get_attribute("class")
        return "border-red" in classes
    
    # =========================================================================
    # MÉTHODES DE VALIDATION DES DONNÉES DE TEST
    # =========================================================================
    
    def clear_form(self):
        """
        Efface tous les champs du formulaire.
        """
        email_element = self.find_element(self.EMAIL_INPUT)
        password_element = self.find_element(self.PASSWORD_INPUT)
        email_element.clear()
        password_element.clear()
    
    def get_email_value(self):
        """
        Récupère la valeur actuelle du champ email.
        
        Returns:
            str: Valeur du champ email
        """
        return self.get_attribute(self.EMAIL_INPUT, "value")
    
    def get_password_value(self):
        """
        Récupère la valeur actuelle du champ mot de passe.
        
        Returns:
            str: Valeur du champ password
        """
        return self.get_attribute(self.PASSWORD_INPUT, "value")
