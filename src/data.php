<?php
declare(strict_types=1);

/* ---- Группы -------------------------------------------------------------- */

function teacher_groups(int $teacherId): array
{
    $stmt = db()->prepare(
        "SELECT g.*, u.full_name AS teacher_name,
            (SELECT COUNT(*) FROM group_students gs WHERE gs.group_id = g.id) AS students_count,
            (SELECT COUNT(*) FROM assignments a WHERE a.group_id = g.id) AS assignments_count
         FROM groups g
         JOIN users u ON u.id = g.teacher_id
         WHERE g.teacher_id = ?
         ORDER BY g.id"
    );
    $stmt->execute([$teacherId]);

    return $stmt->fetchAll();
}

function group_by_id(int $groupId): ?array
{
    $stmt = db()->prepare(
        'SELECT g.*, u.full_name AS teacher_name
         FROM groups g
         JOIN users u ON u.id = g.teacher_id
         WHERE g.id = ? LIMIT 1'
    );
    $stmt->execute([$groupId]);
    $group = $stmt->fetch();

    return $group ?: null;
}

function group_for_teacher(int $groupId, int $teacherId): ?array
{
    $group = group_by_id($groupId);
    if (!$group || (int) $group['teacher_id'] !== $teacherId) {
        return null;
    }

    return $group;
}

function group_students(int $groupId): array
{
    $stmt = db()->prepare(
        'SELECT u.*
         FROM group_students gs
         JOIN users u ON u.id = gs.student_id
         WHERE gs.group_id = ?
         ORDER BY u.full_name'
    );
    $stmt->execute([$groupId]);

    return $stmt->fetchAll();
}

