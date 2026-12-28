# Academic ER Diagram

```mermaid
erDiagram
    USERS ||--o| STUDENTS : has_profile
    USERS ||--o| TEACHERS : has_profile
    USERS ||--o| GUARDIANS : has_profile

    GUARDIANS }o--o{ STUDENTS : guardian_student
    STUDENTS ||--o{ ENROLLMENTS : has_history
    ACADEMIC_YEARS ||--o{ CLASSES : contains
    CLASSES ||--o{ SECTIONS : has
    ACADEMIC_YEARS ||--o{ ENROLLMENTS : contains
    CLASSES ||--o{ ENROLLMENTS : contains
    SECTIONS ||--o{ ENROLLMENTS : contains
    ENROLLMENTS }o--o| ENROLLMENTS : promoted_from

    CLASSES }o--o{ SUBJECTS : class_subjects
    TEACHERS ||--o{ TEACHER_ASSIGNMENTS : has
    ACADEMIC_YEARS ||--o{ TEACHER_ASSIGNMENTS : contains
    CLASSES ||--o{ TEACHER_ASSIGNMENTS : contains
    SECTIONS ||--o{ TEACHER_ASSIGNMENTS : contains
    SUBJECTS ||--o{ TEACHER_ASSIGNMENTS : contains
```

## Important constraints

- A student may have one enrollment in each academic year, class, and section combination.
- Promotions do not overwrite existing enrollment records; they mark the previous record and create a linked new record.
- The unique guardian/student relationship is stored in `guardian_student`.
- The teacher assignment combination is unique per teacher, year, class, section, and subject.
- Soft deletes preserve historical student, teacher, guardian, academic year, class, and section records.
