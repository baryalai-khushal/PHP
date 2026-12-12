# Lecture 12 requirements

Source: Lecture_12.pptx

## Slide 74: Lab01_SearchForm

- Create a GET search form.
- Read q using PHP.
- Trim the query.
- Preserve it in the search field.
- Display a safe search summary.

## Slide 75: Lab02_LikeSearch

- Search students by name.
- Use % wildcards.
- Use PDO prepared statements.
- Display matching rows.
- Handle zero results.

## Slide 76: Lab03_MultiColumnSearch

- Search name, email and department.
- Use OR conditions.
- Escape all displayed values.
- Test full and partial terms.
- Test special characters.

## Slide 77: Lab04_SearchFilters

- Add a department dropdown.
- Search text + department together.
- Validate allowed department values.
- Add a Clear Search link.
- Preserve selected filter values.

## Slide 78: Lab05_SearchPagination

- Use the Week 11 pagination system.
- Count matching records only.
- Paginate matching rows.
- Preserve q and department in page links.
- Test first/last/empty result pages.

## Slide 79: Lab06_FullText

- Create an articles table with title and body.
- Insert sample articles.
- Create a FULLTEXT index.
- Search using MATCH() AGAINST().
- Order results by relevance.

## Slide 80: Lab07_BooleanSearch

- Test a required term with +.
- Test an excluded term with -.
- Test prefix matching with *.
- Compare Boolean mode with Natural Language mode.
- Record differences in results.

## Slide 81: Lab08_SecureSearch

- Use prepared statements.
- Escape reflected search terms.
- Whitelist sorting.
- Validate filters.
- Preserve pagination parameters.
- Test SQL injection strings as harmless input.
- Verify the query remains safe.

## Slide 82: MiniProject_StudentSearch

- Extend the authenticated Student Management System.
- Add search by name, email and department.
- Add department filter.
- Add sorting by name and newest record.
- Display matching record count.
- Paginate results 10 per page.
- Preserve search/filter/sort parameters.
- Handle empty search and zero results.
- Use PDO prepared statements.
- Escape all displayed search values.
- Keep authentication, authorization and CSRF protections.
- Create a separate articles/news table.
- Implement FULLTEXT search for article title/body.
- Display relevance-ranked article results.
- Document the difference between LIKE and FULLTEXT search.

## Slide 88: Assignment

- Extend the authenticated Employee CRUD system with a search module.
- Create a GET search form.
- Search employee name, email and job title using LIKE.
- Add a department filter.
- Add sorting by name, salary and newest record.
- Display total matching records.
- Integrate the Week 11 pagination system.
- Preserve q, filter, sort and per-page values.
- Handle empty search and no results.
- Use PDO prepared statements.
- Escape all reflected and database output.
- Whitelist all dynamic sorting/filter options.
- Create a separate announcements table with title/body.
- Create a FULLTEXT index on announcements.
- Implement Natural Language full-text search and relevance ordering.
- Submit source code, SQL, screenshots and a short LIKE vs FULLTEXT comparison.
