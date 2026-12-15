<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<?php $dayNames = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday']; ?>
<?= $this->include('partials/page-heading') ?>
<section class="panel attendance-window-panel">
    <div class="section-title">
        <div><h2>Your attendance windows</h2><p class="muted">Select a schedule to review its dates and student attendance.</p></div>
    </div>
    <div class="attendance-window-grid">
        <?php foreach ($rows as $row): ?>
            <?php $dayLabel = $row['day_of_week'] === null ? date('l, Y-m-d', strtotime($row['schedule_date'])) : ($dayNames[(int) $row['day_of_week']] ?? 'Unknown day'); ?>
            <a class="attendance-window-card" href="<?= site_url('instructor/attendance/windows/' . $row['schedule_id']) ?>">
                <span class="attendance-window-day"><?= esc($dayLabel) ?></span>
                <span class="attendance-window-details">
                    <strong><?= esc($row['program_acronym']) ?> · <?= esc($row['course_acronym']) ?></strong>
                    <span><?= esc(substr($row['starts_at'], 0, 5) . '–' . substr($row['ends_at'], 0, 5)) ?></span>
                </span>
                <span class="attendance-window-action">View dates <span aria-hidden="true">→</span></span>
            </a>
        <?php endforeach ?>
    </div>
    <?php if ($rows === []): ?>
        <div class="empty-state">
            <strong>No attendance windows yet</strong>
            <span>Create a schedule before reviewing student attendance.</span>
            <a class="button button-primary" href="<?= site_url('instructor/schedules') ?>">Set an attendance window</a>
        </div>
    <?php endif ?>
</section>
<?= $this->include('partials/attendance-records') ?>
<?= $this->endSection() ?>
