<?php $isEdit = $page === 'edit'; ?>
<?php $resourceName = $isEdit ? $resource : $page; ?>
<?php $config = [
    'programs' => ['program_id', 'Program'],
    'courses' => ['course_id', 'Course'],
    'students' => ['student_id', 'Student'],
    'instructors' => ['instructor_id', 'Instructor'],
][$resourceName]; ?>
<?php if ($isEdit): ?>
<section class="panel resource-panel">
    <div class="section-title">
        <div><h2>Edit <?= esc(rtrim($config[1], 's')) ?></h2><p class="muted">Manage <?= esc(strtolower($config[1])) ?> records.</p></div>
    </div>
    <form method="post" action="<?= site_url(($role === 'admin' ? 'myadmin' : 'instructor') . '/' . $resourceName . '/save') ?>" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= esc($record[$config[0]] ?? 0) ?>">
        <?php foreach ($columns as $field): ?>
            <label><?= esc($labels[$field] ?? ucfirst(str_replace('_', ' ', $field))) ?>
                <?php if ($field === 'gender'): ?>
                    <?php $gender = old($field, $record[$field] ?? ''); ?>
                    <select name="gender" required>
                        <option value="">Choose gender</option>
                        <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                <?php else: ?>
                    <input name="<?= esc($field) ?>" value="<?= esc(old($field, $record[$field] ?? '')) ?>" <?= in_array($field, ['first_name', 'last_name', 'birth_date', 'program', 'program_acronym', 'course', 'course_acronym'], true) ? 'required' : '' ?> <?= $field === 'birth_date' ? 'type="date"' : 'type="text"' ?>>
                <?php endif ?>
            </label>
        <?php endforeach ?>
        <?php if ($resourceName === 'students' && (!$isEdit || $role === 'admin')): ?>
            <?php $currentEnrolment = $enrolments[0] ?? []; ?>
            <?php $selectedProgram = (string) old('program_id', $currentEnrolment['program_id'] ?? ''); ?>
            <label>Program<select name="program_id" required><option value="">Choose a program</option>
                <?php foreach ($lookup['programs'] as $option): ?><option value="<?= esc($option['program_id']) ?>" <?= $selectedProgram === (string) $option['program_id'] ? 'selected' : '' ?>><?= esc($option['program_acronym'] . ' · ' . $option['program']) ?></option><?php endforeach ?>
            </select></label>
            <fieldset class="course-assignment-fieldset">
                <legend>Course assignments (select one or more)</legend>
                <?php $selectedCourses = old('course_ids', array_column($enrolments, 'course_id')); $selectedCourses = is_array($selectedCourses) ? array_map('strval', $selectedCourses) : []; ?>
                <?php if ($lookup['courses'] === []): ?>
                    <p class="empty">No student course assignments are available.</p>
                <?php else: ?>
                    <div class="course-checkbox-list">
                        <?php foreach ($lookup['courses'] as $option): ?>
                            <label class="course-checkbox">
                                <input type="checkbox" name="course_ids[]" value="<?= esc($option['course_id']) ?>" <?= in_array((string) $option['course_id'], $selectedCourses, true) ? 'checked' : '' ?>>
                                <span><strong><?= esc($option['course_acronym']) ?></strong> · <?= esc($option['course']) ?></span>
                            </label>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            </fieldset>
            <p class="muted student-enrolment-note">The selected program and academic details apply to every selected course.</p>
            <label>Year level<select name="year_id" required><option value="">Choose a year</option>
                <?php foreach ($lookup['years'] as $option): ?><option value="<?= esc($option['year_id']) ?>" <?= (string) old('year_id', $currentEnrolment['year_id'] ?? '') === (string) $option['year_id'] ? 'selected' : '' ?>><?= esc($option['year']) ?></option><?php endforeach ?>
            </select></label>
            <label>School year<select name="school_year_id" required><option value="">Choose a school year</option>
                <?php foreach ($lookup['school_years'] as $option): ?><option value="<?= esc($option['school_year_id']) ?>" <?= (string) old('school_year_id', $currentEnrolment['school_year_id'] ?? '') === (string) $option['school_year_id'] ? 'selected' : '' ?>><?= esc($option['year']) ?></option><?php endforeach ?>
            </select></label>
            <label>Semester<select name="semester_id" required><option value="">Choose a semester</option>
                <?php foreach ($lookup['semesters'] as $option): ?><option value="<?= esc($option['semester_id']) ?>" <?= (string) old('semester_id', $currentEnrolment['semester_id'] ?? '') === (string) $option['semester_id'] ? 'selected' : '' ?>><?= esc($option['semester']) ?></option><?php endforeach ?>
            </select></label>
            <label>Section<select name="section_id" required><option value="">Choose a section</option>
                <?php foreach ($lookup['sections'] as $option): ?><option value="<?= esc($option['sections_id']) ?>" <?= (string) old('section_id', $currentEnrolment['section_id'] ?? '') === (string) $option['sections_id'] ? 'selected' : '' ?>><?= esc($option['section']) ?></option><?php endforeach ?>
            </select></label>
        <?php endif ?>
        <?php if (in_array($resourceName, ['students', 'instructors'], true)): ?>
            <label><?= $isEdit ? 'New password (optional)' : 'Initial password' ?>
                <input name="password" type="password" <?= $isEdit ? '' : 'required minlength="8"' ?> minlength="8" autocomplete="new-password">
            </label>
        <?php endif ?>
        <div class="form-actions"><button class="button button-primary" type="submit"><?= $isEdit ? 'Save changes' : 'Add record' ?></button>
            <a class="button button-secondary" href="<?= site_url(($role === 'admin' ? 'myadmin' : 'instructor') . '/' . $resourceName) ?>">Cancel</a>
        </div>
    </form>
