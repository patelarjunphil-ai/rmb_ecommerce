<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>
Users
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">User Management</h1>
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <p>A table for managing admin and cashier accounts will go here.</p>
    </div>
</section>
<?= $this->endSection() ?>