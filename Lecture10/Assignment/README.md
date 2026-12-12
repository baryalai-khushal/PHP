# Employee management

Source: Lecture 10. Run from the repository root so the shared PHP, CSS and database files resolve correctly.

Import `database/schema.sql` once and optionally `database/seed.sql`. The application uses PDO MySQL with real prepared statements. Connection settings are in `config/database.php`; copy `config/local.example.php` to `config/local.php` for local overrides.

Open `index.php`. Register a normal account or use the CLI user tool to create an administrator. Authentication expires after 30 minutes without activity.

Authenticated users can create and edit employees. Only administrators can delete.

All examples share the webdev2 database as the later lectures extend the same application. Do not expose this classroom development server to the internet.
