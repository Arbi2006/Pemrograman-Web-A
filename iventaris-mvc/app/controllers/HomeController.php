<?php

declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();

        /** @var Item $itemModel */
        $itemModel = $this->model('Item');
        /** @var Category $categoryModel */
        $categoryModel = $this->model('Category');
        /** @var Transaction $transactionModel */
        $transactionModel = $this->model('Transaction');

        $threshold = 5;

        $this->view('home/index', [
            'title' => 'Dashboard - ' . APP_NAME,
            'totalItems' => $itemModel->totalItems(),
            'totalCategories' => $categoryModel->count(),
            'totalStock' => $itemModel->totalStock(),
            'totalAssetValue' => $itemModel->totalAssetValue(),
            'lowStockCount' => $itemModel->lowStockCount($threshold),
            'lowStockItems' => $itemModel->lowStockItems($threshold, 10),
            'todayTransactions' => $transactionModel->todayCount(),
            'recentTransactions' => $transactionModel->recent(5),
        ]);
    }
}