function group_student_ids(int $groupId): array
{
    $stmt = db()->prepare('SELECT student_id FROM group_students WHERE group_id = ? ORDER BY student_id');
    $stmt->execute([$groupId]);

    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

function subject_options(): array
{
    return ['Математика', 'Русский язык', 'Информатика', 'Физика', 'Химия', 'Биология', 'История', 'Обществознание', 'Английский язык'];
}

function color_options(): array
{
    return ['blue' => 'Синий', 'yellow' => 'Жёлтый', 'coral' => 'Коралловый', 'mint' => 'Мятный'];
}

/* ---- Ученик -------------------------------------------------------------- */

function student_groups(int $studentId): array
{
    $stmt = db()->prepare(
        'SELECT g.*, u.full_name AS teacher_name
         FROM group_students gs
         JOIN groups g ON g.id = gs.group_id
         JOIN users u ON u.id = g.teacher_id
         WHERE gs.student_id = ?
         ORDER BY g.title'
    );
    $stmt->execute([$studentId]);

    return $stmt->fetchAll();
}

function student_group_ids(int $studentId): array
{
    $stmt = db()->prepare('SELECT group_id FROM group_students WHERE student_id = ?');
    $stmt->execute([$studentId]);

    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

function student_assignments(int $studentId, ?int $groupId = null): array
{
    $sql = "SELECT a.*, g.title AS group_title, g.subject, g.color, u.full_name AS teacher_name,
                s.id AS submission_id, s.status AS submission_status, s.grade, s.feedback,
                s.answer_text, s.submitted_at, s.reviewed_at
            FROM assignments a
            JOIN groups g ON g.id = a.group_id
            JOIN group_students gs ON gs.group_id = a.group_id AND gs.student_id = ?
            JOIN users u ON u.id = a.teacher_id
            LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
            WHERE 1 = 1";
    $params = [$studentId, $studentId];

    if ($groupId !== null) {
        $sql .= ' AND a.group_id = ?';
        $params[] = $groupId;
    }

    $sql .= ' ORDER BY (a.due_at IS NULL), a.due_at ASC, a.id DESC';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);

    $rows = $stmt->fetchAll();
    foreach ($rows as &$row) {
        $submission = $row['submission_id'] ? ['status' => $row['submission_status']] : null;
        $row['status'] = homework_status($row, $submission);
    }
    unset($row);

    return $rows;
}

function student_assignment(int $assignmentId, int $studentId): ?array
{
    $stmt = db()->prepare(
        "SELECT a.*, g.title AS group_title, g.subject, g.color, u.full_name AS teacher_name,
                s.id AS submission_id, s.status AS submission_status, s.grade, s.feedback,
                s.answer_text, s.submitted_at, s.reviewed_at
         FROM assignments a
         JOIN groups g ON g.id = a.group_id
         JOIN group_students gs ON gs.group_id = a.group_id AND gs.student_id = ?
         JOIN users u ON u.id = a.teacher_id
         LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
         WHERE a.id = ?
         LIMIT 1"
    );
    $stmt->execute([$studentId, $studentId, $assignmentId]);
    $row = $stmt->fetch();

    if (!$row) {
        return null;
    }

    $submission = $row['submission_id'] ? ['status' => $row['submission_status']] : null;
    $row['status'] = homework_status($row, $submission);

    return $row;
}

function student_progress(int $studentId): array
{
    $stmt = db()->prepare(
        "SELECT g.id, g.title AS group_title, g.subject, g.color, u.full_name AS teacher_name,
                COUNT(a.id) AS total_assignments,
                COALESCE(SUM(CASE WHEN s.status IN ('submitted', 'reviewed') THEN 1 ELSE 0 END), 0) AS done_count,
                COALESCE(SUM(CASE WHEN s.status = 'reviewed' THEN 1 ELSE 0 END), 0) AS reviewed_count,
                AVG(CASE WHEN s.status = 'reviewed' AND s.grade IS NOT NULL THEN s.grade END) AS avg_grade
         FROM group_students gs
         JOIN groups g ON g.id = gs.group_id
         JOIN users u ON u.id = g.teacher_id
         LEFT JOIN assignments a ON a.group_id = g.id
         LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = gs.student_id
         WHERE gs.student_id = ?
         GROUP BY g.id
         ORDER BY g.title"
    );
    $stmt->execute([$studentId]);
    $rows = $stmt->fetchAll();

    foreach ($rows as &$row) {
        $total = (int) $row['total_assignments'];
        $done = (int) $row['done_count'];
        $row['total_assignments'] = $total;
        $row['done_count'] = $done;
        $row['reviewed_count'] = (int) $row['reviewed_count'];
        $row['progress_percent'] = $total > 0 ? (int) round($done / $total * 100) : 0;
        $row['avg_grade'] = $row['avg_grade'] !== null ? round((float) $row['avg_grade'], 2) : null;
    }
    unset($row);

    return $rows;
}

function student_stats(int $studentId): array
{
    $progress = student_progress($studentId);
    $total = 0;
    $done = 0;
    $reviewed = 0;
    $gradeSum = 0.0;
    $gradeCount = 0;

    foreach ($progress as $row) {
        $total += $row['total_assignments'];
        $done += $row['done_count'];
        $reviewed += $row['reviewed_count'];
        if ($row['avg_grade'] !== null && $row['reviewed_count'] > 0) {
            $gradeSum += $row['avg_grade'] * $row['reviewed_count'];
            $gradeCount += $row['reviewed_count'];
        }
    }

    return [
        'total_assignments' => $total,
        'done_assignments' => $done,
        'reviewed_assignments' => $reviewed,
        'progress_percent' => $total > 0 ? (int) round($done / $total * 100) : 0,
        'avg_grade' => $gradeCount > 0 ? round($gradeSum / $gradeCount, 2) : null,
    ];
}

function upcoming_lessons_for_student(int $studentId, int $limit = 50): array
{
    $now = date('Y-m-d H:i:s');
    $stmt = db()->prepare(
        "SELECT l.*, g.title AS group_title, g.subject, g.color, u.full_name AS teacher_name
         FROM lessons l
         JOIN groups g ON g.id = l.group_id
         JOIN group_students gs ON gs.group_id = g.id AND gs.student_id = ?
         JOIN users u ON u.id = g.teacher_id
         WHERE l.starts_at >= ?
         ORDER BY l.starts_at ASC
         LIMIT " . max(1, $limit)
    );
    $stmt->execute([$studentId, $now]);

    return $stmt->fetchAll();
}

function student_messages(int $studentId): array
{
    $stmt = db()->prepare(
        "SELECT m.*, s.full_name AS sender_name, g.title AS group_title
         FROM messages m
         JOIN users s ON s.id = m.sender_id
         LEFT JOIN groups g ON g.id = m.group_id
         WHERE (m.recipient_type = 'group' AND m.group_id IN (SELECT group_id FROM group_students WHERE student_id = ?))
            OR (m.recipient_type = 'user' AND m.recipient_id = ?)
         ORDER BY m.created_at DESC, m.id DESC"
    );
    $stmt->execute([$studentId, $studentId]);

    return $stmt->fetchAll();
}

/* ---- Родитель ------------------------------------------------------------ */

function parent_children(int $parentId): array
{
    $stmt = db()->prepare(
        'SELECT u.*
         FROM parent_students ps
         JOIN users u ON u.id = ps.student_id
         WHERE ps.parent_id = ?
         ORDER BY u.full_name'
    );
    $stmt->execute([$parentId]);

    return $stmt->fetchAll();
}

function parent_child(int $parentId, ?int $childId = null): ?array
{
    $children = parent_children($parentId);

    if (!$children) {
        return null;
    }

    if ($childId === null) {
        return $children[0];
    }

    foreach ($children as $child) {
        if ((int) $child['id'] === $childId) {
            return $child;
        }
    }

    return null;
}

function parent_payments(int $parentId): array
{
    $stmt = db()->prepare(
        'SELECT p.*, s.full_name AS student_name
         FROM payments p
         JOIN users s ON s.id = p.student_id
         WHERE p.parent_id = ?
         ORDER BY CASE WHEN p.status = \'pending\' THEN 0 ELSE 1 END, p.created_at DESC, p.id DESC'
    );
    $stmt->execute([$parentId]);

    return $stmt->fetchAll();
}

function payment_by_id(int $paymentId): ?array
{
    $stmt = db()->prepare(
        'SELECT p.*, s.full_name AS student_name
         FROM payments p
         JOIN users s ON s.id = p.student_id
         WHERE p.id = ? LIMIT 1'
    );
    $stmt->execute([$paymentId]);
    $payment = $stmt->fetch();

    return $payment ?: null;
}

function parent_payments_summary(int $parentId): array
{
    $stmt = db()->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END), 0) AS pending_total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_count,
            COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) AS paid_total
         FROM payments WHERE parent_id = ?"
    );
    $stmt->execute([$parentId]);
    $row = $stmt->fetch() ?: [];

    return [
        'pending_total' => (int) ($row['pending_total'] ?? 0),
        'pending_count' => (int) ($row['pending_count'] ?? 0),
        'paid_total' => (int) ($row['paid_total'] ?? 0),
    ];
}

