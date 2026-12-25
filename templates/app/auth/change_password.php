<?php
/** @var bool $mustChange */
/** @var array $errors */
?>
<div class="auth-page">
  <div class="auth-card card">
    <span class="auth-card__icon"><?= icon('lock') ?></span>
    <p class="page-eyebrow"><?= $mustChange ? 'Первый вход в «Пик»' : 'Безопасность аккаунта' ?></p>
    <h1 class="page-title"><?= $mustChange ? 'Придумайте новый пароль' : 'Смена пароля' ?></h1>
    <?php if ($mustChange): ?>
      <p class="page-lead">Вы вошли по временному паролю, который знал администратор. Придумайте собственный пароль — его не будет знать никто, кроме вас. В базе сохранится только его необратимый хеш.</p>
      <div class="alert alert--info"><?= icon('shield') ?><span>Пока пароль не изменён, доступ к остальным разделам кабинета закрыт. Это сделано специально для безопасности.</span></div>
    <?php else: ?>
      <p class="page-lead">Введите текущий пароль и придумайте новый. Пароли хранятся в виде необратимого хеша, поэтому посмотреть старый пароль невозможно.</p>
    <?php endif; ?>

    <form method="post" action="/change-password" class="form-stack" novalidate>
      <?= csrf_field() ?>
      <div class="sr-only-field" aria-hidden="true">
        <label for="change-username">Email</label>
        <input id="change-username" type="email" name="username" value="<?= e($user['email']) ?>" autocomplete="username" tabindex="-1">
      </div>
      <?php if (!$mustChange): ?>
        <div class="field">
          <label class="field__label" for="current-password">Текущий пароль</label>
          <input class="input" id="current-password" name="current_password" type="password" autocomplete="current-password" required>
          <?php if (!empty($errors['current_password'])): ?><span class="field__error"><?= e($errors['current_password']) ?></span><?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="field">
        <label class="field__label" for="new-password">Новый пароль</label>
        <input class="input" id="new-password" name="new_password" type="password" autocomplete="new-password" placeholder="Не менее 8 символов, буквы и цифры" minlength="8" maxlength="72" required>
        <?php if (!empty($errors['new_password'])): ?><span class="field__error"><?= e($errors['new_password']) ?></span><?php endif; ?>
      </div>

      <div class="field">
        <label class="field__label" for="confirm-password">Повторите новый пароль</label>
        <input class="input" id="confirm-password" name="confirm_password" type="password" autocomplete="new-password" placeholder="Ещё раз" minlength="8" maxlength="72" required>
        <?php if (!empty($errors['confirm_password'])): ?><span class="field__error"><?= e($errors['confirm_password']) ?></span><?php endif; ?>
      </div>

      <div class="password-rules">
        <strong>Требования к паролю:</strong>
        <ul>
          <li>не менее 8 символов;</li>
          <li>хотя бы одна буква и одна цифра;</li>
          <li>не совпадает с временным паролем.</li>
        </ul>
      </div>

      <button class="btn btn--primary btn--lg btn--full" type="submit"><?= $mustChange ? 'Сохранить пароль и войти' : 'Сменить пароль' ?> <?= icon('arrow') ?></button>
    </form>

    <p class="form-hint">Пароль хранится в базе как хеш <code>password_hash()</code> (bcrypt). Администратор не может его увидеть — только сбросить и выдать новый временный.</p>
  </div>
</div>
