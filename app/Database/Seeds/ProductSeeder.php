<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Premium Coffee Beans (1kg)',
                'price' => 18.50,
                'stock' => 100,
                'image_url' => 'https://placehold.co/100x100/A855F7/FFFFFF?text=Coffee'
            ],
            [
                'name' => 'Milk Frother',
                'price' => 24.99,
                'stock' => 50,
                'image_url' => 'https://placehold.co/100x100/F97316/FFFFFF?text=Frother'
            ],
            [
                'name' => 'Set of 4 Mugs',
                'price' => 32.00,
                'stock' => 75,
                'image_url' => 'https://placehold.co/100x100/10B981/FFFFFF?text=Mugs'
            ],
            [
                'name' => 'Espresso Machine',
                'price' => 450.00,
                'stock' => 10,
                'image_url' => 'https://placehold.co/100x100/3B82F6/FFFFFF?text=Machine'
            ],
        ];

        // Using Query Builder
        $this->db->table('products')->insertBatch($data);
    }
}