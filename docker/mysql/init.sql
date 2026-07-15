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
);

-- Insert sample data
INSERT INTO tasks (title, description, due_date, create_date, priority, category, status) VALUES
('Завершить проект', 'Завершить разработку REST API', '2026-07-20 18:00:00', '2026-07-15 10:00:00', 'высокий', 'Работа', 'не выполнена'),
('Купить продукты', 'Купить продукты на неделю', '2026-07-16 19:00:00', '2026-07-15 08:00:00', 'средний', 'Дом', 'не выполнена'),
('Почитать книгу', 'Прочитать 50 страниц', '2026-07-17 22:00:00', '2026-07-15 09:00:00', 'низкий', 'Личное', 'не выполнена');