<?php

declare(strict_types=1);

class TransactionsController extends Controller
{
    private Transaction $transactionModel;
    private Item $itemModel;

    public function __construct()
    {
        $this->requireLogin();
        $this->transactionModel = $this->model('Transaction');
        $this->itemModel = $this->model('Item');
    }

    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $this->transactionModel->paginate(10, $page);

        $this->view('transactions/index', [
            'title' => 'Transaksi Stok - ' . APP_NAME,
            'transactions' => $result['data'],
            'currentPage' => $result['current_page'],
            'totalPages' => $result['total_pages'],
            'totalData' => $result['total_data'],
        ]);
    }

    public function create(): void
    {
        $this->view('transactions/create', [
            'title' => 'Catat Transaksi Stok - ' . APP_NAME,
            'errors' => [],
            'items' => $this->itemModel->all(),
            'old' => [
                'item_id' => '',
                'type' => 'IN',
                'quantity' => '1',
                'notes' => '',
            ],
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('transactions');
        }

        $data = [
            'item_id' => trim((string) ($_POST['item_id'] ?? '')),
            'type' => strtoupper(trim((string) ($_POST['type'] ?? 'IN'))),
            'quantity' => trim((string) ($_POST['quantity'] ?? '0')),
            'notes' => trim((string) ($_POST['notes'] ?? '')),
            'user_id' => (int) (Middleware::user()['id'] ?? 0),
        ];

        $errors = $this->validate($data);
        if (!empty($errors)) {
            $this->view('transactions/create', [
                'title' => 'Catat Transaksi Stok - ' . APP_NAME,
                'errors' => $errors,
                'items' => $this->itemModel->all(),
                'old' => $data,
            ]);
            return;
        }

        if ($this->transactionModel->create($data)) {
            $this->flash('success', 'Transaksi stok berhasil dicatat dan stok barang diperbarui.');
            $this->redirect('transactions');
        }

        $this->view('transactions/create', [
            'title' => 'Catat Transaksi Stok - ' . APP_NAME,
            'errors' => ['Gagal memproses transaksi. Pastikan stok barang mencukupi untuk transaksi keluar (OUT).'],
            'items' => $this->itemModel->all(),
            'old' => $data,
        ]);
    }

    private function validate(array $data): array
    {
        $errors = [];

        $itemId = filter_var($data['item_id'], FILTER_VALIDATE_INT);
        if ($itemId === false || $itemId <= 0) {
            $errors[] = 'Barang wajib dipilih.';
        }

        if (!in_array($data['type'], ['IN', 'OUT'], true)) {
            $errors[] = 'Jenis transaksi harus IN atau OUT.';
        }

        $qty = filter_var($data['quantity'], FILTER_VALIDATE_INT);
        if ($qty === false || $qty <= 0) {
            $errors[] = 'Jumlah transaksi harus lebih dari 0.';
        }

        return $errors;
    }
}