<?php
require_once __DIR__ . '/../table/log_lecturer.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Викладачі</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/lecturer.php" aria-label="Закрити">×</a>
<h1>Викладачі · Фільтрація</h1>
<form method="GET" action="../table/lecturer.php">
    <input type="hidden" name="type" value="filter">
    <label>ID
        <input name="id_teacher" type="number" value="<?= h($id_teacher) ?>">
    </label>
    <label>Прізвище
        <input name="last_name" type="text" value="<?= h($last_name) ?>" maxlength="100">
    </label>
    <label>Ім’я
        <input name="first_name" type="text" value="<?= h($first_name) ?>" maxlength="100">
    </label>
    <label>По батькові
        <input name="patronymic" type="text" value="<?= h($patronymic) ?>" maxlength="100">
    </label>
    <label>Дата народження
        <input name="birth_date" type="date" value="<?= h($birth_date) ?>">
    </label>
    <label>Телефон
        <input name="phone" type="text" value="<?= h($phone) ?>" maxlength="20">
    </label>
    <label>Електронна пошта
        <input name="email" type="text" value="<?= h($email) ?>" maxlength="150">
    </label>
    <label>Посада
        <input name="position" type="text" value="<?= h($position) ?>" maxlength="100">
    </label>
    <label>Департамент
        <select name="id_department">
            <option value="">Усі</option>
            <?= unique('ID_department', $id_department, true) ?>
        </select>
    </label>
    <label>Статус
        <input name="status" type="text" value="<?= h($status) ?>" maxlength="30">
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="../table/lecturer.php">Скинути фільтри</a>
</form></main>
</body></html>
