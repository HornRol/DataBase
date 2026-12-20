<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helper.php';

function message_out(array $messages, ?string $field = null): void {
    foreach ($messages as $msg) {
        if (($msg['field'] ?? null) !== $field) {
            continue;
        }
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

function unique(string $variable, string $selected = '', bool $filter = false,
                string $group = '', string $student = ''): string {
    if ($variable === 'ID_group') {
        $q = db()->prepare('SELECT ID_group, group_name FROM `GROUP` ORDER BY group_name');
        $q->execute();
    } elseif ($variable === 'ID_student') {
        if ($group === '') return '';
        $q = db()->prepare(
            "SELECT ID_student, CONCAT_WS(' ', last_name, first_name, patronymic)
             FROM STUDENT WHERE ID_group = ?
             ORDER BY last_name, first_name, ID_student"
        );
        $q->execute([$group]);
    } elseif ($variable === 'ID_attendance') {
        if ($group === '' || $student === '') return '';
        $sql = "SELECT a.ID_attendance,
                       CONCAT_WS(' · ', sub.name, s.lesson_type, s.lesson_date, s.lesson_time,
                                 CONCAT_WS(' ', t.last_name, t.first_name, t.patronymic),
                                 IF(a.is_present = 1, 'Присутній', 'Відсутній'))
                FROM ATTENDANCE a
                JOIN STUDENT st ON st.ID_student = a.ID_student
                JOIN SCHEDULE s ON s.ID_schedule = a.ID_schedule
                JOIN SUBJECT sub ON sub.ID_subject = s.ID_subject
                JOIN TEACHER t ON t.ID_teacher = s.ID_teacher
                WHERE st.ID_group = ? AND st.ID_student = ?";
        if ($filter) {
            $sql .= ' AND a.ID_attendance IN (SELECT ID_attendance FROM GRADES)';
        } else {
            $sql .= ' AND s.ID_group = st.ID_group';
        }
        $sql .= ' ORDER BY s.lesson_date, s.lesson_time, a.ID_attendance';
        $q = db()->prepare($sql);
        $q->execute([$group, $student]);
    } else {
        throw new InvalidArgumentException('Недозволений стовпець');
    }

    $arr = $q->fetchAll(PDO::FETCH_KEY_PAIR);
    if (!$arr && $variable === 'ID_student') {
        return '<option value="" disabled>У групі немає студентів</option>';
    }
    if (!$arr && $variable === 'ID_attendance') {
        return '<option value="" disabled>Немає доступних занять</option>';
    }

    $v = '';
    foreach ($arr as $id => $name) {
        $check = (string)$id === $selected ? ' selected' : '';
        $v .= '<option value="' . h((string)$id) . '"' . $check . '>'
            . h((string)$name) . '</option>' . "\n";
    }

    return $v;
}

function chang_fild(array $arr): array {
    foreach ($arr as $i => $row) {
        $arr[$i]['presence_name'] = (string)$row['is_present'] === '1' ? 'Присутній' : 'Відсутній';
        $arr[$i]['attendance_name'] = implode(' · ', [
            $row['student_name'], $row['group_name'], $row['subject_name'],
            $row['lesson_type'], $row['teacher_name'], $row['lesson_date'], $row['lesson_time'], $arr[$i]['presence_name']
        ]);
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

function valid(array &$record, ?int $id = null): ?array
{
    $hasErrors = false;
    $data = [];
    foreach (['ID_group', 'ID_student', 'ID_attendance', 'score', 'grade_type', 'updated_at', 'description'] as $field) {

        $value = $_POST[$field] ?? '';

        if (!is_string($value) || str_contains($value, chr(0))) {
            $hasErrors = true;
            flash('fail', 'Некоректний формат поля.', $field);
            $data[$field] = '';
            continue;
        }

        $data[$field] = trim($value);
    }

    $record = $data;

    if ($hasErrors) {
        return null;
    }

    if (filter_var($data['ID_group'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Виберіть групу.', 'ID_group');
        $hasErrors = true;
    } elseif (!preg_match('/^[1-9][0-9]{0,9}$/D', $data['ID_student'])) {
        flash('fail', 'Виберіть студента цієї групи.', 'ID_student');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM STUDENT WHERE ID_group = ? AND ID_student = ?');
        $query->execute([$data['ID_group'], $data['ID_student']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Студент не належить до цієї групи.', 'ID_student');
            $hasErrors = true;
        } elseif (!preg_match('/^[1-9][0-9]{0,9}$/D', $data['ID_attendance'])) {
            flash('fail', 'Виберіть заняття студента.', 'ID_attendance');
            $hasErrors = true;
        } else {
            $query = db()->prepare(
                'SELECT 1 FROM ATTENDANCE a
                 JOIN SCHEDULE s ON s.ID_schedule = a.ID_schedule
                 WHERE a.ID_attendance = ? AND a.ID_student = ? AND s.ID_group = ?'
            );
            $query->execute([$data['ID_attendance'], $data['ID_student'], $data['ID_group']]);
            if (!$query->fetchColumn()) {
                flash('fail', 'Заняття не відповідає групі або студенту.', 'ID_attendance');
                $hasErrors = true;
            }
        }
    }
    unset($data['ID_group'], $data['ID_student']);

    $data['score'] = str_replace(',', '.', $data['score']);

    if ($data['score'] === '' ||
        !preg_match('/^[0-9]{1,3}([.][0-9]{1,2})?$/D', $data['score']) ||
        (float)$data['score'] > 100) {
        flash('fail', 'Перевірте формат поля «Бал».', 'score');
        $hasErrors = true;
    }

    if ($data['grade_type'] === '' ||
        mb_strlen($data['grade_type'], 'UTF-8') > 30) {
        flash('fail', 'Перевірте формат поля «Тип оцінки».', 'grade_type');
        $hasErrors = true;
    }

    $data['updated_at'] = str_replace('T', ' ', $data['updated_at']);
    if (strlen($data['updated_at']) === 16) $data['updated_at'] .= ':00';
    $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $data['updated_at']);

    if ($data['updated_at'] !== '' && (!$date ||
        $date->format('Y-m-d H:i:s') !== $data['updated_at'] ||
        (int)$date->format('Y') < 1000)) {
        flash('fail', 'Перевірте формат поля «Дата й час оновлення».', 'updated_at');
        $hasErrors = true;
    }
    if ($data['updated_at'] === '') $data['updated_at'] = null;

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».', 'description');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    if ($hasErrors) return null;

    $sql = 'SELECT 1 FROM `GRADES`
            WHERE ID_attendance = :ID_attendance
              AND score = :score
              AND grade_type = :grade_type';

    $parameters = [
        'ID_attendance' => $data['ID_attendance'],
        'score' => $data['score'],
        'grade_type' => $data['grade_type']
    ];

    if ($id !== null) {
        $sql .= ' AND ID_grade <> :id';
        $parameters['id'] = $id;
    }

    $query = db()->prepare($sql . ' LIMIT 1');
    $query->execute($parameters);

    if ($query->fetchColumn()) {
        flash('fail', 'Для цього студента на цьому занятті вже є така оцінка цього типу.');
        return null;
    }

    return $data;
}
