# Lecture 08 requirements

Source: Lecture_08.pptx

## Slide 67: Lab01_DatabasePreparation

- Create the students table.
- Add primary key and AUTO_INCREMENT.
- Add UNIQUE email constraint.
- Insert three sample rows.
- Verify the schema and records.

## Slide 68: Lab02_Create

- Build create.php.
- Create the registration form.
- Process POST data.
- Validate name, email and department.
- Insert with a prepared statement.
- Redirect to index.php.

## Slide 69: Lab03_Read

- Build index.php.
- Select all students.
- Display an HTML table.
- Escape output.
- Add Edit and Delete actions.

## Slide 70: Lab04_ReadOne

- Receive id from GET.
- Validate the ID.
- Prepare SELECT WHERE id = :id.
- Handle 404 when no student exists.
- Display the selected record.

## Slide 71: Lab05_Update

- Build edit.php and update.php.
- Prefill the edit form.
- Validate updated values.
- Execute prepared UPDATE.
- Redirect after success.

## Slide 72: Lab06_Delete

- Use a POST delete form.
- Add browser confirmation.
- Validate ID.
- Execute prepared DELETE.
- Redirect after deletion.
- Discuss why CSRF tokens are needed.

## Slide 73: Lab07_Search

- Create a GET search form.
- Search by name or email.
- Use LIKE with a prepared statement.
- Display matching records.
- Show a message when no records match.

## Slide 74: Lab08_OopRepository

- Create Database class.
- Create StudentRepository.
- Move CRUD SQL into repository methods.
- Keep request validation outside the repository.
- Reuse the repository across pages.

## Slide 75: MiniProject_StudentCRUD

- Create a responsive student list page.
- Create new student records.
- Display all students.
- Display one student.
- Edit existing students.
- Delete students using POST.
- Search students by name/email.
- Validate every create/update request.
- Use PDO prepared statements for all SQL values.
- Escape all displayed user/database text.
- Use redirects after state-changing POST requests.
- Handle invalid IDs and missing records.
- Show success/error messages.
- Organize database and repository code separately.
- Include basic navigation between pages.

## Slide 82: Assignment

- Build a complete Employee CRUD Management System.
- Database fields: id, full_name, email, phone, position, salary, created_at, updated_at.
- Implement CREATE with validation.
- Implement READ list and single-record view.
- Implement UPDATE with a prefilled form.
- Implement DELETE through POST.
- Use PDO prepared statements.
- Make email UNIQUE.
- Validate salary as non-negative numeric input.
- Escape all HTML output.
- Handle invalid/missing IDs.
- Use Post/Redirect/Get.
- Add search by employee name or email.
- Organize database code separately.
- Submit SQL file, PHP source, screenshots and a short explanation.
