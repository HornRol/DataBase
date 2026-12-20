<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helper.php';

function message_out(array $messages): void {
    foreach ($messages as $msg) {
        $class = $msg['type'] === 'success' ? 'success' : 'error';
        echo '<div class="message ' . $class . '">'
            . h($msg['text']) . '</div>';
    }
}

function attendance_marks(array $ids): string {
    if (!$ids) {
        throw new InvalidArgumentException('Порожній список.');
    }
    return implode(',', array_fill(0, count($ids), '?'));
}

function delete_attendance(array $ids): int {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $marks = attendance_marks($ids);
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare("SELECT 1 FROM GRADES WHERE ID_attendance IN ($marks) LIMIT 1 FOR UPDATE");
        $query->execute($ids);
        if ($query->fetchColumn()) {
            throw new DomainException('Є пов’язані оцінки. Спочатку видаліть їх окремо.');
        }

        $query = $pdo->prepare("DELETE FROM `ATTENDANCE` WHERE ID_attendance IN ($marks)");
        $query->execute($ids);
        $deleted = $query->rowCount();
        if ($deleted !== count($ids)) {
            throw new RuntimeException('Список записів змінився.');
        }
        $pdo->commit();
        return $deleted;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function selected_attendance_id(array $ids): ?array {
    if (count($ids) === 0) {
        return null;
    }

    $id_arr = [];

    foreach($ids as $id){
        $id_a = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]); 
        if($id_a === false){
            flash('fail', 'Виберіть коректний ID.');
            return null;
        }
        $id_arr[] = $id_a;
    }
    
    return $id_arr;
}

function unique(string $variable, string $selected = '', bool $filter = false): string {

    if ($variable === 'ID_student') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT ID_student,
                        CONCAT_WS(' · ', CONCAT_WS(' ', last_name, first_name, patronymic), group_name)
                 FROM STUDENT
                 WHERE ID_student IN (SELECT DISTINCT ID_student FROM ATTENDANCE)
                 ORDER BY last_name, first_name, patronymic"
            );
        } else {
            $q = db()->prepare(
                "SELECT ID_student,
                        CONCAT_WS(' · ', CONCAT_WS(' ', last_name, first_name, patronymic), group_name)
                 FROM STUDENT
                 ORDER BY last_name, first_name, patronymic"
            );
        }
    } else if ($variable === 'ID_schedule') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT s.ID_schedule,
                        CONCAT_WS(' · ', sub.name, COALESCE(s.name_group, 'Без групи'),
                                  s.lesson_date, s.lesson_time, s.lesson_type,
                                  CONCAT_WS(' ', t.last_name, t.first_name, t.patronymic))
                 FROM SCHEDULE s
                 JOIN SUBJECT sub ON sub.ID_subject = s.subject_code
                 JOIN TEACHER t ON t.ID_teacher = s.ID_teacher
                 WHERE s.ID_schedule IN (SELECT DISTINCT ID_schedule FROM ATTENDANCE)
                 ORDER BY s.lesson_date, s.lesson_time, sub.name, s.ID_schedule"
            );
        } else {
            $q = db()->prepare(
                "SELECT s.ID_schedule,
                        CONCAT_WS(' · ', sub.name, COALESCE(s.name_group, 'Без групи'),
                                  s.lesson_date, s.lesson_time, s.lesson_type,
                                  CONCAT_WS(' ', t.last_name, t.first_name, t.patronymic))
                 FROM SCHEDULE s
                 JOIN SUBJECT sub ON sub.ID_subject = s.subject_code
                 JOIN TEACHER t ON t.ID_teacher = s.ID_teacher
                 ORDER BY s.lesson_date, s.lesson_time, sub.name, s.ID_schedule"
            );
        }
    } else {
        throw new InvalidArgumentException('Недозволений стовпець');
    }

    $q->execute();
    $arr = $q->fetchAll(PDO::FETCH_KEY_PAIR);

    $v = '';
    foreach ($arr as $id => $name) {
        $check = (string)$id === $selected ? ' selected' : '';
        $v .= '<option value="' . h((string)$id) . '"' . $check . '>'
            . h((string)$name) . '</option>' . "\n";
    }

    return $v;
}

function chang_fild(array $arr): array {
    if (!$arr) {
        return $arr;
    }

    $q = db()->prepare(
        "SELECT ID_student,
                CONCAT_WS(' · ', CONCAT_WS(' ', last_name, first_name, patronymic), group_name)
         FROM STUDENT"
    );
    $q->execute();
    $students = $q->fetchAll(PDO::FETCH_KEY_PAIR);

    $q = db()->prepare(
        "SELECT s.ID_schedule,
                CONCAT_WS(' · ', sub.name, COALESCE(s.name_group, 'Без групи'),
                          s.lesson_date, s.lesson_time, s.lesson_type,
                          CONCAT_WS(' ', t.last_name, t.first_name, t.patronymic))
         FROM SCHEDULE s
         JOIN SUBJECT sub ON sub.ID_subject = s.subject_code
         JOIN TEACHER t ON t.ID_teacher = s.ID_teacher"
    );
    $q->execute();
    $lessons = $q->fetchAll(PDO::FETCH_KEY_PAIR);

    foreach ($arr as $i => $row) {
        $arr[$i]['student_name'] = $students[$row['ID_student']] ?? 'Невідомо';
        $arr[$i]['lesson_name'] = $lessons[$row['ID_schedule']] ?? 'Невідомо';
        if ((string)$row['is_present'] === '1') {
            $arr[$i]['presence_name'] = 'Присутній';
        } else if ((string)$row['is_present'] === '0') {
            $arr[$i]['presence_name'] = 'Відсутній';
        } else {
            $arr[$i]['presence_name'] = 'Невідомо';
        }
    }

    return $arr;
}

function next_page_url(int $page, array $parameters): string {
    $parameters['page'] = $page + 1;
    return '?' . http_build_query($parameters);
}

function prev_page_url(int $page, array $parameters): string {
    $parameters['page'] = max(1, $page - 1);
    return '?' . http_build_query($parameters);
}

function valid(array &$record): ?array
{
    $hasErrors = false;
    $data = [];
    foreach (['ID_student', 'ID_schedule', 'is_present', 'description'] as $field) {

        $value = $_POST[$field] ?? '';

        if (!is_string($value) || str_contains($value, chr(0))) {
            $hasErrors = true;
            flash('fail', 'Некоректний формат поля.');
            $data[$field] = '';
            continue;
        }

        $data[$field] = trim($value);
    }

    $record = $data;

    if ($hasErrors) {
        return null;
    }

    if ($data['ID_student'] === '' ||
        filter_var($data['ID_student'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Перевірте формат поля «Студент».');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `STUDENT` WHERE ID_student = ?');
        $query->execute([$data['ID_student']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Студент».');
            $hasErrors = true;
        }
    }

    if ($data['ID_schedule'] === '' ||
        filter_var($data['ID_schedule'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Перевірте формат поля «Заняття».');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `SCHEDULE` WHERE ID_schedule = ?');
        $query->execute([$data['ID_schedule']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Заняття».');
            $hasErrors = true;
        }
    }

    if ($data['is_present'] === '' ||
        !in_array($data['is_present'], ['0', '1'], true)) {
        flash('fail', 'Перевірте формат поля «Присутність».');
        $hasErrors = true;
    }

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    return $hasErrors ? null : $data;
}
