<?php
/** @var string $brandHref */
$brandHref = $brandHref ?? '/';
?>
<a class="brand" href="<?= e($brandHref) ?>" aria-label="Пик — на главную">
  <span class="brand__mark" aria-hidden="true">
    <svg viewBox="0 0 40 40" fill="none">
      <rect width="40" height="40" rx="12" fill="#2F6BFF"/>
      <path d="M8 29 17.5 12l6 9 3.5-5 5.5 13" stroke="#FFFDF8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
      <circle cx="29.5" cy="10.5" r="4" fill="#FFD25A"/>
    </svg>
  </span>
  <span class="brand__text">
    <span class="brand__name">ПИК</span>
    <span class="brand__tag">онлайн-школа ЕГЭ</span>
  </span>
</a>
