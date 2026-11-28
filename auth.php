<?php
// Настройки подключения к базе данных
$host = 'localhost';
$dbname = 'test_auth';
$username = 'root';
$password = '';

// Подключаемся к базе
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

/**
 * СТАНДАРТНЫЙ МЕТОД СОЗДАНИЯ СТРОКИ
 * Это универсальная функция. Ты передаешь ей имя таблицы и массив данных,
 * а она сама создает нужный SQL запрос и добавляет строку.
 */
function createRow($pdo, $table, $data) {
    // Собираем названия колонок: login, password, email
    $columns = implode(', ', array_keys($data));
    
    // Делаем заглушки для безопасной вставки: :login, :password, :email
    $placeholders = ':' . implode(', :', array_keys($data));
    
    // Формируем итоговый SQL запрос
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    
    // Готовим и выполняем
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($data);
}

/**
 * ФУНКЦИЯ РЕГИСТРАЦИИ
 * Теперь она использует наш стандартный метод createRow.
 */
function registerUser($pdo, $login, $plainPassword, $email) {
    // Хэшируем пароль (соль добавляется автоматически)
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

    // Собираем данные для вставки в базу
    $userData = [
        'login' => $login,
        'password' => $hashedPassword,
        'email' => $email
    ];

    // Вызываем стандартный метод и передаем ему таблицу 'users'
    return createRow($pdo, 'users', $userData);
}

/**
 * ФУНКЦИЯ ВХОДА
 * (Осталась почти без изменений)
 */
function loginUser($pdo, $login, $plainPassword) {
    $sql = "SELECT id, login, password FROM users WHERE login = :login";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':login' => $login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($plainPassword, $user['password'])) {
        return true;
    }
    return false;
}
?>