<?php

namespace App\Models;

use CodeIgniter\Model;

class DailyProductSummaryModel extends Model
{
    protected $table = 'daily_product_summary';
    protected $primaryKey = 'id';
    protected $allowedFields = ['sale_date', 'product_id', 'product_name', 'total_quantity_sold'];
}
