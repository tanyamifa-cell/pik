<?php
$leadAuto = (string) ($_GET['lead'] ?? '');
$leadOld = flash_get('lead_old', []);
$leadErrors = flash_get('lead_errors', []);
$leadDone = flash_get('lead_done');
$leadNameOld = (string) ($leadOld['name'] ?? '');
$leadPhoneOld = (string) ($leadOld['phone'] ?? '');
$leadGradeOld = (string) ($leadOld['grade'] ?? '');
$leadSubjectOld = (string) ($leadOld['subject'] ?? '');
$leadCommentOld = (string) ($leadOld['comment'] ?? '');
?>
<section class="hero">
  <div class="bg-doodles bg-doodles--hero" aria-hidden="true">
    <img class="doodle" src="/assets/img/doodles/doodle-sparkle.svg" alt="" width="80" height="80" style="--x: 4%; --y: 10%; --w: 46px; --rot: -10deg; --turn: 16deg; --dx: 6px; --dy: -10px; --dur: 8s; --delay: -1s; --op: .75;">
    <img class="doodle" src="/assets/img/doodles/doodle-book.svg" alt="" width="130" height="100" style="--x: 91%; --y: 6%; --w: 104px; --rot: 8deg; --turn: 4deg; --dx: -6px; --dy: -12px; --dur: 10s; --delay: -2s; --op: .68;">
    <img class="doodle" src="/assets/img/doodles/doodle-paper-plane.svg" alt="" width="130" height="100" style="--x: 47.5%; --y: 5%; --w: 90px; --rot: -4deg; --turn: 5deg; --dx: 12px; --dy: 10px; --dur: 12s; --delay: -4s; --op: .62;">
    <img class="doodle" src="/assets/img/doodles/doodle-formula.svg" alt="" width="156" height="100" style="--x: 0.5%; --y: 31%; --w: 100px; --rot: -7deg; --turn: 4deg; --dx: 7px; --dy: -14px; --dur: 11s; --delay: -3s; --op: .55;">
    <img class="doodle" src="/assets/img/doodles/doodle-grad-cap.svg" alt="" width="130" height="100" style="--x: 1.5%; --y: 86%; --w: 98px; --rot: 6deg; --turn: 5deg; --dx: 8px; --dy: -10px; --dur: 9.5s; --delay: -1.5s; --op: .6;">
    <img class="doodle" src="/assets/img/doodles/doodle-bulb.svg" alt="" width="100" height="110" style="--x: 47.5%; --y: 77%; --w: 68px; --rot: 5deg; --turn: 6deg; --dx: 6px; --dy: -12px; --dur: 9s; --delay: -3.7s; --op: .62;">
  </div>
  <div class="container hero__grid">
    <div class="hero__content">
      <p class="hero__pill" data-reveal="fade"><span class="hero__pill-dot"></span> Онлайн-школа ЕГЭ · 10–11 классы</p>
      <h1 class="hero__title" data-reveal style="--delay: 60ms">Готовься к ЕГЭ <span class="marker">без паники</span> и зубрёжки.</h1>
      <p class="hero__lead" data-reveal style="--delay: 120ms">«Пик» — онлайн-школа, где у ученика есть понятный план и живые занятия в мини-группах, у родителя — прозрачный прогресс и оплата, а у преподавателя — все инструменты под рукой.</p>
      <div class="hero__actions" data-reveal style="--delay: 180ms">
        <button class="btn btn--primary btn--lg" type="button" data-lead-open>Записаться на консультацию <span class="btn__icon"><?= icon('arrow') ?></span></button>
        <a class="btn btn--ghost btn--lg" href="#courses">Выбрать курс</a>
      </div>
      <p class="hero__demo-link" data-reveal="fade" style="--delay: 210ms"><a href="/login">Демо-режим: войти в личный кабинет <?= icon('arrow') ?></a></p>
      <ul class="hero__trust" data-reveal="fade" style="--delay: 250ms">
        <li><?= icon('check') ?> Мини-группы до 8 человек</li>
        <li><?= icon('check') ?> Пробные ЕГЭ каждый месяц</li>
        <li><?= icon('check') ?> Записи занятий и домашки</li>
      </ul>
    </div>

    <div class="hero__visual" data-reveal="fade" style="--delay: 160ms">
      <div class="hero-board" aria-hidden="true">
        <div class="hero-board__main">
          <div class="hero-board__bar">
            <span class="hero-board__logo">ПИК</span>
            <span>мой кабинет</span>
            <span class="hero-board__chip">11 класс</span>
          </div>
          <div class="hero-board__lesson">
            <div>
              <span class="mini-label">Сегодня · 17:00</span>
              <strong>Математика</strong>
              <span class="hero-board__muted">Параметры: задача №17</span>
            </div>
            <span class="subject-icon subject--blue">π</span>
          </div>
          <div class="hero-board__progress">
            <div class="hero-board__progress-head">
              <span>Прогресс по курсу</span>
              <strong>72%</strong>
            </div>
            <div class="progress"><span style="width: 72%"></span></div>
          </div>
          <div class="hero-board__next">
            <div class="hero-board__next-row">
              <span class="status-dot status-dot--blue"></span>
              <div><strong>Домашнее задание</strong><span>Пробник №4 · до пятницы</span></div>
              <span class="badge badge--yellow">сдать</span>
            </div>
            <div class="hero-board__next-row">
              <span class="status-dot status-dot--green"></span>
              <div><strong>Сообщение от Елены Соколовой</strong><span>Не забудь разобрать ошибки...</span></div>
            </div>
          </div>
        </div>

        <div class="hero-board__card hero-board__card--hw">
          <span class="mini-label">Задание недели</span>
          <strong>Пробник №4</strong>
          <div class="progress progress--thin"><span style="width: 64%"></span></div>
          <span class="hero-board__muted">решено 16 из 25 заданий</span>
        </div>

        <div class="hero-board__card hero-board__card--msg">
          <span class="avatar avatar--coral">ЕС</span>
          <div>
            <strong>Елена Соколова</strong>
            <span>Ты уже ближе к цели, чем вчера. Разберём параметры?</span>
          </div>
        </div>

        <div class="hero-board__ring">
          <span><strong>4,8</strong>средний балл</span>
        </div>

        <div class="hero-board__sticker">мини-группы до 8 человек</div>
      </div>
    </div>
  </div>

  <div class="container">
    <div class="hero-stats" data-reveal="fade" style="--delay: 260ms">
      <div class="hero-stat"><strong>3</strong><span>предмета: математика, русский, информатика</span></div>
      <div class="hero-stat"><strong>до 8</strong><span>человек в мини-группе</span></div>
      <div class="hero-stat"><strong>2</strong><span>живых занятия в неделю</span></div>
      <div class="hero-stat"><strong>4</strong><span>роли в личном кабинете: ученик, родитель, преподаватель, админ</span></div>
    </div>
  </div>
