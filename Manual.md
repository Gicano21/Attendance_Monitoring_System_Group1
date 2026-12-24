# Attendance Monitoring System Manual

This manual is organized for the person setting up the system and for each user role. Insert project screenshots where `[Picture of: ...]` placeholders appear.

<div style="page-break-after: always;"></div>

## System setup

### Requirements

- PHP 8.1 or newer
- Composer
- MySQL or MariaDB
- Node.js and npm (for browser smoke tests)
- A web server such as Apache or PHP's development server

### Installation

1. Copy the project files to the deployment server.
2. Run `composer install`.
3. Copy `env` to `.env` and set the application URL and environment.
4. Configure MySQL credentials and timezone in `.env`/application configuration.
5. Create the database and run migrations with `php spark migrate`.
6. Run seeders if initial accounts and reference data are required.
7. Set `writable/` and required public-upload directories as writable by the web server.
8. Configure the web server document root to `public/`.
9. Start the application and verify `/health/database`.

[Picture of: system installation and environment configuration]

### Initial administrator account

Create or seed the administrator account, then sign in through the administrator login page. Change the default password immediately and record credentials securely. Shield groups and portal account mappings must match the administrator, instructor, and student roles.

[Picture of: administrator login and initial account setup]

### Database and maintenance

Back up the database regularly. If `/health/database` reports a problem, use the maintenance page's return action after the database service is restored. Restore deleted records only after confirming the record and account dependencies.

[Picture of: database health and maintenance pages]

<div style="page-break-after: always;"></div>

# Administrator Manual

## 1. Sign in

Open the administrator portal, enter the administrator account ID and password, then submit the form.

[Picture of: administrator login page]

## 2. Navigation

Use the sidebar or mobile navigation dropdown to open attendance, instructors, enrolled students, programs, courses, deleted records, authentication, and audit log pages.

[Picture of: administrator desktop navigation]

[Picture of: administrator mobile navigation]

## 3. Manage instructors

Open **Instructors**, use **Add Instructor** to open the add-record dialog, complete the fields, and save. Use edit, delete, and restore actions as permitted.

[Picture of: instructors list]

[Picture of: add instructor dialog]

## 4. Assign instructors

Open the assignment action/dialog on Instructors, select the instructor and assigned program/course scope, and save. Review the resulting assignment in the instructors page.

[Picture of: instructor assignment dialog]

## 5. Manage enrolled students

Open **Enrolled Students**, use **Add Student** to open the dialog, complete personal and academic fields, and save. Edit or remove records only after verifying the selected student.

[Picture of: enrolled students list]

[Picture of: add student dialog]

## 6. Manage programs and courses

Open **Programs** or **Courses**, select Add, complete the dialog, and save. Use edit/delete controls for existing records.

[Picture of: add program dialog]

[Picture of: add course dialog]

## 7. Deleted records

Open **Deleted Records**, select a record type, review the deleted-record count, and open the desired list. Confirm a restore action; verify related account, assignment, and enrollment status afterward.

[Picture of: deleted records type selection]

[Picture of: deleted records list and restore action]

## 8. Authentication and audit logs

Use **Change Authentication** to update the administrator password. Review authentication changes and deleted-record restores in **Audit Log**, and use export controls where available.

[Picture of: change authentication page]

[Picture of: audit log and export controls]

<div style="page-break-after: always;"></div>

# Instructor Manual

## 1. Sign in

Open the instructor portal, enter the instructor account ID and password, then submit the form.

[Picture of: instructor login page]

## 2. Open the instructor profile

Select the account name in the top-left/topbar area to open **Instructor Profile**. The profile shows identity, campus status, and assignments.

[Picture of: instructor name/profile link]

[Picture of: instructor profile page]

## 3. Review attendance windows

Open **Students Attendance** and select an item from **Your attendance windows**. Choose a date, then review the students who attended that schedule/date.

[Picture of: instructor attendance windows]

[Picture of: attendance dates selection]

[Picture of: student attendance results]

## 4. Manage students

Open **Students** to review students available to your assigned scope. Use permitted edit/delete actions and verify changes against the assigned program/course.

[Picture of: instructor student list]

## 5. Set attendance

Open **Set Attendance**, complete the schedule fields, and save. Confirm the resulting schedule in the attendance windows list.

[Picture of: set attendance page]

## 6. Change authentication

Open **Change Authentication**, enter the current password and a matching new password, then submit.

[Picture of: instructor change authentication page]

<div style="page-break-after: always;"></div>

# Student Manual

## 1. Sign in

Open the student portal, enter the student account ID and password, then submit the form.

[Picture of: student login page]

## 2. Open the student profile

Select the account name in the top-left/topbar area to open **Student Profile**. Review student ID, name, program, year, semester, section, gender, courses, and campus status.

[Picture of: student name/profile link]

[Picture of: student profile page]

## 3. Review attendance

Open **Show Attendance** to view attendance records associated with the account. Check schedule and scan details if a record appears incorrect.

[Picture of: student attendance history]

## 4. Change authentication

Open **Change Authentication**, enter the current password and a matching new password, then submit.

[Picture of: student change authentication page]

<div style="page-break-after: always;"></div>

# Troubleshooting

- **Cannot sign in:** verify role, account ID, password, account active status, and lockout timer.
- **Profile is unavailable:** confirm the account record exists and is not deleted.
- **Database maintenance:** stop normal changes, restore database service, verify `/health/database`, then use the maintenance return action.
- **Unexpected page error:** return to the previous page, preserve the error message/details, and notify the administrator or support person.
- **Browser layout issue:** include browser/device, screen width, route, and a screenshot in the report.

# Browser smoke tests

After installation or UI changes, run:

```bash
npx playwright test
```

Tests should cover desktop/mobile login layout, mobile navigation, add-record dialogs, and profile navigation.
