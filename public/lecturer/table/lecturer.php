<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_lecturer.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Викладачі</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../../../src/views/header.php'; ?>

    <main>
    <div class="toolbar">
    <h1>Викладачі</h1>

    <a href="../filter/filter.php">Фільтрація</a>
    </div>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['last_name']) ?> · <?= h((string)$row['first_name']) ?> · <?= h((string)$row['patronymic']) ?> · <?= h((string)$row['department_name']) ?></li>
        <?php endforeach; ?></ul>

        <p>Цю дію неможливо скасувати. Також видаляються заняття викладача, відвідування й оцінки.</p>

        <form method="POST" action="lecturer.php">

            <?= csrf_field() ?>
            <input type="hidden" name="confirmation" value="<?= h($confirmation) ?>">

            <a href="lecturer.php">Скасувати</a>
            <button class="danger" name="type" value="delete">Підтвердити видалення</button>

        </form>
    </dialog>

    <?php else: ?>
    <form id="selection" method="GET" action="lecturer.php">
    <table>
    <tr>
        <th>Вибір</th>
        <th>№</th>
        <th>Прізвище</th>
        <th>Ім’я</th>
        <th>По батькові</th>
        <th>Дата народження</th>
        <th>Телефон</th>
        <th>Електронна пошта</th>
        <th>Посада</th>
        <th>Департамент</th>
        <th>Статус</th>
        <th>Опис</th>
    </tr>

    <?php if (empty($lecturers)): ?>

        <tr>
            <td colspan="12">Записів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($lecturers as $i => $lecturer): ?>

            <tr>
                <td><input type="checkbox" id="row-<?= $i ?>" name="selected_id[]" value="<?= h((string)$lecturer['ID_teacher']) ?>"></td>

                <td><label for="row-<?= $i ?>" title="ID: <?= h((string)$lecturer['ID_teacher']) ?>"><?= ($page - 1) * $lecturer_list + $i + 1 ?></label></td>
                <?php foreach (['last_name', 'first_name', 'patronymic', 'birth_date', 'phone', 'email', 'position', 'department_name', 'status', 'description'] as $field): ?>
                    <td><label for="row-<?= $i ?>"><?= h((string)($lecturer[$field] ?? '')) ?></label></td>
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
