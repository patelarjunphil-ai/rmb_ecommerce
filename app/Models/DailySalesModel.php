<?php

namespace App\Models;

use CodeIgniter\Model;

class DailySalesModel extends Model
{
    protected $table = 'daily_sales';
    protected $primaryKey = 'id';
    protected $allowedFields = ['sale_date', 'total_amount', 'total_transactions', 'cashier_name', 'processed_at'];
}
