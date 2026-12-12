# Lecture 05 requirements

Source: Lecture 05.pptx

## Slide 78: Lab01_DateFormatter

- Display today's date in at least five formats.
- Display current time in 12-hour and 24-hour formats.
- Display full Lectureday and month names.
- Set Asia/Kabul explicitly.
- Explain every format character used.

## Slide 79: Lab02_Countdown

- Create a future event date.
- Create the current DateTime.
- Calculate the difference.
- Display remaining days.
- Show 'Event passed' when appropriate.

## Slide 80: Lab03_Appointment

- Create date and time inputs.
- Interpret values using Asia/Kabul.
- Validate that the appointment is not in the past.
- Display the formatted appointment.
- Show validation errors clearly.

## Slide 81: Lab04_AgeCalculator

- Create a date-of-birth form.
- Parse the submitted date.
- Validate the date.
- Calculate age using diff().
- Display years and optionally months/days.

## Slide 82: Lab05_Deadline

- Define a submission deadline.
- Compare current time with deadline.
- Display Open or Closed.
- Calculate remaining days/hours.
- Test dates before and after the deadline.

## Slide 83: Lab06_TimeZones

- Create a DateTime in UTC.
- Convert it to Asia/Kabul.
- Convert it to at least one additional named zone.
- Display zone name and offset.
- Explain why manual offset arithmetic is discouraged.

## Slide 84: Lab07_DateRange

- Choose a start date and end date.
- Use DatePeriod with a one-day interval.
- Display every date in an HTML table.
- Add Lectureday names.
- Highlight Lectureends using PHP logic.

## Slide 85: Lab08_ActivityLog

- Reuse file handling from Lecture 4.
- Append user activity to a log file.
- Store an ISO-style timestamp with every entry.
- Set a known time zone.
- Read and display the log.

## Slide 86: MiniProject_Booking

- Create a booking form with name, email, appointment date and time.
- Use Asia/Kabul as the application time zone.
- Validate required fields.
- Validate email.
- Parse date/time explicitly.
- Reject past appointments.
- Calculate time remaining until appointment.
- Store booking data in a text file for this Lecture's project.
- Display bookings in chronological form.
- Format dates clearly for users.
- Use reusable functions for parsing, validation and formatting.

## Slide 93: Assignment

- Build a PHP Event Registration & Countdown page.
- Create fields for event title, date, time and organizer.
- Use Asia/Kabul as the default/application time zone.
- Validate all required inputs.
- Parse the submitted date/time explicitly.
- Reject invalid or past dates.
- Display event date in at least two formats.
- Calculate days/hours remaining.
- Store event information in a text file.
- Display all saved events.
- Use DateTime/DateTimeImmutable and DateInterval where appropriate.
- Use reusable functions.
- Submit source code and screenshots.
