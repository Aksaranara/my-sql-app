<?php
header("Content-type: text/html; charset=UTF-8;");

$host   = getenv('DB_HOST')     ?: 'db';
$dbname = getenv('DB_NAME')     ?: 'animedb';
$user   = getenv('DB_USER')     ?: 'root';
$pass   = getenv('DB_PASSWORD') ?: 'secret';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT title, studio, year, genre, episodes FROM anime");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Ошибка подключения: " . htmlspecialchars($e->getMessage()));
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Каталог аниме</title>
</head>
<body>

<h1>Каталог аниме</h1>

<table border="1">
  <tr>
    <th>Название</th>
    <th>Студия</th>
    <th>Год</th>
    <th>Жанр</th>
    <th>Эпизоды</th>
  </tr>
  <?php foreach ($rows as $anime): ?>
  <tr>
    <td><?= htmlspecialchars($anime['title'])    ?></td>
    <td><?= htmlspecialchars($anime['studio'])   ?></td>
    <td><?= htmlspecialchars($anime['year'])     ?></td>
    <td><?= htmlspecialchars($anime['genre'])    ?></td>
    <td><?= htmlspecialchars($anime['episodes']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>
