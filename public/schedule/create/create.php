<?php
require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Розклад</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/schedule.php" aria-label="Закрити">×</a>
<h1>Розклад · <?= $editing ? 'Редагування' : 'Створення' ?></h1>
<?php message_out($messages); ?>
<?php if (http_response_code() === 404): ?>
    <a href="../table/schedule.php">Повернутися до таблиці</a>
<?php else: ?>
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="id_schedule[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Група
        <select name="name_group" required>
            <option value="">Оберіть значення</option>
            <?= unique('name_group', $record['name_group'] ?? '') ?>
        </select>
        <?php message_out($messages, 'name_group'); ?>
    </label>
    <label>Предмет
        <select name="subject_code" required>
            <option value="">Оберіть значення</option>
            <?= unique('subject_code', $record['subject_code'] ?? '') ?>
        </select>
        <?php message_out($messages, 'subject_code'); ?>
    </label>
    <label>Викладач
        <select name="ID_teacher" required>
            <option value="">Оберіть значення</option>
            <?= unique('ID_teacher', $record['ID_teacher'] ?? '') ?>
        </select>
        <?php message_out($messages, 'ID_teacher'); ?>
    </label>
    <label>Дата заняття
        <input name="lesson_date" type="date" value="<?= h($record['lesson_date'] ?? '') ?>" required>
        <?php message_out($messages, 'lesson_date'); ?>
    </label>
    <label>Час заняття
        <input name="lesson_time" type="time" value="<?= h($record['lesson_time'] ?? '') ?>" required step="1">
        <?php message_out($messages, 'lesson_time'); ?>
    </label>
    <label>Тип заняття
        <input name="lesson_type" type="text" value="<?= h($record['lesson_type'] ?? '') ?>" required maxlength="30">
        <?php message_out($messages, 'lesson_type'); ?>
    </label>
    <label>Аудиторія
        <input name="classroom" type="text" value="<?= h($record['classroom'] ?? '') ?>" maxlength="50">
        <?php message_out($messages, 'classroom'); ?>
    </label>
    <label>Посилання
        <input name="link" type="url" value="<?= h($record['link'] ?? '') ?>" maxlength="500">
        <?php message_out($messages, 'link'); ?>
    </label>
    <label>Статус
        <input name="status" type="text" value="<?= h($record['status'] ?? '') ?>" required maxlength="30">
        <?php message_out($messages, 'status'); ?>
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
        <?php message_out($messages, 'description'); ?>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/schedule.php">Скасувати</a>
</form>
<?php endif; ?>
</main>
</body></html>
