<?php
require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Студенти</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
<a class="close" href="../table/student.php" aria-label="Закрити">×</a>
<h1>Студенти · <?= $editing ? 'Редагування' : 'Створення' ?></h1>
<?php message_out($messages); ?>
<?php if (http_response_code() === 404): ?>
    <a href="../table/student.php">Повернутися до таблиці</a>
<?php else: ?>
<form method="post" action="create.php">
    <?= csrf_field() ?>
    <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">
    <?php if ($editing): ?>
        <input type="hidden" name="id_student[]" value="<?= h((string)$id) ?>">
    <?php endif; ?>
    <label>Прізвище
        <input name="last_name" type="text" value="<?= h($record['last_name'] ?? '') ?>" required maxlength="30">
        <?php message_out($messages, 'last_name'); ?>
    </label>
    <label>Ім’я
        <input name="first_name" type="text" value="<?= h($record['first_name'] ?? '') ?>" required maxlength="20">
        <?php message_out($messages, 'first_name'); ?>
    </label>
    <label>По батькові
        <input name="patronymic" type="text" value="<?= h($record['patronymic'] ?? '') ?>" maxlength="30">
        <?php message_out($messages, 'patronymic'); ?>
    </label>
    <label>Дата народження
        <input name="birth_date" type="date" value="<?= h($record['birth_date'] ?? '') ?>">
        <?php message_out($messages, 'birth_date'); ?>
    </label>
    <label>Телефон
        <input name="phone" type="tel" value="<?= h($record['phone'] ?? '') ?>" maxlength="20">
        <?php message_out($messages, 'phone'); ?>
    </label>
    <label>Електронна пошта
        <input name="email" type="email" value="<?= h($record['email'] ?? '') ?>" maxlength="50">
        <?php message_out($messages, 'email'); ?>
    </label>
    <label>Статус
        <select name="status" required>
            <option value="">Оберіть значення</option>
            <?= unique('status', $record['status'] ?? '') ?>
        </select>
        <?php message_out($messages, 'status'); ?>
    </label>
    <label>Назва групи
        <select name="group_name" required>
            <option value="">Оберіть значення</option>
            <?= unique('group_name', $record['group_name'] ?? '') ?>
        </select>
        <?php message_out($messages, 'group_name'); ?>
    </label>
    <label>Опис
        <textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea>
        <?php message_out($messages, 'description'); ?>
    </label>
    <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>
    <a href="../table/student.php">Скасувати</a>
</form>
<?php endif; ?>
</main>
</body></html>
