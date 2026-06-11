<?php
ob_start();
session_start();
if(empty($_SESSION['admin_logged_in'])){
    header("Location: ../login.php");
    exit;
}

require_once "../conn.php";

$key = trim($_POST['key'] ?? '');
if($key === ''){
    header("Location: dashboard.php");
    exit;
}

$keySafe = mysqli_real_escape_string($conn, $key);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Results — Kusina sa Kalsada</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=Bebas+Neue&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root{
  --bg:#0d0b09;--surface:#161210;--surface2:#1f1a16;
  --border:rgba(255,255,255,0.06);
  --amber:#e8a045;--amber-light:#f5c57a;
  --cream:#f2ead8;--text:#e8dfc8;--text-muted:#8a7d68;
  --sans:'DM Sans',sans-serif;--display:'Bebas Neue',sans-serif;
  --radius:12px;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:var(--sans);background:var(--bg);color:var(--text);min-height:100vh;padding:40px;}
body::before{content:'';position:fixed;inset:0;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");pointer-events:none;z-index:9999;opacity:0.5;}
.container-box{max-width:1100px;margin:auto;}
.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:32px;gap:20px;flex-wrap:wrap;}
.top h2{font-family:var(--display);font-size:1.8rem;letter-spacing:3px;color:var(--cream);}
.top h2 span{color:var(--amber);}
.back-btn{display:inline-flex;align-items:center;gap:10px;padding:11px 20px;background:var(--amber);color:#000;border-radius:8px;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;text-decoration:none;transition:.2s;}
.back-btn:hover{background:var(--amber-light);}
.card-box{background:var(--surface2);border:1px solid var(--border);border-radius:var(--radius);padding:28px;margin-bottom:24px;overflow-x:auto;}
.card-title{display:flex;align-items:center;gap:10px;font-size:0.72rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:20px;}
.card-title i{color:var(--amber);}
.dash-table{width:100%;border-collapse:collapse;}
.dash-table th{background:rgba(255,255,255,0.03);padding:12px 16px;text-align:left;font-size:0.62rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);}
.dash-table td{padding:14px 16px;font-size:0.82rem;color:var(--text);border-bottom:1px solid rgba(255,255,255,0.03);}
.dash-table tr:last-child td{border-bottom:none;}
.dash-table tr:hover td{background:rgba(255,255,255,0.02);}
.badge{display:inline-block;font-size:0.62rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:3px 10px;border-radius:50px;}
.badge-amber{background:rgba(232,160,69,0.15);color:var(--amber);border:1px solid rgba(232,160,69,0.2);}
.btn-icon{width:30px;height:30px;border-radius:6px;background:none;border:1px solid var(--border);color:var(--text-muted);cursor:pointer;font-size:0.72rem;display:inline-flex;align-items:center;justify-content:center;transition:.2s;text-decoration:none;}
.btn-icon:hover{border-color:var(--amber);color:var(--amber);}
.empty-box{text-align:center;padding:60px 20px;}
.empty-box i{font-size:3rem;color:var(--text-muted);margin-bottom:20px;display:block;}
.empty-box h3{font-family:var(--display);font-size:1.4rem;letter-spacing:2px;color:var(--cream);margin-bottom:10px;}
.empty-box p{font-size:0.82rem;color:var(--text-muted);}
@media(max-width:700px){body{padding:20px;}.top{flex-direction:column;align-items:flex-start;}}
</style>
</head>
<body>

<div class="container-box">

  <div class="top">
    <h2>RESULTS FOR <span>"<?php echo htmlspecialchars($key); ?>"</span></h2>
    <a href="dashboard.php" class="back-btn">
      <i class="fa fa-arrow-left"></i> BACK TO DASHBOARD
    </a>
  </div>

  <?php
  $found = false;

 
  $menuRes = mysqli_query($conn,"SELECT * FROM menu_items WHERE name LIKE '%$keySafe%' OR category LIKE '%$keySafe%' OR description LIKE '%$keySafe%'");
  if($menuRes && mysqli_num_rows($menuRes) > 0):
    $found = true;
  ?>
  <div class="card-box">
    <div class="card-title"><i class="fa fa-utensils"></i> MENU ITEMS</div>
    <table class="dash-table">
      <tr>
        <th>Name</th><th>Category</th><th>Price</th><th>Action</th>
      </tr>
      <?php while($m = mysqli_fetch_assoc($menuRes)): ?>
      <tr>
        <td><strong><?php echo htmlspecialchars($m['name']); ?></strong></td>
        <td><span class="badge badge-amber"><?php echo htmlspecialchars($m['category']); ?></span></td>
        <td><?php echo htmlspecialchars($m['price']); ?></td>
        <td>
          <a href="edit.php?type=menu&id=<?php echo $m['id']; ?>" class="btn-icon" title="Edit">
            <i class="fa fa-edit"></i>
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
  <?php endif; ?>

  <?php
 
  $userRes = mysqli_query($conn,"SELECT * FROM users WHERE username LIKE '%$keySafe%' OR fname LIKE '%$keySafe%' OR lname LIKE '%$keySafe%'");
  if($userRes && mysqli_num_rows($userRes) > 0):
    $found = true;
  ?>
  <div class="card-box">
    <div class="card-title"><i class="fa fa-users"></i> ADMIN USERS</div>
    <table class="dash-table">
      <tr><th>Username</th><th>Full Name</th></tr>
      <?php while($u = mysqli_fetch_assoc($userRes)): ?>
      <tr>
        <td><strong><?php echo htmlspecialchars($u['username']); ?></strong></td>
        <td><?php echo htmlspecialchars(trim($u['fname'].' '.$u['lname'])); ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
  <?php endif; ?>

  <?php if(!$found): ?>
  <div class="card-box empty-box">
    <i class="fa fa-magnifying-glass"></i>
    <h3>No Results Found</h3>
    <p>No matching records for "<strong><?php echo htmlspecialchars($key); ?></strong>"</p>
  </div>
  <?php endif; ?>

</div>

</body>
</html>
