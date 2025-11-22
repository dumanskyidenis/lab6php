<?php
session_start(); // Починаємо сесію для логіна
require 'db.php'; // Підключаємо базу

// 1. Логіка виходу
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// 2. Логіка входу (Пароль: admin123)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = "Невірний пароль!";
    }
}

// 3. Логіка видалення запису (Бонус 6)
if (isset($_GET['delete_id']) && isset($_SESSION['admin_logged_in'])) {
    $stmt = $pdo->prepare("DELETE FROM surveys WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    header("Location: admin.php"); // Оновлюємо сторінку
    exit;
}

include 'header.php'; 
?>

<h2>🔐 Адмін-панель</h2>

<?php if (!isset($_SESSION['admin_logged_in'])): ?>
    <form method="POST">
        <p>Введіть пароль:</p>
        <input type="password" name="password" required>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <button type="submit">Увійти</button>
    </form>

<?php else: ?>
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <p>Привіт, Адмін!</p>
        <a href="admin.php?logout=1" style="color:red;">Вийти</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Ім'я</th>
            <th>Гра</th>
            <th>Жанр</th>
            <th>Дата</th>
            <th>Дія</th>
        </tr>
        
        <?php
        // Вибірка всіх записів з бази
        $stmt = $pdo->query("SELECT * FROM surveys ORDER BY id DESC");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
            echo "<td>" . htmlspecialchars($row['fav_game']) . "</td>";
            echo "<td>{$row['genre']}</td>";
            echo "<td>{$row['created_at']}</td>";
            // Кнопка видалення
            echo "<td><a href='admin.php?delete_id={$row['id']}' class='del-btn' onclick='return confirm(\"Видалити?\")'>Видалити</a></td>";
            echo "</tr>";
        }
        ?>
    </table>

<?php endif; ?>

<?php include 'footer.php'; ?>