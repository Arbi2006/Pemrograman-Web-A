<?php

declare(strict_types=1);

class ItemsController extends Controller
{
    private Item $itemModel;
    private Category $categoryModel;

    public function __construct()
    {
        $this->requireLogin();
        $this->itemModel = $this->model('Item');
        $this->categoryModel = $this->model('Category');
    }

    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $search = trim((string) ($_GET['q'] ?? ''));
        $categoryId = trim((string) ($_GET['category_id'] ?? ''));

        $result = $this->itemModel->paginate(10, $page, $search, $categoryId);

        $this->view('items/index', [
            'title' => 'Data Barang - ' . APP_NAME,
            'items' => $result['data'],
            'currentPage' => $result['current_page'],
            'totalPages' => $result['total_pages'],
            'totalData' => $result['total_data'],
            'search' => $search,
            'categoryId' => $categoryId,
            'categories' => $this->categoryModel->all(),
        ]);
    }

    public function create(): void
    {
        $this->view('items/create', [
            'title' => 'Tambah Barang - ' . APP_NAME,
            'errors' => [],
            'categories' => $this->categoryModel->all(),
            'old' => [
                'code' => $this->itemModel->generateCode(),
                'name' => '',
                'category_id' => '',
                'quantity' => '0',
                'unit' => 'pcs',
                'price' => '0',
                'entry_date' => date('Y-m-d'),
                'description' => '',
            ],
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('items');
        }

        $data = $this->inputData();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->view('items/create', [
                'title' => 'Tambah Barang - ' . APP_NAME,
                'errors' => $errors,
                'categories' => $this->categoryModel->all(),
                'old' => $data,
            ]);
            return;
        }

        try {
            if ($this->itemModel->create($data)) {
                $this->flash('success', 'Barang berhasil ditambahkan.');
                $this->redirect('items');
            }
            $this->flash('danger', 'Gagal menambahkan barang.');
        } catch (PDOException) {
            $this->flash('danger', 'Kode barang sudah digunakan atau data tidak valid.');
        }

        $this->view('items/create', [
            'title' => 'Tambah Barang - ' . APP_NAME,
            'errors' => ['Periksa kembali data barang yang diinputkan.'],
            'categories' => $this->categoryModel->all(),
            'old' => $data,
        ]);
    }

    public function edit(mixed $id = null): void
    {
        $itemId = (int) $id;
        $item = $itemId > 0 ? $this->itemModel->find($itemId) : false;

        if (!$item) {
            $this->flash('danger', 'Data barang tidak ditemukan.');
            $this->redirect('items');
        }

        $this->view('items/edit', [
            'title' => 'Edit Barang - ' . APP_NAME,
            'errors' => [],
            'categories' => $this->categoryModel->all(),
            'item' => $item,
        ]);
    }

    public function update(mixed $id = null): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('items');
        }

        $itemId = (int) ($id ?? $_POST['id'] ?? 0);
        $item = $itemId > 0 ? $this->itemModel->find($itemId) : false;

        if (!$item) {
            $this->flash('danger', 'Data barang tidak ditemukan.');
            $this->redirect('items');
        }

        $data = $this->inputData();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $this->view('items/edit', [
                'title' => 'Edit Barang - ' . APP_NAME,
                'errors' => $errors,
                'categories' => $this->categoryModel->all(),
                'item' => array_merge($item, $data, ['id' => $itemId]),
            ]);
            return;
        }

        try {
            if ($this->itemModel->update($itemId, $data)) {
                $this->flash('success', 'Data barang berhasil diperbarui.');
                $this->redirect('items');
            }
            $this->flash('danger', 'Gagal memperbarui barang.');
        } catch (PDOException) {
            $this->flash('danger', 'Kode barang sudah digunakan atau data tidak valid.');
        }

        $this->view('items/edit', [
            'title' => 'Edit Barang - ' . APP_NAME,
            'errors' => ['Periksa kembali perubahan data barang.'],
            'categories' => $this->categoryModel->all(),
            'item' => array_merge($item, $data, ['id' => $itemId]),
        ]);
    }

    public function delete(mixed $id = null): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('items');
        }

        $itemId = (int) ($id ?? $_POST['id'] ?? 0);
        if ($itemId <= 0) {
            $this->flash('danger', 'ID barang tidak valid.');
            $this->redirect('items');
        }

        try {
            if ($this->itemModel->delete($itemId)) {
                $this->flash('success', 'Barang berhasil dihapus.');
            } else {
                $this->flash('danger', 'Gagal menghapus barang.');
            }
        } catch (PDOException) {
            $this->flash('danger', 'Barang tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $this->redirect('items');
    }

    private function inputData(): array
    {
        return [
            'code' => strtoupper(trim((string) ($_POST['code'] ?? ''))),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'category_id' => trim((string) ($_POST['category_id'] ?? '')),
            'quantity' => trim((string) ($_POST['quantity'] ?? '0')),
            'unit' => trim((string) ($_POST['unit'] ?? 'pcs')),
            'price' => trim((string) ($_POST['price'] ?? '0')),
            'entry_date' => trim((string) ($_POST['entry_date'] ?? date('Y-m-d'))),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['code'] === '') {
            $errors[] = 'Kode barang wajib diisi.';
        } elseif (mb_strlen($data['code']) > 20) {
            $errors[] = 'Kode barang maksimal 20 karakter.';
        }

        if ($data['name'] === '') {
            $errors[] = 'Nama barang wajib diisi.';
        } elseif (mb_strlen($data['name']) > 150) {
            $errors[] = 'Nama barang maksimal 150 karakter.';
        }

        $catId = filter_var($data['category_id'], FILTER_VALIDATE_INT);
        if ($catId === false || $catId <= 0) {
            $errors[] = 'Kategori wajib dipilih.';
        }

        $qty = filter_var($data['quantity'], FILTER_VALIDATE_INT);
        if ($qty === false || $qty < 0) {
            $errors[] = 'Jumlah stok harus berupa angka bulat minimal 0.';
        }

        if ($data['unit'] === '') {
            $errors[] = 'Satuan barang wajib diisi.';
        }

        if ($data['price'] === '' || !is_numeric($data['price']) || (float) $data['price'] < 0) {
            $errors[] = 'Harga barang harus berupa angka minimal 0.';
        }

        $date = DateTime::createFromFormat('Y-m-d', $data['entry_date']);
        if (!$date || $date->format('Y-m-d') !== $data['entry_date']) {
            $errors[] = 'Tanggal masuk tidak valid.';
        }

        return $errors;
    }
}