"""
===============================================================================
EVENTY - Package d'initialisation des Page Objects
===============================================================================
Module: Test et Qualité Logiciel
Description: Exporte tous les Page Objects pour une importation facile
Auteur: Equipe de Test
Date: Janvier 2026
===============================================================================
"""

from pages.base_page import BasePage
from pages.login_page import LoginPage
from pages.home_page import HomePage
from pages.book_event_page import BookEventPage
from pages.dashboard_page import DashboardPage
from pages.admin_events_page import AdminEventsPage
from pages.checkout_page import CheckoutPage

__all__ = [
    'BasePage',
    'LoginPage',
    'HomePage',
    'BookEventPage',
    'DashboardPage',
    'AdminEventsPage',
    'CheckoutPage'
]
