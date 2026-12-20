<?php
require_once __DIR__ . '/../table/log_specialty_department.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Спеціальності за департаментами</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/specialty_department.php" aria-label="Закрити">×</a>
<h1>Спеціальності за департаментами · Фільтрація</h1>
<form method="GET" action="../table/specialty_department.php">
    <input type="hidden" name="type" value="filter">
    <label>Спеціальність
        <select name="id_specialty">
            <option value="">Усі</option>
            <?= unique('ID_specialty', $id_specialty, true) ?>
        </select>
    </label>
    <label>Департамент
        <select name="id_department">
            <option value="">Усі</option>
            <?= unique('ID_department', $id_department, true) ?>
        </select>
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="../table/specialty_department.php">Скинути фільтри</a>
</form></main>
</body></html>
