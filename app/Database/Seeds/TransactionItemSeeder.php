<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TransactionItemSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Items for Transaction 1
            [
                'transaction_id' => 1,
                'product_id' => 1,
                'quantity' => 1,
                'price_at_sale' => 18.50,
            ],
            [
                'transaction_id' => 1,
                'product_id' => 3,
                'quantity' => 1,
                'price_at_sale' => 32.00,
            ],
             [
                'transaction_id' => 1,
                'product_id' => 2,
                'quantity' => 1,
                'price_at_sale' => 24.99,
            ],
            // Items for Transaction 2
            [
                'transaction_id' => 2,
                'product_id' => 2,
                'quantity' => 1,
                'price_at_sale' => 24.99,
            ],
            [
                'transaction_id' => 2,
                'product_id' => 4,
                'quantity' => 1,
                'price_at_sale' => 450.00,
            ],
        ];

        // Using Query Builder
        $this->db->table('transaction_items')->insertBatch($data);
    }
}
