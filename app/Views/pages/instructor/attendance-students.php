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
            <h2>Students attendance</h2>
            <p class="muted"><?= esc(date('l, F j, Y', strtotime($attendanceDate))) ?></p>
        </div>
        <a class="button" href="<?= site_url('instructor/attendance/windows/' . $schedule['schedule_id']) ?>">Back to dates</a>
    </div>
    <div class="schedule-summary" aria-label="Selected attendance schedule">
        <div><span>Class day</span><strong><?= esc($dayLabel) ?></strong></div>
        <div><span>Program</span><strong><?= esc($schedule['program_acronym']) ?></strong></div>
        <div><span>Course</span><strong><?= esc($schedule['course_acronym']) ?></strong></div>
        <div><span>Time</span><strong><?= esc($timeLabel) ?></strong></div>
    </div>
    <div class="table-wrap"><table><thead><tr><th>Student</th><th>Student ID</th><th>Time in</th><th>Status</th></tr></thead><tbody>
        <?php foreach ($students as $student): ?>
            <?php $name = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')); ?>
            <tr>
                <td><?= esc($name !== '' ? $name : 'Unknown student') ?></td>
                <td><?= esc((string) $student['participant_id']) ?></td>
                <td><?= esc(date('h:i A', strtotime($student['scanned_at']))) ?></td>
                <td><span class="status status-in">IN</span></td>
            </tr>
        <?php endforeach ?>
        <?php if ($students === []): ?><tr><td colspan="4" class="empty">No students attended this schedule on the selected date.</td></tr><?php endif ?>
    </tbody></table></div>
    <?php if ($pagination['lastPage'] > 1): ?>
        <nav class="pagination" aria-label="Student attendance pages">
            <?php if ($pagination['currentPage'] > 1): ?>
                <a class="button" href="<?= esc($pagination['baseUrl']) ?>?page=<?= $pagination['currentPage'] - 1 ?>">Previous</a>
            <?php endif ?>
            <span class="muted">Page <?= $pagination['currentPage'] ?> of <?= $pagination['lastPage'] ?> (<?= $pagination['total'] ?> students)</span>
            <?php if ($pagination['currentPage'] < $pagination['lastPage']): ?>
                <a class="button" href="<?= esc($pagination['baseUrl']) ?>?page=<?= $pagination['currentPage'] + 1 ?>">Next</a>
            <?php endif ?>
        </nav>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
