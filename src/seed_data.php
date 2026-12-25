<?php
declare(strict_types=1);

/**
 * Демо-аккаунты из начальной базы. Пароли временные: при первом входе
 * пользователь обязан придумать новый пароль.
 */
function demo_accounts(): array
{
    return [
        [
            'role' => 'admin',
            'role_label' => 'Администратор',
            'name' => 'Анна Админова',
            'email' => 'admin@pik.test',
            'password' => 'Admin-Pik-2027',
            'note' => 'Админ-панель: пользователи, группы, статистика',
        ],
        [
            'role' => 'teacher',
            'role_label' => 'Преподаватель',
            'name' => 'Елена Соколова',
            'email' => 'teacher@pik.test',
            'password' => 'Teacher-Start-2027',
            'note' => 'Первый вход: попросит создать новый пароль',
        ],
        [
            'role' => 'student',
            'role_label' => 'Ученик',
            'name' => 'Артём Кузнецов',
            'email' => 'student@pik.test',
            'password' => 'Student-Start-2027',
            'note' => 'Первый вход: попросит создать новый пароль',
        ],
        [
            'role' => 'parent',
            'role_label' => 'Родитель',
            'name' => 'Ирина Кузнецова',
            'email' => 'parent@pik.test',
            'password' => 'Parent-Start-2027',
            'note' => 'Первый вход: попросит создать новый пароль',
        ],
    ];
}

function create_schema(PDO $pdo): void
{
    $statements = [
        "CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT NOT NULL UNIQUE COLLATE NOCASE,
            full_name TEXT NOT NULL,
            role TEXT NOT NULL CHECK (role IN ('admin', 'teacher', 'student', 'parent')),
            password_hash TEXT NOT NULL,
            must_change_password INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL
        )",
        "CREATE TABLE groups (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            subject TEXT NOT NULL,
            description TEXT NOT NULL DEFAULT '',
            color TEXT NOT NULL DEFAULT 'blue',
            teacher_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            created_at TEXT NOT NULL
        )",
        "CREATE TABLE group_students (
            group_id INTEGER NOT NULL REFERENCES groups(id) ON DELETE CASCADE,
            student_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            PRIMARY KEY (group_id, student_id)
        )",
        "CREATE TABLE parent_students (
            parent_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            student_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            PRIMARY KEY (parent_id, student_id)
        )",
        "CREATE TABLE lessons (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            group_id INTEGER NOT NULL REFERENCES groups(id) ON DELETE CASCADE,
            title TEXT NOT NULL,
            starts_at TEXT NOT NULL,
            duration_min INTEGER NOT NULL DEFAULT 60,
            room TEXT NOT NULL DEFAULT '',
            created_at TEXT NOT NULL
        )",
        "CREATE TABLE assignments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            group_id INTEGER NOT NULL REFERENCES groups(id) ON DELETE CASCADE,
            teacher_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            title TEXT NOT NULL,
            description TEXT NOT NULL,
            due_at TEXT,
            created_at TEXT NOT NULL
        )",
        "CREATE TABLE submissions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            assignment_id INTEGER NOT NULL REFERENCES assignments(id) ON DELETE CASCADE,
            student_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            answer_text TEXT NOT NULL DEFAULT '',
            status TEXT NOT NULL DEFAULT 'submitted' CHECK (status IN ('submitted', 'reviewed')),
            grade INTEGER,
            feedback TEXT NOT NULL DEFAULT '',
            submitted_at TEXT NOT NULL,
            reviewed_at TEXT,
            UNIQUE (assignment_id, student_id)
        )",
        "CREATE TABLE messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            sender_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            recipient_type TEXT NOT NULL CHECK (recipient_type IN ('group', 'user')),
            group_id INTEGER REFERENCES groups(id) ON DELETE CASCADE,
            recipient_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
            body TEXT NOT NULL,
            created_at TEXT NOT NULL
        )",
        "CREATE TABLE payments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            student_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            parent_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            title TEXT NOT NULL,
            amount INTEGER NOT NULL,
            status TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'paid')),
            method TEXT,
            course_name TEXT NOT NULL DEFAULT '',
            created_at TEXT NOT NULL,
            paid_at TEXT
        )",
        "CREATE TABLE notifications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
            type TEXT NOT NULL,
            nav_key TEXT NOT NULL DEFAULT '',
            title TEXT NOT NULL,
            body TEXT NOT NULL DEFAULT '',
            link TEXT NOT NULL DEFAULT '',
            is_read INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL
        )",
        'CREATE INDEX idx_notifications_user ON notifications (user_id, is_read, id)',
        "CREATE TABLE leads (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            phone TEXT NOT NULL,
            grade TEXT NOT NULL DEFAULT '',
            subject TEXT NOT NULL DEFAULT '',
            comment TEXT NOT NULL DEFAULT '',
            status TEXT NOT NULL DEFAULT 'new' CHECK (status IN ('new', 'processed')),
            created_at TEXT NOT NULL,
            processed_at TEXT
        )",
        'CREATE INDEX idx_leads_status ON leads (status, created_at)',
        'CREATE INDEX idx_lessons_group_start ON lessons (group_id, starts_at)',
        'CREATE INDEX idx_assignments_group ON assignments (group_id)',
        'CREATE INDEX idx_submissions_student ON submissions (student_id)',
        'CREATE INDEX idx_messages_sender ON messages (sender_id)',
        'CREATE INDEX idx_payments_parent ON payments (parent_id, status)',
    ];

    foreach ($statements as $sql) {
        $pdo->exec($sql);
    }
}

