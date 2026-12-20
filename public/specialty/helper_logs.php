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

function specialty_marks(array $ids): string {
    if (!$ids) {
        throw new InvalidArgumentException('Порожній список.');
    }
    return implode(',', array_fill(0, count($ids), '?'));
}

function delete_specialties(array $ids): int {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $marks = specialty_marks($ids);
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare("
            DELETE FROM `GRADES`
            WHERE ID_attendance IN (
                SELECT ID_attendance FROM ATTENDANCE
                WHERE ID_student IN (
                    SELECT ID_student FROM STUDENT
                    WHERE ID_group IN (
                        SELECT ID_group FROM `GROUP`
                        WHERE ID_specialty IN ($marks)
                    )
                )
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("
            DELETE FROM `ATTENDANCE`
            WHERE ID_student IN (
                SELECT ID_student FROM STUDENT
                WHERE ID_group IN (
                    SELECT ID_group FROM `GROUP`
                    WHERE ID_specialty IN ($marks)
                )
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("
            DELETE FROM `STUDENT`
            WHERE ID_group IN (
                SELECT ID_group FROM `GROUP`
                WHERE ID_specialty IN ($marks)
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `GROUP` WHERE ID_specialty IN ($marks)");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `SPECIALTY_DEPARTMENT` WHERE ID_specialty IN ($marks)");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `SPECIALTY` WHERE ID_specialty IN ($marks)");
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

function selected_specialty_id(array $ids): ?array {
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

function unique(string $variable, string $selected = ''): string {
    if ($variable === 'ID_specialty') {
        $q = db()->prepare('SELECT ID_specialty, name FROM SPECIALTY ORDER BY name');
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
    foreach (['specialty_code', 'name', 'description'] as $field) {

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

    if (($data['specialty_code'] === '' ||
        mb_strlen($data['specialty_code'], 'UTF-8') > 3)) {
        flash('fail', 'Перевірте формат поля «Код спеціальності».', 'specialty_code');
        $hasErrors = true;
    }

    if ($data['name'] === '' ||
        mb_strlen($data['name'], 'UTF-8') > 200) {
        flash('fail', 'Перевірте формат поля «Назва».', 'name');
        $hasErrors = true;
    }

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».', 'description');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    if ($hasErrors) return null;

    $sql = 'SELECT 1 FROM `SPECIALTY`
            WHERE specialty_code = :specialty_code
              AND name = :name';

    $parameters = [
        'specialty_code' => $data['specialty_code'],
        'name' => $data['name']
    ];

    if ($id !== null) {
        $sql .= ' AND ID_specialty <> :id';
        $parameters['id'] = $id;
    }

    $query = db()->prepare($sql . ' LIMIT 1');
    $query->execute($parameters);

    if ($query->fetchColumn()) {
        flash('fail', 'Спеціальність із таким кодом і назвою вже існує.', 'specialty_code');
        return null;
    }

    return $data;
}
