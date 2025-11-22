<?php include 'header.php'; ?> <h2>🎮 Анкета геймера</h2>

<form action="process.php" method="POST">
    <label>Ваше ім'я</label>
    <input type="text" name="username" required>

    <label>Ваш Email</label>
    <input type="email" name="useremail" required>

    <label>1. Улюблений жанр</label>
    <select name="genre">
        <option value="RPG">RPG</option>
        <option value="Shooter">Shooter</option>
        <option value="Strategy">Strategy</option>
        <option value="Soulslike">Soulslike</option>
    </select>

    <label>2. Годин на тиждень</label>
    <input type="text" name="hours" placeholder="10">

    <label>3. Улюблена гра</label>
    <input type="text" name="fav_game" required>

    <button type="submit">Надіслати</button>
</form>

<?php include 'footer.php'; ?> ```

