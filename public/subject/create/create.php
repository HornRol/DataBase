<?php
require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Предмети</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/subject.php" aria-label="Закрити">×</a>
<h1>Предмети · <?= $editing ? 'Редагування' : 'Створення' ?></h1>
<?php message_out($messages); ?>
<?php if (http_response_code() === 404): ?>
    <a href="../table/subject.php">Повернутися до таблиці</a>
<?php else: ?>
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="id_subject[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Код предмета
        <input name="ID_subject" type="text" value="<?= h($record['ID_subject'] ?? '') ?>" required maxlength="6" <?= $editing ? 'readonly' : '' ?>>
        <?php message_out($messages, 'ID_subject'); ?>
    </label>
    <label>Назва
        <input name="name" type="text" value="<?= h($record['name'] ?? '') ?>" required maxlength="150">
        <?php message_out($messages, 'name'); ?>
    </label>
    <label>Загальна кількість годин
        <input name="total_hours" type="number" value="<?= h($record['total_hours'] ?? '') ?>">
        <?php message_out($messages, 'total_hours'); ?>
    </label>
    <label>Форма контролю
        <input name="assessment_type" type="text" value="<?= h($record['assessment_type'] ?? '') ?>" maxlength="50">
        <?php message_out($messages, 'assessment_type'); ?>
    </label>
    <label>Курс
        <input name="course_year" type="number" value="<?= h($record['course_year'] ?? '') ?>">
        <?php message_out($messages, 'course_year'); ?>
    </label>
    <label>Семестр
        <input name="semester" type="number" value="<?= h($record['semester'] ?? '') ?>">
        <?php message_out($messages, 'semester'); ?>
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
        <?php message_out($messages, 'description'); ?>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/subject.php">Скасувати</a>
</form>
<?php endif; ?>
</main>
</body></html>
