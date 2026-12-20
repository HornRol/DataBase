<?php
require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Відвідуваність</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/attendance.php" aria-label="Закрити">×</a>
<h1>Відвідуваність · <?= $editing ? 'Редагування' : 'Створення' ?></h1>
<?php message_out($messages); ?>
<?php if (http_response_code() === 404): ?>
    <a href="../table/attendance.php">Повернутися до таблиці</a>
<?php else: ?>
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="id_attendance[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Студент
        <select name="ID_student" required>
            <option value="">Оберіть значення</option>
            <?= unique('ID_student', $record['ID_student'] ?? '') ?>
        </select>
        <?php message_out($messages, 'ID_student'); ?>
    </label>
    <label>Заняття
        <select name="ID_schedule" required>
            <option value="">Оберіть значення</option>
            <?= unique('ID_schedule', $record['ID_schedule'] ?? '') ?>
        </select>
        <?php message_out($messages, 'ID_schedule'); ?>
    </label>
    <label>Присутність
        <select name="is_present" required>
            <option value="">Оберіть значення</option>
            <option value="1" <?= (string)($record['is_present'] ?? '') === '1' ? 'selected' : '' ?>>Присутній</option>
            <option value="0" <?= (string)($record['is_present'] ?? '') === '0' ? 'selected' : '' ?>>Відсутній</option>
        </select>
        <?php message_out($messages, 'is_present'); ?>
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
        <?php message_out($messages, 'description'); ?>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/attendance.php">Скасувати</a>
</form>
<?php endif; ?>
</main>
</body></html>
