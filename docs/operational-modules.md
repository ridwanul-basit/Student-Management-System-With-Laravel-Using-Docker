# Operational Modules

## Attendance

- Attendance is unique per student, academic year, class, section, and date.
- `AttendanceService` writes records in a database transaction.
- Teachers must be restricted to assigned classes and sections through server-side authorization.

## Examinations and Marks

- Examinations reference an academic year and contain subject schedules.
- Marks are unique per examination, examination subject, and student.
- Grades and GPA points are calculated from configurable `grading_scales` records.

## Fees and Payments

- Fee structures define assignment amounts for an academic year and class.
- Student fees preserve assignments, discounts, and paid amounts.
- `PaymentService` locks the student fee, validates the outstanding balance, and updates the balance in a transaction.
- Payment references are UUIDs and raw card data is never collected.

## Notices

- Notices support role, class, and section targeting through pivot tables.
- Publishing and expiration timestamps control notice visibility.
