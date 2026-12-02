# database

This folder holds the SQL file that defines the FitnessHub database (`fitnesshub_db`).

| File                | Purpose                                                                                        |
| ------------------- | ---------------------------------------------------------------------------------------------- |
| `schema.sql`        | Contains only the structure of the database. No data is included                               |
| `seed.sql`          | Contains only the minimum amount of reference data required to demonstrate the functionalities |
| `fitnesshub_db.sql` | Contains the full set of structure and the data                                                |

## The sync rule

> **If you change the table structure, you must update the SQL file in the same commit.**

This includes adding, renaming, or dropping a table or column, changing a data type, default, or constraint, and adding or changing an index or foreign key. It also includes changes to **reference data** the app depends on (see below).

A code change that needs a schema change but does not include the updated SQL file is an incomplete change, and reviewers should not approve it.

> **If you add a row that the code relies on such as a permission, it belongs in the SQL file.**

## Importing the database

### With phpMyAdmin

1. Start Apache and MySQL in XAMPP.
2. Create a database named `fitnesshub_db` with collation `utf8mb4_general_ci`.
3. Select it, go to **Import**, choose the SQL file from this folder, and run it.

### From the command line

```bash
mysql -u root -p -e "CREATE DATABASE fitnesshub_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
mysql -u root -p fitnesshub_db < database/fitnesshub_db.sql
```

On XAMPP for Windows, `mysql` is in `C:\xampp\mysql\bin`.

## Class management schema upgrade

Existing `classes` and `class_sessions` are extended, not recreated. `messages`, `class_enrollments`, `class_payments` and `attendance` remain intact. `classes.instructor_id` becomes an optional legacy/default instructor; the actual instructor for a linked occurrence is in `work_sessions`. Existing session date/time columns remain for attendance compatibility and must be kept synchronized by the scheduling service. Legacy hall/work links may be NULL; new sessions must have both. Class category defaults to Other and duration to 60 minutes pending manager review. Existing session capacity is initialized from its class default.

- `halls`: stores a reusable physical room, maximum capacity and active status, enabling hall allocation, overlap checks and capacity validation.
- `class_bookings`: stores one reservation per member and specific class session. Enables Join/Cancel, available-seat counts, member calendar and booking history. Enrollment represents class-level access, not a reserved seat; attendance remains in the existing attendance table.

Back up before running `migrations/001_class_management.sql` once against an existing unmodified dev database. Do not reimport a full dump over live data. Check duplicate class names, duplicate non-null work-session links, and invalid capacities first. The revised foreign key blocks deleting a linked work session; scheduling, cancellation and leave replacement must be integrated before enabling new class scheduling.
