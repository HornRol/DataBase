<?php
require_once __DIR__ . '/log_specialty_department.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Спеціальності за департаментами</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Спеціальності за департаментами · Фільтрація</h1>
<form method="GET" action="specialty_department.php">
    <input type="hidden" name="type" value="filter">
    <label>Код спеціальності
        <select name="id_specialty">
            <option value="">Усі</option>
            <?= unique('ID_specialty', $id_specialty) ?>
        </select>
    </label>
    <label>Департамент
        <select name="id_department">
            <option value="">Усі</option>
            <?= unique('ID_department', $id_department) ?>
        </select>
    </label>
    <label>Опис
        <input name="description" type="text" value="<?= h($description) ?>">
    </label>
    <button type="submit">Фільтрувати</button>
    <a href="specialty_department.php">Скинути фільтри</a>
</form></main>
</body></html>
