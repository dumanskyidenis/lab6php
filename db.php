<?php
// Налаштування бази даних SQLite
$db_file = __DIR__ . '/database.sqlite';

try {
    // Підключаємось до файлу бази
    $pdo = new PDO("sqlite:" . $db_file);
    // Вмикаємо режим помилок
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Створюємо таблицю, якщо вона ще не існує (Бонус 3)
    $query = "CREATE TABLE IF NOT EXISTS surveys (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL,
        email TEXT NOT NULL,
        genre TEXT,
        hours TEXT,
        fav_game TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($query);

} catch(PDOException $e) {
    die("Помилка підключення до бази: " . $e->getMessage());
}
?>