/* ---- Преподаватель ------------------------------------------------------- */

function teacher_students(int $teacherId): array
{
    $stmt = db()->prepare(
        "SELECT u.*, GROUP_CONCAT(g.title, ' · ') AS group_titles
         FROM users u
         JOIN group_students gs ON gs.student_id = u.id
         JOIN groups g ON g.id = gs.group_id
         WHERE g.teacher_id = ?
         GROUP BY u.id
         ORDER BY u.full_name"
    );
    $stmt->execute([$teacherId]);

    return $stmt->fetchAll();
}

function teacher_assignments(int $teacherId): array
{
    $stmt = db()->prepare(
        "SELECT a.*, g.title AS group_title, g.subject, g.color,
            (SELECT COUNT(*) FROM group_students gs WHERE gs.group_id = a.group_id) AS total_students,
            (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id AND s.status = 'submitted') AS submitted_count,
            (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id AND s.status = 'reviewed') AS reviewed_count
         FROM assignments a
         JOIN groups g ON g.id = a.group_id
         WHERE a.teacher_id = ?
         ORDER BY CASE WHEN a.due_at IS NULL THEN 1 ELSE 0 END, a.due_at ASC, a.id DESC"
    );
    $stmt->execute([$teacherId]);

    return $stmt->fetchAll();
}

