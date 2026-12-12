# Lecture 10 requirements

Source: Lecture_10.pptx

## Slide 76: Lab01_Sessions

- Start a session.
- Store name and department.
- Open another page.
- Read the same session values.
- Update one value.
- Remove one value.

## Slide 77: Lab02_Cookies

- Create a language cookie.
- Read it on another request.
- Change the value.
- Set an expiration time.
- Delete the cookie.
- Discuss Secure, HttpOnly and SameSite.

## Slide 78: Lab03_UsersTable

- Create the users table.
- Add unique email.
- Use VARCHAR(255) for password hash.
- Add a role column.
- Insert one test user using a properly generated password hash.

## Slide 79: Lab04_Registration

- Create registration form.
- Validate name/email/password.
- Confirm password.
- Hash with password_hash().
- Insert using PDO prepared statement.
- Handle duplicate email.

## Slide 80: Lab05_Login

- Create login form.
- Find user by email.
- Verify password.
- Regenerate session ID.
- Store user identity in session.
- Redirect to dashboard.
- Use generic invalid-credential message.

## Slide 81: Lab06_ProtectedDashboard

- Create dashboard.php.
- Require authenticated session.
- Display logged-in user's name.
- Redirect guests to login.
- Add a logout link/form.

## Slide 82: Lab07_LogoutTimeout

- Clear session data.
- Destroy the session.
- Redirect to login.
- Implement a short inactivity timeout for testing.
- Verify that expired sessions cannot access the dashboard.

## Slide 83: Lab08_AuthorizationCsrf

- Add admin and user roles.
- Protect one admin-only page.
- Return HTTP 403 for unauthorized users.
- Generate a CSRF token.
- Protect one state-changing form.
- Verify valid and invalid tokens.

## Slide 84: MiniProject_StudentPortal

- Create user registration.
- Hash passwords securely.
- Create login and logout.
- Create protected dashboard.
- Show the logged-in user's name and role.
- Protect Student CRUD pages.
- Allow admin to create/update/delete students.
- Allow normal user to view only.
- Regenerate session ID after login.
- Implement inactivity timeout.
- Add CSRF protection to state-changing forms.
- Use secure session/cookie settings appropriate to the environment.
- Use PDO prepared statements.
- Handle errors using Week 9 techniques.
- Document authentication and authorization flow.

## Slide 90: Assignment

- Extend the Employee CRUD system with user authentication.
- Create users table with name, email, password and role.
- Build registration with validation and password hashing.
- Build login using password_verify().
- Regenerate session ID after login.
- Create a protected dashboard.
- Restrict Employee CRUD to authenticated users.
- Allow only admin to delete employees.
- Implement logout.
- Implement a 30-minute inactivity timeout.
- Protect state-changing forms with CSRF tokens.
- Use PDO prepared statements.
- Apply Week 9 error handling and logging.
- Submit SQL file, PHP source code, screenshots and an authentication-flow diagram.
