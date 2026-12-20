<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_attendance.php';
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
    <?php require_once __DIR__ . '/../../../src/views/header.php'; ?>

    <main>
    <div class="toolbar">
    <h1>Відвідуваність</h1>

    <a href="../filter/filter.php">Фільтрація</a>
    </div>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['ID_attendance']) ?> · <?= h((string)$row['student_name']) ?> · <?= h((string)$row['lesson_name']) ?> · <?= h((string)$row['presence_name']) ?></li>
        <?php endforeach; ?></ul>

        <p>Цю дію неможливо скасувати. За наявності оцінок видалення буде скасоване.</p>

        <form method="POST" action="attendance.php">

            <?= csrf_field() ?>
            <input type="hidden" name="confirmation" value="<?= h($confirmation) ?>">

            <a href="attendance.php">Скасувати</a>
            <button class="danger" name="type" value="delete">Підтвердити видалення</button>

        </form>
    </dialog>

    <?php else: ?>
    <form id="selection" method="GET" action="attendance.php">
    <table>
    <tr>
        <th>Вибір</th>
        <th>№</th>
        <th>Студент</th>
        <th>Заняття</th>
        <th>Присутність</th>
        <th>Опис</th>
    </tr>

    <?php if (empty($attendance)): ?>

        <tr>
            <td colspan="6">Записів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($attendance as $i => $row): ?>

            <tr>
                <td><input type="checkbox" id="row-<?= $i ?>" name="selected_id[]" value="<?= h((string)$row['ID_attendance']) ?>"></td>

                <td><label for="row-<?= $i ?>" title="ID: <?= h((string)$row['ID_attendance']) ?>"><?= ($page - 1) * $attendance_list + $i + 1 ?></label></td>
                <?php foreach (['student_name', 'lesson_name', 'presence_name', 'description'] as $field): ?>
                    <td><label for="row-<?= $i ?>"><?= h((string)($row[$field] ?? '')) ?></label></td>
                <?php endforeach; ?>
            </tr>

        <?php endforeach; ?>

    <?php endif; ?> 

    </table>
    </form>

    <?php require __DIR__ . '/../../../src/views/footer.php'; ?>
    <?php endif; ?>
    </main>
</body></html>
