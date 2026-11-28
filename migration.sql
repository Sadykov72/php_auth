-- Удаляем таблицу, если она уже была (чтобы не было ошибок при повторном запуске)
DROP TABLE IF EXISTS users;

-- Создаем таблицу с новыми полями
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);