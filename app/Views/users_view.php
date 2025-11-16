<?= $this->extend('layouts/admin') ?>

<?= $this->section('title') ?>
Users
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Page: Users -->
<section id="page-users" class="p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">User Management</h1>
    <!-- Toolbar -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <button id="addUserBtn" class="w-full sm:w-auto bg-blue-600 text-white px-5 py-2.5 rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-75 transition duration-200">
            Add New User
        </button>
    </div>
    <!-- User Table -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="user-table-body" class="bg-white divide-y divide-gray-200">
                    <!-- User rows will be injected by JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Notification Toast -->
<div id="notification" class="notification-hidden fixed top-5 right-5 w-auto max-w-sm p-4 rounded-lg shadow-xl z-50">
    <p id="notification-message" class="text-white">Success!</p>
</div>

<!-- Add/Edit User Modal -->
<div id="userModal" class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-60 p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col">
        <!-- Modal Header -->
        <div class="flex justify-between items-center p-5 border-b border-gray-200">
            <h2 id="userModalTitle" class="text-2xl font-semibold text-gray-800">Add New User</h2>
            <button id="closeUserModalBtn" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <!-- Modal Body with Form -->
        <div class="p-6 overflow-y-auto modal-content">
            <form id="userForm">
                <input type="hidden" id="userId">
                <div class="space-y-4">
                    <div>
                        <label for="userName" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" id="userName" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                    </div>
                    <div>
                        <label for="userEmail" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" id="userEmail" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="userRole" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <select id="userRole" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition bg-white" required>
                                <option value="User">User</option>
                                <option value="Editor">Editor</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                        <div>
                            <label for="userStatus" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select id="userStatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition bg-white">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- Modal Footer -->
        <div class="flex justify-end items-center gap-4 p-5 border-t border-gray-200 bg-gray-50 rounded-b-2xl">
            <button id="cancelUserBtn" class="bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg hover:bg-gray-300 transition focus:outline-none focus:ring-2 focus:ring-gray-400">
                Cancel
            </button>
            <button id="saveUserBtn" type="submit" form="userForm" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg shadow-md hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-blue-500">
                Save User
            </button>
        </div>
    </div>
</div>

<!-- View User Modal -->
<div id="viewUserModal" class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-60 p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col">
        <div class="flex justify-between items-center p-5 border-b border-gray-200">
            <h2 id="viewUserModalTitle" class="text-2xl font-semibold text-gray-800">User Details</h2>
            <button id="viewUserCloseBtn" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6 overflow-y-auto modal-content space-y-4">
            <div class="flex items-center space-x-4">
                <img id="viewUserImage" src="" alt="User Avatar" class="w-16 h-16 rounded-full object-cover border border-gray-200">
                <div>
                    <p id="viewUserName" class="text-xl font-semibold text-gray-900"></p>
                    <p id="viewUserEmail" class="text-gray-600"></p>
                </div>
            </div>
            <div class="border-t pt-4">
                <div><strong class="text-gray-600">Role:</strong> <p id="viewUserRole" class="text-lg text-gray-900"></p></div>
                <div><strong class="text-gray-600">Status:</strong> <span id="viewUserStatus" class="px-3 py-1 rounded-full text-sm font-medium"></span></div>
            </div>
        </div>
    </div>
</div>

<!-- Delete User Confirmation Modal -->
<div id="deleteUserModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
        <div class="p-6 text-center">
            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800 mb-2">Confirm Deletion</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to delete this user? This action cannot be undone.</p>
            <input type="hidden" id="deleteUserId">
            <div class="flex justify-center gap-4">
                <button id="cancelDeleteUserBtn" class="bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-300 transition">Cancel</button>
                <button id="confirmDeleteUserBtn" class="bg-red-600 text-white px-6 py-2.5 rounded-lg shadow-md hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_scripts') ?>
<script type="module" src="<?= base_url('js/main.js') ?>"></script>
<?= $this->endSection() ?>
