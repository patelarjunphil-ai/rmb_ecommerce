<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'customer_name' => 'John Doe',
                'total_amount' => 63.49,
                'is_closed' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'customer_name' => 'Jane Smith',
                'total_amount' => 111.99,
                'is_closed' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Using Query Builder
        $this->db->table('transactions')->insertBatch($data);
    }
}
