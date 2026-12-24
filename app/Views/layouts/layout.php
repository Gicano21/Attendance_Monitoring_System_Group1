<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($this->renderSection('title') ?: ($title ?? 'Attendance Monitor')) ?> | Group 1</title>
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>?v=<?= filemtime(FCPATH . 'css/style.css') ?>">
</head>
<body>
    <?= $this->include('partials/navbar') ?>
    <?php $authSessionField = config('Auth')->sessionConfig['field']; ?>
    <?php $authSession = session($authSessionField) ?? []; ?>
    <main class="<?= isset($authSession['id']) ? 'app-main container-fluid' : 'public-main container-fluid' ?>">
        <?php if ($message = session()->getFlashdata('success')): ?>
            <div class="notice notice-success"><?= esc($message) ?></div>
        <?php endif ?>
        <?php if ($message = session()->getFlashdata('error')): ?>
            <div class="notice notice-error"><?= esc($message) ?></div>
        <?php endif ?>
        <?= $this->renderSection('content') ?>
    </main>
    <?= $this->include('partials/footer') ?>
    <script>
        const passwordEye = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        const passwordEyeOff = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3.2 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4.1-.8"></path></svg>';
        document.querySelectorAll('input[type="password"]').forEach((input) => {
            const field = document.createElement('span');
            field.className = 'password-field';
            input.parentNode.insertBefore(field, input);
            field.appendChild(input);

            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'password-toggle';
            toggle.setAttribute('aria-label', 'Show password');
            toggle.innerHTML = passwordEye;
            toggle.addEventListener('click', () => {
                const showPassword = input.type === 'password';
                input.type = showPassword ? 'text' : 'password';
                toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
                toggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
                toggle.innerHTML = showPassword ? passwordEyeOff : passwordEye;
            });
            field.appendChild(toggle);
        });

        const navToggle = document.querySelector('.nav-toggle');
        const sideNav = document.getElementById('main-navigation');
        if (navToggle && sideNav) {
            navToggle.addEventListener('click', () => {
                const isOpen = sideNav.classList.toggle('is-open');
                navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                navToggle.classList.toggle('is-open', isOpen);
            });

            sideNav.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    sideNav.classList.remove('is-open');
                    navToggle.classList.remove('is-open');
                    navToggle.setAttribute('aria-expanded', 'false');
                });
            });
        }

        document.querySelectorAll('[data-dialog-open]').forEach((button) => {
            button.addEventListener('click', () => {
                const dialog = document.getElementById(button.dataset.dialogOpen);
                if (dialog && typeof dialog.showModal === 'function') {
                    dialog.showModal();
                    dialog.querySelector('input:not([type="hidden"]), select, button')?.focus();
                }
            });
        });

        document.querySelectorAll('[data-dialog-close]').forEach((button) => {
            button.addEventListener('click', () => button.closest('dialog')?.close());
        });

        document.querySelectorAll('dialog.resource-dialog').forEach((dialog) => {
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        });
    </script>
</body>
</html>