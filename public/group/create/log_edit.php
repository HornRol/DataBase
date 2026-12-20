<?php
require_once __DIR__ . '/../helper_logs.php';
$record = [];
$messages = take_flash();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'create');
$editing = $action === 'edit';
$creating = $action === 'create';

if (!$editing && !$creating) redirect('../table/group.php');

if ($method === 'GET' && $editing) {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) ? selected_group_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/group.php');
    }

    $id = $ids[0];

    try {
        $query = db()->prepare(
            'SELECT * FROM `GROUP` WHERE group_name = :id'
        );

        $query->execute(['id' => $id]);

        $record = $query->fetch(PDO::FETCH_ASSOC);

        if (!$record) {
            flash('fail', 'Запис не знайдено.');
            redirect('../table/group.php');
            exit;
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося отримати дані запису.');
        redirect('../table/group.php');
        exit;
    }

    return;
}

if ($method === 'POST' && $editing) {
    csrf_token_check();

    $raw = $_POST['old_group'] ?? [];
    $ids = is_array($raw) ? selected_group_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/group.php');
    }

    $id = $ids[0];

    $data = valid($record);

    $record['group_name'] = $id;

    if ($data === null) {
        $messages = take_flash() ?? [];
        return;
    }

    unset($data['group_name']);
    $data['id'] = $id;

    try {
        $sql = 'UPDATE `GROUP` SET
            ID_specialty = :ID_specialty,
            enrollment_year = :enrollment_year,
            comment = :comment
            WHERE group_name = :id';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка редагування запису.');
        }

        if ($result->rowCount() === 0) {

            $query = db()->prepare(
                'SELECT group_name FROM `GROUP`
                 WHERE group_name = :id'
            );

            $query->execute(['id' => $id]);

            if (!$query->fetch(PDO::FETCH_ASSOC)) {
                flash('fail', 'Запис уже видалено.');
                redirect('../table/group.php');
                exit;
            }

            flash('success', 'Дані залишилися без змін.');

        } else {
            flash('success', 'Зміни збережено.');
        }

        redirect('../table/group.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося оновити запис.');
    }

    $messages = take_flash();
    return;
}
