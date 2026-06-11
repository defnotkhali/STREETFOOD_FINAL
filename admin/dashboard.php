<?php
ob_start();
session_start();
if(empty($_SESSION['admin_logged_in'])){
    header("Location: ../login.php");
    exit;
}

require_once "../conn.php";

$admin    = $_SESSION['admin_user'] ?? 'admin';
$openPage = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$flashMsg = isset($_GET['msg'])  ? $_GET['msg']  : '';

// ---------- COUNT STATS ----------
$cntMenu  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM menu_items"))['c'];
$cntUsers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM users"))['c'];
$cntLogs  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM admin_logs"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — Kusina sa Kalsada</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=Bebas+Neue&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
/* ======================================================
   KUSINA SA KALSADA — Admin (standalone, exact design)
   ====================================================== */

:root{
  --bg:#0d0b09;
  --surface:#161210;
  --surface2:#1f1a16;
  --border:rgba(255,255,255,0.06);
  --amber:#e8a045;
  --amber-light:#f5c57a;
  --amber-dark:#b8742a;
  --red:#c94b35;
  --cream:#f2ead8;
  --cream-muted:#c8bc9e;
  --white:#ffffff;
  --text:#e8dfc8;
  --text-muted:#8a7d68;
  --serif:'Cormorant Garamond',serif;
  --sans:'DM Sans',sans-serif;
  --display:'Bebas Neue',sans-serif;
  --radius:12px;
  --glow:0 0 40px rgba(232,160,69,0.15);
  --shadow:0 20px 60px rgba(0,0,0,0.5);
}

*{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:var(--sans);background:var(--bg);color:var(--text);overflow-x:hidden;min-height:100vh;}
img{max-width:100%;display:block;}
a{text-decoration:none;color:inherit;}

body::before{
  content:'';position:fixed;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  pointer-events:none;z-index:9999;opacity:0.5;
}

/* ===== LAYOUT ===== */
.admin-layout{display:block;min-height:100vh;}

