<?php
declare(strict_types=1);

/* ---- Базовые хелперы ----------------------------------------------------- */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }
}

if (!function_exists('flash_set')) {
    function flash_set(string $key, mixed $value): void
    {
        $_SESSION['flash'][$key] = $value;
    }
}

if (!function_exists('flash_get')) {
    function flash_get(string $key, mixed $default = null): mixed
    {
        if (!array_key_exists($key, $_SESSION['flash'] ?? [])) {
            return $default;
        }

        $value = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);

        return $value;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(24));
        }

        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(): bool
    {
        $token = $_POST['_csrf'] ?? '';
        return is_string($token) && $token !== '' && hash_equals(csrf_token(), $token);
    }
}

if (!function_exists('require_csrf')) {
    function require_csrf(): void
    {
        if (!csrf_verify()) {
            http_response_code(419);
            exit('Сессия устарела. Вернитесь на предыдущую страницу и попробуйте ещё раз.');
        }
    }
}

/* ---- Роли и пользователи ------------------------------------------------- */

if (!function_exists('role_label')) {
    function role_label(string $role): string
    {
        return match ($role) {
            'admin' => 'Администратор',
            'teacher' => 'Преподаватель',
            'student' => 'Ученик',
            'parent' => 'Родитель',
            default => 'Пользователь',
        };
    }
}

if (!function_exists('role_home')) {
    function role_home(string $role): string
    {
        return match ($role) {
            'admin' => '/admin',
            'teacher' => '/teacher',
            'student' => '/student',
            'parent' => '/parent',
            default => '/login',
        };
    }
}

if (!function_exists('initials')) {
    function initials(string $name): string
    {
        $parts = preg_split('/\s+/u', trim($name)) ?: [];
        $result = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $result .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $result !== '' ? $result : '?';
    }
}

if (!function_exists('avatar_class')) {
    function avatar_class(int $id): string
    {
        $classes = ['avatar--blue', 'avatar--coral', 'avatar--mint', 'avatar--yellow'];
        return $classes[$id % count($classes)];
    }
}

if (!function_exists('subject_class')) {
    function subject_class(string $color): string
    {
        $allowed = ['blue', 'yellow', 'coral', 'mint'];
        return 'subject--' . (in_array($color, $allowed, true) ? $color : 'blue');
    }
}

if (!function_exists('generate_temp_password')) {
    function generate_temp_password(): string
    {
        return 'Pik-' . strtoupper(bin2hex(random_bytes(2))) . '-' . random_int(100, 999);
    }
}

/* ---- Даты, числа, статусы ------------------------------------------------ */

if (!function_exists('format_date')) {
    function format_date(?string $datetime, string $format = 'd.m.Y'): string
    {
        if (!$datetime) {
            return '—';
        }
        $ts = strtotime($datetime);
        return $ts ? date($format, $ts) : '—';
    }
}

if (!function_exists('months_ru')) {
    function months_ru(): array
    {
        return [
            1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
            5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
            9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
        ];
    }
}

if (!function_exists('months_nominative_ru')) {
    function months_nominative_ru(): array
    {
        return [
            1 => 'Январь', 2 => 'Февраль', 3 => 'Март', 4 => 'Апрель',
            5 => 'Май', 6 => 'Июнь', 7 => 'Июль', 8 => 'Август',
            9 => 'Сентябрь', 10 => 'Октябрь', 11 => 'Ноябрь', 12 => 'Декабрь',
        ];
    }
}

if (!function_exists('format_date_ru')) {
    function format_date_ru(?string $datetime, bool $withTime = false): string
    {
        if (!$datetime) {
            return '—';
        }
        $ts = strtotime($datetime);
        if (!$ts) {
            return '—';
        }
        $months = months_ru();
        $result = date('j', $ts) . ' ' . $months[(int) date('n', $ts)];
        if ($withTime) {
            $result .= ', ' . date('H:i', $ts);
        }
        return $result;
    }
}

if (!function_exists('day_name_ru')) {
    function day_name_ru(?string $datetime): string
    {
        if (!$datetime) {
            return '';
        }
        $days = [1 => 'Пн', 2 => 'Вт', 3 => 'Ср', 4 => 'Чт', 5 => 'Пт', 6 => 'Сб', 7 => 'Вс'];
        return $days[(int) date('N', strtotime($datetime))] ?? '';
    }
}

