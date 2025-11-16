<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('ProductSeeder');
        $this->call('UserSeeder');
        $this->call('TransactionSeeder');
        $this->call('TransactionItemSeeder');
        $this->call('DailySalesSeeder');
        $this->call('DailyProductSummarySeeder');
    }
}
