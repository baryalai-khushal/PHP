```mermaid
flowchart TD
 Guest --> Register
 Register --> Validate
 Validate --> Hash[password_hash]
 Hash --> Users[(users table)]
 Guest --> Login
 Login --> Verify[password_verify]
 Verify --> Regenerate[Regenerate session ID]
 Regenerate --> Dashboard
 Dashboard --> Role{Check role}
 Role --> View[View records]
 Role --> Write[Authorized changes with CSRF token]
 Dashboard --> Timeout[30 minutes without activity]
 Timeout --> Login
 Dashboard --> Logout[POST logout]
 Logout --> Clear[Clear session and cookie]
 Clear --> Login
```

Registration always creates a normal user. Only the local CLI tool may create an administrator. Student management reserves all writes for administrators. Employee management permits authenticated create/update and reserves deletion for administrators.
