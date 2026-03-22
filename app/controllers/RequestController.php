<?php
// app/controllers/RequestController.php

class RequestController
{
    private RequestModel $model;

    public function __construct()
    {
        requireLogin();
        $this->model = new RequestModel();
    }

    // ─── List ────────────────────────────────────
    public function index(): void
    {
        $filters = [
            'status'   => $_GET['status']   ?? '',
            'priority' => $_GET['priority'] ?? '',
            'search'   => $_GET['search']   ?? '',
            'page'     => (int) ($_GET['page'] ?? 1),
        ];

        $result = $this->model->getFiltered(
            $filters,
            isAdmin(),
            (int) $_SESSION['user_id']
        );

        render('requests/index', array_merge($result, ['filters' => $filters]));
    }

    // ─── Create form ─────────────────────────────
    public function create(): void
    {
        render('requests/create');
    }

    // ─── Store ───────────────────────────────────
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/requests/create');
        }

        $data   = $this->sanitizeInput();
        $errors = $this->validate($data);

        if ($errors) {
            render('requests/create', ['errors' => $errors, 'old' => $data]);
            return;
        }

        $data['created_by'] = (int) $_SESSION['user_id'];
        $id = $this->model->create($data);

        setFlash('success', '✅ Request berhasil dibuat! #' . $id);
        redirect('/requests');
    }

    // ─── Edit form ───────────────────────────────
    public function edit(int $id): void
    {
        $request = $this->findOrFail($id);
        render('requests/edit', ['request' => $request]);
    }

    // ─── Update ──────────────────────────────────
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/requests/' . $id . '/edit');
        }

        $request = $this->findOrFail($id);
        $data    = $this->sanitizeInput();
        $errors  = $this->validate($data);

        if ($errors) {
            render('requests/edit', ['errors' => $errors, 'old' => $data, 'request' => $request]);
            return;
        }

        // Only admin can manually override status
        if (isAdmin() && !empty($_POST['status'])) {
            $data['status_override'] = $_POST['status'];
        }

        $this->model->update($id, $data);

        setFlash('success', '✏️ Request #' . $id . ' berhasil diupdate!');
        redirect('/requests');
    }

    // ─── Helpers ─────────────────────────────────

    private function sanitizeInput(): array
    {
        return [
            'title'       => trim(strip_tags($_POST['title']       ?? '')),
            'description' => trim(strip_tags($_POST['description'] ?? '')),
            'priority'    => in_array($_POST['priority'] ?? '', ['low','medium','high'])
                                ? $_POST['priority'] : 'medium',
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (strlen($data['title']) < 5)
            $errors[] = 'Judul minimal 5 karakter.';
        if (strlen($data['title']) > 200)
            $errors[] = 'Judul maksimal 200 karakter.';
        if (strlen($data['description']) < 10)
            $errors[] = 'Deskripsi minimal 10 karakter.';
        return $errors;
    }

    private function findOrFail(int $id): array
    {
        $request = $this->model->findById($id);
        if (!$request) {
            setFlash('error', 'Request tidak ditemukan.');
            redirect('/requests');
        }
        // Staff can only edit their own
        if (!isAdmin() && (int) $request['created_by'] !== (int) $_SESSION['user_id']) {
            setFlash('error', 'Anda tidak memiliki akses ke request ini.');
            redirect('/requests');
        }
        return $request;
    }
}
