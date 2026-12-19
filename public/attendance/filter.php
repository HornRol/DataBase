<?php
require_once __DIR__ . '/log_attendance.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Відвідуваність</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Відвідуваність · Фільтрація</h1>
<form method="GET" action="attendance.php">
    <input type="hidden" name="type" value="filter">
    <label>ID
        <input name="id_attendance" type="number" value="<?= h($id_attendance) ?>">
    </label>
    <label>Студент
        <select name="id_student">
            <option value="">Усі</option>
            <?= unique('ID_student', $id_student) ?>
        </select>
    </label>
    <label>Заняття
        <select name="id_schedule">
            <option value="">Усі</option>
            <?= unique('ID_schedule', $id_schedule) ?>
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
    <a href="attendance.php">Скинути фільтри</a>
</form></main>
</body></html>
