1, skip the [checked] line.
2, do the non-checked line after that you may check it.
3, make a suggestion here at the buttom.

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

Suggestion: Add automated login-rate-limit tests that simulate 5 failures, verify the 30-second lock, then verify 3 failures trigger the next lock.
