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
            <p class="text-3xl font-bold text-gray-900" id="dashboard-product-count">125</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-600">Active Products</h3>
            <p class="text-3xl font-bold text-green-600" id="dashboard-active-count">110</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-600">Total Users</h3>
            <p class="text-3xl font-bold text-gray-900" id="dashboard-user-count">15</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold text-gray-600">Sales</h3>
            <p class="text-3xl font-bold text-gray-900" id="dashboard-sales-total">$1,250.00</p>
        </div>
    </div>
</section>

<!-- Notification Toast -->
<div id="notification" class="notification-hidden fixed top-5 right-5 w-auto max-w-sm p-4 rounded-lg shadow-xl z-50">
    <p id="notification-message" class="text-white">Success!</p>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_scripts') ?>
<script type="module" src="<?= base_url('js/main.js') ?>"></script>
<?= $this->endSection() ?>
