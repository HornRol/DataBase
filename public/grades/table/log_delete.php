<?php
require_once __DIR__ . '/../helper_logs.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $method === 'POST' ? ($_POST['type'] ?? '') : ($_GET['type'] ?? 'start');

$show_delete = false;

if ($method === 'GET' && $action === 'confirm_delete') {
    $raw = $_GET['selected_id'] ?? [];
    $ids = is_array($raw) && count($raw) <= 50
        ? selected_grades_id($raw)
        : null;

    if (!$ids) {
        flash('fail', 'Виберіть від 1 до 50 записів.');
        redirect('grades.php');
        exit;
    }

    $ids = array_values(array_unique($ids));
    try {
        $marks = grades_marks($ids);
        $query = db()->prepare(
            "SELECT g.*, CONCAT_WS(' ', st.last_name, st.first_name, st.patronymic) AS student_name,
                   gr.group_name, a.is_present, sub.name AS subject_name, s.lesson_type,
                   CONCAT_WS(' ', t.last_name, t.first_name, t.patronymic) AS teacher_name,
                   s.lesson_date, s.lesson_time
            FROM GRADES g
            LEFT JOIN ATTENDANCE a ON a.ID_attendance = g.ID_attendance
            LEFT JOIN STUDENT st ON st.ID_student = a.ID_student
            LEFT JOIN SCHEDULE s ON s.ID_schedule = a.ID_schedule
            LEFT JOIN SUBJECT sub ON sub.ID_subject = s.ID_subject
    LEFT JOIN `GROUP` gr ON gr.ID_group = st.ID_group
            LEFT JOIN TEACHER t ON t.ID_teacher = s.ID_teacher
            WHERE g.ID_grade IN ($marks) ORDER BY g.ID_grade"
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
        redirect('grades.php');
        exit;
    }

    $confirmation = bin2hex(random_bytes(24));
    $_SESSION['grades_delete'] = [
        'ids' => $ids,
        'token' => $confirmation,
        'expires' => time() + 600
    ];
    $show_delete = true;
    return;
}

if ($method === 'POST' && $action === 'delete') {
    csrf_token_check();

    $pending = $_SESSION['grades_delete'] ?? null;
    $confirmation = $_POST['confirmation'] ?? '';
    if (!is_array($pending) || !is_string($confirmation)
        || !isset($pending['token'], $pending['expires'], $pending['ids'])
        || !hash_equals($pending['token'], $confirmation)
        || $pending['expires'] <= time()) {
        flash('fail', 'Підтвердження застаріло. Виберіть записів повторно.');
        redirect('grades.php');
        exit;
    }

    unset($_SESSION['grades_delete']);
    
    try {
        $deleted = delete_grades($pending['ids']);
        flash('success', 'Видалено записів: ' . $deleted);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        flash('fail', 'Не вдалося видалити весь список. Перевірте пов’язані записи.');
    }

    redirect('grades.php');
    exit;
}
