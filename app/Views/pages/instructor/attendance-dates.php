<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/page-heading') ?>
<?php
$dayNames = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
$dayLabel = $schedule['day_of_week'] === null
    ? date('l, Y-m-d', strtotime($schedule['schedule_date']))
    : ($dayNames[(int) $schedule['day_of_week']] ?? 'Unknown day');
$timeLabel = substr($schedule['starts_at'], 0, 5) . '–' . substr($schedule['ends_at'], 0, 5);
?>
<section class="panel attendance-detail-panel">
    <div class="section-title">
        <div>
            <h2>Attendance dates</h2>
            <p class="muted">Select a date to view the students who attended this schedule.</p>
        </div>
        <a class="button" href="<?= site_url('instructor/attendance') ?>">Back to attendance windows</a>
    </div>
    <div class="schedule-summary" aria-label="Selected attendance schedule">
        <div><span>Class day</span><strong><?= esc($dayLabel) ?></strong></div>
        <div><span>Program</span><strong><?= esc($schedule['program_acronym']) ?></strong></div>
        <div><span>Course</span><strong><?= esc($schedule['course_acronym']) ?></strong></div>
        <div><span>Time</span><strong><?= esc($timeLabel) ?></strong></div>
    </div>
    <div class="attendance-date-grid">
        <?php foreach ($dates as $date): ?>
            <a class="attendance-date-card" href="<?= site_url('instructor/attendance/windows/' . $schedule['schedule_id'] . '/' . $date['attendance_date']) ?>">
                <span class="attendance-date-month"><?= esc(date('F Y', strtotime($date['attendance_date']))) ?></span>
                <strong><?= esc(date('j', strtotime($date['attendance_date']))) ?></strong>
                <span><?= esc((string) $date['student_count']) ?> <?= $date['student_count'] === 1 ? 'student' : 'students' ?> attended</span>
                <span class="attendance-window-action">View students <span aria-hidden="true">→</span></span>
            </a>
        <?php endforeach ?>
    </div>
    <?php if ($dates === []): ?>
        <div class="empty-state">
            <strong>No attendance dates yet</strong>
            <span>Student scans for this schedule will appear here.</span>
        </div>
    <?php endif ?>
    <?php if ($pagination['lastPage'] > 1): ?>
        <nav class="pagination" aria-label="Attendance date pages">
            <?php if ($pagination['currentPage'] > 1): ?>
                <a class="button" href="<?= esc($pagination['baseUrl']) ?>?page=<?= $pagination['currentPage'] - 1 ?>">Previous</a>
            <?php endif ?>
            <span class="muted">Page <?= $pagination['currentPage'] ?> of <?= $pagination['lastPage'] ?> (<?= $pagination['total'] ?> dates)</span>
            <?php if ($pagination['currentPage'] < $pagination['lastPage']): ?>
                <a class="button" href="<?= esc($pagination['baseUrl']) ?>?page=<?= $pagination['currentPage'] + 1 ?>">Next</a>
            <?php endif ?>
        </nav>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