</section>

<section class="week-strip" aria-labelledby="week-strip-title">
  <div class="container week-strip__inner">
    <div class="week-strip__intro" data-reveal="left">
      <p class="eyebrow">Учебная неделя</p>
      <h2 class="week-strip__title" id="week-strip-title">Всё под рукой — <span class="marker marker--soft">как в дневнике</span></h2>
      <p class="week-strip__text">Расписание, домашки и прогресс в одном месте. Вот как выглядит неделя ученика 11 класса в «Пике».</p>
      <a class="text-link" href="/login">Заглянуть в кабинет <?= icon('arrow') ?></a>
    </div>

    <div class="week-strip__cards" aria-label="Пример учебной недели">
      <article class="week-card week-card--blue" data-reveal style="--delay: 0ms">
        <span class="week-card__day">Пн · 17:00</span>
        <span class="subject-tag subject--blue">Математика</span>
        <h3>Параметры: задача №17</h3>
        <p>Елена Соколова</p>
        <span class="week-card__mark" aria-hidden="true"><?= icon('check') ?></span>
      </article>
      <article class="week-card week-card--coral" data-reveal style="--delay: 70ms">
        <span class="week-card__day">Вт · 18:00</span>
        <span class="subject-tag subject--coral">Русский язык</span>
        <h3>Пробное сочинение</h3>
        <p>Ольга Ветрова</p>
        <span class="week-card__mark" aria-hidden="true"><?= icon('homework') ?></span>
      </article>
      <article class="week-card week-card--mint" data-reveal style="--delay: 140ms">
        <span class="week-card__day">Ср · 18:30</span>
        <span class="subject-tag subject--mint">Информатика</span>
        <h3>Динамика на графах</h3>
        <p>Дмитрий Орлов</p>
        <span class="week-card__mark" aria-hidden="true"><?= icon('homework') ?></span>
      </article>
      <article class="week-card week-card--yellow" data-reveal style="--delay: 210ms">
        <span class="week-card__day">Сб · 12:00</span>
        <span class="subject-tag subject--yellow">Пробный ЕГЭ</span>
        <h3>Разбор результатов</h3>
        <p>Куратор курса</p>
        <span class="week-card__mark" aria-hidden="true"><?= icon('chart') ?></span>
      </article>
    </div>
  </div>
</section>

