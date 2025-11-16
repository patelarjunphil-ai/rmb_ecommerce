<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>
Point of Sale
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- START: POS Content -->
<section class="p-2 sm:p-4 min-h-full">

    <!-- Header -->
    <header class="mb-4 flex flex-col sm:flex-row justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Point of Sale</h1>
        <p id="current-time" class="font-semibold text-gray-700 text-lg">Loading time...</p>
    </header>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col lg:flex-row gap-4">

        <!-- Left Column: Transaction & Search -->
        <section class="lg:w-3/5 flex flex-col bg-white rounded-lg shadow-lg">

            <!-- Search & Customer -->
            <div class="p-4 border-b border-gray-200">
                <div class="mb-4 relative">
                    <label for="product-search" class="block text-sm font-medium text-gray-700 mb-1">Search Products</label>
                    <input type="text" id="product-search" placeholder="Start typing product name or ID..." class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <div id="search-suggestions" class="absolute z-50 w-full bg-white border border-gray-300 rounded-lg mt-1 shadow-lg max-h-60 overflow-y-auto hidden">
                        <!-- Suggestions will be injected here -->
                    </div>
                </div>
                <div>
                    <label for="customer-name" class="block text-sm font-medium text-gray-700 mb-1">Customer Name</label>
                    <input type="text" id="customer-name" placeholder="Optional" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Current Order -->
            <div class="flex-1 flex flex-col overflow-hidden">
                <h2 class="text-lg font-semibold text-gray-800 p-4 border-b border-gray-200">Current Order</h2>
                <div class="flex-1 overflow-y-auto p-4" id="transaction-items-container">
                    <!-- Desktop Table -->
                    <table class="min-w-full hidden sm:table">
                        <thead class="bg-gray-50">
                            <tr class="transaction-table-row">
                                <th scope="col" class="py-3.5 px-4 text-left text-sm font-semibold text-gray-900">Product</th>
                                <th scope="col" class="py-3.5 px-4 text-left text-sm font-semibold text-gray-900">Price</th>
                                <th scope="col" class="py-3.5 px-4 text-left text-sm font-semibold text-gray-900">Qty</th>
                                <th scope="col" class="py-3.5 px-4 text-left text-sm font-semibold text-gray-900">Subtotal</th>
                                <th scope="col" class="py-3.5 px-4 text-right text-sm font-semibold text-gray-900">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="transaction-items-body" class="bg-white">
                            <tr id="cart-empty-msg">
                                <td colspan="5" class="text-center text-gray-500 py-10">Scan or search for products to add them to the order.</td>
                            </tr>
                        </tbody>
                    </table>
                     <!-- Mobile Cards will be injected into transaction-items-container -->
                </div>

                <!-- Order Total & Finalize -->
                <div class="p-4 bg-gray-50 border-t border-gray-200">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-lg font-medium text-gray-700">Total</span>
                        <span id="grand-total" class="text-2xl font-bold text-gray-900">$0.00</span>
                    </div>
                    <button id="finalize-btn" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300 disabled:bg-gray-400" disabled>
                        Finalize Transaction
                    </button>
                </div>
            </div>
        </section>

        <!-- Right Column: Today's Sales & Close -->
        <section class="lg:w-2/5 flex flex-col bg-white rounded-lg shadow-lg overflow-hidden">
            <h2 class="text-lg font-semibold text-gray-800 p-4 border-b border-gray-200">Today's Completed Sales</h2>

            <div id="todays-transactions-list" class="flex-1 overflow-y-auto p-4">
                <div id="sales-empty-msg" class="text-center text-gray-500 py-10">
                    No transactions recorded today.
                </div>
                <!-- Completed sales will be injected here -->
            </div>

            <div class="p-4 bg-gray-50 border-t border-gray-200">
                <div class="mb-4">
                    <label for="cashier-name" class="block text-sm font-medium text-gray-700 mb-1">Cashier Name</label>
                    <input type="text" id="cashier-name" placeholder="Enter your name to close" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <button id="close-day-btn" class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition duration-300">
                    Close Day
                </button>
            </div>
        </section>

    </div>
