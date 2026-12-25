<?php
/** @var array $user */
/** @var string $viewContent */
/** @var string $pageTitle */
/** @var string $activeNav */
$role = (string) $user['role'];
$nav = nav_for_role($role);
$activeNav = $activeNav ?? '';
$successMessage = flash_get('success');
$errorMessage = flash_get('error');
$unreadCounts = unread_counts_by_nav((int) $user['id']);
$unreadTotal = array_sum($unreadCounts);
$unreadList = unread_notifications((int) $user['id'], 6);
$dropdownNotifications = $unreadList
    ? array_slice($unreadList, 0, 5)
    : array_slice(all_user_notifications((int) $user['id']), 0, 4);
$dropdownHasUnread = !empty($unreadList);
$currentUri = (string) ($_SERVER['REQUEST_URI'] ?? role_home($role));
?>
<!DOCTYPE html>
<html lang="ru" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#F6F4ED">
  <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700&family=Unbounded:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/app.css">
  <script>document.documentElement.classList.remove('no-js');document.documentElement.classList.add('js');</script>
</head>
<body class="app-body">
  <a class="skip-link" href="#app-main">Перейти к содержимому</a>
  <div class="app-shell">
    <aside class="sidebar">
      <div class="sidebar__top">
        <?php $brandHref = role_home($role); require TEMPLATES_DIR . '/partials/brand.php'; ?>
        <span class="role-chip role-chip--<?= e($role) ?>"><?= e(role_label($role)) ?></span>
      </div>

      <nav class="side-nav" aria-label="Навигация личного кабинета">
        <?php foreach ($nav as $item): ?>
          <?php $badgeCount = (int) ($unreadCounts[$item['key']] ?? 0); ?>
          <a class="side-nav__link<?= $activeNav === $item['key'] ? ' is-active' : '' ?><?= $badgeCount > 0 ? ' has-unread' : '' ?>" href="<?= e($item['href']) ?>"<?= $activeNav === $item['key'] ? ' aria-current="page"' : '' ?>>
            <?= icon($item['icon']) ?>
            <span><?= e($item['label']) ?></span>
            <?php if ($badgeCount > 0): ?>
              <span class="nav-badge" aria-label="Непрочитанных: <?= $badgeCount ?>"><?= $badgeCount > 9 ? '9+' : $badgeCount ?></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <div class="sidebar__foot">
        <div class="side-user">
          <span class="avatar <?= e(avatar_class((int) $user['id'])) ?>"><?= e(initials($user['full_name'])) ?></span>
          <div class="side-user__info">
            <strong><?= e($user['full_name']) ?></strong>
            <span><?= e($user['email']) ?></span>
          </div>
        </div>
        <div class="side-actions">
          <a class="side-action" href="/change-password"><?= icon('lock') ?> Сменить пароль</a>
          <form method="post" action="/logout">
            <?= csrf_field() ?>
            <button class="side-action side-action--logout" type="submit"><?= icon('logout') ?> Выйти</button>
          </form>
        </div>
      </div>
    </aside>

    <div class="app-main-wrap">
      <header class="topbar">
        <div class="topbar__left">
          <span class="topbar__eyebrow">Личный кабинет «Пик»</span>
          <span class="topbar__date"><?= e(format_date_ru(date('Y-m-d H:i:s'))) ?></span>
        </div>
        <div class="topbar__right">
          <a class="topbar__bell<?= $unreadTotal > 0 ? ' has-unread' : '' ?>" href="/notifications" data-notif-bell aria-label="Уведомления<?= $unreadTotal > 0 ? ': непрочитанных ' . $unreadTotal : '' ?>" aria-haspopup="true" aria-expanded="false" aria-controls="notif-dropdown">
            <?= icon('bell') ?>
            <?php if ($unreadTotal > 0): ?><span class="topbar__bell-badge"><?= $unreadTotal > 9 ? '9+' : $unreadTotal ?></span><?php endif; ?>
          </a>
          <a class="topbar__home" href="/">На сайт школы <?= icon('arrow') ?></a>
        </div>

        <div class="notif-dropdown" id="notif-dropdown" data-notif-dropdown role="region" aria-labelledby="notif-dropdown-title" hidden>
          <div class="notif-dropdown__head">
            <span class="notif-dropdown__icon"><?= icon('bell') ?></span>
            <div class="notif-dropdown__heading">
              <p class="page-eyebrow">Центр уведомлений</p>
              <h2 class="notif-dropdown__title" id="notif-dropdown-title">Уведомления<?php if ($unreadTotal > 0): ?><span class="notif-dropdown__count"><?= $unreadTotal > 99 ? '99+' : $unreadTotal ?></span><?php endif; ?></h2>
              <p class="notif-dropdown__sub"><?= $dropdownHasUnread ? 'Главное — сразу: сумма счёта, оценка, задание или сообщение.' : ($dropdownNotifications ? 'Новых уведомлений нет — вот последние записи.' : 'Здесь появятся оценки, счета, задания и сообщения.') ?></p>
            </div>
            <button class="notif-dropdown__close" type="button" data-notif-dropdown-close aria-label="Закрыть уведомления">×</button>
          </div>

          <?php if ($dropdownNotifications): ?>
            <div class="notif-dropdown__list">
              <?php foreach ($dropdownNotifications as $notification): ?>
                <?php $isUnread = (int) $notification['is_read'] === 0; ?>
                <form method="post" action="/notifications/<?= (int) $notification['id'] ?>/read" class="notif-item notif-item--dropdown">
                  <?= csrf_field() ?>
                  <input type="hidden" name="redirect_to" value="<?= e($currentUri) ?>">
                  <?php require TEMPLATES_DIR . '/app/partials/notification_card.php'; ?>
                </form>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="notif-dropdown__empty">
              <span class="notif-dropdown__empty-icon"><?= icon('bell') ?></span>
              <strong>Пока тихо</strong>
              <p>Когда появятся оценки, сообщения или счета, они сразу окажутся здесь.</p>
            </div>
          <?php endif; ?>

          <div class="notif-dropdown__foot">
            <a class="btn btn--ghost btn--sm" href="/notifications">Все уведомления<?= $unreadTotal > count($dropdownNotifications) ? ' (+' . ($unreadTotal - count($dropdownNotifications)) . ')' : '' ?></a>
            <?php if ($unreadTotal > 0): ?>
              <form method="post" action="/notifications/read-all">
                <?= csrf_field() ?>
                <input type="hidden" name="redirect_to" value="<?= e($currentUri) ?>">
                <button class="btn btn--primary btn--sm" type="submit">Отметить прочитанными</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </header>

      <main class="app-main" id="app-main">
        <?php if ($successMessage): ?>
          <div class="alert alert--success" role="status"><?= icon('check') ?><span><?= e((string) $successMessage) ?></span></div>
        <?php endif; ?>
        <?php if ($errorMessage): ?>
          <div class="alert alert--error" role="alert"><?= icon('spark') ?><span><?= e((string) $errorMessage) ?></span></div>
        <?php endif; ?>

        <?= $viewContent ?>
      </main>

      <footer class="app-footer">
        <span>© 2026 «Пик» · демо-версия</span>
        <span>Данные, оценки и оплаты вымышлены. Это учебный проект для портфолио.</span>
      </footer>
    </div>
  </div>

  <?php if ($unreadList): ?>
    <div class="notif-modal" id="notif-modal" data-notif-modal data-notif-user="<?= (int) $user['id'] ?>" data-notif-latest="<?= (int) $unreadList[0]['id'] ?>" hidden>
      <div class="notif-modal__backdrop" data-notif-close></div>
      <div class="notif-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="notif-modal-title" tabindex="-1">
        <button class="notif-modal__close" type="button" data-notif-close aria-label="Закрыть уведомления">×</button>
        <div class="notif-modal__head">
          <span class="notif-modal__icon"><?= icon('bell') ?></span>
          <div>
            <p class="page-eyebrow">Пока вас не было</p>
            <h2 class="notif-modal__title" id="notif-modal-title">Новые уведомления</h2>
            <p class="notif-modal__sub">Главное — сразу: сумма счёта, оценка, задание или сообщение. Нажмите на уведомление, чтобы открыть нужный раздел.</p>
          </div>
        </div>

        <div class="notif-modal__list">
          <?php foreach ($unreadList as $notification): ?>
            <?php $isUnread = true; ?>
            <form method="post" action="/notifications/<?= (int) $notification['id'] ?>/read" class="notif-item">
              <?= csrf_field() ?>
              <input type="hidden" name="redirect_to" value="<?= e($currentUri) ?>">
              <?php require TEMPLATES_DIR . '/app/partials/notification_card.php'; ?>
            </form>
          <?php endforeach; ?>
        </div>

        <div class="notif-modal__actions">
          <a class="btn btn--ghost btn--sm" href="/notifications">Все уведомления<?= $unreadTotal > count($unreadList) ? ' (+' . ($unreadTotal - count($unreadList)) . ')' : '' ?></a>
          <form method="post" action="/notifications/read-all">
            <?= csrf_field() ?>
            <input type="hidden" name="redirect_to" value="<?= e($currentUri) ?>">
            <button class="btn btn--primary btn--sm" type="submit">Отметить все прочитанными</button>
          </form>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <script src="/assets/js/app.js" defer></script>
</body>
</html>
