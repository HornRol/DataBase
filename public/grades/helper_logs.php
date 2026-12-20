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

function grades_marks(array $ids): string {
    if (!$ids) {
        throw new InvalidArgumentException('Порожній список.');
    }
    return implode(',', array_fill(0, count($ids), '?'));
}

function delete_grades(array $ids): int {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $marks = grades_marks($ids);
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare("DELETE FROM `GRADES` WHERE ID_grade IN ($marks)");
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

function selected_grades_id(array $ids): ?array {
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

    if ($variable === 'ID_attendance') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT a.ID_attendance,
                        CONCAT_WS(' · ', CONCAT_WS(' ', st.last_name, st.first_name, st.patronymic),
                                  st.group_name, sub.name, s.lesson_date, s.lesson_time, s.lesson_type,
                                  CASE WHEN a.is_present = 1 THEN 'Присутній'
                                       WHEN a.is_present = 0 THEN 'Відсутній'
                                       ELSE 'Невідомо' END)
                 FROM ATTENDANCE a
                 JOIN STUDENT st ON st.ID_student = a.ID_student
                 JOIN SCHEDULE s ON s.ID_schedule = a.ID_schedule
                 JOIN SUBJECT sub ON sub.ID_subject = s.subject_code
                 WHERE a.ID_attendance IN (SELECT DISTINCT ID_attendance FROM GRADES)
                 ORDER BY st.last_name, st.first_name, s.lesson_date, s.lesson_time, a.ID_attendance"
            );
        } else {
            $q = db()->prepare(
                "SELECT a.ID_attendance,
                        CONCAT_WS(' · ', CONCAT_WS(' ', st.last_name, st.first_name, st.patronymic),
                                  st.group_name, sub.name, s.lesson_date, s.lesson_time, s.lesson_type,
                                  CASE WHEN a.is_present = 1 THEN 'Присутній'
                                       WHEN a.is_present = 0 THEN 'Відсутній'
                                       ELSE 'Невідомо' END)
                 FROM ATTENDANCE a
                 JOIN STUDENT st ON st.ID_student = a.ID_student
                 JOIN SCHEDULE s ON s.ID_schedule = a.ID_schedule
                 JOIN SUBJECT sub ON sub.ID_subject = s.subject_code
                 ORDER BY st.last_name, st.first_name, s.lesson_date, s.lesson_time, a.ID_attendance"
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
        "SELECT a.ID_attendance,
                CONCAT_WS(' · ', CONCAT_WS(' ', st.last_name, st.first_name, st.patronymic),
                          st.group_name, sub.name, s.lesson_date, s.lesson_time, s.lesson_type,
                          CASE WHEN a.is_present = 1 THEN 'Присутній'
                               WHEN a.is_present = 0 THEN 'Відсутній'
                               ELSE 'Невідомо' END)
         FROM ATTENDANCE a
         JOIN STUDENT st ON st.ID_student = a.ID_student
         JOIN SCHEDULE s ON s.ID_schedule = a.ID_schedule
         JOIN SUBJECT sub ON sub.ID_subject = s.subject_code"
    );
    $q->execute();
    $attendanceNames = $q->fetchAll(PDO::FETCH_KEY_PAIR);

    foreach ($arr as $i => $row) {
        $arr[$i]['attendance_name'] = $attendanceNames[$row['ID_attendance']] ?? 'Невідомо';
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
    foreach (['ID_attendance', 'score', 'grade_type', 'updated_at', 'description'] as $field) {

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

    if ($data['ID_attendance'] === '' ||
        filter_var($data['ID_attendance'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Перевірте формат поля «Запис відвідування».');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `ATTENDANCE` WHERE ID_attendance = ?');
        $query->execute([$data['ID_attendance']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Запис відвідування».');
            $hasErrors = true;
        }
    }

    $data['score'] = str_replace(',', '.', $data['score']);

    if ($data['score'] === '' ||
        !preg_match('/^[0-9]{1,3}([.][0-9]{1,2})?$/D', $data['score']) ||
        (float)$data['score'] > 100) {
        flash('fail', 'Перевірте формат поля «Бал».');
        $hasErrors = true;
    }

    if ($data['grade_type'] === '' ||
        mb_strlen($data['grade_type'], 'UTF-8') > 30) {
        flash('fail', 'Перевірте формат поля «Тип оцінки».');
        $hasErrors = true;
    }

    $data['updated_at'] = str_replace('T', ' ', $data['updated_at']);
    if (strlen($data['updated_at']) === 16) $data['updated_at'] .= ':00';
    $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $data['updated_at']);

    if ($data['updated_at'] !== '' && (!$date ||
        $date->format('Y-m-d H:i:s') !== $data['updated_at'] ||
        (int)$date->format('Y') < 1000)) {
        flash('fail', 'Перевірте формат поля «Дата й час оновлення».');
        $hasErrors = true;
    }
    if ($data['updated_at'] === '') $data['updated_at'] = null;

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    return $hasErrors ? null : $data;
}
