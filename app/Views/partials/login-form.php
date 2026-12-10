<section class="login-layout">
    <aside class="login-brand" aria-label="School identity">
        <img class="login-logo" src="<?= base_url('images/CleanLsdiLogo.png') ?>" alt="Lyceum of St. Dominic">
        <div>
            <div class="eyebrow">Lyceum of St. Dominic inc.</div>
            <p>Attendance Monitoring System</p>
        </div>
    </aside>
    <section class="login-panel">
        <a class="back-link" href="<?= site_url('/') ?>">← All account types</a>
        <div class="eyebrow"><?= esc(ucfirst($role)) ?> Portal</div>
        <h1><?= $role === 'admin' ? 'Administrator sign in' : ucfirst($role) . ' sign in' ?></h1>
        <p class="muted">Use your <?= $role === 'admin' ? 'admin username' : 'account ID' ?> and password.</p>
        <?php $loginLocked = $loginLockRemaining > 0; ?>
        <div id="login-lock-countdown" class="notice notice-error" role="status" aria-live="polite" <?= $loginLocked ? '' : 'hidden' ?>>
            <?php if ($loginLocked): ?>
                Sign-in is temporarily locked after too many failed attempts. Please wait <?= (int) $loginLockRemaining ?> seconds.
            <?php endif ?>
        </div>
        <form method="post" action="<?= esc($action) ?>" class="form-stack" data-lock-seconds="<?= (int) $loginLockRemaining ?>">
            <?= csrf_field() ?>
            <label><?= $role === 'admin' ? 'Username' : 'Account ID' ?>
                <input name="identifier" type="<?= $role === 'admin' ? 'text' : 'number' ?>" required autofocus value="<?= esc(old('identifier')) ?>">
            </label>
            <label>Password
                <input name="password" type="password" required autocomplete="current-password">
            </label>
            <label class="remember-option">
                <input name="remember" type="checkbox" value="1" <?= old('remember') ? 'checked' : '' ?>>
                <span>Remember me</span>
            </label>
            <button class="button button-primary" type="submit" <?= $loginLocked ? 'disabled' : '' ?>>Sign in</button>
        </form>
    </section>
</section>
<?php if ($loginLocked): ?>
    <script>
        (() => {
            const form = document.querySelector('form[data-lock-seconds]');
            const countdown = document.getElementById('login-lock-countdown');
            const submitButton = form.querySelector('button[type="submit"]');
            const unlockAt = Date.now() + Number(form.dataset.lockSeconds) * 1000;

            const updateCountdown = () => {
                const seconds = Math.max(0, Math.ceil((unlockAt - Date.now()) / 1000));
                if (seconds <= 0) {
                    countdown.textContent = 'Lockout ended. You can sign in now.';
                    submitButton.disabled = false;
                    return;
                }

                countdown.hidden = false;
                countdown.textContent = `Sign-in is temporarily locked after too many failed attempts. Please wait ${seconds} second${seconds === 1 ? '' : 's'}.`;
                window.setTimeout(updateCountdown, 1000);
            };

            updateCountdown();
        })();
    </script>
<?php endif ?>
