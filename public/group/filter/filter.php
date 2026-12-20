<?php
require_once __DIR__ . '/../table/log_group.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Групи</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/group.php" aria-label="Закрити">×</a>
<h1>Групи · Фільтрація</h1>
<form method="GET" action="../table/group.php">
    <input type="hidden" name="type" value="filter">
    <label>Назва групи
        <input name="group_name" type="text" value="<?= h($group_name) ?>" maxlength="10">
    </label>
    <label>Спеціальність
        <select name="id_specialty">
            <option value="">Усі</option>
            <?= unique('ID_specialty', $id_specialty, true) ?>
        </select>
    </label>
    <label>Рік вступу
        <input name="enrollment_year" type="number" value="<?= h($enrollment_year) ?>">
    </label>
    <label>Коментар
        <input name="comment" type="text" value="<?= h($comment) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="../table/group.php">Скинути фільтри</a>
</form></main>
</body></html>
