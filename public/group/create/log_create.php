<?php
require_once __DIR__ . '/../helper_logs.php';
if (!empty($creating) && $method === 'POST') {

    csrf_token_check();

    $data = valid($record);

    if ($data === null) {
        $messages = take_flash() ?? [];
        return;
    }

    try {
        $sql = 'INSERT INTO `GROUP`
            (group_name, ID_specialty, enrollment_year, comment)
            VALUES
            (:group_name, :ID_specialty, :enrollment_year, :comment)';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка створення запису.');
        }

        flash('success', 'Запис додано.');

        redirect('../table/group.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        if ((int)($e->errorInfo[1] ?? 0) === 1062) {
            flash('fail', 'Група з такою назвою вже існує.', 'group_name');
        } else {
            flash('fail', 'Не вдалося створити запис.');
        }
    }

    $messages = take_flash();
    return;
}