<section class="section" id="courses">
  <div class="bg-doodles" aria-hidden="true">
    <img class="doodle" src="/assets/img/doodles/doodle-chat.svg" alt="" width="130" height="100" style="--x: 91%; --y: 4%; --w: 86px; --rot: 7deg; --turn: 4deg; --dx: -6px; --dy: -10px; --dur: 9s; --delay: -2s; --op: .55;">
    <img class="doodle" src="/assets/img/doodles/doodle-formula.svg" alt="" width="156" height="100" style="--x: 0.5%; --y: 37%; --w: 112px; --rot: -5deg; --turn: 4deg; --dx: 8px; --dy: -12px; --dur: 11s; --delay: -3s; --op: .6;">
    <img class="doodle" src="/assets/img/doodles/doodle-pencil.svg" alt="" width="100" height="100" style="--x: 92%; --y: 58%; --w: 82px; --rot: 6deg; --turn: 8deg; --dx: -6px; --dy: -10px; --dur: 9s; --delay: -1s; --op: .65;">
    <img class="doodle" src="/assets/img/doodles/doodle-sparkle.svg" alt="" width="80" height="80" style="--x: 3%; --y: 80%; --w: 42px; --rot: 8deg; --turn: 14deg; --dx: 5px; --dy: -9px; --dur: 8s; --delay: -4s; --op: .7;">
    <img class="doodle" src="/assets/img/doodles/doodle-book.svg" alt="" width="130" height="100" style="--x: 88%; --y: 86%; --w: 96px; --rot: -6deg; --turn: 4deg; --dx: -5px; --dy: -12px; --dur: 10s; --delay: -5s; --op: .55;">
  </div>
  <div class="container">
    <div class="section-head">
      <div data-reveal>
        <p class="eyebrow">01 / Курсы</p>
        <h2 class="section-title">Готовим к ЕГЭ по <span class="marker marker--soft">трём предметам</span></h2>
      </div>
      <p class="section-lead" data-reveal="right" style="--delay: 100ms">Небольшие группы, живое объяснение и много практики. Каждое занятие записывается, а домашки проверяет преподаватель — не робот.</p>
    </div>

    <div class="course-grid">
      <article class="course-card course-card--blue" data-reveal style="--delay: 0ms">
        <div class="course-card__art">
          <img src="/assets/img/course-math.svg" alt="Иллюстрация: график функции, число пи и формулы" width="360" height="190" loading="lazy">
        </div>
        <div class="course-card__top">
          <span class="subject-icon subject--blue">π</span>
          <span class="badge badge--light">10–11 класс</span>
        </div>
        <h3 class="course-card__title">Математика</h3>
        <p class="course-card__sub">Профильный уровень</p>
        <p class="course-card__text">Алгебра, геометрия, параметры и экономические задачи. Учимся не угадывать, а понимать, почему решение работает.</p>
        <ul class="check-list">
          <li>Разбор всех заданий профильного ЕГЭ</li>
          <li>Пробники с проверкой по критериям</li>
          <li>Мини-группы до 8 человек</li>
        </ul>
        <div class="course-card__footer">
          <span>2 занятия в неделю</span>
          <button type="button" class="text-link" data-lead-open data-lead-subject="Математика">Записаться <?= icon('arrow') ?></button>
        </div>
      </article>

      <article class="course-card course-card--coral" data-reveal style="--delay: 80ms">
        <div class="course-card__art">
          <img src="/assets/img/course-russian.svg" alt="Иллюстрация: раскрытая книга, буквы и карандаш" width="360" height="190" loading="lazy">
        </div>
        <div class="course-card__top">
          <span class="subject-icon subject--coral">Аа</span>
          <span class="badge badge--light">10–11 класс</span>
        </div>
        <h3 class="course-card__title">Русский язык</h3>
        <p class="course-card__sub">Сочинение и тестовая часть</p>
        <p class="course-card__text">Орфография, пунктуация, работа с текстом и сочинение по критериям. Много практики и разбора реальных ошибок.</p>
        <ul class="check-list">
          <li>Сочинения с подробной обратной связью</li>
          <li>Тренировка каждого задания тестовой части</li>
          <li>Пробные сочинения каждые две недели</li>
        </ul>
        <div class="course-card__footer">
          <span>2 занятия в неделю</span>
          <button type="button" class="text-link" data-lead-open data-lead-subject="Русский язык">Записаться <?= icon('arrow') ?></button>
        </div>
      </article>

      <article class="course-card course-card--mint" data-reveal style="--delay: 160ms">
        <div class="course-card__art">
          <img src="/assets/img/course-informatics.svg" alt="Иллюстрация: окно с кодом, граф и фигурные скобки" width="360" height="190" loading="lazy">
        </div>
        <div class="course-card__top">
          <span class="subject-icon subject--mint">{ }</span>
          <span class="badge badge--light">10–11 класс</span>
        </div>
        <h3 class="course-card__title">Информатика</h3>
        <p class="course-card__sub">Программирование и логика</p>
        <p class="course-card__text">Динамика, графы, рекурсия и задачи на программирование. Показываем, как рассуждать и проверять себя на тестах.</p>
        <ul class="check-list">
          <li>Практика на Python с первого занятия</li>
          <li>Контесты и разбор решений</li>
          <li>Подготовка ко всем типам заданий</li>
        </ul>
        <div class="course-card__footer">
          <span>2 занятия в неделю</span>
          <button type="button" class="text-link" data-lead-open data-lead-subject="Информатика">Записаться <?= icon('arrow') ?></button>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section section--paper" id="how">
  <div class="bg-doodles" aria-hidden="true">
    <img class="doodle" src="/assets/img/doodles/doodle-clock.svg" alt="" width="110" height="110" style="--x: 0.6%; --y: 24%; --w: 78px; --rot: -7deg; --turn: 6deg; --dx: 6px; --dy: -10px; --dur: 9s; --delay: -2s; --op: .62;">
    <img class="doodle" src="/assets/img/doodles/doodle-bulb.svg" alt="" width="100" height="110" style="--x: 93%; --y: 18%; --w: 76px; --rot: 7deg; --turn: 6deg; --dx: -6px; --dy: -12px; --dur: 10s; --delay: -4s; --op: .62;">
    <img class="doodle" src="/assets/img/doodles/doodle-sparkle.svg" alt="" width="80" height="80" style="--x: 49%; --y: 6%; --w: 36px; --rot: 10deg; --turn: 16deg; --dx: 4px; --dy: -8px; --dur: 8s; --delay: -3s; --op: .7;">
    <img class="doodle" src="/assets/img/doodles/doodle-paper-plane.svg" alt="" width="130" height="100" style="--x: 3.5%; --y: 78%; --w: 84px; --rot: 4deg; --turn: 5deg; --dx: 8px; --dy: 8px; --dur: 11s; --delay: -1s; --op: .6;">
    <img class="doodle" src="/assets/img/doodles/doodle-formula.svg" alt="" width="156" height="100" style="--x: 88%; --y: 88.5%; --w: 104px; --rot: 5deg; --turn: 4deg; --dx: -7px; --dy: -8px; --dur: 11s; --delay: -5s; --op: .6;">
  </div>
  <div class="container">
    <div class="section-head">
      <div data-reveal>
        <p class="eyebrow">02 / Как учим</p>
        <h2 class="section-title">Понятный путь <span class="marker marker--soft">без хаоса</span></h2>
      </div>
      <p class="section-lead" data-reveal="right" style="--delay: 100ms">Вместо «смотрите сто видео и разбирайтесь сами» — последовательный план, живые занятия, домашние задания и обратная связь.</p>
    </div>

    <div class="steps-grid" data-steps>
      <div class="steps-line" aria-hidden="true"><span></span></div>

      <article class="step-card step-card--blue" data-reveal style="--delay: 0ms; --i: 0">
        <span class="step-card__icon" aria-hidden="true"><?= icon('message') ?></span>
        <span class="step-card__num">01</span>
        <span class="step-card__tag">старт</span>
        <h3>Знакомимся</h3>
        <p>Небольшая диагностика: определяем уровень, цели и предметы, которые нужны для поступления.</p>
        <span class="step-card__meta">15 минут · онлайн</span>
      </article>

      <article class="step-card step-card--coral" data-reveal style="--delay: 90ms; --i: 1">
        <span class="step-card__icon" aria-hidden="true"><?= icon('calendar') ?></span>
        <span class="step-card__num">02</span>
        <span class="step-card__tag">план</span>
        <h3>Собираем план</h3>
        <p>Расписание, темы и дедлайны появляются в личном кабинете. Ученик всегда видит, что делать дальше.</p>
        <span class="step-card__meta">личный план</span>
      </article>

      <article class="step-card step-card--yellow" data-reveal style="--delay: 180ms; --i: 2">
        <span class="step-card__icon" aria-hidden="true"><?= icon('homework') ?></span>
        <span class="step-card__num">03</span>
        <span class="step-card__tag">практика</span>
        <h3>Занимаемся и практикуемся</h3>
        <p>Живые занятия в мини-группах, записи, домашки с проверкой и комментариями преподавателя.</p>
        <span class="step-card__meta">2 занятия в неделю</span>
      </article>

      <article class="step-card step-card--mint" data-reveal style="--delay: 270ms; --i: 3">
        <span class="step-card__icon" aria-hidden="true"><?= icon('chart') ?></span>
        <span class="step-card__num">04</span>
        <span class="step-card__tag">результат</span>
        <h3>Пишем пробники</h3>
        <p>Регулярные пробные ЕГЭ показывают реальный прогресс. Родитель видит результаты и оплату в своём кабинете.</p>
        <span class="step-card__meta">каждый месяц</span>
      </article>
    </div>
  </div>
