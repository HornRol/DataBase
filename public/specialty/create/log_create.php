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
        $sql = 'INSERT INTO SPECIALTY
            (specialty_code, name, description)
            VALUES
            (:specialty_code, :name, :description)';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка створення запису.');
        }

        flash('success', 'Запис додано.');

        redirect('../table/specialty.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        if ((int)($e->errorInfo[1] ?? 0) === 1062) {
            if (str_contains($e->errorInfo[2] ?? '', 'specialty_code')) {
                flash('fail', 'Такий код спеціальності вже існує.', 'specialty_code');
            } else {
                flash('fail', 'Спеціальність із такою назвою вже існує.', 'name');
            }
        } else {
            flash('fail', 'Не вдалося створити запис.');
        }
    }

    $messages = take_flash();
    return;
}
