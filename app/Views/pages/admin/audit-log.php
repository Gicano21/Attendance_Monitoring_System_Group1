<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/page-heading') ?>

<section class="panel audit-log-panel">
    <div class="section-title">
        <div><h2>Security and restore activity</h2><p class="muted">Review restore actions and authentication changes.</p></div>
        <div class="audit-actions">
            <a class="button button-secondary <?= $action === null ? 'is-active' : '' ?>" href="<?= site_url('myadmin/audit-log') ?>">All</a>
            <a class="button button-secondary <?= $action === 'restore' ? 'is-active' : '' ?>" href="<?= site_url('myadmin/audit-log?action=restore') ?>">Restores</a>
            <a class="button button-secondary <?= $action === 'authentication_change' ? 'is-active' : '' ?>" href="<?= site_url('myadmin/audit-log?action=authentication_change') ?>">Password changes</a>
            <a class="button button-secondary <?= $action === 'login_lockdown' ? 'is-active' : '' ?>" href="<?= site_url('myadmin/audit-log?action=login_lockdown') ?>">Login lockouts</a>
            <a class="button button-primary" href="<?= site_url('myadmin/audit-log/export' . ($action !== null ? '?action=' . urlencode($action) : '')) ?>">Export CSV</a>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Timestamp</th><th>Action</th><th>Record / account</th><th>Actor</th><th>Details</th><th>Security action</th></tr></thead>
            <tbody>
            <?php foreach ($records as $record): ?>
                <tr>
                    <td><?= esc($record['created_at']) ?></td>
                    <td><span class="status"><?= esc(str_replace('_', ' ', ucfirst($record['action']))) ?></span></td>
                    <td><?= esc($record['entity_type'] . ' #' . ($record['entity_id'] ?? '-')) ?></td>
                    <td><?= esc($record['actor_role'] ? ucfirst($record['actor_role']) . ' #' . ($record['actor_id'] ?? '-') : 'System') ?></td>
                    <td><?= esc($record['details'] ?: '-') ?></td>
                    <td>
                        <?php if ($record['action'] === 'authentication_change'): ?>
                            <?php if (!empty($record['restored_at'])): ?>
                                <span class="muted">Restored <?= esc($record['restored_at']) ?></span>
                            <?php elseif (!empty($record['previous_password_hash'])): ?>
                                <form method="post" action="<?= site_url('myadmin/audit-log/authentication/' . $record['audit_id'] . '/restore') ?>" onsubmit="return confirm('Restore the password from before this authentication change?')">
                                    <?= csrf_field() ?>
                                    <button class="text-button" type="submit">Restore password</button>
                                </form>
                            <?php else: ?>
                                <span class="muted">No rollback password</span>
                            <?php endif ?>
                        <?php else: ?>
                            -
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if ($records === []): ?><tr><td colspan="6" class="empty">No audit records yet.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
