<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_schedule.php';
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
    <?php require_once __DIR__ . '/../../../src/views/header.php'; ?>

    <main>
    <div class="toolbar">
    <h1>Розклад</h1>

    <a href="../filter/filter.php">Фільтрація</a>
    </div>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['group_label']) ?> · <?= h((string)$row['subject_name']) ?> · <?= h((string)$row['teacher_name']) ?> · <?= h((string)$row['lesson_date']) ?> · <?= h((string)$row['lesson_time']) ?></li>
        <?php endforeach; ?></ul>

        <p>Цю дію неможливо скасувати. Також видаляються відвідування та оцінки цих занять.</p>

        <form method="POST" action="schedule.php">

            <?= csrf_field() ?>
            <input type="hidden" name="confirmation" value="<?= h($confirmation) ?>">

            <a href="schedule.php">Скасувати</a>
            <button class="danger" name="type" value="delete">Підтвердити видалення</button>

        </form>
    </dialog>

    <?php else: ?>
    <form id="selection" method="GET" action="schedule.php">
    <table>
    <tr>
        <th>Вибір</th>
        <th>№</th>
        <th>Група</th>
        <th>Предмет</th>
        <th>Викладач</th>
        <th>Дата заняття</th>
        <th>Час заняття</th>
        <th>Тип заняття</th>
        <th>Аудиторія</th>
        <th>Посилання</th>
        <th>Статус</th>
        <th>Опис</th>
    </tr>

    <?php if (empty($schedules)): ?>

        <tr>
            <td colspan="12">Записів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($schedules as $i => $schedule): ?>

            <tr>
                <td><input type="checkbox" id="row-<?= $i ?>" name="selected_id[]" value="<?= h((string)$schedule['ID_schedule']) ?>"></td>

                <td><label for="row-<?= $i ?>" title="ID: <?= h((string)$schedule['ID_schedule']) ?>"><?= ($page - 1) * $schedule_list + $i + 1 ?></label></td>
                <?php foreach (['group_label', 'subject_name', 'teacher_name', 'lesson_date', 'lesson_time', 'lesson_type', 'classroom', 'link', 'status', 'description'] as $field): ?>
                    <td><label for="row-<?= $i ?>"><?= h((string)($schedule[$field] ?? '')) ?></label></td>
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