/* ===== SIDEBAR ===== */
.sidebar{
  background:var(--surface);border-right:1px solid var(--border);
  display:flex;flex-direction:column;
  position:fixed;top:0;left:0;bottom:0;width:260px;
  overflow-y:auto;z-index:100;
}
.sidebar-logo{padding:28px 28px 20px;border-bottom:1px solid var(--border);}
.sidebar-logo .brand{font-family:var(--display);font-size:1.2rem;letter-spacing:2px;color:var(--amber);display:block;}
.sidebar-logo .role{font-size:0.65rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:2px;margin-top:4px;}
.sidebar-user{padding:20px 28px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px;}
.avatar{width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--amber-dark),var(--amber));display:flex;align-items:center;justify-content:center;font-weight:700;color:#000;font-size:0.85rem;flex-shrink:0;}
.user-info .name{font-size:0.85rem;font-weight:600;color:var(--cream);}
.user-info .email{font-size:0.7rem;color:var(--text-muted);margin-top:2px;}
.sidebar-nav{padding:16px 0;flex:1;}
.sidebar-section{padding:8px 28px 4px;font-size:0.6rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);}
.sidebar-link{
  display:flex;align-items:center;gap:12px;
  padding:12px 28px;cursor:pointer;
  font-size:0.82rem;font-weight:500;color:var(--text-muted);
  transition:all 0.2s;border-left:2px solid transparent;
  text-decoration:none;
}
.sidebar-link i{width:18px;text-align:center;font-size:0.85rem;}
.sidebar-link:hover{color:var(--amber);background:rgba(232,160,69,0.05);}
.sidebar-link.active{color:var(--amber);background:rgba(232,160,69,0.08);border-left-color:var(--amber);}
.sidebar-footer{padding:20px 28px;border-top:1px solid var(--border);}
.btn-logout{
  width:100%;background:rgba(201,75,53,0.12);border:1px solid rgba(201,75,53,0.2);
  color:#f08070;cursor:pointer;font-family:var(--sans);font-size:0.72rem;
  font-weight:600;text-transform:uppercase;letter-spacing:1.5px;
  padding:11px;border-radius:8px;transition:all 0.2s;
  display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;
}
.btn-logout:hover{background:rgba(201,75,53,0.2);border-color:rgba(201,75,53,0.4);color:#f08070;}

/* ===== MAIN ===== */
.admin-main{background:var(--bg);margin-left:260px;min-height:100vh;display:flex;flex-direction:column;width:calc(100% - 260px);}
.admin-topbar{
  min-height:64px;border-bottom:1px solid var(--border);
  background:var(--surface);padding:0 28px;
  display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:50;flex-wrap:wrap;gap:10px;
}
.admin-topbar h1{font-family:var(--display);font-size:1.3rem;letter-spacing:2px;color:var(--cream);white-space:nowrap;}
.topbar-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
.topbar-badge{background:var(--amber);color:#000;font-size:0.65rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;padding:5px 12px;border-radius:50px;}
.admin-content{padding:28px 24px;flex:1;}

/* ===== PAGES ===== */
.dash-panel{display:none;}
.dash-panel.active{display:block;}

/* ===== STATS ROW ===== */
.stats-row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:32px;}
.stat-card{background:var(--surface2);border:1px solid var(--border);border-radius:var(--radius);padding:24px 20px;position:relative;overflow:hidden;transition:border-color 0.2s;min-width:0;}
.stat-card:hover{border-color:rgba(232,160,69,0.3);}
.stat-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--amber);}
.stat-card .s-icon{width:44px;height:44px;border-radius:10px;background:rgba(232,160,69,0.1);border:1px solid rgba(232,160,69,0.2);display:flex;align-items:center;justify-content:center;font-size:1rem;color:var(--amber);margin-bottom:20px;}
.stat-card .s-num{font-family:var(--display);font-size:2.8rem;color:var(--cream);line-height:1;}
.stat-card .s-label{font-size:0.72rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.5px;margin-top:6px;}
.stat-card .s-change{font-size:0.7rem;color:#68c47a;margin-top:8px;}

/* ===== TABLE ===== */
.dash-section-title{font-family:var(--display);font-size:1rem;letter-spacing:2px;color:var(--cream);margin-bottom:16px;text-transform:uppercase;}
.dash-table-wrap{background:var(--surface2);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;margin-bottom:28px;overflow-x:auto;}
.dash-table{width:100%;border-collapse:collapse;}
.dash-table th{background:rgba(255,255,255,0.03);padding:14px 20px;text-align:left;font-size:0.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);border-bottom:1px solid var(--border);}
.dash-table td{padding:16px 20px;font-size:0.83rem;color:var(--text);border-bottom:1px solid rgba(255,255,255,0.03);}
.dash-table tr:last-child td{border-bottom:none;}
.dash-table tr:hover td{background:rgba(255,255,255,0.02);}

