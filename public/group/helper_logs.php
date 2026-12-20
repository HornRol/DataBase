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

function group_marks(array $ids): string {
    if (!$ids) {
        throw new InvalidArgumentException('Порожній список.');
    }
    return implode(',', array_fill(0, count($ids), '?'));
}

function delete_groups(array $ids): int {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $marks = group_marks($ids);
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare("
            DELETE FROM `GRADES`
            WHERE ID_attendance IN (
                SELECT ID_attendance FROM ATTENDANCE
                WHERE ID_student IN (
                    SELECT ID_student FROM STUDENT
                    WHERE ID_group IN ($marks)
                )
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("
            DELETE FROM `ATTENDANCE`
            WHERE ID_student IN (
                SELECT ID_student FROM STUDENT
                WHERE ID_group IN ($marks)
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `STUDENT` WHERE ID_group IN ($marks)");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `GROUP` WHERE ID_group IN ($marks)");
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

function selected_group_id(array $ids): ?array {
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

    if ($variable === 'ID_specialty') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT ID_specialty, name FROM SPECIALTY
                 WHERE ID_specialty IN (SELECT DISTINCT ID_specialty FROM `GROUP`)
                 ORDER BY name"
            );
        } else {
            $q = db()->prepare(
                "SELECT ID_specialty, name FROM SPECIALTY
                 ORDER BY name"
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
    foreach ($arr as $i => $row) {
        $arr[$i]['specialty_name'] = $row['specialty_name'] ?? 'Невідомо';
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
    foreach (['group_name', 'ID_specialty', 'enrollment_year', 'comment'] as $field) {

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

    if (($data['group_name'] === '' ||
        mb_strlen($data['group_name'], 'UTF-8') > 10)) {
        flash('fail', 'Перевірте формат поля «Назва групи».', 'group_name');
        $hasErrors = true;
    }

    if ($data['ID_specialty'] === '' ||
        filter_var($data['ID_specialty'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Перевірте формат поля «Спеціальність».', 'ID_specialty');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `SPECIALTY` WHERE ID_specialty = ?');
        $query->execute([$data['ID_specialty']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Спеціальність».', 'ID_specialty');
            $hasErrors = true;
        }
    }

    if ($data['enrollment_year'] === '' ||
        filter_var($data['enrollment_year'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Перевірте формат поля «Рік вступу».', 'enrollment_year');
        $hasErrors = true;
    }

    if ($data['comment'] !== '' && (strlen($data['comment']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Коментар».', 'comment');
        $hasErrors = true;
    }
    if ($data['comment'] === '') $data['comment'] = null;

    if ($hasErrors) return null;

    $sql = 'SELECT 1 FROM `GROUP`
            WHERE group_name = :group_name
              AND ID_specialty = :ID_specialty
              AND enrollment_year = :enrollment_year';

    $parameters = [
        'group_name' => $data['group_name'],
        'ID_specialty' => $data['ID_specialty'],
        'enrollment_year' => $data['enrollment_year']
    ];

    if ($id !== null) {
        $sql .= ' AND ID_group <> :id';
        $parameters['id'] = $id;
    }

    $query = db()->prepare($sql . ' LIMIT 1');
    $query->execute($parameters);

    if ($query->fetchColumn()) {
        flash('fail', 'Група з такими даними вже існує.', 'group_name');
        return null;
    }

    return $data;
}
