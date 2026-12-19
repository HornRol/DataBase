<?php
require_once __DIR__ . '/helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$group_list = 50;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
// Отримання параметрів
$group_name = trim((string)($_GET['group_name'] ?? ''));
$id_specialty = trim((string)($_GET['id_specialty'] ?? $_GET['ID_specialty'] ?? ''));
$enrollment_year = trim((string)($_GET['enrollment_year'] ?? ''));
$comment = trim((string)($_GET['comment'] ?? ''));

if ($group_name !== '') {
    $conditions[] = 'group_name = :group_name';
    $parameters['group_name'] = $group_name;
}

if ($id_specialty !== '') {
    $conditions[] = 'ID_specialty = :id_specialty';
    $parameters['id_specialty'] = $id_specialty;
}

if ($enrollment_year !== '') {
    $conditions[] = 'enrollment_year = :enrollment_year';
    $parameters['enrollment_year'] = $enrollment_year;
}

if ($comment !== '') {
    $conditions[] = 'comment LIKE :comment';
    $parameters['comment'] = "%$comment%";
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

    $groups = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM `GROUP` $where");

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
$allpages = max(1, (int)ceil($count / $group_list));
$page = min($page, $allpages);

// Отримання записів
$query = db()->prepare(
    "SELECT * FROM `GROUP`
    $where
    ORDER BY group_name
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
$query->bindValue(':limit', $group_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $group_list,PDO::PARAM_INT);

$query->execute();

$groups = $query->fetchAll(PDO::FETCH_ASSOC);
