<?php
require_once __DIR__ . '/../table/log_specialty.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Спеціальності</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/specialty.php" aria-label="Закрити">×</a>
<h1>Спеціальності · Фільтрація</h1>
<form method="GET" action="../table/specialty.php">
    <input type="hidden" name="type" value="filter">
    <label>Спеціальність
        <select name="id_specialty">
            <option value="">Усі</option>
            <?= unique('ID_specialty', $id_specialty) ?>
        </select>
    </label>
    <label>Код спеціальності
        <input name="specialty_code" type="text" value="<?= h($specialty_code) ?>" maxlength="3">
    </label>
    <label>Назва
        <input name="name" type="text" value="<?= h($name) ?>" maxlength="200">
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="../table/specialty.php">Скинути фільтри</a>
</form></main>
</body></html>
