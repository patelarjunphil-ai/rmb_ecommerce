<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <p>Welcome to the main dashboard. Analytics and summaries will go here.</p>
    </div>
</section>
<?= $this->endSection() ?>