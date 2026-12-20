<?php
require_once __DIR__ . '/../helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$schedule_list = 10;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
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
    $conditions[] = 's.ID_schedule = :id_schedule';
    $parameters['id_schedule'] = $id_schedule;
}

if ($name_group !== '') {
    $conditions[] = 's.name_group = :name_group';
    $parameters['name_group'] = $name_group;
}

if ($subject_code !== '') {
    $conditions[] = 's.subject_code = :subject_code';
    $parameters['subject_code'] = $subject_code;
}

if ($id_teacher !== '') {
    $conditions[] = 's.ID_teacher = :id_teacher';
    $parameters['id_teacher'] = $id_teacher;
}

if ($lesson_date !== '') {
    $conditions[] = 's.lesson_date = :lesson_date';
    $parameters['lesson_date'] = $lesson_date;
}

if ($lesson_time !== '') {
    $conditions[] = 's.lesson_time = :lesson_time';
    $parameters['lesson_time'] = $lesson_time;
}

if ($lesson_type !== '') {
    $conditions[] = 's.lesson_type LIKE :lesson_type';
    $parameters['lesson_type'] = "%$lesson_type%";
}

if ($classroom !== '') {
    $conditions[] = 's.classroom LIKE :classroom';
    $parameters['classroom'] = "%$classroom%";
}

if ($link !== '') {
    $conditions[] = 's.link LIKE :link';
    $parameters['link'] = "%$link%";
}

if ($status !== '') {
    $conditions[] = 's.status LIKE :status';
    $parameters['status'] = "%$status%";
}

if ($description !== '') {
    $conditions[] = 's.description LIKE :description';
    $parameters['description'] = "%$description%";
}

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

$query = db()->prepare("SELECT COUNT(*) FROM SCHEDULE s $where");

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

$allpages = max(1, (int)ceil($count / $schedule_list));
$page = min($page, $allpages);

$query = db()->prepare(
    "SELECT s.*, sub.name AS subject_name,
           CONCAT_WS(' ', t.last_name, t.first_name, t.patronymic) AS teacher_name,
           gr.group_name AS group_label
    FROM SCHEDULE s
    LEFT JOIN SUBJECT sub ON sub.ID_subject = s.subject_code
    LEFT JOIN TEACHER t ON t.ID_teacher = s.ID_teacher
    LEFT JOIN `GROUP` gr ON gr.group_name = s.name_group
    $where
    ORDER BY s.lesson_date, s.lesson_time, s.ID_schedule
    LIMIT :limit OFFSET :offset"
);

foreach ($parameters as $key => $value) {
    $query->bindValue(
        ':' . $key,
        $value,
        is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$query->bindValue(':limit', $schedule_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $schedule_list,PDO::PARAM_INT);

$query->execute();

$schedules = $query->fetchAll(PDO::FETCH_ASSOC);
$schedules = chang_fild($schedules);
