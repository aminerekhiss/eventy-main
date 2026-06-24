"""
===============================================================================
EVENTY - Utilitaires de Test
===============================================================================
Module: Test et Qualité Logiciel
Description: Fonctions utilitaires pour les tests
Auteur: Equipe de Test
Date: Janvier 2026
===============================================================================
"""

import os
import random
import string
from datetime import datetime, timedelta


class TestDataGenerator:
    """
    Générateur de données de test.
    
    Utilise la technique de génération de données aléatoires
    pour créer des jeux de données variés.
    """
    
    @staticmethod
    def random_string(length=10):
        """
        Génère une chaîne aléatoire.
        
        Args:
            length: Longueur de la chaîne
            
        Returns:
            str: Chaîne aléatoire
        """
        return ''.join(random.choices(string.ascii_letters, k=length))
    
    @staticmethod
    def random_email():
        """
        Génère un email aléatoire.
        
        Returns:
            str: Email aléatoire
        """
        return f"test_{TestDataGenerator.random_string(8)}@example.com"
    
    @staticmethod
    def random_phone():
        """
        Génère un numéro de téléphone tunisien aléatoire.
        
        Returns:
            str: Numéro au format +216XXXXXXXX
        """
        return f"+216{''.join(random.choices(string.digits, k=8))}"
    
    @staticmethod
    def random_event_name():
        """
        Génère un nom d'événement aléatoire.
        
        Returns:
            str: Nom d'événement
        """
        prefixes = ["Festival", "Concert", "Conférence", "Séminaire", "Workshop"]
        suffixes = ["2026", "International", "Premium", "Special"]
        return f"{random.choice(prefixes)} {TestDataGenerator.random_string(5)} {random.choice(suffixes)}"
    
    @staticmethod
    def future_date(days_from_now=30):
        """
        Génère une date future.
        
        Args:
            days_from_now: Nombre de jours dans le futur
            
        Returns:
            str: Date au format YYYY-MM-DD
        """
        future = datetime.now() + timedelta(days=days_from_now)
        return future.strftime("%Y-%m-%d")
    
    @staticmethod
    def random_price(min_price=10, max_price=500):
        """
        Génère un prix aléatoire.
        
        Args:
            min_price: Prix minimum
            max_price: Prix maximum
            
        Returns:
            int: Prix aléatoire
        """
        return random.randint(min_price, max_price)


class TestReporter:
    """
    Classe pour la génération de rapports de test personnalisés.
    """
    
    def __init__(self, report_dir="reports"):
        """
        Initialise le reporter.
        
        Args:
            report_dir: Répertoire des rapports
        """
        self.report_dir = report_dir
        os.makedirs(report_dir, exist_ok=True)
        self.results = []
    
    def add_result(self, test_name, status, duration, message=""):
        """
        Ajoute un résultat de test.
        
        Args:
            test_name: Nom du test
            status: Statut (PASS, FAIL, SKIP)
            duration: Durée en secondes
            message: Message optionnel
        """
        self.results.append({
            "test_name": test_name,
            "status": status,
            "duration": duration,
            "message": message,
            "timestamp": datetime.now().isoformat()
        })
    
    def generate_summary(self):
        """
        Génère un résumé des résultats.
        
        Returns:
            dict: Statistiques des tests
        """
        total = len(self.results)
        passed = sum(1 for r in self.results if r["status"] == "PASS")
        failed = sum(1 for r in self.results if r["status"] == "FAIL")
        skipped = sum(1 for r in self.results if r["status"] == "SKIP")
        
        return {
            "total": total,
            "passed": passed,
            "failed": failed,
            "skipped": skipped,
            "pass_rate": (passed / total * 100) if total > 0 else 0
        }
    
    def save_report(self, filename="test_results.txt"):
        """
        Sauvegarde le rapport dans un fichier.
        
        Args:
            filename: Nom du fichier de rapport
        """
        filepath = os.path.join(self.report_dir, filename)
        summary = self.generate_summary()
        
        with open(filepath, "w", encoding="utf-8") as f:
            f.write("=" * 60 + "\n")
            f.write("EVENTY - RAPPORT DE TESTS AUTOMATISÉS\n")
            f.write("=" * 60 + "\n\n")
            
            f.write(f"Date: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}\n\n")
            
            f.write("RÉSUMÉ\n")
            f.write("-" * 40 + "\n")
            f.write(f"Total des tests: {summary['total']}\n")
            f.write(f"Réussis: {summary['passed']}\n")
            f.write(f"Échoués: {summary['failed']}\n")
            f.write(f"Ignorés: {summary['skipped']}\n")
            f.write(f"Taux de réussite: {summary['pass_rate']:.1f}%\n\n")
            
            f.write("DÉTAILS\n")
            f.write("-" * 40 + "\n")
            for result in self.results:
                status_icon = "✓" if result["status"] == "PASS" else "✗" if result["status"] == "FAIL" else "○"
                f.write(f"{status_icon} {result['test_name']} [{result['status']}] ({result['duration']:.2f}s)\n")
                if result["message"]:
                    f.write(f"   └─ {result['message']}\n")
        
        return filepath


# =============================================================================
# CONSTANTES DE TEST
# =============================================================================

class TestConstants:
    """Constantes utilisées dans les tests."""
    
    # URLs
    BASE_URL = "http://localhost:8000"
    LOGIN_URL = f"{BASE_URL}/login"
    REGISTER_URL = f"{BASE_URL}/register"
    DASHBOARD_URL = f"{BASE_URL}/dashboard"
    
    # Identifiants de test
    TEST_USER_EMAIL = "user1@example.com"
    TEST_USER_PASSWORD = "password"
    TEST_ADMIN_EMAIL = "admin@admin.com"
    TEST_ADMIN_PASSWORD = "password"
    
    # Timeouts
    IMPLICIT_WAIT = 10
    EXPLICIT_WAIT = 15
    PAGE_LOAD_TIMEOUT = 30
    
    # Messages attendus
    LOGIN_ERROR_MESSAGE = "These credentials do not match our records"
    SUCCESS_MESSAGE_PATTERNS = ["success", "réussi", "créé", "confirmé"]
