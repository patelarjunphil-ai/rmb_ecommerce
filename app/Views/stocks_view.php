
<?php
// Sample stock data
$stocks = [
    [
        'product_name' => 'Classic T-Shirt',
        'original_qty' => 100,
        'sold' => 25,
        'remaining' => 75,
        'image' => 'https://placehold.co/100x100/e2e8f0/64748b?text=Shirt',
    ],
    [
        'product_name' => 'Denim Jeans',
        'original_qty' => 50,
        'sold' => 10,
        'remaining' => 40,
        'image' => 'https://placehold.co/100x100/e2e8f0/64748b?text=Jeans',
    ],
    [
        'product_name' => 'Running Shoes',
        'original_qty' => 75,
        'sold' => 50,
        'remaining' => 25,
        'image' => 'https://placehold.co/100x100/e2e8f0/64748b?text=Shoes',
    ],
];
?>

<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>
Stocks
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Page: Stocks -->
<section id="page-stocks" class="p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Stock Control</h1>
    <!-- Stock Table -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Original Qty</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sold</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remaining</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="stock-table-body" class="bg-white divide-y divide-gray-200">
                    <?php foreach ($stocks as $stock): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-full" src="<?= $stock['image'] ?>" alt="<?= $stock['product_name'] ?>">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900"><?= $stock['product_name'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900"><?= $stock['original_qty'] ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900"><?= $stock['sold'] ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900"><?= $stock['remaining'] ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" class="text-indigo-600 hover:text-indigo-900">View Details</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modals and other elements from the original file can remain here -->

<?= $this->endSection() ?>

<?= $this->section('page_scripts') ?>
<!-- The main.js script is removed because we are no longer dynamically loading data. -->
<?= $this->endSection() ?>
