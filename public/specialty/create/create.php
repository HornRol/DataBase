<?php
require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Спеціальності</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/specialty.php" aria-label="Закрити">×</a>
<h1>Спеціальності · <?= $editing ? 'Редагування' : 'Створення' ?></h1>
<?php message_out($messages); ?>
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="id_specialty[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Код спеціальності
        <input name="ID_specialty" type="text" value="<?= h($record['ID_specialty'] ?? '') ?>" required maxlength="3" <?= $editing ? 'readonly' : '' ?>>
    </label>
    <label>Назва
        <input name="name" type="text" value="<?= h($record['name'] ?? '') ?>" required maxlength="200">
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/specialty.php">Скасувати</a>
</form></main>
</body></html>
