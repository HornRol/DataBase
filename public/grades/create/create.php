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
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="id_grade[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Запис відвідування
        <select name="ID_attendance" required>
            <option value="">Оберіть значення</option>
            <?= unique('ID_attendance', $record['ID_attendance'] ?? '') ?>
        </select>
    </label>
    <label>Бал
        <input name="score" type="number" value="<?= h($record['score'] ?? '') ?>" required min="0" max="100" step="0.01">
    </label>
    <label>Тип оцінки
        <input name="grade_type" type="text" value="<?= h($record['grade_type'] ?? '') ?>" required maxlength="30">
    </label>
    <label>Дата й час оновлення
        <input name="updated_at" type="datetime-local" value="<?= h(str_replace(' ', 'T', $record['updated_at'] ?? '')) ?>" step="1">
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/grades.php">Скасувати</a>
</form></main>
</body></html>
