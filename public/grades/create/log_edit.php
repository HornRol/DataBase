<?php
require_once __DIR__ . '/../helper_logs.php';
$record = [];
$messages = take_flash();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'create');
$editing = $action === 'edit';
$creating = $action === 'create';

if (!$editing && !$creating) redirect('../table/grades.php');

if ($method === 'GET' && $editing) {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) ? selected_grades_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/grades.php');
    }

    $id = $ids[0];

    try {
        $query = db()->prepare(
            'SELECT g.*, st.group_name, st.ID_student
             FROM GRADES g
             JOIN ATTENDANCE a ON a.ID_attendance = g.ID_attendance
             JOIN STUDENT st ON st.ID_student = a.ID_student
             WHERE g.ID_grade = :id'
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
        redirect('../table/grades.php');
        exit;
    }

    return;
}

$refresh = $method === 'POST' && in_array($_POST['refresh'] ?? '', ['students', 'lessons'], true);
if ($refresh) {
    csrf_token_check();
    foreach (['group_name', 'ID_student', 'score', 'grade_type', 'updated_at', 'description'] as $field) {
        $record[$field] = is_string($_POST[$field] ?? null) ? $_POST[$field] : '';
    }
    if ($_POST['refresh'] === 'students') {
        $record['ID_student'] = '';
    }
}

if ($method === 'POST' && $editing) {
    csrf_token_check();

    $raw = $_POST['id_grade'] ?? [];
    $ids = is_array($raw) ? selected_grades_id($raw) : null;

    if ($ids === null || count($ids) !== 1) {
        flash('fail', 'Виберіть один запис для редагування.');
        redirect('../table/grades.php');
    }

    $id = $ids[0];

    if ($refresh) {
        $check = db()->prepare('SELECT 1 FROM GRADES WHERE ID_grade = ?');
        $check->execute([$id]);
        if (!$check->fetchColumn()) {
            http_response_code(404);
            flash('fail', 'Запис уже видалено.');
            $messages = take_flash();
        }
        return;
    }

    $data = valid($record, $id);

    $record['ID_grade'] = $id;

    if ($data === null) {
        $messages = take_flash() ?? [];
        return;
    }

    $data['id'] = $id;

    try {
        $sql = 'UPDATE GRADES SET
            ID_attendance = :ID_attendance,
            score = :score,
            grade_type = :grade_type,
            updated_at = :updated_at,
            description = :description
            WHERE ID_grade = :id';

        $result = db()->prepare($sql);

        if (!$result->execute($data)) {
            throw new PDOException('Помилка редагування запису.');
        }

        if ($result->rowCount() === 0) {

            $query = db()->prepare(
                'SELECT ID_grade FROM GRADES
                 WHERE ID_grade = :id'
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

        redirect('../table/grades.php?type=start');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося оновити запис.');
    }

    $messages = take_flash();
    return;
}
