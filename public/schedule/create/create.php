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
    </label>
    <label>Предмет
        <select name="subject_code" required>
            <option value="">Оберіть значення</option>
            <?= unique('subject_code', $record['subject_code'] ?? '') ?>
        </select>
    </label>
    <label>Викладач
        <select name="ID_teacher" required>
            <option value="">Оберіть значення</option>
            <?= unique('ID_teacher', $record['ID_teacher'] ?? '') ?>
        </select>
    </label>
    <label>Дата заняття
        <input name="lesson_date" type="date" value="<?= h($record['lesson_date'] ?? '') ?>" required>
    </label>
    <label>Час заняття
        <input name="lesson_time" type="time" value="<?= h($record['lesson_time'] ?? '') ?>" required step="1">
    </label>
    <label>Тип заняття
        <input name="lesson_type" type="text" value="<?= h($record['lesson_type'] ?? '') ?>" required maxlength="30">
    </label>
    <label>Аудиторія
        <input name="classroom" type="text" value="<?= h($record['classroom'] ?? '') ?>" maxlength="50">
    </label>
    <label>Посилання
        <input name="link" type="url" value="<?= h($record['link'] ?? '') ?>" maxlength="500">
    </label>
    <label>Статус
        <input name="status" type="text" value="<?= h($record['status'] ?? '') ?>" required maxlength="30">
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/schedule.php">Скасувати</a>
</form></main>
</body></html>
