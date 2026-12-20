<?php
require_once __DIR__ . '/../helper_logs.php';
if (!empty($creating) && $method === 'POST' && empty($refresh)) {

    csrf_token_check();

    $data = valid($record);

    if ($data === null) {
        $messages = take_flash() ?? [];
        return;
    }

    try {
        $sql = 'INSERT INTO GRADES
            (ID_attendance, score, grade_type, updated_at, description)
            VALUES
            (:ID_attendance, :score, :grade_type, :updated_at, :description)';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка створення запису.');
        }

        flash('success', 'Запис додано.');

        redirect('../table/grades.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося створити запис.');
    }

    $messages = take_flash();
    return;
}
