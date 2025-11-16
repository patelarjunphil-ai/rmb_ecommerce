<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DailySalesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'sale_date' => date('Y-m-d'),
                'total_amount' => 175.48,
                'total_transactions' => 2,
                'cashier_name' => 'Admin User',
                'processed_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Using Query Builder
        $this->db->table('daily_sales')->insertBatch($data);
    }
}
