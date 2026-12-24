<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/page-heading') ?>

<section class="panel deleted-record-options">
    <div class="section-title"><div><h2>Choose deleted record type</h2><p class="muted">Only records marked for deletion appear here.</p></div></div>
    <div class="deleted-record-grid">
        <?php foreach ($resources as $resource => $config): ?>
            <a class="deleted-record-option <?= $selectedResource === $resource ? 'is-selected' : '' ?>" href="<?= site_url('myadmin/deleted-records/' . $resource) ?>">
                <strong><?= esc($config['label']) ?></strong>
                <span class="count-badge"><?= esc((string) $counts[$resource]) ?></span>
            </a>
        <?php endforeach ?>
    </div>
</section>

<?php if ($selectedResource !== null): ?>
    <?php $config = $resources[$selectedResource]; ?>
    <section class="panel table-panel">
        <div class="section-title">
            <div><h2>Deleted <?= esc($config['label']) ?></h2><p class="muted"><?= esc((string) $counts[$selectedResource]) ?> record(s) available to restore.</p></div>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><?php foreach ($config['headings'] as $heading): ?><th><?= esc($heading) ?></th><?php endforeach ?><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($config['columns'] as $column): ?><td><?= esc((string) ($row[$column] ?? '')) ?></td><?php endforeach ?>
                        <td class="actions">
                            <form method="post" action="<?= site_url('myadmin/' . $selectedResource . '/restore/' . $row[$config['primary']]) ?>" onsubmit="return confirm('Restore this record?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="return_to" value="deleted-records/<?= esc($selectedResource) ?>">
                                <button class="text-button" type="submit">Restore</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($rows === []): ?><tr><td colspan="<?= count($config['headings']) + 1 ?>" class="empty">No deleted records.</td></tr><?php endif ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif ?>
<?= $this->endSection() ?>
