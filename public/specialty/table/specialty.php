<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_specialty.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Спеціальності</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require_once __DIR__ . '/../../../src/views/header.php'; ?>

    <main>
    <div class="toolbar">
    <h1>Спеціальності</h1>

    <a href="../filter/filter.php">Фільтрація</a>
    </div>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['name']) ?> · <?= h((string)$row['description']) ?></li>
        <?php endforeach; ?></ul>

        <p>Цю дію неможливо скасувати. Також видаляються зв’язки з департаментами, групи, студенти, їхні відвідування й оцінки.</p>

        <form method="POST" action="specialty.php">

            <?= csrf_field() ?>
            <input type="hidden" name="confirmation" value="<?= h($confirmation) ?>">

            <a href="specialty.php">Скасувати</a>
            <button class="danger" name="type" value="delete">Підтвердити видалення</button>

        </form>
    </dialog>

    <?php else: ?>
    <form id="selection" method="GET" action="specialty.php">
    <table>
    <tr>
        <th>Вибір</th>
        <th>№</th>
        <th>Код спеціальності</th>
        <th>Назва</th>
        <th>Опис</th>
    </tr>

    <?php if (empty($specialties)): ?>

        <tr>
            <td colspan="5">Записів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($specialties as $i => $specialty): ?>

            <tr>
                <td><input type="checkbox" id="row-<?= $i ?>" name="selected_id[]" value="<?= h((string)$specialty['ID_specialty']) ?>"></td>

                <td><label for="row-<?= $i ?>" title="ID: <?= h((string)$specialty['ID_specialty']) ?>"><?= ($page - 1) * $specialty_list + $i + 1 ?></label></td>
                <?php foreach (['specialty_code', 'name', 'description'] as $field): ?>
                    <td><label for="row-<?= $i ?>"><?= h((string)($specialty[$field] ?? '')) ?></label></td>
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
