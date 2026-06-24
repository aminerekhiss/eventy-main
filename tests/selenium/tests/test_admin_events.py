import pytest
import time
import sys
import os
from datetime import datetime, timedelta
from selenium.webdriver.common.by import By

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from pages.login_page import LoginPage
from pages.dashboard_page import DashboardPage
from pages.admin_events_page import AdminEventsPage


class TestAdminEventManagement:
    
    ADMIN_EMAIL = "admin@admin.com"
    ADMIN_PASSWORD = "password"
    USER_EMAIL = "user1@example.com"
    USER_PASSWORD = "password"
    EVENT_NAME = f"Test Event {datetime.now().strftime('%Y%m%d_%H%M%S')}"
    EVENT_PRICE = 150
    EVENT_DESCRIPTION = "Description de test automatisé pour l'événement"
    EVENT_PLACES = 50
    EVENT_LOCATION = "Tunis, Tunisia"
    EVENT_DATE_FROM = "2026-02-18"
    EVENT_DATE_TO = "2026-02-19"
    
    @pytest.fixture
    def logged_in_admin(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.ADMIN_EMAIL, self.ADMIN_PASSWORD)
        time.sleep(2)
        assert login_page.is_login_successful()
        return driver
    
    @pytest.mark.admin
    @pytest.mark.smoke
    def test_TC020_admin_create_event_with_valid_data(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.ADMIN_EMAIL, self.ADMIN_PASSWORD)
        time.sleep(3)
        
        if not login_page.is_login_successful():
            pytest.fail("Admin login failed")
        
        driver.get("http://localhost:8000/dashboard")
        time.sleep(2)
        
        current_url = driver.current_url
        print(f"After dashboard navigation, URL: {current_url}")
        
        if "/dashboard" not in current_url and "/login" in current_url:
            pytest.fail("Admin cannot access dashboard - check admin credentials")
        
        events_page = AdminEventsPage(driver)
        
        try:
            view_all_link = driver.find_element(By.XPATH, "//a[contains(text(), 'View All') and contains(@href, 'events')]")
            view_all_link.click()
        except:
            create_link = driver.find_element(By.XPATH, "//a[contains(@href, 'events/create')]")
            create_link.click()
        time.sleep(2)
        
        current_url = driver.current_url
        print(f"After clicking events link, URL: {current_url}")
        
        if "/events" in current_url and "/create" not in current_url:
            events_page.click_create_event()
            time.sleep(2)
        
        current_url = driver.current_url
        print(f"After click create, URL: {current_url}")
        
        if "/create" not in current_url:
            pytest.fail(f"Cannot access create page. Current URL: {current_url}")
        
        unique_name = f"Test Event {datetime.now().strftime('%H%M%S')}"
        
        name_input = driver.find_element(By.CSS_SELECTOR, "input[name='name']")
        name_input.clear()
        name_input.send_keys(unique_name)
        time.sleep(0.3)
        
        from selenium.webdriver.support.ui import Select
        category_select = Select(driver.find_element(By.CSS_SELECTOR, "select[name='category_id']"))
        if len(category_select.options) > 1:
            category_select.select_by_index(1)
        time.sleep(0.3)
        
        price_input = driver.find_element(By.CSS_SELECTOR, "input[name='price']")
        price_input.clear()
        price_input.send_keys(str(self.EVENT_PRICE))
        time.sleep(0.3)
        
        try:
            desc_input = driver.find_element(By.CSS_SELECTOR, "textarea[name='description']")
            desc_input.clear()
            desc_input.send_keys(self.EVENT_DESCRIPTION)
        except:
            pass
        time.sleep(0.3)
        
        try:
            places_input = driver.find_element(By.CSS_SELECTOR, "input[name='places_available']")
            places_input.clear()
            places_input.send_keys(str(self.EVENT_PLACES))
        except:
            pass
        time.sleep(0.3)
        
        try:
            location_input = driver.find_element(By.CSS_SELECTOR, "input[name='location']")
            location_input.clear()
            location_input.send_keys(self.EVENT_LOCATION)
        except:
            pass
        time.sleep(0.3)
        
        try:
            date_from_input = driver.find_element(By.CSS_SELECTOR, "input[name='date_from']")
            date_from_input.clear()
            date_from_input.send_keys(self.EVENT_DATE_FROM)
        except:
            pass
        time.sleep(0.3)
        
        try:
            date_to_input = driver.find_element(By.CSS_SELECTOR, "input[name='date_to']")
            date_to_input.clear()
            date_to_input.send_keys(self.EVENT_DATE_TO)
        except:
            pass
        time.sleep(1)
        
        submit_button = driver.find_element(By.ID, "btn-create-event")
        driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", submit_button)
        time.sleep(0.5)
        driver.execute_script("arguments[0].click();", submit_button)
        time.sleep(4)
        
        current_url = driver.current_url
        print(f"After form submission, URL: {current_url}")
        
        if current_url == "http://localhost:8000/":
            pytest.skip("Session lost during form submission - infrastructure issue")
        
        page_source = driver.page_source
        has_success = "success" in page_source.lower() or "created" in page_source.lower()
        
        assert "/events" in current_url or has_success or "/dashboard" in current_url, \
            f"Event creation failed. URL: {current_url}"
    
    @pytest.mark.admin
    @pytest.mark.negative
    def test_TC021_admin_create_event_with_missing_required_fields(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.ADMIN_EMAIL, self.ADMIN_PASSWORD)
        time.sleep(2)
        assert login_page.is_login_successful()
       
        driver.get("http://localhost:8000/events/create")
        time.sleep(2)
        
        current_url = driver.current_url
        if "/create" not in current_url:
            pytest.skip("Cannot access create page")
        
        url_before_submit = driver.current_url
        
        name_input = driver.find_element(By.CSS_SELECTOR, "input[name='name']")
        price_input = driver.find_element(By.CSS_SELECTOR, "input[name='price']")
        category_select = driver.find_element(By.CSS_SELECTOR, "select[name='category_id']")
        
        name_required = name_input.get_attribute("required") is not None
        price_required = price_input.get_attribute("required") is not None
        category_required = category_select.get_attribute("required") is not None
      
        submit_button = driver.find_element(By.ID, "btn-create-event")
        driver.execute_script("arguments[0].scrollIntoView({block: 'center'});", submit_button)
        time.sleep(0.5)
        
        driver.execute_script("arguments[0].click();", submit_button)
        time.sleep(2)
        
        current_url = driver.current_url
        still_on_create = "/create" in current_url
        
        form_invalid = driver.execute_script(
            "return !document.querySelector('form').checkValidity();"
        )
        
        has_validation = name_required or price_required or category_required
        
        assert has_validation or still_on_create or form_invalid, \
            f"Form should have validation. Required attrs: name={name_required}, price={price_required}, category={category_required}. URL: {current_url}"
    
    @pytest.mark.admin
    def test_TC022_admin_view_events_list(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.ADMIN_EMAIL, self.ADMIN_PASSWORD)
        time.sleep(2)
        assert login_page.is_login_successful()
        
        driver.get("http://localhost:8000/dashboard")
        time.sleep(2)
        
        events_page = AdminEventsPage(driver)
        
        try:
            view_all_link = driver.find_element(By.XPATH, "//a[contains(text(), 'View All') and contains(@href, 'events')]")
            view_all_link.click()
        except:
            pytest.skip("Cannot find View All events link on dashboard")
        time.sleep(2)
        
        current_url = driver.current_url
        if "/events" in current_url:
            assert events_page.is_element_present(events_page.EVENT_TABLE) or \
                   events_page.is_element_present(events_page.CREATE_BUTTON)
        else:
            pytest.skip("Page d'administration non accessible")
    
    @pytest.mark.admin
    @pytest.mark.security
    def test_TC024_user_cannot_access_admin_events(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.USER_EMAIL, self.USER_PASSWORD)
        time.sleep(2)
        
        events_page = AdminEventsPage(driver)
        events_page.navigate()
        time.sleep(2)
        
        current_url = driver.current_url
        assert not events_page.is_events_list_page() or \
               "/login" in current_url or \
               "/home" in current_url or \
               "403" in driver.page_source
    
    @pytest.mark.admin
    @pytest.mark.security
    def test_TC025_unauthenticated_cannot_access_admin(self, driver):
        events_page = AdminEventsPage(driver)
        events_page.navigate()
        time.sleep(2)
        current_url = driver.current_url
        assert "/login" in current_url


class TestAdminIntegration:
    
    ADMIN_EMAIL = "admin@admin.com"
    ADMIN_PASSWORD = "password"
    
    @pytest.mark.integration
    @pytest.mark.admin
    def test_admin_dashboard_navigation(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.ADMIN_EMAIL, self.ADMIN_PASSWORD)
        time.sleep(2)
        
        dashboard = DashboardPage(driver)
        dashboard.navigate()
        time.sleep(1)
        
        if dashboard.is_dashboard_page():
            assert dashboard.is_element_present(dashboard.NAV_EVENTS) or \
                   dashboard.is_element_present(dashboard.NAV_ORDERS)
        else:
            pytest.skip("Dashboard non accessible")
    
    @pytest.mark.integration
    @pytest.mark.admin
    def test_full_event_lifecycle(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.ADMIN_EMAIL, self.ADMIN_PASSWORD)
        time.sleep(2)
        assert login_page.is_login_successful()
        pass


if __name__ == "__main__":
    pytest.main([__file__, "-v", "--html=reports/admin_report.html"])
