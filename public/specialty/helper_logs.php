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
                    WHERE group_name IN (
                        SELECT group_name FROM `GROUP`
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
                WHERE group_name IN (
                    SELECT group_name FROM `GROUP`
                    WHERE ID_specialty IN ($marks)
                )
            )
        ");
        $query->execute($ids);

        $query = $pdo->prepare("
            DELETE FROM `STUDENT`
            WHERE group_name IN (
                SELECT group_name FROM `GROUP`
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
        if (!is_string($id) || $id === '' || mb_strlen($id) > 3) {
            return null;
        }
        $id_arr[] = $id;
    }
    
    return $id_arr;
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
    foreach (['ID_specialty', 'name', 'description'] as $field) {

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

    if (($data['ID_specialty'] === '' ||
        mb_strlen($data['ID_specialty'], 'UTF-8') > 3)) {
        flash('fail', 'Перевірте формат поля «Код спеціальності».');
        $hasErrors = true;
    }

    if ($data['name'] === '' ||
        mb_strlen($data['name'], 'UTF-8') > 200) {
        flash('fail', 'Перевірте формат поля «Назва».');
        $hasErrors = true;
    }

    if ($data['description'] !== '' && (strlen($data['description']) > 65535)) {
        flash('fail', 'Перевірте формат поля «Опис».');
        $hasErrors = true;
    }
    if ($data['description'] === '') $data['description'] = null;

    return $hasErrors ? null : $data;
}
