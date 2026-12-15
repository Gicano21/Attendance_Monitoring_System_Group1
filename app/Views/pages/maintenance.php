<?= $this->extend('layouts/layout') ?>

<?= $this->section('content') ?>
<section class="maintenance-panel" role="alert" aria-labelledby="maintenance-title">
    <span class="dialog-eyebrow">System status</span>
    <h1 id="maintenance-title">Temporary maintenance</h1>
    <p>The attendance system is currently unable to reach its database. Please try again shortly.</p>
    <div class="maintenance-actions">
        <a class="button button-primary" href="<?= site_url('/') ?>">Return to login</a>
        <a class="button button-secondary" href="<?= site_url('health/database') ?>" target="_blank" rel="noopener">Check database status</a>
    </div>
</section>
<?= $this->endSection() ?>
