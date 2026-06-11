<?php
$activePage = 'culture';
$pageTitle  = 'Culture — Kusina sa Kalsada';
include 'includes/header.php';
?>

<div class="culture-hero">
  <div class="eyebrow">Buhay Kalsada</div>
  <h1 class="section-title">THE CULTURE</h1>
  <p class="section-sub">Ang street food ay hindi lamang pagkain — ito ay isang paraan ng pamumuhay na natatangi sa bawat Pilipino.</p>
</div>


<div class="culture-cards-grid">

  <div class="culture-card">
    <div class="culture-card-img">
      <img src="image/tusok.jpg" alt="Tusok" loading="lazy">
    </div>
    <div class="culture-card-body">
      <div class="culture-card-num">01</div>
      <h3>The Tusok Etiquette</h3>
      <p>Isang unwritten rule: bawal ang "double dipping"! Ang pagtusok sa kawali ay simbolo ng
         pagtitiwala at pakikipagkapwa-tao sa gitna ng usok at saya. Ito ang unang aral sa buhay-kalsada.</p>
    </div>
  </div>

  <div class="culture-card">
    <div class="culture-card-img">
      <img src="image/goldenhour.jpg" alt="Golden Hour" loading="lazy">
    </div>
    <div class="culture-card-body">
      <div class="culture-card-num">02</div>
      <h3>Ang "Golden Hour"</h3>
      <p>Tuwing alas-kwatro ng hapon, ang kalsada ay nagiging higanteng kusina. Ang tunog ng mga tricycle
         at ang usok ng uling ay hudyat na oras na ng meryenda — isang ritwal na pamilyar sa bawat Pilipino.</p>
    </div>
  </div>

  <div class="culture-card">
    <div class="culture-card-img">
      <img src="image/vendor.jpg" alt="Vendors" loading="lazy">
    </div>
    <div class="culture-card-body">
      <div class="culture-card-num">03</div>
      <h3>Mga Bayani ng Kanto</h3>
      <p>Sila ang mga tinderong laging naka-abang — handang magbigay ng init at ligaya sa gitna ng pagod.
         Mula sa tawa ni Manong hanggang sa kwento ni Aling Nena, sila ang kaluluwa ng bawat kanto.</p>
    </div>
  </div>

</div>


<section class="quote-section">
  <p class="quote-text">"Ang kalsada ay hindi lamang daan — ito ay tahanan ng ating lasa at kultura."</p>
  <p class="quote-author">— Filipino Street Food Heritage</p>
</section>


<div class="culture-feature">
  <div class="culture-feature-img">
    <img src="image/diwa.jpg" alt="Street Life" loading="lazy">
  </div>
  <div class="culture-feature-content">
    <div class="eyebrow">Ang Diwa ng Kalsada</div>
    <h2>From the Streets,<br><em>For Everyone</em></h2>
    <p>
      Hindi kailangang maging mayaman para maranasan ang pinakamainam na pagkain ng Pilipinas.
      Ang tunay na lasa ay nasa bangketa — sa mga simpleng kariton at ihawan na puno ng puso at pagmamahal.
    </p>
    <p>
      Sa Kusina sa Kalsada, layunin naming ipakita na ang kalsada ay hindi lamang lugar kung saan kumakain —
      ito ay isang komunidad, isang pagdiriwang, at isang patotoo sa yaman ng kulturang Pilipino.
    </p>
    <a href="story.php" class="btn-primary" style="align-self:flex-start;">Our Story</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
