<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<section class="login-layout account-layout">
    <aside class="login-brand" aria-label="School identity">
        <img class="login-logo" src="<?= base_url('images/CleanLsdiLogo.png') ?>" alt="Lyceum of St. Dominic">
        <div>
            <div class="eyebrow">Lyceum of St. Dominic inc.</div>
            <p>Attendance Monitoring System</p>
        </div>
    </aside>
    <section class="login-panel account-panel">
        <div class="eyebrow">Account access</div>
        <h1>Welcome to CampusPulse</h1>
        <p class="muted">Choose your account type to continue.</p>
        <div class="role-grid">
            <a class="role-card" href="<?= site_url('student') ?>">
                <span class="role-icon"><img src="<?= base_url('svg/study-group-icon.svg') ?>" alt=""></span>
                <span><strong>Student</strong><small>View your attendance record</small></span>
                <span class="arrow" aria-hidden="true">→</span>
            </a>
            <a class="role-card" href="<?= site_url('instructor') ?>">
                <span class="role-icon"><img src="<?= base_url('svg/training-online-icon.svg') ?>" alt=""></span>
                <span><strong>Instructor</strong><small>Manage class and attendance</small></span>
                <span class="arrow" aria-hidden="true">→</span>
            </a>
        </div>
    </section>
</section>
<?= $this->endSection() ?>
