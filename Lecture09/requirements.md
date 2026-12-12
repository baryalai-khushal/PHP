# Lecture 09 requirements

Source: Lecture_09.pptx

## Slide 72: Lab01_ErrorTypes

- Create a syntax error and observe PHP output.
- Create a warning/runtime problem.
- Create a logical error.
- Classify each problem.
- Correct all three.

## Slide 73: Lab02_ErrorReporting

- Enable E_ALL.
- Enable display_errors for development.
- Trigger a controlled warning.
- Disable display_errors.
- Enable logging.
- Compare developer and user experiences.

## Slide 74: Lab03_Exceptions

- Write a function that rejects negative values.
- Throw InvalidArgumentException.
- Call the function inside try.
- Catch the exception.
- Display a safe message.

## Slide 75: Lab04_CustomException

- Create DuplicateEmailException.
- Simulate duplicate email registration.
- Throw the custom exception.
- Catch it separately.
- Compare it with a general Exception catch.

## Slide 76: Lab05_PdoException

- Use the Week 8 CRUD application.
- Intentionally use an invalid database/table name.
- Catch PDOException.
- Log the technical message.
- Display a safe user message.
- Restore the correct configuration.

## Slide 77: Lab06_GlobalHandler

- Register set_exception_handler().
- Log uncaught exceptions.
- Return HTTP 500.
- Display a generic error message.
- Test with a deliberately thrown exception.

## Slide 78: Lab07_ContactForm

- Create name, email, subject and message fields.
- Validate all fields.
- Apply length limits.
- Display field-specific errors.
- Prepare a safe email message.
- Test without exposing technical mail errors.

## Slide 79: Lab08_CrudHardening

- Add try/catch to CRUD database operations.
- Add 404 handling for missing records.
- Add safe 500 responses.
- Log unexpected exceptions.
- Handle duplicate email gracefully.
- Remove all var_dump() debugging output.

## Slide 80: MiniProject_RobustStudentCRUD

- Use the Week 8 Student CRUD system.
- Add centralized PDO exception handling.
- Return 400 for invalid IDs.
- Return 404 for missing students.
- Return a safe 500 response for unexpected failures.
- Log technical exception details.
- Create DuplicateEmailException or equivalent domain handling.
- Add a Contact Us form.
- Validate name, email, subject and message.
- Demonstrate mail() or a mail-library workflow according to the available lab environment.
- Do not expose mail/database credentials.
- Create user-friendly success and failure messages.
- Document at least five failure scenarios and how the application handles them.

## Slide 86: Assignment

- Extend the Employee CRUD system from Week 8.
- Add try/catch around database operations.
- Create safe 400, 404 and 500 responses.
- Log database and unexpected errors.
- Handle duplicate employee email gracefully.
- Create a custom InvalidSalaryException or domain-specific exception.
- Create a Contact HR form with name, email, subject and message.
- Validate all contact fields.
- Demonstrate email sending logic using mail() or a mail library according to your environment.
- Do not expose raw exception messages to end users.
- Document at least six test cases: normal and failure cases.
- Submit source code, screenshots, log sample with sensitive data removed, and a short report.
