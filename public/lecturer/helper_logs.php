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

function lecturer_marks(array $ids): string {
    if (!$ids) {
        throw new InvalidArgumentException('Порожній список.');
    }
    return implode(',', array_fill(0, count($ids), '?'));
}

function delete_teachers(array $ids): int {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $marks = lecturer_marks($ids);
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare("
            DELETE FROM `GRADES`
            WHERE ID_attendance IN (
                SELECT ID_attendance FROM ATTENDANCE
                WHERE ID_schedule IN (
                    SELECT ID_schedule FROM SCHEDULE
                    WHERE ID_teacher IN ($marks)
                )
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("
            DELETE FROM `ATTENDANCE`
            WHERE ID_schedule IN (
                SELECT ID_schedule FROM SCHEDULE
                WHERE ID_teacher IN ($marks)
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `SCHEDULE` WHERE ID_teacher IN ($marks)");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `TEACHER` WHERE ID_teacher IN ($marks)");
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

function selected_lecturer_id(array $ids): ?array {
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

    if ($variable === 'ID_department') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT ID_department, name FROM DEPARTMENT
                 WHERE ID_department IN (SELECT DISTINCT ID_department FROM TEACHER)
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

function valid(array &$record, ?int $id = null): ?array
{
    $hasErrors = false;
    $data = [];
    foreach (['last_name', 'first_name', 'patronymic', 'birth_date', 'phone', 'email', 'position', 'ID_department', 'status', 'description'] as $field) {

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

    if ($data['last_name'] === '' ||
        mb_strlen($data['last_name'], 'UTF-8') > 100) {
        flash('fail', 'Перевірте формат поля «Прізвище».', 'last_name');
        $hasErrors = true;
    }

    if ($data['first_name'] === '' ||
        mb_strlen($data['first_name'], 'UTF-8') > 100) {
        flash('fail', 'Перевірте формат поля «Ім’я».', 'first_name');
        $hasErrors = true;
    }

    if ($data['patronymic'] !== '' && (mb_strlen($data['patronymic'], 'UTF-8') > 100)) {
        flash('fail', 'Перевірте формат поля «По батькові».', 'patronymic');
        $hasErrors = true;
    }
    if ($data['patronymic'] === '') $data['patronymic'] = null;
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $data['birth_date']);

    if ($data['birth_date'] !== '' && (!$date ||
        $date->format('Y-m-d') !== $data['birth_date'] ||
        (int)$date->format('Y') < 1000 ||
        $date > new DateTimeImmutable('today'))) {
        flash('fail', 'Перевірте формат поля «Дата народження».', 'birth_date');
        $hasErrors = true;
    }
    if ($data['birth_date'] === '') $data['birth_date'] = null;

    if ($data['phone'] !== '' && (mb_strlen($data['phone'], 'UTF-8') > 20 ||
        !preg_match('/^(?:[+][1-9][0-9]{6,14}|0[0-9]{9})$/D', $data['phone']))) {
        flash('fail', 'Перевірте формат поля «Телефон».', 'phone');
        $hasErrors = true;
    }
    if ($data['phone'] === '') $data['phone'] = null;

    if ($data['email'] !== '' && (mb_strlen($data['email'], 'UTF-8') > 150 ||
        !filter_var($data['email'], FILTER_VALIDATE_EMAIL))) {
        flash('fail', 'Перевірте формат поля «Електронна пошта».', 'email');
        $hasErrors = true;
    }
    if ($data['email'] === '') $data['email'] = null;

    if ($data['position'] !== '' && (mb_strlen($data['position'], 'UTF-8') > 100)) {
        flash('fail', 'Перевірте формат поля «Посада».', 'position');
        $hasErrors = true;
    }
    if ($data['position'] === '') $data['position'] = null;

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

    if ($data['status'] !== '' && (mb_strlen($data['status'], 'UTF-8') > 30)) {
        flash('fail', 'Перевірте формат поля «Статус».', 'status');
        $hasErrors = true;
    }
    if ($data['status'] === '') $data['status'] = null;

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».', 'description');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    if ($hasErrors) return null;

    $sql = 'SELECT 1 FROM `TEACHER`
            WHERE last_name = :last_name
              AND first_name = :first_name
              AND ID_department = :ID_department';

    $parameters = [
        'last_name' => $data['last_name'],
        'first_name' => $data['first_name'],
        'ID_department' => $data['ID_department']
    ];

    if ($id !== null) {
        $sql .= ' AND ID_teacher <> :id';
        $parameters['id'] = $id;
    }

    $query = db()->prepare($sql . ' LIMIT 1');
    $query->execute($parameters);

    if ($query->fetchColumn()) {
        flash('fail', 'Викладач із таким прізвищем та іменем уже є в цьому департаменті.');
        return null;
    }

    return $data;
}
