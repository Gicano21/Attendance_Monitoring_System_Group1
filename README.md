# LSDI Attendance Monitoring System

A CodeIgniter 4 application for role-based student and instructor attendance, with scheduled attendance windows and the existing school database.

## Project progress

| Area | Status |
| --- | --- |
| Student and instructor landing/login pages | Implemented |
| Admin login at `/myadmin/` (not linked from the public landing page) | Implemented |
| Role-specific attendance pages and password changes | Implemented |
| Destination-specific controllers and views | Implemented; shared shell and reusable forms use layouts/partials |
| Model-backed validation for programs, courses, accounts, assignments, schedules, and enrolments | Implemented |
| QR scanner submission endpoint | Implemented at `/ESP32EndPoint` for student/instructor campus entry |
| Admin CRUD for programs, courses, students, and instructors | Implemented |
| Instructor class roster add/edit/remove | Implemented; removal un-enrols from the instructor's assigned classes |
| Weekly instructor attendance windows for an assigned program/course and weekday | Implemented; existing one-time schedules are preserved |
| Scheduled attendance time-in for on-campus participants | Implemented for students and instructors; checks on site visits, optional host scheduler |
| Browser QR camera scanner | Not included |
| Admin UI for faculty/course/program assignments | Implemented on the Instructors page using the existing assignment tables |
| Shield authentication and role-based authorization | Implemented for admin, instructor, and student accounts |
| Database environment configuration | Implemented; deployment must provide the `DB_*` connection variables |

**Progress update requirement:** Every AI agent or contributor who changes this project must update this table and the related setup/feature notes in this README before finishing. Record what changed, what was verified, and any remaining setup or limitations. Do not mark a feature complete unless it has been run or tested.

