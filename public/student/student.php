<?php
require_once __DIR__ . '/helper_logs.php';

$student_list = 50;
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'start');

require_once __DIR__ . '/log_delete.php';
if (!$show_delete) {
    require_once __DIR__ . '/log_student.php';
} else {
    $messages = take_flash();
}

$title = 'Таблиця студенти';
?>
 
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Список студентів</title>
<style>td label{display:block;min-height:1.2em}tr:has(:checked){background:#d4eaff}dialog{max-height:75vh;overflow:auto}</style></head>
<body>
    <?php require_once __DIR__ . '/../../src/views/header.php'; ?>

    <h1>Студенти</h1>

    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибраних студентів (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li>№<?= h((int)$row['ID_student']) ?> · <?= h($row['last_name'].' '.$row['first_name'].' · '.$row['group_name']) ?></li>
        <?php endforeach; ?></ul>

        <p>Цю дію неможливо скасувати. Каскадне видалення також зачепить пов’язані записи.</p>

        <form method="POST" action="student.php">

            <?= csrf_field() ?>
            <input type="hidden" name="confirmation" value="<?= h($confirmation) ?>">

            <a href="student.php">Скасувати</a>
            <button class="danger" name="type" value="delete">Підтвердити видалення</button>

        </form>
    </dialog>

    <?php else: ?>
    <form id="student" method="GET" action="student.php">
    <table border="1" cellpadding="8">
    <tr>
        <th>Вибір</th>
        <th>ID</th>
        <th>Прізвище</th>
        <th>Ім'я</th>
        <th>По батькові</th>
        <th>Дата народження</th>
        <th>Телефон</th>
        <th>Email</th>
        <th>Статус</th>
        <th>Група</th>
        <th>Опис</th>
    </tr>

    <?php if (empty($students)): ?>

        <tr>
            <td colspan="11">Студентів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($students as $student): ?>

            <tr>
                <td><input type="checkbox" id="student-<?= h((int)$student['ID_student']) ?>" name="selected_id[]" value="<?= h((int)$student['ID_student']) ?>"></td>

                <?php foreach (['ID_student','last_name','first_name','patronymic','birth_date','phone','email','status','group_name','description'] as $field): ?>
                
                <td class="selectable-cell">
                    <label for="student-<?= h((int)$student['ID_student']) ?>"><?= h((string)($student[$field] ?? '')) ?></label>
                </td>

                <?php endforeach; ?>
            </tr>

        <?php endforeach; ?>

    <?php endif; ?> 

    </table>
    </form>

    <?php require __DIR__ . '/../../src/views/footer.php'; ?>
    <?php endif; ?>
</body></html>
