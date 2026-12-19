<?php
require_once __DIR__ . '/helper_logs.php';
require_once __DIR__ . '/log_student.php';

$title = 'Фільтр';
?>

<!DOCTYPE html><html lang="uk"><head><meta charset="UTF-8"><title>Фільтр</title></head><body>
<form method="GET" action="student.php">
    <input type="hidden" name="type" value="<?= h('filter') ?>">

    <input type="number" name="id_student" value = "<?= h($id_student > 0 ? (string)$id_student : '') ?>" placeholder="ID студента">

    <input type="text" name="last_name" value = "<?= h($last_name) ?>" placeholder="Прізвище">

    <input type="text" name="first_name" value = "<?= h($first_name) ?>" placeholder="Ім'я">

    <input type="text" name="patronymic" value = "<?= h($patronymic) ?>" placeholder="По батькові">

    <input type="date" name="birth_date" value = "<?= h($birth_date) ?>" placeholder="Дата народження">

    <input type="tel" name="phone" value = "<?= h($phone) ?>" placeholder="Телефон">

    <input type="text" name="email" value = "<?= h($email) ?>" placeholder="Email">

    <select name="status">
        <option value="">Усі статуси</option>
        
        <?= unique('status', $status) ?>
 
    </select>

    <select name="group_name">
    <option value="">Усі групи</option>

    <?= unique('group_name', $group_name) ?>

    </select>

    <input type="text" name="description" value = "<?= h($description) ?>" placeholder="Опис">

    <button type="submit">Фільтрувати</button>

    <a href="student.php?type=start">Скинути фільтри</a>

</form>
</body></html>