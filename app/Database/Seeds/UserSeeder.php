<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // NOTE: The `users` table is not defined in the provided `database_schema.sql`.
        // This seeder is based on the fields present in the user management UI.
        // A migration would be needed to create the `users` table.
        $data = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'Admin',
                'status' => 'Active',
            ],
            [
                'name' => 'Editor User',
                'email' => 'editor@example.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'Editor',
                'status' => 'Active',
            ],
            [
                'name' => 'Jane Doe',
                'email' => 'jane.doe@example.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'User',
                'status' => 'Inactive',
            ],
        ];

        // Using Query Builder
        // $this->db->table('users')->insertBatch($data);
        // Note: The insert is commented out because the table does not exist.
    }
}