</section>

<section class="section" id="cabinets">
  <div class="bg-doodles" aria-hidden="true">
    <img class="doodle" src="/assets/img/doodles/doodle-grad-cap.svg" alt="" width="130" height="100" style="--x: 1%; --y: 10%; --w: 96px; --rot: -6deg; --turn: 5deg; --dx: 7px; --dy: -12px; --dur: 10s; --delay: -2s; --op: .64;">
    <img class="doodle" src="/assets/img/doodles/doodle-book.svg" alt="" width="130" height="100" style="--x: 92%; --y: 9%; --w: 98px; --rot: 7deg; --turn: 4deg; --dx: -6px; --dy: -10px; --dur: 11s; --delay: -4s; --op: .58;">
    <img class="doodle" src="/assets/img/doodles/doodle-sparkle.svg" alt="" width="80" height="80" style="--x: 49%; --y: 5%; --w: 34px; --rot: -8deg; --turn: 16deg; --dx: 4px; --dy: -8px; --dur: 8s; --delay: -1s; --op: .7;">
    <img class="doodle" src="/assets/img/doodles/doodle-chat.svg" alt="" width="130" height="100" style="--x: 1.5%; --y: 78%; --w: 86px; --rot: 5deg; --turn: 4deg; --dx: 6px; --dy: -10px; --dur: 9.5s; --delay: -3s; --op: .58;">
    <img class="doodle" src="/assets/img/doodles/doodle-notebook.svg" alt="" width="120" height="120" style="--x: 92%; --y: 70%; --w: 86px; --rot: 5deg; --turn: 5deg; --dx: -6px; --dy: -12px; --dur: 10s; --delay: -5s; --op: .58;">
  </div>
  <div class="container">
    <div class="section-head">
      <div data-reveal>
        <p class="eyebrow">03 / Личные кабинеты</p>
        <h2 class="section-title">У каждого — <span class="marker marker--soft">своя роль</span></h2>
      </div>
      <p class="section-lead" data-reveal="right" style="--delay: 100ms">«Пик» — не просто сайт с курсами. Это рабочее пространство, где ученик, родитель, преподаватель и администратор видят именно то, что нужно им.</p>
    </div>

    <div class="cabinet-grid">
      <article class="cabinet-card" data-reveal style="--delay: 0ms">
        <span class="cabinet-card__icon cabinet-card__icon--blue"><?= icon('homework') ?></span>
        <span class="cabinet-card__role">Ученик</span>
        <h3>Всё для учёбы в одном месте</h3>
        <ul class="check-list">
          <li>Расписание занятий и напоминания</li>
          <li>Домашние задания и сдача работ</li>
          <li>Оценки, комментарии и прогресс по курсам</li>
          <li>Сообщения от преподавателей</li>
        </ul>
      </article>
      <article class="cabinet-card" data-reveal style="--delay: 80ms">
        <span class="cabinet-card__icon cabinet-card__icon--coral"><?= icon('wallet') ?></span>
        <span class="cabinet-card__role">Родитель</span>
        <h3>Прозрачный прогресс и оплата</h3>
        <ul class="check-list">
          <li>Успеваемость ребёнка по каждому предмету</li>
          <li>Ближайшие занятия и домашние задания</li>
          <li>Оплата обучения по QR или по реквизитам</li>
          <li>Сообщения от преподавателей</li>
        </ul>
      </article>
      <article class="cabinet-card" data-reveal style="--delay: 160ms">
        <span class="cabinet-card__icon cabinet-card__icon--mint"><?= icon('users') ?></span>
        <span class="cabinet-card__role">Преподаватель</span>
        <h3>Вся группа и все инструменты</h3>
        <ul class="check-list">
          <li>Списки своих групп и учеников</li>
          <li>Сообщения группе или лично ученику</li>
          <li>Создание домашних заданий и проверка работ</li>
          <li>Гибкое расписание: добавление и перенос занятий</li>
        </ul>
      </article>
      <article class="cabinet-card" data-reveal style="--delay: 240ms">
        <span class="cabinet-card__icon cabinet-card__icon--yellow"><?= icon('shield') ?></span>
        <span class="cabinet-card__role">Администратор</span>
        <h3>Пользователи и безопасность</h3>
        <ul class="check-list">
          <li>Создание учеников, родителей и преподавателей</li>
          <li>Временный пароль один раз — и принудительная смена</li>
          <li>Пароли хранятся только в виде хеша</li>
          <li>Группы, кураторы и статистика</li>
        </ul>
      </article>
    </div>

    <div class="cabinets-note" data-reveal="fade">
      <span class="cabinets-note__icon"><?= icon('lock') ?></span>
      <p><strong>Как устроен первый вход:</strong> администратор создаёт пользователя и вы получаете временный пароль. При первом входе система попросит придумать новый — его не знает никто, включая администратора. В базе хранится только необратимый хеш.</p>
      <a class="btn btn--primary btn--sm" href="/login">Посмотреть демо <?= icon('arrow') ?></a>
    </div>
  </div>
