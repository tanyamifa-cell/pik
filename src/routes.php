<?php
declare(strict_types=1);

/* ==========================================================================
   Маршрутизация демо-приложения «Пик»
   ========================================================================== */

function dispatch(string $method, string $path): void
{
    $path = '/' . trim($path, '/');
    if ($path === '/') {
        $path = '/';
    }

    /* ---- Публичная часть -------------------------------------------------- */

    if ($method === 'GET' && $path === '/') {
        render_public('home', [
            'pageTitle' => 'Пик — онлайн-школа подготовки к ЕГЭ',
            'metaDescription' => 'Пик — онлайн-школа подготовки к ЕГЭ для 10–11 классов: мини-группы, личный кабинет ученика, родителя и преподавателя, домашки и расписание.',
        ]);
        return;
    }

    if ($path === '/lead' && $method === 'POST') {
        handle_lead_submit();
        return;
    }

    if ($path === '/login') {
        if ($method === 'GET') {
            $user = current_user();
            if ($user) {
                redirect((int) $user['must_change_password'] === 1 ? '/change-password' : role_home($user['role']));
            }

            render_public('login', [
                'pageTitle' => 'Вход в личный кабинет · Пик',
                'metaDescription' => 'Вход в личный кабинет онлайн-школы «Пик».',
                'demoAccounts' => demo_accounts(),
            ]);
            return;
        }

        if ($method === 'POST') {
            require_csrf();
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if ($email === '' || $password === '') {
                flash_set('error', 'Введите email и пароль.');
                flash_set('old', ['email' => $email]);
                redirect('/login');
            }

            $user = attempt_login($email, $password);

            if (!$user) {
                flash_set('error', 'Неверный email или пароль. Проверьте данные и попробуйте ещё раз.');
                flash_set('old', ['email' => $email]);
                redirect('/login');
            }

            login_user($user);

            if ((int) $user['must_change_password'] === 1) {
                flash_set('success', 'Вы вошли по временному паролю. Придумайте новый пароль, чтобы продолжить.');
                redirect('/change-password');
            }

            redirect(role_home($user['role']));
        }
    }

    if ($path === '/logout' && $method === 'POST') {
        require_csrf();
        logout_user();
        flash_set('success', 'Вы вышли из личного кабинета.');
        redirect('/login');
    }

    /* ---- Смена пароля (доступна и при must_change_password) ---------------- */

    if ($path === '/change-password') {
        handle_change_password($method);
        return;
    }

    $user = current_user();

    if ($user && (int) $user['must_change_password'] === 1) {
        redirect('/change-password');
    }

    if ($path === '/app' && $user) {
        redirect(role_home($user['role']));
    }

    /* ---- Уведомления ------------------------------------------------------- */

    if ($path === '/notifications' && $method === 'GET') {
        $user = require_login();
        render_app('notifications', [
            'user' => $user,
            'pageTitle' => 'Уведомления · Пик',
            'notifications' => all_user_notifications((int) $user['id']),
        ], '');
        return;
    }

    if ($path === '/notifications/read-all' && $method === 'POST') {
        $user = require_login();
        require_csrf();
        mark_all_notifications_read((int) $user['id']);
        flash_set('success', 'Все уведомления отмечены прочитанными.');

        $redirectTo = (string) ($_POST['redirect_to'] ?? '/notifications');
        if ($redirectTo === '' || !str_starts_with($redirectTo, '/') || str_starts_with($redirectTo, '//')) {
            $redirectTo = '/notifications';
        }
        redirect($redirectTo);
    }

    if (preg_match('#^/notifications/(\d+)/read$#', $path, $m) && $method === 'POST') {
        $user = require_login();
        require_csrf();
        $notification = notification_for_user((int) $m[1], (int) $user['id']);

        if (!$notification) {
            abort_404();
        }

        mark_notification_read((int) $notification['id'], (int) $user['id']);
        $link = (string) $notification['link'];
        if ($link === '' || !str_starts_with($link, '/') || str_starts_with($link, '//')) {
            $link = role_home((string) $user['role']);
        }
        redirect($link);
    }

    /* ---- Ученик ------------------------------------------------------------ */

    if ($path === '/student') {
        $user = require_role('student');
        $assignments = student_assignments((int) $user['id']);
        $stats = student_stats((int) $user['id']);
        $toDo = array_values(array_filter($assignments, static fn(array $a): bool => in_array($a['status'], ['assigned', 'overdue'], true)));
        $submitted = array_values(array_filter($assignments, static fn(array $a): bool => $a['status'] === 'submitted'));

        render_app('student/dashboard', [
            'user' => $user,
            'pageTitle' => 'Обзор · Пик',
            'progress' => student_progress((int) $user['id']),
            'stats' => $stats,
            'lessons' => upcoming_lessons_for_student((int) $user['id'], 4),
            'assignments' => array_slice($assignments, 0, 4),
            'to_do_count' => count($toDo),
            'submitted_count' => count($submitted),
            'messages' => array_slice(student_messages((int) $user['id']), 0, 3),
        ], 'dashboard');
        return;
    }

    if ($path === '/student/progress') {
        $user = require_role('student');
        $assignments = student_assignments((int) $user['id']);
        $reviewed = array_values(array_filter($assignments, static fn(array $a): bool => $a['status'] === 'reviewed'));

        render_app('student/progress', [
            'user' => $user,
            'pageTitle' => 'Успеваемость · Пик',
            'progress' => student_progress((int) $user['id']),
            'stats' => student_stats((int) $user['id']),
            'reviewed' => $reviewed,
            'assignments' => $assignments,
        ], 'progress');
        return;
    }

    if ($path === '/student/schedule') {
        $user = require_role('student');
        $weekStart = week_start($_GET['week'] ?? null);
        $monthStart = month_start($_GET['month'] ?? null);
        $plannerView = (string) ($_GET['view'] ?? 'week') === 'month' ? 'month' : 'week';

        render_app('student/schedule', [
            'user' => $user,
            'pageTitle' => 'Расписание · Пик',
            'lessons' => lessons_for_student((int) $user['id']),
            'weekStart' => $weekStart,
            'monthStart' => $monthStart,
            'plannerView' => $plannerView,
            'weekBaseUrl' => '/student/schedule',
            'plannerRole' => 'student',
        ], 'schedule');
        return;
    }

    if ($path === '/student/homework') {
        $user = require_role('student');
        $groups = student_progress((int) $user['id']);
        $groupIds = array_map(static fn(array $g): int => (int) $g['id'], $groups);
        $selectedGroupId = isset($_GET['group_id']) ? (int) $_GET['group_id'] : null;
        if ($selectedGroupId !== null && !in_array($selectedGroupId, $groupIds, true)) {
            $selectedGroupId = null;
        }

        $statusFilter = (string) ($_GET['status'] ?? '');
        if (!in_array($statusFilter, ['todo', 'submitted', 'done', 'reviewed'], true)) {
            $statusFilter = '';
        }

        $assignments = student_assignments((int) $user['id'], $selectedGroupId);
        if ($statusFilter !== '') {
            $assignments = array_values(array_filter($assignments, static function (array $a) use ($statusFilter): bool {
                return match ($statusFilter) {
                    'todo' => in_array($a['status'], ['assigned', 'overdue'], true),
                    'submitted' => $a['status'] === 'submitted',
                    'done' => in_array($a['status'], ['submitted', 'reviewed'], true),
                    'reviewed' => $a['status'] === 'reviewed',
                    default => true,
                };
            }));
        }

        render_app('student/homework', [
            'user' => $user,
            'pageTitle' => 'Домашние задания · Пик',
            'assignments' => $assignments,
            'groups' => $groups,
            'selectedGroupId' => $selectedGroupId,
            'statusFilter' => $statusFilter,
        ], 'homework');
        return;
    }

    if (preg_match('#^/student/homework/(\d+)$#', $path, $m)) {
        $user = require_role('student');
        $assignmentId = (int) $m[1];
        $assignment = student_assignment($assignmentId, (int) $user['id']);

        if (!$assignment) {
            abort_404();
        }

        if ($method === 'POST') {
            require_csrf();
            $answer = trim((string) ($_POST['answer_text'] ?? ''));

            if ($assignment['status'] === 'reviewed') {
                flash_set('error', 'Работа уже проверена. Если нужно что-то уточнить, напишите преподавателю.');
                redirect('/student/homework/' . $assignmentId);
            }

            if (mb_strlen($answer) < 10) {
                flash_set('errors', ['answer_text' => 'Напишите ответ — хотя бы 10 символов.']);
                flash_set('old', ['answer_text' => $answer]);
                redirect('/student/homework/' . $assignmentId);
            }

            $now = date('Y-m-d H:i:s');
            $stmt = db()->prepare(
                "INSERT INTO submissions (assignment_id, student_id, answer_text, status, submitted_at)
                 VALUES (?, ?, ?, 'submitted', ?)
                 ON CONFLICT(assignment_id, student_id) DO UPDATE SET
                    answer_text = excluded.answer_text,
                    status = 'submitted',
                    grade = NULL,
                    feedback = '',
                    submitted_at = excluded.submitted_at,
                    reviewed_at = NULL"
            );
            $stmt->execute([$assignmentId, (int) $user['id'], $answer, $now]);

            notify_user(
                (int) $assignment['teacher_id'],
                'submission',
                'homework',
                'Новая работа на проверке',
                $user['full_name'] . ' сдал(а) работу «' . $assignment['title'] . '». Можно проверить и поставить оценку.',
                '/teacher/homework/' . $assignmentId
            );

            flash_set('success', 'Работа отправлена на проверку. Преподаватель скоро её проверит.');
            redirect('/student/homework/' . $assignmentId);
        }

        render_app('student/homework_show', [
            'user' => $user,
            'pageTitle' => $assignment['title'] . ' · Пик',
            'assignment' => $assignment,
            'errors' => flash_get('errors', []),
            'old' => flash_get('old', []),
        ], 'homework');
        return;
    }

    /* ---- Родитель ---------------------------------------------------------- */

    if ($path === '/parent') {
        $user = require_role('parent');
        $children = parent_children((int) $user['id']);
        $allPayments = parent_payments((int) $user['id']);
        $childrenData = [];
        $allMessages = [];

        foreach ($children as $child) {
            $childId = (int) $child['id'];
            $childPayments = array_values(array_filter(
                $allPayments,
                static fn(array $p): bool => (int) $p['student_id'] === $childId
            ));
            $pending = array_values(array_filter($childPayments, static fn(array $p): bool => $p['status'] === 'pending'));

            $childrenData[] = [
                'child' => $child,
                'progress' => student_progress($childId),
                'stats' => student_stats($childId),
                'lessons' => upcoming_lessons_for_student($childId, 3),
                'payments' => $childPayments,
                'pending_payments' => $pending,
                'pending_total' => array_sum(array_map(static fn(array $p): int => (int) $p['amount'], $pending)),
            ];

            foreach (student_messages($childId) as $message) {
                $message['student_name'] = $child['full_name'];
                $allMessages[] = $message;
            }
        }

        usort($allMessages, static fn(array $a, array $b): int => strcmp($b['created_at'], $a['created_at']));

        render_app('parent/dashboard', [
            'user' => $user,
            'pageTitle' => 'Обзор · Пик',
            'children' => $children,
            'childrenData' => $childrenData,
            'summary' => parent_payments_summary((int) $user['id']),
            'allPayments' => $allPayments,
            'messages' => array_slice($allMessages, 0, 4),
        ], 'dashboard');
        return;
    }

    if ($path === '/parent/payments') {
        $user = require_role('parent');
        $payments = parent_payments((int) $user['id']);
        $breakdown = [];

        foreach ($payments as $payment) {
            if ($payment['status'] !== 'pending') {
                continue;
            }
            $studentId = (int) $payment['student_id'];
            if (!isset($breakdown[$studentId])) {
                $breakdown[$studentId] = [
                    'student_name' => $payment['student_name'],
                    'items' => [],
                    'total' => 0,
                ];
            }
            $breakdown[$studentId]['items'][] = $payment;
            $breakdown[$studentId]['total'] += (int) $payment['amount'];
        }

        render_app('parent/payments', [
            'user' => $user,
            'pageTitle' => 'Оплаты · Пик',
            'payments' => $payments,
            'summary' => parent_payments_summary((int) $user['id']),
            'breakdown' => $breakdown,
        ], 'payments');
        return;
    }

    if (preg_match('#^/parent/payments/(\d+)$#', $path, $m) && $method === 'GET') {
        $user = require_role('parent');
        $payment = payment_by_id((int) $m[1]);

        if (!$payment || (int) $payment['parent_id'] !== (int) $user['id']) {
            abort_404();
        }

        render_app('parent/payment_show', [
            'user' => $user,
            'pageTitle' => 'Оплата · Пик',
            'payment' => $payment,
        ], 'payments');
        return;
    }

    if (preg_match('#^/parent/payments/(\d+)/pay$#', $path, $m) && $method === 'POST') {
        $user = require_role('parent');
        require_csrf();
        $payment = payment_by_id((int) $m[1]);

        if (!$payment || (int) $payment['parent_id'] !== (int) $user['id']) {
            abort_404();
        }

        if ($payment['status'] === 'pending') {
            $method = (string) ($_POST['method'] ?? 'stub');
            $method = in_array($method, ['qr', 'requisites', 'stub'], true) ? $method : 'stub';
            $stmt = db()->prepare("UPDATE payments SET status = 'paid', method = ?, paid_at = ? WHERE id = ?");
            $stmt->execute([$method, date('Y-m-d H:i:s'), (int) $payment['id']]);

            notify_users(
                admin_ids(),
                'payment',
                'payments',
                'Поступила оплата',
                $user['full_name'] . ': «' . $payment['title'] . '» — ' . format_money((int) $payment['amount']) . '. Ученик: ' . $payment['student_name'] . '.',
                '/admin/payments'
            );

            flash_set('success', 'Демо-платёж проведён. В реальном проекте здесь был бы платёжный шлюз или банк.');
        }

        redirect('/parent/payments');
    }

    if ($path === '/parent/schedule') {
        $user = require_role('parent');
        $children = parent_children((int) $user['id']);
        $weekStart = week_start($_GET['week'] ?? null);
        $monthStart = month_start($_GET['month'] ?? null);
        $plannerView = (string) ($_GET['view'] ?? 'week') === 'month' ? 'month' : 'week';
        $lessons = [];

        foreach ($children as $child) {
            foreach (lessons_for_student((int) $child['id']) as $lesson) {
                $lesson['student_name'] = $child['full_name'];
                $lessons[] = $lesson;
            }
        }

        usort($lessons, static fn(array $a, array $b): int => strcmp($a['starts_at'], $b['starts_at']));

        render_app('parent/schedule', [
            'user' => $user,
            'pageTitle' => 'Расписание · Пик',
            'lessons' => $lessons,
            'weekStart' => $weekStart,
            'monthStart' => $monthStart,
            'plannerView' => $plannerView,
            'weekBaseUrl' => '/parent/schedule',
            'plannerRole' => 'parent',
        ], 'schedule');
        return;
    }

    /* ---- Сообщения для ученика и родителя ---------------------------------- */

    if ($path === '/messages' && $method === 'GET') {
        $user = require_role(['student', 'parent']);
        $messages = [];
        $pageSubtitle = '';

        if ($user['role'] === 'student') {
            $messages = student_messages((int) $user['id']);
            foreach ($messages as &$message) {
                $message['student_name'] = null;
            }
            unset($message);
            $pageSubtitle = 'Сообщения от преподавателей: объявления для групп и личные заметки.';
        } else {
            $children = parent_children((int) $user['id']);
            foreach ($children as $child) {
                foreach (student_messages((int) $child['id']) as $message) {
                    $message['student_name'] = $child['full_name'];
                    $messages[] = $message;
                }
            }
            usort($messages, static fn(array $a, array $b): int => strcmp($b['created_at'], $a['created_at']));
            $pageSubtitle = 'Объявления для групп ребёнка и личные сообщения от преподавателей.';
        }

        render_app('messages', [
            'user' => $user,
            'pageTitle' => 'Сообщения · Пик',
            'messages' => $messages,
            'pageSubtitle' => $pageSubtitle,
        ], 'messages');
        return;
    }

    /* ---- Преподаватель ----------------------------------------------------- */

    if ($path === '/teacher') {
        $user = require_role('teacher');
        $lessons = teacher_lessons((int) $user['id']);
        $now = date('Y-m-d H:i:s');
        $upcoming = array_values(array_filter($lessons, static fn(array $l): bool => $l['starts_at'] >= $now));

        render_app('teacher/dashboard', [
            'user' => $user,
            'pageTitle' => 'Обзор · Пик',
            'stats' => teacher_stats((int) $user['id']),
            'groups' => teacher_groups((int) $user['id']),
            'ungraded' => array_slice(teacher_ungraded((int) $user['id']), 0, 5),
            'lessons' => array_slice($upcoming, 0, 4),
        ], 'dashboard');
        return;
    }

    if ($path === '/teacher/groups') {
        $user = require_role('teacher');
        $groups = teacher_groups((int) $user['id']);
        foreach ($groups as &$group) {
            $group['students'] = group_students((int) $group['id']);
        }
        unset($group);

        render_app('teacher/groups', [
            'user' => $user,
            'pageTitle' => 'Мои группы · Пик',
            'groups' => $groups,
        ], 'groups');
        return;
    }

    if ($path === '/teacher/homework') {
        $user = require_role('teacher');

        if ($method === 'POST') {
            require_csrf();
            $groupId = (int) ($_POST['group_id'] ?? 0);
            $title = trim((string) ($_POST['title'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            $dueInput = trim((string) ($_POST['due_at'] ?? ''));
            $errors = [];

            if (!group_for_teacher($groupId, (int) $user['id'])) {
                $errors['group_id'] = 'Выберите свою группу.';
            }
            if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
                $errors['title'] = 'Название — от 3 до 150 символов.';
            }
            if (mb_strlen($description) < 5) {
                $errors['description'] = 'Опишите задание подробнее (минимум 5 символов).';
            }

            $dueAt = null;
            if ($dueInput !== '') {
                $ts = strtotime($dueInput);
                if (!$ts) {
                    $errors['due_at'] = 'Укажите корректную дату сдачи.';
                } else {
                    $dueAt = date('Y-m-d H:i:s', $ts);
                }
            }

            if ($errors) {
                flash_set('errors', $errors);
                flash_set('old', [
                    'group_id' => $groupId,
                    'title' => $title,
                    'description' => $description,
                    'due_at' => $dueInput,
                ]);
                redirect('/teacher/homework');
            }

            $stmt = db()->prepare('INSERT INTO assignments (group_id, teacher_id, title, description, due_at, created_at) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$groupId, (int) $user['id'], $title, $description, $dueAt, date('Y-m-d H:i:s')]);
            $assignmentId = (int) db()->lastInsertId();
            $group = group_by_id($groupId);
            $studentIds = group_student_ids($groupId);

            notify_users(
                $studentIds,
                'homework',
                'homework',
                'Новое домашнее задание',
                'По предмету «' . ($group['subject'] ?? '') . '» опубликовано задание «' . $title . '».' . ($dueAt ? ' Сдать до ' . format_date_ru($dueAt, true) . '.' : ''),
                '/student/homework/' . $assignmentId
            );

            $parentIds = [];
            foreach ($studentIds as $studentId) {
                $parentIds = array_merge($parentIds, parent_ids_for_student($studentId));
            }
            notify_users(
                $parentIds,
                'homework',
                'dashboard',
                'Новое домашнее задание у ребёнка',
                '«' . $title . '» · ' . ($group['subject'] ?? '') . ($dueAt ? ' · сдать до ' . format_date_ru($dueAt, true) : ''),
                '/parent'
            );

            flash_set('success', 'Задание опубликовано для группы.');
            redirect('/teacher/homework');
        }

        render_app('teacher/homework', [
            'user' => $user,
            'pageTitle' => 'Домашние задания · Пик',
            'assignments' => teacher_assignments((int) $user['id']),
            'groups' => teacher_groups((int) $user['id']),
            'errors' => flash_get('errors', []),
            'old' => flash_get('old', []),
        ], 'homework');
        return;
    }

    if (preg_match('#^/teacher/homework/(\d+)$#', $path, $m) && $method === 'GET') {
        $user = require_role('teacher');
        $assignment = assignment_for_teacher((int) $m[1], (int) $user['id']);

        if (!$assignment) {
            abort_404();
        }

        render_app('teacher/homework_show', [
            'user' => $user,
            'pageTitle' => $assignment['title'] . ' · Пик',
            'assignment' => $assignment,
            'students' => assignment_students((int) $assignment['id']),
        ], 'homework');
        return;
    }

    if (preg_match('#^/teacher/homework/(\d+)/grade$#', $path, $m) && $method === 'POST') {
        $user = require_role('teacher');
        require_csrf();
        $assignment = assignment_for_teacher((int) $m[1], (int) $user['id']);

        if (!$assignment) {
            abort_404();
        }

        $studentId = (int) ($_POST['student_id'] ?? 0);
        $gradeRaw = $_POST['grade'] ?? '';
        $feedback = trim((string) ($_POST['feedback'] ?? ''));

        $stmt = db()->prepare('SELECT COUNT(*) FROM group_students WHERE group_id = ? AND student_id = ?');
        $stmt->execute([(int) $assignment['group_id'], $studentId]);
        $inGroup = (int) $stmt->fetchColumn() === 1;

        $grade = filter_var($gradeRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2, 'max_range' => 5]]);

        if (!$inGroup || $grade === false) {
            flash_set('error', 'Не удалось сохранить оценку: проверьте ученика и оценку (2–5).');
            redirect('/teacher/homework/' . (int) $assignment['id']);
        }

        $existingStmt = db()->prepare('SELECT status, grade, feedback FROM submissions WHERE assignment_id = ? AND student_id = ? LIMIT 1');
        $existingStmt->execute([(int) $assignment['id'], $studentId]);
        $existing = $existingStmt->fetch();

        if (!$existing) {
            flash_set('error', 'Ученик ещё не сдал эту работу — оценивать пока нечего.');
            redirect('/teacher/homework/' . (int) $assignment['id']);
        }

        $stmt = db()->prepare(
            "UPDATE submissions
             SET status = 'reviewed', grade = ?, feedback = ?, reviewed_at = ?
             WHERE assignment_id = ? AND student_id = ? AND status IN ('submitted', 'reviewed')"
        );
        $stmt->execute([$grade, $feedback, date('Y-m-d H:i:s'), (int) $assignment['id'], $studentId]);

        $changed = $existing['status'] !== 'reviewed'
            || (int) $existing['grade'] !== (int) $grade
            || trim((string) $existing['feedback']) !== $feedback;

        if ($changed) {
            $student = user_by_id($studentId);
            $studentName = $student['full_name'] ?? 'Ученик';

            notify_user(
                $studentId,
                'grade',
                'homework',
                'Новая оценка: ' . $assignment['subject'],
                'Работа «' . $assignment['title'] . '» проверена. Оценка: ' . $grade . '.' . ($feedback !== '' ? ' Комментарий: ' . $feedback : ''),
                '/student/homework/' . (int) $assignment['id']
            );

            notify_users(
                parent_ids_for_student($studentId),
                'grade',
                'dashboard',
                'Оценка у ребёнка',
                $studentName . ': работа «' . $assignment['title'] . '» — оценка ' . $grade . '.',
                '/parent'
            );
        }

        flash_set('success', 'Оценка и комментарий сохранены.');
        redirect('/teacher/homework/' . (int) $assignment['id']);
    }

    if ($path === '/teacher/schedule') {
        $user = require_role('teacher');

        if ($method === 'POST') {
            require_csrf();
            $groupId = (int) ($_POST['group_id'] ?? 0);
            $title = trim((string) ($_POST['title'] ?? ''));
            $startsInput = trim((string) ($_POST['starts_at'] ?? ''));
            $duration = (int) ($_POST['duration_min'] ?? 60);
            $room = trim((string) ($_POST['room'] ?? ''));
            $errors = [];

            if (!group_for_teacher($groupId, (int) $user['id'])) {
                $errors['group_id'] = 'Выберите свою группу.';
            }
            if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
                $errors['title'] = 'Тема занятия — от 3 до 150 символов.';
            }
            $startsAt = $startsInput !== '' ? strtotime($startsInput) : false;
            if (!$startsAt) {
                $errors['starts_at'] = 'Укажите дату и время занятия.';
            }
            if ($duration < 30 || $duration > 240) {
                $errors['duration_min'] = 'Длительность — от 30 до 240 минут.';
            }
            if (mb_strlen($room) > 120) {
                $errors['room'] = 'Слишком длинное описание аудитории.';
            }

            if ($errors) {
                flash_set('errors', $errors);
                flash_set('old', [
                    'group_id' => $groupId,
                    'title' => $title,
                    'starts_at' => $startsInput,
                    'duration_min' => $duration,
                    'room' => $room,
                ]);
                redirect('/teacher/schedule');
            }

            $stmt = db()->prepare('INSERT INTO lessons (group_id, title, starts_at, duration_min, room, created_at) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$groupId, $title, date('Y-m-d H:i:s', $startsAt), $duration, $room, date('Y-m-d H:i:s')]);
            flash_set('success', 'Занятие добавлено в расписание.');
            redirect('/teacher/schedule');
        }

        $weekStart = week_start($_GET['week'] ?? null);
        $monthStart = month_start($_GET['month'] ?? null);
        $plannerView = (string) ($_GET['view'] ?? 'week') === 'month' ? 'month' : 'week';

        render_app('teacher/schedule', [
            'user' => $user,
            'pageTitle' => 'Расписание · Пик',
            'groups' => teacher_groups((int) $user['id']),
            'lessons' => teacher_lessons((int) $user['id']),
            'weekStart' => $weekStart,
            'monthStart' => $monthStart,
            'plannerView' => $plannerView,
            'weekBaseUrl' => '/teacher/schedule',
            'plannerRole' => 'teacher',
            'errors' => flash_get('errors', []),
            'old' => flash_get('old', []),
        ], 'schedule');
        return;
    }

    if (preg_match('#^/teacher/schedule/(\d+)/edit$#', $path, $m) && $method === 'GET') {
        $user = require_role('teacher');
        $lesson = teacher_lesson((int) $m[1], (int) $user['id']);

        if (!$lesson) {
            abort_404();
        }

        render_app('teacher/schedule_edit', [
            'user' => $user,
            'pageTitle' => 'Изменить занятие · Пик',
            'lesson' => $lesson,
            'groups' => teacher_groups((int) $user['id']),
            'errors' => flash_get('errors', []),
            'old' => flash_get('old', []),
        ], 'schedule');
        return;
    }

    if (preg_match('#^/teacher/schedule/(\d+)$#', $path, $m) && $method === 'POST') {
        $user = require_role('teacher');
        require_csrf();
        $lesson = teacher_lesson((int) $m[1], (int) $user['id']);

        if (!$lesson) {
            abort_404();
        }

        $groupId = (int) ($_POST['group_id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        $startsInput = trim((string) ($_POST['starts_at'] ?? ''));
        $duration = (int) ($_POST['duration_min'] ?? 60);
        $room = trim((string) ($_POST['room'] ?? ''));
        $errors = [];

        if (!group_for_teacher($groupId, (int) $user['id'])) {
            $errors['group_id'] = 'Выберите свою группу.';
        }
        if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
            $errors['title'] = 'Тема занятия — от 3 до 150 символов.';
        }
        $startsAt = $startsInput !== '' ? strtotime($startsInput) : false;
        if (!$startsAt) {
            $errors['starts_at'] = 'Укажите дату и время занятия.';
        }
        if ($duration < 30 || $duration > 240) {
            $errors['duration_min'] = 'Длительность — от 30 до 240 минут.';
        }
        if (mb_strlen($room) > 120) {
            $errors['room'] = 'Слишком длинное описание аудитории.';
        }

        if ($errors) {
            flash_set('errors', $errors);
            flash_set('old', [
                'group_id' => $groupId,
                'title' => $title,
                'starts_at' => $startsInput,
                'duration_min' => $duration,
                'room' => $room,
            ]);
            redirect('/teacher/schedule/' . (int) $lesson['id'] . '/edit');
        }

        $stmt = db()->prepare('UPDATE lessons SET group_id = ?, title = ?, starts_at = ?, duration_min = ?, room = ? WHERE id = ?');
        $stmt->execute([$groupId, $title, date('Y-m-d H:i:s', $startsAt), $duration, $room, (int) $lesson['id']]);
        flash_set('success', 'Изменения в расписании сохранены.');
        redirect('/teacher/schedule');
    }

    if (preg_match('#^/teacher/schedule/(\d+)/delete$#', $path, $m) && $method === 'POST') {
        $user = require_role('teacher');
        require_csrf();
        $lesson = teacher_lesson((int) $m[1], (int) $user['id']);

        if (!$lesson) {
            abort_404();
        }

        $stmt = db()->prepare('DELETE FROM lessons WHERE id = ?');
        $stmt->execute([(int) $lesson['id']]);
        flash_set('success', 'Занятие удалено из расписания.');
        redirect('/teacher/schedule');
    }

    if ($path === '/teacher/messages') {
        $user = require_role('teacher');

        if ($method === 'POST') {
            require_csrf();
            $type = (string) ($_POST['recipient_type'] ?? 'group');
            $body = trim((string) ($_POST['body'] ?? ''));
            $errors = [];

            if (!in_array($type, ['group', 'user'], true)) {
                $errors['recipient_type'] = 'Выберите, кому отправить сообщение.';
            }
            if (mb_strlen($body) < 2 || mb_strlen($body) > 2000) {
                $errors['body'] = 'Сообщение — от 2 до 2000 символов.';
            }

            if ($type === 'group') {
                $groupId = (int) ($_POST['group_id'] ?? 0);
                if (!group_for_teacher($groupId, (int) $user['id'])) {
                    $errors['group_id'] = 'Выберите свою группу.';
                }
                if (!$errors) {
                    $stmt = db()->prepare("INSERT INTO messages (sender_id, recipient_type, group_id, recipient_id, body, created_at) VALUES (?, 'group', ?, NULL, ?, ?)");
                    $stmt->execute([(int) $user['id'], $groupId, $body, date('Y-m-d H:i:s')]);

                    $preview = mb_strimwidth($body, 0, 140, '…');
                    $studentIds = group_student_ids($groupId);
                    $group = group_by_id($groupId);
                    notify_users(
                        $studentIds,
                        'message',
                        'messages',
                        'Новое сообщение от ' . $user['full_name'],
                        'Группе «' . ($group['title'] ?? '') . '»: ' . $preview,
                        '/messages'
                    );
                    $parentIds = [];
                    foreach ($studentIds as $studentId) {
                        $parentIds = array_merge($parentIds, parent_ids_for_student($studentId));
                    }
                    notify_users(
                        $parentIds,
                        'message',
                        'messages',
                        'Сообщение для группы ребёнка',
                        $user['full_name'] . ' · «' . ($group['title'] ?? '') . '»: ' . $preview,
                        '/messages'
                    );

                    flash_set('success', 'Сообщение отправлено группе.');
                    redirect('/teacher/messages');
                }
            } else {
                $studentId = (int) ($_POST['student_id'] ?? 0);
                $stmt = db()->prepare(
                    'SELECT COUNT(*) FROM group_students gs JOIN groups g ON g.id = gs.group_id WHERE gs.student_id = ? AND g.teacher_id = ?'
                );
                $stmt->execute([$studentId, (int) $user['id']]);
                if ((int) $stmt->fetchColumn() === 0) {
                    $errors['student_id'] = 'Выберите ученика из своих групп.';
                }
                if (!$errors) {
                    $stmt = db()->prepare("INSERT INTO messages (sender_id, recipient_type, group_id, recipient_id, body, created_at) VALUES (?, 'user', NULL, ?, ?, ?)");
                    $stmt->execute([(int) $user['id'], $studentId, $body, date('Y-m-d H:i:s')]);

                    $preview = mb_strimwidth($body, 0, 140, '…');
                    $student = user_by_id($studentId);
                    notify_user(
                        $studentId,
                        'message',
                        'messages',
                        'Новое личное сообщение от ' . $user['full_name'],
                        $preview,
                        '/messages'
                    );
                    notify_users(
                        parent_ids_for_student($studentId),
                        'message',
                        'messages',
                        'Личное сообщение для ребёнка',
                        ($student['full_name'] ?? 'Ученик') . ' · от ' . $user['full_name'] . ': ' . $preview,
                        '/messages'
                    );

                    flash_set('success', 'Личное сообщение отправлено ученику.');
                    redirect('/teacher/messages');
                }
            }

            flash_set('errors', $errors);
            flash_set('old', [
                'recipient_type' => $type,
                'group_id' => (int) ($_POST['group_id'] ?? 0),
                'student_id' => (int) ($_POST['student_id'] ?? 0),
                'body' => $body,
            ]);
            redirect('/teacher/messages');
        }

        render_app('teacher/messages', [
            'user' => $user,
            'pageTitle' => 'Сообщения · Пик',
            'groups' => teacher_groups((int) $user['id']),
            'students' => teacher_students((int) $user['id']),
            'messages' => teacher_sent_messages((int) $user['id']),
            'preselectGroup' => (int) ($_GET['group_id'] ?? 0),
            'preselectStudent' => (int) ($_GET['student_id'] ?? 0),
            'errors' => flash_get('errors', []),
            'old' => flash_get('old', []),
        ], 'messages');
        return;
    }

    /* ---- Администратор ------------------------------------------------------ */

    if ($path === '/admin') {
        $user = require_role('admin');
        $users = admin_users();
        render_app('admin/dashboard', [
            'user' => $user,
            'pageTitle' => 'Админ-панель · Пик',
            'stats' => admin_stats(),
            'recentUsers' => array_slice($users, 0, 6),
            'groups' => admin_groups(),
        ], 'dashboard');
        return;
    }

    if ($path === '/admin/leads' && $method === 'GET') {
        $user = require_role('admin');
        $leads = admin_leads();
        $newCount = count(array_filter($leads, static fn(array $lead): bool => $lead['status'] === 'new'));

        render_app('admin/leads', [
            'user' => $user,
            'pageTitle' => 'Заявки · Пик',
            'leads' => $leads,
            'newCount' => $newCount,
            'processedCount' => count($leads) - $newCount,
        ], 'leads');
        return;
    }

    if (preg_match('#^/admin/leads/(\d+)/status$#', $path, $m) && $method === 'POST') {
        $user = require_role('admin');
        require_csrf();
        $lead = lead_by_id((int) $m[1]);

        if (!$lead) {
            abort_404();
        }

        $status = (string) ($_POST['status'] ?? 'processed');
        if (!in_array($status, ['new', 'processed'], true)) {
            $status = 'processed';
        }

        $stmt = db()->prepare('UPDATE leads SET status = ?, processed_at = ? WHERE id = ?');
        $stmt->execute([$status, $status === 'processed' ? date('Y-m-d H:i:s') : null, (int) $lead['id']]);

        flash_set('success', $status === 'processed'
            ? 'Заявка отмечена как обработанная.'
            : 'Заявка возвращена в список новых.');
        redirect('/admin/leads');
    }

    if ($path === '/admin/users') {
        $user = require_role('admin');

        if ($method === 'POST') {
            require_csrf();
            $fullName = trim((string) ($_POST['full_name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $role = (string) ($_POST['role'] ?? '');
            $groupIds = array_values(array_unique(array_filter(array_map('intval', (array) ($_POST['group_ids'] ?? [])))));
            $childIds = array_values(array_unique(array_filter(array_map('intval', (array) ($_POST['child_ids'] ?? [])))));
            $createParent = isset($_POST['create_parent']) && (string) $_POST['create_parent'] === '1';
            $parentName = trim((string) ($_POST['parent_name'] ?? ''));
            $parentEmail = trim((string) ($_POST['parent_email'] ?? ''));
            $existingParentId = (int) ($_POST['existing_parent_id'] ?? 0);
            $errors = [];

            if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 120) {
                $errors['full_name'] = 'ФИО — от 2 до 120 символов.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Укажите корректный email.';
            }
            if (!in_array($role, ['admin', 'teacher', 'student', 'parent'], true)) {
                $errors['role'] = 'Выберите роль.';
            }

            $emailExists = static function (string $value) use ($errors): bool {
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    return false;
                }
                $stmt = db()->prepare('SELECT COUNT(*) FROM users WHERE email = ? COLLATE NOCASE');
                $stmt->execute([$value]);

                return (int) $stmt->fetchColumn() > 0;
            };

            if (!isset($errors['email']) && $emailExists($email)) {
                $errors['email'] = 'Пользователь с таким email уже существует.';
            }

            if ($role === 'student') {
                if (!$groupIds) {
                    $errors['group_ids'] = 'Выберите хотя бы одну группу для ученика.';
                } else {
                    $placeholders = implode(',', array_fill(0, count($groupIds), '?'));
                    $stmt = db()->prepare("SELECT COUNT(*) FROM groups WHERE id IN ($placeholders)");
                    $stmt->execute($groupIds);
                    if ((int) $stmt->fetchColumn() !== count($groupIds)) {
                        $errors['group_ids'] = 'Среди выбранных групп есть некорректная запись.';
                    }
                }

                if ($createParent && $existingParentId > 0) {
                    $errors['create_parent'] = 'Выберите что-то одно: создать нового родителя или привязать существующего.';
                }

                if ($createParent) {
                    if (mb_strlen($parentName) < 2 || mb_strlen($parentName) > 120) {
                        $errors['parent_name'] = 'ФИО родителя — от 2 до 120 символов.';
                    }
                    if (!filter_var($parentEmail, FILTER_VALIDATE_EMAIL)) {
                        $errors['parent_email'] = 'Укажите корректный email родителя.';
                    } elseif ($emailExists($parentEmail)) {
                        $errors['parent_email'] = 'Пользователь с таким email уже существует.';
                    }
                } elseif ($existingParentId > 0) {
                    $stmt = db()->prepare("SELECT COUNT(*) FROM users WHERE id = ? AND role = 'parent'");
                    $stmt->execute([$existingParentId]);
                    if ((int) $stmt->fetchColumn() !== 1) {
                        $errors['existing_parent_id'] = 'Выберите существующего родителя из списка.';
                    }
                }
            }

            if ($role === 'parent') {
                if (!$childIds) {
                    $errors['child_ids'] = 'Для родителя выберите хотя бы одного ребёнка.';
                } else {
                    $placeholders = implode(',', array_fill(0, count($childIds), '?'));
                    $stmt = db()->prepare("SELECT COUNT(*) FROM users WHERE role = 'student' AND id IN ($placeholders)");
                    $stmt->execute($childIds);
                    if ((int) $stmt->fetchColumn() !== count($childIds)) {
                        $errors['child_ids'] = 'Среди выбранных детей есть некорректная запись.';
                    }
                }
            }

            if ($errors) {
                flash_set('errors', $errors);
                flash_set('old', [
                    'full_name' => $fullName,
                    'email' => $email,
                    'role' => $role,
                    'group_ids' => $groupIds,
                    'child_ids' => $childIds,
                    'create_parent' => $createParent ? '1' : '0',
                    'parent_name' => $parentName,
                    'parent_email' => $parentEmail,
                    'existing_parent_id' => $existingParentId,
                ]);
                redirect('/admin/users');
            }

            $pdo = db();
            $pdo->beginTransaction();
            $accounts = [];

            try {
                $tempPassword = generate_temp_password();
                $stmt = $pdo->prepare('INSERT INTO users (email, full_name, role, password_hash, must_change_password, created_at) VALUES (?, ?, ?, ?, 1, ?)');
                $stmt->execute([$email, $fullName, $role, password_hash($tempPassword, PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);
                $newId = (int) $pdo->lastInsertId();

                $accounts[] = [
                    'action' => 'create',
                    'name' => $fullName,
                    'email' => $email,
                    'role' => $role,
                    'temp_password' => $tempPassword,
                ];

                if ($role === 'student') {
                    $link = $pdo->prepare('INSERT OR IGNORE INTO group_students (group_id, student_id) VALUES (?, ?)');
                    foreach ($groupIds as $groupId) {
                        $link->execute([$groupId, $newId]);
                    }

                    if ($createParent) {
                        $parentTemp = generate_temp_password();
                        $stmt = $pdo->prepare('INSERT INTO users (email, full_name, role, password_hash, must_change_password, created_at) VALUES (?, ?, \'parent\', ?, 1, ?)');
                        $stmt->execute([$parentEmail, $parentName, password_hash($parentTemp, PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);
                        $parentId = (int) $pdo->lastInsertId();

                        $link = $pdo->prepare('INSERT INTO parent_students (parent_id, student_id) VALUES (?, ?)');
                        $link->execute([$parentId, $newId]);

                        $accounts[] = [
                            'action' => 'create',
                            'name' => $parentName,
                            'email' => $parentEmail,
                            'role' => 'parent',
                            'temp_password' => $parentTemp,
                        ];
                    } elseif ($existingParentId > 0) {
                        $link = $pdo->prepare('INSERT OR IGNORE INTO parent_students (parent_id, student_id) VALUES (?, ?)');
                        $link->execute([$existingParentId, $newId]);
                    }
                }

                if ($role === 'parent') {
                    $link = $pdo->prepare('INSERT OR IGNORE INTO parent_students (parent_id, student_id) VALUES (?, ?)');
                    foreach ($childIds as $childId) {
                        $link->execute([$newId, $childId]);
                    }
                }

                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }

            flash_set('created_accounts', $accounts);
            flash_set('success', count($accounts) > 1
                ? 'Ученик и родитель созданы и привязаны. Передайте временные пароли — они показаны один раз.'
                : 'Пользователь создан. Передайте ему временный пароль — он показан один раз.');
            redirect('/admin/users');
        }

        render_app('admin/users', [
            'user' => $user,
            'pageTitle' => 'Пользователи · Пик',
            'users' => admin_users(),
            'groups' => admin_groups(),
            'students' => admin_students_with_groups(),
            'parents' => admin_parents(),
            'createdAccounts' => flash_get('created_accounts', []),
            'errors' => flash_get('errors', []),
            'old' => flash_get('old', []),
        ], 'users');
        return;
    }

    if (preg_match('#^/admin/users/(\d+)/reset-password$#', $path, $m) && $method === 'POST') {
        $user = require_role('admin');
        require_csrf();
        $targetId = (int) $m[1];
        $target = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $target->execute([$targetId]);
        $targetUser = $target->fetch();

        if (!$targetUser) {
            abort_404();
        }

        if ((int) $targetUser['id'] === (int) $user['id']) {
            flash_set('error', 'Нельзя сбросить пароль самому себе через этот раздел.');
            redirect('/admin/users');
        }

        $tempPassword = generate_temp_password();
        $stmt = db()->prepare('UPDATE users SET password_hash = ?, must_change_password = 1 WHERE id = ?');
        $stmt->execute([password_hash($tempPassword, PASSWORD_DEFAULT), $targetId]);

        flash_set('created_accounts', [[
            'action' => 'reset',
            'name' => $targetUser['full_name'],
            'email' => $targetUser['email'],
            'role' => $targetUser['role'],
            'temp_password' => $tempPassword,
        ]]);
        flash_set('success', 'Пароль сброшен. Новый временный пароль показан один раз.');
        redirect('/admin/users');
    }

    if ($path === '/admin/payments' && $method === 'GET') {
        $user = require_role('admin');

        render_app('admin/payments', [
            'user' => $user,
            'pageTitle' => 'Оплаты · Пик',
            'payments' => admin_payments(),
            'parents' => admin_parents(),
            'students' => admin_students_with_groups(),
            'groups' => admin_groups(),
            'errors' => flash_get('errors', []),
            'old' => flash_get('old', []),
        ], 'payments');
        return;
    }

    if ($path === '/admin/payments' && $method === 'POST') {
        $user = require_role('admin');
        require_csrf();
        $parentId = (int) ($_POST['parent_id'] ?? 0);
        $studentId = (int) ($_POST['student_id'] ?? 0);
        $groupId = (int) ($_POST['group_id'] ?? 0);
        $titleInput = trim((string) ($_POST['title'] ?? ''));
        $amountRaw = trim((string) ($_POST['amount'] ?? ''));
        $errors = [];

        $parent = user_by_id($parentId);
        if (!$parent || $parent['role'] !== 'parent') {
            $errors['parent_id'] = 'Выберите родителя.';
        }

        $student = user_by_id($studentId);
        if (!$student || $student['role'] !== 'student') {
            $errors['student_id'] = 'Выберите ребёнка.';
        }

        if (!$errors) {
            $stmt = db()->prepare('SELECT COUNT(*) FROM parent_students WHERE parent_id = ? AND student_id = ?');
            $stmt->execute([$parentId, $studentId]);
            if ((int) $stmt->fetchColumn() !== 1) {
                $errors['student_id'] = 'Этот ребёнок не привязан к выбранному родителю. Сначала привяжите ученика к родителю.';
            }
        }

        $courseName = '';
        if ($groupId > 0) {
            $group = group_by_id($groupId);
            if (!$group) {
                $errors['group_id'] = 'Выберите курс из списка.';
            } else {
                $courseName = $group['title'];
                $stmt = db()->prepare('SELECT COUNT(*) FROM group_students WHERE group_id = ? AND student_id = ?');
                $stmt->execute([$groupId, $studentId]);
                if ((int) $stmt->fetchColumn() !== 1) {
                    $errors['group_id'] = 'Ученик не записан на выбранный курс.';
                }
            }
        }

        $amount = filter_var($amountRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000]]);
        if ($amount === false) {
            $errors['amount'] = 'Укажите сумму — целое число больше нуля.';
        }

        if (mb_strlen($titleInput) > 150) {
            $errors['title'] = 'Название платежа — не более 150 символов.';
        }

        if ($errors) {
            flash_set('errors', $errors);
            flash_set('old', [
                'parent_id' => $parentId,
                'student_id' => $studentId,
                'group_id' => $groupId,
                'title' => $titleInput,
                'amount' => $amountRaw,
            ]);
            redirect('/admin/payments');
        }

        $title = $titleInput !== '' ? $titleInput : ($courseName !== '' ? 'Оплата · ' . $courseName : 'Оплата обучения');

        $stmt = db()->prepare("INSERT INTO payments (student_id, parent_id, title, amount, status, course_name, created_at) VALUES (?, ?, ?, ?, 'pending', ?, ?)");
        $stmt->execute([$studentId, $parentId, $title, (int) $amount, $courseName, date('Y-m-d H:i:s')]);
        $paymentId = (int) db()->lastInsertId();

        notify_user(
            $parentId,
            'payment',
            'payments',
            'Выставлен счёт на оплату',
            $student['full_name'] . ': «' . $title . '» — ' . format_money((int) $amount) . '.',
            '/parent/payments/' . $paymentId
        );

        flash_set('success', 'Счёт выставлен родителю. Он появился в личном кабинете родителя и в списке оплат.');
        redirect('/admin/payments');
    }

    if ($path === '/admin/groups') {
        $user = require_role('admin');

        if ($method === 'POST') {
            require_csrf();
            $title = trim((string) ($_POST['title'] ?? ''));
            $subject = trim((string) ($_POST['subject'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            $color = (string) ($_POST['color'] ?? 'blue');
            $teacherId = (int) ($_POST['teacher_id'] ?? 0);
            $studentIds = array_map('intval', (array) ($_POST['student_ids'] ?? []));
            $errors = [];

            if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
                $errors['title'] = 'Название группы — от 3 до 150 символов.';
            }
            if (!in_array($subject, subject_options(), true)) {
                $errors['subject'] = 'Выберите предмет из списка.';
            }
            if (!array_key_exists($color, color_options())) {
                $errors['color'] = 'Выберите цвет группы.';
            }
            $stmt = db()->prepare("SELECT COUNT(*) FROM users WHERE id = ? AND role = 'teacher'");
            $stmt->execute([$teacherId]);
            if ((int) $stmt->fetchColumn() !== 1) {
                $errors['teacher_id'] = 'Выберите преподавателя.';
            }
            if (mb_strlen($description) > 500) {
                $errors['description'] = 'Описание — не более 500 символов.';
            }

            if ($errors) {
                flash_set('errors', $errors);
                flash_set('old', [
                    'title' => $title,
                    'subject' => $subject,
                    'description' => $description,
                    'color' => $color,
                    'teacher_id' => $teacherId,
                    'student_ids' => $studentIds,
                ]);
                redirect('/admin/groups');
            }

            $pdo = db();
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare('INSERT INTO groups (title, subject, description, color, teacher_id, created_at) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$title, $subject, $description, $color, $teacherId, date('Y-m-d H:i:s')]);
                $groupId = (int) $pdo->lastInsertId();

                $link = $pdo->prepare("INSERT OR IGNORE INTO group_students (group_id, student_id) SELECT ?, id FROM users WHERE id = ? AND role = 'student'");
                foreach (array_unique(array_filter($studentIds)) as $studentId) {
                    $link->execute([$groupId, $studentId]);
                }

                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }

            flash_set('success', 'Группа создана.');
            redirect('/admin/groups');
        }

        $groups = admin_groups();
        foreach ($groups as &$group) {
            $group['students'] = group_students((int) $group['id']);
        }
        unset($group);

        render_app('admin/groups', [
            'user' => $user,
            'pageTitle' => 'Группы · Пик',
            'groups' => $groups,
            'teachers' => admin_teachers(),
            'students' => admin_students(),
            'errors' => flash_get('errors', []),
            'old' => flash_get('old', []),
        ], 'groups');
        return;
    }

    abort_404();
}

function handle_change_password(string $method): void
{
    $user = require_login();
    $mustChange = (int) $user['must_change_password'] === 1;

    if ($method === 'POST') {
        require_csrf();
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $errors = [];

        if (!$mustChange) {
            if ($currentPassword === '' || !password_verify($currentPassword, $user['password_hash'])) {
                $errors['current_password'] = 'Введите текущий пароль.';
            }
        }

        $length = mb_strlen($newPassword);
        if ($length < 8) {
            $errors['new_password'] = 'Новый пароль — не менее 8 символов.';
        } elseif ($length > 72) {
            $errors['new_password'] = 'Новый пароль — не более 72 символов.';
        } elseif (!preg_match('/[A-Za-zА-Яа-я]/u', $newPassword) || !preg_match('/\d/', $newPassword)) {
            $errors['new_password'] = 'Добавьте в пароль хотя бы одну букву и одну цифру.';
        } elseif (password_verify($newPassword, $user['password_hash'])) {
            $errors['new_password'] = 'Новый пароль должен отличаться от временного.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'] = 'Пароли не совпадают.';
        }

        if ($errors) {
            flash_set('errors', $errors);
            redirect('/change-password');
        }

        update_user_password((int) $user['id'], $newPassword);
        $user = current_user();

        flash_set('success', $mustChange
            ? 'Пароль обновлён. Теперь вы входите только с новым паролем.'
            : 'Пароль изменён.');

        redirect(role_home((string) $user['role']));
    }

    render_app('auth/change_password', [
        'user' => $user,
        'pageTitle' => $mustChange ? 'Создайте новый пароль · Пик' : 'Смена пароля · Пик',
        'mustChange' => $mustChange,
        'errors' => flash_get('errors', []),
    ], '');
}

function handle_lead_submit(): void
{
    $accept = (string) ($_SERVER['HTTP_ACCEPT'] ?? '');
    $requestedWith = (string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
    $wantsJson = str_contains($accept, 'application/json') || $requestedWith === 'fetch';

    $respond = static function (array $payload, int $status = 200) use ($wantsJson): never {
        if ($wantsJson) {
            http_response_code($status);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($payload, JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (!empty($payload['ok'])) {
            flash_set('lead_done', [
                'name' => $payload['lead']['name'] ?? '',
                'phone' => $payload['lead']['phone'] ?? '',
            ]);
            redirect('/?lead=done');
        }

        flash_set('lead_errors', $payload['errors'] ?? []);
        flash_set('lead_old', $payload['old'] ?? []);
        redirect('/?lead=form');
    };

    if (!csrf_verify()) {
        $respond(['ok' => false, 'message' => 'Сессия устарела. Обновите страницу и попробуйте ещё раз.', 'errors' => []], 419);
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $phoneRaw = trim((string) ($_POST['phone'] ?? ''));
    $grade = trim((string) ($_POST['grade'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $comment = trim((string) ($_POST['comment'] ?? ''));
    $consent = isset($_POST['consent']) && (string) $_POST['consent'] === '1';

    $allowedGrades = ['Ученик 10 класса', 'Ученик 11 класса', 'Родитель', 'Другое'];
    $allowedSubjects = ['Математика', 'Русский язык', 'Информатика', 'Не знаю — нужна консультация'];

    $errors = [];

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors['name'] = 'Укажите имя — минимум 2 символа.';
    }

    $digits = preg_replace('/\D+/', '', $phoneRaw) ?? '';
    if (strlen($digits) === 11 && $digits[0] === '8') {
        $digits = '7' . substr($digits, 1);
    } elseif (strlen($digits) === 10 && $digits[0] === '9') {
        $digits = '7' . $digits;
    }

    $phone = '';
    if (strlen($digits) !== 11 || $digits[0] !== '7') {
        $errors['phone'] = 'Введите телефон в формате +7 (999) 123-45-67.';
    } else {
        $phone = '+7 (' . substr($digits, 1, 3) . ') ' . substr($digits, 4, 3) . '-' . substr($digits, 7, 2) . '-' . substr($digits, 9, 2);
    }

    if ($grade !== '' && !in_array($grade, $allowedGrades, true)) {
        $errors['grade'] = 'Выберите, кто вы.';
    }

    if ($subject !== '' && !in_array($subject, $allowedSubjects, true)) {
        $errors['subject'] = 'Выберите предмет из списка.';
    }

    if (mb_strlen($comment) > 1000) {
        $errors['comment'] = 'Комментарий — не более 1000 символов.';
    }

    if (!$consent) {
        $errors['consent'] = 'Нужно согласие на обработку персональных данных.';
    }

    $old = [
        'name' => $name,
        'phone' => $phoneRaw,
        'grade' => $grade,
        'subject' => $subject,
        'comment' => $comment,
    ];

    if ($errors) {
        $respond(['ok' => false, 'message' => 'Проверьте поля формы.', 'errors' => $errors, 'old' => $old], 422);
    }

    $normalizedGrade = $grade !== '' ? $grade : 'Не указано';
    $normalizedSubject = $subject !== '' ? $subject : 'Не знаю — нужна консультация';

    $stmt = db()->prepare('INSERT INTO leads (name, phone, grade, subject, comment, status, created_at) VALUES (?, ?, ?, ?, ?, \'new\', ?)');
    $stmt->execute([$name, $phone, $normalizedGrade, $normalizedSubject, $comment, date('Y-m-d H:i:s')]);
    $leadId = (int) db()->lastInsertId();

    notify_users(
        admin_ids(),
        'lead',
        'leads',
        'Новая заявка на консультацию',
        $name . ' · ' . $normalizedSubject . ' · ' . $phone . ($comment !== '' ? '. ' . mb_strimwidth($comment, 0, 120, '…') : ''),
        '/admin/leads'
    );

    $respond([
        'ok' => true,
        'message' => 'Заявка принята! Оператор перезвонит вам в течение 15 минут в рабочее время.',
        'lead' => ['id' => $leadId, 'name' => $name, 'phone' => $phone],
    ]);
}

function abort_404(): never
{
    http_response_code(404);
    render_public('404', ['pageTitle' => 'Страница не найдена · Пик']);
    exit;
}
