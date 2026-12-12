# Hardened Student CRUD

Source: Lecture 09. Run from the repository root so the shared PHP, CSS and database files resolve correctly.

Import `database/schema.sql` once and optionally `database/seed.sql`. The application uses PDO MySQL with real prepared statements. Connection settings are in `config/database.php`; copy `config/local.example.php` to `config/local.php` for local overrides.

Open `index.php`. Use Add, View, Edit and the POST Delete form to manage records.

POST forms use CSRF tokens and redirect after saving.

All examples share the webdev2 database as the later lectures extend the same application. Do not expose this classroom development server to the internet.
