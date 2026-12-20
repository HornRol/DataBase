<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_grades.php';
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
    <?php require_once __DIR__ . '/../../../src/views/header.php'; ?>

    <main>
    <div class="toolbar">
    <h1>Оцінки</h1>

    <a href="../filter/filter.php">Фільтрація</a>
    </div>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['ID_grade']) ?> · <?= h((string)$row['attendance_name']) ?> · <?= h((string)$row['score']) ?> · <?= h((string)$row['grade_type']) ?></li>
        <?php endforeach; ?></ul>

        <p>Цю дію неможливо скасувати. Відвідування збережеться.</p>

        <form method="POST" action="grades.php">

            <?= csrf_field() ?>
            <input type="hidden" name="confirmation" value="<?= h($confirmation) ?>">

            <a href="grades.php">Скасувати</a>
            <button class="danger" name="type" value="delete">Підтвердити видалення</button>

        </form>
    </dialog>

    <?php else: ?>
    <form id="selection" method="GET" action="grades.php">
    <table>
    <tr>
        <th>Вибір</th>
        <th>№</th>
        <th>Студент</th>
        <th>Група</th>
        <th>Предмет</th>
        <th>Тип заняття</th>
        <th>Викладач</th>
        <th>Дата заняття</th>
        <th>Час заняття</th>
        <th>Присутність</th>
        <th>Бал</th>
        <th>Тип оцінки</th>
        <th>Дата й час оновлення</th>
        <th>Опис</th>
    </tr>

    <?php if (empty($grades)): ?>

        <tr>
            <td colspan="14">Записів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($grades as $i => $row): ?>

            <tr>
                <td><input type="checkbox" id="row-<?= $i ?>" name="selected_id[]" value="<?= h((string)$row['ID_grade']) ?>"></td>

                <td><label for="row-<?= $i ?>" title="ID: <?= h((string)$row['ID_grade']) ?>"><?= ($page - 1) * $grades_list + $i + 1 ?></label></td>
                <?php foreach (['student_name', 'group_name', 'subject_name', 'lesson_type', 'teacher_name', 'lesson_date', 'lesson_time', 'presence_name', 'score', 'grade_type', 'updated_at', 'description'] as $field): ?>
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