</section>

<section class="section section--paper" id="teachers">
  <div class="bg-doodles" aria-hidden="true">
    <img class="doodle" src="/assets/img/doodles/doodle-pencil.svg" alt="" width="100" height="100" style="--x: 1%; --y: 22%; --w: 80px; --rot: -6deg; --turn: 8deg; --dx: 6px; --dy: -10px; --dur: 9s; --delay: -2s; --op: .64;">
    <img class="doodle" src="/assets/img/doodles/doodle-bulb.svg" alt="" width="100" height="110" style="--x: 93%; --y: 17%; --w: 74px; --rot: 6deg; --turn: 6deg; --dx: -6px; --dy: -12px; --dur: 10s; --delay: -4s; --op: .62;">
    <img class="doodle" src="/assets/img/doodles/doodle-sparkle.svg" alt="" width="80" height="80" style="--x: 50%; --y: 6%; --w: 32px; --rot: 9deg; --turn: 16deg; --dx: 4px; --dy: -8px; --dur: 8s; --delay: -3s; --op: .7;">
    <img class="doodle" src="/assets/img/doodles/doodle-formula.svg" alt="" width="156" height="100" style="--x: 0.5%; --y: 76%; --w: 102px; --rot: -5deg; --turn: 4deg; --dx: 7px; --dy: -12px; --dur: 11s; --delay: -1s; --op: .55;">
    <img class="doodle" src="/assets/img/doodles/doodle-globe.svg" alt="" width="110" height="110" style="--x: 92.5%; --y: 70%; --w: 78px; --rot: 5deg; --turn: 6deg; --dx: -6px; --dy: -10px; --dur: 10s; --delay: -5s; --op: .6;">
  </div>
  <div class="container">
    <div class="section-head">
      <div data-reveal>
        <p class="eyebrow">04 / Преподаватели</p>
        <h2 class="section-title">Объясняют <span class="marker marker--soft">по-человечески</span></h2>
      </div>
      <p class="section-lead" data-reveal="right" style="--delay: 100ms">В демо-школе три преподавателя. В реальном проекте здесь были бы настоящие фото, образование и опыт.</p>
    </div>

    <div class="teacher-grid">
      <article class="teacher-card" data-reveal style="--delay: 0ms">
        <span class="avatar avatar--blue avatar--lg">ЕС</span>
        <h3>Елена Соколова</h3>
        <p class="teacher-card__subject">Математика · профиль</p>
        <p>9 лет готовит к ЕГЭ. Любимые темы — параметры и экономические задачи. Считает, что «сложно» — это просто «ещё не объяснили».</p>
      </article>
      <article class="teacher-card" data-reveal style="--delay: 80ms">
        <span class="avatar avatar--coral avatar--lg">ОВ</span>
        <h3>Ольга Ветрова</h3>
        <p class="teacher-card__subject">Русский язык</p>
        <p>7 лет практики и сотни проверенных сочинений. Помогает увидеть логику текста и перестать бояться критериев.</p>
      </article>
      <article class="teacher-card" data-reveal style="--delay: 160ms">
        <span class="avatar avatar--mint avatar--lg">ДО</span>
        <h3>Дмитрий Орлов</h3>
        <p class="teacher-card__subject">Информатика</p>
        <p>Разработчик и преподаватель. Объясняет динамику и графы так, что задачи перестают быть страшными.</p>
      </article>
    </div>
  </div>
