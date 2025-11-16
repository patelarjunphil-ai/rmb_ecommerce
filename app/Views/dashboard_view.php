<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Page: Dashboard -->
<section id="page-dashboard" class="p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-600">Total Products</h3>
            <p class="text-3xl font-bold text-gray-900"><?= $totalProducts ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-600">Active Products</h3>
            <p class="text-3xl font-bold text-green-600"><?= $activeProducts ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-600">Total Users</h3>
            <p class="text-3xl font-bold text-gray-900"><?= $totalUsers ?? 'N/A' ?></p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-600">Sales</h3>
            <p class="text-3xl font-bold text-gray-900">$<?= number_format($totalSales, 2) ?></p>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
