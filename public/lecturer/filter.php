<?php
require_once __DIR__ . '/log_lecturer.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Викладачі</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Викладачі · Фільтрація</h1>
<form method="GET" action="lecturer.php">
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
            <?= unique('ID_department', $id_department) ?>
        </select>
    </label>
    <label>Статус
        <input name="status" type="text" value="<?= h($status) ?>" maxlength="30">
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="lecturer.php">Скинути фільтри</a>
</form></main>
</body></html>
