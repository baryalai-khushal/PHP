# Lecture 11 requirements

Source: Lecture_11.pptx

## Slide 72: Lab01_PaginationMath

- Use 103 records and page size 10.
- Calculate total pages.
- Calculate offsets for pages 1, 2, 5 and 11.
- Identify how many rows appear on the final page.

## Slide 73: Lab02_LimitOffset

- Insert at least 30 sample students.
- Run LIMIT 10.
- Run LIMIT 10 OFFSET 10.
- Run LIMIT 10 OFFSET 20.
- Compare returned rows.

## Slide 74: Lab03_PhpPagination

- Read page from $_GET.
- Validate the page.
- Count total students.
- Calculate total pages and offset.
- Retrieve the current page with PDO.
- Display the results.

## Slide 75: Lab04_PreviousNext

- Add Previous button.
- Add Next button.
- Hide/disable Previous on page 1.
- Hide/disable Next on last page.
- Test boundary pages.

## Slide 76: Lab05_NumberedPages

- Generate numbered links.
- Highlight the current page.
- Add First and Last links.
- Replace all page numbers with a small page window when pages are numerous.

## Slide 77: Lab06_SearchPagination

- Add a search field.
- Count only matching records.
- Paginate only matching records.
- Preserve the search term in navigation links.
- Test a search with zero results.

## Slide 78: Lab07_SortingPagination

- Allow sorting by name and created date.
- Whitelist sort fields.
- Whitelist ASC/DESC.
- Preserve sorting when changing pages.
- Use a stable secondary order by id.

## Slide 79: Lab08_SecurePagination

- Apply pagination to the Student CRUD system.
- Keep authentication from Week 10.
- Use prepared statements.
- Validate all query parameters.
- Preserve search/sort parameters.
- Test invalid page and per-page values.

## Slide 80: MiniProject_PaginatedStudents

- Use the authenticated Student CRUD system.
- Display 10 students per page by default.
- Show total records and total pages.
- Implement Previous and Next.
- Implement First and Last.
- Implement a five-page navigation window.
- Add search by name/email.
- Add sorting by name, email and created date.
- Preserve search/sort/page-size parameters.
- Allow page sizes 10, 20 and 50 only.
- Validate all query parameters.
- Keep role-based authorization.
- Keep CSRF protection on state-changing operations.
- Handle zero records and out-of-range pages.
- Document the pagination formulas used.

## Slide 86: Assignment

- Extend the authenticated Employee CRUD system with pagination.
- Display 10 employees per page.
- Use COUNT(*) to calculate total records.
- Implement LIMIT and OFFSET with PDO.
- Add Previous, Next, First and Last links.
- Add numbered page navigation.
- Highlight the active page.
- Allow page sizes 10, 20 and 50.
- Add search by employee name/email.
- Add sorting by name, salary and created date.
- Preserve search/sort/per-page parameters.
- Validate all query parameters.
- Handle page 0, negative pages and pages beyond the last page.
- Keep authentication, authorization, CSRF and error handling from previous weeks.
- Submit source code, SQL, screenshots and a short explanation of pagination formulas.
