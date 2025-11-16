
<?php
// Sample product data
$products = [
    [
        'name' => 'Classic T-Shirt',
        'price' => 15.99,
        'category' => 'Apparel',
        'status' => 'Active',
        'image' => 'https://placehold.co/100x100/e2e8f0/64748b?text=Shirt',
    ],
    [
        'name' => 'Denim Jeans',
        'price' => 45.00,
        'category' => 'Apparel',
        'status' => 'Active',
        'image' => 'https://placehold.co/100x100/e2e8f0/64748b?text=Jeans',
    ],
    [
        'name' => 'Running Shoes',
        'price' => 79.99,
        'category' => 'Footwear',
        'status' => 'Inactive',
        'image' => 'https://placehold.co/100x100/e2e8f0/64748b?text=Shoes',
    ],
    [
        'name' => 'Leather Wallet',
        'price' => 25.50,
        'category' => 'Accessories',
        'status' => 'Active',
        'image' => 'https://placehold.co/100x100/e2e8f0/64748b?text=Wallet',
    ],
];
?>

<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>
Products
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Page: Products -->
<section id="page-products" class="p-4 sm:p-6 lg:p-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Product Management</h1>
        <!-- Toolbar -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <button id="addProductBtn" class="w-full sm:w-auto bg-blue-600 text-white px-5 py-2.5 rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75 transition duration-200">
                Add New Product
            </button>
            <button id="testNotifyBtn" class="w-full sm:w-auto bg-green-500 text-white px-5 py-2.5 rounded-lg shadow-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-400 transition duration-200">
                Test Notification
            </button>
        </div>
        <!-- Product Table -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="product-table-body" class="bg-white divide-y divide-gray-200">
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full" src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900"><?= $product['name'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">$<?= number_format($product['price'], 2) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900"><?= $product['category'] ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $product['status'] === 'Active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                        <?= $product['status'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="#" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <a href="#" class="text-red-600 hover:text-red-900 ml-4">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modals and other elements from the original file can remain here, but the JavaScript that powers them is removed for this static example -->

<?= $this->endSection() ?>

<?= $this->section('page_scripts') ?>
<!-- The main.js script is removed because we are no longer dynamically loading data. -->
<?= $this->endSection() ?>
