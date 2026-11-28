<?php
// auth.php — простая авторизация с хэшированием пароля

// Настройки базы данных (если будешь запускать локально, поменяй под себя)
$host = 'localhost';
$dbname = 'test_auth'; // Имя базы данных
$username = 'root';    // Твой логин MySQL
$password = '';        // Твой пароль MySQL

// Подключение к базе через PDO (безопасный способ)
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

/**
 * Функция регистрации
 * Берет пароль, хэширует его (соль внутри) и сохраняет в базу.
 */
function registerUser($pdo, $login, $plainPassword) {
    // 1. Хэшируем пароль. PASSWORD_DEFAULT сейчас использует bcrypt.
    // Соль добавляется автоматически, вручную ничего делать не нужно.
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

    // 2. Готовим SQL запрос (используем подготовленные выражения для защиты от SQL-инъекций)
    $sql = "INSERT INTO users (login, password) VALUES (:login, :password)";
    $stmt = $pdo->prepare($sql);

    // 3. Выполняем, подставляя данные
    return $stmt->execute([
        ':login' => $login,
        ':password' => $hashedPassword
    ]);
}

/**
 * Функция входа (авторизации)
 * Проверяет, совпадает ли введенный пароль с хэшем в базе.
 */
function loginUser($pdo, $login, $plainPassword) {
    // 1. Ищем пользователя по логину
    $sql = "SELECT id, login, password FROM users WHERE login = :login";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':login' => $login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Если пользователь найден, проверяем пароль
    if ($user && password_verify($plainPassword, $user['password'])) {
        // Пароль верный. Можно записать в сессию, что юзер вошел.
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_login'] = $user['login'];
        return true;
    }

    // Пароль неверный или юзер не найден
    return false;
}

// ==========================================
// ПРИМЕР ИСПОЛЬЗОВАНИЯ (можно удалить при загрузке на гитхаб, если хочешь)
// ==========================================
// Раскомментируй, чтобы протестировать локально:

/*
// 1. Сначала создай таблицу в базе (запусти этот SQL один раз):
// CREATE TABLE users (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     login VARCHAR(50) NOT NULL UNIQUE,
//     password VARCHAR(255) NOT NULL
// );

// 2. Регистрация:
registerUser($pdo, 'student', 'my_secret_password');
echo "Пользователь создан!<br>";

// 3. Вход:
if (loginUser($pdo, 'student', 'my_secret_password')) {
    echo "Вход выполнен успешно!";
} else {
    echo "Неверный логин или пароль.";
}
*/
?>