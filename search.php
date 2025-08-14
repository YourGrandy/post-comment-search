<?php
$host = "localhost";
$db = "blog";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

$query = "";
$results = [];

if (isset($_GET['search']) && mb_strlen($_GET['search']) >= 3) {
    $query = trim($_GET['search']);
    $stmt = $pdo->prepare("
        SELECT posts.title, comments.body 
        FROM comments 
        JOIN posts ON comments.post_id = posts.id 
        WHERE comments.body LIKE ?
    ");
    $stmt->execute(["%$query%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Поиск по комментариям</title>
</head>

<body>
    <form method="get">
        <input type="text" name="search" placeholder="Введите минимум 3 символа" value="<?= htmlspecialchars($query) ?>">
        <button type="submit">Найти</button>
    </form>

    <?php if (!empty($results)): ?>
        <h2>Результаты поиска:</h2>
        <ul>
            <?php foreach ($results as $row): ?>
                <li>
                    <strong><?= htmlspecialchars($row['title']) ?></strong><br>
                    <?= htmlspecialchars($row['body']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php elseif ($query && mb_strlen($query) >= 3): ?>
        <p>Ничего не найдено.</p>
    <?php endif; ?>
</body>

</html>