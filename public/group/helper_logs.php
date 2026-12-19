<?php

require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/helper.php';

function message_out(array $messages): void {
    foreach ($messages as $msg) {
        $color = $msg['type'] === 'success' ? 'green' : 'red';
        echo '<div style="color:' . $color . ';margin-bottom:10px">'
            . h($msg['text']) . '</div>';
    }
}

// Один параметр запиту для кожного перевіреного ID.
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
                    WHERE group_name IN ($marks)
                )
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("
            DELETE FROM `ATTENDANCE`
            WHERE ID_student IN (
                SELECT ID_student FROM STUDENT
                WHERE group_name IN ($marks)
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `STUDENT` WHERE group_name IN ($marks)");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `GROUP` WHERE group_name IN ($marks)");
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
        if (!is_string($id) || $id === '' || mb_strlen($id) > 10) {
            return null;
        }
        $id_arr[] = $id;
    }
    
    return $id_arr;
}

function unique(string $variable, string $selected = ''): string {
    if ($variable === 'ID_specialty') {
        $q = db()->prepare('SELECT ID_specialty FROM `SPECIALTY` ORDER BY ID_specialty');
    } else {
        throw new InvalidArgumentException('Недозволений стовпець');
    }
    $q->execute();
    $arr  = $q->fetchAll(PDO::FETCH_COLUMN);
    $v = ''; 
 
    foreach ($arr as $r){
        $row = (string)$r;
        $check = $row === $selected ? ' selected' : '';
        $v .= '<option value="' . h($row) . '"' . $check . '>'
            . h($row) . '</option>' . "\n";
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

function valid(array &$record): ?array
{
    $hasErrors = false;
    $data = [];
    // Отримання та перевірка типів вхідних даних.
    foreach (['group_name', 'ID_specialty', 'enrollment_year', 'comment'] as $field) {

        $value = $_POST[$field] ?? '';

        if (!is_string($value) || str_contains($value, chr(0))) {
            $hasErrors = true;
            flash('fail', 'Некоректний формат поля.');
            $data[$field] = '';
            continue;
        }

        $data[$field] = trim($value);
    }

    // Збереження введених значень для HTML-форми.
    $record = $data;

    if ($hasErrors) {
        return null;
    }

    if (($data['group_name'] === '' ||
        mb_strlen($data['group_name'], 'UTF-8') > 10)) {
        flash('fail', 'Перевірте формат поля «Назва групи».');
        $hasErrors = true;
    }

    if ($data['ID_specialty'] === '' ||
        mb_strlen($data['ID_specialty'], 'UTF-8') > 3) {
        flash('fail', 'Перевірте формат поля «Код спеціальності».');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `SPECIALTY` WHERE ID_specialty = ?');
        $query->execute([$data['ID_specialty']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Код спеціальності».');
            $hasErrors = true;
        }
    }

    if ($data['enrollment_year'] === '' ||
        filter_var($data['enrollment_year'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Перевірте формат поля «Рік вступу».');
        $hasErrors = true;
    }

    if ($data['comment'] !== '' && (strlen($data['comment']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Коментар».');
        $hasErrors = true;
    }
    if ($data['comment'] === '') $data['comment'] = null;

    return $hasErrors ? null : $data;
}
