<?php
require_once __DIR__ . '/../helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$attendance_list = 10;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
$id_attendance = trim((string)($_GET['id_attendance'] ?? $_GET['ID_attendance'] ?? ''));
$id_student = trim((string)($_GET['id_student'] ?? $_GET['ID_student'] ?? ''));
$id_schedule = trim((string)($_GET['id_schedule'] ?? $_GET['ID_schedule'] ?? ''));
$is_present = trim((string)($_GET['is_present'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

if ($id_attendance !== '') {
    $conditions[] = 'a.ID_attendance = :id_attendance';
    $parameters['id_attendance'] = $id_attendance;
}

if ($id_student !== '') {
    $conditions[] = 'a.ID_student = :id_student';
    $parameters['id_student'] = $id_student;
}

if ($id_schedule !== '') {
    $conditions[] = 'a.ID_schedule = :id_schedule';
    $parameters['id_schedule'] = $id_schedule;
}

if ($is_present !== '') {
    $conditions[] = 'a.is_present = :is_present';
    $parameters['is_present'] = $is_present;
}

if ($description !== '') {
    $conditions[] = 'a.description LIKE :description';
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

    $attendance = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM ATTENDANCE a $where");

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

$allpages = max(1, (int)ceil($count / $attendance_list));
$page = min($page, $allpages);

$query = db()->prepare(
    "SELECT a.*, CONCAT_WS(' · ', CONCAT_WS(' ', st.last_name, st.first_name, st.patronymic), st.group_name) AS student_name,
           CONCAT_WS(' · ', sub.name, COALESCE(s.name_group, 'Без групи'),
                     s.lesson_date, s.lesson_time, s.lesson_type,
                     CONCAT_WS(' ', t.last_name, t.first_name, t.patronymic)) AS lesson_name
    FROM ATTENDANCE a
    LEFT JOIN STUDENT st ON st.ID_student = a.ID_student
    LEFT JOIN SCHEDULE s ON s.ID_schedule = a.ID_schedule
    LEFT JOIN SUBJECT sub ON sub.ID_subject = s.subject_code
    LEFT JOIN TEACHER t ON t.ID_teacher = s.ID_teacher
    $where
    ORDER BY a.ID_attendance
    LIMIT :limit OFFSET :offset"
);

foreach ($parameters as $key => $value) {
    $query->bindValue(
        ':' . $key,
        $value,
        is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$query->bindValue(':limit', $attendance_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $attendance_list,PDO::PARAM_INT);

$query->execute();

$attendance = $query->fetchAll(PDO::FETCH_ASSOC);
$attendance = chang_fild($attendance);
