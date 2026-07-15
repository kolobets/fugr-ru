-- Создание базы данных
CREATE DATABASE IF NOT EXISTS task_manager;
USE task_manager;

-- Создание таблицы задач
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    due_date DATETIME NOT NULL,
    create_date DATETIME NOT NULL,
    priority ENUM('низкий', 'средний', 'высокий') DEFAULT 'средний',
    category VARCHAR(50) DEFAULT 'Личное',
    status ENUM('выполнена', 'не выполнена') DEFAULT 'не выполнена',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Индексы для оптимизации
CREATE INDEX idx_due_date ON tasks(due_date);
CREATE INDEX idx_create_date ON tasks(create_date);
CREATE INDEX idx_title ON tasks(title);
CREATE INDEX idx_status ON tasks(status);
CREATE INDEX idx_priority ON tasks(priority);

-- Вставка тестовых данных
INSERT INTO tasks (title, description, due_date, create_date, priority, category, status) VALUES
('Завершить проект', 'Завершить разработку REST API для управления задачами', '2026-07-25 18:00:00', '2026-07-15 10:00:00', 'высокий', 'Работа', 'не выполнена'),
('Купить продукты', 'Купить продукты на неделю: молоко, хлеб, яйца, овощи', '2026-07-16 19:00:00', '2026-07-15 08:00:00', 'средний', 'Дом', 'не выполнена'),
('Почитать книгу', 'Прочитать 50 страниц книги "Чистый код"', '2026-07-17 22:00:00', '2026-07-15 09:00:00', 'низкий', 'Личное', 'не выполнена'),
('Создать презентацию', 'Подготовить презентацию для встречи с клиентом', '2026-07-18 14:00:00', '2026-07-15 11:00:00', 'высокий', 'Работа', 'не выполнена'),
('Позвонить маме', 'Позвонить маме и поздравить с днем рождения', '2026-07-16 12:00:00', '2026-07-15 07:00:00', 'высокий', 'Личное', 'не выполнена');