function assignment_by_id(int $assignmentId): ?array
{
    $stmt = db()->prepare(
        'SELECT a.*, g.title AS group_title, g.subject, g.color, g.teacher_id AS group_teacher_id, u.full_name AS teacher_name
         FROM assignments a
         JOIN groups g ON g.id = a.group_id
         JOIN users u ON u.id = a.teacher_id
         WHERE a.id = ? LIMIT 1'
    );
    $stmt->execute([$assignmentId]);
    $assignment = $stmt->fetch();

    return $assignment ?: null;
}

function assignment_for_teacher(int $assignmentId, int $teacherId): ?array
{
    $assignment = assignment_by_id($assignmentId);
    if (!$assignment || (int) $assignment['teacher_id'] !== $teacherId) {
        return null;
    }

    return $assignment;
}

function assignment_students(int $assignmentId): array
{
    $stmt = db()->prepare(
        "SELECT u.id, u.full_name, u.email,
                s.id AS submission_id, s.status AS submission_status, s.grade, s.feedback,
                s.answer_text, s.submitted_at, s.reviewed_at, s.answer_text
         FROM assignments a
         JOIN group_students gs ON gs.group_id = a.group_id
         JOIN users u ON u.id = gs.student_id
         LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = u.id
         WHERE a.id = ?
         ORDER BY u.full_name"
    );
    $stmt->execute([$assignmentId]);

    return $stmt->fetchAll();
}

function teacher_ungraded(int $teacherId): array
{
    $stmt = db()->prepare(
        "SELECT s.*, a.title AS assignment_title, a.group_id, g.title AS group_title, u.full_name AS student_name
         FROM submissions s
         JOIN assignments a ON a.id = s.assignment_id
         JOIN groups g ON g.id = a.group_id
         JOIN users u ON u.id = s.student_id
         WHERE a.teacher_id = ? AND s.status = 'submitted'
         ORDER BY s.submitted_at ASC"
    );
    $stmt->execute([$teacherId]);

    return $stmt->fetchAll();
}

function teacher_lessons(int $teacherId): array
{
    $stmt = db()->prepare(
        'SELECT l.*, g.title AS group_title, g.subject, g.color
         FROM lessons l
         JOIN groups g ON g.id = l.group_id
         WHERE g.teacher_id = ?
         ORDER BY l.starts_at ASC'
    );
    $stmt->execute([$teacherId]);

    return $stmt->fetchAll();
}

function lesson_by_id(int $lessonId): ?array
{
    $stmt = db()->prepare(
        'SELECT l.*, g.title AS group_title, g.teacher_id AS group_teacher_id, g.subject, g.color
         FROM lessons l
         JOIN groups g ON g.id = l.group_id
         WHERE l.id = ? LIMIT 1'
    );
    $stmt->execute([$lessonId]);
    $lesson = $stmt->fetch();

    return $lesson ?: null;
}

function teacher_lesson(int $lessonId, int $teacherId): ?array
{
    $lesson = lesson_by_id($lessonId);
    if (!$lesson || (int) $lesson['group_teacher_id'] !== $teacherId) {
        return null;
    }

    return $lesson;
}

function teacher_sent_messages(int $teacherId): array
{
    $stmt = db()->prepare(
        'SELECT m.*, g.title AS group_title, u.full_name AS recipient_name
         FROM messages m
         LEFT JOIN groups g ON g.id = m.group_id
         LEFT JOIN users u ON u.id = m.recipient_id
         WHERE m.sender_id = ?
         ORDER BY m.created_at DESC, m.id DESC'
    );
    $stmt->execute([$teacherId]);

    return $stmt->fetchAll();
}

function teacher_stats(int $teacherId): array
{
    $groups = teacher_groups($teacherId);
    $students = teacher_students($teacherId);
    $ungraded = teacher_ungraded($teacherId);
    $lessons = teacher_lessons($teacherId);
    $now = date('Y-m-d H:i:s');
    $upcoming = array_filter($lessons, static fn(array $l): bool => $l['starts_at'] >= $now);

    return [
        'groups_count' => count($groups),
        'students_count' => count($students),
        'ungraded_count' => count($ungraded),
        'upcoming_lessons_count' => count($upcoming),
    ];
}

/* ---- Администратор ------------------------------------------------------- */