if (!function_exists('format_time')) {
    function format_time(?string $datetime): string
    {
        return $datetime ? date('H:i', strtotime($datetime)) : '—';
    }
}

if (!function_exists('format_money')) {
    function format_money(int|float|string $amount): string
    {
        return number_format((float) $amount, 0, ',', ' ') . ' ₽';
    }
}

if (!function_exists('plural')) {
    function plural(int $number, array $forms): string
    {
        $n = abs($number) % 100;
        $n1 = $n % 10;
        if ($n > 10 && $n < 20) {
            return $forms[2];
        }
        if ($n1 > 1 && $n1 < 5) {
            return $forms[1];
        }
        if ($n1 === 1) {
            return $forms[0];
        }
        return $forms[2];
    }
}

if (!function_exists('homework_status')) {
    function homework_status(array $assignment, ?array $submission): string
    {
        if ($submission) {
            if ($submission['status'] === 'reviewed') {
                return 'reviewed';
            }
            return 'submitted';
        }

        if (!empty($assignment['due_at']) && strtotime($assignment['due_at']) < time()) {
            return 'overdue';
        }

        return 'assigned';
    }
}

if (!function_exists('status_meta')) {
    function status_meta(string $status): array
    {
        return match ($status) {
            'reviewed' => ['label' => 'Проверено', 'class' => 'badge--green'],
            'submitted' => ['label' => 'На проверке', 'class' => 'badge--blue'],
            'overdue' => ['label' => 'Просрочено', 'class' => 'badge--red'],
            'paid' => ['label' => 'Оплачено', 'class' => 'badge--green'],
            'pending' => ['label' => 'Ожидает оплаты', 'class' => 'badge--yellow'],
            default => ['label' => 'Назначено', 'class' => 'badge--gray'],
        };
    }
}

if (!function_exists('week_start')) {
    /**
     * Понедельник недели для даты YYYY-MM-DD (или текущей даты).
     */
    function week_start(?string $date = null): DateTimeImmutable
    {
        $base = new DateTimeImmutable('today');

        if ($date !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            if ($parsed !== false && $parsed->format('Y-m-d') === $date) {
                $base = $parsed;
            }
        }

        $dayOfWeek = (int) $base->format('N');

        return $base->modify('-' . ($dayOfWeek - 1) . ' days')->setTime(0, 0, 0);
    }
}

if (!function_exists('month_start')) {
    /**
     * Первое число месяца по строке YYYY-MM; при отсутствии/ошибке — текущий месяц.
     */
    function month_start(?string $value = null): DateTimeImmutable
    {
        if ($value !== null && preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $value, $m)) {
            $year = (int) $m[1];
            if ($year >= 2000 && $year <= 2100) {
                $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $m[1] . '-' . $m[2] . '-01');
                if ($parsed !== false) {
                    return $parsed->setTime(0, 0, 0);
                }
            }
        }

        return new DateTimeImmutable(date('Y-m-01'));
    }
}

if (!function_exists('week_end')) {
    function week_end(DateTimeImmutable $monday): DateTimeImmutable
    {
        return $monday->modify('+6 days')->setTime(23, 59, 59);
    }
}

if (!function_exists('week_label')) {
    function week_label(DateTimeImmutable $monday): string
    {
        $end = $monday->modify('+6 days');
        $months = months_ru();
        $startMonth = $months[(int) $monday->format('n')];
        $endMonth = $months[(int) $end->format('n')];

        if ($monday->format('Y-m') === $end->format('Y-m')) {
            return $monday->format('j') . '–' . $end->format('j') . ' ' . $startMonth . ' ' . $monday->format('Y');
        }

        if ($monday->format('Y') === $end->format('Y')) {
            return $monday->format('j') . ' ' . $startMonth . ' – ' . $end->format('j') . ' ' . $endMonth . ' ' . $monday->format('Y');
        }

        return $monday->format('j') . ' ' . $startMonth . ' ' . $monday->format('Y') . ' – ' . $end->format('j') . ' ' . $endMonth . ' ' . $end->format('Y');
    }
}

