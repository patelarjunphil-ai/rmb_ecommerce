/**
 * Represents the main application class.
 * This class is responsible for initializing the application, managing data,
 * and handling page-specific logic.
 */
export class App {
    /**
     * Initializes the application.
     */
    constructor() {
        // Data for the application
        this.products = [
            { id: 1, name: 'Classic T-Shirt', price: 19.99, category: 'Apparel', description: 'A comfortable 100% cotton t-shirt.', imageUrl: 'https://placehold.co/400x400/e2e8f0/333?text=Shirt', status: 'Active', settings: ['Featured'], imgWidth: 800, imgHeight: 800 },
            { id: 2, name: 'Leather Wallet', price: 39.95, category: 'Accessories', description: 'Genuine leather wallet.', imageUrl: 'https://placehold.co/400x400/d1d5db/333?text=Wallet', status: 'Active', settings: ['On Sale'], imgWidth: 600, imgHeight: 400 },
            { id: 3, name: 'Wireless Headphones', price: 149.50, category: 'Electronics', description: 'Over-ear noise-cancelling headphones.', imageUrl: 'https://placehold.co/400x400/9ca3af/333?text=Headphones', status: 'Inactive', settings: [], imgWidth: 1000, imgHeight: 1000 },
            { id: 4, name: 'Ceramic Coffee Mug', price: 12.00, category: 'Home Goods', description: 'A stylish 12oz ceramic mug.', imageUrl: 'https://placehold.co/400x400/f3f4f6/333?text=Mug', status: 'Active', settings: [], imgWidth: 600, imgHeight: 600 }
        ];
        this.categories = ['Apparel', 'Accessories', 'Electronics', 'Home Goods', 'Footwear'];
        this.users = [
            { id: 1, name: 'Admin User', email: 'admin@mycompany.com', role: 'Admin', status: 'Active', avatar: 'https://placehold.co/100x100/e2e8f0/64748b?text=User' },
            { id: 2, name: 'Jane Doe', email: 'jane.doe@example.com', role: 'Editor', status: 'Active', avatar: 'https://placehold.co/100x100/fecaca/b91c1c?text=JD' },
            { id: 3, name: 'John Smith', email: 'john.smith@example.com', role: 'User', status: 'Inactive', avatar: 'https://placehold.co/100x100/dbeafe/1d4ed8?text=JS' }
        ];
        this.stocks = [
            { id: 1, productId: 1, originalQty: 200, postDate: '2023-01-15', sales: [{ date: '2023-02-01', qty: 10 }, { date: '2023-02-05', qty: 5 }] },
            { id: 2, productId: 2, originalQty: 150, postDate: '2023-01-15', sales: [{ date: '2023-02-03', qty: 20 }, { date: '2023-02-10', qty: 12 }] },
            { id: 3, productId: 3, originalQty: 100, postDate: '2023-01-20', sales: [{ date: '2023-02-01', qty: 8 }] },
            { id: 4, productId: 4, originalQty: 300, postDate: '2023-01-20', sales: [{ date: '2023-02-02', qty: 15 }, { date: '2023-02-08', qty: 25 }] }
        ];
        this.allTimeSales = [];
        this.settings = {
            companyName: 'MyCompany Inc.',
            adminName: 'Admin User',
            email: 'contact@mycompany.com',
            contact: '+1 234 567 890',
            fbPage: 'https://facebook.com/mycompany'
        };
        this.profile = {
            id: 1,
            fullName: 'Admin User',
            email: 'admin@mycompany.com',
            avatar: 'https://placehold.co/100x100/e2e8f0/64748b?text=User'
        };

        this.notificationTimer = null;

        this.initSidebar();
        this.initPage();
    }

    /**
     * Initializes the sidebar and navigation functionality.
     */
    initSidebar() {
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const sidebarToggleBtn = document.getElementById('sidebar-toggle-btn');
        const logoutBtn = document.getElementById('logoutBtn');

        const toggleSidebar = () => {
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
        };

        if(sidebarToggleBtn) sidebarToggleBtn.addEventListener('click', toggleSidebar);
        if(sidebarOverlay) sidebarOverlay.addEventListener('click', toggleSidebar);

        if(logoutBtn) {
            logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.showNotification('You have been logged out.', 'success');
                if (window.innerWidth < 1024) {
                    toggleSidebar();
                }
            });
        }
    }

    /**
     * Determines the current page and initializes its specific logic.
     */
    initPage() {
        const pageId = document.body.dataset.page;
        if (pageId) {
            // Dynamically call the method to initialize the page
            const initMethodName = `init${pageId.charAt(0).toUpperCase() + pageId.slice(1)}Page`;
            if (typeof this[initMethodName] === 'function') {
                this[initMethodName]();
            }
        }
    }

    /**
     * Displays a notification toast.
     * @param {string} message - The message to display.
     * @param {string} [type='success'] - The type of notification ('success' or 'error').
     */
    showNotification(message, type = 'success') {
        const notification = document.getElementById('notification');
        const notificationMessage = document.getElementById('notification-message');
        if (!notification || !notificationMessage) return;

        clearTimeout(this.notificationTimer);
        notificationMessage.textContent = message;
        notification.classList.toggle('bg-green-500', type === 'success');
        notification.classList.toggle('bg-red-500', type !== 'success');
        notification.classList.remove('notification-hidden');
        notification.classList.add('notification-visible');
        this.notificationTimer = setTimeout(() => {
            notification.classList.add('notification-hidden');
            notification.classList.remove('notification-visible');
        }, 3000);
    }

    /**
     * Formats a number as currency.
     * @param {number} amount - The amount to format.
     * @returns {string} The formatted currency string.
     */
    formatCurrency(amount) {
        return `$${amount.toFixed(2)}`;
    }
}