<?php
use PHPUnit\Framework\TestCase;

class TaskControllerTest extends TestCase {
    private $controller;
    private $model;

    protected function setUp(): void {
        $database = new Database();
        $db = $database->getConnection();
        $this->model = new TaskModel($db);
        $this->controller = new TaskController();
    }

    public function testCreateTask() {
        $data = [
                'title' => 'Test Task',
                'description' => 'Test Description',
                'due_date' => '2026-07-20 18:00:00',
                'priority' => 'высокий',
                'category' => 'Работа',
                'status' => 'не выполнена'
        ];

        $id = $this->model->create($data);
        $this->assertIsInt($id);
        $this->assertGreaterThan(0, $id);
    }

    public function testGetTask() {
        $task = $this->model->getById(1);
        $this->assertIsArray($task);
        $this->assertArrayHasKey('id', $task);
        $this->assertArrayHasKey('title', $task);
    }

    public function testUpdateTask() {
        $data = [
                'title' => 'Updated Task',
                'description' => 'Updated Description',
                'due_date' => '2026-07-25 18:00:00',
                'priority' => 'средний',
                'status' => 'выполнена'
        ];

        $result = $this->model->update(1, $data);
        $this->assertTrue($result);

        $updated = $this->model->getById(1);
        $this->assertEquals('Updated Task', $updated['title']);
    }

    public function testDeleteTask() {
        $result = $this->model->delete(1);
        $this->assertTrue($result);

        $task = $this->model->getById(1);
        $this->assertFalse($task);
    }

    public function testGetAllTasksWithPagination() {
        $tasks = $this->model->getAll(1, 5);
        $this->assertIsArray($tasks);
        $this->assertLessThanOrEqual(5, count($tasks));
    }

    public function testSearchTasks() {
        $tasks = $this->model->getAll(1, 10, 'Задача');
        $this->assertIsArray($tasks);

        foreach ($tasks as $task) {
            $this->assertStringContainsString('Задача', $task['title']);
        }
    }
}