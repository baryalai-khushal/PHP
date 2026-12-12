# SQL security review

Unsafe approach: concatenating a submitted email into SQL lets input change the query structure.

Prepared replacement:
```php
$stmt = $pdo->prepare('SELECT id FROM students WHERE email = :email');
$stmt->execute(['email' => $email]);
```

Credentials belong in the ignored config/local.php file or environment variables. A database account should receive only SELECT, INSERT, UPDATE and DELETE on the course database; it does not need global administrative privileges.

Test an empty name, malformed email, duplicate email and an email containing quotes. Validation rejects malformed input; the unique constraint handles duplicate addresses; parameters remain data.
