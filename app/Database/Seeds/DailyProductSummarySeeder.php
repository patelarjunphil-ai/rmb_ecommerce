<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DailyProductSummarySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'sale_date' => date('Y-m-d'),
                'product_id' => 1,
                'product_name' => 'Premium Coffee Beans (1kg)',
                'total_quantity_sold' => 1,
            ],
            [
                'sale_date' => date('Y-m-d'),
                'product_id' => 2,
                'product_name' => 'Milk Frother',
                'total_quantity_sold' => 2,
            ],
            [
                'sale_date' => date('Y-m-d'),
                'product_id' => 3,
                'product_name' => 'Set of 4 Mugs',
                'total_quantity_sold' => 1,
            ],
            [
                'sale_date' => date('Y-m-d'),
                'product_id' => 4,
                'product_name' => 'Espresso Machine',
                'total_quantity_sold' => 1,
            ],
        ];

        // Using Query Builder
        $this->db->table('daily_product_summary')->insertBatch($data);
    }
}
