<?php
/** @var string $title Заголовок страницы. */
/** @var string $active Ключ активного пункта меню. */
$active = $active ?? '';
$siteUser = isset($auth) && $auth instanceof App\Security\Auth ? $auth->user() : null;
$siteCssVersion = @filemtime(__DIR__ . '/../../public/css/product.css') ?: time();
?>
<!DOCTYPE html>
<html lang="ru">
  <head>
    <link rel="shortcut icon" href="/images/hotel5stars.png" type="image/x-icon">
    <title><?= e($title) ?> · Hotel</title>
    <meta name="description" content="Бронирование номеров и дополнительные услуги отеля в Советском.">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="/css/product.css?v=<?= e((string) $siteCssVersion) ?>">
  </head>
  <body>
    <header class="masthead">
      <div class="product-container">
        <a class="hotel-name" href="/">Hotel<span>Советский</span></a>
        <button type="button" class="menu-button" aria-expanded="false" aria-controls="site-menu" hidden>Меню</button>
        <nav id="site-menu" aria-label="Разделы отеля">
          <ul>
            <li class="site-item <?= $active === 'home' ? 'active' : '' ?>"><a href="/" class="site-link">Главная</a></li>
            <li class="site-item <?= $active === 'rooms' ? 'active' : '' ?>"><a href="/rooms.php" class="site-link">Номера</a></li>
            <li class="site-item <?= $active === 'services' ? 'active' : '' ?>"><a href="/services.php" class="site-link">Услуги</a></li>
            <li class="site-item <?= $active === 'contact' ? 'active' : '' ?>"><a href="/contact.php" class="site-link">Контакты</a></li>
            <?php if ($siteUser && (string) $siteUser['role'] === 'guest'): ?>
              <li class="site-item <?= $active === 'account' ? 'active' : '' ?>"><a href="/account/" class="site-link">Мои поездки</a></li>
              <li class="site-item"><a href="/logout.php" class="site-link site-link-muted">Выйти</a></li>
            <?php elseif ($siteUser): ?>
              <li class="site-item"><a href="/admin/" class="site-link">Панель</a></li>
            <?php else: ?>
              <li class="site-item <?= $active === 'login' ? 'active' : '' ?>"><a href="/login.php" class="site-link">Войти</a></li>
              <li class="site-item"><a href="/register.php" class="site-link site-link-cta">Регистрация</a></li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>
    </header>
    <?php if ($message = flash('success')): ?>
      <div class="site-flash site-flash-success" role="status"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($message = flash('error')): ?>
      <div class="site-flash site-flash-error" role="alert"><?= e($message) ?></div>
    <?php endif; ?>
