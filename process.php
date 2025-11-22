<?php
// Підключаємо файл з налаштуваннями бази
require 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    try {
        // Отримуємо дані з форми
        $name = $_POST['username'];
        $email = $_POST['useremail'];
        $genre = $_POST['genre'];
        $hours = $_POST['hours'];
        $game = $_POST['fav_game'];

        // SQL-запит на вставку даних
        $sql = "INSERT INTO surveys (username, email, genre, hours, fav_game) VALUES (:name, :email, :genre, :hours, :game)";
        
        $stmt = $pdo->prepare($sql);
        
        // Виконуємо запит
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':genre' => $genre,
            ':hours' => $hours,
            ':game' => $game
        ]);

        // Показуємо результат (підключаємо шапку і підвал для краси)
        include 'header.php';
        echo "<div style='text-align:center; margin-top: 50px;'>";
        echo "<h1 style='color:green'>✅ Дані успішно записані в базу!</h1>";
        echo "<p>Дякуємо, <b>$name</b>.</p>";
        echo "<a href='index.php' style='display:inline-block; margin-top:20px; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;'>Заповнити ще раз</a>";
        echo "</div>";
        include 'footer.php';

    } catch (PDOException $e) {
        // Якщо помилка бази даних - виводимо її
        die("Помилка запису в базу: " . $e->getMessage());
    }

} else {
    // Якщо відкрили файл напряму - відправляємо на головну
    header("Location: index.php");
}
?>