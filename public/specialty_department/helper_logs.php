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

function unique(string $variable, string $selected = '', bool $filter = false): string {

    if ($variable === 'ID_specialty') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT ID_specialty, name FROM SPECIALTY
                 WHERE ID_specialty IN (SELECT DISTINCT ID_specialty FROM SPECIALTY_DEPARTMENT)
                 ORDER BY name"
            );
        } else {
            $q = db()->prepare(
                "SELECT ID_specialty, name FROM SPECIALTY
                 ORDER BY name"
            );
        }
    } else if ($variable === 'ID_department') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT ID_department, name FROM DEPARTMENT
                 WHERE ID_department IN (SELECT DISTINCT ID_department FROM SPECIALTY_DEPARTMENT)
                 ORDER BY name"
            );
        } else {
            $q = db()->prepare(
                "SELECT ID_department, name FROM DEPARTMENT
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

function next_page_url(int $page, array $parameters): string {
    $parameters['page'] = $page + 1;
    return '?' . http_build_query($parameters);
}

function prev_page_url(int $page, array $parameters): string {
    $parameters['page'] = max(1, $page - 1);
    return '?' . http_build_query($parameters);
}

function valid(array &$record, ?array $key = null): ?array
{
    $hasErrors = false;
    $data = [];
    foreach (['ID_specialty', 'ID_department', 'description'] as $field) {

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

    if ($data['ID_specialty'] === '' ||
        mb_strlen($data['ID_specialty'], 'UTF-8') > 3) {
        flash('fail', 'Перевірте формат поля «Код спеціальності».', 'ID_specialty');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `SPECIALTY` WHERE ID_specialty = ?');
        $query->execute([$data['ID_specialty']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Код спеціальності».', 'ID_specialty');
            $hasErrors = true;
        }
    }

    if ($data['ID_department'] === '' ||
        filter_var($data['ID_department'], FILTER_VALIDATE_INT, ['options' => ['min_range' => -2147483648, 'max_range' => 2147483647]]) === false) {
        flash('fail', 'Перевірте формат поля «Департамент».', 'ID_department');
        $hasErrors = true;
    } else {
        $query = db()->prepare('SELECT 1 FROM `DEPARTMENT` WHERE ID_department = ?');
        $query->execute([$data['ID_department']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявний запис для поля «Департамент».', 'ID_department');
            $hasErrors = true;
        }
    }

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».', 'description');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    if ($hasErrors) return null;

    $sql = 'SELECT 1 FROM `SPECIALTY_DEPARTMENT`
            WHERE ID_specialty = :ID_specialty
              AND ID_department = :ID_department';

    $parameters = [
        'ID_specialty' => $data['ID_specialty'],
        'ID_department' => $data['ID_department']
    ];

    if ($key !== null) {
        $sql .= ' AND NOT (ID_department = :old_department AND ID_specialty = :old_specialty)';
        $parameters += $key;
    }

    $query = db()->prepare($sql . ' LIMIT 1');
    $query->execute($parameters);

    if ($query->fetchColumn()) {
        flash('fail', 'Ця спеціальність уже пов’язана з вибраним департаментом.', 'ID_department');
        return null;
    }

    return $data;
}
