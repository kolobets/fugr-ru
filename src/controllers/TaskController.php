<?php
class TaskController {
    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->model = new TaskModel($db);
    }

    public function createTask() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON data']);
            return;
        }

        if (!isset($data['title']) || empty(trim($data['title']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Title is required']);
            return;
        }

        if (strlen($data['title']) > 255) {
            http_response_code(400);
            echo json_encode(['error' => 'Title must be less than 255 characters']);
            return;
        }

        $taskData = [
                'title' => trim($data['title']),
                'description' => isset($data['description']) ? trim($data['description']) : '',
                'due_date' => isset($data['due_date']) ? $data['due_date'] : date('Y-m-d H:i:s'),
                'create_date' => isset($data['create_date']) ? $data['create_date'] : date('Y-m-d H:i:s'),
                'priority' => isset($data['priority']) ? $data['priority'] : 'средний',
                'category' => isset($data['category']) ? $data['category'] : 'Личное',
                'status' => isset($data['status']) ? $data['status'] : 'не выполнена'
        ];

        $allowed_priorities = ['низкий', 'средний', 'высокий'];
        if (!in_array($taskData['priority'], $allowed_priorities)) {
            $taskData['priority'] = 'средний';
        }

        $allowed_categories = ['Работа', 'Дом', 'Личное'];
        if (!in_array($taskData['category'], $allowed_categories)) {
            $taskData['category'] = 'Личное';
        }

        $allowed_statuses = ['выполнена', 'не выполнена'];
        if (!in_array($taskData['status'], $allowed_statuses)) {
            $taskData['status'] = 'не выполнена';
        }

        $id = $this->model->create($taskData);

        if ($id) {
            http_response_code(201);
            echo json_encode([
                                     'id' => (int)$id,
                                     'message' => 'Task created successfully'
                             ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create task']);
        }
    }

    public function getTasks($page = 1, $limit = 10, $search = '', $sort = 'due_date') {
        $page = max(1, (int)$page);
        $limit = min(100, max(1, (int)$limit));
        $search = trim($search);

        $tasks = $this->model->getAll($page, $limit, $search, $sort);
        $total = $this->model->getTotalCount($search);

        $formattedTasks = array_map(function($task) {
            return [
                    'id' => (int)$task['id'],
                    'title' => $task['title'],
                    'description' => $task['description'],
                    'due_date' => $task['due_date'],
                    'create_date' => $task['create_date'],
                    'priority' => $task['priority'],
                    'category' => $task['category'],
                    'status' => $task['status']
            ];
        }, $tasks);

        echo json_encode([
                                 'data' => $formattedTasks,
                                 'pagination' => [
                                         'current_page' => $page,
                                         'per_page' => $limit,
                                         'total' => (int)$total,
                                         'total_pages' => ceil($total / $limit)
                                 ]
                         ]);
    }

    public function getTask($id) {
        $id = (int)$id;
        $task = $this->model->getById($id);

        if ($task) {
            echo json_encode([
                                     'id' => (int)$task['id'],
                                     'title' => $task['title'],
                                     'description' => $task['description'],
                                     'due_date' => $task['due_date'],
                                     'create_date' => $task['create_date'],
                                     'priority' => $task['priority'],
                                     'category' => $task['category'],
                                     'status' => $task['status']
                             ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
        }
    }

    public function updateTask($id) {
        $id = (int)$id;
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON data']);
            return;
        }

        $existingTask = $this->model->getById($id);

        if (!$existingTask) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            return;
        }

        if (isset($data['title']) && empty(trim($data['title']))) {
            http_response_code(400);
            echo json_encode(['error' => 'Title cannot be empty']);
            return;
        }

        if (isset($data['title']) && strlen($data['title']) > 255) {
            http_response_code(400);
            echo json_encode(['error' => 'Title must be less than 255 characters']);
            return;
        }

        $updateData = [
                'title' => isset($data['title']) ? trim($data['title']) : $existingTask['title'],
                'description' => isset($data['description']) ? trim($data['description']) : $existingTask['description'],
                'due_date' => isset($data['due_date']) ? $data['due_date'] : $existingTask['due_date'],
                'priority' => isset($data['priority']) ? $data['priority'] : $existingTask['priority'],
                'status' => isset($data['status']) ? $data['status'] : $existingTask['status']
        ];

        if (isset($data['priority'])) {
            $allowed_priorities = ['низкий', 'средний', 'высокий'];
            if (!in_array($updateData['priority'], $allowed_priorities)) {
                $updateData['priority'] = $existingTask['priority'];
            }
        }

        if (isset($data['status'])) {
            $allowed_statuses = ['выполнена', 'не выполнена'];
            if (!in_array($updateData['status'], $allowed_statuses)) {
                $updateData['status'] = $existingTask['status'];
            }
        }

        if ($this->model->update($id, $updateData)) {
            echo json_encode(['message' => 'Task updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update task']);
        }
    }

    public function deleteTask($id) {
        $id = (int)$id;
        $existingTask = $this->model->getById($id);

        if (!$existingTask) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            return;
        }

        if ($this->model->delete($id)) {
            echo json_encode(['message' => 'Task deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete task']);
        }
    }
}