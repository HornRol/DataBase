# Універ — вебзастосунок для обліку навчального процесу

**Автор** — Бисикало Денис Дмитрович, група КІ-251.

**Дисципліна** — Організація баз даних, лабораторна робота № 4.

Застосунок призначений для обліку студентів, навчальних груп, спеціальностей, кафедр, викладачів, предметів, розкладу занять, відвідуваності та результатів оцінювання.

Технології — PHP 8.3, Apache, PDO (pdo_mysql), MySQL 8.4 та Docker Compose.

## Запуск

Потрібні Git і Docker Desktop або Docker Engine із Docker Compose.

```bash
git clone https://github.com/HornRol/DataBase.git
cd DataBase
cp .env.example .env
docker compose up -d --build
docker compose ps
```

Якщо `.env` уже існує, збережіть його поточні налаштування замість повторного копіювання. Значення паролів у шаблоні демонстраційні й призначені лише для локального запуску. За потреби змініть їх до першої ініціалізації MySQL.

Відкрийте [http://localhost:8080/](http://localhost:8080/). Сервіс MySQL доступний вебконтейнеру за ім'ям `db`. Файли `db/init/mysql.sql` та `db/init/univer_data.sql` виконуються під час першого створення порожнього тому бази даних.

Для перегляду логів виконайте:

```bash
docker compose logs -f web
```

Для зупинки зі збереженням даних виконайте `docker compose down`. Команда `docker compose down -v` також видаляє том MySQL і всі збережені дані, тому застосовуйте її лише для свідомого повторного створення тестової БД.

## Структура

- `docker-compose.yml` — сервіси web і db.
- `Dockerfile` — образ PHP з Apache і pdo_mysql.
- `.env.example` — приклад змінних середовища.
- `db/init/` — SQL-скрипти схеми та тестових даних.
- `src/` — підключення PDO, спільні допоміжні функції та навігація.
- `public/` — головна сторінка й розділи CRUD.

## Схема бази даних і сторінки

| Таблиця | Призначення | Сторінка списку (відносно public/) |
| --- | --- | --- |
| STUDENT | Студенти | student/table/student.php |
| GROUP | Навчальні групи | group/table/group.php |
| SPECIALTY | Спеціальності | specialty/table/specialty.php |
| DEPARTMENT | Кафедри | department/table/department.php |
| SPECIALTY_DEPARTMENT | Зв'язки спеціальностей і кафедр | specialty_department/table/specialty_department.php |
| TEACHER | Викладачі | lecturer/table/lecturer.php |
| SUBJECT | Навчальні дисципліни | subject/table/subject.php |
| SCHEDULE | Розклад | schedule/table/schedule.php |
| ATTENDANCE | Відвідування занять | attendance/table/attendance.php |
| GRADES | Оцінки | grades/table/grades.php |

![ER-діаграма](docs/screenshots/er-diagram.png)

Кожен розділ містить список записів, форму створення та редагування (`create/create.php`) і форму пошуку (`filter/filter.php`).

## Реалізовано

- Створення, перегляд, редагування та видалення записів усіх десяти таблиць.
- Фільтрацію та пагінацію, зокрема пошук студентів за параметрами.
- Відображення назв пов'язаних записів за допомогою JOIN.
- Випадаючі списки зовнішніх ключів, залежний вибір групи, студента й заняття для оцінок.
- Підготовлені запити PDO, серверну валідацію, екранування HTML через htmlspecialchars і перевірку CSRF-токенів.
- Post/Redirect/Get і flash-повідомлення.
- Транзакційне видалення студента разом із залежними відмітками та оцінками.

## Скриншоти

### Список студентів

![Список](docs/screenshots/students.png)

### Створення студента

![Форма](docs/screenshots/student-create.png)

### Валідація номера телефону

![Валідація](docs/screenshots/validation.png)

### Підтвердження видалення

![Видалення](docs/screenshots/student-delete.png)

### Перевірка захисту від SQL-ін'єкції

![Результат пошуку](docs/screenshots/sql-injection.png)

### Перевірка захисту від XSS

![Виведення HTML-тегів як тексту](docs/screenshots/xss.png)

## Змінні середовища

Файл `.env` містить локальні параметри і не повинен потрапляти до Git. До репозиторію додається лише `.env.example`. Дані MySQL зберігаються в окремому томі Docker.

## Історія комітів

У гілці main станом на коміт `78463d5` наявні 28 комітів, з яких 20 зроблено від початку ЛР № 4. Нижче наведено 14 окремих етапів роботи. [Повна історія на GitHub](https://github.com/HornRol/DataBase/commits/main).

| Коміт | Дата (2026) | Виконані зміни |
| --- | --- | --- |
| [`ad68d4c`](https://github.com/HornRol/DataBase/commit/ad68d4cebfe6ba2f62ae7bfde8b841da84dce21b) | 17.12 | Оновлено Docker Compose, додано головну сторінку та спільні допоміжні функції. |
| [`c4300d0`](https://github.com/HornRol/DataBase/commit/c4300d0066a9b97f066fde8bfd81a5bb18747cd6) | 19.12 | Додано CRUD-сторінки й обробники для студентів. |
| [`c1f4a3a`](https://github.com/HornRol/DataBase/commit/c1f4a3a9914ebbb033009b9cbc5ddaab119e2164) | 19.12 | Додано CRUD-сторінки та фільтрацію предметів. |
| [`8bdcf1d`](https://github.com/HornRol/DataBase/commit/8bdcf1d6a3e25cacbcd3912ca8adefb82b7e5400) | 19.12 | Додано розділ зв’язків спеціальностей із кафедрами. |
| [`3cea525`](https://github.com/HornRol/DataBase/commit/3cea525d46fd25ecf5e1e57752c02be1e4e17604) | 19.12 | Додано CRUD-розділ спеціальностей. |
| [`2fe1247`](https://github.com/HornRol/DataBase/commit/2fe1247e740364ca9244dad7921d44883950e081) | 19.12 | Додано CRUD-розділ розкладу занять. |
| [`28778a2`](https://github.com/HornRol/DataBase/commit/28778a22f275b8ed9c155606fadedfab6faddf3f) | 19.12 | Додано CRUD-розділ викладачів. |
| [`2a8f034`](https://github.com/HornRol/DataBase/commit/2a8f03444a8aef1a9b0deff7639c3201bcc69542) | 19.12 | Додано CRUD-розділ навчальних груп. |
| [`7fb9a96`](https://github.com/HornRol/DataBase/commit/7fb9a9600e6d00a4ce4b31ad859eb112c83a46c3) | 19.12 | Додано CRUD-розділ оцінок. |
| [`94b92a2`](https://github.com/HornRol/DataBase/commit/94b92a20ef51af0ffd53f4bd3109f3bf593864bf) | 19.12 | Додано CRUD-розділ кафедр. |
| [`0b622b8`](https://github.com/HornRol/DataBase/commit/0b622b8718bc5cb3670edf2dd6dd40dc1445bd4a) | 19.12 | Додано CRUD-розділ відвідуваності. |
| [`cb90f73`](https://github.com/HornRol/DataBase/commit/cb90f73e4f6ac97ad59df3ec9ce3d19655dab873) | 20.12 | Додано темне оформлення, упорядковано файли сторінок. |
| [`5f3c746`](https://github.com/HornRol/DataBase/commit/5f3c7469984ef8401193dfec501474498941068a) | 20.12 | Доповнено перевірки наявності дублікатів під час створення та редагування. |
| [`87a5448`](https://github.com/HornRol/DataBase/commit/87a5448d6b206e11ce9e4bff445192283756e928) | 20.12 | Оновлено схему БД, тестові дані, зв’язки та обробники оцінок. |
