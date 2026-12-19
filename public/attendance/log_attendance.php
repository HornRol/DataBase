<?php
require_once __DIR__ . '/helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$attendance_list = 50;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
// Отримання параметрів
$id_attendance = trim((string)($_GET['id_attendance'] ?? $_GET['ID_attendance'] ?? ''));
$id_student = trim((string)($_GET['id_student'] ?? $_GET['ID_student'] ?? ''));
$id_schedule = trim((string)($_GET['id_schedule'] ?? $_GET['ID_schedule'] ?? ''));
$is_present = trim((string)($_GET['is_present'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

if ($id_attendance !== '') {
    $conditions[] = 'ID_attendance = :id_attendance';
    $parameters['id_attendance'] = $id_attendance;
}

if ($id_student !== '') {
    $conditions[] = 'ID_student = :id_student';
    $parameters['id_student'] = $id_student;
}

if ($id_schedule !== '') {
    $conditions[] = 'ID_schedule = :id_schedule';
    $parameters['id_schedule'] = $id_schedule;
}

if ($is_present !== '') {
    $conditions[] = 'is_present = :is_present';
    $parameters['is_present'] = $is_present;
}

if ($description !== '') {
    $conditions[] = 'description LIKE :description';
    $parameters['description'] = "%$description%";
}

// Для заповнення полів фільтра достатньо отриманих значень.
if (basename($_SERVER['SCRIPT_NAME']) === 'filter.php') {
    return;
}

if (!empty($conditions)) {
    $where = 'WHERE ' . implode(' AND ', $conditions);
}

if ($type === 'filter' && empty($where)) {

    flash('fail', "Задайте хоча б один параметр фільтрації.");

    $attendance = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM ATTENDANCE $where");

$query->execute($parameters);

$count = (int)$query->fetchColumn();
    
if ($type === 'filter' && !empty($where)) {
    if($count > 0) {
        flash('success', "Знайдено $count записів за заданими параметрами.");
    } else {
        flash('fail', "Записів не знайдено за заданими параметрами.");
    }
    $messages = array_merge($messages, take_flash() ?? []);
}

// Розрахунок пагінації
$allpages = max(1, (int)ceil($count / $attendance_list));
$page = min($page, $allpages);

// Отримання записів
$query = db()->prepare(
    "SELECT * FROM ATTENDANCE
    $where
    ORDER BY ID_attendance
    LIMIT :limit OFFSET :offset"
);

// Передача параметрів фільтрації
foreach ($parameters as $key => $value) {
    $query->bindValue(
        ':' . $key,
        $value,
        is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

// Передача параметрів пагінації
$query->bindValue(':limit', $attendance_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $attendance_list,PDO::PARAM_INT);

$query->execute();

$attendance = $query->fetchAll(PDO::FETCH_ASSOC);
