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
        $sql = 'INSERT INTO TEACHER
            (last_name, first_name, patronymic, birth_date, phone, email, position, ID_department, status, description)
            VALUES
            (:last_name, :first_name, :patronymic, :birth_date, :phone, :email, :position, :ID_department, :status, :description)';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка створення запису.');
        }

        flash('success', 'Запис додано.');

        redirect('../table/lecturer.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося створити запис.');
    }

    $messages = take_flash();
    return;
}
