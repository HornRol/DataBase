<?php
require_once __DIR__ . '/../helper_logs.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'start');

$show_delete = false;

if ($method === 'GET' && $action === 'confirm_delete') {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) && count($raw) <= 50
        ? selected_schedule_id($raw)
        : null;

    if (!$ids) {
        flash('fail', 'Виберіть від 1 до 50 записів.');
        redirect('schedule.php');
        exit;
    }

    $ids = array_values(array_unique($ids));
    try {
        $marks = schedule_marks($ids);
        $query = db()->prepare(
            "SELECT s.*, sub.name AS subject_name,
                   CONCAT_WS(' ', t.last_name, t.first_name, t.patronymic) AS teacher_name,
                   gr.group_name AS group_label
            FROM SCHEDULE s
            LEFT JOIN SUBJECT sub ON sub.ID_subject = s.subject_code
            LEFT JOIN TEACHER t ON t.ID_teacher = s.ID_teacher
            LEFT JOIN `GROUP` gr ON gr.group_name = s.name_group
            WHERE s.ID_schedule IN ($marks) ORDER BY s.ID_schedule"
        );
        $query->execute($ids);
        $selected = $query->fetchAll(PDO::FETCH_ASSOC);
        if (count($selected) !== count($ids)) {
            throw new RuntimeException('Список змінився.');
        }
        $selected = chang_fild($selected);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося перевірити вибрані записи.');
        redirect('schedule.php');
        exit;
    }

    $confirmation = bin2hex(random_bytes(24));
    $_SESSION['schedule_delete'] = [
        'ids' => $ids,
        'token' => $confirmation,
        'expires' => time() + 600
    ];
    $show_delete = true;
    return;
}

if ($method === 'POST' && $action === 'delete') {
    csrf_token_check();

    $pending = $_SESSION['schedule_delete'] ?? null;
    $confirmation = $_POST['confirmation'] ?? '';
    if (!is_array($pending) || !is_string($confirmation)
        || !isset($pending['token'], $pending['expires'], $pending['ids'])
        || !hash_equals($pending['token'], $confirmation)
        || $pending['expires'] <= time()) {
        flash('fail', 'Підтвердження застаріло. Виберіть записів повторно.');
        redirect('schedule.php');
        exit;
    }

    unset($_SESSION['schedule_delete']);
    
    try {
        $deleted = delete_schedules($pending['ids']);
        flash('success', 'Видалено записів: ' . $deleted);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося видалити весь список. Перевірте пов’язані записи.');
    }

    redirect('schedule.php');
    exit;
}
