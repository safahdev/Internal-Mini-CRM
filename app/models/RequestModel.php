<?php
// app/models/RequestModel.php

class RequestModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    // ─────────────────────────────────────────────
    //  Smart Status Logic
    // ─────────────────────────────────────────────

    /**
     * Determine status based on business rules:
     * → urgent if description length > URGENT_DESC_LENGTH OR priority = 'high'
     * → pending otherwise
     */
    public function resolveStatus(string $description, string $priority): string
    {
        if (strlen($description) > URGENT_DESC_LENGTH || $priority === 'high') {
            return 'urgent';
        }
        return 'pending';
    }

    // ─────────────────────────────────────────────
    //  CRUD
    // ─────────────────────────────────────────────

    public function create(array $data): int
    {
        $status = $this->resolveStatus($data['description'], $data['priority']);

        $stmt = $this->db->prepare(
            'INSERT INTO requests (title, description, priority, status, created_by)
             VALUES (:title, :description, :priority, :status, :created_by)'
        );
        $stmt->execute([
            ':title'       => $data['title'],
            ':description' => $data['description'],
            ':priority'    => $data['priority'],
            ':status'      => $status,
            ':created_by'  => $data['created_by'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $status = $this->resolveStatus($data['description'], $data['priority']);

        // Admin can manually override status; staff cannot
        if (!empty($data['status_override'])) {
            $status = $data['status_override'];
        }

        $stmt = $this->db->prepare(
            'UPDATE requests
             SET title = :title,
                 description = :description,
                 priority = :priority,
                 status = :status
             WHERE id = :id'
        );
        return $stmt->execute([
            ':title'       => $data['title'],
            ':description' => $data['description'],
            ':priority'    => $data['priority'],
            ':status'      => $status,
            ':id'          => $id,
        ]);
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, u.name AS creator_name
             FROM requests r
             JOIN users u ON u.id = r.created_by
             WHERE r.id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ─────────────────────────────────────────────
    //  Listing  (filter + search + paginate)
    // ─────────────────────────────────────────────

    /**
     * @param array $filters  keys: status, priority, search, page
     * @param bool  $adminView  admins see all, staff see own
     * @param int   $userId
     */
    public function getFiltered(array $filters = [], bool $adminView = false, int $userId = 0): array
    {
        $where  = [];
        $params = [];

        if (!$adminView) {
            $where[]              = 'r.created_by = :uid';
            $params[':uid']       = $userId;
        }

        if (!empty($filters['status'])) {
            $where[]              = 'r.status = :status';
            $params[':status']    = $filters['status'];
        }

        if (!empty($filters['priority'])) {
            $where[]              = 'r.priority = :priority';
            $params[':priority']  = $filters['priority'];
        }

        if (!empty($filters['search'])) {
            $where[]              = 'r.title LIKE :search';
            $params[':search']    = '%' . $filters['search'] . '%';
        }

        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        // Count total for pagination
        $countSql = "SELECT COUNT(*) FROM requests r $whereClause";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // Paginate
        $page     = max(1, (int) ($filters['page'] ?? 1));
        $perPage  = ITEMS_PER_PAGE;
        $offset   = ($page - 1) * $perPage;

        $sql = "SELECT r.*, u.name AS creator_name
                FROM requests r
                JOIN users u ON u.id = r.created_by
                $whereClause
                ORDER BY r.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'        => $stmt->fetchAll(),
            'total'       => $total,
            'per_page'    => $perPage,
            'current_page'=> $page,
            'last_page'   => (int) ceil($total / $perPage),
        ];
    }

    // ─────────────────────────────────────────────
    //  Dashboard stats
    // ─────────────────────────────────────────────

    public function stats(bool $adminView = false, int $userId = 0): array
    {
        $where  = $adminView ? '' : 'WHERE created_by = :uid';
        $params = $adminView ? [] : [':uid' => $userId];

        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(status = 'pending')  AS pending,
                    SUM(status = 'urgent')   AS urgent,
                    SUM(status = 'approved') AS approved
                FROM requests $where";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public function latest(int $limit = 5, bool $adminView = false, int $userId = 0): array
    {
        $where  = $adminView ? '' : 'WHERE r.created_by = :uid';
        $params = $adminView ? [] : [':uid' => $userId];

        $sql = "SELECT r.*, u.name AS creator_name
                FROM requests r
                JOIN users u ON u.id = r.created_by
                $where
                ORDER BY r.created_at DESC
                LIMIT :lim";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ─────────────────────────────────────────────
    //  API helpers
    // ─────────────────────────────────────────────

    public function allForApi(int $limit = 50): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.id, r.title, r.description, r.priority, r.status,
                    r.created_at, r.updated_at, u.name AS created_by
             FROM requests r
             JOIN users u ON u.id = r.created_by
             ORDER BY r.created_at DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