**Latest implementation note:** Instructors select a recurring weekday (Monday-Sunday) instead of a class date. Existing date-specific schedules remain valid on their original date. Every navigation destination has its own controller and view, while shared layout and reusable components avoid duplicating presentation. Entity validation rules live in models. The ESP32 endpoint toggles the participant's campus state and records only `IN` attendance for currently active assigned schedules. The attendance monitor records time-ins for students and instructors already on campus when a matching schedule becomes active. Normal GET requests now trigger a throttled check after one minute without requiring Cron Jobs; a no-traffic site still cannot perform background checks. The app timezone is set to `Asia/Manila` to match campus schedule times. Live verification on the active schedule returned successful time-ins for both roles through the ESP32 endpoint; the minute command recorded both campus participants and its next run created no duplicates. An early-arrival test confirmed the minute monitor recorded an on-campus student's time-in two seconds after a newly created schedule activated. The new minute-throttle test passes (1 test, 4 assertions); existing time-in tests pass (2 tests, 11 assertions). The full suite still reports failures in `InstructorScheduleTest`, `PortalDashboardTest`, and `PortalPageRoutingTest`. Database credentials are read from `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, and `DB_PASSWORD` rather than stored in source.

**Shield authentication update:** CodeIgniter Shield now authenticates all three portal roles, assigns role groups, protects role-specific routes, rate-limits login pages, and uses session-based CSRF. Existing account IDs and login pages are retained. The Shield account migration imports usable existing password hashes and converts legacy plaintext passwords; malformed or truncated legacy hashes are logged and must be reset. Verification: PHP syntax checks and route listing passed; the portal view/model tests passed (5 tests, 52 assertions). The role-route feature test could not run because the configured PHP lacks `sqlite3`.

## Application structure

- `app/Controllers/` contains destination-specific controllers and shared portal workflows.
- `app/Models/` contains data models and their validation rules.
- `app/Views/pages/admin/`, `instructor/`, and `student/` contain destination-specific pages; each sign-in role has its own view.
- `app/Views/layouts/` contains the common page shell. `app/Views/partials/` contains shared navigation, footer, authentication, attendance, and resource-management components.
- `app/Database/Migrations/` and `app/Database/Seeds/` contain schema and starter data; `app/Services/AttendanceTimeInService.php` handles schedule matching, and `app/Commands/` contains the minute-based attendance command.

## Requirements and setup

1. Use PHP 8.2+ with the CodeIgniter-required extensions and a configured MySQL-compatible database.
2. For local development, copy the project environment template to `.env` if needed and set the application URL and database credentials there. On ProFreeHost, create the MySQL database and user in its control panel, then set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, and `DB_PASSWORD` in the server environment or the protected `.env` file. Do not commit `.env` or credentials.
3. From the project root, install dependencies if needed:

   ```sh
   composer install
   ```

4. Apply application and Shield migrations:

   ```sh
   php spark migrate --all
   ```

   Shield creates its authentication and authorization tables. The portal migrations import existing admin, instructor, and student accounts into Shield and widen legacy password columns, including accounts created before Shield was installed. The attendance workflow migrations create `attendance_schedules` and `attendance_records`, hash legacy plaintext passwords, and add recurring weekdays without changing legacy one-time schedule rows. The initial-data seeder checks for the Shield tables before inserting any sample records.
5. To load the sample records and initial admin, set `ATTENDANCE_ADMIN_USERNAME`, `ATTENDANCE_ADMIN_EMAIL`, `ATTENDANCE_ADMIN_PASSWORD`, and `ATTENDANCE_INITIAL_PASSWORD` in the local environment, then run `php spark db:seed InitialData` once. The seed includes example programs, courses, instructors, students, instructor levels, and enrollment reference data. Do not use sample accounts in production.
6. Add program and course master records, instructor accounts, and instructor levels. Use the assignment panel on the Instructors page to map each instructor to the program/course they teach. Student enrollment requires the existing reference records in `year`, `school_year`, `semesters`, and `sections`.
7. `appTimezone` in `app/Config/App.php` defaults to the campus timezone (`Asia/Manila`). Change it if deploying to a campus in another timezone. Point the web server document root to `public/`, then run locally with:

   ```sh
   php spark serve
   ```

The database config uses local-only fallback defaults and maps the `DB_*` variables to CodeIgniter's default MySQL connection. Rotate any credentials shared in screenshots or chat, and keep all database credentials out of source control.

## Role access

- Public landing page: `/`
- Student sign-in: `/student`
- Instructor sign-in: `/instructor`
- Admin sign-in: `/myadmin/` (admin pages are under `/myadmin/...`; there is no public admin link)

Students and instructors sign in with their numeric account ID and password. Admins sign in with their username and password. Shield's user and identity tables hold the login credentials; role-prefixed Shield usernames map each account to its existing profile row. Role groups protect the `/student/...`, `/instructor/...`, and `/myadmin/...` routes. Existing profile password columns remain synchronized for compatibility, but login verification is performed by Shield.

The initial data seeder requires `ATTENDANCE_ADMIN_USERNAME`, `ATTENDANCE_ADMIN_EMAIL`, `ATTENDANCE_ADMIN_PASSWORD`, and `ATTENDANCE_INITIAL_PASSWORD` to be set in the local environment. Use passwords of at least 8 characters and do not add them to source control. The shared initial password is used only when creating seeded demo student/instructor accounts; change those passwords after setup.

## QR scanner and attendance time-in

The ESP32 sends a `POST` request to `/ESP32EndPoint` with JSON containing an account `id` and `role` (`student` or `instructor`). The endpoint validates the account, toggles its `in_campus` state, and records an `IN` attendance record when an assigned schedule is currently active. Student schedule matching uses the student's enrolled program and course; instructor matching uses the instructor's faculty assignment. No `OUT` attendance records are created.

If a participant enters campus before their attendance window starts, the minute-based attendance monitor below records their time-in once the matching schedule becomes active. It also picks up participants already on campus. Attendance time-ins are recorded once per participant, schedule, and date.

## Minute-based attendance time-in

On each normal website GET request, the app checks whether at least one minute has passed since the previous attendance scan. If so, that request scans active schedules and records eligible on-campus participants' time-ins. A file lock prevents concurrent requests or the CLI monitor from running a scan at the same time. The scan is throttled across all visitors, so frequent reloads do not cause repeated database scans.

This traffic-triggered approach works without Cron Jobs on a free host, but it is opportunistic: **if nobody visits the website, no request runs and attendance is not checked at that time.** The first page request after a minute is due performs the scan and may take slightly longer.

The existing CLI command remains available for a host scheduler. It checks every five seconds for 55 seconds, so participants who arrived early are timed in shortly after their schedule becomes active. It intentionally exits after each monitoring window.

```sh
php spark attendance:auto-close
```

For a URL-only scheduler, the app also provides a protected endpoint at `/tasks/attendance-monitor`. Set a long random `ATTENDANCE_CRON_TOKEN` in the server's protected `.env` file, then configure the scheduler to send it in the `Authorization` header once per minute:

```text
URL: https://YOUR-DOMAIN/tasks/attendance-monitor
Header: Authorization: Bearer YOUR-RANDOM-TOKEN
```

For example, an external scheduler or shell cron can issue:

```sh
curl --fail --silent --show-error \
  --header "Authorization: Bearer YOUR-RANDOM-TOKEN" \
  https://YOUR-DOMAIN/tasks/attendance-monitor
