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
        $sql = 'INSERT INTO SCHEDULE
            (name_group, subject_code, ID_teacher, lesson_date, lesson_time, lesson_type, classroom, link, status, description)
            VALUES
            (:name_group, :subject_code, :ID_teacher, :lesson_date, :lesson_time, :lesson_type, :classroom, :link, :status, :description)';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка створення запису.');
        }

        flash('success', 'Запис додано.');

        redirect('../table/schedule.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося створити запис.');
    }

    $messages = take_flash();
    return;
}