/* ===== BADGES ===== */
.badge{display:inline-block;font-size:0.62rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:3px 10px;border-radius:50px;}
.badge-green{background:rgba(104,196,122,0.15);color:#68c47a;border:1px solid rgba(104,196,122,0.2);}
.badge-amber{background:rgba(232,160,69,0.15);color:var(--amber);border:1px solid rgba(232,160,69,0.2);}
.badge-red{background:rgba(201,75,53,0.15);color:#f08070;border:1px solid rgba(201,75,53,0.2);}

/* ===== DASH GRID ===== */
.dash-grid-2{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:28px;}
.dash-box{background:var(--surface2);border:1px solid var(--border);border-radius:var(--radius);padding:24px;}
.dash-box-title{font-size:0.72rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:20px;}

/* Food list */
.food-list-item{display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid var(--border);}
.food-list-item:last-child{border-bottom:none;}
.food-list-img{width:44px;height:44px;border-radius:8px;overflow:hidden;flex-shrink:0;}
.food-list-img img{width:100%;height:100%;object-fit:cover;filter:brightness(0.8);}
.food-list-name{font-size:0.85rem;font-weight:500;color:var(--cream);}
.food-list-price{font-size:0.75rem;color:var(--amber);margin-top:2px;}
.food-list-actions{margin-left:auto;display:flex;gap:6px;}

/* Activity */
.activity-item{display:flex;align-items:flex-start;gap:14px;padding:12px 0;border-bottom:1px solid var(--border);}
.activity-item:last-child{border-bottom:none;}
.activity-dot{width:8px;height:8px;border-radius:50%;background:var(--amber);flex-shrink:0;margin-top:6px;}
.activity-text{font-size:0.82rem;color:var(--text);line-height:1.5;}
.activity-time{font-size:0.7rem;color:var(--text-muted);margin-top:2px;}

/* ===== MANAGE HEADER ===== */
.manage-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}
.manage-header h2{font-family:var(--display);font-size:1.2rem;letter-spacing:2px;color:var(--cream);}
.btn-add{background:var(--amber);color:#000;border:none;cursor:pointer;font-family:var(--sans);font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;padding:10px 20px;border-radius:8px;transition:all 0.2s;display:flex;align-items:center;gap:8px;}
.btn-add:hover{background:var(--amber-light);}

/* ===== ICON BUTTONS ===== */
.btn-icon{width:30px;height:30px;border-radius:6px;background:none;border:1px solid var(--border);color:var(--text-muted);cursor:pointer;font-size:0.72rem;display:inline-flex;align-items:center;justify-content:center;transition:all 0.2s;text-decoration:none;}
.btn-icon:hover{border-color:var(--amber);color:var(--amber);}
.btn-icon.del:hover{border-color:#f08070;color:#f08070;}

/* ===== FORMS ===== */
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-group-admin{margin-bottom:16px;}
.form-group-admin label{display:block;font-size:0.68rem;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;}
.form-input-admin{width:100%;background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:12px 14px;color:var(--text);font-family:var(--sans);font-size:0.85rem;outline:none;transition:border-color 0.2s;}
.form-input-admin:focus{border-color:var(--amber);}
.form-input-admin::placeholder{color:var(--text-muted);}
textarea.form-input-admin{resize:vertical;min-height:80px;}
select.form-input-admin{appearance:none;}

/* ===== MODAL ===== */
.modal-overlay{position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.8);backdrop-filter:blur(10px);display:none;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:40px;width:90%;max-width:520px;max-height:90vh;overflow-y:auto;}
.modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;}
.modal-header h3{font-family:var(--display);font-size:1.3rem;letter-spacing:2px;color:var(--cream);}
.modal-close{background:none;border:1px solid var(--border);cursor:pointer;width:34px;height:34px;border-radius:8px;color:var(--text-muted);font-size:1rem;display:flex;align-items:center;justify-content:center;transition:all 0.2s;}
.modal-close:hover{border-color:var(--amber);color:var(--amber);}
.modal-footer{display:flex;gap:12px;justify-content:flex-end;margin-top:28px;padding-top:24px;border-top:1px solid var(--border);}
.btn-modal-save{background:var(--amber);color:#000;border:none;cursor:pointer;font-family:var(--sans);font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;padding:12px 28px;border-radius:8px;transition:all 0.2s;}
.btn-modal-save:hover{background:var(--amber-light);}
.btn-modal-cancel{background:none;border:1px solid var(--border);color:var(--text-muted);cursor:pointer;font-family:var(--sans);font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:1.5px;padding:12px 24px;border-radius:8px;transition:all 0.2s;}
.btn-modal-cancel:hover{border-color:var(--text-muted);color:var(--text);}

/* ===== ALERT MSGS ===== */
.alert-success{background:rgba(104,196,122,0.1);border:1px solid rgba(104,196,122,0.25);color:#68c47a;padding:14px 20px;border-radius:10px;margin-bottom:24px;font-size:0.85rem;}
.alert-error-box{background:rgba(201,75,53,0.1);border:1px solid rgba(201,75,53,0.25);color:#f08070;padding:14px 20px;border-radius:10px;margin-bottom:24px;font-size:0.85rem;}

/* ===== TOAST ===== */
#toast{position:fixed;top:20px;right:24px;background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:14px 20px;display:none;align-items:center;gap:10px;z-index:99999;font-size:0.82rem;box-shadow:0 10px 30px rgba(0,0,0,.4);}

/* ===== SEARCH BAR ===== */
.search-form{display:flex;align-items:center;gap:8px;}
.search-input-admin{background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:9px 14px;color:var(--text);font-family:var(--sans);font-size:0.78rem;outline:none;width:220px;transition:.2s;}
.search-input-admin:focus{border-color:var(--amber);}
.search-input-admin::placeholder{color:var(--text-muted);}
.btn-search{background:var(--amber);color:#000;border:none;cursor:pointer;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;padding:9px 16px;border-radius:8px;transition:.2s;font-family:var(--sans);}
.btn-search:hover{background:var(--amber-light);}

/* ===== RESPONSIVE ===== */
@media(max-width:960px){
  .sidebar{display:none;}
  .admin-main{margin-left:0;}
  .stats-row{grid-template-columns:1fr 1fr;}
  .dash-grid-2{grid-template-columns:1fr;}
  .admin-layout{display:block;}
  .form-row{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<div id="toast">
  <i class="fa fa-check-circle" style="color:#68c47a;"></i>
  <span id="toastMsg"></span>
</div>

<div class="admin-layout">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <span class="brand">KUSINA ADMIN</span>
      <span class="role">Management Portal</span>
    </div>
    <div class="sidebar-user">
      <div class="avatar"><?php echo strtoupper(substr($admin,0,1)); ?></div>
      <div class="user-info">
        <div class="name"><?php echo htmlspecialchars($admin); ?></div>
        <div class="email">admin@kusinakalsada.ph</div>
      </div>
    </div>
    <nav class="sidebar-nav">
      <div class="sidebar-section">Overview</div>
      <a onclick="showPage('dashboard',this)" class="sidebar-link <?php echo $openPage==='dashboard'?'active':''; ?>">
        <i class="fa fa-home"></i> Dashboard
      </a>
      <div class="sidebar-section">Content</div>
      <a onclick="showPage('menu',this)" class="sidebar-link <?php echo $openPage==='menu'?'active':''; ?>">
        <i class="fa fa-utensils"></i> Menu Items
      </a>
      <div class="sidebar-section">System</div>
      <a onclick="showPage('users',this)" class="sidebar-link <?php echo $openPage==='users'?'active':''; ?>">
        <i class="fa fa-users"></i> Admin Users
      </a>
      <a onclick="showPage('logs',this)" class="sidebar-link <?php echo $openPage==='logs'?'active':''; ?>">
        <i class="fa fa-list-alt"></i> Admin Logs
      </a>
    </nav>
    <div class="sidebar-footer">
      <a href="logout.php" class="btn-logout"
         onclick="return confirm('Logout your account?')">
        <i class="fa fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </aside>

  <!-- ===== MAIN ===== -->
  <main class="admin-main">

    <div class="admin-topbar">
      <h1 id="pageTitle">DASHBOARD</h1>
      <div class="topbar-actions">
        <form action="search.php" method="POST" class="search-form">
          <input type="text" name="key" class="search-input-admin"
                 placeholder="Search menu, users..." required>
          <button type="submit" class="btn-search">
            <i class="fa fa-search"></i> Search
          </button>
        </form>
        <span class="topbar-badge">
          <i class="fa fa-circle" style="font-size:0.45rem;margin-right:4px;"></i> Online
        </span>
        <a href="../index.php" class="btn-nav-ghost"
           style="background:none;border:1px solid var(--border);color:var(--text-muted);font-family:var(--sans);font-size:0.65rem;font-weight:600;text-transform:uppercase;letter-spacing:1.5px;padding:7px 14px;border-radius:50px;transition:.2s;text-decoration:none;"
           onmouseover="this.style.borderColor='var(--amber)';this.style.color='var(--amber)'"
           onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-muted)'">
          ← View Site
        </a>
      </div>
    </div>

    <div class="admin-content">

      <!-- ===================== DASHBOARD ===================== -->
      <div class="dash-panel" id="dashboard">

        <div class="stats-row">
          <div class="stat-card">
            <div class="s-icon"><i class="fa fa-utensils"></i></div>
            <div class="s-num"><?php echo $cntMenu; ?></div>
            <div class="s-label">Menu Items</div>
            <div class="s-change"><i class="fa fa-arrow-up"></i> All active</div>
          </div>
          <div class="stat-card">
            <div class="s-icon"><i class="fa fa-users"></i></div>
            <div class="s-num"><?php echo $cntUsers; ?></div>
            <div class="s-label">Admin Users</div>
            <div class="s-change"><i class="fa fa-circle" style="font-size:0.5rem;"></i> Active</div>
          </div>
          <div class="stat-card">
            <div class="s-icon"><i class="fa fa-list-alt"></i></div>
            <div class="s-num"><?php echo $cntLogs; ?></div>
            <div class="s-label">Log Entries</div>
            <div class="s-change"><i class="fa fa-circle" style="font-size:0.5rem;"></i> Recorded</div>
          </div>
          <div class="stat-card">
            <div class="s-icon"><i class="fa fa-fire"></i></div>
            <div class="s-num" style="font-size:1.6rem;padding-top:6px;color:#68c47a;">ONLINE</div>
            <div class="s-label">System Status</div>
            <div class="s-change"><i class="fa fa-check"></i> Running</div>
          </div>
        </div>

        <div class="dash-grid-2">

          <!-- Recent Food Items -->
          <div class="dash-box">
            <div class="dash-box-title">Recent Menu Items</div>
            <?php
            $recent = mysqli_query($conn,"SELECT * FROM menu_items ORDER BY id DESC LIMIT 5");
            while($item = mysqli_fetch_assoc($recent)):
            ?>
            <div class="food-list-item">
              <div class="food-list-img">
                <img src="../image/<?php echo htmlspecialchars($item['image'] ?: 'isaw.jpg'); ?>"
                     alt="<?php echo htmlspecialchars($item['name']); ?>">
              </div>
              <div>
                <div class="food-list-name"><?php echo htmlspecialchars($item['name']); ?></div>
                <div class="food-list-price"><?php echo htmlspecialchars($item['price']); ?></div>
              </div>
              <div class="food-list-actions">
                <a href="edit.php?type=menu&id=<?php echo $item['id']; ?>" class="btn-icon"><i class="fa fa-edit"></i></a>
                <a href="delete.php?type=menu&id=<?php echo $item['id']; ?>"
                   class="btn-icon del"
                   onclick="return confirm('Delete <?php echo addslashes(htmlspecialchars($item['name'])); ?>?')">
                   <i class="fa fa-trash"></i>
                </a>
              </div>
            </div>
            <?php endwhile; ?>
          </div>

          <!-- Recent Logs -->
          <div class="dash-box">
            <div class="dash-box-title">Recent Activity</div>
            <?php
            $recentLogs = mysqli_query($conn,"SELECT * FROM admin_logs ORDER BY id DESC LIMIT 5");
            while($l = mysqli_fetch_assoc($recentLogs)):
            ?>
            <div class="activity-item">
              <div class="activity-dot"></div>
              <div>
                <div class="activity-text">
                  <strong><?php echo htmlspecialchars($l['action']); ?></strong>
                  — <?php echo htmlspecialchars($l['detail']); ?>
                </div>
                <div class="activity-time"><?php echo htmlspecialchars($l['created_at']); ?></div>
              </div>
            </div>
            <?php endwhile; ?>
          </div>

        </div>

        <div class="dash-section-title">All Menu Items</div>
        <div class="dash-table-wrap">
          <table class="dash-table">
            <thead>
              <tr>
                <th>#</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $allMenu = mysqli_query($conn,"SELECT * FROM menu_items ORDER BY id ASC");
            $i=1;
            while($item = mysqli_fetch_assoc($allMenu)):
            ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
              <td><span class="badge badge-amber"><?php echo htmlspecialchars($item['category']); ?></span></td>
              <td><?php echo htmlspecialchars($item['price']); ?></td>
              <td><span class="badge badge-green">Active</span></td>
              <td>
                <a href="edit.php?type=menu&id=<?php echo $item['id']; ?>" class="btn-icon"><i class="fa fa-edit"></i></a>
                <a href="delete.php?type=menu&id=<?php echo $item['id']; ?>"
                   class="btn-icon del"
                   onclick="return confirm('Delete <?php echo addslashes(htmlspecialchars($item['name'])); ?>?')">
                   <i class="fa fa-trash"></i>
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>

      </div>

      <!-- ===================== MENU ===================== -->
      <div class="dash-panel" id="menu">

        <div class="manage-header">
          <h2>Menu Items</h2>
          <button class="btn-add" onclick="openModal('modal-add-menu')">
            <i class="fa fa-plus"></i> Add Item
          </button>
        </div>

        <?php if(isset($_GET['msg']) && $openPage==='menu'): ?>
          <div class="alert-success"><i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>

        <div class="dash-table-wrap">
          <table class="dash-table">
            <thead>
              <tr>
                <th>#</th><th>Name</th><th>Category</th><th>Description</th><th>Price</th><th>Status</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $menuItems = mysqli_query($conn,"SELECT * FROM menu_items ORDER BY id ASC");
            $i=1;
            while($item = mysqli_fetch_assoc($menuItems)):
            ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
              <td><span class="badge badge-amber"><?php echo htmlspecialchars($item['category']); ?></span></td>
              <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:0.78rem;">
                <?php echo htmlspecialchars($item['description']); ?>
              </td>
              <td><?php echo htmlspecialchars($item['price']); ?></td>
              <td><span class="badge badge-green">Active</span></td>
              <td>
                <a href="edit.php?type=menu&id=<?php echo $item['id']; ?>" class="btn-icon" title="Edit"><i class="fa fa-edit"></i></a>
                <a href="delete.php?type=menu&id=<?php echo $item['id']; ?>"
                   class="btn-icon del" title="Delete"
                   onclick="return confirm('Delete <?php echo addslashes(htmlspecialchars($item['name'])); ?>?')">
                   <i class="fa fa-trash"></i>
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>

        <!-- ADD MENU MODAL -->
        <div class="modal-overlay" id="modal-add-menu">
          <div class="modal">
            <div class="modal-header">
              <h3>ADD MENU ITEM</h3>
              <button class="modal-close" onclick="closeModal('modal-add-menu')"><i class="fa fa-times"></i></button>
            </div>
            <form method="POST" action="add.php" enctype="multipart/form-data">
              <input type="hidden" name="type" value="menu">
              <div class="form-row">
                <div class="form-group-admin">
                  <label>Item Name *</label>
                  <input type="text" name="name" class="form-input-admin" placeholder="e.g. Isaw" required>
                </div>
                <div class="form-group-admin">
                  <label>Category *</label>
                  <select name="category" class="form-input-admin" required>
                    <option value="">Select category</option>
                    <option value="grilled">Grilled</option>
                    <option value="fried">Fried</option>
                    <option value="sweet">Sweet</option>
                    <option value="classic">Classic</option>
                  </select>
                </div>
              </div>
              <div class="form-group-admin">
                <label>Price *</label>
                <input type="text" name="price" class="form-input-admin" placeholder="e.g. ₱15–₱30" required>
              </div>
              <div class="form-group-admin">
                <label>Description</label>
                <textarea name="description" class="form-input-admin" placeholder="Brief description..."></textarea>
              </div>
              <div class="form-group-admin">
                <label>Image</label>
                <input type="file" name="image" class="form-input-admin" accept="image/*">
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-add-menu')">Cancel</button>
                <button type="submit" class="btn-modal-save">Save Item</button>
              </div>
            </form>
          </div>
        </div>

      </div>

      <!-- ===================== USERS ===================== -->
      <div class="dash-panel" id="users">

        <div class="manage-header">
          <h2>Admin Users</h2>
          <button class="btn-add" onclick="openModal('modal-add-user')">
            <i class="fa fa-plus"></i> Add User
          </button>
        </div>

        <div class="dash-table-wrap">
          <table class="dash-table">
            <thead>
              <tr><th>#</th><th>Username</th><th>Full Name</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php
            $allUsers = mysqli_query($conn,"SELECT * FROM users ORDER BY id ASC");
            $i=1;
            while($u = mysqli_fetch_assoc($allUsers)):
            ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><strong><?php echo htmlspecialchars($u['username']); ?></strong></td>
              <td><?php echo htmlspecialchars(trim($u['fname'].' '.$u['lname'])); ?></td>
              <td>
                <a href="delete.php?type=users&id=<?php echo $u['id']; ?>"
                   class="btn-icon del"
                   onclick="return confirm('Delete user <?php echo addslashes(htmlspecialchars($u['username'])); ?>?')">
                   <i class="fa fa-trash"></i>
                </a>
              </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>

        <!-- ADD USER MODAL -->
        <div class="modal-overlay" id="modal-add-user">
          <div class="modal">
            <div class="modal-header">
              <h3>ADD ADMIN USER</h3>
              <button class="modal-close" onclick="closeModal('modal-add-user')"><i class="fa fa-times"></i></button>
            </div>
            <form method="POST" action="add.php">
              <input type="hidden" name="type" value="users">
              <div class="form-group-admin">
                <label>Username *</label>
                <input type="text" name="username" class="form-input-admin" placeholder="e.g. editor01" required>
              </div>
              <div class="form-row">
                <div class="form-group-admin">
                  <label>First Name *</label>
                  <input type="text" name="fname" class="form-input-admin" placeholder="First name" required>
                </div>
                <div class="form-group-admin">
                  <label>Last Name *</label>
                  <input type="text" name="lname" class="form-input-admin" placeholder="Last name" required>
                </div>
              </div>
              <div class="form-group-admin">
                <label>Password *</label>
                <input type="password" name="password" class="form-input-admin" placeholder="Set password" required>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-add-user')">Cancel</button>
                <button type="submit" class="btn-modal-save">Create User</button>
              </div>
            </form>
          </div>
        </div>

      </div>

      <!-- ===================== LOGS ===================== -->
      <div class="dash-panel" id="logs">

        <div class="manage-header">
          <h2>Admin Activity Logs</h2>
          <span style="font-size:0.72rem;color:var(--text-muted);"><?php echo $cntLogs; ?> entries</span>
        </div>

        <div class="dash-table-wrap">
          <table class="dash-table">
            <thead>
              <tr><th>#</th><th>User</th><th>Action</th><th>Detail</th><th>IP Address</th><th>Timestamp</th></tr>
            </thead>
            <tbody>
            <?php
            $badgeMap=['LOGIN'=>'badge-green','CREATE'=>'badge-amber','UPDATE'=>'badge-amber','DELETE'=>'badge-red','LOGIN_FAILED'=>'badge-red'];
            $logs = mysqli_query($conn,"SELECT * FROM admin_logs ORDER BY id DESC");
            $i=1;
            while($l = mysqli_fetch_assoc($logs)):
              $bc = $badgeMap[$l['action']] ?? 'badge-amber';
            ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><strong><?php echo htmlspecialchars($l['user']); ?></strong></td>
              <td><span class="badge <?php echo $bc; ?>"><?php echo htmlspecialchars($l['action']); ?></span></td>
              <td style="font-size:0.78rem;"><?php echo htmlspecialchars($l['detail']); ?></td>
              <td style="font-family:monospace;font-size:0.78rem;"><?php echo htmlspecialchars($l['ip']); ?></td>
              <td style="font-size:0.78rem;color:var(--text-muted);"><?php echo htmlspecialchars($l['created_at']); ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>

      </div>

    </div><!-- /.admin-content -->
  </main>
</div>

<script>
function showPage(page, el){
  document.querySelectorAll('.dash-panel').forEach(p => p.classList.remove('active'));
  document.getElementById(page).classList.add('active');
  document.querySelectorAll('.sidebar-link').forEach(n => n.classList.remove('active'));
  if(el) el.classList.add('active');
  document.getElementById('pageTitle').innerText = page.toUpperCase();
}

function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id){ document.getElementById(id).classList.remove('open'); }

document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => { if(e.target === m) m.classList.remove('open'); });
});

// Init active page
const openPage = "<?php echo htmlspecialchars($openPage); ?>";
const links = document.querySelectorAll('.sidebar-link');
let matched = null;
links.forEach(el => {
  const fn = el.getAttribute('onclick') || '';
  if(fn.includes("'" + openPage + "'")) matched = el;
});
showPage(openPage, matched);

// Toast
const flashMsg = "<?php echo addslashes(htmlspecialchars($flashMsg)); ?>";
if(flashMsg){
  const t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = flashMsg;
  t.style.display = 'flex';
  setTimeout(() => {
    t.style.transition = '0.5s'; t.style.opacity = '0';
    setTimeout(() => { t.style.display='none'; t.style.opacity='1'; }, 500);
  }, 3500);
}
</script>

</body>
</html>
