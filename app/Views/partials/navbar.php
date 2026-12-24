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
    <div class="app-navigation">
    <header class="topbar">
        <a class="brand" href="<?= site_url('/') ?>"><img class="brand-logo" src="<?= base_url('images/CleanLsdiLogo.png') ?>" alt="Lyceum of St. Dominic"><span>Lyceum of St. Dominic<small>Attendance Monitoring System</small></span></a>
        <button class="nav-toggle" type="button" aria-controls="main-navigation" aria-expanded="false" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
        <div class="topbar-user">
            <?php if ($role === 'student'): ?>
                <a class="profile-link" href="<?= site_url('student/profile') ?>"><?= esc(session()->get('display_name')) ?></a>
            <?php elseif ($role === 'instructor'): ?>
                <a class="profile-link" href="<?= site_url('instructor/profile') ?>"><?= esc(session()->get('display_name')) ?></a>
            <?php else: ?>
                <span><?= esc(session()->get('display_name')) ?></span>
            <?php endif ?>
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
            <a href="<?= site_url('myadmin/deleted-records') ?>">Deleted Records</a>
            <a href="<?= site_url('myadmin/change-authentication') ?>">Change Authentication</a>
            <a href="<?= site_url('myadmin/audit-log') ?>">Audit Log</a>
        <?php elseif ($role === 'instructor'): ?>
            <a href="<?= site_url('instructor/attendance') ?>">Students Attendance</a>
            <a href="<?= site_url('instructor/students') ?>">Students</a>
            <a href="<?= site_url('instructor/schedules') ?>">Set Attendance</a>
            <a href="<?= site_url('instructor/change-authentication') ?>">Change Authentication</a>
        <?php elseif ($role === 'student'): ?>
            <a href="<?= site_url('student/attendance') ?>">Show Attendance</a>
            <a href="<?= site_url('student/change-authentication') ?>">Change Authentication</a>
        <?php endif ?>
        <a class="nav-signout" href="<?= site_url('logout') ?>">Sign out</a>
    </nav>
    </div>
<?php endif ?>