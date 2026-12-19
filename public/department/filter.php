<?php
require_once __DIR__ . '/log_department.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Департаменти</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Департаменти · Фільтрація</h1>
<form method="GET" action="department.php">
    <input type="hidden" name="type" value="filter">
    <label>ID
        <input name="id_department" type="number" value="<?= h($id_department) ?>">
    </label>
    <label>Назва
        <input name="name" type="text" value="<?= h($name) ?>" maxlength="150">
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="department.php">Скинути фільтри</a>
</form></main>
</body></html>
