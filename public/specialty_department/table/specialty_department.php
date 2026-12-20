<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_specialty_department.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Спеціальності за департаментами</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../../../src/views/header.php'; ?>

    <main>
    <div class="toolbar">
    <h1>Спеціальності за департаментами</h1>

    <a href="../filter/filter.php">Фільтрація</a>
    </div>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['specialty_name']) ?> · <?= h((string)$row['department_name']) ?> · <?= h((string)$row['description']) ?></li>
        <?php endforeach; ?></ul>

        <p>Цю дію неможливо скасувати. Видаляються лише вибрані пари.</p>

        <form method="POST" action="specialty_department.php">

            <?= csrf_field() ?>
            <input type="hidden" name="confirmation" value="<?= h($confirmation) ?>">

            <a href="specialty_department.php">Скасувати</a>
            <button class="danger" name="type" value="delete">Підтвердити видалення</button>

        </form>
    </dialog>

    <?php else: ?>
    <form id="selection" method="GET" action="specialty_department.php">
    <table>
    <tr>
        <th>Вибір</th>
        <th>№</th>
        <th>Спеціальність</th>
        <th>Департамент</th>
        <th>Опис</th>
    </tr>

    <?php if (empty($specialty_departments)): ?>

        <tr>
            <td colspan="5">Записів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($specialty_departments as $i => $specialty_department): ?>

            <tr>
                <td><input type="checkbox" id="row-<?= $i ?>" name="selected_id[]" value="<?= h((string)$specialty_department['ID_specialty_department']) ?>"></td>

                <td><label for="row-<?= $i ?>" title="ID: <?= h((string)$specialty_department['ID_specialty_department']) ?>"><?= ($page - 1) * $specialty_department_list + $i + 1 ?></label></td>
                <?php foreach (['specialty_name', 'department_name', 'description'] as $field): ?>
                    <td><label for="row-<?= $i ?>"><?= h((string)($specialty_department[$field] ?? '')) ?></label></td>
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
