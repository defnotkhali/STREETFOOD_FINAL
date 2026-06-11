<?php


if (!isset($imgBase)) $imgBase = 'image/';

// ── DB Connection ────────────────────────────────────────────
$_kk_conn = @mysqli_connect("localhost", "root", "", "kusina_kalsada");

if ($_kk_conn) {
    $menuData = [];
    $result   = mysqli_query($_kk_conn, "SELECT * FROM menu_items ORDER BY id ASC");
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $menuData[] = [
                'id'    => (string) $row['id'],
                'name'  => $row['name'],
                'cat'   => $row['category'],
                'desc'  => $row['description'],
                'price' => $row['price'],
                'img'   => $imgBase . ($row['image'] ?: 'isaw.jpg'),
            ];
        }
    }
} else {
    // ── Static fallback ──────────────────────────────────────
    $menuData = [
      ['id'=>'isaw',      'name'=>'Isaw (Grilled Intestines)',   'cat'=>'grilled','desc'=>'Marinated pork or chicken intestines coiled onto skewers and grilled over charcoal until smoky and flavorful.','price'=>'₱15–₱30','img'=>$imgBase.'isaw.jpg'],
      ['id'=>'kwekwek',   'name'=>'Golden Kwek-Kwek',            'cat'=>'fried',  'desc'=>'Quail eggs coated in orange batter and deep-fried. Best dipped in spiced vinegar with onions and chilies.','price'=>'₱20–₱35','img'=>$imgBase.'kwekwek.jpg'],
      ['id'=>'fishball',  'name'=>'Fish Balls / Squid Balls',    'cat'=>'classic','desc'=>'The iconic "tusok-tusok" favorite. You choose your sawsawan: sweet or spicy.','price'=>'₱10–₱25','img'=>$imgBase.'fishball.jpg'],
      ['id'=>'balut',     'name'=>'The Legendary Balut',         'cat'=>'classic','desc'=>'Fertilized duck embryo, boiled and eaten with salt and vinegar. Known as the "test of courage."','price'=>'₱25–₱45','img'=>$imgBase.'balut.jpg'],
      ['id'=>'bananacue', 'name'=>'Caramelized Banana Cue',      'cat'=>'sweet',  'desc'=>'Saba bananas fried in brown sugar until perfectly caramelized. The perfect afternoon meryenda.','price'=>'₱15–₱25','img'=>$imgBase.'bananacue.jpg'],
      ['id'=>'turon',     'name'=>'Turon (Banana Spring Rolls)', 'cat'=>'sweet',  'desc'=>'Saba and langka wrapped in lumpia wrapper and fried until the sugar crystallizes into a golden crunch.','price'=>'₱15–₱30','img'=>$imgBase.'turon.jpg'],
      ['id'=>'adidas',    'name'=>'Adidas (Chicken Feet)',       'cat'=>'grilled','desc'=>'Grilled chicken feet marinated in barbecue sauce. Soft, smoky, and satisfyingly chewy.','price'=>'₱10–₱20','img'=>$imgBase.'paa.jpg'],
      ['id'=>'betamax',   'name'=>'Betamax (Grilled Blood)',     'cat'=>'grilled','desc'=>'Coagulated pork or chicken blood cut into rectangular blocks and grilled.','price'=>'₱10–₱20','img'=>$imgBase.'betamax.jpg'],
      ['id'=>'taho',      'name'=>'Warm Silken Taho',            'cat'=>'sweet',  'desc'=>'Hot silken tofu with arnibal syrup and sago pearls. The quintessential Filipino morning ritual.','price'=>'₱20–₱40','img'=>$imgBase.'taho.jpg'],
      ['id'=>'sorbetes',  'name'=>'Dirty Ice Cream (Sorbetes)',  'cat'=>'sweet',  'desc'=>'Traditional ice cream made from carabao or coconut milk. Best served in a cone or bread roll.','price'=>'₱25–₱40','img'=>$imgBase.'sorbetes.jpg'],
      ['id'=>'kikiam',    'name'=>'Crispy Kikiam',               'cat'=>'fried',  'desc'=>'Minced pork and vegetables wrapped and deep-fried. The fastest-selling item on any kanto.','price'=>'₱10–₱20','img'=>$imgBase.'kikiam.jpg'],
      ['id'=>'calamares', 'name'=>'Street Calamares',            'cat'=>'fried',  'desc'=>'Deep-fried battered squid rings served with spiced vinegar dipping sauce.','price'=>'₱35–₱60','img'=>$imgBase.'calamares.jpg'],
    ];
}
?>