function admin_users(): array
{
    $stmt = db()->query(
        "SELECT u.*,
            (SELECT GROUP_CONCAT(g.title, ', ') FROM group_students gs JOIN groups g ON g.id = gs.group_id WHERE gs.student_id = u.id) AS student_groups,
            (SELECT GROUP_CONCAT(s.full_name, ', ') FROM parent_students ps JOIN users s ON s.id = ps.student_id WHERE ps.parent_id = u.id) AS parent_children
         FROM users u
         ORDER BY CASE u.role WHEN 'admin' THEN 0 WHEN 'teacher' THEN 1 WHEN 'student' THEN 2 ELSE 3 END, u.full_name"
    );

    return $stmt->fetchAll();
}

function admin_groups(): array
{
    $stmt = db()->query(
        'SELECT g.*, u.full_name AS teacher_name,
            (SELECT COUNT(*) FROM group_students gs WHERE gs.group_id = g.id) AS students_count,
            (SELECT COUNT(*) FROM assignments a WHERE a.group_id = g.id) AS assignments_count,
            (SELECT COUNT(*) FROM lessons l WHERE l.group_id = g.id) AS lessons_count
         FROM groups g
         JOIN users u ON u.id = g.teacher_id
         ORDER BY g.id'
    );

    return $stmt->fetchAll();
}

function admin_stats(): array
{
    $pdo = db();
    $roles = $pdo->query('SELECT role, COUNT(*) AS c FROM users GROUP BY role')->fetchAll();
    $byRole = ['admin' => 0, 'teacher' => 0, 'student' => 0, 'parent' => 0];
    foreach ($roles as $row) {
        $byRole[$row['role']] = (int) $row['c'];
    }

    $now = date('Y-m-d H:i:s');
    $upcomingStmt = $pdo->prepare('SELECT COUNT(*) FROM lessons WHERE starts_at >= ?');
    $upcomingStmt->execute([$now]);

    return [
        'users_total' => array_sum($byRole),
        'by_role' => $byRole,
        'groups_count' => (int) $pdo->query('SELECT COUNT(*) FROM groups')->fetchColumn(),
        'upcoming_lessons_count' => (int) $upcomingStmt->fetchColumn(),
        'assignments_count' => (int) $pdo->query('SELECT COUNT(*) FROM assignments')->fetchColumn(),
        'payments_pending_total' => (int) $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'pending'")->fetchColumn(),
        'leads_new_count' => (int) $pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn(),
    ];
}

function admin_leads(): array
{
    $stmt = db()->query(
        "SELECT * FROM leads ORDER BY CASE WHEN status = 'new' THEN 0 ELSE 1 END, created_at DESC, id DESC"
    );

    return $stmt->fetchAll();
}

function lead_by_id(int $leadId): ?array
{
    $stmt = db()->prepare('SELECT * FROM leads WHERE id = ? LIMIT 1');
    $stmt->execute([$leadId]);
    $lead = $stmt->fetch();

    return $lead ?: null;
}

function admin_teachers(): array
{
    $stmt = db()->query("SELECT id, full_name FROM users WHERE role = 'teacher' ORDER BY full_name");

    return $stmt->fetchAll();
}

function admin_students(): array
{
    $stmt = db()->query("SELECT id, full_name, email FROM users WHERE role = 'student' ORDER BY full_name");

    return $stmt->fetchAll();
}

function admin_parents(): array
{
    $stmt = db()->query(
        "SELECT u.id, u.full_name, u.email,
            (SELECT GROUP_CONCAT(s.full_name, ', ')
             FROM parent_students ps
             JOIN users s ON s.id = ps.student_id
             WHERE ps.parent_id = u.id) AS children_names,
            (SELECT GROUP_CONCAT(ps.student_id)
             FROM parent_students ps
             WHERE ps.parent_id = u.id) AS children_ids
         FROM users u
         WHERE u.role = 'parent'
         ORDER BY u.full_name"
    );

    return $stmt->fetchAll();
}

