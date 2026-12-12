# Full-text search observations

Use the seeded article data. `+php -javascript` in Boolean mode requires PHP and excludes JavaScript. `databas*` finds words beginning with databas. Natural Language mode treats words as a relevance query and does not give + and - the same required/excluded meanings. Query `php database` and compare result order and count in both modes.

LIKE `%data%` matches a character substring. FULLTEXT uses indexed tokens and a relevance score. Stopwords, token length and server settings affect full-text results.
