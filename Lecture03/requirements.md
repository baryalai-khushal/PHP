# Lecture 03 requirements

Source: Lecture 03.pptx

## Slide 84: Lab01_Registration

- Create fields for full name, email, age and semester.
- Submit using POST.
- Read values with $_POST.
- Display the submitted values safely.
- Use required HTML attributes.
- Test empty and valid submissions.

## Slide 85: Lab02_GetSearch

- Create a search field named q.
- Submit using GET.
- Observe the query string in the browser.
- Read q using $_GET.
- Display 'You searched for ...'.
- Test spaces and special characters.

## Slide 86: Lab03_GetFilters

- Create category and sort controls.
- Submit with GET.
- Generate a URL such as products.php?category=books&sort=price.
- Display selected filters.
- Preserve selected values after submission.

## Slide 87: Lab04_Validation

- Validate name as required.
- Validate email using FILTER_VALIDATE_EMAIL.
- Validate age as integer.
- Collect errors in an array.
- Display all errors above the form.
- Process data only when no errors remain.

## Slide 88: Lab05_StickyForm

- Start from the registration form.
- After an invalid submission, preserve name and email.
- Preserve the selected semester.
- Encode values before inserting them into HTML.
- Do not preserve a password field.

## Slide 89: Lab06_SamePage

- Create one PHP file containing both form and processing logic.
- Use REQUEST_METHOD to distinguish GET from POST.
- Show the form initially.
- Validate after POST.
- Show a success message when valid.

## Slide 90: Lab07_Redirect

- Create register.php and success.php.
- Validate the form in register.php.
- If valid, redirect to success.php.
- Call exit after header().
- Confirm refresh does not directly repeat the previous POST.

## Slide 91: Lab08_Checkboxes

- Create checkboxes for programming skills.
- Use name='skills[]'.
- Read the resulting array.
- Use foreach to display selected skills.
- Handle the case where no checkbox is selected.

## Slide 92: MiniProject_Admission

- Create a complete student admission form.
- Fields: name, email, age, gender, semester, department and skills.
- Use POST for submission.
- Perform server-side required-field validation.
- Validate email and numeric age.
- Use radio, select and checkbox controls.
- Create a sticky form.
- Display errors clearly.
- Display a safe confirmation summary when valid.
- Organize repeated logic into functions where appropriate.

## Slide 99: Assignment

- Build a PHP Course Registration Form.
- Fields: student name, student ID, email, semester, course, gender and skills/interests.
- Use POST.
- Use at least six different form-control types.
- Validate all required fields on the server.
- Validate email format.
- Validate one numeric field.
- Use an errors array.
- Create sticky fields for non-sensitive values.
- Safely encode displayed values.
- Display a confirmation summary when valid.
- Implement redirect to a success page as an extension.
- Submit source code and screenshots.
