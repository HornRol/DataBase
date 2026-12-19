<?php
require_once __DIR__ . '/helper_logs.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'start');

$show_delete = false;

// Перевіряємо вибір перед показом підтвердження.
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
        $query = db()->prepare('SELECT * FROM SPECIALTY_DEPARTMENT WHERE ID_department = ? AND ID_specialty = ?');
        foreach ($ids as $id) {
            $query->execute(explode(':', $id, 2));
            $row = $query->fetch(PDO::FETCH_ASSOC);
            if ($row) $selected[] = $row;
        }
        if (count($selected) !== count($ids)) {
            throw new RuntimeException('Список змінився.');
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося перевірити вибрані записи.');
        redirect('specialty_department.php');
        exit;
    }

    // Підтвердження стосується саме показаного списку записів.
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
