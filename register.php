<?php
ob_start();
session_start();
require_once "conn.php";

$error = "";

if(isset($_POST['register'])){

    $fname    = mysqli_real_escape_string($conn, trim($_POST['fname']));
    $lname    = mysqli_real_escape_string($conn, trim($_POST['lname']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);

    if(empty($fname) || empty($lname) || empty($username) || empty($password) || empty($confirm)){
        $error = "Please fill in all required fields.";
    } elseif($password != $confirm){
        $error = "Passwords do not match.";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if(mysqli_num_rows($check) > 0){
            $error = "Username already exists.";
        } else {
            $hashed = hash('sha256', $password);
            $sql = "INSERT INTO users (username,password,fname,lname) VALUES ('$username','$hashed','$fname','$lname')";
            if(mysqli_query($conn, $sql)){
                header("Location: login.php");
                exit;
            } else {
                $error = "Registration failed. Please try again.";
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
<title>Register — Kusina sa Kalsada</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&family=Bebas+Neue&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root{
  --bg:#0d0b09;--surface:#161210;--surface2:#1f1a16;
  --border:rgba(255,255,255,0.06);
  --amber:#e8a045;--amber-light:#f5c57a;--amber-dark:#b8742a;
  --cream:#f2ead8;--text:#e8dfc8;--text-muted:#8a7d68;
  --serif:'Cormorant Garamond',serif;--sans:'DM Sans',sans-serif;
  --display:'Bebas Neue',sans-serif;--radius:12px;
}

*{margin:0;padding:0;box-sizing:border-box;}

body{
  font-family:var(--sans);background:var(--bg);color:var(--text);
  min-height:100vh;display:flex;justify-content:center;align-items:center;
  padding:20px;
}

body::before{
  content:'';position:fixed;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  pointer-events:none;z-index:9999;opacity:0.5;
}

.register-page{
  display:flex;width:900px;min-height:540px;
  border-radius:var(--radius);overflow:hidden;
  border:1px solid var(--border);box-shadow:0 20px 60px rgba(0,0,0,.5);
}

.register-left{flex:1;position:relative;overflow:hidden;}
.register-left img{width:100%;height:100%;object-fit:cover;filter:brightness(0.35);}
.register-left-overlay{
  position:absolute;inset:0;display:flex;flex-direction:column;
  justify-content:flex-end;padding:40px;
  background:linear-gradient(to top, rgba(13,11,9,.9) 0%, transparent 60%);
}
.register-left-overlay h2{
  font-family:var(--display);font-size:3rem;letter-spacing:4px;
  color:var(--amber);line-height:1;margin-bottom:10px;
}
.register-left-overlay p{font-size:0.78rem;color:var(--text-muted);letter-spacing:1px;}

.register-right{
  width:400px;background:var(--surface);
  display:flex;align-items:flex-start;justify-content:center;
  padding:40px 36px;border-left:1px solid var(--border);
  overflow-y:auto;
}

.register-box{width:100%;}

.logo-mark{
  width:44px;height:44px;background:rgba(232,160,69,0.1);
  border:1px solid rgba(232,160,69,0.25);border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  font-size:1rem;color:var(--amber);margin-bottom:20px;
}

.register-box h2{font-family:var(--display);font-size:1.7rem;letter-spacing:3px;color:var(--cream);margin-bottom:6px;}
.register-box .sub{font-size:0.7rem;color:var(--text-muted);letter-spacing:1px;margin-bottom:28px;}

.back-link{display:inline-flex;align-items:center;gap:8px;font-size:0.7rem;color:var(--text-muted);letter-spacing:1px;text-decoration:none;margin-bottom:24px;transition:.2s;}
.back-link:hover{color:var(--amber);}

.alert-error{
  background:rgba(201,75,53,0.12);border:1px solid rgba(201,75,53,0.25);
  color:#f08070;padding:12px 16px;border-radius:8px;font-size:0.78rem;margin-bottom:18px;
}

.form-group{margin-bottom:14px;}
.form-group label{display:block;font-size:0.62rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:7px;}

.input-with-icon{position:relative;display:flex;align-items:center;}
.input-with-icon i{position:absolute;left:13px;color:var(--text-muted);font-size:0.78rem;}

.form-input{
  width:100%;background:var(--surface2);border:1px solid var(--border);
  border-radius:8px;padding:11px 13px 11px 36px;
  color:var(--text);font-family:var(--sans);font-size:0.83rem;
  outline:none;transition:.2s;
}
.form-input:focus{border-color:var(--amber);}
.form-input::placeholder{color:var(--text-muted);}

.name-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}

.btn-register{
  width:100%;background:var(--amber);color:#000;border:none;cursor:pointer;
  font-family:var(--sans);font-size:0.73rem;font-weight:700;
  text-transform:uppercase;letter-spacing:2px;padding:13px;
  border-radius:8px;transition:.2s;margin-top:8px;
  display:flex;align-items:center;justify-content:center;gap:10px;
}
.btn-register:hover{background:var(--amber-light);}

.login-link{margin-top:20px;text-align:center;font-size:0.7rem;color:var(--text-muted);}
.login-link a{color:var(--amber);text-decoration:none;}
.login-link a:hover{color:var(--amber-light);}

@media(max-width:900px){
  .register-page{flex-direction:column;width:95%;}
  .register-left{min-height:180px;}
  .register-right{width:100%;border-left:none;border-top:1px solid var(--border);}
  .name-row{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<div class="register-page">

  <div class="register-left">
    <img src="image/tusok.jpg" alt="Food">
    <div class="register-left-overlay">
      <h2>JOIN<br>KUSINA</h2>
      <p>Create your admin account today.</p>
    </div>
  </div>

  <div class="register-right">
    <div class="register-box">

      <a href="index.php" class="back-link">
        <i class="fa fa-arrow-left"></i> BACK TO WEBSITE
      </a>

      <div class="logo-mark"><i class="fa fa-utensils"></i></div>
      <h2>REGISTER</h2>
      <p class="sub">Create your Kusina sa Kalsada admin account</p>

      <?php if($error): ?>
        <div class="alert-error">
          <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="register.php">

        <div class="form-group">
          <label>Username *</label>
          <div class="input-with-icon">
            <i class="fa fa-user"></i>
            <input type="text" name="username" class="form-input"
                   placeholder="Enter username"
                   value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                   required>
          </div>
        </div>

        <div class="form-group">
          <label>Password *</label>
          <div class="input-with-icon">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" class="form-input" placeholder="Enter password" required>
          </div>
        </div>

        <div class="form-group">
          <label>Confirm Password *</label>
          <div class="input-with-icon">
            <i class="fa fa-lock"></i>
            <input type="password" name="confirm_password" class="form-input" placeholder="Confirm password" required>
          </div>
        </div>

        <div class="name-row">
          <div class="form-group">
            <label>First Name *</label>
            <div class="input-with-icon">
              <i class="fa fa-id-card"></i>
              <input type="text" name="fname" class="form-input" placeholder="First name"
                     value="<?php echo htmlspecialchars($_POST['fname'] ?? ''); ?>" required>
            </div>
          </div>
          <div class="form-group">
            <label>Last Name *</label>
            <div class="input-with-icon">
              <i class="fa fa-id-card"></i>
              <input type="text" name="lname" class="form-input" placeholder="Last name"
                     value="<?php echo htmlspecialchars($_POST['lname'] ?? ''); ?>" required>
            </div>
          </div>
        </div>

        <button type="submit" name="register" class="btn-register">
          <i class="fa fa-user-plus"></i> CREATE ACCOUNT
        </button>

      </form>

      <div class="login-link">
        Already have an account? <a href="login.php">Login Here</a>
      </div>

    </div>
  </div>

</div>

</body>
</html>
