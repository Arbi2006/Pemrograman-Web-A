<?php

declare(strict_types=1);

class CategoriesController extends Controller
{
    private Category $categoryModel;

    public function __construct()
    {
        $this->requireLogin();
        $this->categoryModel = $this->model('Category');
    }

    public function index(): void
    {
        $this->view('categories/index', [
            'title' => 'Kategori Barang - ' . APP_NAME,
            'categories' => $this->categoryModel->all(),
        ]);
    }

    public function create(): void
    {
        $this->view('categories/create', [
            'title' => 'Tambah Kategori - ' . APP_NAME,
            'errors' => [],
            'old' => ['name' => '', 'description' => ''],
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('categories');
        }

        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];

        $errors = $this->validate($data);
        if (!empty($errors)) {
            $this->view('categories/create', [
                'title' => 'Tambah Kategori - ' . APP_NAME,
                'errors' => $errors,
                'old' => $data,
            ]);
            return;
        }

        if ($this->categoryModel->create($data)) {
            $this->flash('success', 'Kategori berhasil ditambahkan.');
        } else {
            $this->flash('danger', 'Gagal menambahkan kategori.');
        }

        $this->redirect('categories');
    }

    public function edit(mixed $id = null): void
    {
        $categoryId = (int) $id;
        $category = $categoryId > 0 ? $this->categoryModel->find($categoryId) : false;

        if (!$category) {
            $this->flash('danger', 'Kategori tidak ditemukan.');
            $this->redirect('categories');
        }

        $this->view('categories/edit', [
            'title' => 'Edit Kategori - ' . APP_NAME,
            'errors' => [],
            'category' => $category,
        ]);
    }

    public function update(mixed $id = null): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('categories');
        }

        $categoryId = (int) ($id ?? $_POST['id'] ?? 0);
        $category = $categoryId > 0 ? $this->categoryModel->find($categoryId) : false;

        if (!$category) {
            $this->flash('danger', 'Kategori tidak ditemukan.');
            $this->redirect('categories');
        }

        $data = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];

        $errors = $this->validate($data);
        if (!empty($errors)) {
            $this->view('categories/edit', [
                'title' => 'Edit Kategori - ' . APP_NAME,
                'errors' => $errors,
                'category' => array_merge($category, $data),
            ]);
            return;
        }

        if ($this->categoryModel->update($categoryId, $data)) {
            $this->flash('success', 'Kategori berhasil diperbarui.');
        } else {
            $this->flash('danger', 'Gagal memperbarui kategori.');
        }

        $this->redirect('categories');
    }

    public function delete(mixed $id = null): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('categories');
        }

        $categoryId = (int) ($id ?? $_POST['id'] ?? 0);
        if ($categoryId <= 0) {
            $this->flash('danger', 'ID kategori tidak valid.');
            $this->redirect('categories');
        }

        try {
            if ($this->categoryModel->delete($categoryId)) {
                $this->flash('success', 'Kategori berhasil dihapus.');
            } else {
                $this->flash('danger', 'Gagal menghapus kategori.');
            }
        } catch (PDOException) {
            $this->flash('danger', 'Kategori tidak dapat dihapus karena masih dipakai oleh barang.');
        }

        $this->redirect('categories');
    }

    private function validate(array $data): array
    {
        $errors = [];
        if ($data['name'] === '') {
            $errors[] = 'Nama kategori wajib diisi.';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors[] = 'Nama kategori maksimal 100 karakter.';
        }
        return $errors;
    }
}