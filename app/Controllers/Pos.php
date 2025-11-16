<?php

namespace App\Controllers;

use App\Libraries\PosService;
use App\Models\ProductModel;
use App\Models\TransactionModel;
use App\Models\DailySalesModel;
// Note: UserModel is not created as the users table is not in the migration
// use App\Models\UserModel;

class Pos extends BaseController
{
    protected $posService;
    protected $productModel;
    protected $transactionModel;
    protected $dailySalesModel;
    // protected $userModel;

    public function __construct()
    {
        $this->posService = new PosService();
        $this->productModel = new ProductModel();
        $this->transactionModel = new TransactionModel();
        $this->dailySalesModel = new DailySalesModel();
        // $this->userModel = new UserModel();
    }

    public function index()
    {
        return redirect()->to('dashboard');
    }

    public function dashboard()
    {
        $data = [
            'page_id' => 'dashboard',
            'totalProducts' => $this->productModel->countAll(),
            'activeProducts' => $this->productModel->where('stock >', 0)->countAllResults(),
            // 'totalUsers' => $this->userModel->countAll(), // Uncomment when UserModel is ready
            'totalSales' => $this->dailySalesModel->selectSum('total_amount')->first()['total_amount'] ?? 0,
        ];
        return view('dashboard_view', $data);
    }

    public function pos()
    {
        $data['page_id'] = 'pos';
        return view('pos_view', $data);
    }

    public function products()
    {
        $data = [
            'page_id' => 'products',
            'products' => $this->productModel->findAll(),
        ];
        return view('products_view', $data);
    }

    public function users()
    {
        $data = [
            'page_id' => 'users',
            // 'users' => $this->userModel->findAll(), // Uncomment when UserModel is ready
        ];
        return view('users_view', $data);
    }

    public function stocks()
    {
        $data = [
            'page_id' => 'stocks',
            'products' => $this->productModel->findAll(),
        ];
        return view('stocks_view', $data);
    }

    public function profile()
    {
        $data['page_id'] = 'profile';
        return view('profile_view', $data);
    }

    public function settings()
    {
        $data['page_id'] = 'settings';
        return view('settings_view', $data);
    }

    // ... (API methods remain the same)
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

    public function finalize()
    {
        $data = $this->request->getJSON(true);

        try {
            $result = $this->posService->finalizeTransaction($data);
            return $this->response->setJSON($result);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500, $e->getMessage());
        }
    }

    public function today()
    {
        try {
            $transactions = $this->posService->getTodaysTransactions();
            return $this->response->setJSON($transactions);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500, $e->getMessage());
        }
    }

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
