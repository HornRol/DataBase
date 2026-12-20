<?php
require_once __DIR__ . '/../helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$grades_list = 10;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
$id_grade = trim((string)($_GET['id_grade'] ?? $_GET['ID_grade'] ?? ''));
$id_attendance = trim((string)($_GET['id_attendance'] ?? $_GET['ID_attendance'] ?? ''));
$score = trim((string)($_GET['score'] ?? ''));
$grade_type = trim((string)($_GET['grade_type'] ?? ''));
$updated_at = trim((string)($_GET['updated_at'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

$group = trim((string)($_GET['group_name'] ?? ''));
$student = trim((string)($_GET['ID_student'] ?? ''));
if (($_GET['refresh'] ?? '') === 'students') {
    $student = '';
    $id_attendance = '';
} elseif (($_GET['refresh'] ?? '') === 'lessons') {
    $id_attendance = '';
}
if ($group !== '') {
    $conditions[] = 'st.group_name = :group_name';
    $parameters['group_name'] = $group;
}
if ($student !== '') {
    $conditions[] = 'st.ID_student = :student';
    $parameters['student'] = $student;
}

if ($id_grade !== '') {
    $conditions[] = 'g.ID_grade = :id_grade';
    $parameters['id_grade'] = $id_grade;
}

if ($id_attendance !== '') {
    $conditions[] = 'g.ID_attendance = :id_attendance';
    $parameters['id_attendance'] = $id_attendance;
}

if ($score !== '') {
    $conditions[] = 'g.score = :score';
    $parameters['score'] = $score;
}

if ($grade_type !== '') {
    $conditions[] = 'g.grade_type LIKE :grade_type';
    $parameters['grade_type'] = "%$grade_type%";
}

if ($updated_at !== '') {
    $conditions[] = 'g.updated_at = :updated_at';
    $parameters['updated_at'] = str_replace('T', ' ', $updated_at);
}

if ($description !== '') {
    $conditions[] = 'g.description LIKE :description';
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

    $grades = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM GRADES g
    LEFT JOIN ATTENDANCE a ON a.ID_attendance = g.ID_attendance
    LEFT JOIN STUDENT st ON st.ID_student = a.ID_student $where");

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

$allpages = max(1, (int)ceil($count / $grades_list));
$page = min($page, $allpages);

$query = db()->prepare(
    "SELECT g.*, CONCAT_WS(' ', st.last_name, st.first_name, st.patronymic) AS student_name,
           st.group_name, a.is_present, sub.name AS subject_name, s.lesson_type,
           CONCAT_WS(' ', t.last_name, t.first_name, t.patronymic) AS teacher_name,
           s.lesson_date, s.lesson_time
    FROM GRADES g
    LEFT JOIN ATTENDANCE a ON a.ID_attendance = g.ID_attendance
    LEFT JOIN STUDENT st ON st.ID_student = a.ID_student
    LEFT JOIN SCHEDULE s ON s.ID_schedule = a.ID_schedule
    LEFT JOIN SUBJECT sub ON sub.ID_subject = s.subject_code
    LEFT JOIN TEACHER t ON t.ID_teacher = s.ID_teacher
    $where
    ORDER BY g.ID_grade
    LIMIT :limit OFFSET :offset"
);

foreach ($parameters as $key => $value) {
    $query->bindValue(
        ':' . $key,
        $value,
        is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$query->bindValue(':limit', $grades_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $grades_list,PDO::PARAM_INT);

$query->execute();

$grades = $query->fetchAll(PDO::FETCH_ASSOC);
$grades = chang_fild($grades);