</section>

<section class="section" id="reviews">
  <div class="bg-doodles" aria-hidden="true">
    <img class="doodle" src="/assets/img/doodles/doodle-chat.svg" alt="" width="130" height="100" style="--x: 0.8%; --y: 18%; --w: 82px; --rot: -5deg; --turn: 4deg; --dx: 6px; --dy: -10px; --dur: 9s; --delay: -2s; --op: .56;">
    <img class="doodle" src="/assets/img/doodles/doodle-sparkle.svg" alt="" width="80" height="80" style="--x: 3%; --y: 80%; --w: 38px; --rot: 8deg; --turn: 16deg; --dx: 5px; --dy: -9px; --dur: 8s; --delay: -4s; --op: .7;">
    <img class="doodle" src="/assets/img/doodles/doodle-paper-plane.svg" alt="" width="130" height="100" style="--x: 92%; --y: 20%; --w: 86px; --rot: 4deg; --turn: 5deg; --dx: -8px; --dy: -12px; --dur: 11s; --delay: -3s; --op: .6;">
    <img class="doodle" src="/assets/img/doodles/doodle-formula.svg" alt="" width="156" height="100" style="--x: 89%; --y: 78%; --w: 102px; --rot: 5deg; --turn: 4deg; --dx: -7px; --dy: -12px; --dur: 11s; --delay: -5s; --op: .55;">
  </div>
  <div class="container">
    <div class="section-head">
      <div data-reveal>
        <p class="eyebrow">05 / Отзывы</p>
        <h2 class="section-title">Что говорят <span class="marker marker--soft">в демо-школе</span></h2>
      </div>
      <p class="section-lead" data-reveal="right" style="--delay: 100ms">Примеры отзывов для демонстрации. В рабочем проекте здесь были бы реальные истории учеников и родителей.</p>
    </div>

    <div class="review-grid">
      <article class="public-review" data-reveal style="--delay: 0ms">
        <div class="public-review__top"><span class="badge badge--light">Демо-отзыв</span><span class="stars" aria-label="Оценка 5 из 5">★★★★★</span></div>
        <p>«Раньше я просто смотрел вебинары и ничего не делал. В „Пике“ появился план: что сегодня, что до пятницы. Домашки проверяют, и это правда помогает».</p>
        <div class="public-review__author">
          <span class="avatar avatar--mint">АК</span>
          <div><strong>Артём, 11 класс</strong><span>математика, русский, информатика</span></div>
        </div>
      </article>
      <article class="public-review" data-reveal style="--delay: 80ms">
        <div class="public-review__top"><span class="badge badge--light">Демо-отзыв</span><span class="stars" aria-label="Оценка 5 из 5">★★★★★</span></div>
        <p>«Мне важно видеть реальную картину, а не читать „всё хорошо“ в чате. В кабинете родителя видно, что сдано, какие оценки и сколько осталось оплатить. Очень удобно».</p>
        <div class="public-review__author">
          <span class="avatar avatar--blue">ИК</span>
          <div><strong>Ирина, мама Артёма</strong><span>родитель</span></div>
        </div>
      </article>
      <article class="public-review" data-reveal style="--delay: 160ms">
        <div class="public-review__top"><span class="badge badge--light">Демо-отзыв</span><span class="stars" aria-label="Оценка 5 из 5">★★★★★</span></div>
        <p>«Группа небольшая, поэтому успеваю спросить, если непонятно. А запись занятия можно пересмотреть вечером — это спасает».</p>
        <div class="public-review__author">
          <span class="avatar avatar--coral">СВ</span>
          <div><strong>София, 11 класс</strong><span>русский язык</span></div>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="cta-band" data-reveal="fade">
      <div class="cta-band__content">
        <p class="cta-band__eyebrow">Бесплатная консультация</p>
        <h2>Не уверены, с какого курса начать?</h2>
        <p>Оставьте заявку — оператор перезвонит в течение 15 минут, уточнит класс и цель, подскажет подходящий курс и запишет на первое занятие.</p>
      </div>
      <img class="cta-band__art" src="/assets/img/cta-operator.svg" alt="" width="260" height="220" loading="lazy" aria-hidden="true">
      <div class="cta-band__actions">
        <button class="btn btn--yellow btn--lg" type="button" data-lead-open>Записаться на консультацию <?= icon('arrow') ?></button>
        <a class="btn btn--outline-light btn--lg" href="/login">Войти в демо</a>
      </div>
    </div>
  </div>
