# HTTP integration checks

Use a disposable MySQL/MariaDB instance and a database named homeworks_test (or a name beginning with homeworks_test). No tables or databases are dropped. Schema and sample records are inserted idempotently.

Set DB_PORT and DB_NAME in both terminals. Start PHP using the same values:

```powershell
$env:DB_PORT = '3308'
$env:DB_NAME = 'homeworks_test'
& C:\xampp\php\php.exe -d upload_max_filesize=4M -d post_max_size=5M -S 127.0.0.1:8765 -t . router.php
```

Then run in another terminal:

```powershell
$env:DB_PORT = '3308'
$env:DB_NAME = 'homeworks_test'
python tests/integration.py
```

The suite uses Python's standard library and the PHP CLI. Set PHP_BIN and TEST_BASE_URL if needed. It creates two test accounts and checks all exercise entry points, validation, upload restrictions, dates, OOP, CRUD, role checks, CSRF, logout, session expiry, pagination, LIKE, FULLTEXT and safe error responses.

Tests intentionally exercise the unavailable-mail path. Actual email delivery requires an external mail transport and is not verified by these checks. Screenshots show output rendered on the local development server.
