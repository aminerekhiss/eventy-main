import pytest
import time
import sys
import os
from datetime import datetime, timedelta

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
from selenium.common.exceptions import TimeoutException, NoSuchElementException

from pages.login_page import LoginPage
from pages.home_page import HomePage
from pages.book_event_page import BookEventPage
from pages.checkout_page import CheckoutPage
from pages.dashboard_page import DashboardPage
from pages.admin_events_page import AdminEventsPage


class TestCompleteE2EScenarios:
    
    USER_EMAIL = "user1@example.com"
    USER_PASSWORD = "password"
    ADMIN_EMAIL = "admin@admin.com"
    ADMIN_PASSWORD = "password"
    NEW_EVENT_NAME = f"Test Event E2E {datetime.now().strftime('%Y%m%d_%H%M%S')}"
    NEW_EVENT_PRICE = 99
    NEW_EVENT_DESCRIPTION = "Événement créé automatiquement par test E2E"
    NEW_EVENT_PLACES = 100
    NEW_EVENT_LOCATION = "Tunis, Tunisia"
    NEW_EVENT_DATE_FROM = (datetime.now() + timedelta(days=30)).strftime("%Y-%m-%d")
    NEW_EVENT_DATE_TO = (datetime.now() + timedelta(days=31)).strftime("%Y-%m-%d")
    
    def wait_and_click(self, driver, locator, timeout=10):
        try:
            element = WebDriverWait(driver, timeout).until(EC.element_to_be_clickable(locator))
            element.click()
            return True
        except TimeoutException:
            return False
    
    def wait_for_url_change(self, driver, old_url, timeout=10):
        try:
            WebDriverWait(driver, timeout).until(lambda d: d.current_url != old_url)
            return True
        except TimeoutException:
            return False
    
    def logout(self, driver):
        try:
            logout_form = driver.find_elements(By.CSS_SELECTOR, "form[action*='logout']")
            if logout_form:
                logout_button = logout_form[0].find_element(By.CSS_SELECTOR, "button")
                logout_button.click()
                time.sleep(2)
                return True
            logout_links = driver.find_elements(By.CSS_SELECTOR, "a[href*='logout']")
            if logout_links:
                logout_links[0].click()
                time.sleep(2)
                return True
            return False
        except Exception as e:
            print(f"Logout error: {e}")
            return False
    
    def take_screenshot(self, driver, name):
        screenshot_dir = os.path.join(os.path.dirname(os.path.dirname(__file__)), "screenshots")
        os.makedirs(screenshot_dir, exist_ok=True)
        timestamp = datetime.now().strftime("%Y%m%d_%H%M%S")
        filepath = os.path.join(screenshot_dir, f"{name}_{timestamp}.png")
        driver.save_screenshot(filepath)
        return filepath
    
    @pytest.mark.e2e
    @pytest.mark.smoke
    def test_scenario1_user_complete_booking_flow(self, driver):
        print("\n" + "="*60)
        print("SCENARIO 1: User Complete Booking Flow")
        print("="*60)
        
        login_page = LoginPage(driver)
        login_page.navigate()
        time.sleep(1)
        assert login_page.is_login_page()
        
        login_page.login(self.USER_EMAIL, self.USER_PASSWORD)
        time.sleep(2)
        assert login_page.is_login_successful()
        self.take_screenshot(driver, "step1_user_logged_in")
        
        book_page = BookEventPage(driver)
        book_page.navigate_to_event(1)
        time.sleep(2)
        
        if not book_page.is_book_event_page():
            driver.get(f"{book_page.BASE_URL}/")
            time.sleep(2)
            book_links = driver.find_elements(By.CSS_SELECTOR, "a[href*='bookevent']")
            if book_links:
                book_links[0].click()
                time.sleep(2)
        
        if book_page.is_book_event_page():
            self.take_screenshot(driver, "step2_event_page")
            book_page.enter_number_of_people(2)
            book_page.click_book_now()
            time.sleep(3)
            self.take_screenshot(driver, "step3_after_booking")
            
            current_url = driver.current_url
            if "/checkout" in current_url:
                checkout_page = CheckoutPage(driver)
                try:
                    checkout_page.click_confirm()
                    time.sleep(3)
                    self.take_screenshot(driver, "step4_checkout_confirmed")
                except:
                    pass
        
        home_page = HomePage(driver)
        home_page.navigate()
        time.sleep(2)
        
        if home_page.is_user_logged_in():
            self.logout(driver)
            time.sleep(2)
        
        self.take_screenshot(driver, "step5_logged_out")
        print("SCENARIO 1 COMPLETED")
    
    @pytest.mark.e2e
    @pytest.mark.admin
    def test_scenario2_admin_add_event_flow(self, driver):
        print("\n" + "="*60)
        print("SCENARIO 2: Admin Add Event Flow")
        print("="*60)
        
        login_page = LoginPage(driver)
        login_page.navigate()
        time.sleep(1)
        assert login_page.is_login_page()
        
        login_page.login(self.ADMIN_EMAIL, self.ADMIN_PASSWORD)
        time.sleep(2)
        assert login_page.is_login_successful()
        self.take_screenshot(driver, "admin_step1_logged_in")
        
        events_page = AdminEventsPage(driver)
        events_page.navigate()
        time.sleep(2)
        
        if events_page.is_events_list_page():
            initial_count = events_page.get_event_count()
            self.take_screenshot(driver, "admin_step2_events_list")
            
            events_page.click_create_event()
            time.sleep(2)
            
            if events_page.is_create_page():
                unique_event_name = f"E2E Test Event {datetime.now().strftime('%H%M%S')}"
                events_page.enter_event_name(unique_event_name)
                events_page.enter_price(self.NEW_EVENT_PRICE)
                
                try:
                    events_page.select_category_by_index(1)
                except:
                    pass
                
                events_page.enter_description(self.NEW_EVENT_DESCRIPTION)
                events_page.enter_places_available(self.NEW_EVENT_PLACES)
                events_page.enter_location(self.NEW_EVENT_LOCATION)
                events_page.enter_date_from(self.NEW_EVENT_DATE_FROM)
                events_page.enter_date_to(self.NEW_EVENT_DATE_TO)
                
                self.take_screenshot(driver, "admin_step3_form_filled")
                events_page.click_submit()
                time.sleep(3)
                
                if events_page.is_events_list_page():
                    self.take_screenshot(driver, "admin_step4_event_created")
        
        home_page = HomePage(driver)
        home_page.navigate()
        time.sleep(2)
        self.logout(driver)
        time.sleep(2)
        self.take_screenshot(driver, "admin_step5_logged_out")
        print("SCENARIO 2 COMPLETED")
if __name__ == "__main__":
    pytest.main([__file__, "-v", "-s", "--html=reports/e2e_report.html", "--self-contained-html"])