</section>

<!-- ============================== МОДАЛЬНОЕ ОКНО ЗАЯВКИ ============================== -->
<div class="lead-modal" id="lead-modal" data-lead-modal data-lead-autoopen="<?= e($leadAuto) ?>" data-lead-done-name="<?= e($leadDone['name'] ?? '') ?>" data-lead-done-phone="<?= e($leadDone['phone'] ?? '') ?>" hidden>
  <div class="lead-modal__backdrop" data-lead-close></div>
  <div class="lead-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="lead-modal-title" aria-describedby="lead-modal-sub" tabindex="-1">
    <button class="lead-modal__close" type="button" data-lead-close aria-label="Закрыть окно">×</button>

    <div class="lead-modal__head">
      <div>
        <p class="lead-modal__badge"><span class="lead-modal__badge-dot"></span> Бесплатная консультация</p>
        <h2 class="lead-modal__title" id="lead-modal-title">Записаться на консультацию</h2>
        <p class="lead-modal__sub" id="lead-modal-sub">Перезвоним в течение 15 минут в рабочее время, ответим на вопросы и подберём подходящий курс.</p>
      </div>
      <img class="lead-modal__art" src="/assets/img/cta-operator.svg" alt="" width="120" height="102" aria-hidden="true" loading="lazy">
    </div>

    <form class="lead-form" action="/lead" method="post" novalidate data-lead-form>
      <?= csrf_field() ?>
      <div class="lead-form__grid">
        <div class="field lead-field" data-lead-field="name">
          <label class="field__label" for="lead-name">Ваше имя <span class="field__required">*</span></label>
          <input class="input" id="lead-name" name="name" type="text" value="<?= e($leadNameOld) ?>" placeholder="Как к вам обращаться" autocomplete="name" required>
          <span class="field__error" data-lead-error="name"><?= e($leadErrors['name'] ?? '') ?></span>
        </div>
        <div class="field lead-field" data-lead-field="phone">
          <label class="field__label" for="lead-phone">Телефон <span class="field__required">*</span></label>
          <input class="input" id="lead-phone" name="phone" type="tel" value="<?= e($leadPhoneOld) ?>" placeholder="+7 (___) ___-__-__" autocomplete="tel" inputmode="tel" required>
          <span class="field__error" data-lead-error="phone"><?= e($leadErrors['phone'] ?? '') ?></span>
        </div>
        <div class="field lead-field" data-lead-field="grade">
          <label class="field__label" for="lead-grade">Кто обращается</label>
          <select class="input" id="lead-grade" name="grade">
            <option value="">Выберите</option>
            <?php foreach (['Ученик 10 класса', 'Ученик 11 класса', 'Родитель', 'Другое'] as $option): ?>
              <option value="<?= e($option) ?>"<?= $leadGradeOld === $option ? ' selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="field__error" data-lead-error="grade"><?= e($leadErrors['grade'] ?? '') ?></span>
        </div>
        <div class="field lead-field" data-lead-field="subject">
          <label class="field__label" for="lead-subject">Что интересует</label>
          <select class="input" id="lead-subject" name="subject">
            <option value="">Помогите выбрать</option>
            <?php foreach (['Математика', 'Русский язык', 'Информатика', 'Не знаю — нужна консультация'] as $option): ?>
              <option value="<?= e($option) ?>"<?= $leadSubjectOld === $option ? ' selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="field__error" data-lead-error="subject"><?= e($leadErrors['subject'] ?? '') ?></span>
        </div>
        <div class="field lead-field lead-form__full" data-lead-field="comment">
          <label class="field__label" for="lead-comment">Комментарий <span class="field__optional">— необязательно</span></label>
          <textarea class="input textarea" id="lead-comment" name="comment" rows="3" placeholder="Класс, цель, удобное время для звонка..."><?= e($leadCommentOld) ?></textarea>
          <span class="field__error" data-lead-error="comment"><?= e($leadErrors['comment'] ?? '') ?></span>
        </div>
        <div class="field lead-field lead-form__full" data-lead-field="consent">
          <label class="checkbox lead-consent">
            <input type="checkbox" name="consent" value="1" required>
            <span>Согласен(на) на обработку персональных данных для связи по заявке. <span class="field__error" data-lead-error="consent"><?= e($leadErrors['consent'] ?? '') ?></span></span>
          </label>
        </div>
      </div>

      <div class="lead-form__general-error" data-lead-general-error hidden></div>
      <button class="btn btn--primary btn--lg btn--full lead-form__submit" type="submit" data-lead-submit>Жду звонка оператора <?= icon('arrow') ?></button>
      <p class="lead-form__note">Демо-режим: заявка сохранится в локальной базе и появится в админ-панели, но реальный оператор не позвонит. В рабочем проекте подключим CRM, почту или Telegram.</p>
    </form>

    <div class="lead-success" data-lead-success hidden>
      <div class="lead-success__icon"><?= icon('check') ?></div>
      <p class="lead-modal__badge"><span class="lead-modal__badge-dot"></span> Заявка принята</p>
      <h2 class="lead-success__title">Спасибо! Оператор скоро позвонит</h2>
      <p class="lead-success__text">Мы получили заявку. В рабочем проекте оператор перезвонил бы в течение 15 минут в рабочее время и подобрал удобное время занятия.</p>
      <div class="lead-success__summary">
        <span>Имя: <strong data-lead-done-name>—</strong></span>
        <span>Телефон: <strong data-lead-done-phone>—</strong></span>
      </div>
      <p class="lead-success__note">Демо-режим: заявка сохранена в базе и доступна администратору в разделе «Заявки». Реальный звонок не выполняется.</p>
      <div class="lead-success__actions">
        <button class="btn btn--primary" type="button" data-lead-again>Отправить ещё одну заявку</button>
        <button class="btn btn--ghost" type="button" data-lead-close>Закрыть</button>
      </div>
    </div>
  </div>
</div>