</section>
<!-- END: POS Content -->

<!-- Generic Modal -->
<div id="modal" class="fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center z-50 p-4 transition-opacity duration-300 opacity-0 pointer-events-none">
    <div id="modal-content" class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md transform scale-95 transition-transform duration-300">
        <h3 id="modal-title" class="text-lg font-semibold text-gray-900 mb-4">Modal Title</h3>
        <p id="modal-message" class="text-sm text-gray-600 mb-6">Modal message goes here.</p>
        <div class="flex justify-end gap-3">
            <button id="modal-cancel" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Cancel</button>
            <button id="modal-confirm" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Confirm</button>
            <button id="modal-close" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 hidden">Close</button>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div id="loading-modal" class="fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center z-[60] p-4 transition-opacity duration-300 opacity-0 pointer-events-none">
    <div class="bg-white rounded-lg p-6 w-full max-w-xs text-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
        <p id="loading-message" class="text-gray-700 mt-4">Processing...</p>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('page_scripts') ?>
<!-- This section injects the page-specific JavaScript into the layout -->
<script>
    // All the POS JavaScript must be wrapped in a function
    // to avoid polluting the global scope, since other pages
    // will be loaded in this same layout.
    function initPosPage() {
        console.log("Initializing POS Page Scripts...");

        // --- CodeIgniter AJAX URLs ---
        // This is the production-ready version.
        // It uses PHP to get your app's base URL.
        const BASE_URL     = '<?= rtrim(base_url(), '/') ?>';
        const SEARCH_URL   = `${BASE_URL}/pos/search`;
        const FINALIZE_URL = `${BASE_URL}/pos/finalize`;
        const TODAY_URL    = `${BASE_URL}/pos/today`;
        const CLOSE_DAY_URL = `${BASE_URL}/pos/closeday`;

        // --- State Management ---
        let currentTransactionItems = [];
        let confirmCallback = null;

        // --- DOM Selectors ---
        const productSearchInput = document.getElementById('product-search');
        const searchSuggestions = document.getElementById('search-suggestions');
        const customerNameInput = document.getElementById('customer-name');

        const cartTableBody = document.getElementById('transaction-items-body');
        const cartItemsContainer = document.getElementById('transaction-items-container');
        const cartEmptyMsg = document.getElementById('cart-empty-msg');
        const grandTotalEl = document.getElementById('grand-total');
        const finalizeBtn = document.getElementById('finalize-btn');

        const salesList = document.getElementById('todays-transactions-list');
        const salesEmptyMsg = document.getElementById('sales-empty-msg');
        const cashierNameInput = document.getElementById('cashier-name');
        const closeDayBtn = document.getElementById('close-day-btn');

        const modal = document.getElementById('modal');
        const modalContent = document.getElementById('modal-content');
        const modalTitle = document.getElementById('modal-title');
        const modalMessage = document.getElementById('modal-message');
        const modalConfirm = document.getElementById('modal-confirm');
        const modalCancel = document.getElementById('modal-cancel');
        const modalClose = document.getElementById('modal-close');

        const loadingModal = document.getElementById('loading-modal');
        const loadingMessage = document.getElementById('loading-message');

        // --- Helper Functions ---
        const formatCurrency = (amount) => {
            const numAmount = Number(amount);
            if (isNaN(numAmount)) {
                console.warn('formatCurrency received invalid number:', amount);
                return '$0.00';
            }
            return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(numAmount);
        };

        const updateTime = () => {
            const timeEl = document.getElementById('current-time');
            if (timeEl) {
                timeEl.textContent = new Date().toLocaleTimeString([], {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });
            }
        };

        const showModal = (title, message, onConfirm = null, mode = 'confirm') => {
            if (!modal || !modalContent || !modalTitle || !modalMessage || !modalConfirm || !modalCancel || !modalClose) {
                console.error('Modal elements not found');
                return;
            }
            modalTitle.textContent = title;
            modalMessage.innerHTML = message;
            confirmCallback = onConfirm;

            modalConfirm.style.display = (mode === 'confirm') ? 'inline-block' : 'none';
            modalCancel.style.display = (mode === 'confirm') ? 'inline-block' : 'none';
            modalClose.style.display = (mode === 'close') ? 'inline-block' : 'none';

            if (mode === 'close') {
                modalClose.textContent = 'Done';
            }

            modal.classList.remove('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-95');
        };

        const hideModal = () => {
            confirmCallback = null;
            if (modal && modalContent) {
                modal.classList.add('opacity-0', 'pointer-events-none');
                modalContent.classList.add('scale-95');
            }
        };

        const showLoadingModal = (message) => {
            if (!loadingModal || !loadingMessage) return;
            loadingMessage.textContent = message;
            loadingModal.classList.remove('opacity-0', 'pointer-events-none');
        };

        const hideLoadingModal = () => {
            if (!loadingModal) return;
            loadingModal.classList.add('opacity-0', 'pointer-events-none');
        };

        // --- Search Functions ---
        const renderSuggestions = (products) => {
            if (!searchSuggestions) return;
            if (products.length === 0) {
                searchSuggestions.innerHTML = '<div class="p-3 text-sm text-gray-500">No products found.</div>';
            } else {
                searchSuggestions.innerHTML = products.map(p => `
                    <div class="flex items-center gap-3 p-3 cursor-pointer hover:bg-gray-100 suggestion-item"
                         data-product-id="${p.id}"
                         data-product-name="${p.name}"
                         data-product-price="${p.price}"
                         data-product-image="${p.image_url}">
                        <img src="${p.image_url || 'https://placehold.co/40x40/e0e0e0/777?text='}"
                             alt="${p.name}"
                             class="w-10 h-10 rounded-md object-cover"
                             onerror="this.src='https://placehold.co/40x40/e0e0e0/777?text='">
                        <div>
                            <div class="font-medium text-gray-800">${p.name}</div>
                            <div class="text-sm text-gray-600">${formatCurrency(p.price)}</div>
                        </div>
                    </div>
                `).join('');
            }
            searchSuggestions.classList.remove('hidden');
        };

        const addItemToTransaction = (product) => {
            const existingItem = currentTransactionItems.find(item => item.id === product.id);

            if (existingItem) {
                existingItem.quantity++;
            } else {
                currentTransactionItems.push({
                    ...product,
                    quantity: 1
                });
            }
            renderCurrentTransaction();
        };

        // --- Current Transaction Functions ---
        const renderCurrentTransaction = () => {
            if (!cartTableBody || !cartItemsContainer) return;
            cartTableBody.innerHTML = '';

            const existingCards = cartItemsContainer.querySelectorAll('.transaction-card');
            existingCards.forEach(card => card.remove());

            let grandTotal = 0;

            if (currentTransactionItems.length === 0) {
                if (cartEmptyMsg) cartEmptyMsg.classList.remove('hidden');
            } else {
                if (cartEmptyMsg) cartEmptyMsg.classList.add('hidden');

                currentTransactionItems.forEach(item => {
                    const subtotal = item.price * item.quantity;
                    grandTotal += subtotal;

                    const actionsHtml = `
                        <button class="text-red-500 hover:text-red-700 font-medium remove-item" data-product-id="${item.id}">Remove</button>
                    `;

                    const quantityHtml = `
                        <div class="flex items-center gap-2">
                            <button class="quantity-change text-lg" data-product-id="${item.id}" data-change="-1">−</button>
                            <input type="number" value="${item.quantity}" class="w-12 text-center border rounded quantity-input" data-product-id="${item.id}" min="1">
                            <button class="quantity-change text-lg" data-product-id="${item.id}" data-change="1">+</button>
                        </div>
                    `;

                    const tr = document.createElement('tr');
                    tr.className = 'transaction-table-row';
                    tr.innerHTML = `
                        <td class="whitespace-nowrap py-4 px-4 text-sm font-medium text-gray-900">${item.name}</td>
                        <td class="whitespace-nowrap py-4 px-4 text-sm text-gray-500">${formatCurrency(item.price)}</td>
                        <td class="whitespace-nowrap py-4 px-4 text-sm text-gray-500">${quantityHtml}</td>
                        <td class="whitespace-nowrap py-4 px-4 text-sm text-gray-500">${formatCurrency(subtotal)}</td>
                        <td class="whitespace-nowrap py-4 px-4 text-sm text-right">${actionsHtml}</td>
                    `;
                    cartTableBody.appendChild(tr);

                    const card = document.createElement('div');
                    card.className = 'transaction-card';
                    card.innerHTML = `
                        <div class="flex justify-between items-start mb-3">
                            <span class="font-medium text-gray-900">${item.name}</span>
                            <span class="font-semibold text-gray-900">${formatCurrency(subtotal)}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">${formatCurrency(item.price)}</span>
                            ${quantityHtml}
                        </div>
                        <div class="mt-3 text-right">
                            ${actionsHtml}
                        </div>
                    `;
                    cartItemsContainer.appendChild(card);
                });
            }

            if (grandTotalEl) grandTotalEl.textContent = formatCurrency(grandTotal);
            if (finalizeBtn) finalizeBtn.disabled = currentTransactionItems.length === 0;
        };

        const updateQuantity = (productId, change) => {
            const item = currentTransactionItems.find(item => item.id === productId);
            if (!item) return;
            item.quantity += change;
            if (item.quantity <= 0) {
                removeItem(productId);
            } else {
                renderCurrentTransaction();
            }
        };

        const setQuantity = (productId, quantity) => {
            const item = currentTransactionItems.find(item => item.id === productId);
            if (!item) return;
            if (quantity <= 0) {
                removeItem(productId);
            } else {
                item.quantity = quantity;
                renderCurrentTransaction();
            }
        };

        const removeItem = (productId) => {
            currentTransactionItems = currentTransactionItems.filter(item => item.id !== productId);
            renderCurrentTransaction();
        };

        // --- Finalize & History Functions ---
        const finalizeTransaction = async () => {
            showLoadingModal('Finalizing sale...');
            const transactionData = {
                customerName: customerNameInput ? customerNameInput.value : 'N/A',
                items: currentTransactionItems,
                total: currentTransactionItems.reduce((sum, item) => sum + item.price * item.quantity, 0)
            };

            try {
                const response = await fetch(FINALIZE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(transactionData)
                });

                if (!response.ok) {
                    const errorData = await response.json().catch(() => ({}));
                    throw new Error(errorData.message || `Server error: ${response.status}`);
                }

                const result = await response.json();

                if (result.success) {
                    currentTransactionItems = [];
                    if(customerNameInput) customerNameInput.value = '';
                    renderCurrentTransaction();

                    const refreshSucceeded = await renderTodaysTransactions();
                    hideLoadingModal();

                    if (refreshSucceeded) {
                        showModal('Success', 'Transaction finalized successfully.', null, 'Close');
                    } else {
                        showModal(
                            'Warning',
                            'Transaction was SAVED, but the "Today\'s Completed Sales" list could not be refreshed. Please check your console (F12) for errors.',
                            null,
                            'Close'
                        );
                    }
                } else {
                    throw new Error(result.message || 'Failed to finalize transaction.');
                }
            } catch (error) {
                hideLoadingModal();
                console.error('Finalize Error:', error);
                showModal('Error', `Transaction failed to save. ${error.message}`, null, 'Close');
            }
        };

        const renderTodaysTransactions = async () => {
            if (!salesList) return false;
            try {
                const response = await fetch(TODAY_URL, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) {
                    throw new Error(`Failed to fetch transactions: ${response.status}`);
                }
                const transactions = await response.json();
                salesList.innerHTML = '';

                if (transactions.length === 0) {
                    if (salesEmptyMsg) {
                        salesEmptyMsg.textContent = 'No transactions recorded today.';
                        salesEmptyMsg.classList.remove('hidden');
                    }
                    return true;
                }

                if (salesEmptyMsg) salesEmptyMsg.classList.add('hidden');

                transactions.slice().reverse().forEach(tx => {
                    const itemsHtml = tx.items.map(i => `
                        <span class="block text-sm text-gray-600 ml-4">${i.quantity}x ${i.product_name || '(Unknown Product)'}</span>
                    `).join('');

                    const transactionCard = document.createElement('div');
                    transactionCard.className = 'py-4 border-b border-gray-200 last:border-b-0';
                    transactionCard.innerHTML = `
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center">
                            <div class="mb-2 sm:mb-0">
                                <span class="font-medium text-gray-800">${tx.customer_name || 'N/A'}</span>
                                <span class="text-sm text-gray-500 ml-2">${new Date(tx.created_at).toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' })}</span>
                            </div>
                            <span class="font-semibold text-lg text-gray-900">${formatCurrency(tx.total_amount)}</span>
                        </div>
                        <div class="mt-2">
                            ${itemsHtml}
                        </div>
                    `;
                    salesList.appendChild(transactionCard);
                });
                return true;
            } catch (error) {
                console.error('Failed to render transactions:', error);
                if (salesList) salesList.innerHTML = `<div class="text-center text-red-500 py-10">Error loading sales data. ${error.message}</div>`;
                if (salesEmptyMsg) salesEmptyMsg.classList.add('hidden');
                return false;
            }
        };

        const processCloseDay = async () => {
            const cashier = cashierNameInput ? cashierNameInput.value : '';
            if (!cashier) {
                showModal('Error', 'Please enter your cashier name to close the day.', null, 'Close');
                return;
            }

            showLoadingModal('Closing day, please wait...');

            try {
                const response = await fetch(CLOSE_DAY_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ cashier_name: cashier })
                });

                if (!response.ok) {
                    const errorData = await response.json().catch(() => ({}));
                    throw new Error(errorData.message || `Server error: ${response.status}`);
                }

                const result = await response.json();

                if (result.success) {
                    hideLoadingModal();
                    const summary = result.summary;
                    const summaryMsg = `
                        Successfully closed the day.
                        <br><br>
                        <strong>Total Sales:</strong> ${formatCurrency(summary.total_amount)}
                        <br>
                        <strong>Total Transactions:</strong> ${summary.total_transactions}
                        <br>
                        <strong>Products Reported:</strong> ${summary.products_reported}
                    `;

                    showModal(
                        'Day Closed Successfully',
                        summaryMsg,
                        () => {
                            if (salesList) salesList.innerHTML = '';
                            if(salesEmptyMsg) {
                                salesEmptyMsg.textContent = 'Day has been closed. No new transactions.';
                                salesEmptyMsg.classList.remove('hidden');
                            }
                            if(cashierNameInput) cashierNameInput.value = '';
                            hideModal();
                        },
                        'close'
                    );

                } else {
                    throw new Error(result.message || 'Failed to close day.');
                }

            } catch (error) {
                hideLoadingModal();
                console.error('Close Day Error:', error);
                showModal('Error', `Failed to close day. ${error.message}`, null, 'Close');
            }
        };

        // --- Event Listeners ---
        // We only add listeners if the elements actually exist on this page
        if (productSearchInput) {
            productSearchInput.addEventListener('keyup', async (e) => {
                const term = e.target.value;
                if (term.length < 2) {
                    if (searchSuggestions) searchSuggestions.classList.add('hidden');
                    return;
                }

                try {
                    const response = await fetch(`${SEARCH_URL}?term=${term}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!response.ok) throw new Error('Search request failed');
                    const products = await response.json();
                    renderSuggestions(products);
                } catch (error) {
                    console.error('Search fetch error:', error);
                    if (searchSuggestions) {
                        searchSuggestions.innerHTML = '<div class="p-3 text-sm text-red-500">Search failed.</div>';
                        searchSuggestions.classList.remove('hidden');
                    }
                }
            });

            document.addEventListener('click', (e) => {
                if (searchSuggestions && productSearchInput) {
                    if (!productSearchInput.contains(e.T) && !searchSuggestions.contains(e.T)) {
                        searchSuggestions.classList.add('hidden');
                    }
                }
            });
        }

        if (searchSuggestions) {
            searchSuggestions.addEventListener('click', (e) => {
                const item = e.target.closest('.suggestion-item');
                if (item) {
                    const product = {
                        id: item.dataset.productId,
                        name: item.dataset.productName,
                        price: parseFloat(item.dataset.productPrice),
                        image_url: item.dataset.productImage
                    };
                    addItemToTransaction(product);
                    if (productSearchInput) productSearchInput.value = '';
                    searchSuggestions.classList.add('hidden');
                }
            });
        }

        if (cartItemsContainer) {
            cartItemsContainer.addEventListener('click', (e) => {
                const target = e.target;

                if (target.classList.contains('quantity-change')) {
                    const productId = target.dataset.productId;
                    const change = parseInt(target.dataset.change, 10);
                    updateQuantity(productId, change);
                }

                if (target.classList.contains('remove-item')) {
                    const productId = target.dataset.productId;
                    showModal('Remove Item', 'Are you sure you want to remove this item?', () => {
                        removeItem(productId);
                    });
                }
            });

            cartItemsContainer.addEventListener('change', (e) => {
                const target = e.target;
                if (target.classList.contains('quantity-input')) {
                    const productId = target.dataset.productId;
                    let quantity = parseInt(target.value, 10);
                    if (isNaN(quantity) || quantity < 1) {
                       quantity = 1;
                    }
                    setQuantity(productId, quantity);
                }
            });
        }

        if (finalizeBtn) {
            finalizeBtn.addEventListener('click', () => {
                showModal('Finalize Transaction', 'Are you sure you want to finalize this transaction?', () => {
                    finalizeTransaction();
                });
            });
        }

        if (closeDayBtn) {
            closeDayBtn.addEventListener('click', () => {
                if (currentTransactionItems.length > 0) {
                    showModal('Active Order', 'Please finalize or clear the "Current Order" before closing the day.', null, 'Close');
                    return;
                }

                showModal('Close Day', 'Are you sure you want to close the day? This will process all reports and cannot be undone.', () => {
                    processCloseDay();
                });
            });
        }

        // --- Global Modal Listeners (from layout) ---
        if (modalCancel) modalCancel.addEventListener('click', hideModal);

        if (modalClose) {
            modalClose.addEventListener('click', () => {
                if (confirmCallback) {
                    confirmCallback();
                } else {
                    hideModal();
                }
            });
        }

        if (modalConfirm) {
            modalConfirm.addEventListener('click', () => {
                if (confirmCallback) {
                    confirmCallback();
                }
                hideModal();
            });
        }

        // --- Initial Load ---
        updateTime();
        setInterval(updateTime, 10000);
        renderCurrentTransaction();
        renderTodaysTransactions();
    }

    // This checks if the global function `initPosPage` exists
    // (which it does, since we're in this file) and runs it.
    // The layout `admin.php` will call this on page load.
    if (typeof initPosPage === 'function') {
        initPosPage();
    }
</script>
<?= $this->endSection() ?>