</section>
<?php endif ?>

<?php if (!$isEdit): ?>
    <section class="panel table-panel resource-list-panel">
        <div class="section-title resource-list-heading">
            <div><h2>Current <?= esc($config[1]) ?> records</h2><p class="muted">Manage active <?= esc(strtolower($config[1])) ?> records.</p></div>
            <button class="button button-primary" type="button" data-dialog-open="add-<?= esc($resourceName) ?>-dialog">Add <?= esc(rtrim($config[1], 's')) ?></button>
        </div>
        <div class="table-wrap"><table>
            <thead><tr><th>ID</th><?php foreach ($columns as $field): ?><th><?= esc($labels[$field]) ?></th><?php endforeach ?><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr><td><?= esc($row[$config[0]]) ?></td><?php foreach ($columns as $field): ?><td><?= esc($row[$field]) ?></td><?php endforeach ?>
                    <td class="actions">
                        <a class="text-link" href="<?= site_url('myadmin/' . $resourceName . '/edit/' . $row[$config[0]]) ?>">Edit</a>
                        <form method="post" action="<?= site_url('myadmin/' . $resourceName . '/delete/' . $row[$config[0]]) ?>" onsubmit="return confirm('Delete this record?')"><?= csrf_field() ?><button class="text-button text-danger" type="submit">Delete</button></form>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if ($rows === []): ?><tr><td colspan="<?= count($columns) + 2 ?>" class="empty">No records yet.</td></tr><?php endif ?>
            </tbody>
        </table></div>
    </section>

    <dialog id="add-<?= esc($resourceName) ?>-dialog" class="resource-dialog" aria-labelledby="add-<?= esc($resourceName) ?>-title"<?= (string) old('id') === '0' ? ' open' : '' ?>>
        <div class="dialog-heading">
            <div>
                <span class="dialog-eyebrow">Admin action</span>
                <h2 id="add-<?= esc($resourceName) ?>-title">Add <?= esc(rtrim($config[1], 's')) ?></h2>
                <p class="muted">Create a new <?= esc(strtolower(rtrim($config[1], 's'))) ?> record.</p>
            </div>
            <button class="dialog-close" type="button" data-dialog-close aria-label="Close dialog">&times;</button>
        </div>
        <form method="post" action="<?= site_url(($role === 'admin' ? 'myadmin' : 'instructor') . '/' . $resourceName . '/save') ?>" class="form-grid resource-dialog-form">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="0">
            <?php foreach ($columns as $field): ?>
                <label><?= esc($labels[$field] ?? ucfirst(str_replace('_', ' ', $field))) ?>
                    <?php if ($field === 'gender'): ?>
                        <select name="gender" required>
                            <option value="">Choose gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    <?php else: ?>
                        <input name="<?= esc($field) ?>" value="<?= esc(old($field, '')) ?>" <?= in_array($field, ['first_name', 'last_name', 'birth_date', 'program', 'program_acronym', 'course', 'course_acronym'], true) ? 'required' : '' ?> <?= $field === 'birth_date' ? 'type="date"' : 'type="text"' ?>>
                    <?php endif ?>
                </label>
            <?php endforeach ?>
            <?php if ($resourceName === 'students' && $role === 'admin'): ?>
                <label>Program<select name="program_id" required><option value="">Choose a program</option>
                    <?php foreach ($lookup['programs'] as $option): ?><option value="<?= esc($option['program_id']) ?>" <?= (string) old('program_id') === (string) $option['program_id'] ? 'selected' : '' ?>><?= esc($option['program_acronym'] . ' · ' . $option['program']) ?></option><?php endforeach ?>
                </select></label>
                <fieldset class="course-assignment-fieldset">
                    <legend>Course assignments (select one or more)</legend>
                    <?php $selectedCourses = old('course_ids', []); $selectedCourses = is_array($selectedCourses) ? array_map('strval', $selectedCourses) : []; ?>
                    <div class="course-checkbox-list">
                        <?php foreach ($lookup['courses'] as $option): ?>
                            <label class="course-checkbox">
                                <input type="checkbox" name="course_ids[]" value="<?= esc($option['course_id']) ?>" <?= in_array((string) $option['course_id'], $selectedCourses, true) ? 'checked' : '' ?>>
                                <span><strong><?= esc($option['course_acronym']) ?></strong> · <?= esc($option['course']) ?></span>
                            </label>
                        <?php endforeach ?>
                    </div>
                </fieldset>
                <p class="muted student-enrolment-note">The selected program and academic details apply to every selected course.</p>
                <label>Year level<select name="year_id" required><option value="">Choose a year</option>
                    <?php foreach ($lookup['years'] as $option): ?><option value="<?= esc($option['year_id']) ?>" <?= (string) old('year_id') === (string) $option['year_id'] ? 'selected' : '' ?>><?= esc($option['year']) ?></option><?php endforeach ?>
                </select></label>
                <label>School year<select name="school_year_id" required><option value="">Choose a school year</option>
                    <?php foreach ($lookup['school_years'] as $option): ?><option value="<?= esc($option['school_year_id']) ?>" <?= (string) old('school_year_id') === (string) $option['school_year_id'] ? 'selected' : '' ?>><?= esc($option['year']) ?></option><?php endforeach ?>
                </select></label>
                <label>Semester<select name="semester_id" required><option value="">Choose a semester</option>
                    <?php foreach ($lookup['semesters'] as $option): ?><option value="<?= esc($option['semester_id']) ?>" <?= (string) old('semester_id') === (string) $option['semester_id'] ? 'selected' : '' ?>><?= esc($option['semester']) ?></option><?php endforeach ?>
                </select></label>
                <label>Section<select name="section_id" required><option value="">Choose a section</option>
                    <?php foreach ($lookup['sections'] as $option): ?><option value="<?= esc($option['sections_id']) ?>" <?= (string) old('section_id') === (string) $option['sections_id'] ? 'selected' : '' ?>><?= esc($option['section']) ?></option><?php endforeach ?>
                </select></label>
            <?php endif ?>
            <?php if (in_array($resourceName, ['students', 'instructors'], true)): ?>
                <label>Initial password<input name="password" type="password" required minlength="8" autocomplete="new-password"></label>
            <?php endif ?>
            <div class="form-actions"><button class="button button-primary" type="submit">Add record</button></div>
        </form>
    </dialog>

