# Application checks

| Scenario | Expected behavior |
| --- | --- |
| Valid create/update | Save using a prepared statement and redirect with confirmation |
| Duplicate email | Show a field error without raw SQL output |
| Negative or nonnumeric salary | Reject input with InvalidSalaryException handling |
| ID 0, negative ID or text | HTTP 400 |
| Positive ID not present | HTTP 404 |
| Database unavailable | Log diagnostic details and show a generic HTTP 500 page |
| Mail unavailable | Log a transport failure and show a retry message |
| Missing or incorrect CSRF token | HTTP 403; no mutation |
| Guest opens protected page | Redirect to login |
| Normal user attempts admin action | HTTP 403 |
| Session inactive for 30 minutes | Expire login and redirect |
| Search with no matches | Empty-state message with zero matching records |
| Invalid page or page size | Use a safe default; clamp pages beyond the final page |
| SQL injection text in search | Treat text as a bound parameter |

Pagination: totalPages = ceil(totalRecords / perPage); offset = (page - 1) * perPage. COUNT and SELECT share the same filters. A five-page window keeps navigation short. Name/email or salary sorting uses an allowlist and ID as a stable secondary order.

LIKE matches character patterns and suits names, emails and job titles. FULLTEXT searches indexed article/announcement words and returns relevance scores. Natural Language mode ranks ordinary text; Boolean mode adds required, excluded and prefix terms.

Mail configuration uses MAIL_TO and MAIL_FROM environment variables and a PHP-compatible mail transport. Successful mail() means the transport accepted the message; delivery is not guaranteed.

A sanitized example log entry:
```
2026-12-12T12:00:00+04:30 Mail transport not configured
```
