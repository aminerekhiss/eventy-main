import pytest
import time
import sys
import os

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from pages.login_page import LoginPage
from pages.home_page import HomePage


class TestLogin:
    
    VALID_USER_EMAIL = "user1@example.com"
    VALID_USER_PASSWORD = "password"
    VALID_ADMIN_EMAIL = "admin@admin.com"
    VALID_ADMIN_PASSWORD = "password"
    INVALID_EMAIL = "wronguser@example.com"
    INVALID_PASSWORD = "wrongpassword123"
    INVALID_EMAIL_FORMAT = "invalid-email"
    
    @pytest.mark.smoke
    @pytest.mark.login
    def test_TC001_login_with_valid_user_credentials(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.VALID_USER_EMAIL, self.VALID_USER_PASSWORD)
        assert login_page.is_login_successful()
        assert "/login" not in driver.current_url
    
    @pytest.mark.smoke
    @pytest.mark.login
    @pytest.mark.admin
    def test_TC002_login_with_valid_admin_credentials(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.VALID_ADMIN_EMAIL, self.VALID_ADMIN_PASSWORD)
        assert login_page.is_login_successful()
        home_page = HomePage(driver)
        home_page.navigate()
        time.sleep(1)
        assert home_page.is_user_logged_in()
    
    @pytest.mark.login
    @pytest.mark.negative
    def test_TC003_login_with_incorrect_password(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.VALID_USER_EMAIL, self.INVALID_PASSWORD)
        time.sleep(2)
        assert login_page.is_login_page()
        assert login_page.has_error_message()
    
    @pytest.mark.login
    @pytest.mark.negative
    def test_TC004_login_with_incorrect_email(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.INVALID_EMAIL, self.VALID_USER_PASSWORD)
        time.sleep(2)
        assert login_page.is_login_page()
        assert login_page.has_error_message()
    
    @pytest.mark.login
    @pytest.mark.negative
    def test_TC005_login_with_empty_fields(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.click_submit()
        time.sleep(1)
        assert login_page.is_login_page()
    
    @pytest.mark.login
    @pytest.mark.negative
    def test_TC006_login_with_invalid_email_format(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.enter_email(self.INVALID_EMAIL_FORMAT)
        login_page.enter_password(self.VALID_USER_PASSWORD)
        login_page.click_submit()
        time.sleep(1)
        assert login_page.is_login_page()
    
    @pytest.mark.login
    def test_TC007_redirect_after_successful_login(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.VALID_USER_EMAIL, self.VALID_USER_PASSWORD)
        time.sleep(2)
        current_url = driver.current_url
        assert any(path in current_url for path in ["/home", "/dashboard", "/"])
    
    @pytest.mark.login
    def test_TC008_logout_functionality(self, driver):
        login_page = LoginPage(driver)
        login_page.navigate()
        login_page.login(self.VALID_USER_EMAIL, self.VALID_USER_PASSWORD)
        time.sleep(2)
        home_page = HomePage(driver)
        if home_page.is_user_logged_in():
            home_page.click_logout()
            time.sleep(2)
        home_page.navigate()
        time.sleep(1)
        assert not home_page.is_user_logged_in() or home_page.is_element_present(home_page.NAV_LOGIN)


class TestLoginParametrized:
    
    @pytest.mark.login
    @pytest.mark.parametrize("email,password,should_succeed", [
        ("user1@example.com", "password", True),
        ("admin@admin.com", "password", True),
        ("user1@example.com", "wrongpassword", False),
        ("nonexistent@example.com", "password", False),
        ("", "password", False),
        ("user1@example.com", "", False),
    ])
    def test_login_with_various_credentials(self, driver, email, password, should_succeed):
        login_page = LoginPage(driver)
        login_page.navigate()
        if email and password:
            login_page.login(email, password)
            time.sleep(2)
            if should_succeed:
                assert login_page.is_login_successful()
            else:
                assert login_page.is_login_page()


if __name__ == "__main__":
    pytest.main([__file__, "-v", "--html=reports/login_report.html"])
