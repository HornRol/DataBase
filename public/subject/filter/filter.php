<?php
require_once __DIR__ . '/../table/log_subject.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Предмети</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/subject.php" aria-label="Закрити">×</a>
<h1>Предмети · Фільтрація</h1>
<form method="GET" action="../table/subject.php">
    <input type="hidden" name="type" value="filter">
    <label>Предмет
        <select name="id_subject">
            <option value="">Усі</option>
            <?= unique('ID_subject', $id_subject) ?>
        </select>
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
    <a href="../table/subject.php">Скинути фільтри</a>
</form></main>
</body></html>
