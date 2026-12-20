<?php
require_once __DIR__ . '/../helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$specialty_department_list = 10;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
$id_specialty = trim((string)($_GET['id_specialty'] ?? $_GET['ID_specialty'] ?? ''));
$id_department = trim((string)($_GET['id_department'] ?? $_GET['ID_department'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

if ($id_specialty !== '') {
    $conditions[] = 'sd.ID_specialty = :id_specialty';
    $parameters['id_specialty'] = $id_specialty;
}

if ($id_department !== '') {
    $conditions[] = 'sd.ID_department = :id_department';
    $parameters['id_department'] = $id_department;
}

if ($description !== '') {
    $conditions[] = 'sd.description LIKE :description';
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

    $specialty_departments = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM SPECIALTY_DEPARTMENT sd $where");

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

$allpages = max(1, (int)ceil($count / $specialty_department_list));
$page = min($page, $allpages);

$query = db()->prepare(
    "SELECT sd.*, sp.name AS specialty_name, d.name AS department_name
    FROM SPECIALTY_DEPARTMENT sd
    LEFT JOIN SPECIALTY sp ON sp.ID_specialty = sd.ID_specialty
    LEFT JOIN DEPARTMENT d ON d.ID_department = sd.ID_department
    $where
    ORDER BY sd.ID_specialty, sd.ID_department
    LIMIT :limit OFFSET :offset"
);

foreach ($parameters as $key => $value) {
    $query->bindValue(
        ':' . $key,
        $value,
        is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$query->bindValue(':limit', $specialty_department_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $specialty_department_list,PDO::PARAM_INT);

$query->execute();

$specialty_departments = $query->fetchAll(PDO::FETCH_ASSOC);
$specialty_departments = chang_fild($specialty_departments);
