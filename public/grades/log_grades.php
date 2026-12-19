<?php
require_once __DIR__ . '/helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$grades_list = 50;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
// Отримання параметрів
$id_grade = trim((string)($_GET['id_grade'] ?? $_GET['ID_grade'] ?? ''));
$id_attendance = trim((string)($_GET['id_attendance'] ?? $_GET['ID_attendance'] ?? ''));
$score = trim((string)($_GET['score'] ?? ''));
$grade_type = trim((string)($_GET['grade_type'] ?? ''));
$updated_at = trim((string)($_GET['updated_at'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

if ($id_grade !== '') {
    $conditions[] = 'ID_grade = :id_grade';
    $parameters['id_grade'] = $id_grade;
}

if ($id_attendance !== '') {
    $conditions[] = 'ID_attendance = :id_attendance';
    $parameters['id_attendance'] = $id_attendance;
}

if ($score !== '') {
    $conditions[] = 'score = :score';
    $parameters['score'] = $score;
}

if ($grade_type !== '') {
    $conditions[] = 'grade_type LIKE :grade_type';
    $parameters['grade_type'] = "%$grade_type%";
}

if ($updated_at !== '') {
    $conditions[] = 'updated_at = :updated_at';
    $parameters['updated_at'] = str_replace('T', ' ', $updated_at);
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

    $grades = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM GRADES $where");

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
$allpages = max(1, (int)ceil($count / $grades_list));
$page = min($page, $allpages);

// Отримання записів
$query = db()->prepare(
    "SELECT * FROM GRADES
    $where
    ORDER BY ID_grade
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
$query->bindValue(':limit', $grades_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $grades_list,PDO::PARAM_INT);

$query->execute();

$grades = $query->fetchAll(PDO::FETCH_ASSOC);
