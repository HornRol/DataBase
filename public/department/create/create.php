<?php
require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Департаменти</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/department.php" aria-label="Закрити">×</a>
<h1>Департаменти · <?= $editing ? 'Редагування' : 'Створення' ?></h1>
<?php message_out($messages); ?>
<?php if (http_response_code() === 404): ?>
    <a href="../table/department.php">Повернутися до таблиці</a>
<?php else: ?>
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="id_department[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Назва
        <input name="name" type="text" value="<?= h($record['name'] ?? '') ?>" required maxlength="150">
        <?php message_out($messages, 'name'); ?>
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
        <?php message_out($messages, 'description'); ?>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/department.php">Скасувати</a>
</form>
<?php endif; ?>
</main>
</body></html>
