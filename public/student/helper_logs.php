<?php
// public/student/logs.php. Підключати перед виведенням HTML.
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
        $query = $pdo->prepare("DELETE FROM STUDENT WHERE ID_student IN ($marks)");
        $query->execute($ids);
        $deleted = $query->rowCount();
        if ($deleted !== count($ids)) {
            throw new RuntimeException('Список студентів змінився.');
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

    $id_arr=[];

    foreach($ids as $id){
        $id_a = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]); 
        if($id_a === false){
            flash('fail', 'Ви вибрали недопустиме значення прохання спробувати ще.');
            return null;
        }
        $id_arr[] = $id_a;
    }
    
    return $id_arr;
}

function unique(string $variable, string $selected = ''): string {
    if (!in_array($variable, ['status', 'group_name'], true)) {
        throw new InvalidArgumentException('Недозволений стовпець');
    }

    $q = db()->prepare("SELECT DISTINCT `$variable` FROM STUDENT");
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

// Спільна функція валідації для створення та редагування.
function valid(array &$record): ?array {

    $hasErrors = false;
    $data = [];

    // Отримання та перевірка типів вхідних даних.
    foreach (['first_name', 'last_name', 'patronymic',
              'birth_date', 'phone', 'email', 'status',
              'group_name', 'description'] as $field) {

        $value = $_POST[$field] ?? '';

        if (!is_string($value)) {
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

    // Перевірка імені.
    if (empty($data['first_name']) ||
        mb_strlen($data['first_name'], 'UTF-8') > 20) {

        $hasErrors = true;
        flash('fail', "Вкажіть ім'я (до 20 символів).");
    }

    // Перевірка прізвища.
    if (empty($data['last_name']) ||
        mb_strlen($data['last_name'], 'UTF-8') > 30) {

        $hasErrors = true;
        flash('fail', 'Вкажіть прізвище (до 30 символів).');
    }

    // Перевірка по батькові.
    if ($data['patronymic'] !== '' &&
        mb_strlen($data['patronymic'], 'UTF-8') > 30) {

        $hasErrors = true;
        flash('fail', 'Вкажіть по батькові (до 30 символів).');
    }

    // Перевірка статусу.
    if (empty($data['status']) ||
        mb_strlen($data['status'], 'UTF-8') > 30) {

        $hasErrors = true;
        flash('fail', 'Вкажіть коректний статус студента.');
    }

    // Перевірка групи.
    if (empty($data['group_name']) ||
        mb_strlen($data['group_name'], 'UTF-8') > 10) {

        $hasErrors = true;
        flash('fail', 'Вкажіть коректну групу студента.');
    }

    // Перевірка телефону.
    if ($data['phone'] === '' ||
        !preg_match('/^(?:\+[1-9][0-9]{6,14}|0[0-9]{9})$/D',
                    $data['phone'])) {

        $hasErrors = true;
        flash('fail', 'Вкажіть коректний номер студента.');
    }

    // Перевірка електронної пошти.
    if ($data['email'] !== '' &&
        (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
         mb_strlen($data['email'], 'UTF-8') > 150)) {

        $hasErrors = true;
        flash('fail', 'Некоректна електронна адреса.');
    }

    // Перевірка дати народження.
    if ($data['birth_date'] !== '') {

        if (!preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D',
                        $data['birth_date'])) {

            $hasErrors = true;
            flash('fail', 'Некоректний формат дати народження.');

        } else {

            $date = DateTimeImmutable::createFromFormat(
                '!Y-m-d', $data['birth_date']
            );

            if (!$date ||
                $date->format('Y-m-d') !== $data['birth_date'] ||
                $date > new DateTimeImmutable('today')) {

                $hasErrors = true;
                flash('fail', 'Некоректно вказана дата народження.');
            }
        }
    }

    // Підготовка даних до запису в БД.
    if (!$hasErrors) {

        $data['patronymic'] = $data['patronymic'] !== ''
            ? $data['patronymic'] : null;

        $data['birth_date'] = $data['birth_date'] !== ''
            ? $data['birth_date'] : null;

        $data['email'] = $data['email'] !== ''
            ? $data['email'] : null;

        return $data;
    }

    return null;
}
