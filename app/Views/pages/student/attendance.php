<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/page-heading') ?>
<section class="panel student-profile-panel" aria-labelledby="student-profile-heading">
    <div class="section-title">
        <div>
            <h2 id="student-profile-heading">Student information</h2>
            <p class="muted">Verify that this account belongs to you.</p>
        </div>
        <?php if (!empty($studentProfile)): ?>
            <span class="status <?= (int) $studentProfile['in_campus'] === 1 ? 'status-in' : 'status-out' ?>">
                <?= (int) $studentProfile['in_campus'] === 1 ? 'On campus' : 'Off campus' ?>
            </span>
        <?php endif ?>
    </div>
    <?php if (!empty($studentProfile)): ?>
        <dl class="student-profile-grid">
            <div><dt>Student ID</dt><dd><?= esc((string) $studentProfile['student_id']) ?></dd></div>
            <div><dt>Name</dt><dd><?= esc($studentProfile['name']) ?></dd></div>
            <div><dt>Program</dt><dd><?= esc(trim(($studentProfile['program_acronym'] ?? '') . ' ' . ($studentProfile['program'] ?? ''))) ?></dd></div>
            <div><dt>Year level</dt><dd><?= esc($studentProfile['year'] ?? 'Unassigned') ?></dd></div>
            <div><dt>Semester</dt><dd><?= esc($studentProfile['semester'] ?? 'Unassigned') ?></dd></div>
            <div><dt>Section</dt><dd><?= esc($studentProfile['section'] ?? 'Unassigned') ?></dd></div>
            <div><dt>Gender</dt><dd><?= esc($studentProfile['gender'] ?? 'Unassigned') ?></dd></div>
            <div><dt>Courses</dt><dd><?= esc($studentProfile['courses'] === [] ? 'Unassigned' : implode(', ', $studentProfile['courses'])) ?></dd></div>
        </dl>
    <?php else: ?>
        <p class="empty">Student information is unavailable.</p>
    <?php endif ?>
</section>
<?php $recordsTitle = 'Your attendance history'; ?>
<?php $recordsDescription = 'Attendance scans associated with your account.'; ?>
<?= $this->include('partials/attendance-records') ?>
<?= $this->endSection() ?>
