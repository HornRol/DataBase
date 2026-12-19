<?php
require_once __DIR__ . '/log_subject.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Предмети</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Предмети · Фільтрація</h1>
<form method="GET" action="subject.php">
    <input type="hidden" name="type" value="filter">
    <label>Код предмета
        <input name="id_subject" type="text" value="<?= h($id_subject) ?>" maxlength="6">
    </label>
    <label>Назва
        <input name="name" type="text" value="<?= h($name) ?>" maxlength="150">
    </label>
    <label>Загальна кількість годин
        <input name="total_hours" type="number" value="<?= h($total_hours) ?>">
    </label>
    <label>Форма контролю
        <input name="assessment_type" type="text" value="<?= h($assessment_type) ?>" maxlength="50">
    </label>
    <label>Курс
        <input name="course_year" type="number" value="<?= h($course_year) ?>">
    </label>
    <label>Семестр
        <input name="semester" type="number" value="<?= h($semester) ?>">
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="subject.php">Скинути фільтри</a>
</form></main>
</body></html>