if (!function_exists('short_month_ru')) {
    function short_month_ru(?string $datetime): string
    {
        if (!$datetime) {
            return '';
        }
        $months = [1 => 'янв', 2 => 'фев', 3 => 'мар', 4 => 'апр', 5 => 'мая', 6 => 'июн', 7 => 'июл', 8 => 'авг', 9 => 'сен', 10 => 'окт', 11 => 'ноя', 12 => 'дек'];
        return $months[(int) date('n', strtotime($datetime))] ?? '';
    }
}

if (!function_exists('notification_body_html')) {
    /**
     * Экранирует текст уведомления и визуально выделяет в нём главное:
     * суммы, оценки, телефон, срок сдачи. Возвращает безопасный HTML.
     */
    function notification_body_html(string $body): string
    {
        $safe = e($body);

        $safe = preg_replace(
            '/(\d[\d\s\x{00A0}\x{202F}]*\s?₽)/u',
            '<strong class="notif-key notif-key--money">$1</strong>',
            $safe
        ) ?? $safe;

        $safe = preg_replace(
            '/(оценк[аи]\s*:?\s*\d)/iu',
            '<strong class="notif-key notif-key--grade">$1</strong>',
            $safe
        ) ?? $safe;

        $safe = preg_replace(
            '/(\+7[\s(]*\d{3}[\s)-]*\d{3}[\s-]*\d{2}[\s-]*\d{2})/u',
            '<strong class="notif-key notif-key--phone">$1</strong>',
            $safe
        ) ?? $safe;

        $safe = preg_replace(
            '/(сдать до [^<.]+)/iu',
            '<strong class="notif-key notif-key--date">$1</strong>',
            $safe
        ) ?? $safe;

        return $safe;
    }
}

if (!function_exists('notification_view')) {
    /**
     * Оформление уведомления по типу: иконка, цветовая тема, подпись и HTML текста.
     *
     * @return array{tone: string, icon: string, label: string, body_html: string}
     */
    function notification_view(array $notification): array
    {
        $type = (string) ($notification['type'] ?? 'default');
        $title = (string) ($notification['title'] ?? '');
        $link = (string) ($notification['link'] ?? '');
        $body = (string) ($notification['body'] ?? '');

        $map = [
            'grade' => ['tone' => 'grade', 'icon' => 'chart', 'label' => 'Оценка'],
            'message' => ['tone' => 'message', 'icon' => 'message', 'label' => 'Сообщение'],
            'homework' => ['tone' => 'homework', 'icon' => 'homework', 'label' => 'Домашнее задание'],
            'submission' => ['tone' => 'submission', 'icon' => 'edit', 'label' => 'Работа на проверке'],
            'lead' => ['tone' => 'lead', 'icon' => 'phone', 'label' => 'Заявка'],
            'payment' => ['tone' => 'money', 'icon' => 'cash', 'label' => 'Счёт к оплате'],
        ];

        $view = $map[$type] ?? ['tone' => 'default', 'icon' => 'bell', 'label' => 'Уведомление'];

        // Оплаченный счёт приходит с тем же типом payment — уточняем подпись по ссылке/заголовку.
        if ($type === 'payment' && (str_contains(mb_strtolower($title), 'поступила оплата') || str_starts_with($link, '/admin/payments'))) {
            $view['label'] = 'Оплата получена';
        }

        $view['body_html'] = notification_body_html($body);

        return $view;
    }
}

