<?php
require_once __DIR__ . '/../helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$lecturer_list = 10;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
$id_teacher = trim((string)($_GET['id_teacher'] ?? $_GET['ID_teacher'] ?? ''));
$last_name = trim((string)($_GET['last_name'] ?? ''));
$first_name = trim((string)($_GET['first_name'] ?? ''));
$patronymic = trim((string)($_GET['patronymic'] ?? ''));
$birth_date = trim((string)($_GET['birth_date'] ?? ''));
$phone = trim((string)($_GET['phone'] ?? ''));
$email = trim((string)($_GET['email'] ?? ''));
$position = trim((string)($_GET['position'] ?? ''));
$id_department = trim((string)($_GET['id_department'] ?? $_GET['ID_department'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

if ($id_teacher !== '') {
    $conditions[] = 't.ID_teacher = :id_teacher';
    $parameters['id_teacher'] = $id_teacher;
}

if ($last_name !== '') {
    $conditions[] = 't.last_name LIKE :last_name';
    $parameters['last_name'] = "%$last_name%";
}

if ($first_name !== '') {
    $conditions[] = 't.first_name LIKE :first_name';
    $parameters['first_name'] = "%$first_name%";
}

if ($patronymic !== '') {
    $conditions[] = 't.patronymic LIKE :patronymic';
    $parameters['patronymic'] = "%$patronymic%";
}

if ($birth_date !== '') {
    $conditions[] = 't.birth_date = :birth_date';
    $parameters['birth_date'] = $birth_date;
}

if ($phone !== '') {
    $conditions[] = 't.phone LIKE :phone';
    $parameters['phone'] = "%$phone%";
}

if ($email !== '') {
    $conditions[] = 't.email LIKE :email';
    $parameters['email'] = "%$email%";
}

if ($position !== '') {
    $conditions[] = 't.position LIKE :position';
    $parameters['position'] = "%$position%";
}

if ($id_department !== '') {
    $conditions[] = 't.ID_department = :id_department';
    $parameters['id_department'] = $id_department;
}

if ($status !== '') {
    $conditions[] = 't.status LIKE :status';
    $parameters['status'] = "%$status%";
}

if ($description !== '') {
    $conditions[] = 't.description LIKE :description';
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

    $lecturers = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM TEACHER t $where");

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

$allpages = max(1, (int)ceil($count / $lecturer_list));
$page = min($page, $allpages);

$query = db()->prepare(
    "SELECT t.*, d.name AS department_name
    FROM TEACHER t
    LEFT JOIN DEPARTMENT d ON d.ID_department = t.ID_department
    $where
    ORDER BY t.ID_teacher
    LIMIT :limit OFFSET :offset"
);

foreach ($parameters as $key => $value) {
    $query->bindValue(
        ':' . $key,
        $value,
        is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$query->bindValue(':limit', $lecturer_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $lecturer_list,PDO::PARAM_INT);

$query->execute();

$lecturers = $query->fetchAll(PDO::FETCH_ASSOC);
$lecturers = chang_fild($lecturers);
