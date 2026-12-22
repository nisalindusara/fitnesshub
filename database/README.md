# database

This folder defines the FitnessHub database (`fitnesshub_db`). It works in two layers:

1. **A dated export:**

- A full phpMyAdmin export of the database on one day (refer to the date on the file fitnesshub_db.sql).
- It is the starting point and is never edited by hand.
- The exports show the database **before** any migration dated after them.

2. **Migrations:**

- Small SQL files in `migrations/`, each making one change on top of the export (fitnesshub_db.sql).
- Every database change since the export is a migration.
- A migration's changes are never copied into the exports. The team agreed and create a new export and remvoe the migration files.

Every file name starts with its date, so the folder lists in the order the files apply: the
export first, then each migration, oldest first.

## Current files

| File                                             | What it is                                                                       |
| ------------------------------------------------ | -------------------------------------------------------------------------------- |
| `2026-12-04_fitnesshub_db.sql`                   | Full export: structure **and** data. Use this to set up a database               |
| `2026-12-04_schema.sql`                          | Same export, structure only, no data                                             |
| `2026-12-04_seed.sql`                            | Same export, data only: the reference and sample rows used to demo the app       |
| `migrations/2026-12-07_001_class_management.sql` | Adds class management (`halls`, `class_bookings`, new class and session columns) |

## Setting up a new database

### With phpMyAdmin

1. Start Apache and MySQL in XAMPP.
2. Create a database named `fitnesshub_db` with collation `utf8mb4_general_ci`. It must be
   **empty**: importing an export over existing tables fails partway and leaves a broken database.
3. Select it, go to **Import**, choose `202x-xx-xx_fitnesshub_db.sql`, and run it.
4. Import every file in `migrations/` **once each, oldest date first**.

### From the command line

```bash
mysql -u root -p -e "CREATE DATABASE fitnesshub_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
mysql -u root -p fitnesshub_db < database/2026-12-04_fitnesshub_db.sql
mysql -u root -p fitnesshub_db < database/migrations/2026-12-07_001_class_management.sql
```

## Updating a database you already have

Don't re-import the export. Instead, run only the migrations your database doesn't have yet, oldest first:

1. Back it up first: phpMyAdmin → `fitnesshub_db` → **Export** → **Go**.
   A migration can't be undone except by restoring that backup.
2. **Import** each missing migration once.

To check whether a migration has already run, look for what it creates. For example, if the
table `halls` exists, `2026-12-07_001_class_management.sql` has run. Running a migration a second
time fails with an error such as "table already exists". That is the sign it was already applied,
so don't force it.

## Making a database change

> **Every change to the database is a new migration file, in the same pull request as the code
> that needs it.**

That includes adding, renaming or dropping a table or column, changing a type, default or
constraint, adding or changing an index or foreign key, and changing **rows the code relies on**,
such as a new permission and which roles get it.

A code change that needs a database change but has no migration is incomplete, and reviewers
should not approve it.

### Rules

1. **Name it** `YYYY-MM-DD_NNN_short_description.sql` in `migrations/`. The date is the day you
   write it. `NNN` is the next number after the highest one in the folder. It keeps the order when
   two migrations share a date.
2. **One change per migration.** It should do one job, so it is easy to review and to apply.
3. **Never edit a migration once it is merged**, because someone may already have run it. If it
   was wrong, add a new migration that fixes it.
4. **Never edit the dated exports by hand.** They change only when they are regenerated (see below).
5. **Make it safe to run on real data:**
   - Start with a comment saying what it does and anything to check first. The class management
     migration has check queries at the top to run before applying it.
   - Fill in existing rows before making a new column `NOT NULL`.
   - Don't delete or overwrite data without saying so in the comment and in the pull request.
6. **Test it before opening the pull request:** create an empty database, import the current
   export, then run every migration in order, including yours. All of them must finish without
   errors. Then check that the app works.

## Creating new exports

When migrations pile up, or before a release, fold the migrations into a new export:

1. **Set up a clean database:** Start with an empty database, import the current export, and run all subsequent migrations. Do not export an existing development database, or personal test data will end up in the seed file.
2. **Generate three exports in phpMyAdmin:** Export the clean database three separate times using **today's date** (`YYYY-MM-DD`) in the filenames:
   - **Structure and data:** `YYYY-MM-DD_fitnesshub_db.sql`
   - **Structure only:** `YYYY-MM-DD_schema.sql`
   - **Data only:** `YYYY-MM-DD_seed.sql`
3. **Clean up old files:** Delete the previous export files and every migration file that is now included in the new export.
4. **Update the docs:** Update the **Current files** table and the import commands above to use the new filenames.

Submit this in a dedicated pull request. Anyone whose local database is already up to date can keep using it as-is—only fresh setups need to use the new export.
