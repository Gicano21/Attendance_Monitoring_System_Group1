<?php
$authSessionField = config('Auth')->sessionConfig['field'];
$authSession = session($authSessionField) ?? [];
$authUser = isset($authSession['id']) ? auth()->user() : null;
$role = null;
if ($authUser !== null) {
    foreach (['admin', 'instructor', 'student'] as $candidateRole) {
        if ($authUser->inGroup($candidateRole)) {
            $role = $candidateRole;
            break;
        }
    }
}
?>
<?php if ($role !== null): ?>
    <?php
    $deletedRecordCounts = [];
    if ($role === 'admin') {
        $deletedDb = db_connect();
        foreach (['instructors', 'students', 'programs', 'courses'] as $deletedResource) {
            $deletedTable = match ($deletedResource) {
                'instructors' => 'instructors',
                'students' => 'students',
                'programs' => 'programs',
                'courses' => 'courses',
            };
            $deletedRecordCounts[$deletedResource] = 0;
            if ($deletedDb->tableExists($deletedTable) && $deletedDb->fieldExists('deleted_at', $deletedTable)) {
                $deletedRecordCounts[$deletedResource] = $deletedDb->table($deletedTable)
                    ->where('deleted_at IS NOT NULL')
                    ->countAllResults();
            }
        }
    }
    $deletedRecordTotal = array_sum($deletedRecordCounts);
    ?>
    <div class="app-navigation">
    <header class="topbar">
        <a class="brand" href="<?= site_url('/') ?>"><img class="brand-logo" src="<?= base_url('images/CleanLsdiLogo.png') ?>" alt="Lyceum of St. Dominic"><span>Lyceum of St. Dominic<small>Attendance Monitoring System</small></span></a>
        <button class="nav-toggle" type="button" aria-controls="main-navigation" aria-expanded="false" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
        <div class="topbar-user">
            <span><?= esc(session()->get('display_name')) ?></span>
            <a class="signout" href="<?= site_url('logout') ?>">Sign out</a>
        </div>
    </header>
    <nav class="side-nav" id="main-navigation" aria-label="Main navigation">
        <?php if ($role === 'admin'): ?>
            <a href="<?= site_url('myadmin/attendance') ?>">Instructors Attendance</a>
            <a href="<?= site_url('myadmin/instructors') ?>">Instructors</a>
            <a href="<?= site_url('myadmin/students') ?>">Enrolled Students</a>
            <a href="<?= site_url('myadmin/programs') ?>">Programs</a>
            <a href="<?= site_url('myadmin/courses') ?>">Courses</a>
            <details class="deleted-records-nav">
                <summary>Deleted Records <span class="count-badge"><?= esc((string) $deletedRecordTotal) ?></span></summary>
                <div class="deleted-records-links">
                    <a href="<?= site_url('myadmin/deleted-records/instructors') ?>">Instructors <span class="count-badge"><?= esc((string) $deletedRecordCounts['instructors']) ?></span></a>
                    <a href="<?= site_url('myadmin/deleted-records/students') ?>">Students <span class="count-badge"><?= esc((string) $deletedRecordCounts['students']) ?></span></a>
                    <a href="<?= site_url('myadmin/deleted-records/programs') ?>">Programs <span class="count-badge"><?= esc((string) $deletedRecordCounts['programs']) ?></span></a>
                    <a href="<?= site_url('myadmin/deleted-records/courses') ?>">Courses <span class="count-badge"><?= esc((string) $deletedRecordCounts['courses']) ?></span></a>
                </div>
            </details>
            <a href="<?= site_url('myadmin/change-authentication') ?>">Change Authentication</a>
        <?php elseif ($role === 'instructor'): ?>
            <a href="<?= site_url('instructor/attendance') ?>">Students Attendance</a>
            <a href="<?= site_url('instructor/students') ?>">Students</a>
            <a href="<?= site_url('instructor/schedules') ?>">Set Attendance</a>
            <a href="<?= site_url('instructor/change-authentication') ?>">Change Authentication</a>
        <?php elseif ($role === 'student'): ?>
            <a href="<?= site_url('student/attendance') ?>">Show Attendance</a>
            <a href="<?= site_url('student/change-authentication') ?>">Change Authentication</a>
        <?php endif ?>
    </nav>
    </div>
<?php endif ?>