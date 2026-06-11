<?php
ob_start();
session_start();
require_once "conn.php";

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = hash('sha256', $_POST['password']);

    $sql    = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if($result && mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user']      = $row['username'];
        $_SESSION['admin_fname']     = $row['fname'];
        $_SESSION['admin_lname']     = $row['lname'];

        $ip  = mysqli_real_escape_string($conn, $_SERVER['REMOTE_ADDR'] ?? '');
        $usr = mysqli_real_escape_string($conn, $row['username']);
        mysqli_query($conn, "INSERT INTO admin_logs (user,action,detail,ip) VALUES ('$usr','LOGIN','Successful login from $ip','$ip')");

        header("Location: admin/dashboard.php");
        exit;

    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — Kusina sa Kalsada</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=Bebas+Neue&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root{
  --bg:#0d0b09;
  --surface:#161210;
  --surface2:#1f1a16;
  --border:rgba(255,255,255,0.06);
  --amber:#e8a045;
  --amber-light:#f5c57a;
  --amber-dark:#b8742a;
  --cream:#f2ead8;
  --text:#e8dfc8;
  --text-muted:#8a7d68;
  --serif:'Cormorant Garamond',serif;
  --sans:'DM Sans',sans-serif;
  --display:'Bebas Neue',sans-serif;
  --radius:12px;
}

*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:var(--sans);
  background:var(--bg);
  color:var(--text);
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
}

body::before{
  content:'';
  position:fixed;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  pointer-events:none;z-index:9999;opacity:0.5;
}

.login-page{
  display:flex;
  width:900px;
  min-height:520px;
  border-radius:var(--radius);
  overflow:hidden;
  border:1px solid var(--border);
  box-shadow:0 20px 60px rgba(0,0,0,.5);
}

/* LEFT */
.login-left{
  flex:1;
  position:relative;
  overflow:hidden;
}

.login-left img{
  width:100%;height:100%;
  object-fit:cover;
  filter:brightness(0.35);
}

.login-left-overlay{
  position:absolute;
  inset:0;
  display:flex;
  flex-direction:column;
  justify-content:flex-end;
  padding:40px;
  background:linear-gradient(to top, rgba(13,11,9,.9) 0%, transparent 60%);
}

.login-left-overlay h2{
  font-family:var(--display);
  font-size:3.2rem;
  letter-spacing:4px;
  color:var(--amber);
  line-height:1;
  margin-bottom:10px;
}

.login-left-overlay p{
  font-size:0.78rem;
  color:var(--text-muted);
  letter-spacing:1px;
}

.login-right{
  width:380px;
  background:var(--surface);
  display:flex;
  align-items:center;
  justify-content:center;
  padding:48px 40px;
  border-left:1px solid var(--border);
}

.login-box{
  width:100%;
}

.logo-mark{
  width:48px;height:48px;
  background:rgba(232,160,69,0.1);
  border:1px solid rgba(232,160,69,0.25);
  border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  font-size:1.1rem;
  color:var(--amber);
  margin-bottom:24px;
}

.login-box h2{
  font-family:var(--display);
  font-size:1.8rem;
  letter-spacing:3px;
  color:var(--cream);
  margin-bottom:6px;
}

.login-box .sub{
  font-size:0.72rem;
  color:var(--text-muted);
  letter-spacing:1px;
  margin-bottom:32px;
}

.back-link{
  display:inline-flex;
  align-items:center;
  gap:8px;
  font-size:0.7rem;
  color:var(--text-muted);
  letter-spacing:1px;
  text-decoration:none;
  margin-bottom:28px;
  transition:.2s;
}

.back-link:hover{color:var(--amber);}

.alert-error{
  background:rgba(201,75,53,0.12);
  border:1px solid rgba(201,75,53,0.25);
  color:#f08070;
  padding:12px 16px;
  border-radius:8px;
  font-size:0.78rem;
  margin-bottom:20px;
  display:none;
}

.alert-error.show{display:block;}

.form-group{
  margin-bottom:18px;
}

.form-group label{
  display:block;
  font-size:0.65rem;
  font-weight:600;
  letter-spacing:2px;
  text-transform:uppercase;
  color:var(--text-muted);
  margin-bottom:8px;
}

.input-with-icon{
  position:relative;
  display:flex;
  align-items:center;
}

.input-with-icon i{
  position:absolute;
  left:14px;
  color:var(--text-muted);
  font-size:0.8rem;
}

.form-input{
  width:100%;
  background:var(--surface2);
  border:1px solid var(--border);
  border-radius:8px;
  padding:12px 14px 12px 38px;
  color:var(--text);
  font-family:var(--sans);
  font-size:0.85rem;
  outline:none;
  transition:.2s;
}

.form-input:focus{
  border-color:var(--amber);
}

.form-input::placeholder{
  color:var(--text-muted);
}

.btn-login{
  width:100%;
  background:var(--amber);
  color:#000;
  border:none;
  cursor:pointer;
  font-family:var(--sans);
  font-size:0.75rem;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:2px;
  padding:14px;
  border-radius:8px;
  transition:.2s;
  margin-top:8px;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:10px;
}

.btn-login:hover{
  background:var(--amber-light);
}

.login-footer-text{
  margin-top:24px;
  text-align:center;
  font-size:0.7rem;
  color:var(--text-muted);
}

.login-footer-text a{
  color:var(--amber);
  text-decoration:none;
}

.login-footer-text a:hover{
  color:var(--amber-light);
}

.register-link{
  margin-top:16px;
  text-align:center;
  font-size:0.72rem;
  color:var(--text-muted);
}

.register-link a{
  color:var(--amber);
  text-decoration:none;
}

.register-link a:hover{color:var(--amber-light);}

@media(max-width:900px){
  .login-page{flex-direction:column;width:95%;}
  .login-left{min-height:200px;}
  .login-right{width:100%;border-left:none;border-top:1px solid var(--border);}
}
</style>
</head>
<body>

<div class="login-page">

  <div class="login-left">
    <img src="image/isaw.jpg" alt="Food">
    <div class="login-left-overlay">
      <h2>KUSINA<br>SA<br>KALSADA</h2>
      <p>Admin Portal — Manage your street food empire from here.</p>
    </div>
  </div>

  <div class="login-right">
    <div class="login-box">

      <a href="index.php" class="back-link">
        <i class="fa fa-arrow-left"></i> BACK TO WEBSITE
      </a>

      <div class="logo-mark"><i class="fa fa-utensils"></i></div>
      <h2>WELCOME BACK</h2>
      <p class="sub">Sign in to access the admin dashboard</p>

      <?php if($error): ?>
        <div class="alert-error show">
          <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php">

        <div class="form-group">
          <label>Username</label>
          <div class="input-with-icon">
            <i class="fa fa-user"></i>
            <input type="text" name="username" class="form-input"
                   placeholder="Enter username"
                   value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                   required>
          </div>
        </div>

        <div class="form-group">
          <label>Password</label>
          <div class="input-with-icon">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" class="form-input"
                   placeholder="Enter password" required>
          </div>
        </div>

        <button type="submit" name="login" class="btn-login">
          LOGIN <i class="fa fa-arrow-right"></i>
        </button>

      </form>

      <div class="login-footer-text">
        <a href="index.php">← Back to Website</a>
      </div>

      <div class="register-link">
        No account yet? <a href="register.php">Register Here</a>
      </div>


    </div>
  </div>

</div>

</body>
</html>
