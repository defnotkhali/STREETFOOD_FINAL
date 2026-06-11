<?php
ob_start();
session_start();
if(empty($_SESSION['admin_logged_in'])){
    header("Location: ../login.php");
    exit;
}

require_once "../conn.php";
$admin = $_SESSION['admin_user'] ?? 'admin';

$type  = $_POST['type'] ?? $_GET['type'] ?? '';
$error = "";

$allowedTypes = ['menu','users'];
if(!in_array($type, $allowedTypes)){
    header("Location: dashboard.php");
    exit;
}

$config = [
    'menu' => [
        'title' => 'ADD MENU ITEM',
        'icon'  => 'fa-utensils',
        'table' => 'menu_items',
        'back'  => 'menu',
    ],
    'users' => [
        'title' => 'ADD ADMIN USER',
        'icon'  => 'fa-user-shield',
        'table' => 'users',
        'back'  => 'users',
    ],
];

$c = $config[$type];

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['type'])){

    if($type === 'menu'){

        $name     = mysqli_real_escape_string($conn, trim($_POST['name']     ?? ''));
        $category = mysqli_real_escape_string($conn, trim($_POST['category'] ?? ''));
        $price    = mysqli_real_escape_string($conn, trim($_POST['price']    ?? ''));
        $desc     = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));

        if(empty($name) || empty($category) || empty($price)){
            $error = "Please fill in all required fields.";
        } else {

            $image = '';
            if(!empty($_FILES['image']['name'])){
                $ext      = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = time().'_'.rand(1000,9999).'.'.$ext;
                $dest     = '../image/'.$filename;
                move_uploaded_file($_FILES['image']['tmp_name'], $dest);
                $image    = $filename;
            }

            $sql = "INSERT INTO menu_items (name,category,price,description,image)
                    VALUES ('$name','$category','$price','$desc','$image')";

            if(mysqli_query($conn, $sql)){
                $newId = mysqli_insert_id($conn);
                $ip    = mysqli_real_escape_string($conn, $_SERVER['REMOTE_ADDR'] ?? '');
                $usr   = mysqli_real_escape_string($conn, $admin);
                mysqli_query($conn, "INSERT INTO admin_logs (user,action,detail,ip) VALUES ('$usr','CREATE','Added menu item: $name','$ip')");
                header("Location: dashboard.php?page=menu&msg=".urlencode("\"$name\" added successfully."));
                exit;
            } else {
                $error = mysqli_error($conn);
            }
        }

    } elseif($type === 'users'){

        $username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
        $fname    = mysqli_real_escape_string($conn, trim($_POST['fname']    ?? ''));
        $lname    = mysqli_real_escape_string($conn, trim($_POST['lname']    ?? ''));
        $password = trim($_POST['password'] ?? '');

        if(empty($username) || empty($fname) || empty($lname) || empty($password)){
            $error = "Please fill in all required fields.";
        } else {
            $check = mysqli_query($conn,"SELECT id FROM users WHERE username='$username'");
            if(mysqli_num_rows($check) > 0){
                $error = "Username already exists.";
            } else {
                $hashed = hash('sha256', $password);
                $sql = "INSERT INTO users (username,password,fname,lname) VALUES ('$username','$hashed','$fname','$lname')";
                if(mysqli_query($conn, $sql)){
                    $ip  = mysqli_real_escape_string($conn, $_SERVER['REMOTE_ADDR'] ?? '');
                    $usr = mysqli_real_escape_string($conn, $admin);
                    mysqli_query($conn,"INSERT INTO admin_logs (user,action,detail,ip) VALUES ('$usr','CREATE','Created admin user: $username','$ip')");
                    header("Location: dashboard.php?page=users&msg=".urlencode("User \"$username\" created successfully."));
                    exit;
                } else {
                    $error = mysqli_error($conn);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $c['title']; ?> — Kusina sa Kalsada</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=Bebas+Neue&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root{
  --bg:#0d0b09;--surface:#161210;--surface2:#1f1a16;
  --border:rgba(255,255,255,0.06);
  --amber:#e8a045;--amber-light:#f5c57a;--amber-dark:#b8742a;
  --cream:#f2ead8;--text:#e8dfc8;--text-muted:#8a7d68;
  --sans:'DM Sans',sans-serif;--display:'Bebas Neue',sans-serif;
  --radius:12px;
}

*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:var(--sans);background:var(--bg);color:var(--text);
  min-height:100vh;display:flex;justify-content:center;align-items:center;padding:40px 20px;
}

body::before{
  content:'';position:fixed;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  pointer-events:none;z-index:9999;opacity:0.5;
}

.wrap{width:100%;max-width:600px;}

.back-btn{
  display:inline-flex;align-items:center;gap:8px;
  font-size:0.72rem;color:var(--text-muted);letter-spacing:1px;
  text-decoration:none;text-transform:uppercase;transition:.2s;margin-bottom:24px;
}
.back-btn:hover{color:var(--amber);}

.form-card{
  background:var(--surface);border:1px solid var(--border);
  border-radius:var(--radius);padding:40px;
}

.form-card h3{
  font-family:var(--display);font-size:1.6rem;letter-spacing:3px;color:var(--cream);margin-bottom:28px;
  display:flex;align-items:center;gap:12px;
}

.form-card h3 i{color:var(--amber);}

.alert-error{
  background:rgba(201,75,53,0.12);border:1px solid rgba(201,75,53,0.25);
  color:#f08070;padding:14px 18px;border-radius:8px;font-size:0.82rem;margin-bottom:22px;
}

.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-group{margin-bottom:18px;}
.form-group label{display:block;font-size:0.65rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;}

.form-input{
  width:100%;background:var(--surface2);border:1px solid var(--border);
  border-radius:8px;padding:12px 14px;
  color:var(--text);font-family:var(--sans);font-size:0.85rem;
  outline:none;transition:.2s;
}
.form-input:focus{border-color:var(--amber);}
.form-input::placeholder{color:var(--text-muted);}
textarea.form-input{resize:vertical;min-height:80px;}
select.form-input{appearance:none;}

.btn-save{
  width:100%;background:var(--amber);color:#000;border:none;cursor:pointer;
  font-family:var(--sans);font-size:0.75rem;font-weight:700;
  text-transform:uppercase;letter-spacing:2px;
  padding:14px;border-radius:8px;transition:.2s;margin-top:8px;
  display:flex;align-items:center;justify-content:center;gap:10px;
}
.btn-save:hover{background:var(--amber-light);}

@media(max-width:600px){
  .form-row{grid-template-columns:1fr;}
  .form-card{padding:28px 20px;}
}
</style>
</head>
<body>

<div class="wrap">

  <a href="dashboard.php?page=<?php echo $c['back']; ?>" class="back-btn">
    <i class="fa fa-arrow-left"></i> Back to <?php echo ucfirst($c['back']); ?>
  </a>

  <div class="form-card">

    <h3>
      <i class="fa <?php echo $c['icon']; ?>"></i>
      <?php echo $c['title']; ?>
    </h3>

    <?php if($error): ?>
      <div class="alert-error">
        <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="add.php" enctype="multipart/form-data">
      <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">

      <?php if($type === 'menu'): ?>

        <div class="form-row">
          <div class="form-group">
            <label>Item Name *</label>
            <input type="text" name="name" class="form-input" placeholder="e.g. Isaw"
                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
          </div>
          <div class="form-group">
            <label>Category *</label>
            <select name="category" class="form-input" required>
              <option value="">Select category</option>
              <option value="grilled">Grilled</option>
              <option value="fried">Fried</option>
              <option value="sweet">Sweet</option>
              <option value="classic">Classic</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label>Price *</label>
          <input type="text" name="price" class="form-input" placeholder="e.g. ₱15–₱30"
                 value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" required>
        </div>

        <div class="form-group">
          <label>Description</label>
          <textarea name="description" class="form-input" placeholder="Brief description..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
          <label>Image</label>
          <input type="file" name="image" class="form-input" accept="image/*">
        </div>

      <?php elseif($type === 'users'): ?>

        <div class="form-group">
          <label>Username *</label>
          <input type="text" name="username" class="form-input" placeholder="e.g. editor01"
                 value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>First Name *</label>
            <input type="text" name="fname" class="form-input" placeholder="First name"
                   value="<?php echo htmlspecialchars($_POST['fname'] ?? ''); ?>" required>
          </div>
          <div class="form-group">
            <label>Last Name *</label>
            <input type="text" name="lname" class="form-input" placeholder="Last name"
                   value="<?php echo htmlspecialchars($_POST['lname'] ?? ''); ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label>Password *</label>
          <input type="password" name="password" class="form-input" placeholder="Set password" required>
        </div>

      <?php endif; ?>

      <button type="submit" class="btn-save">
        <i class="fa fa-floppy-disk"></i> SAVE
      </button>

    </form>

  </div>

</div>

</body>
</html>
