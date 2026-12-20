<?php
require_once __DIR__ . '/../helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$specialty_list = 10;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
$id_specialty = trim((string)($_GET['id_specialty'] ?? $_GET['ID_specialty'] ?? ''));
$specialty_code = trim((string)($_GET['specialty_code'] ?? ''));
$name = trim((string)($_GET['name'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

if ($id_specialty !== '') {
    $conditions[] = 'ID_specialty = :id_specialty';
    $parameters['id_specialty'] = $id_specialty;
}

if ($specialty_code !== '') {
    $conditions[] = 'specialty_code = :specialty_code';
    $parameters['specialty_code'] = $specialty_code;
}

if ($name !== '') {
    $conditions[] = 'name LIKE :name';
    $parameters['name'] = "%$name%";
}

if ($description !== '') {
    $conditions[] = 'description LIKE :description';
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

    $specialties = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM SPECIALTY $where");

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

$allpages = max(1, (int)ceil($count / $specialty_list));
$page = min($page, $allpages);

$query = db()->prepare(
    "SELECT * FROM SPECIALTY
    $where
    ORDER BY ID_specialty
    LIMIT :limit OFFSET :offset"
);

foreach ($parameters as $key => $value) {
    $query->bindValue(
        ':' . $key,
        $value,
        is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR
    );
}

$query->bindValue(':limit', $specialty_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $specialty_list,PDO::PARAM_INT);

$query->execute();

$specialties = $query->fetchAll(PDO::FETCH_ASSOC);
