<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_group.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Групи</title>
<style>td label{display:block;min-height:1.2em}tr:has(:checked){background:#d4eaff}dialog{max-height:75vh;overflow:auto}</style></head>
<body>
    <?php require_once __DIR__ . '/../../src/views/header.php'; ?>

    <h1>Групи</h1>

    <a href="filter.php">Фільтрація</a>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['group_name']) ?> · <?= h((string)$row['ID_specialty']) ?> · <?= h((string)$row['enrollment_year']) ?> · <?= h((string)$row['comment']) ?></li>
        <?php endforeach; ?></ul>

        <p>Цю дію неможливо скасувати. Видаляються студенти групи, їхні відвідування й оцінки. Заняття залишаються без групи.</p>

        <form method="POST" action="group.php">

            <?= csrf_field() ?>
            <input type="hidden" name="confirmation" value="<?= h($confirmation) ?>">

            <a href="group.php">Скасувати</a>
            <button class="danger" name="type" value="delete">Підтвердити видалення</button>

        </form>
    </dialog>

    <?php else: ?>
    <form id="selection" method="GET" action="group.php">
    <table border="1" cellpadding="8">
    <tr>
        <th>Вибір</th>
        <th>Назва групи</th>
        <th>Код спеціальності</th>
        <th>Рік вступу</th>
        <th>Коментар</th>
        <th>Розклад</th>
    </tr>

    <?php if (empty($groups)): ?>

        <tr>
            <td colspan="6">Записів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($groups as $i => $group): ?>

            <tr>
                <td><input type="checkbox" id="row-<?= $i ?>" name="selected_id[]" value="<?= h((string)$group['group_name']) ?>"></td>

                <?php foreach (['group_name', 'ID_specialty', 'enrollment_year', 'comment'] as $field): ?>
                    <td><label for="row-<?= $i ?>"><?= h((string)($group[$field] ?? '')) ?></label></td>
                <?php endforeach; ?>
                <td><a href="/schedule/schedule.php?type=filter&amp;name_group=<?= rawurlencode($group['group_name']) ?>">Розклад групи</a></td>
            </tr>

        <?php endforeach; ?>

    <?php endif; ?> 

    </table>
    </form>

    <?php require __DIR__ . '/../../src/views/footer.php'; ?>
    <?php endif; ?>
</body></html>
