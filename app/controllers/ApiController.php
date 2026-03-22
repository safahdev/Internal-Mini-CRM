<?php
// app/controllers/ApiController.php

class ApiController
{
    private RequestModel $model;

    public function __construct()
    {
        header('Content-Type: application/json');
        $this->model = new RequestModel();
    }

    // GET /api/requests
    public function index(): void
    {
        $requests = $this->model->allForApi(50);
        $this->json([
            'success' => true,
            'count'   => count($requests),
            'data'    => $requests,
        ]);
    }

    // POST /api/requests
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Method not allowed.'], 405);
            return;
        }

        // Accept JSON body or form-data
        $raw  = file_get_contents('php://input');
        $body = json_decode($raw, true) ?? $_POST;

        $title       = trim($body['title']       ?? '');
        $description = trim($body['description'] ?? '');
        $priority    = $body['priority']          ?? 'medium';
        $createdBy   = (int) ($body['created_by'] ?? 1);

        $errors = [];
        if (strlen($title) < 5)        $errors[] = 'title must be at least 5 chars.';
        if (strlen($description) < 10) $errors[] = 'description must be at least 10 chars.';
        if (!in_array($priority, ['low','medium','high'])) $errors[] = 'invalid priority.';

        if ($errors) {
            $this->json(['success' => false, 'errors' => $errors], 422);
            return;
        }

        $id = $this->model->create(compact('title', 'description', 'priority', 'createdBy') + ['created_by' => $createdBy]);

        $this->json([
            'success' => true,
            'message' => 'Request created.',
            'id'      => $id,
        ], 201);
    }

    private function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
