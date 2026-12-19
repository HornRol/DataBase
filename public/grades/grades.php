<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_grades.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Оцінки</title>
<style>td label{display:block;min-height:1.2em}tr:has(:checked){background:#d4eaff}dialog{max-height:75vh;overflow:auto}</style></head>
<body>
    <?php require_once __DIR__ . '/../../src/views/header.php'; ?>

    <h1>Оцінки</h1>

    <a href="filter.php">Фільтрація</a>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['ID_grade']) ?> · <?= h((string)$row['ID_attendance']) ?> · <?= h((string)$row['score']) ?> · <?= h((string)$row['grade_type']) ?></li>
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
    <table border="1" cellpadding="8">
    <tr>
        <th>Вибір</th>
        <th>ID</th>
        <th>Запис відвідування</th>
        <th>Бал</th>
        <th>Тип оцінки</th>
        <th>Дата й час оновлення</th>
        <th>Опис</th>
    </tr>

    <?php if (empty($grades)): ?>

        <tr>
            <td colspan="7">Записів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($grades as $i => $row): ?>

            <tr>
                <td><input type="checkbox" id="row-<?= $i ?>" name="selected_id[]" value="<?= h((string)$row['ID_grade']) ?>"></td>

                <?php foreach (['ID_grade', 'ID_attendance', 'score', 'grade_type', 'updated_at', 'description'] as $field): ?>
                    <td><label for="row-<?= $i ?>"><?= h((string)($row[$field] ?? '')) ?></label></td>
                <?php endforeach; ?>
            </tr>

        <?php endforeach; ?>

    <?php endif; ?> 

    </table>
    </form>

    <?php require __DIR__ . '/../../src/views/footer.php'; ?>
    <?php endif; ?>
</body></html>
