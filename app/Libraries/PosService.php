<?php

namespace App\Libraries;

use App\Models\Pos_model; // Import the model

/**
 * POS Service Library
 *
 * This class handles all the business logic for the Point of Sale system.
 * The controller calls this service, and this service calls the model.
 */
class PosService
{
    protected $posModel;

    public function __construct()
    {
        // Create an instance of the model
        $this->posModel = new Pos_model();
    }

    /**
     * Business logic for searching products.
     */
    public function searchProducts($term)
    {
        if (empty($term) || strlen($term) < 2) {
            return []; // Business rule: don't search for less than 2 chars
        }
        return $this->posModel->search_products($term);
    }

    /**
     * Business logic for finalizing a transaction.
     */
    public function finalizeTransaction($data)
    {
        // 1. Validate the data
        if (empty($data) || empty($data['items']) || !isset($data['total'])) {
            throw new \Exception('Invalid transaction data.');
        }

        // 2. (Future) Check stock levels here before even trying to save
        // ...

        // 3. Call the model to save the data
        try {
            $this->posModel->save_transaction($data);
            return ['success' => true];
        } catch (\Exception $e) {
            log_message('error', '[PosService] ' . $e->getMessage());
            // Return a specific error message
            throw new \Exception('Failed to save transaction due to a database error.');
        }
    }

    /**
     * Business logic for getting today's unclosed transactions.
     */
    public function getTodaysTransactions()
    {
        return $this->posModel->get_todays_unclosed_transactions();
    }

    /**
     * Business logic for processing the end-of-day.
     */
    public function closeDay($cashier_name)
    {
        if (empty($cashier_name)) {
            throw new \Exception('Cashier name is required to close the day.');
        }

        try {
            $summary = $this->posModel->process_end_of_day($cashier_name);

            if ($summary === false) {
                 throw new \Exception('Failed to process end-of-day reports.');
            }

            // (Future) Trigger an email report
            // ...

            return ['success' => true, 'summary' => $summary];
        } catch (\Exception $e) {
            log_message('error', '[PosService] ' . $e->getMessage());
            throw new \Exception('Failed to close day due to a database error.');
        }
    }
}