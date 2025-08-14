<?php
$host = "localhost";
$db = "blog";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);

function loadData($url, $table, $pdo)
{
    $json = file_get_contents($url);
    $data = json_decode($json, true);

    if ($table === 'posts') {
        $stmt = $pdo->prepare("INSERT INTO posts (id, user_id, title, body) VALUES (?, ?, ?, ?)");
        foreach ($data as $row) {
            $stmt->execute([$row['id'], $row['userId'], $row['title'], $row['body']]);
        }
    }

    if ($table === 'comments') {
        $stmt = $pdo->prepare("INSERT INTO comments (id, post_id, name, email, body) VALUES (?, ?, ?, ?, ?)");
        foreach ($data as $row) {
            $stmt->execute([$row['id'], $row['postId'], $row['name'], $row['email'], $row['body']]);
        }
    }

    return count($data);
}

$postCount = loadData("https://jsonplaceholder.typicode.com/posts", "posts", $pdo);
$commentCount = loadData("https://jsonplaceholder.typicode.com/comments", "comments", $pdo);

echo "Загружено {$postCount} записей и {$commentCount} комментариев\n";
