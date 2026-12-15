<?php

declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

/** @var PDO $pdo */

use App\Security\Auth;

$auth = new Auth($pdo);

$title = 'Контакты';
$active = 'contact';

require __DIR__ . '/../templates/site/header.php';
?>
<main class="product-page">
  <section class="simple-hero"><div class="product-container">
    <span class="eyebrow light">Советский</span>
    <h1>Контакты</h1>
  </div></section>
  <section class="product-container contacts">
    <div>
      <h2>Как нас найти</h2>
      <address>г. Советский, ул. Озёрная, 1/А</address>
      <p><a href="tel:+79227925626">+7 922 792-56-26</a></p>
      <a href="mailto:info@hotel.localhost">info@hotel.localhost</a>
    </div>
    <iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d7650.569339765921!2d63.54622245449409!3d61.3550305051893!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sru!2sru!4v1549807261874" width="600" height="450" frameborder="0" style="border:0" allowfullscreen loading="lazy" title="Карта гостиницы"></iframe>
  </section>
</main>
<?php
require __DIR__ . '/../templates/site/footer.php';
