<?php
$activePage = 'story';
$pageTitle  = 'Our Story — Kusina sa Kalsada';
include 'includes/header.php';
?>

<!-- ===== STORY HERO ===== -->
<div class="story-hero">
  <div class="story-img-side">
    <img src="image/mula.jpg" alt="Our Story" loading="lazy">
    <div class="story-img-label">MULA<br>KANTO</div>
  </div>
  <div class="story-content">
    <div class="eyebrow">Ang Ating Pinagmulan</div>
    <h2>Mula Kanto<br>Patungong <em>Kusina</em></h2>
    <p>
      Nagsimula ang lahat sa isang simpleng pangarap noong dekada '90: ang dalhin ang pagkaing kalsada
      sa isang mas mataas na antas nang hindi nawawala ang tunay na lasa nito.
    </p>
    <p>
      Mula sa maiinit na ihawan sa gilid ng kalsada hanggang sa mga paboritong pagkain ng bawat Pilipino,
      layunin naming ipakita ang kultura, kwento, at saya sa bawat kagat.
    </p>
    <p>
      Ang "Kusina sa Kalsada" ay simbolo ng tradisyon, samahan, at pagmamahal ng mga Pilipino sa
      street food culture — isang pagdiriwang ng ating pagka-Pilipino.
    </p>
    <div style="display:flex;gap:14px;margin-top:12px;flex-wrap:wrap;">
      <a href="menu.php"    class="btn-primary">Explore Menu</a>
      <a href="culture.php" class="btn-outline">Learn Culture</a>
    </div>
  </div>
</div>

<!-- ===== THREE PILLARS ===== -->
<div class="story-pillars">

  <div class="pillar">
    <div class="pillar-icon"><i class="fa fa-history"></i></div>
    <h3>KASAYSAYAN</h3>
    <p>
      Ang aming kwento ay nagsimula sa mga simpleng kariton at ihawan sa kanto. Bawat lutuin ay may
      kasaysayan, bawat sangkap ay may kahulugan sa aming pamana at puso.
    </p>
  </div>

  <div class="pillar">
    <div class="pillar-icon"><i class="fa fa-heart"></i></div>
    <h3>MISYON</h3>
    <p>
      Ang aming misyon ay dalhin ang awtentikong lasa ng Filipino street food sa mas maraming tao,
      habang pinanapanatili ang kultura at tradisyon ng ating mga ninuno at komunidad.
    </p>
  </div>

  <div class="pillar">
    <div class="pillar-icon"><i class="fa fa-star"></i></div>
    <h3>BISYON</h3>
    <p>
      Pangarap naming maging simbolo ng Filipino street food culture — isang lugar kung saan ang
      bawat kagat ay nagdadala ng nostalhiya at pagmamahal sa ating sariling luto.
    </p>
  </div>

</div>

<!-- ===== QUOTE ===== -->
<section class="quote-section">
  <p class="quote-text">"Bringing the authentic soul of the streets to the spotlight."</p>
  <p class="quote-author">— Kusina Sa Kalsada Team</p>
</section>

<?php include 'includes/footer.php'; ?>
