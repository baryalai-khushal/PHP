# Lecture 04 requirements

Source: Lecture 04.pptx

## Slide 87: Lab01_ReadWrite

- Create a data directory.
- Create notes.txt using PHP.
- Write at least three lines.
- Read the file using file_get_contents().
- Display content safely in HTML.
- Check file existence before reading.

## Slide 88: Lab02_StudentLog

- Create a form with student name and activity.
- Append each submission to activity.log.
- Add current date/time to every line.
- Read the log line by line.
- Display each entry in an HTML list.

## Slide 89: Lab03_FileCRUD

- Create a text file.
- Read its content.
- Update its content.
- Rename the file.
- Copy it to a backup directory.
- Delete the original after confirmation.
- Check each operation's return value.

## Slide 90: Lab04_DirectoryBrowser

- Create an uploads directory.
- Use scandir() to list files.
- Ignore . and .. entries.
- Display filename, size and modification time.
- Encode filenames before HTML output.

## Slide 91: Lab05_BasicUpload

- Create a multipart POST form.
- Allow one file input.
- Inspect $_FILES.
- Check UPLOAD_ERR_OK.
- Move the file to an uploads directory.
- Display success/failure message.

## Slide 92: Lab06_ImageUpload

- Accept JPG and PNG only.
- Set a 2 MB application limit.
- Validate extension.
- Validate MIME type with finfo.
- Generate a random filename.
- Move the upload.
- Display the generated storage name.

## Slide 93: Lab07_PdfUpload

- Create fields for student ID and assignment PDF.
- Allow PDF only.
- Limit size.
- Generate a safe unique filename.
- Store upload metadata in a text log for now.
- Do not use the original filename as the storage path.

## Slide 94: Lab08_FileManager

- List files from a controlled directory.
- Show file size and modification time.
- Provide a delete action for selected files.
- Use a POST form for deletion.
- Never accept arbitrary filesystem paths from the user.
- Restrict deletion to the controlled directory.

## Slide 95: MiniProject_Submissions

- Create a student submission form.
- Fields: student ID, name, subject and assignment file.
- Accept PDF documents only.
- Validate required fields.
- Validate upload error, size, extension and MIME type.
- Generate a random server-side filename.
- Store files in a controlled assignments directory.
- Append submission metadata to a log file.
- Create a page to list submitted files and metadata.
- Display filenames safely.
- Use functions to organize validation and storage logic.

## Slide 102: Assignment

- Build a PHP Document Upload Manager.
- Create a multipart POST form.
- Fields: title, category and document.
- Allow PDF, JPG and PNG only.
- Maximum size: 3 MB.
- Validate upload error, extension, MIME type and size.
- Generate a random storage filename.
- Store files in a controlled uploads directory.
- Append metadata to documents.log.
- Create a page that lists stored documents.
- Display file size and modification date.
- Add a controlled POST-based delete operation.
- Use reusable PHP functions.
- Submit source code and screenshots.