function seed_database(PDO $pdo): void
{
    $now = date('Y-m-d H:i:s');

    $dateAt = static function (int $offsetDays, string $time = '23:59'): string {
        [$hour, $minute] = array_map('intval', explode(':', $time));
        $date = new DateTimeImmutable('today');
        $date = $offsetDays >= 0
            ? $date->modify('+' . $offsetDays . ' days')
            : $date->modify($offsetDays . ' days');

        return $date->setTime($hour, $minute)->format('Y-m-d H:i:s');
    };

    $insertUser = static function (string $email, string $name, string $role, string $password, int $mustChange) use ($pdo, $now): int {
        $stmt = $pdo->prepare('INSERT INTO users (email, full_name, role, password_hash, must_change_password, created_at) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$email, $name, $role, password_hash($password, PASSWORD_DEFAULT), $mustChange, $now]);

        return (int) $pdo->lastInsertId();
    };

    $insertGroup = static function (string $title, string $subject, string $description, string $color, int $teacherId) use ($pdo, $now): int {
        $stmt = $pdo->prepare('INSERT INTO groups (title, subject, description, color, teacher_id, created_at) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$title, $subject, $description, $color, $teacherId, $now]);

        return (int) $pdo->lastInsertId();
    };

    $attachGroup = static function (int $groupId, array $studentIds) use ($pdo): void {
        $stmt = $pdo->prepare('INSERT INTO group_students (group_id, student_id) VALUES (?, ?)');
        foreach ($studentIds as $studentId) {
            $stmt->execute([$groupId, $studentId]);
        }
    };

    $addLesson = static function (int $groupId, string $title, int $offsetDays, string $time, int $duration, string $room) use ($pdo, $now, $dateAt): void {
        $stmt = $pdo->prepare('INSERT INTO lessons (group_id, title, starts_at, duration_min, room, created_at) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$groupId, $title, $dateAt($offsetDays, $time), $duration, $room, $now]);
    };

    $addAssignment = static function (int $groupId, int $teacherId, string $title, string $description, ?string $dueAt, int $createdOffset = 0) use ($pdo, $dateAt): string {
        $stmt = $pdo->prepare('INSERT INTO assignments (group_id, teacher_id, title, description, due_at, created_at) VALUES (?, ?, ?, ?, ?, ?)');
        $createdAt = $dateAt($createdOffset, '10:00');
        $stmt->execute([$groupId, $teacherId, $title, $description, $dueAt, $createdAt]);

        return (string) $pdo->lastInsertId();
    };

    $addSubmission = static function (int $assignmentId, int $studentId, string $answer, string $status, ?int $grade, string $feedback, int $submittedOffset, ?int $reviewedOffset = null) use ($pdo, $dateAt): void {
        $stmt = $pdo->prepare('INSERT INTO submissions (assignment_id, student_id, answer_text, status, grade, feedback, submitted_at, reviewed_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $assignmentId,
            $studentId,
            $answer,
            $status,
            $grade,
            $feedback,
            $dateAt($submittedOffset, '19:30'),
            $reviewedOffset === null ? null : $dateAt($reviewedOffset, '12:00'),
        ]);
    };

    $addMessage = static function (int $senderId, string $type, ?int $groupId, ?int $recipientId, string $body, int $offsetDays, string $time) use ($pdo, $dateAt): void {
        $stmt = $pdo->prepare('INSERT INTO messages (sender_id, recipient_type, group_id, recipient_id, body, created_at) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$senderId, $type, $groupId, $recipientId, $body, $dateAt($offsetDays, $time)]);
    };

    $addPayment = static function (int $studentId, int $parentId, string $title, int $amount, string $status, ?string $method, int $createdOffset, ?int $paidOffset = null) use ($pdo, $dateAt): void {
        $stmt = $pdo->prepare('INSERT INTO payments (student_id, parent_id, title, amount, status, method, created_at, paid_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $studentId,
            $parentId,
            $title,
            $amount,
            $status,
            $method,
            $dateAt($createdOffset, '09:00'),
            $paidOffset === null ? null : $dateAt($paidOffset, '14:20'),
        ]);
    };

    $pdo->beginTransaction();

    try {
        // Пользователи
        $adminId = $insertUser('admin@pik.test', 'Анна Админова', 'admin', 'Admin-Pik-2027', 0);

        $teacherElena = $insertUser('teacher@pik.test', 'Елена Соколова', 'teacher', 'Teacher-Start-2027', 1);
        $teacherOlga = $insertUser('vetrova@pik.test', 'Ольга Ветрова', 'teacher', 'Vetrova-Start-2027', 1);
        $teacherDmitry = $insertUser('orlov@pik.test', 'Дмитрий Орлов', 'teacher', 'Orlov-Start-2027', 1);

        $artem = $insertUser('student@pik.test', 'Артём Кузнецов', 'student', 'Student-Start-2027', 1);
        $maria = $insertUser('maria@pik.test', 'Мария Лебедева', 'student', 'Student-Start-2027', 1);
        $sofia = $insertUser('sofia@pik.test', 'София Волкова', 'student', 'Student-Start-2027', 1);
        $nikita = $insertUser('nikita@pik.test', 'Никита Егоров', 'student', 'Student-Start-2027', 1);
        $polina = $insertUser('polina@pik.test', 'Полина Захарова', 'student', 'Student-Start-2027', 1);

        $parentIrina = $insertUser('parent@pik.test', 'Ирина Кузнецова', 'parent', 'Parent-Start-2027', 1);

        // Группы
        $g11m = $insertGroup('11 класс · Математика профиль', 'Математика', 'Профильный ЕГЭ: алгебра, геометрия, параметры и экономические задачи. Мини-группа 4 человека.', 'blue', $teacherElena);
        $g10m = $insertGroup('10 класс · Математика', 'Математика', 'База и первые темы профиля: тригонометрия, производная, планиметрия.', 'yellow', $teacherElena);
        $g11r = $insertGroup('11 класс · Русский язык', 'Русский язык', 'Сочинение, орфография и пунктуация, разбор каждого задания ЕГЭ.', 'coral', $teacherOlga);
        $g11i = $insertGroup('11 класс · Информатика', 'Информатика', 'Динамика, графы, рекурсия и программирование для ЕГЭ.', 'mint', $teacherDmitry);

        $attachGroup($g11m, [$artem, $maria, $nikita, $sofia]);
        $attachGroup($g10m, [$polina]);
        $attachGroup($g11r, [$artem, $maria, $sofia]);
        $attachGroup($g11i, [$artem, $nikita]);

        // Родитель и ребёнок
        $link = $pdo->prepare('INSERT INTO parent_students (parent_id, student_id) VALUES (?, ?)');
        $link->execute([$parentIrina, $artem]);
        // Второй ребёнок в той же семье — чтобы в кабинете родителя было видно,
        // как устроены разделы для нескольких детей и общая сумма к оплате.
        $link->execute([$parentIrina, $maria]);

        // Расписание
        $addLesson($g11m, 'Пробник №4: разбор ошибок', 1, '17:00', 60, 'Онлайн · конференция');
        $addLesson($g11m, 'Параметры: задача №17', 3, '17:00', 60, 'Онлайн · конференция');
        $addLesson($g11m, 'Экономические задачи', 6, '17:00', 60, 'Онлайн · конференция');
        $addLesson($g11m, 'Производная и графики', -2, '17:00', 60, 'Онлайн · запись');

        $addLesson($g10m, 'Тригонометрия: формулы приведения', 1, '16:00', 60, 'Онлайн · конференция');
        $addLesson($g10m, 'Производная: первые шаги', 3, '16:00', 60, 'Онлайн · конференция');
        $addLesson($g10m, 'Планиметрия: окружности', 5, '16:00', 60, 'Онлайн · конференция');

        $addLesson($g11r, 'Пробное сочинение: критерии К1–К4', 2, '18:00', 60, 'Онлайн · конференция');
        $addLesson($g11r, 'Задания 9–15: орфография', 4, '16:00', 60, 'Онлайн · конференция');
        $addLesson($g11r, 'Пунктуация в сложном предложении', 7, '18:00', 60, 'Онлайн · конференция');

        $addLesson($g11i, 'Динамика на графах', 1, '18:30', 60, 'Онлайн · конференция');
        $addLesson($g11i, 'Рекурсия и циклы', 4, '18:30', 60, 'Онлайн · конференция');
        $addLesson($g11i, 'Задачи на битовые операции', 8, '18:30', 60, 'Онлайн · конференция');

        // Одно занятие на сегодня (если до конца дня ещё есть время) — чтобы в кабинете
        // преподавателя было видно, как выглядит подсветка сегодняшнего урока.
        $todayLessonTs = (int) (ceil((time() + 90 * 60) / 900) * 900);
        if (date('Y-m-d', $todayLessonTs) === date('Y-m-d')) {
            $addLesson($g11m, 'Разбор вопросов перед пробником', 0, date('H:i', $todayLessonTs), 45, 'Онлайн · конференция');
        }

        // Домашние задания: 11М
        $a1 = (int) $addAssignment($g11m, $teacherElena, 'Пробный вариант №3', 'Решите вариант полностью: задания 1–19. Оформите решения в тетради, а ответы к первой части перенесите в бланк. В задании 17 приложите краткое объяснение.', $dateAt(-3, '23:59'), -6);
        $a2 = (int) $addAssignment($g11m, $teacherElena, 'Задача с параметром', 'Разберите задачу №17 из пробника №3. Найдите все значения параметра a, при каждом из которых уравнение имеет ровно два различных корня. Запишите решение пошагово.', $dateAt(2, '23:59'), -1);
        $a3 = (int) $addAssignment($g11m, $teacherElena, 'Экономическая задача №15', 'Составьте уравнение по условию задачи о вкладе и решите его. Обязательно укажите, что означает каждая переменная.', $dateAt(5, '23:59'), 0);

        // Домашние задания: 10М
        $a10 = (int) $addAssignment($g10m, $teacherElena, 'Тригонометрия: тренировочный лист', 'Выполните задания на формулы приведения и основные тригонометрические тождества.', $dateAt(4, '23:59'), -1);

        // Домашние задания: 11Р
        $a4 = (int) $addAssignment($g11r, $teacherOlga, 'Сочинение ЕГЭ: критерии К1–К4', 'Напишите сочинение по тексту о выборе профессии. Объём — не менее 150 слов. Сделайте акцент на комментарии к сформулированной проблеме.', $dateAt(3, '23:59'), -2);
        $a5 = (int) $addAssignment($g11r, $teacherOlga, 'Орфография: задания 9–15', 'Прорешайте задания 9–15 из сборника. Выпишите слова, в которых вы сомневались, и объясните правило.', $dateAt(7, '23:59'), -1);

        // Домашние задания: 11И
        $a6 = (int) $addAssignment($g11i, $teacherDmitry, 'Динамика на графах', 'Решите 6 задач на подсчёт путей в ориентированном графе. Для каждой задачи пришлите краткое обоснование.', $dateAt(1, '23:59'), -2);
        $a7 = (int) $addAssignment($g11i, $teacherDmitry, 'Рекурсия и циклы', 'Напишите программу, которая находит количество подходящих последовательностей. Пришлите код и результат для тестового примера.', $dateAt(6, '23:59'), -1);

        // Сданные работы
        $addSubmission($a1, $artem, 'Вариант решил полностью. Ответы к первой части: 1) 12, 2) 34, 3) ... Задача 17 решена через замену переменной.', 'reviewed', 5, 'Отличная работа! В задании 17 всё рассуждение верное, только не забудь явно указать ОДЗ.', -2, -1);
        $addSubmission($a1, $maria, 'Решила вариант, но в задаче 17 не до конца исследовала случай с параметром.', 'reviewed', 4, 'Хорошо. В задаче 17 потерян один случай — разбери его ещё раз перед пробником.', -2, -1);
        $addSubmission($a1, $nikita, 'Вариант решён, ответы приложены.', 'reviewed', 4, 'Молодец! В задании 14 стоит перепроверить вычисления.', -2, -1);
        $addSubmission($a1, $sofia, 'Решила все задания, кроме 18.', 'reviewed', 4, 'Хороший результат. Задание 18 разберём на следующем занятии.', -2, -1);

        $addSubmission($a2, $maria, 'Рассмотрела такое решение: после раскрытия модулей уравнение сводится к квадратному. Проверила случаи расположения корней.', 'submitted', null, '', 0);

        $addSubmission($a4, $artem, 'В предложенном тексте поднимается проблема выбора жизненного пути. Автор показывает, как герой...', 'submitted', null, '', 0);
        $addSubmission($a4, $sofia, 'Проблема текста — ответственность человека за свой выбор. Позиция автора выражена в словах...', 'submitted', null, '', 0);

        $addSubmission($a7, $artem, 'Код и результат: программа выводит 42. Использовал рекурсию с мемоизацией.', 'reviewed', 4, 'Верно. Добавь проверку на отрицательные значения и объясни сложность.', -1, 0);
        $addSubmission($a7, $nikita, 'Приложил код на Python и тестовый пример.', 'reviewed', 5, 'Отлично! Очень аккуратное решение.', -1, 0);

        // Сообщения
        $addMessage($teacherElena, 'group', $g11m, null, 'В четверг разбираем пробник №4. Принесите тетради с решёнными задачами 13–15.', -1, '11:20');
        $addMessage($teacherElena, 'user', null, $artem, 'Артём, посмотри работу над ошибками в пробнике №3. Если что-то осталось непонятным — напиши, разберём до занятия.', 0, '09:15');
        $addMessage($teacherOlga, 'group', $g11r, null, 'На следующем занятии пишем пробное сочинение. Не забудьте повторить критерии К1–К4.', -1, '15:05');
        $addMessage($teacherDmitry, 'group', $g11i, null, 'К пятнице нужно доделать задачи на динамику. Ссылка на контест — в разделе «Домашние задания».', -1, '16:40');

        // Оплаты
        $addPayment($artem, $parentIrina, 'Декабрь · Математика профиль', 6900, 'paid', 'qr', -28, -27);
        $addPayment($artem, $parentIrina, 'Декабрь · Русский язык', 4900, 'paid', 'qr', -28, -27);
        $addPayment($artem, $parentIrina, 'Декабрь · Информатика', 5900, 'paid', 'requisites', -25, -24);
        $addPayment($artem, $parentIrina, 'Январь · Математика профиль', 6900, 'pending', null, -1);
        $addPayment($artem, $parentIrina, 'Январь · Русский язык', 4900, 'pending', null, -1);
        $addPayment($maria, $parentIrina, 'Декабрь · Математика профиль', 6900, 'paid', 'qr', -28, -27);
        $addPayment($maria, $parentIrina, 'Январь · Математика профиль', 6900, 'pending', null, -1);
        $addPayment($maria, $parentIrina, 'Январь · Русский язык', 4900, 'pending', null, -1);

        // Заявки на консультацию (для демонстрации админ-раздела «Заявки»)
        $addLead = static function (string $name, string $phone, string $grade, string $subject, string $comment, string $status, int $createdOffset, string $time, ?string $processedAt = null) use ($pdo, $dateAt): void {
            $stmt = $pdo->prepare('INSERT INTO leads (name, phone, grade, subject, comment, status, created_at, processed_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$name, $phone, $grade, $subject, $comment, $status, $dateAt($createdOffset, $time), $processedAt]);
        };

        $addLead('Ольга Смирнова', '+7 (999) 123-45-67', 'Родитель', 'Математика', 'Интересует подготовка к профильному ЕГЭ, 11 класс. Удобно созвониться после 18:00.', 'new', -1, '14:30');
        $addLead('Сергей Иванов', '+7 (999) 765-43-21', 'Ученик 10 класса', 'Информатика', 'Хочу попробовать пробное занятие и узнать про расписание.', 'new', 0, '10:15');
        $addLead('Марина Петрова', '+7 (999) 555-11-22', 'Родитель', 'Русский язык', 'Нужна консультация по курсу и стоимости обучения.', 'processed', -3, '16:40', $dateAt(-2, '11:00'));

        // Непрочитанные уведомления (демонстрация: «пока вас не было»)
        $addNotification = static function (int $userId, string $type, string $navKey, string $title, string $body, string $link, int $isRead, int $createdOffset, string $time) use ($pdo, $dateAt): void {
            $stmt = $pdo->prepare('INSERT INTO notifications (user_id, type, nav_key, title, body, link, is_read, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$userId, $type, $navKey, $title, $body, $link, $isRead, $dateAt($createdOffset, $time)]);
        };

        $addNotification($artem, 'grade', 'homework', 'Новая оценка по информатике', 'Работа «Рекурсия и циклы» проверена. Оценка: 4. Преподаватель: Дмитрий Орлов.', '/student/homework/8', 0, 0, '12:20');
        $addNotification($artem, 'message', 'messages', 'Новое сообщение от Елены Соколовой', 'Артём, посмотри работу над ошибками в пробнике №3. Если что-то осталось непонятным — напиши, разберём до занятия.', '/messages', 0, 0, '09:15');
        $addNotification($parentIrina, 'payment', 'payments', 'Выставлен счёт на оплату', 'Январь · Математика профиль — 6 900 ₽. Ученик: Артём Кузнецов.', '/parent/payments/4', 0, -1, '09:05');
        $addNotification($parentIrina, 'grade', 'dashboard', 'Новая оценка у ребёнка', 'Артём Кузнецов: работа «Рекурсия и циклы» — оценка 4.', '/parent', 0, 0, '12:25');
        $addNotification($teacherElena, 'submission', 'homework', 'Новая работа на проверке', 'Мария Лебедева сдала работу «Задача с параметром». Можно проверить и поставить оценку.', '/teacher/homework/2', 0, 0, '19:30');
        $addNotification($adminId, 'lead', 'leads', 'Новая заявка на консультацию', 'Ольга Смирнова · Математика · +7 (999) 123-45-67. Удобно созвониться после 18:00.', '/admin/leads', 0, -1, '14:30');

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
