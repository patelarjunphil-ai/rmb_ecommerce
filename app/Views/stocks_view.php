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
                    <!-- Stock rows will be injected by JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Notification Toast -->
<div id="notification" class="notification-hidden fixed top-5 right-5 w-auto max-w-sm p-4 rounded-lg shadow-xl z-50">
    <p id="notification-message" class="text-white">Success!</p>
</div>

<!-- Stock Details Modal -->
<div id="stockDetailsModal" class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-60 p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col">
        <div class="flex justify-between items-center p-5 border-b border-gray-200">
            <h2 id="stockModalTitle" class="text-2xl font-semibold text-gray-800">Stock Details</h2>
            <button id="closeStockModalBtn" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6 overflow-y-auto modal-content space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm font-medium text-gray-500">Original Quantity</p>
                    <p id="stockOriginalQty" class="text-2xl font-bold text-gray-900"></p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm font-medium text-gray-500">Date Posted</p>
                    <p id="stockPostDate" class="text-2xl font-bold text-gray-900"></p>
                </div>
                <div class="bg-blue-50 p-4 rounded-lg">
                    <p class="text-sm font-medium text-blue-600">Total Sold</p>
                    <p id="stockTotalSold" class="text-2xl font-bold text-blue-700"></p>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Sales History</h3>
                <div class="border rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity Sold</th>
                            </tr>
                        </thead>
                        <tbody id="stockSalesHistoryBody" class="bg-white divide-y divide-gray-200">
                            <!-- Sales history rows -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_scripts') ?>
<script type="module" src="<?= base_url('js/main.js') ?>"></script>
<?= $this->endSection() ?>
