<?php
require_once __DIR__ . '/log_delete.php';
require_once __DIR__ . '/log_subject.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Предмети</title>
<style>td label{display:block;min-height:1.2em}tr:has(:checked){background:#d4eaff}dialog{max-height:75vh;overflow:auto}</style></head>
<body>
    <?php require_once __DIR__ . '/../../src/views/header.php'; ?>

    <h1>Предмети</h1>

    <a href="filter.php">Фільтрація</a>
    <?php message_out($messages); ?>
    <?php if ($show_delete): ?>

    <dialog open aria-labelledby="confirm">
        <h2 id="confirm">Видалити вибрані записи (<?= count($selected) ?>)?</h2>

        <ul><?php foreach ($selected as $row): ?>
            <li><?= h((string)$row['ID_subject']) ?> · <?= h((string)$row['name']) ?> · <?= h((string)$row['total_hours']) ?> · <?= h((string)$row['assessment_type']) ?></li>
        <?php endforeach; ?></ul>

        <p>Цю дію неможливо скасувати. Також видаляються заняття предмета, відвідування й оцінки.</p>

        <form method="POST" action="subject.php">

            <?= csrf_field() ?>
            <input type="hidden" name="confirmation" value="<?= h($confirmation) ?>">

            <a href="subject.php">Скасувати</a>
            <button class="danger" name="type" value="delete">Підтвердити видалення</button>

        </form>
    </dialog>

    <?php else: ?>
    <form id="selection" method="GET" action="subject.php">
    <table border="1" cellpadding="8">
    <tr>
        <th>Вибір</th>
        <th>Код предмета</th>
        <th>Назва</th>
        <th>Загальна кількість годин</th>
        <th>Форма контролю</th>
        <th>Курс</th>
        <th>Семестр</th>
        <th>Опис</th>
    </tr>

    <?php if (empty($subjects)): ?>

        <tr>
            <td colspan="8">Записів не знайдено</td>
        </tr>

    <?php else: ?>

        <?php foreach ($subjects as $i => $subject): ?>

            <tr>
                <td><input type="checkbox" id="row-<?= $i ?>" name="selected_id[]" value="<?= h((string)$subject['ID_subject']) ?>"></td>

                <?php foreach (['ID_subject', 'name', 'total_hours', 'assessment_type', 'course_year', 'semester', 'description'] as $field): ?>
                    <td><label for="row-<?= $i ?>"><?= h((string)($subject[$field] ?? '')) ?></label></td>
                <?php endforeach; ?>
            </tr>

        <?php endforeach; ?>

    <?php endif; ?> 

    </table>
    </form>

    <?php require __DIR__ . '/../../src/views/footer.php'; ?>
    <?php endif; ?>
</body></html>
