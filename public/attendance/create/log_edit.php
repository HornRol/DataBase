<?php
require_once __DIR__ . '/../helper_logs.php';
$record = [];
$messages = take_flash();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'create');
$editing = $action === 'edit';
$creating = $action === 'create';

if (!$editing && !$creating) redirect('../table/attendance.php');

if ($method === 'GET' && $editing) {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) ? selected_attendance_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/attendance.php');
    }

    $id = $ids[0];

    try {
        $query = db()->prepare(
            'SELECT * FROM ATTENDANCE WHERE ID_attendance = :id'
        );

        $query->execute(['id' => $id]);

        $record = $query->fetch(PDO::FETCH_ASSOC);

        if (!$record) {
            flash('fail', 'Запис не знайдено.');
            redirect('../table/attendance.php');
            exit;
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося отримати дані запису.');
        redirect('../table/attendance.php');
        exit;
    }

    return;
}

if ($method === 'POST' && $editing) {
    csrf_token_check();

    $raw = $_POST['id_attendance'] ?? [];
    $ids = is_array($raw) ? selected_attendance_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/attendance.php');
    }

    $id = $ids[0];

    $data = valid($record);

    $record['ID_attendance'] = $id;

    if ($data === null) {
        $messages = take_flash() ?? [];
        return;
    }

    $data['id'] = $id;

    try {
        $sql = 'UPDATE ATTENDANCE SET
            ID_student = :ID_student,
            ID_schedule = :ID_schedule,
            is_present = :is_present,
            description = :description
            WHERE ID_attendance = :id';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка редагування запису.');
        }

        if ($result->rowCount() === 0) {

            $query = db()->prepare(
                'SELECT ID_attendance FROM ATTENDANCE
                 WHERE ID_attendance = :id'
            );

            $query->execute(['id' => $id]);

            if (!$query->fetch(PDO::FETCH_ASSOC)) {
                flash('fail', 'Запис уже видалено.');
                redirect('../table/attendance.php');
                exit;
            }

            flash('success', 'Дані залишилися без змін.');

        } else {
            flash('success', 'Зміни збережено.');
        }

        redirect('../table/attendance.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося оновити запис.');
    }

    $messages = take_flash();
    return;
}
