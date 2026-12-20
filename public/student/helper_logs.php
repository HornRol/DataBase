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

function student_marks(array $ids): string {
    if (!$ids) {
        throw new InvalidArgumentException('Порожній список.');
    }
    return implode(',', array_fill(0, count($ids), '?'));
}

function delete_students(array $ids): int {
    $pdo = db();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $marks = student_marks($ids);
    $pdo->beginTransaction();
    try {
        $query = $pdo->prepare("
            DELETE FROM `GRADES`
            WHERE ID_attendance IN (
                SELECT ID_attendance FROM ATTENDANCE
                WHERE ID_student IN ($marks)
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `ATTENDANCE` WHERE ID_student IN ($marks)");
        $query->execute($ids);

        $query = $pdo->prepare("DELETE FROM `STUDENT` WHERE ID_student IN ($marks)");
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

function selected_student_id(array $ids): ?array {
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

    if ($variable === 'ID_group') {
        if ($filter) {
            $q = db()->prepare(
                "SELECT ID_group, group_name FROM `GROUP`
                 WHERE ID_group IN (SELECT DISTINCT ID_group FROM STUDENT)
                 ORDER BY group_name"
            );
        } else {
            $q = db()->prepare(
                "SELECT ID_group, group_name FROM `GROUP`
                 ORDER BY group_name"
            );
        }
    } else if ($variable === 'status') {
        $q = db()->prepare('SELECT DISTINCT status, status FROM STUDENT ORDER BY status');
    } else {
        throw new InvalidArgumentException('Недозволений стовпець');
    }

    $q->execute();
    $arr = $q->fetchAll(PDO::FETCH_KEY_PAIR);
    if ($variable === 'status' && !$filter && !$arr) {
        $arr = [
            'Навчається' => 'Навчається',
            'Відрахований' => 'Відрахований',
            'Академвідпустка' => 'Академвідпустка',
            'Завершив навчання' => 'Завершив навчання'
        ];
    }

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

function valid(array &$record, ?int $id = null): ?array {

    $hasErrors = false;
    $data = [];

    foreach (['first_name', 'last_name', 'patronymic',
              'birth_date', 'phone', 'email', 'status',
              'ID_group', 'description'] as $field) {

        $value = $_POST[$field] ?? '';

        if (!is_string($value)) {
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

    if (empty($data['first_name']) ||
        mb_strlen($data['first_name'], 'UTF-8') > 20) {

        $hasErrors = true;
        flash('fail', "Вкажіть ім'я (до 20 символів).", 'first_name');
    }

    if (empty($data['last_name']) ||
        mb_strlen($data['last_name'], 'UTF-8') > 30) {

        $hasErrors = true;
        flash('fail', 'Вкажіть прізвище (до 30 символів).', 'last_name');
    }

    if ($data['patronymic'] !== '' &&
        mb_strlen($data['patronymic'], 'UTF-8') > 30) {

        $hasErrors = true;
        flash('fail', 'Вкажіть по батькові (до 30 символів).', 'patronymic');
    }

    if (empty($data['status']) ||
        mb_strlen($data['status'], 'UTF-8') > 20) {

        $hasErrors = true;
        flash('fail', 'Вкажіть коректний статус студента.', 'status');
    }

    if (empty($data['ID_group']) ||
        filter_var($data['ID_group'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]) === false) {

        $hasErrors = true;
        flash('fail', 'Вкажіть коректну групу студента.', 'ID_group');
    } else {
        $query = db()->prepare('SELECT 1 FROM `GROUP` WHERE ID_group = ?');
        $query->execute([$data['ID_group']]);
        if (!$query->fetchColumn()) {
            flash('fail', 'Виберіть наявну групу.', 'ID_group');
            $hasErrors = true;
        }
    }

    if ($data['phone'] !== '' &&
        !preg_match('/^(?:\+[1-9][0-9]{6,14}|0[0-9]{9})$/D',
                    $data['phone'])) {

        $hasErrors = true;
        flash('fail', 'Вкажіть коректний номер студента.', 'phone');
    }

    if ($data['email'] !== '' &&
        (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
         mb_strlen($data['email'], 'UTF-8') > 50)) {

        $hasErrors = true;
        flash('fail', 'Некоректна електронна адреса.', 'email');
    }

    if ($data['birth_date'] !== '') {

        if (!preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D',
                        $data['birth_date'])) {

            $hasErrors = true;
            flash('fail', 'Некоректний формат дати народження.', 'birth_date');

        } else {

            $date = DateTimeImmutable::createFromFormat(
                '!Y-m-d', $data['birth_date']
            );

            if (!$date ||
                $date->format('Y-m-d') !== $data['birth_date'] ||
                $date > new DateTimeImmutable('today')) {

                $hasErrors = true;
                flash('fail', 'Некоректно вказана дата народження.', 'birth_date');
            }
        }
    }

    if (!$hasErrors) {

        if ($data['phone'] === '') $data['phone'] = null;
        $data['patronymic'] = $data['patronymic'] !== ''
            ? $data['patronymic'] : null;

        $data['birth_date'] = $data['birth_date'] !== ''
            ? $data['birth_date'] : null;

        $data['email'] = $data['email'] !== ''
            ? $data['email'] : null;

        $sql = 'SELECT 1 FROM STUDENT
                WHERE last_name = :last_name
                  AND first_name = :first_name
                  AND status = :status
                  AND ID_group = :ID_group';

        $parameters = [
            'last_name' => $data['last_name'],
            'first_name' => $data['first_name'],
            'status' => $data['status'],
            'ID_group' => $data['ID_group']
        ];

        if ($id !== null) {
            $sql .= ' AND ID_student <> :id';
            $parameters['id'] = $id;
        }

        $query = db()->prepare($sql . ' LIMIT 1');
        $query->execute($parameters);

        if ($query->fetchColumn()) {
            flash('fail', 'Студент із такими даними вже існує.');
            return null;
        }

        return $data;
    }

    return null;
}
