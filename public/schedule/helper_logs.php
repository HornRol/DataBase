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

function schedule_marks(array $ids): string {
    if (!$ids) {
        throw new InvalidArgumentException('Порожній список.');
    }
    return implode(',', array_fill(0, count($ids), '?'));
}

function delete_schedules(array $ids): int {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $marks = schedule_marks($ids);
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare("
            DELETE FROM `GRADES`
            WHERE ID_attendance IN (
                SELECT ID_attendance FROM ATTENDANCE
                WHERE ID_schedule IN ($marks)
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `ATTENDANCE` WHERE ID_schedule IN ($marks)");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `SCHEDULE` WHERE ID_schedule IN ($marks)");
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

function selected_schedule_id(array $ids): ?array {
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

    if ($variable === 'name_group') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT group_name, group_name FROM `GROUP`
                 WHERE group_name IN (SELECT DISTINCT name_group FROM SCHEDULE)
                 ORDER BY group_name"
            );
        } else {
            $q = db()->prepare(
                "SELECT group_name, group_name FROM `GROUP`
                 ORDER BY group_name"
            );
        }
    } else if ($variable === 'subject_code') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT ID_subject, name FROM SUBJECT
                 WHERE ID_subject IN (SELECT DISTINCT subject_code FROM SCHEDULE)
                 ORDER BY name"
            );
        } else {
            $q = db()->prepare(
                "SELECT ID_subject, name FROM SUBJECT
                 ORDER BY name"
            );
        }
    } else if ($variable === 'ID_teacher') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT ID_teacher, CONCAT_WS(' ', last_name, first_name, patronymic)
                 FROM TEACHER
                 WHERE ID_teacher IN (SELECT DISTINCT ID_teacher FROM SCHEDULE)
                 ORDER BY last_name, first_name, patronymic"
            );
        } else {
            $q = db()->prepare(
                "SELECT ID_teacher, CONCAT_WS(' ', last_name, first_name, patronymic)
                 FROM TEACHER
                 ORDER BY last_name, first_name, patronymic"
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
    foreach (['name_group', 'subject_code', 'ID_teacher', 'lesson_date', 'lesson_time', 'lesson_type', 'classroom', 'link', 'status', 'description'] as $field) {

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

    if ($data['name_group'] === '' ||
        mb_strlen($data['name_group'], 'UTF-8') > 10) {
        flash('fail', 'Перевірте формат поля «Група».', 'name_group');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `GROUP` WHERE group_name = ?');
        $query->execute([$data['name_group']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Група».', 'name_group');
            $hasErrors = true;
        }
    }

    if ($data['subject_code'] === '' ||
        mb_strlen($data['subject_code'], 'UTF-8') > 6) {
        flash('fail', 'Перевірте формат поля «Предмет».', 'subject_code');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `SUBJECT` WHERE ID_subject = ?');
        $query->execute([$data['subject_code']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Предмет».', 'subject_code');
            $hasErrors = true;
        }
    }

    if ($data['ID_teacher'] === '' ||
        filter_var($data['ID_teacher'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Перевірте формат поля «Викладач».', 'ID_teacher');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `TEACHER` WHERE ID_teacher = ?');
        $query->execute([$data['ID_teacher']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Викладач».', 'ID_teacher');
            $hasErrors = true;
        }
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $data['lesson_date']);

    if ($data['lesson_date'] === '' ||
        !$date ||
        $date->format('Y-m-d') !== $data['lesson_date'] ||
        (int)$date->format('Y') < 1000) {
        flash('fail', 'Перевірте формат поля «Дата заняття».', 'lesson_date');
        $hasErrors = true;
    }
    if (strlen($data['lesson_time']) === 5) $data['lesson_time'] .= ':00';
    $date = DateTimeImmutable::createFromFormat('!H:i:s', $data['lesson_time']);

    if ($data['lesson_time'] === '' ||
        !$date ||
        $date->format('H:i:s') !== $data['lesson_time']) {
        flash('fail', 'Перевірте формат поля «Час заняття».', 'lesson_time');
        $hasErrors = true;
    }

    if ($data['lesson_type'] === '' ||
        mb_strlen($data['lesson_type'], 'UTF-8') > 30) {
        flash('fail', 'Перевірте формат поля «Тип заняття».', 'lesson_type');
        $hasErrors = true;
    }

    if ($data['classroom'] !== '' && (mb_strlen($data['classroom'], 'UTF-8') > 50)) {
        flash('fail', 'Перевірте формат поля «Аудиторія».', 'classroom');
        $hasErrors = true;
    }
    if ($data['classroom'] === '') $data['classroom'] = null;

    if ($data['link'] !== '' && (mb_strlen($data['link'], 'UTF-8') > 500 ||
        !filter_var($data['link'], FILTER_VALIDATE_URL) ||
        !preg_match('~^https?://~i', $data['link']))) {
        flash('fail', 'Перевірте формат поля «Посилання».', 'link');
        $hasErrors = true;
    }
    if ($data['link'] === '') $data['link'] = null;

    if ($data['status'] === '' ||
        mb_strlen($data['status'], 'UTF-8') > 30) {
        flash('fail', 'Перевірте формат поля «Статус».', 'status');
        $hasErrors = true;
    }

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».', 'description');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    if ($hasErrors) return null;

    $sql = 'SELECT 1 FROM `SCHEDULE`
            WHERE name_group = :name_group
              AND subject_code = :subject_code
              AND ID_teacher = :ID_teacher
              AND lesson_date = :lesson_date
              AND lesson_time = :lesson_time
              AND lesson_type = :lesson_type
              AND status = :status';

    $parameters = [
        'name_group' => $data['name_group'],
        'subject_code' => $data['subject_code'],
        'ID_teacher' => $data['ID_teacher'],
        'lesson_date' => $data['lesson_date'],
        'lesson_time' => $data['lesson_time'],
        'lesson_type' => $data['lesson_type'],
        'status' => $data['status']
    ];

    if ($id !== null) {
        $sql .= ' AND ID_schedule <> :id';
        $parameters['id'] = $id;
    }

    $query = db()->prepare($sql . ' LIMIT 1');
    $query->execute($parameters);

    if ($query->fetchColumn()) {
        flash('fail', 'Таке заняття вже є в розкладі.');
        return null;
    }

    return $data;
}
