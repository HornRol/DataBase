<?php
require_once __DIR__ . '/../helper_logs.php';
$record = [];
$messages = take_flash();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'create');
$editing = $action === 'edit';
$creating = $action === 'create';

if (!$editing && !$creating) redirect('../table/specialty_department.php');

if ($method === 'GET' && $editing) {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) ? selected_specialty_department_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/specialty_department.php');
    }

    $id = $ids[0];
    [$department, $specialty] = explode(':', $id, 2);
    $key = ['old_department' => $department, 'old_specialty' => $specialty];

    try {
        $query = db()->prepare(
            'SELECT * FROM SPECIALTY_DEPARTMENT WHERE ID_department = :old_department AND ID_specialty = :old_specialty'
        );

        $query->execute($key);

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
        redirect('../table/specialty_department.php');
        exit;
    }

    return;
}

if ($method === 'POST' && $editing) {
    csrf_token_check();

    $raw = $_POST['id_pair'] ?? [];
    $ids = is_array($raw) ? selected_specialty_department_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/specialty_department.php');
    }

    $id = $ids[0];
    [$department, $specialty] = explode(':', $id, 2);
    $key = ['old_department' => $department, 'old_specialty' => $specialty];

    $data = valid($record, $key);

    if ($data === null) {
        $messages = take_flash() ?? [];
        return;
    }

    $data = $data + $key;

    try {
        $sql = 'UPDATE SPECIALTY_DEPARTMENT SET
            ID_specialty = :ID_specialty,
            ID_department = :ID_department,
            description = :description
            WHERE ID_department = :old_department AND ID_specialty = :old_specialty';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка редагування запису.');
        }

        if ($result->rowCount() === 0) {

            $query = db()->prepare(
                'SELECT ID_specialty FROM SPECIALTY_DEPARTMENT
                 WHERE ID_department = :old_department AND ID_specialty = :old_specialty'
            );

            $query->execute($key);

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

        redirect('../table/specialty_department.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        if ((int)($e->errorInfo[1] ?? 0) === 1062) {
            flash('fail', 'Ця спеціальність уже пов’язана з вибраним департаментом.', 'ID_department');
        } else {
            flash('fail', 'Не вдалося оновити запис.');
        }
    }

    $messages = take_flash();
    return;
}
