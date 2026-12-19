<?php
require_once __DIR__ . '/log_specialty.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Спеціальності</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Спеціальності · Фільтрація</h1>
<form method="GET" action="specialty.php">
    <input type="hidden" name="type" value="filter">
    <label>Код спеціальності
        <input name="id_specialty" type="text" value="<?= h($id_specialty) ?>" maxlength="3">
    </label>
    <label>Назва
        <input name="name" type="text" value="<?= h($name) ?>" maxlength="200">
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="specialty.php">Скинути фільтри</a>
</form></main>
</body></html>
