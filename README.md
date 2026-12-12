# PHP semester homework

Web Development II, fifth semester. The 117 exercises are organized by lecture, with a separate folder for each practical lab, mini project and homework assignment. Each lecture's requirements.md maps the work to the source slide numbers. Each exercise includes a screenshots/output.png preview.

## Run locally

Requirements: PHP 8.2 or later, PDO MySQL, Fileinfo and MySQL/MariaDB. XAMPP includes these components.

From this folder:

```powershell
& C:\xampp\php\php.exe -S 127.0.0.1:8080 -t . router.php
```

Open http://127.0.0.1:8080/. Lectures 1–6 do not need a database. Writable runtime files go in storage/ or a lab's data/ directory. The original Lecture01 and Lecture06 exercises are preserved in Original/.

## Database setup for lectures 7–12

Start MySQL in XAMPP. Import database/schema.sql through phpMyAdmin or the MySQL client, then import database/seed.sql for 35 sample students and employees. Individual database exercises also include schema.sql. Import the schema once; the later applications extend the same tables.

Copy config/local.example.php to config/local.php if your connection settings differ. You may also set DB_HOST, DB_PORT, DB_NAME, DB_USER and DB_PASSWORD. Do not commit local credentials.

For an administrator, run this in PowerShell using a password you choose:

```powershell
$env:HOMEWORK_USER_PASSWORD = 'choose-a-local-password'
& C:\xampp\php\php.exe tools/create-user.php 'Baryalai' 'baryalai@example.com' admin
Remove-Item Env:\HOMEWORK_USER_PASSWORD
```

Web registration always creates a normal user. Lecture 10 onward requires login. Student writes require admin; employee deletion requires admin. All mutation forms use CSRF tokens. Sessions expire after 30 minutes of inactivity.

## Structure

| Lecture | Subject |
| --- | --- |
| 01 | Environment, variables, operators and conditions |
| 02 | Loops, functions and scope |
| 03 | GET/POST forms and validation |
| 04 | File handling and validated uploads |
| 05 | Dates, Asia/Kabul time zone and booking |
| 06 | Classes, inheritance, interfaces and product management |
| 07 | PDO MySQL registration |
| 08 | Student and employee CRUD |
| 09 | Exceptions, logging and contact forms |
| 10 | Sessions, cookies, authentication and authorization |
| 11 | Pagination, searching and sorting |
| 12 | LIKE and FULLTEXT search |

Database labs reuse shared/Database.php, shared/RecordRepository.php and shared/management.php. Each lab has its own entry points and settings. This keeps validation and fixes consistent across the later extensions. Run examples from the complete repository; do not copy a single lab without shared/ and config/.

## Uploads and email

Upload files are stored under storage/ with random filenames, extension/content validation and application size limits. No uploaded file is executed. Keep PHP upload_max_filesize and post_max_size above 3 MB to test the document manager's full limit. Logs and uploaded files are ignored by Git.

Contact forms validate inputs and use PHP mail(). Set MAIL_TO and MAIL_FROM to valid addresses and configure a working mail transport to send messages. Without transport configuration, forms show a clear unavailable message and log the failure.

## Verification

Use `python tests/integration.py` while the PHP server is running. The suite creates an isolated test database and uses the DB_* environment variables for connection settings. It does not use or change the webdev2 records. See tests/README.md for the exact command and limitations.
