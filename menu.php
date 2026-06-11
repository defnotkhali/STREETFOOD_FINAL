<?php
$activePage = 'menu';
$pageTitle  = 'Menu — Kusina sa Kalsada';
include 'includes/header.php';
include 'includes/data.php';

$search    = trim($_GET['q']   ?? '');
$filterCat = trim($_GET['cat'] ?? 'all');

$filtered = array_filter($menuData, function ($item) use ($search, $filterCat) {
  $matchCat    = $filterCat === 'all' || $item['cat'] === $filterCat;
  $matchSearch = !$search ||
    stripos($item['name'], $search) !== false ||
    stripos($item['desc'], $search) !== false;
  return $matchCat && $matchSearch;
});

$categories = ['all' => 'All', 'grilled' => 'Grilled', 'fried' => 'Fried', 'sweet' => 'Sweet', 'classic' => 'Classic'];
?>


<div class="page-header">
  <div class="eyebrow">Our Offerings</div>
  <h1 class="section-title">THE MENU</h1>
  <p class="section-sub">Piliin ang iyong paboritong kalsada classic. Bawat isa, isang kwento ng lasa.</p>


  <form method="get" action="menu.php">
    <?php if ($filterCat !== 'all'): ?>
      <input type="hidden" name="cat" value="<?= htmlspecialchars($filterCat) ?>">
    <?php endif; ?>
    <div class="search-bar">
      <input type="text" name="q" placeholder="Search menu items..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit"><i class="fa fa-search"></i></button>
    </div>
  </form>


  <div class="category-filters">
    <?php foreach ($categories as $key => $label): ?>
      <a href="menu.php?cat=<?= urlencode($key) ?><?= $search ? '&q='.urlencode($search) : '' ?>"
         class="filter-btn <?= $filterCat === $key ? 'active' : '' ?>">
        <?= htmlspecialchars($label) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<div class="menu-grid-container">
  <?php if (empty($filtered)): ?>
    <p style="color:var(--text-muted);padding:60px;text-align:center;font-size:1rem;">
      No items found for "<?= htmlspecialchars($search) ?>". <a href="menu.php" style="color:var(--amber);">Clear search</a>
    </p>
  <?php else: ?>
    <div class="menu-grid">
      <?php foreach ($filtered as $item): ?>
        <div class="menu-card" onclick="openItemModal('<?= htmlspecialchars($item['id']) ?>')">
          <div class="menu-card-img">
            <img src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy">
            <span class="menu-card-badge"><?= htmlspecialchars($item['cat']) ?></span>
          </div>
          <div class="menu-card-body">
            <h3><?= htmlspecialchars($item['name']) ?></h3>
            <p><?= htmlspecialchars($item['desc']) ?></p>
            <div class="menu-card-footer">
              <span class="menu-price"><?= htmlspecialchars($item['price']) ?></span>
              <button class="btn-details-sm">Details</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<div class="item-modal" id="item-detail-modal">
  <div class="item-modal-inner">
    <div class="item-modal-img">
      <img id="modal-img" src="" alt="">
      <button class="close-modal" onclick="closeItemModal()"><i class="fa fa-times"></i></button>
    </div>
    <div class="item-modal-body">
      <h3 id="modal-name"></h3>
      <p id="modal-desc"></p>
      <div class="item-modal-footer">
        <span class="item-modal-price" id="modal-price"></span>
        <a href="details.php" class="btn-primary" style="padding:10px 24px;font-size:0.7rem;">Full Details</a>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
const menuData = <?= json_encode(array_values($menuData)) ?>;

function openItemModal(id) {
  const item = menuData.find(i => String(i.id) === String(id));
  if (!item) return;
  document.getElementById('modal-img').src   = item.img;
  document.getElementById('modal-name').textContent  = item.name;
  document.getElementById('modal-desc').textContent  = item.desc;
  document.getElementById('modal-price').textContent = item.price;
  document.getElementById('item-detail-modal').classList.add('open');
}

function closeItemModal() {
  document.getElementById('item-detail-modal').classList.remove('open');
}

document.getElementById('item-detail-modal').addEventListener('click', function(e) {
  if (e.target === this) closeItemModal();
});
</script>