if (!function_exists('fake_qr_svg')) {
    /**
     * Рисует «QR-подобный» SVG-паттерн для демо-оплаты. Это не настоящий QR-код.
     */
    function fake_qr_svg(string $seed, int $size = 29): string
    {
        $hash = hash('sha256', $seed);
        $hex = str_split($hash);
        $matrix = [];

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $matrix[$y][$x] = false;
            }
        }

        $finder = static function (array &$matrix, int $ox, int $oy, int $size): void {
            for ($y = 0; $y < 7; $y++) {
                for ($x = 0; $x < 7; $x++) {
                    $ring = $x === 0 || $y === 0 || $x === 6 || $y === 6;
                    $core = $x >= 2 && $x <= 4 && $y >= 2 && $y <= 4;
                    $matrix[$oy + $y][$ox + $x] = $ring || $core;
                }
            }
        };

        $finder($matrix, 0, 0, $size);
        $finder($matrix, $size - 7, 0, $size);
        $finder($matrix, 0, $size - 7, $size);

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $inFinder = ($x < 8 && $y < 8) || ($x >= $size - 8 && $y < 8) || ($x < 8 && $y >= $size - 8);
                if ($inFinder) {
                    continue;
                }
                $index = ($x * 7 + $y * 13 + $x * $y) % 64;
                $cell = hexdec($hex[$index] ?? '0');
                $matrix[$y][$x] = $cell % 5 < 2;
            }
        }

        $rects = '';
        foreach ($matrix as $y => $row) {
            foreach ($row as $x => $cell) {
                if ($cell) {
                    $rects .= '<rect x="' . $x . '" y="' . $y . '" width="1" height="1"/>';
                }
            }
        }

        return '<svg class="qr-svg" viewBox="-2 -2 ' . ($size + 4) . ' ' . ($size + 4) . '" role="img" aria-label="Демонстрационный QR-код"><rect x="-2" y="-2" width="' . ($size + 4) . '" height="' . ($size + 4) . '" rx="3" fill="#fff"/><g fill="#111B3D">' . $rects . '</g></svg>';
    }
}

/* ---- Навигация ----------------------------------------------------------- */

if (!function_exists('nav_for_role')) {
    function nav_for_role(string $role): array
    {
        return match ($role) {
            'student' => [
                ['key' => 'dashboard', 'label' => 'Обзор', 'href' => '/student', 'icon' => 'dashboard'],
                ['key' => 'progress', 'label' => 'Успеваемость', 'href' => '/student/progress', 'icon' => 'chart'],
                ['key' => 'schedule', 'label' => 'Расписание', 'href' => '/student/schedule', 'icon' => 'calendar'],
                ['key' => 'homework', 'label' => 'Домашние задания', 'href' => '/student/homework', 'icon' => 'homework'],
                ['key' => 'messages', 'label' => 'Сообщения', 'href' => '/messages', 'icon' => 'message'],
            ],
            'parent' => [
                ['key' => 'dashboard', 'label' => 'Обзор', 'href' => '/parent', 'icon' => 'dashboard'],
                ['key' => 'payments', 'label' => 'Оплаты', 'href' => '/parent/payments', 'icon' => 'wallet'],
                ['key' => 'schedule', 'label' => 'Расписание', 'href' => '/parent/schedule', 'icon' => 'calendar'],
                ['key' => 'messages', 'label' => 'Сообщения', 'href' => '/messages', 'icon' => 'message'],
            ],
            'teacher' => [
                ['key' => 'dashboard', 'label' => 'Обзор', 'href' => '/teacher', 'icon' => 'dashboard'],
                ['key' => 'groups', 'label' => 'Мои группы', 'href' => '/teacher/groups', 'icon' => 'users'],
                ['key' => 'homework', 'label' => 'Домашние задания', 'href' => '/teacher/homework', 'icon' => 'homework'],
                ['key' => 'schedule', 'label' => 'Расписание', 'href' => '/teacher/schedule', 'icon' => 'calendar'],
                ['key' => 'messages', 'label' => 'Сообщения', 'href' => '/teacher/messages', 'icon' => 'message'],
            ],
            'admin' => [
                ['key' => 'dashboard', 'label' => 'Обзор', 'href' => '/admin', 'icon' => 'dashboard'],
                ['key' => 'leads', 'label' => 'Заявки', 'href' => '/admin/leads', 'icon' => 'message'],
                ['key' => 'users', 'label' => 'Пользователи', 'href' => '/admin/users', 'icon' => 'users'],
                ['key' => 'groups', 'label' => 'Группы', 'href' => '/admin/groups', 'icon' => 'book'],
                ['key' => 'payments', 'label' => 'Оплаты', 'href' => '/admin/payments', 'icon' => 'wallet'],
            ],
            default => [],
        };
    }
}

/* ---- SVG-иконки ---------------------------------------------------------- */

