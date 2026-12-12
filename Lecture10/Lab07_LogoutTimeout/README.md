# Logout and timeout

Login through login.php and open dashboard.php. Logout sends a POST with a CSRF token, clears session data, deletes the session cookie and destroys the session. Reopening the dashboard redirects to login.

The application uses 1,800 seconds of inactivity. For a short test, set the last_activity value to time() - 1801 in an isolated test session, then request the dashboard. See tests/integration.py for this scenario.
