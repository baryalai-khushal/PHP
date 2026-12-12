# Lecture 07 requirements

Source: Lecture 07.pptx

## Slide 71: Lab01_CreateDatabase

- Start MySQL/MariaDB.
- Open phpMyAdmin or MySQL client.
- Create database webdev2.
- Use utf8mb4.
- Create students table.
- Inspect the table structure.

## Slide 72: Lab02_SqlInsert

- Insert at least five students using SQL.
- Use different names and emails.
- Verify records through phpMyAdmin.
- Attempt a duplicate email and observe the UNIQUE constraint.

## Slide 73: Lab03_PdoConnection

- Create a database.php file.
- Build a PDO DSN.
- Enable exception mode.
- Connect to MySQL.
- Display a safe success/failure message.

## Slide 74: Lab04_RegistrationForm

- Create name, email and phone fields.
- Submit with POST.
- Trim input.
- Validate required fields.
- Validate email.
- Display validation errors.

## Slide 75: Lab05_PreparedInsert

- Prepare an INSERT statement.
- Use named placeholders.
- Execute using validated form data.
- Display a success message.
- Verify the inserted record in MySQL.

## Slide 76: Lab06_LastInsertId

- Insert a student.
- Call lastInsertId().
- Display the generated ID.
- Explain why the application may need this ID.

## Slide 77: Lab07_OopDatabase

- Create a Database class.
- Add connect(): PDO.
- Move connection logic into the class.
- Create a StudentRepository.
- Inject PDO through the constructor.
- Add create() to the repository.

## Slide 78: Lab08_SecurityReview

- Find an unsafe SQL concatenation example.
- Rewrite it using a prepared statement.
- Remove raw error output.
- Identify where credentials should be stored.
- Explain least privilege.
- Test invalid and duplicate form data.

## Slide 79: MiniProject_StudentRegistration

- Create a MySQL database and students table.
- Build a PHP registration form.
- Fields: name, email, phone and department.
- Validate all input server-side.
- Use PDO.
- Use prepared statements.
- Prevent duplicate emails using a UNIQUE constraint.
- Insert valid records.
- Display a clear success/error message.
- Retrieve and show the generated student ID.
- Organize connection logic separately.
- Optionally use Database and StudentRepository classes from Lecture 6.
- Do not display database credentials or raw SQL errors.

## Slide 85: Assignment

- Build a PHP Employee Registration application.
- Create employees table in MySQL.
- Fields: id, full_name, email, phone, position, salary and created_at.
- Choose suitable data types.
- Make email unique.
- Create a POST form.
- Validate all fields server-side.
- Salary must be numeric and non-negative.
- Connect using PDO.
- Use prepared statements.
- Insert valid employees.
- Display the generated employee ID.
- Handle duplicate email safely.
- Organize database code separately.
- Submit SQL file, PHP source code and screenshots.
