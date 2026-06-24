"""
===============================================================================
EVENTY - Tests de Performance avec Locust
===============================================================================
Module: Test et Qualité Logiciel
Description: Tests de performance et charge
Auteur: Equipe de Test
Date: Janvier 2026

Type de test: Tests Non Fonctionnels - Performance
Outil: Locust

Utilisation:
    locust -f tests/performance/locustfile.py --host=http://localhost:8000
===============================================================================
"""

from locust import HttpUser, task, between


class EventyUser(HttpUser):
    """
    Simulateur d'utilisateur pour tests de charge.
    
    Simule le comportement d'un utilisateur typique:
    - Visite de la page d'accueil
    - Navigation vers les événements
    - Connexion
    """
    
    # Temps d'attente entre les requêtes (1-3 secondes)
    wait_time = between(1, 3)
    
    def on_start(self):
        """Appelé quand un utilisateur simulé démarre."""
        pass
    
    @task(3)
    def view_homepage(self):
        """
        Tâche principale: Visiter la page d'accueil
        Poids: 3 (fréquent)
        """
        self.client.get("/")
    
    @task(2)
    def view_about(self):
        """
        Visiter la page À propos
        Poids: 2
        """
        self.client.get("/about")
    
    @task(2)
    def view_contact(self):
        """
        Visiter la page Contact
        Poids: 2
        """
        self.client.get("/contact")
    
    @task(1)
    def view_search(self):
        """
        Effectuer une recherche
        Poids: 1
        """
        self.client.get("/search?q=event")
    
    @task(1)
    def login_attempt(self):
        """
        Tenter une connexion
        Poids: 1
        """
        # Récupérer la page de login pour obtenir le token CSRF
        response = self.client.get("/login")
        
        # Note: Pour un test complet, il faudrait extraire le token CSRF
        # et effectuer un vrai POST de connexion


class AdminUser(HttpUser):
    """
    Simulateur d'utilisateur admin pour tests de charge.
    """
    
    wait_time = between(2, 5)
    
    @task
    def view_dashboard(self):
        """Tenter de voir le dashboard."""
        self.client.get("/dashboard")
