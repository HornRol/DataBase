<?php
require_once __DIR__ . '/log_grades.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Оцінки</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Оцінки · Фільтрація</h1>
<form method="GET" action="grades.php">
    <input type="hidden" name="type" value="filter">
    <label>ID
        <input name="id_grade" type="number" value="<?= h($id_grade) ?>">
    </label>
    <label>Запис відвідування
        <select name="id_attendance">
            <option value="">Усі</option>
            <?= unique('ID_attendance', $id_attendance) ?>
        </select>
    </label>
    <label>Бал
        <input name="score" type="number" value="<?= h($score) ?>" min="0" max="100" step="0.01">
    </label>
    <label>Тип оцінки
        <input name="grade_type" type="text" value="<?= h($grade_type) ?>" maxlength="30">
    </label>
    <label>Дата й час оновлення
        <input name="updated_at" type="datetime-local" value="<?= h(str_replace(' ', 'T', $updated_at)) ?>" step="1">
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="grades.php">Скинути фільтри</a>
</form></main>
</body></html>
