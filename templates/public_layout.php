<?php
$pageTitle = $pageTitle ?? 'Пик — онлайн-школа подготовки к ЕГЭ';
$metaDescription = $metaDescription ?? 'Пик — онлайн-школа подготовки к ЕГЭ для 10–11 классов: мини-группы, личный кабинет ученика, родителя и преподавателя, домашние задания и расписание.';
$current = current_user();
$cabinetHref = $current ? role_home((string) $current['role']) : '/login';
$bodyClass = $bodyClass ?? 'public-body';
?>
<!DOCTYPE html>
<html lang="ru" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($metaDescription) ?>">
  <meta name="theme-color" content="#F6F4ED">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($metaDescription) ?>">
  <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700&family=Unbounded:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/app.css">
  <script>document.documentElement.classList.remove('no-js');document.documentElement.classList.add('js');</script>
</head>
<body class="<?= e($bodyClass) ?>" id="top">
  <a class="skip-link" href="#main">Перейти к содержимому</a>

  <header class="pub-header">
    <div class="container pub-header__inner">
      <?php $brandHref = '/'; require TEMPLATES_DIR . '/partials/brand.php'; ?>
      <nav class="pub-nav" aria-label="Основная навигация">
        <a href="/#courses">Курсы</a>
        <a href="/#how">Как учим</a>
        <a href="/#cabinets">Кабинеты</a>
        <a href="/#teachers">Преподаватели</a>
        <a href="/#reviews">Отзывы</a>
      </nav>
      <div class="pub-header__actions">
        <a class="btn btn--primary btn--sm" href="<?= e($cabinetHref) ?>"><?= $current ? 'В кабинет' : 'Войти' ?> <span class="btn__icon"><?= icon('arrow') ?></span></a>
      </div>
    </div>
  </header>

  <main id="main">
    <?= $content ?>
  </main>

  <footer class="pub-footer">
    <div class="container">
      <div class="pub-footer__grid">
        <div class="pub-footer__brand">
          <?php $brandHref = '/'; require TEMPLATES_DIR . '/partials/brand.php'; ?>
          <p>Онлайн-школа подготовки к ЕГЭ для 10–11 классов. Мини-группы, понятные объяснения и личный кабинет, в котором всё под рукой.</p>
        </div>
        <div class="pub-footer__col">
          <h3>Обучение</h3>
          <a href="/#courses">Курсы</a>
          <a href="/#how">Как проходят занятия</a>
          <a href="/#teachers">Преподаватели</a>
          <a href="/#reviews">Отзывы</a>
        </div>
        <div class="pub-footer__col">
          <h3>Личный кабинет</h3>
          <a href="/login">Вход для учеников</a>
          <a href="/login">Вход для родителей</a>
          <a href="/login">Вход для преподавателей</a>
          <a href="/login">Вход для администратора</a>
        </div>
        <div class="pub-footer__col">
          <h3>Демо-проект</h3>
          <p>Школа «Пик», преподаватели, отзывы и цены вымышлены. Это учебный проект для портфолио.</p>
        </div>
      </div>
      <div class="pub-footer__bottom">
        <span>© 2026 «Пик». Демо-сайт онлайн-школы.</span>
        <a href="/login">Войти в личный кабинет</a>
        <span>Оплаты и сообщения — демонстрационные</span>
      </div>
    </div>
  </footer>

  <a class="to-top" href="#top" data-to-top aria-label="Наверх" title="Наверх">
    <span class="to-top__icon"><?= icon('arrow-up') ?></span>
  </a>

  <script src="/assets/js/app.js" defer></script>
</body>
</html>
