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
<section class="panel table-panel">
    <div class="section-title">
        <div>
            <h2><?= esc($dayLabel) ?> | <?= esc($schedule['program_acronym']) ?> | <?= esc($schedule['course_acronym']) ?> | <?= esc($timeLabel) ?></h2>
            <p class="muted">Select a date to view the students who attended this schedule.</p>
        </div>
        <a class="button" href="<?= site_url('instructor/attendance') ?>">Back to attendance windows</a>
    </div>
    <div class="table-wrap"><table><thead><tr><th>Attendance date</th><th>Students attended</th></tr></thead><tbody>
        <?php foreach ($dates as $date): ?>
            <tr>
                <td><a href="<?= site_url('instructor/attendance/windows/' . $schedule['schedule_id'] . '/' . $date['attendance_date']) ?>"><?= esc(date('F j, Y', strtotime($date['attendance_date']))) ?></a></td>
                <td><?= esc((string) $date['student_count']) ?></td>
            </tr>
        <?php endforeach ?>
        <?php if ($dates === []): ?><tr><td colspan="2" class="empty">No student attendance has been recorded for this schedule.</td></tr><?php endif ?>
    </tbody></table></div>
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
