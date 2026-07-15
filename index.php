<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ПРАВИЛЬНЫЕ ПУТИ - используем __DIR__ для корня проекта
define('ROOT_PATH', __DIR__);
define('SRC_PATH', ROOT_PATH . DIRECTORY_SEPARATOR . 'src');

// Подключаем файлы с правильными путями
require_once SRC_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'database.php';
require_once SRC_PATH . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'TaskModel.php';
require_once SRC_PATH . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . 'TaskController.php';

$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

// Убираем GET параметры
$request_uri = strtok($request_uri, '?');

// Проверяем путь
if (strpos($request_uri, '/api/tasks') === 0) {
    $uri = str_replace('/api/tasks', '', $request_uri);
    $uri = trim($uri, '/');
    $task_id = $uri ? (int)$uri : null;

    $controller = new TaskController();

    switch ($request_method) {
        case 'GET':
            if ($task_id) {
                $controller->getTask($task_id);
            } else {
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
                $search = isset($_GET['search']) ? $_GET['search'] : '';
                $sort = isset($_GET['sort']) ? $_GET['sort'] : 'due_date';
                $controller->getTasks($page, $limit, $search, $sort);
            }
            break;
        case 'POST':
            $controller->createTask();
            break;
        case 'PUT':
            if ($task_id) {
                $controller->updateTask($task_id);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Task ID is required']);
            }
            break;
        case 'DELETE':
            if ($task_id) {
                $controller->deleteTask($task_id);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Task ID is required']);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
    }
} else {
    // Если не API - показываем Swagger
    if ($request_uri === '/' || $request_uri === '' || $request_uri === '/index.php') {
        header('Location: test_api.html');
        exit();
    }
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint not found']);
}