function admin_students_with_groups(): array
{
    $stmt = db()->query(
        "SELECT u.id, u.full_name, u.email,
            (SELECT GROUP_CONCAT(gs.group_id) FROM group_students gs WHERE gs.student_id = u.id) AS group_ids,
            (SELECT GROUP_CONCAT(g.title, ', ') FROM group_students gs JOIN groups g ON g.id = gs.group_id WHERE gs.student_id = u.id) AS group_titles,
            (SELECT GROUP_CONCAT(ps.parent_id) FROM parent_students ps WHERE ps.student_id = u.id) AS parent_ids
         FROM users u
         WHERE u.role = 'student'
         ORDER BY u.full_name"
    );

    return $stmt->fetchAll();
}

function admin_payments(): array
{
    $stmt = db()->query(
        'SELECT p.*, s.full_name AS student_name, par.full_name AS parent_name
         FROM payments p
         JOIN users s ON s.id = p.student_id
         JOIN users par ON par.id = p.parent_id
         ORDER BY CASE WHEN p.status = \'pending\' THEN 0 ELSE 1 END, p.created_at DESC, p.id DESC'
    );

    return $stmt->fetchAll();
}

function lessons_for_student(int $studentId): array
{
    $stmt = db()->prepare(
        'SELECT l.*, g.title AS group_title, g.subject, g.color, u.full_name AS teacher_name
         FROM lessons l
         JOIN groups g ON g.id = l.group_id
         JOIN group_students gs ON gs.group_id = g.id AND gs.student_id = ?
         JOIN users u ON u.id = g.teacher_id
         ORDER BY l.starts_at ASC'
    );
    $stmt->execute([$studentId]);

    return $stmt->fetchAll();
}

/* ---- Пользователи и уведомления ------------------------------------------ */

function user_by_id(int $userId): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function parent_ids_for_student(int $studentId): array
{
    $stmt = db()->prepare('SELECT parent_id FROM parent_students WHERE student_id = ?');
    $stmt->execute([$studentId]);

    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

function admin_ids(): array
{
    $stmt = db()->query("SELECT id FROM users WHERE role = 'admin'");

    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

function notify_user(int $userId, string $type, string $navKey, string $title, string $body, string $link): void
{
    $stmt = db()->prepare('INSERT INTO notifications (user_id, type, nav_key, title, body, link, is_read, created_at) VALUES (?, ?, ?, ?, ?, ?, 0, ?)');
    $stmt->execute([$userId, $type, $navKey, $title, $body, $link, date('Y-m-d H:i:s')]);
}

function notify_users(array $userIds, string $type, string $navKey, string $title, string $body, string $link): void
{
    foreach (array_unique(array_map('intval', $userIds)) as $userId) {
        if ($userId > 0) {
            notify_user($userId, $type, $navKey, $title, $body, $link);
        }
    }
}

function unread_notifications(int $userId, int $limit = 50): array
{
    $stmt = db()->prepare('SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY id DESC LIMIT ' . max(1, $limit));
    $stmt->execute([$userId]);

    return $stmt->fetchAll();
}

function unread_counts_by_nav(int $userId): array
{
    $stmt = db()->prepare('SELECT nav_key, COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0 GROUP BY nav_key');
    $stmt->execute([$userId]);
    $counts = [];
    foreach ($stmt->fetchAll() as $row) {
        $counts[(string) $row['nav_key']] = (int) $row['total'];
    }

    return $counts;
}

function unread_total(int $userId): int
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
    $stmt->execute([$userId]);

    return (int) $stmt->fetchColumn();
}

function all_user_notifications(int $userId): array
{
    $stmt = db()->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY is_read ASC, id DESC');
    $stmt->execute([$userId]);

    return $stmt->fetchAll();
}

function notification_for_user(int $notificationId, int $userId): ?array
{
    $stmt = db()->prepare('SELECT * FROM notifications WHERE id = ? AND user_id = ? LIMIT 1');
    $stmt->execute([$notificationId, $userId]);
    $notification = $stmt->fetch();

    return $notification ?: null;
}

function mark_notification_read(int $notificationId, int $userId): void
{
    $stmt = db()->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
    $stmt->execute([$notificationId, $userId]);
}

function mark_all_notifications_read(int $userId): void
{
    $stmt = db()->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0');
    $stmt->execute([$userId]);
}
