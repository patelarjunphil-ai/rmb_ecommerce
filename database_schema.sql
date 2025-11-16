-- 1. Products Table
-- Holds the product catalog
CREATE TABLE `products` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL
);

-- 2. Transactions Table
-- Holds the header for each sale (one row per sale)
CREATE TABLE `transactions` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `customer_name` varchar(255) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `is_closed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
);

-- 3. Transaction Items Table
-- Holds the individual items for each sale (many rows per sale)
CREATE TABLE `transaction_items` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price_at_sale` decimal(10,2) NOT NULL,
  FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT
);

-- 4. Daily Sales Table
-- Stores one summary row for each day's sales.
CREATE TABLE `daily_sales` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `sale_date` DATE NOT NULL,
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `total_transactions` INT NOT NULL,
  `cashier_name` VARCHAR(100) NULL,
  `processed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Daily Product Summary Table
-- Stores a summary for each product sold per day.
CREATE TABLE `daily_product_summary` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `sale_date` DATE NOT NULL,
  `product_id` INT NOT NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `total_quantity_sold` INT NOT NULL
);
