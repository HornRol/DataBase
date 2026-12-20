<?php
require_once __DIR__ . '/../table/log_schedule.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Розклад</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/schedule.php" aria-label="Закрити">×</a>
<h1>Розклад · Фільтрація</h1>
<form method="GET" action="../table/schedule.php">
    <input type="hidden" name="type" value="filter">
    <label>ID
        <input name="id_schedule" type="number" value="<?= h($id_schedule) ?>">
    </label>
    <label>Група
        <select name="name_group">
            <option value="">Усі</option>
            <?= unique('name_group', $name_group, true) ?>
        </select>
    </label>
    <label>Предмет
        <select name="subject_code">
            <option value="">Усі</option>
            <?= unique('subject_code', $subject_code, true) ?>
        </select>
    </label>
    <label>Викладач
        <select name="id_teacher">
            <option value="">Усі</option>
            <?= unique('ID_teacher', $id_teacher, true) ?>
        </select>
    </label>
    <label>Дата заняття
        <input name="lesson_date" type="date" value="<?= h($lesson_date) ?>">
    </label>
    <label>Час заняття
        <input name="lesson_time" type="time" value="<?= h($lesson_time) ?>" step="1">
    </label>
    <label>Тип заняття
        <input name="lesson_type" type="text" value="<?= h($lesson_type) ?>" maxlength="30">
    </label>
    <label>Аудиторія
        <input name="classroom" type="text" value="<?= h($classroom) ?>" maxlength="50">
    </label>
    <label>Посилання
        <input name="link" type="text" value="<?= h($link) ?>" maxlength="500">
    </label>
    <label>Статус
        <input name="status" type="text" value="<?= h($status) ?>" maxlength="30">
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="../table/schedule.php">Скинути фільтри</a>
</form></main>
</body></html>