<?php endif ?>

<?php if ($resourceName === 'instructors'): ?>
    <?php if ($isEdit): ?>
    <section class="panel">
        <h2>Program/Course assignments</h2>
        <p class="muted">Manage the instructor assignments used for schedules and student enrolment.</p>
        <?php if ($lookup['instructors'] === [] || $lookup['levels'] === [] || $lookup['programs'] === [] || $lookup['courses'] === [] || $lookup['years'] === [] || $lookup['semesters'] === [] || $lookup['sections'] === []): ?>
            <p class="empty">Add instructors, levels, programs, courses, year levels, semesters, and sections before creating assignments.</p>
        <?php else: ?>
            <form method="post" action="<?= site_url('myadmin/assignments/save') ?>" class="form-grid">
                <?= csrf_field() ?>
                <?php if ($isEdit): ?>
                    <input type="hidden" name="instructor_id" value="<?= esc($record['instructor_id']) ?>">
                    <input type="hidden" name="return_to" value="edit">
                    <p class="muted"><?= esc($record['first_name'] . ' ' . $record['last_name']) ?></p>
                <?php else: ?>
                    <label>Instructor<select name="instructor_id" required><option value="">Choose instructor</option><?php foreach ($lookup['instructors'] as $option): ?><option value="<?= esc($option['instructor_id']) ?>"><?= esc($option['first_name'] . ' ' . $option['last_name']) ?></option><?php endforeach ?></select></label>
                <?php endif ?>
                <label>Instructor level<select name="instructor_level_id" required><option value="">Choose level</option><?php foreach ($lookup['levels'] as $option): ?><option value="<?= esc($option['instructor_level_id']) ?>"><?= esc($option['instructor_level']) ?></option><?php endforeach ?></select></label>
                <label>Program<select name="program_id" required><option value="">Choose program</option><?php foreach ($lookup['programs'] as $option): ?><option value="<?= esc($option['program_id']) ?>"><?= esc($option['program_acronym'] . ' · ' . $option['program']) ?></option><?php endforeach ?></select></label>
                <label>Course<select name="course_id" required><option value="">Choose course</option><?php foreach ($lookup['courses'] as $option): ?><option value="<?= esc($option['course_id']) ?>"><?= esc($option['course_acronym'] . ' · ' . $option['course']) ?></option><?php endforeach ?></select></label>
                <label>Year level<select name="year_id" required><option value="">Choose year level</option><?php foreach ($lookup['years'] as $option): ?><option value="<?= esc($option['year_id']) ?>"><?= esc($option['year']) ?></option><?php endforeach ?></select></label>
                <label>Semester<select name="semester_id" required><option value="">Choose semester</option><?php foreach ($lookup['semesters'] as $option): ?><option value="<?= esc($option['semester_id']) ?>"><?= esc($option['semester']) ?></option><?php endforeach ?></select></label>
                <label>Section<select name="section_id" required><option value="">Choose section</option><?php foreach ($lookup['sections'] as $option): ?><option value="<?= esc($option['sections_id']) ?>"><?= esc($option['section']) ?></option><?php endforeach ?></select></label>
                <div class="form-actions"><button class="button button-primary" type="submit"><?= $isEdit ? 'Add assignment' : 'Save assignment' ?></button></div>
            </form>
        <?php endif ?>
    </section>
    <?php endif ?>
    <?php if (!$isEdit): ?>
    <dialog id="assign-instructor-dialog" class="resource-dialog" aria-labelledby="assign-instructor-title"<?= old('instructor_id') !== null ? ' open' : '' ?>>
        <div class="dialog-heading">
            <div>
                <span class="dialog-eyebrow">Instructor assignment</span>
                <h2 id="assign-instructor-title">Assign to a program/course</h2>
                <p class="muted">Choose the instructor and academic assignment details.</p>
            </div>
            <button class="dialog-close" type="button" data-dialog-close aria-label="Close dialog">&times;</button>
        </div>
        <?php if ($lookup['instructors'] === [] || $lookup['levels'] === [] || $lookup['programs'] === [] || $lookup['courses'] === [] || $lookup['years'] === [] || $lookup['semesters'] === [] || $lookup['sections'] === []): ?>
            <p class="empty">Add instructors, levels, programs, courses, year levels, semesters, and sections before creating assignments.</p>
        <?php else: ?>
            <form method="post" action="<?= site_url('myadmin/assignments/save') ?>" class="form-grid resource-dialog-form">
                <?= csrf_field() ?>
                <label>Instructor<select name="instructor_id" required><option value="">Choose instructor</option><?php foreach ($lookup['instructors'] as $option): ?><option value="<?= esc($option['instructor_id']) ?>"><?= esc($option['first_name'] . ' ' . $option['last_name']) ?></option><?php endforeach ?></select></label>
                <label>Instructor level<select name="instructor_level_id" required><option value="">Choose level</option><?php foreach ($lookup['levels'] as $option): ?><option value="<?= esc($option['instructor_level_id']) ?>"><?= esc($option['instructor_level']) ?></option><?php endforeach ?></select></label>
                <label>Program<select name="program_id" required><option value="">Choose program</option><?php foreach ($lookup['programs'] as $option): ?><option value="<?= esc($option['program_id']) ?>"><?= esc($option['program_acronym'] . ' · ' . $option['program']) ?></option><?php endforeach ?></select></label>
                <label>Course<select name="course_id" required><option value="">Choose course</option><?php foreach ($lookup['courses'] as $option): ?><option value="<?= esc($option['course_id']) ?>"><?= esc($option['course_acronym'] . ' · ' . $option['course']) ?></option><?php endforeach ?></select></label>
                <label>Year level<select name="year_id" required><option value="">Choose year level</option><?php foreach ($lookup['years'] as $option): ?><option value="<?= esc($option['year_id']) ?>"><?= esc($option['year']) ?></option><?php endforeach ?></select></label>
                <label>Semester<select name="semester_id" required><option value="">Choose semester</option><?php foreach ($lookup['semesters'] as $option): ?><option value="<?= esc($option['semester_id']) ?>"><?= esc($option['semester']) ?></option><?php endforeach ?></select></label>
                <label>Section<select name="section_id" required><option value="">Choose section</option><?php foreach ($lookup['sections'] as $option): ?><option value="<?= esc($option['sections_id']) ?>"><?= esc($option['section']) ?></option><?php endforeach ?></select></label>
                <div class="form-actions"><button class="button button-primary" type="submit">Save assignment</button></div>
            </form>
        <?php endif ?>
    </dialog>
    <?php endif ?>
    <section class="panel table-panel resource-list-panel assignment-list-panel">
        <div class="section-title resource-list-heading">
            <div><h2>Instructor assignments</h2><p class="muted">Manage program and course assignments.</p></div>
            <?php if (!$isEdit): ?>
            <button class="button button-primary" type="button" data-dialog-open="assign-instructor-dialog">Assign an Instructor</button>
            <?php endif ?>
        </div>
        <div class="table-wrap"><table><thead><tr><th>Instructor</th><th>Level</th><th>Program</th><th>Course</th><th>Year level</th><th>Semester</th><th>Section</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($assignments as $assignment): ?><tr><td><?= esc($assignment['first_name'] . ' ' . $assignment['last_name']) ?></td><td><?= esc($assignment['instructor_level']) ?></td><td><?= esc($assignment['program_acronym']) ?></td><td><?= esc($assignment['course_acronym']) ?></td><td><?= esc($assignment['year'] ?? 'Unassigned') ?></td><td><?= esc($assignment['semester'] ?? 'Unassigned') ?></td><td><?= esc($assignment['section'] ?? 'Unassigned') ?></td><td><form method="post" action="<?= site_url('myadmin/assignments/delete/' . $assignment['faculty_id']) ?>" onsubmit="return confirm('Remove this assignment?')"><?= csrf_field() ?><?php if ($isEdit): ?><input type="hidden" name="instructor_id" value="<?= esc($record['instructor_id']) ?>"><input type="hidden" name="return_to" value="edit"><?php endif ?><button type="submit" class="text-button text-danger">Remove</button></form></td></tr><?php endforeach ?>
            <?php if ($assignments === []): ?><tr><td colspan="8" class="empty">No instructor assignments yet.</td></tr><?php endif ?>
        </tbody></table></div>
    </section>
<?php endif ?>
