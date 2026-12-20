<?php
require_once __DIR__ . '/../helper_logs.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'start');

$show_delete = false;

if ($method === 'GET' && $action === 'confirm_delete') {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) && count($raw) <= 50
        ? selected_specialty_department_id($raw)
        : null;

    if (!$ids) {
        flash('fail', 'Виберіть від 1 до 50 записів.');
        redirect('specialty_department.php');
        exit;
    }

    $ids = array_values(array_unique($ids));
    try {
        $selected = [];
        $query = db()->prepare(
            "SELECT sd.*, sp.name AS specialty_name, d.name AS department_name
            FROM SPECIALTY_DEPARTMENT sd
            LEFT JOIN SPECIALTY sp ON sp.ID_specialty = sd.ID_specialty
            LEFT JOIN DEPARTMENT d ON d.ID_department = sd.ID_department
            WHERE sd.ID_department = ? AND sd.ID_specialty = ?"
        );
        foreach ($ids as $id) {
            $query->execute(explode(':', $id, 2));
            $row = $query->fetch(PDO::FETCH_ASSOC);
            if ($row) $selected[] = $row;
        }
        if (count($selected) !== count($ids)) {
            throw new RuntimeException('Список змінився.');
        }
        $selected = chang_fild($selected);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося перевірити вибрані записи.');
        redirect('specialty_department.php');
        exit;
    }

    $confirmation = bin2hex(random_bytes(24));
    $_SESSION['specialty_department_delete'] = [
        'ids' => $ids,
        'token' => $confirmation,
        'expires' => time() + 600
    ];
    $show_delete = true;
    return;
}

if ($method === 'POST' && $action === 'delete') {
    csrf_token_check();

    $pending = $_SESSION['specialty_department_delete'] ?? null;
    $confirmation = $_POST['confirmation'] ?? '';
    if (!is_array($pending) || !is_string($confirmation)
        || !isset($pending['token'], $pending['expires'], $pending['ids'])
        || !hash_equals($pending['token'], $confirmation)
        || $pending['expires'] <= time()) {
        flash('fail', 'Підтвердження застаріло. Виберіть записів повторно.');
        redirect('specialty_department.php');
        exit;
    }

    unset($_SESSION['specialty_department_delete']);
    
    try {
        $deleted = delete_specialty_departments($pending['ids']);
        flash('success', 'Видалено записів: ' . $deleted);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося видалити весь список. Перевірте пов’язані записи.');
    }

    redirect('specialty_department.php');
    exit;
}
