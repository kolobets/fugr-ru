<?php
class TaskModel {
    private $conn;
    private $table_name = 'tasks';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . "
                  SET 
                      title = :title,
                      description = :description,
                      due_date = :due_date,
                      create_date = :create_date,
                      priority = :priority,
                      category = :category,
                      status = :status";

        $stmt = $this->conn->prepare($query);

        $title = htmlspecialchars(strip_tags($data['title']));
        $description = htmlspecialchars(strip_tags($data['description'] ?? ''));
        $priority = htmlspecialchars(strip_tags($data['priority'] ?? 'средний'));
        $category = htmlspecialchars(strip_tags($data['category'] ?? 'Личное'));
        $status = htmlspecialchars(strip_tags($data['status'] ?? 'не выполнена'));

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':due_date', $data['due_date']);
        $stmt->bindParam(':create_date', $data['create_date']);
        $stmt->bindParam(':priority', $priority);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':status', $status);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getAll($page = 1, $limit = 10, $search = '', $sort = 'due_date') {
        $offset = ($page - 1) * $limit;

        $allowed_sort_fields = ['due_date', 'create_date', 'title', 'priority', 'status'];
        $sortField = in_array($sort, $allowed_sort_fields) ? $sort : 'due_date';
        if ($sortField === 'created_at') {
            $sortField = 'create_date';
        }

        $query = "SELECT * FROM " . $this->table_name;

        if (!empty($search)) {
            $search = htmlspecialchars(strip_tags($search));
            $query .= " WHERE title LIKE :search";
        }

        $query .= " ORDER BY " . $sortField . " ASC LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);

        if (!empty($search)) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(':search', $searchTerm);
        }

        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . "
                  SET 
                      title = :title,
                      description = :description,
                      due_date = :due_date,
                      priority = :priority,
                      status = :status
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $title = htmlspecialchars(strip_tags($data['title']));
        $description = htmlspecialchars(strip_tags($data['description'] ?? ''));
        $priority = htmlspecialchars(strip_tags($data['priority'] ?? 'средний'));
        $status = htmlspecialchars(strip_tags($data['status'] ?? 'не выполнена'));

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':due_date', $data['due_date']);
        $stmt->bindParam(':priority', $priority);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function getTotalCount($search = '') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;

        if (!empty($search)) {
            $search = htmlspecialchars(strip_tags($search));
            $query .= " WHERE title LIKE :search";
        }

        $stmt = $this->conn->prepare($query);

        if (!empty($search)) {
            $searchTerm = "%{$search}%";
            $stmt->bindParam(':search', $searchTerm);
        }

        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }
}