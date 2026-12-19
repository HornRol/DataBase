<?php
require_once __DIR__ . '/helper_logs.php';

$record = [];
$messages = take_flash();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'create');
$editing = $action === 'edit';
$creating = $action === 'create';

require_once __DIR__ . '/log_edit.php';
require_once __DIR__ . '/log_create.php';

$title = $editing ? 'Редагування студента' : 'Створення студента';
?>
<!DOCTYPE html>
<html lang="uk">
    <head>
        <meta charset="UTF-8">
        <title><?= h($title) ?></title>
        <style>main{max-width:520px;margin:auto}label{display:grid;margin:10px 0}input,textarea,button{padding:7px}</style>
    </head>
    <body>
        <main class="panel">

            <h1><?= $editing ? 'Редагування студента №'.(int)$id : 'Новий студент' ?></h1>

            <?php message_out($messages); ?>

            <form method="post" action="create.php">

                <?= csrf_field() ?>

                <input type="hidden" name="type" value="<?= $editing ? 'edit' : 'create' ?>">

                <?php if ($editing): ?>
                <input type="hidden" name="id_student[]" value="<?= (int)$id ?>">
                <?php endif; ?>

                <label>Прізвище<input name="last_name" required maxlength="30" value="<?= h($record['last_name'] ?? '') ?>"></label>
                
                <label>Ім’я<input name="first_name" required maxlength="20" value="<?= h($record['first_name'] ?? '') ?>"></label>

                <label>По батькові<input name="patronymic" maxlength="30" value="<?= h($record['patronymic'] ?? '') ?>"></label>

                <label>Дата народження<input type="date" name="birth_date" value="<?= h($record['birth_date'] ?? '') ?>"></label>

                <label>Телефон<input type="tel" name="phone" required value="<?= h($record['phone'] ?? '') ?>"></label>

                <label>Email<input type="email" name="email" maxlength="150" value="<?= h($record['email'] ?? '') ?>"></label>

                <label>Статус
                    <select name="status" required>
                        <option value="">Оберіть значення</option>
                        <?= unique('status', $record['status'] ?? '') ?>
                    </select>
                </label>

                <label>Група
                    <select name="group_name" required>
                        <option value="">Оберіть значення</option>
                        <?= unique('group_name', $record['group_name'] ?? '') ?>
                    </select>
                </label>
                    
                <label>Опис<textarea name="description" rows="3"><?= h($record['description'] ?? '') ?></textarea></label>

                <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Створити' ?></button>

                <a href="student.php">Скасувати</a>

            </form>
        </main>
    </body>
</html>