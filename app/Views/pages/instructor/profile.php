<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/page-heading') ?>
<section class="panel student-profile-panel" aria-labelledby="instructor-profile-heading">
    <div class="section-title">
        <div>
            <h2 id="instructor-profile-heading">Instructor information</h2>
            <p class="muted">Account and assignment profile.</p>
        </div>
        <span class="status <?= (int) $instructorProfile['in_campus'] === 1 ? 'status-in' : 'status-out' ?>">
            <?= (int) $instructorProfile['in_campus'] === 1 ? 'On campus' : 'Off campus' ?>
        </span>
    </div>
    <dl class="student-profile-grid">
        <div><dt>Instructor ID</dt><dd><?= esc((string) $instructorProfile['instructor_id']) ?></dd></div>
        <div><dt>Name</dt><dd><?= esc($instructorProfile['name']) ?></dd></div>
        <div><dt>Gender</dt><dd><?= esc($instructorProfile['gender'] ?? 'Unassigned') ?></dd></div>
        <div><dt>Birth date</dt><dd><?= esc($instructorProfile['birth_date'] ?? 'Unassigned') ?></dd></div>
    </dl>
</section>
<section class="panel">
    <div class="section-title"><div><h2>Assignments</h2><p class="muted">Programs and courses assigned to this account.</p></div></div>
    <?php if ($instructorProfile['assignments'] !== []): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Program</th><th>Course</th><th>Level</th><th>Year</th><th>Semester</th><th>Section</th></tr></thead>
                <tbody>
                <?php foreach ($instructorProfile['assignments'] as $assignment): ?>
                    <tr>
                        <td><?= esc($assignment['program_acronym']) ?></td>
                        <td><?= esc($assignment['course_acronym']) ?></td>
                        <td><?= esc($assignment['instructor_level']) ?></td>
                        <td><?= esc($assignment['year'] ?? '—') ?></td>
                        <td><?= esc($assignment['semester'] ?? '—') ?></td>
                        <td><?= esc($assignment['section'] ?? '—') ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty">No assignments are currently recorded.</p>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
