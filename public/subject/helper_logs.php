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

function subject_marks(array $ids): string {
    if (!$ids) {
        throw new InvalidArgumentException('Порожній список.');
    }
    return implode(',', array_fill(0, count($ids), '?'));
}

function delete_subjects(array $ids): int {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $marks = subject_marks($ids);
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare("
            DELETE FROM `GRADES`
            WHERE ID_attendance IN (
                SELECT ID_attendance FROM ATTENDANCE
                WHERE ID_schedule IN (
                    SELECT ID_schedule FROM SCHEDULE
                    WHERE subject_code IN ($marks)
                )
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("
            DELETE FROM `ATTENDANCE`
            WHERE ID_schedule IN (
                SELECT ID_schedule FROM SCHEDULE
                WHERE subject_code IN ($marks)
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `SCHEDULE` WHERE subject_code IN ($marks)");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `SUBJECT` WHERE ID_subject IN ($marks)");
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

function selected_subject_id(array $ids): ?array {
    if (count($ids) === 0) {
        return null;
    }

    $id_arr = [];

    foreach($ids as $id){
        if (!is_string($id) || $id === '' || mb_strlen($id) > 6) {
            return null;
        }
        $id_arr[] = $id;
    }
    
    return $id_arr;
}

function unique(string $variable, string $selected = ''): string {
    if ($variable === 'ID_subject') {
        $q = db()->prepare('SELECT ID_subject, name FROM SUBJECT ORDER BY name');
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

function valid(array &$record, ?string $id = null): ?array
{
    $hasErrors = false;
    $data = [];
    foreach (['ID_subject', 'name', 'total_hours', 'assessment_type', 'course_year', 'semester', 'description'] as $field) {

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

    if (($data['ID_subject'] === '' ||
        mb_strlen($data['ID_subject'], 'UTF-8') > 6)) {
        flash('fail', 'Перевірте формат поля «Код предмета».', 'ID_subject');
        $hasErrors = true;
    }

    if ($data['name'] === '' ||
        mb_strlen($data['name'], 'UTF-8') > 150) {
        flash('fail', 'Перевірте формат поля «Назва».', 'name');
        $hasErrors = true;
    }

    if ($data['total_hours'] !== '' && (filter_var($data['total_hours'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false)) {
        flash('fail', 'Перевірте формат поля «Загальна кількість годин».', 'total_hours');
        $hasErrors = true;
    }
    if ($data['total_hours'] === '') $data['total_hours'] = null;

    if ($data['assessment_type'] !== '' && (mb_strlen($data['assessment_type'], 'UTF-8') > 50)) {
        flash('fail', 'Перевірте формат поля «Форма контролю».', 'assessment_type');
        $hasErrors = true;
    }
    if ($data['assessment_type'] === '') $data['assessment_type'] = null;

    if ($data['course_year'] !== '' && (filter_var($data['course_year'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false)) {
        flash('fail', 'Перевірте формат поля «Курс».', 'course_year');
        $hasErrors = true;
    }
    if ($data['course_year'] === '') $data['course_year'] = null;

    if ($data['semester'] !== '' && (filter_var($data['semester'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false)) {
        flash('fail', 'Перевірте формат поля «Семестр».', 'semester');
        $hasErrors = true;
    }
    if ($data['semester'] === '') $data['semester'] = null;

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».', 'description');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    if ($hasErrors) return null;

    $sql = 'SELECT 1 FROM `SUBJECT`
            WHERE ID_subject = :ID_subject
              AND name = :name';

    $parameters = [
        'ID_subject' => $data['ID_subject'],
        'name' => $data['name']
    ];

    if ($id !== null) {
        $sql .= ' AND ID_subject <> :id';
        $parameters['id'] = $id;
    }

    $query = db()->prepare($sql . ' LIMIT 1');
    $query->execute($parameters);

    if ($query->fetchColumn()) {
        flash('fail', 'Предмет із таким кодом і назвою вже існує.', 'ID_subject');
        return null;
    }

    return $data;
}
