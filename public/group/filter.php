<?php
require_once __DIR__ . '/log_group.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Групи</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Групи · Фільтрація</h1>
<form method="GET" action="group.php">
    <input type="hidden" name="type" value="filter">
    <label>Назва групи
        <input name="group_name" type="text" value="<?= h($group_name) ?>" maxlength="10">
    </label>
    <label>Код спеціальності
        <select name="id_specialty">
            <option value="">Усі</option>
            <?= unique('ID_specialty', $id_specialty) ?>
        </select>
    </label>
    <label>Рік вступу
        <input name="enrollment_year" type="number" value="<?= h($enrollment_year) ?>">
    </label>
    <label>Коментар
        <input name="comment" type="text" value="<?= h($comment) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="group.php">Скинути фільтри</a>
</form></main>
</body></html>
