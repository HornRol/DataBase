<?php
require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Групи</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/group.php" aria-label="Закрити">×</a>
<h1>Групи · <?= $editing ? 'Редагування' : 'Створення' ?></h1>
<?php message_out($messages); ?>
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="old_group[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Назва групи
        <input name="group_name" type="text" value="<?= h($record['group_name'] ?? '') ?>" required maxlength="10" <?= $editing ? 'readonly' : '' ?>>
    </label>
    <label>Спеціальність
        <select name="ID_specialty" required>
            <option value="">Оберіть значення</option>
            <?= unique('ID_specialty', $record['ID_specialty'] ?? '') ?>
        </select>
    </label>
    <label>Рік вступу
        <input name="enrollment_year" type="number" value="<?= h($record['enrollment_year'] ?? '') ?>" required>
    </label>
    <label>Коментар
        <textarea name="comment" rows="3"><?= h($record['comment'] ?? '') ?></textarea>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/group.php">Скасувати</a>
</form></main>
</body></html>
