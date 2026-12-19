<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_schedule.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Розклад</title>
<style>td label{display:block;min-height:1.2em}tr:has(:checked){background:#d4eaff}dialog{max-height:75vh;overflow:auto}</style></head>
<body>
    <?php require_once __DIR__ . '/../../src/views/header.php'; ?>

    <h1>Розклад</h1>

    <a href="filter.php">Фільтрація</a>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['ID_schedule']) ?> · <?= h((string)$row['name_group']) ?> · <?= h((string)$row['subject_code']) ?> · <?= h((string)$row['ID_teacher']) ?></li>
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
    <table border="1" cellpadding="8">
    <tr>
        <th>Вибір</th>
        <th>ID</th>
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

                <?php foreach (['ID_schedule', 'name_group', 'subject_code', 'ID_teacher', 'lesson_date', 'lesson_time', 'lesson_type', 'classroom', 'link', 'status', 'description'] as $field): ?>
                    <td><label for="row-<?= $i ?>"><?= h((string)($schedule[$field] ?? '')) ?></label></td>
                <?php endforeach; ?>
            </tr>

        <?php endforeach; ?>

    <?php endif; ?> 

    </table>
    </form>

    <?php require __DIR__ . '/../../src/views/footer.php'; ?>
    <?php endif; ?>
</body></html>
