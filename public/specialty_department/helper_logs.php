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

function delete_specialty_departments(array $ids): int {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare('DELETE FROM `SPECIALTY_DEPARTMENT` WHERE ID_department = ? AND ID_specialty = ?');
        $deleted = 0;
        foreach ($ids as $pair) {
            $query->execute(explode(':', $pair, 2));
            $deleted += $query->rowCount();
        }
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

function selected_specialty_department_id(array $ids): ?array {
    if (count($ids) === 0) {
        return null;
    }

    $id_arr = [];

    foreach($ids as $id){
        if (!is_string($id) || !preg_match('/^[1-9][0-9]*:.{1,3}$/usD', $id)) {
            return null;
        }
        $id_arr[] = $id;
    }
    
    return $id_arr;
}

function unique(string $variable, string $selected = ''): string {
    if ($variable === 'ID_specialty') {
        $q = db()->prepare('SELECT ID_specialty FROM `SPECIALTY` ORDER BY ID_specialty');
    } else if ($variable === 'ID_department') {
        $q = db()->prepare('SELECT ID_department FROM `DEPARTMENT` ORDER BY ID_department');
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
    foreach (['ID_specialty', 'ID_department', 'description'] as $field) {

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

    if ($data['ID_department'] === '' ||
        filter_var($data['ID_department'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Перевірте формат поля «Департамент».');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `DEPARTMENT` WHERE ID_department = ?');
        $query->execute([$data['ID_department']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Департамент».');
            $hasErrors = true;
        }
    }

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    return $hasErrors ? null : $data;
}
