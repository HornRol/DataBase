<?php
require_once __DIR__ . '/../helper_logs.php';
$record = [];
$messages = take_flash();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'create');
$editing = $action === 'edit';
$creating = $action === 'create';

if (!$editing && !$creating) redirect('../table/specialty.php');

if ($method === 'GET' && $editing) {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) ? selected_specialty_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/specialty.php');
    }

    $id = $ids[0];

    try {
        $query = db()->prepare(
            'SELECT * FROM SPECIALTY WHERE ID_specialty = :id'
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
        redirect('../table/specialty.php');
        exit;
    }

    return;
}

if ($method === 'POST' && $editing) {
    csrf_token_check();

    $raw = $_POST['id_specialty'] ?? [];
    $ids = is_array($raw) ? selected_specialty_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/specialty.php');
    }

    $id = $ids[0];

    $data = valid($record, $id);


    if ($data === null) {
        $messages = take_flash() ?? [];
        return;
    }

    $data['id'] = $id;

    try {
        $sql = 'UPDATE SPECIALTY SET
            specialty_code = :specialty_code,
            name = :name,
            description = :description
            WHERE ID_specialty = :id';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка редагування запису.');
        }

        if ($result->rowCount() === 0) {

            $query = db()->prepare(
                'SELECT ID_specialty FROM SPECIALTY
                 WHERE ID_specialty = :id'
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
            flash('fail', 'Не вдалося оновити запис.');
        }
    }

    $messages = take_flash();
    return;
}
