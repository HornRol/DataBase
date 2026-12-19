<?php
// Завантаження даних у форму.
if ($method === 'GET' && $editing) {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) ? selected_student_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть одного студента для редагування.');
        redirect('student.php');
    }

    $id = $ids[0];

    try {
        $query = db()->prepare(
            'SELECT * FROM STUDENT WHERE ID_student = :id'
        );

        $query->execute(['id' => $id]);

        $record = $query->fetch(PDO::FETCH_ASSOC);

        if (!$record) {
            flash('fail', 'Студента не знайдено.');
            redirect('student.php');
            exit;
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося отримати дані студента.');
        redirect('student.php');
        exit;
    }

    return;
}

// Збереження даних форми.
if ($method === 'POST' && $editing) {
    csrf_token_check();

    $raw = $_POST['id_student'] ?? [];
    $ids = is_array($raw) ? selected_student_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть одного студента для редагування.');
        redirect('student.php');
    }

    $id = $ids[0];

    $data = valid($record);

    $record['ID_student'] = $id;

    if ($data === null) {
        $messages = take_flash() ?? [];
        return;
    }

    $data['id'] = $id;

    try {
        $sql = 'UPDATE STUDENT SET
            last_name = :last_name,
            first_name = :first_name,
            patronymic = :patronymic,
            birth_date = :birth_date,
            phone = :phone,
            email = :email,
            status = :status,
            group_name = :group_name,
            description = :description
            WHERE ID_student = :id';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка редагування студента.');
        }

        if ($result->rowCount() === 0) {

            $query = db()->prepare(
                'SELECT ID_student FROM STUDENT
                 WHERE ID_student = :id'
            );

            $query->execute(['id' => $id]);

            if (!$query->fetch(PDO::FETCH_ASSOC)) {
                flash('fail', 'Студента вже видалено.');
                redirect('student.php');
                exit;
            }

            flash('success', 'Дані залишилися без змін.');

        } else {
            flash('success', 'Дані студента оновлено.');
        }

        redirect('student.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося оновити дані студента.');
    }

    $messages = take_flash();
    return;
}
