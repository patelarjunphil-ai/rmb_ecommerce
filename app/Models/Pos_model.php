<?php

namespace App\Models;

use CodeIgniter\Model;

class Pos_model extends Model
{
    protected $db;

    public function __construct()
    {
        // Get the database connection
        $this->db = \Config\Database::connect();
    }

    /**
     * Search for products by name or ID
     */
    public function search_products($term)
    {
        $builder = $this->db->table('products');
        $builder->like('name', $term);
        $builder->orLike('id', $term);
        $builder->where('stock >', 0); // Only show items in stock
        $builder->limit(10); // Limit results
        $query = $builder->get();
        return $query->getResultArray();
    }

    /**
     * Save a single transaction to the database
     */
    public function save_transaction($data)
    {
        // Use a database transaction for safety
        $this->db->transStart();

        // 1. Insert into transactions table
        $transactionHeader = [
            'customer_name' => $data['customerName'] ?? 'N/A',
            'total_amount'  => $data['total'],
            'is_closed'     => 0, // Mark as NOT closed
            'created_at'    => gmdate('Y-m-d H:i:s') // Use UTC/GMT
        ];
        $this->db->table('transactions')->insert($transactionHeader);

        // Get the ID of the transaction we just inserted
        $transaction_id = $this->db->insertID();

        // 2. Prepare batch insert for transaction_items
        $itemsToInsert = [];
        $stockToUpdate = [];

        foreach ($data['items'] as $item) {
            $itemsToInsert[] = [
                'transaction_id' => $transaction_id,
                'product_id'     => $item['id'],
                'quantity'       => $item['quantity'],
                'price_at_sale'  => $item['price']
            ];

            // 3. Prepare stock update
            $stockToUpdate[] = [
                'id' => $item['id'],
                'stock' => $item['quantity']
            ];
        }

        if (!empty($itemsToInsert)) {
            $this->db->table('transaction_items')->insertBatch($itemsToInsert);
        }

        // 4. Update stock levels in products table
        if (!empty($stockToUpdate)) {
            $builder = $this->db->table('products');
            foreach ($stockToUpdate as $update) {
                 $builder->where('id', $update['id'])->set('stock', 'stock - ' . (int)$update['stock'], false)->update();
            }
        }

        // Complete the transaction
        $this->db->transComplete();

        // Check if the transaction was successful
        if ($this->db->transStatus() === false) {
            // Transaction failed, roll back
            log_message('error', 'Failed to save transaction. Transaction rolled back.');
            throw new \Exception('Database transaction failed.');
        }

        return true;
    }

    /**
     * Get all transactions for today that have NOT been closed
     */
    public function get_todays_unclosed_transactions()
    {
        // IMPORTANT: Force PHP's date function to use UTC/GMT
        // This matches the `gmdate()` used for saving
        date_default_timezone_set('UTC');
        $today = date('Y-m-d');

        // 1. Get transaction headers
        $builder = $this->db->table('transactions');
        $builder->where('is_closed', 0);
        $builder->where("DATE(created_at) = ", $today);
        $transactions = $builder->get()->getResultArray();

        if (empty($transactions)) {
            return [];
        }

        // 2. Get all items for these transactions
        $transaction_ids = array_column($transactions, 'id');

        $builder = $this->db->table('transaction_items ti');
        $builder->select('ti.*, p.name as product_name'); // Select all from items AND the product name
        $builder->join('products p', 'p.id = ti.product_id', 'left'); // LEFT JOIN to get name
        $builder->whereIn('ti.transaction_id', $transaction_ids);
        $items = $builder->get()->getResultArray();

        // 3. Map items back to their transactions
        $transactionsWithItems = [];
        foreach ($transactions as $tx) {
            $tx['items'] = [];
            foreach ($items as $item) {
                if ($item['transaction_id'] == $tx['id']) {
                    $tx['items'][] = $item;
                }
            }
            $transactionsWithItems[] = $tx;
        }

        return $transactionsWithItems;
    }

    /**
     * Process End of Day Reports
     */
    public function process_end_of_day($cashier_name)
    {
        // Force timezone to UTC to match saved data
        date_default_timezone_set('UTC');
        $today = date('Y-m-d');

        // Use a transaction for safety.
        $this->db->transStart();

        // --- Step 1: Find all unclosed transactions for today ---
        $builder = $this->db->table('transactions');
        $builder->where('is_closed', 0);
        $builder->where("DATE(created_at) = ", $today);
        $transactionsToClose = $builder->get()->getResultArray();

        if (empty($transactionsToClose)) {
            // Nothing to close, just report success
            $this->db->transCommit();
            return [
                'total_amount' => 0,
                'total_transactions' => 0,
                'products_reported' => 0
            ];
        }

        $transaction_ids = array_column($transactionsToClose, 'id');

        // --- Step 2: Calculate daily sales summary ---
        $total_amount = array_sum(array_column($transactionsToClose, 'total_amount'));
        $total_transactions = count($transactionsToClose);

        // --- Step 3: Insert into daily_sales table ---
        $dailySaleData = [
            'sale_date'          => $today,
            'total_amount'       => $total_amount,
            'total_transactions' => $total_transactions,
            'cashier_name'       => $cashier_name
        ];
        $this->db->table('daily_sales')->insert($dailySaleData);

        // --- Step 4: Calculate product summary ---
        $builder = $this->db->table('transaction_items ti');
        $builder->select('ti.product_id, p.name as product_name, SUM(ti.quantity) as total_quantity_sold');
        $builder->join('products p', 'p.id = ti.product_id', 'left');
        $builder->whereIn('ti.transaction_id', $transaction_ids);
        $builder->groupBy('ti.product_id, p.name');
        $product_summary = $builder->get()->getResultArray();

        $products_reported = 0;

        // --- Step 5: Insert into daily_product_summary table ---
        if (!empty($product_summary)) {
            $productBatchData = [];
            foreach ($product_summary as $prod) {
                $productBatchData[] = [
                    'sale_date'           => $today,
                    'product_id'          => $prod['product_id'],
                    'product_name'        => $prod['product_name'] ?? 'Unknown Product',
                    'total_quantity_sold' => $prod['total_quantity_sold']
                ];
            }
            $this->db->table('daily_product_summary')->insertBatch($productBatchData);
            $products_reported = count($productBatchData); // Count how many rows we inserted
        }

        // --- Step 6: Mark original transactions as 'closed' ---
        $builder = $this->db->table('transactions');
        $builder->whereIn('id', $transaction_ids);
        $builder->set('is_closed', 1);
        $builder->update();

        // --- Step 7: Complete the transaction ---
        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return false; // Return false on failure
        } else {
            $this->db->transCommit();
            // On success, return the summary data object
            return [
                'total_amount'       => $total_amount,
                'total_transactions' => $total_transactions,
                'products_reported'  => $products_reported
            ];
        }
    }
}