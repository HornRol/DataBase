<?php
require_once __DIR__ . '/log_student.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Студенти</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Студенти · Фільтрація</h1>
<form method="GET" action="student.php">
    <input type="hidden" name="type" value="filter">
    <label>ID
        <input name="id_student" type="number" value="<?= h($id_student > 0 ? (string)$id_student : '') ?>">
    </label>
    <label>Прізвище
        <input name="last_name" type="text" value="<?= h($last_name) ?>" maxlength="30">
    </label>
    <label>Ім’я
        <input name="first_name" type="text" value="<?= h($first_name) ?>" maxlength="20">
    </label>
    <label>По батькові
        <input name="patronymic" type="text" value="<?= h($patronymic) ?>" maxlength="30">
    </label>
    <label>Дата народження
        <input name="birth_date" type="date" value="<?= h($birth_date) ?>">
    </label>
    <label>Телефон
        <input name="phone" type="text" value="<?= h($phone) ?>" maxlength="20">
    </label>
    <label>Електронна пошта
        <input name="email" type="text" value="<?= h($email) ?>" maxlength="50">
    </label>
    <label>Статус
        <select name="status">
            <option value="">Усі</option>
            <?= unique('status', $status) ?>
        </select>
    </label>
    <label>Назва групи
        <select name="group_name">
            <option value="">Усі</option>
            <?= unique('group_name', $group_name) ?>
        </select>
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="student.php">Скинути фільтри</a>
</form></main>
</body></html>
