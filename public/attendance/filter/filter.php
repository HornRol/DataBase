<?php
require_once __DIR__ . '/../table/log_attendance.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Відвідуваність</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/attendance.php" aria-label="Закрити">×</a>
<h1>Відвідуваність · Фільтрація</h1>
<form method="GET" action="../table/attendance.php">
    <input type="hidden" name="type" value="filter">
    <label>ID
        <input name="id_attendance" type="number" value="<?= h($id_attendance) ?>">
    </label>
    <label>Студент
        <select name="id_student">
            <option value="">Усі</option>
            <?= unique('ID_student', $id_student, true) ?>
        </select>
    </label>
    <label>Заняття
        <select name="id_schedule">
            <option value="">Усі</option>
            <?= unique('ID_schedule', $id_schedule, true) ?>
        </select>
    </label>
    <label>Присутність
        <select name="is_present">
            <option value="">Усі</option>
            <option value="1" <?= (string)($is_present) === '1' ? 'selected' : '' ?>>Присутній</option>
            <option value="0" <?= (string)($is_present) === '0' ? 'selected' : '' ?>>Відсутній</option>
        </select>
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="../table/attendance.php">Скинути фільтри</a>
</form></main>
</body></html>
