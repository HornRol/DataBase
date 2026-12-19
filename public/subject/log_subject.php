<?php
require_once __DIR__ . '/helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$subject_list = 50;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
// Отримання параметрів
$id_subject = trim((string)($_GET['id_subject'] ?? $_GET['ID_subject'] ?? ''));
$name = trim((string)($_GET['name'] ?? ''));
$total_hours = trim((string)($_GET['total_hours'] ?? ''));
$assessment_type = trim((string)($_GET['assessment_type'] ?? ''));
$course_year = trim((string)($_GET['course_year'] ?? ''));
$semester = trim((string)($_GET['semester'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

if ($id_subject !== '') {
    $conditions[] = 'ID_subject = :id_subject';
    $parameters['id_subject'] = $id_subject;
}

if ($name !== '') {
    $conditions[] = 'name LIKE :name';
    $parameters['name'] = "%$name%";
}

if ($total_hours !== '') {
    $conditions[] = 'total_hours = :total_hours';
    $parameters['total_hours'] = $total_hours;
}

if ($assessment_type !== '') {
    $conditions[] = 'assessment_type LIKE :assessment_type';
    $parameters['assessment_type'] = "%$assessment_type%";
}

if ($course_year !== '') {
    $conditions[] = 'course_year = :course_year';
    $parameters['course_year'] = $course_year;
}

if ($semester !== '') {
    $conditions[] = 'semester = :semester';
    $parameters['semester'] = $semester;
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

    $subjects = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM SUBJECT $where");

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
$allpages = max(1, (int)ceil($count / $subject_list));
$page = min($page, $allpages);

// Отримання записів
$query = db()->prepare(
    "SELECT * FROM SUBJECT
    $where
    ORDER BY ID_subject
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
$query->bindValue(':limit', $subject_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $subject_list,PDO::PARAM_INT);

$query->execute();

$subjects = $query->fetchAll(PDO::FETCH_ASSOC);
