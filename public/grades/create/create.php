<?php
require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Оцінки</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/grades.php" aria-label="Закрити">×</a>
<h1>Оцінки · <?= $editing ? 'Редагування' : 'Створення' ?></h1>
<?php message_out($messages); ?>
<?php if (http_response_code() === 404): ?>
    <a href="../table/grades.php">Повернутися до таблиці</a>
<?php else: ?>
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="id_grade[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Група
        <select name="group_name" required>
            <option value="">Оберіть значення</option>
            <?= unique('group_name', ($record['group_name'] ?? ''), false) ?>
        </select>
        <?php message_out($messages, 'group_name'); ?>
    </label>
    <button type="submit" name="refresh" value="students" formnovalidate>Показати студентів</button>
    <label>Студент
        <select name="ID_student" required>
            <option value="">Оберіть значення</option>
            <?= unique('ID_student', (string)($record['ID_student'] ?? ''), false, ($record['group_name'] ?? '')) ?>
        </select>
        <?php message_out($messages, 'ID_student'); ?>
    </label>
    <button type="submit" name="refresh" value="lessons" formnovalidate>Показати заняття</button>
    <label>Заняття
        <select name="ID_attendance" required>
            <option value="">Оберіть значення</option>
            <?= unique('ID_attendance', (string)($record['ID_attendance'] ?? ''), false, ($record['group_name'] ?? ''), (string)($record['ID_student'] ?? '')) ?>
        </select>
        <?php message_out($messages, 'ID_attendance'); ?>
    </label>
    <label>Бал
        <input name="score" type="number" value="<?= h($record['score'] ?? '') ?>" required min="0" max="100" step="0.01">
        <?php message_out($messages, 'score'); ?>
    </label>
    <label>Тип оцінки
        <input name="grade_type" type="text" value="<?= h($record['grade_type'] ?? '') ?>" required maxlength="30">
        <?php message_out($messages, 'grade_type'); ?>
    </label>
    <label>Дата й час оновлення
        <input name="updated_at" type="datetime-local" value="<?= h(str_replace(' ', 'T', $record['updated_at'] ?? '')) ?>" step="1">
        <?php message_out($messages, 'updated_at'); ?>
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
        <?php message_out($messages, 'description'); ?>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/grades.php">Скасувати</a>
</form>
<?php endif; ?>
</main>
</body></html>