```

Keep the token out of URLs, command-history exports, logs, screenshots, and shared scheduler configurations. Rotate it if it may have been exposed. Each request checks active schedules only if a scan is due and returns the number of time-ins recorded; it does not hold a web request open for 55 seconds. This endpoint and normal website visits share the same one-minute throttle and process lock. ProFreeHost Cron Jobs may be hidden or disabled on free accounts and external cron-service requests may be blocked by its anti-bot system; this endpoint does not bypass those restrictions. If the account cannot run scheduled requests, the traffic-triggered check above is the available workaround, with the limitation that it only runs when the site receives a request. The CLI monitor still checks every five seconds for 55 seconds when run directly.

## Validation

Run the PHPUnit suite from the project root:

```sh
composer test
```

The test database uses SQLite; enable the `sqlite3` and `pdo_sqlite` PHP extensions. On Windows where the extensions are installed but not enabled in `php.ini`, the suite can be run with:

```powershell
php -d extension=php_sqlite3.dll -d extension=php_pdo_sqlite.dll vendor\bin\phpunit --no-progress --no-coverage
```

Also run `php spark routes` to inspect registered routes and `php spark migrate` against a disposable database before deploying schema changes.

### Existing database without migration history

The original project may have its legacy tables created manually or by a different deployment process. Running `php spark migrate` against such a database with no matching CodeIgniter migration history makes CodeIgniter replay the initial `CREATE TABLE` migrations; it will fail on existing tables such as `admin_accounts`. Do not keep retrying and do not drop or rename application tables to get past the error.

For an existing installation:

1. Take a verified full database backup and restore it to a disposable clone. Keep production untouched during reconciliation.
2. Inspect the cloned schema and compare it with every `up()` method in `app/Database/Migrations` through `2026-11-11-064420_ProgramsAssignment.php`. Confirm all tables, columns, and later alterations from those legacy migrations are already present. A table-name-only check is not sufficient.
3. If, and only if, the clone exactly contains the results of all those legacy migrations, baseline those **legacy versions only** in the configured CodeIgniter `migrations` history table. Use each filename's digits-only version, its class name, the configured database group (normally `default`), and namespace `App\Database\Migrations`. Keep the attendance workflow migration `2026-11-19-000001_AttendanceWorkflow` and the weekday migration `2026-11-19-000002_AddAttendanceScheduleDayOfWeek` unrecorded so CodeIgniter applies them normally.
4. Run `php spark migrate --all` on the clone. Confirm the Shield migration and portal-account import succeed, existing records remain intact, and valid legacy credentials authenticate. Only then repeat the reviewed baseline and migration steps against production during a planned backup window.
5. If any legacy migration effect is missing or uncertain, stop and write/review a corrective migration for that schema difference. Do not mark the missing migration as applied.

If an earlier `InitialData` seed attempt failed after inserting sample records because the Shield `users` table was missing, do not rerun the non-idempotent seeder. Run `php spark migrate --all`; the account synchronization migration will import the already-inserted profile accounts.

If the database already has a `migrations` table, preserve its history and reconcile only after reviewing its rows. Never clear the table, invent batches, or mark versions applied based on table names alone. For new installations, use the normal `php spark migrate` command on an empty database; no baseline step is needed.