if (!function_exists('icon')) {
    function icon(string $name, string $class = 'icon'): string
    {
        $paths = [
            'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>',
            'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/>',
            'homework' => '<path d="M9 4h6a2 2 0 0 1 2 2v14H7V6a2 2 0 0 1 2-2Z"/><path d="M10 9h4M10 13h4M10 17h2"/>',
            'message' => '<path d="M4 5h16v11H9l-5 4V5Z"/><path d="M8 9h8M8 12.5h5"/>',
            'users' => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c.4-3.4 2.6-5.2 6-5.2s5.6 1.8 6 5.2"/><path d="M16 5.6a3.2 3.2 0 0 1 0 6.2M17.5 15.2c2 .7 3.2 2.3 3.5 4.8"/>',
            'wallet' => '<rect x="3" y="6" width="18" height="14" rx="3"/><path d="M3 10h18M16 15h2"/>',
            'book' => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5V5.5Z"/><path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20v3H6.5A2.5 2.5 0 0 1 4 20.5Z"/>',
            'chart' => '<path d="M4 20V4M4 20h16"/><path d="M8 16v-5M12 16V7M16 16v-8"/>',
            'shield' => '<path d="M12 3l8 3v6c0 4.6-3.2 7.8-8 9-4.8-1.2-8-4.4-8-9V6l8-3Z"/><path d="M9 12l2.2 2.2L15.5 10"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'arrow-up' => '<path d="M12 19V5M6 11l6-6 6 6"/>',
            'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 2"/>',
            'check' => '<path d="M5 12.5l4.4 4.4L19 6.8"/>',
            'lock' => '<rect x="5" y="10" width="14" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>',
            'logout' => '<path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9"/>',
            'group' => '<circle cx="12" cy="8" r="3.4"/><path d="M5.5 20c.5-3.3 2.8-5 6.5-5s6 1.7 6.5 5"/>',
            'spark' => '<path d="M12 3l1.7 5.3L19 10l-5.3 1.7L12 17l-1.7-5.3L5 10l5.3-1.7L12 3ZM19 16l.8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z"/>',
            'edit' => '<path d="M4 20h4l11-11-4-4L4 16v4Z"/><path d="M13.5 6.5l4 4"/>',
            'trash' => '<path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 11v5M14 11v5"/>',
            'qr' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM19 14h2v2M14 19h2v2M19 18h2v3"/>',
            'card' => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18M7 15h4"/>',
            'cash' => '<path d="M5.5 8.5V6.8A1.8 1.8 0 0 1 7.3 5h11.4a1.8 1.8 0 0 1 1.8 1.8v7.4a1.8 1.8 0 0 1-1.8 1.8h-.7"/><rect x="3" y="8.5" width="15.5" height="9.5" rx="2"/><circle cx="10.75" cy="13.25" r="2.1"/><path d="M6.4 11.4v3.7M15.1 11.4v3.7"/>',
            'phone' => '<path d="M6.5 3.5h3l1.5 3.8-2 1.4a12 12 0 0 0 6.3 6.3l1.4-2 3.8 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2Z"/>',
            'bell' => '<path d="M6 17h12l-1.5-2.2V10a4.5 4.5 0 0 0-9 0v4.8L6 17Z"/><path d="M10 20h4"/>',
            'chevron-left' => '<path d="M15 5l-7 7 7 7"/>',
            'chevron-right' => '<path d="M9 5l7 7-7 7"/>',
            'chevron-up' => '<path d="M5 15l7-7 7 7"/>',
            'chevron-down' => '<path d="M5 9l7 7 7-7"/>',
        ];

        $body = $paths[$name] ?? $paths['spark'];

        return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
    }
}

/* ---- Рендер шаблонов ----------------------------------------------------- */

if (!function_exists('render_public')) {
    function render_public(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require TEMPLATES_DIR . '/public/' . $template . '.php';
        $content = ob_get_clean();
        require TEMPLATES_DIR . '/public_layout.php';
    }
}

if (!function_exists('render_app')) {
    function render_app(string $template, array $data = [], string $activeNav = ''): void
    {
        $user = $data['user'] ?? current_user();
        if (!$user) {
            redirect('/login');
        }

        $data['user'] = $user;
        $data['activeNav'] = $activeNav;
        $pageTitle = $data['pageTitle'] ?? ('Личный кабинет · Пик');
        $bodyClass = 'app-body';
        extract($data, EXTR_SKIP);

        ob_start();
        require TEMPLATES_DIR . '/app/' . $template . '.php';
        $viewContent = ob_get_clean();
        require TEMPLATES_DIR . '/app_layout.php';
    }
}
