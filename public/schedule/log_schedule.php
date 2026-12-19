<?php
require_once __DIR__ . '/helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$schedule_list = 50;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
// Отримання параметрів
$id_schedule = trim((string)($_GET['id_schedule'] ?? $_GET['ID_schedule'] ?? ''));
$name_group = trim((string)($_GET['name_group'] ?? ''));
$subject_code = trim((string)($_GET['subject_code'] ?? ''));
$id_teacher = trim((string)($_GET['id_teacher'] ?? $_GET['ID_teacher'] ?? ''));
$lesson_date = trim((string)($_GET['lesson_date'] ?? ''));
$lesson_time = trim((string)($_GET['lesson_time'] ?? ''));
$lesson_type = trim((string)($_GET['lesson_type'] ?? ''));
$classroom = trim((string)($_GET['classroom'] ?? ''));
$link = trim((string)($_GET['link'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

if ($id_schedule !== '') {
    $conditions[] = 'ID_schedule = :id_schedule';
    $parameters['id_schedule'] = $id_schedule;
}

if ($name_group !== '') {
    $conditions[] = 'name_group = :name_group';
    $parameters['name_group'] = $name_group;
}

if ($subject_code !== '') {
    $conditions[] = 'subject_code = :subject_code';
    $parameters['subject_code'] = $subject_code;
}

if ($id_teacher !== '') {
    $conditions[] = 'ID_teacher = :id_teacher';
    $parameters['id_teacher'] = $id_teacher;
}

if ($lesson_date !== '') {
    $conditions[] = 'lesson_date = :lesson_date';
    $parameters['lesson_date'] = $lesson_date;
}

if ($lesson_time !== '') {
    $conditions[] = 'lesson_time = :lesson_time';
    $parameters['lesson_time'] = $lesson_time;
}

if ($lesson_type !== '') {
    $conditions[] = 'lesson_type LIKE :lesson_type';
    $parameters['lesson_type'] = "%$lesson_type%";
}

if ($classroom !== '') {
    $conditions[] = 'classroom LIKE :classroom';
    $parameters['classroom'] = "%$classroom%";
}

if ($link !== '') {
    $conditions[] = 'link LIKE :link';
    $parameters['link'] = "%$link%";
}

if ($status !== '') {
    $conditions[] = 'status LIKE :status';
    $parameters['status'] = "%$status%";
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

    $schedules = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM SCHEDULE $where");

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
$allpages = max(1, (int)ceil($count / $schedule_list));
$page = min($page, $allpages);

// Отримання записів
$query = db()->prepare(
    "SELECT * FROM SCHEDULE
    $where
    ORDER BY lesson_date, lesson_time, ID_schedule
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
$query->bindValue(':limit', $schedule_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $schedule_list,PDO::PARAM_INT);

$query->execute();

$schedules = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($schedules as $i => $row) {
    if ($row['name_group'] === null) {
        $schedules[$i]['name_group'] = 'Без групи';
    }
}
