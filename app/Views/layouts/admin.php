<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title', 'Admin Dashboard') ?></title>

    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Use Inter font family -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Custom scrollbar */
        main::-webkit-scrollbar,
        #sidebar nav::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        main::-webkit-scrollbar-thumb,
        #sidebar nav::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 4px;
        }
        main::-webkit-scrollbar-track,
        #sidebar nav::-webkit-scrollbar-track {
            background-color: #f1f5f9;
        }

        /* Sidebar transitions */
        #sidebar {
            transition: all 0.3s ease-in-out;
        }
        #sidebar-overlay {
            transition: opacity 0.3s ease-in-out;
        }

        /* Mobile "Card" view for the Current Order table */
        /* This is specific to the POS page, but we put it here
           so it's available when that page is loaded. */
        @media (max-width: 640px) {
            .transaction-table-row { display: none; }
            .transaction-card {
                display: block;
                border-bottom: 1px solid #e5e7eb;
                padding: 1rem 0.5rem;
            }
        }
        /* Desktop "Table" view */
        @media (min-width: 641px) {
            .transaction-card { display: none; }
            .transaction-table-row { display: table-row; }
        }
    </style>

    <!-- Preconnect for Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900">

    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar Overlay (for mobile) -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 bg-white w-64 shadow-xl z-40 transform -translate-x-full lg:translate-x-0 flex flex-col">
            <!-- Logo -->
            <div class="flex items-center justify-center h-16 bg-white border-b flex-shrink-0">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.25278C12 6.25278 15.5254 3 19.5 3C23.4746 3 24 6.25278 24 6.25278C24 6.25278 24 14.3731 12 21C0 14.3731 0 6.25278 0 6.25278C0 6.25278 0.525381 3 4.5 3C8.47462 3 12 6.25278 12 6.25278Z"></path></svg>
                <span class="ml-2 text-xl font-bold text-gray-800">MyCompany</span>
            </div>

            <!-- Navigation -->
            <nav class="py-4 flex-1 overflow-y-auto">
                <?php
                // Function to check if the link is active
                $is_active = function($page_name) use ($page_id) {
                    return ($page_id ?? 'dashboard') === $page_name;
                };

                // Helper to generate CSS classes
                $nav_class = function($page_name) use ($is_active) {
                    $base = 'nav-link flex items-center px-6 py-3 text-gray-700 hover:bg-gray-100';
                    if ($is_active($page_name)) {
                        return 'nav-link flex items-center px-6 py-3 text-blue-600 bg-gray-100 font-bold';
                    }
                    return $base;
                };
                ?>

                <a href="<?= base_url('dashboard') ?>" class="<?= $nav_class('dashboard') ?>">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="ml-3">Dashboard</span>
                </a>
                <a href="<?= base_url('products') ?>" class="<?= $nav_class('products') ?>">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span class="ml-3">Products</span>
                </a>
                <a href="<?= base_url('users') ?>" class="<?= $nav_class('users') ?>">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 016-6h6a6 6 0 016 6v1h-3M15 21a2 2 0 002-2v-1m-4-5a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2v-3z"></path></svg>
                    <span class="ml-3">Users</span>
                </a>
                <a href="<?= base_url('stocks') ?>" class="<?= $nav_class('stocks') ?>">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                    <span class="ml-3">Stocks</span>
                </a>

                <!-- Point of Sale Link -->
                <a href="<?= base_url('pos') ?>" class="<?= $nav_class('pos') ?>">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    <span class="ml-3">Point of Sale</span>
                </a>

                <!-- Divider -->
                <div class="px-6 py-2">
                    <hr class="border-gray-200">
                </div>

                <a href="<?= base_url('profile') ?>" class="<?= $nav_class('profile') ?>">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span class="ml-3">Profile</span>
                </a>
                <a href="<?= base_url('settings') ?>" class="<?= $nav_class('settings') ?>">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="ml-3">Settings</span>
                </a>
            </nav>

            <!-- Logout Button -->
            <div class="mt-auto p-4 border-t border-gray-200">
                <a href="#" id="logoutBtn" class="nav-link flex items-center px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span class="ml-3">Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden lg:ml-64">
            <!-- Header -->
            <header class="flex justify-between items-center h-16 bg-white border-b px-4">
                <!-- Mobile Menu Button -->
                <button id="sidebar-toggle-btn" class="text-gray-500 hover:text-gray-700 lg:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <div class="flex-1"></div>

                <!-- Profile Dropdown -->
                <div class="relative">
                    <button class="flex items-center space-x-2">
                        <img class="h-8 w-8 rounded-full object-cover" src="https://placehold.co/100x100/e2e8f0/64748b?text=User" alt="User avatar">
                        <span class="hidden md:inline text-gray-700">Admin User</span>
                    </button>
                </div>
            </header>

            <!-- Page Content -->
            <main id="main-content" class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">

                <!-- This is where CodeIgniter injects the page content -->
                <?= $this->renderSection('content') ?>

            </main>
        </div>
    </div>

    <!-- Global JavaScript for the layout -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const toggleBtn = document.getElementById('sidebar-toggle-btn');

            const toggleSidebar = () => {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            };

            if (toggleBtn) {
                toggleBtn.addEventListener('click', toggleSidebar);
            }
            if (overlay) {
                overlay.addEventListener('click', toggleSidebar);
            }
        });
    </script>

    <!-- This is where CodeIgniter injects page-specific JavaScript -->
    <?= $this->renderSection('page_scripts') ?>

</body>
</html>