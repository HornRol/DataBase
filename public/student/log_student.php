<?php
require_once __DIR__ . '/helper_logs.php';
if (!empty($show_delete)) {
    $messages = take_flash();
    return;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$student_list = 50;

$where = '';
$parameters = [];
$conditions = [];

$type = (string)($_GET['type'] ?? 'start');

$messages = take_flash() ?? [];
// Отримання параметрів 
$id_student = (int)($_GET['id_student'] ?? $_GET['ID_student'] ?? 0);
$first_name = trim((string)($_GET['first_name'] ?? ''));
$last_name = trim((string)($_GET['last_name'] ?? ''));
$patronymic = trim((string)($_GET['patronymic'] ?? ''));
$birth_date = trim((string)($_GET['birth_date'] ?? ''));
$phone = trim((string)($_GET['phone'] ?? ''));
$email = trim((string)($_GET['email'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));
$group_name = trim((string)($_GET['group_name'] ?? ''));
$description = trim((string)($_GET['description'] ?? ''));

if ($id_student > 0) {
    $conditions[] = 'ID_student = :id_student';
    $parameters['id_student'] = $id_student;
}

if ($first_name !== '') {
    $conditions[] = 'first_name LIKE :first_name';
    $parameters['first_name'] = "%$first_name%";
}

if ($last_name !== '') {
    $conditions[] = 'last_name LIKE :last_name';
    $parameters['last_name'] = "%$last_name%";
}

if ($patronymic !== '') {
    $conditions[] = 'patronymic LIKE :patronymic';
    $parameters['patronymic'] = "%$patronymic%";
}

if ($birth_date !== '') {
    $conditions[] = 'birth_date = :birth_date';
    $parameters['birth_date'] = $birth_date;
}

if ($phone !== '') {
    $conditions[] = 'phone LIKE :phone';
    $parameters['phone'] = "%$phone%";
}

if ($email !== '') {
    $conditions[] = 'email LIKE :email';
    $parameters['email'] = "%$email%";
}

if ($status !== '') {
    $conditions[] = 'status = :status';
    $parameters['status'] = $status;
}

if ($group_name !== '') {
    $conditions[] = 'group_name = :group_name';
    $parameters['group_name'] = $group_name;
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

    $students = [];
    $count = 0;
    $allpages = 1;
    $page = 1;

    $messages = array_merge($messages, take_flash() ?? []);

    return;
}

$query = db()->prepare("SELECT COUNT(*) FROM STUDENT $where");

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
$allpages = max(1, (int)ceil($count / $student_list));
$page = min($page, $allpages);

// Отримання записів
$query = db()->prepare(
    "SELECT * FROM STUDENT
    $where
    ORDER BY ID_student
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
$query->bindValue(':limit', $student_list, PDO::PARAM_INT);

$query->bindValue(':offset',($page - 1) * $student_list,PDO::PARAM_INT);

$query->execute();

$students = $query->fetchAll(PDO::FETCH_ASSOC);
