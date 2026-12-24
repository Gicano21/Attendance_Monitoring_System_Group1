1, skip the [checked] line.
2, do all non-checked line after that you may check them.
3, make a suggestions here at the buttom.
4, [undecided] skip, the developer is still thinking of it's significance.

[checked] In Database migration student gender should be Enum constraints is ["Male", "Female"].
[checked] In admin enrolled students the students can have multiple course assignments while only having one program.
[checked] Implement the codeigniter4 shield for authintication and authorization.
[checked] Change the design fitting for school system use Bootstrap for styling.
[checked] So Admin can restore deleted data Implement a soft delete.
[checked] Continue the esp32 route I made as endpoint of qrcode scanner for id and role, there after checking for either student or instructor from database check the id then negate the in_campus field then confirm if there are schedule/set attendance for them (for instructor it's daily monitored, for student instructors set their attendace) then time_in and of course if there are not yet schedules for student there will be function that will monitor if there are current active attendance and whose in_campus not yet time_in for that. The scanner code is in esp32 that will send the data this will work after that, hope you understand the logic.
[checked] Keep the design as Neobrutalism but change the pallet color as fitting for my school, I'll give you the reference of that in C:\Users\berja\OneDrive\Desktop\CodeIgniterProjects\Attendance_Monitoring_System\Attendance_Monitoring_System/themecolorreference, just make sure it's presentable and don't make things complicated.
[checked] For designs and features make a see password using the classic close/open eye in the input for password fields and add a Remember me button.
[checked] Fix verified attendance timezone mismatch by setting the application timezone to Asia/Manila, matching campus/MySQL time. Verify student and instructor QR scans and the minute attendance command against an active local schedule.
[checked] Verify early-arrival attendance monitoring by marking an enrolled student on campus before creating a schedule that activates shortly afterward, then confirm the running monitor records one IN time-in without duplicates.
[checked] Security feature,Anti-brute force lock 30 seconds after 5 failed logins, then allow 3 tries after each cooldown.
[undecided] Suggestion: Add automated login-rate-limit tests that simulate 5 failures, verify the 30-second lock, then verify 3 failures trigger the next lock.
[checked] As a responsive website make it more compact on mobile view more so on navbar.
[checked] The time in is not working as planned, for students and instructor it did time in for once but for the secound time in on a diffirent week or diffirent schedule you cannot time maybe because it detect theres already one but they should be diffirent schedules so it shouldn't affect each other, fix that issues.
[checked] While it's Neobrutalism the design is not aligned to my school so use this as reference to the design https://librarylsdi.liveblog365.com/library-ci4/public/index.php/student/login while keeping Neobrutalism
[checked] Also the school logo is in themecolorreference use it.
[checked] The navbar for mobile should be togglelable since it's taking too much space you should know that.
[checked] The logo is better if it was displayed on left and the login card on right on desktop and for mobile find a better design the current is not presentable, consider the UX for this.
[undecided] Add a browser smoke test for the mobile navigation and login split layout.
[checked] For design background use this image /themecolorreference/library-background.jpg and for the color palete refer to this /themecolorreference/loginpage.png although it should still be Neobrutalism it should go the design direction and color the school represent (the color pallete as the image provided will revolve to rgb(33, 69, 55) color).
[checked] The navbar toggle on mobile view is better if it's dropdown.
[undecided] Keep login and mobile navigation screenshots in the repository or CI smoke-test baseline so future layout changes can be reviewed visually.
[checked] "This thing is already done but the 'YOUR ATTENDANCE WINDOWS list' should be selectable because the user will not bother typing that on URL, I also saw the same problem to other related pages so I need you to do this work again to follow UX/UI" In Instructor from Students Attendance, the instructor should be able to select in YOUR ATTENDANCE WINDOWS list and see the students attendance specific to attendance schedule selected, and because the weekly schedule have different dates it should also be list so the instructor will select to specific date and see the attendance record there. example the instructor select in YOUR ATTENDANCE WINDOWS |Saturday|BSIT|IT|13:00–14:00| then go to another page and see the list of dates that has attendance of said schedule then select |december|12|2026| and go to the next page with list of students that attended on `schedule |Saturday|BSIT|IT|13:00–14:00|` `date |december|12|2026|`.
[checked] Because soft delete is implemented here the admin pages is being crowded with deleted records, so make a nav named Deleted Records and in it is an option of which deleted record to see, so if the admin select an option it will go to a pages with list of deleted records the admin selected, in this method the deleted records is only accesseble to Deleted Records nav and to make it more user friedly the options of Deleted Records has a counter of records that can be restore.
[checked] Fix this issue/error written in dir Attendance_Monitoring_System_Group1/error.md
[checked] The Deleted Records nav is not close to my vision, that nav of Deleted Records should not have numbers on it but if the user/admin click on it then it will go to a page of Deleted Records in that page an option of what Deleted Records is listed for the admin to choose where beside it is the number of it's record deleted, if the admin select one of those then it will go to a page with list of Deleted Records the admin chooses.
[checked] Add pagination to the attendance date and student lists so large class histories remain easy to browse.
[checked] Pages in admin is crowded, so in it's Instructors page the ADD INSTRUCTOR is accesable throught a button so it only shows a card like modal same for ASSIGN AN INSTRUCTOR TO A PROGRAM/COURSE, do the same to Enrolled Students ADD STUDENT, Programs ADD PROGRAM, and Course ADD COURSE. you may test and verify all of it works as I says.
[checked] I need you to test the website/program for UI/UX, Vulnerabilities, and other thing a school website should possess. fix whats wrong what could went wrong and if an unexpected error happen it should go back to where it was previewsly with warning message of unexpected error, then suggest what could be added and how the UI/UX should be to make it better.

Suggestions:
[checked] Add Playwright or browser smoke tests for mobile navigation, login layout, and every add-record dialog.
[checked] Add database health monitoring and a friendly maintenance page with a visible return action.
[checked] Add audit logs and export controls for deleted-record restores and authentication changes.
[checked] Fix deleted-record restore rollback/account reactivation and log login lockout security events.
[checked] Store the previous authentication password hash and add individual audit-log password rollback actions.
[checked] instead of students information on it's dashboard makee a student's profile with their information in there and it's accessable though their name on topleft of navbar, the same thing for instructor.
[checked] Make a manual of this project for the one who will set this up, Admin, Instructor, and Student. Create that in Manual.md. Admin, Instructor, and Student manual specifically have pages per instruction to for visual I'll be providing that on doc file what I need you to do is if an image is requared add a [picture of] indication of what I should add, of course it's a page related to this project.