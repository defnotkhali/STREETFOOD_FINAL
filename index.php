<?php
session_start();
$activePage = 'home';
$pageTitle  = 'Kusina sa Kalsada — The Soul of Philippine Streets';
include 'includes/header.php';
include 'includes/data.php';


$favoriteKeywords = ['isaw', 'kwek', 'banana'];
$favorites = [];
foreach ($favoriteKeywords as $kw) {
    foreach ($menuData as $item) {
        if (stripos($item['name'], $kw) !== false || $item['id'] === $kw) {
            $favorites[] = $item;
            break;
        }
    }
}

if (empty($favorites)) $favorites = array_slice($menuData, 0, 3);
$favorites = array_values($favorites);
?>


<section class="hero">
  <div class="hero-left">
    <div class="hero-eyebrow fade-up"><span></span> A Culinary Journey</div>
    <h1 class="fade-up delay-1">THE SOUL<br>OF <em>Philippine</em><br>STREETS</h1>
    <p class="hero-desc fade-up delay-2">
      Dinadala namin ang tunay na lasa ng bangketa sa isang mas malinis at eleganteng karanasan.
      Bawat tusok, isang kwento.
    </p>
    <div class="hero-cta fade-up delay-3">
      <a href="menu.php" class="btn-primary">Explore Menu</a>
      <a href="story.php" class="btn-outline">Our Story</a>
    </div>
    <div class="hero-stats fade-up delay-4">
      <div>
        <div class="stat-num">12</div>
        <div class="stat-label">Street Foods</div>
      </div>
      <div>
        <div class="stat-num">5+</div>
        <div class="stat-label">Years of Heritage</div>
      </div>
      <div>
        <div class="stat-num">∞</div>
        <div class="stat-label">Memories Made</div>
      </div>
    </div>
  </div>
  <div class="hero-right">
    <div class="hero-img-wrapper">
      <img src="image/home.jpg" alt="Street Food">
      <div class="hero-img-overlay"></div>
    </div>
    <div class="hero-img-label">KALSADA · KULTURA · KUSINA</div>
  </div>
</section>


<section class="favorites-section">
  <div class="section-header">
    <div class="eyebrow">Crowd Favorites</div>
    <h2 class="section-title">THE ICONS</h2>
    <p class="section-sub">Ang mga pagkaing hindi lamang pampabusog — simbolo ng ating pagka-Pilipino.</p>
  </div>
  <div class="favorites-grid">
    <?php foreach ($favorites as $i => $item): ?>
      <div class="fav-card">
        <img src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
        <div class="fav-overlay">
          <div class="fav-num">0<?= $i + 1 ?></div>
          <div class="fav-name"><?= htmlspecialchars($item['name']) ?></div>
          <p class="fav-desc"><?= htmlspecialchars($item['desc']) ?></p>
          <span class="fav-tag"><?= htmlspecialchars($item['cat']) ?></span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>


<div class="culture-strip">
  <div class="culture-img-side">
    <img src="image/vendor.jpg" alt="Culture">
  </div>
  <div class="culture-content-side">
    <div class="eyebrow">Ang Ating Kultura</div>
    <h2>More Than Just <em>Food — It's a Way of Life</em></h2>
    <p>
      Ang street food ay hindi lamang pagkain — ito ay kultura, tradisyon, at puso ng bawat Pilipino.
      Mula sa mga ihawang nakalatag sa bangketa hanggang sa mga tusok-tusok na paborito,
      bawat lasa ay nagkukuwento ng ating kasaysayan.
    </p>
    <p>
      Ang usok ng uling, ang tawanan sa kanto, ang mura pero masustansiyang pagkain —
      lahat ito ay bahagi ng isang mas malaking kwento na tinatawag nating Filipino Street Food Culture.
    </p>
    <a href="culture.php" class="btn-primary" style="align-self:flex-start; margin-top:8px;">Explore Culture</a>
  </div>
</div>


<section class="quote-section">
  <p class="quote-text">"Ang kalsada ay hindi lamang daan — ito ay tahanan ng ating lasa at kultura."</p>
  <p class="quote-author">— Filipino Street Food Heritage</p>
</section>

<?php include 'includes/footer.php'; ?>
