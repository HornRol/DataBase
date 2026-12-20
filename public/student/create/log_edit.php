<?php
require_once __DIR__ . '/../helper_logs.php';
$record = [];
$messages = take_flash();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'create');
$editing = $action === 'edit';
$creating = $action === 'create';

if (!$editing && !$creating) redirect('../table/student.php');

if ($method === 'GET' && $editing) {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) ? selected_student_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/student.php');
    }

    $id = $ids[0];

    try {
        $query = db()->prepare(
            'SELECT * FROM STUDENT WHERE ID_student = :id'
        );

        $query->execute(['id' => $id]);

        $record = $query->fetch(PDO::FETCH_ASSOC);

        if (!$record) {
            http_response_code(404);
            flash('fail', 'Запис не знайдено.');
            $messages = take_flash();
            return;
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося отримати дані запису.');
        redirect('../table/student.php');
        exit;
    }

    return;
}

if ($method === 'POST' && $editing) {
    csrf_token_check();

    $raw = $_POST['id_student'] ?? [];
    $ids = is_array($raw) ? selected_student_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/student.php');
    }

    $id = $ids[0];

    $data = valid($record, $id);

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
            throw new PDOException('Помилка редагування запису.');
        }

        if ($result->rowCount() === 0) {

            $query = db()->prepare(
                'SELECT ID_student FROM STUDENT
                 WHERE ID_student = :id'
            );

            $query->execute(['id' => $id]);

            if (!$query->fetch(PDO::FETCH_ASSOC)) {
                http_response_code(404);
                flash('fail', 'Запис уже видалено.');
                $messages = take_flash();
                return;
            }

            flash('success', 'Дані залишилися без змін.');

        } else {
            flash('success', 'Зміни збережено.');
        }

        redirect('../table/student.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося оновити запис.');
    }

    $messages = take_flash();
    return;
}
