<?php

namespace App\Controllers;

use App\Libraries\PosService; // Import our new service library

class Pos extends BaseController
{
    protected $posService;

    public function __construct()
    {
        // Create an instance of our service library
        $this->posService = new PosService();
    }

    /**
     * Redirect base URL to the dashboard
     */
    public function index()
    {
        return redirect()->to('dashboard');
    }

    //--------------------------------------------------------------------
    // PAGE RENDERING METHODS
    //--------------------------------------------------------------------

    /**
     * Renders the main Dashboard page
     */
    public function dashboard()
    {
        $data['page_id'] = 'dashboard';
        return view('dashboard_view', $data);
    }

    /**
     * Renders the Point of Sale (POS) page
     */
    public function pos()
    {
        $data['page_id'] = 'pos';
        return view('pos_view', $data);
    }

    /**
     * Renders the Products page
     */
    public function products()
    {
        $data['page_id'] = 'products';
        return view('products_view', $data);
    }

    /**
     * Renders the Users page
     */
    public function users()
    {
        $data['page_id'] = 'users';
        return view('users_view', $data);
    }

    /**
     * Renders the Stocks page
     */
    public function stocks()
    {
        $data['page_id'] = 'stocks';
        return view('stocks_view', $data);
    }

    /**
     * Renders the Profile page
     */
    public function profile()
    {
        $data['page_id'] = 'profile';
        return view('profile_view', $data);
    }

    /**
     * Renders the Settings page
     */
    public function settings()
    {
        $data['page_id'] = 'settings';
        return view('settings_view', $data);
    }


    //--------------------------------------------------------------------
    // API METHODS (Called by JavaScript)
    //--------------------------------------------------------------------

    /**
     * API: Search for products
     */
    public function search()
    {
        $term = $this->request->getGet('term');

        try {
            $products = $this->posService->searchProducts($term);
            return $this->response->setJSON($products);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500, $e->getMessage());
        }
    }

    /**
     * API: Finalize a transaction
     */
    public function finalize()
    {
        $data = $this->request->getJSON(true); // Get JSON data as an array

        try {
            $result = $this->posService->finalizeTransaction($data);
            return $this->response->setJSON($result);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500, $e->getMessage());
        }
    }

    /**
     * API: Get today's unclosed transactions
     */
    public function today()
    {
        try {
            $transactions = $this->posService->getTodaysTransactions();
            return $this->response->setJSON($transactions);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500, $e->getMessage());
        }
    }

    /**
     * API: Close the day and generate reports
     */
    public function close_day()
    {
        $data = $this->request->getJSON(true);
        $cashier_name = $data['cashier_name'] ?? null;

        try {
            $result = $this->posService->closeDay($cashier_name);
            return $this->response->setJSON($result);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500, $e->getMessage());
        }
    }
}