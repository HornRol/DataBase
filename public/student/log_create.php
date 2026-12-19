<?php
if ($method === 'POST' && $creating) {

    csrf_token_check();

    $data = valid($record);

    if ($data === null) {
        $messages = take_flash() ?? [];
        return;
    }

    try {
        $sql = 'INSERT INTO STUDENT
            (last_name, first_name, patronymic, birth_date,
             phone, email, status, group_name, description)
            VALUES
            (:last_name, :first_name, :patronymic, :birth_date,
             :phone, :email, :status, :group_name, :description)';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка створення студента.');
        }

        flash('success', 'Студента успішно створено.');

        redirect('student.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося створити студента.');
    }

    $messages = take_flash();
    return;
}
