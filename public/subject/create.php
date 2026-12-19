<?php
require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><title>Предмети</title>
<style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style></head>
<body>
<main>
<h1>Предмети · <?= $editing ? 'Редагування' : 'Створення' ?></h1>
<?php message_out($messages); ?>
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="id_subject[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Код предмета
        <input name="ID_subject" type="text" value="<?= h($record['ID_subject'] ?? '') ?>" required maxlength="6" <?= $editing ? 'readonly' : '' ?>>
    </label>
    <label>Назва
        <input name="name" type="text" value="<?= h($record['name'] ?? '') ?>" required maxlength="150">
    </label>
    <label>Загальна кількість годин
        <input name="total_hours" type="number" value="<?= h($record['total_hours'] ?? '') ?>">
    </label>
    <label>Форма контролю
        <input name="assessment_type" type="text" value="<?= h($record['assessment_type'] ?? '') ?>" maxlength="50">
    </label>
    <label>Курс
        <input name="course_year" type="number" value="<?= h($record['course_year'] ?? '') ?>">
    </label>
    <label>Семестр
        <input name="semester" type="number" value="<?= h($record['semester'] ?? '') ?>">
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="subject.php">Скасувати</a>
</form></main>
</body></html>
