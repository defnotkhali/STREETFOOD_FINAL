<?php
$activePage = 'details';
$pageTitle  = 'Details — Kusina sa Kalsada';
include 'includes/header.php';
include 'includes/data.php';

$detailsExtra = [
  'isaw'       => 'Marinated pork or chicken intestines coiled onto skewers and grilled over charcoal hanggang maging smoky at malasa. Ang isaw ay isa sa pinaka-iconic na street food ng Pilipinas — kailangang-kailangan ang tamang sawsawan na suka.',
  'kwekwek'    => 'Quail eggs na binalot sa orange batter at prinito. Masarap isawsaw sa suka na may maraming sili at sibuyas. Ang gintong kulay nito ay nakaka-engganyo at nakaka-akit sa bawat tindero.',
  'fishball'   => 'Ang paboritong "tusok-tusok" ng mga Pinoy. Ikaw ang pipili ng sawsawan: matamis o maanghang. Simbolo ng pakikipagkapwa-tao sa bangketa ng Pilipinas.',
  'balut'      => 'Fertilized duck embryo na nilaga. Kinakain nang may asin at suka. Kilala bilang "pampatigas ng tuhod" at isang cultural rite of passage para sa bawat Pilipino.',
  'bananacue'  => 'Saba na pinirito sa asukal na pula hanggang mag-caramelize. Tamang-tama para sa meryenda. Ang tamis at gatas ng saba ay nagbibigay ng natatanging lasa na hindi mo makikita sa ibang pagkain.',
  'turon'      => 'Saba at langka na binalot sa wrapper at pinirito hanggang maging malutong ang asukal. Isang perpektong combination ng tamis, crunch, at tropical na lasa ng buwaya.',
  'adidas'     => 'Inihaw na paa ng manok. Malambot, smoky, at puno ng lasa ng barbecue sauce. Ang pangalan ay nagmula sa tatlong stripe ng sikat na brand ng sapatos — dahil sa hitsura ng tatlong daliri ng paa.',
  'betamax'    => 'Dugo ng baboy o manok na hugis parihaba. Mukhang lumang tape kaya tinawag na Betamax. Isang bold na pagkain para sa mga taong gustong maranasan ang tunay na Filipino street food.',
  'taho'       => 'Mainit na tofu na may arnibal at sago. Ang paboritong pampagising sa umaga. Ang sigaw ng "Tahoooo!" sa umaga ay isang iconic na tunog ng buhay-Pilipino na hindi mapapantayan.',
  'sorbetes'   => 'Traditional ice cream na gawa sa gatas ng kalabaw o niyog. Masarap sa kono o tinapay. Ang "dirty ice cream" ay tinatawag ng ganoon hindi dahil maruming pagluluto, kundi dahil ibinebenta ito sa kalsada.',
  'kikiam'     => 'Minced pork and veggies wrapped and deep-fried. Pinakamabilis matubos sa kanto. Ang crispy exterior at malambot na interior nito ay isang winning combination na mahirap labanan.',
  'calamares'  => 'Deep-fried battered squid rings served with a side of spicy vinegar. Mas masarap sa suka na may sili kaysa sa cocktail sauce — tunay na Filipino way ng pagkain.',
];

function getExtraDesc($item, $extras) {

  if (isset($extras[$item['id']])) return $extras[$item['id']];
  $lower = strtolower($item['name']);
  foreach ($extras as $key => $val) {
    if (strpos($lower, $key) !== false) return $val;
  }
  return $item['desc'];
}
?>

<div class="details-hero">
  <div class="eyebrow">The Legacy</div>
  <h1 class="section-title">THE ICONS OF<br>FILIPINO STREETS</h1>
  <p class="section-sub">
    Isang malalim na pagkilala sa mga pagkaing hindi lamang pampatawid-gutom,
    kundi simbolo ng ating pagka-Pilipino.
  </p>
</div>


<div class="details-grid">
  <?php foreach ($menuData as $i => $item): ?>
    <div class="detail-card">
      <div class="detail-card-id"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div>
      <h3><?= htmlspecialchars($item['name']) ?></h3>
      <p><?= htmlspecialchars(getExtraDesc($item, $detailsExtra)) ?></p>
      <span class="price-chip"><?= htmlspecialchars($item['price']) ?> per serving</span>
    </div>
  <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>
