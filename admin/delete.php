<?php
ob_start();
session_start();
if(empty($_SESSION['admin_logged_in'])){
    header("Location: ../login.php");
    exit;
}

require_once "../conn.php";
$admin = $_SESSION['admin_user'] ?? 'admin';

$type = $_GET['type'] ?? '';
$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$map = [
    'menu'  => ['table'=>'menu_items','pk'=>'id','back'=>'menu',  'label'=>'name'],
    'users' => ['table'=>'users',     'pk'=>'id','back'=>'users', 'label'=>'username'],
];

if(!isset($map[$type]) || $id < 1){
    header("Location: dashboard.php");
    exit;
}

$table = $map[$type]['table'];
$pk    = $map[$type]['pk'];
$back  = $map[$type]['back'];
$label = $map[$type]['label'];

$check = mysqli_query($conn,"SELECT * FROM `$table` WHERE `$pk`=$id");

if(!$check || mysqli_num_rows($check) === 0){
    header("Location: dashboard.php?page=$back&msg=".urlencode("Item not found."));
    exit;
}

$row  = mysqli_fetch_assoc($check);
$name = $row[$label] ?? 'item';

if(mysqli_query($conn,"DELETE FROM `$table` WHERE `$pk`=$id")){
    $ip  = mysqli_real_escape_string($conn, $_SERVER['REMOTE_ADDR'] ?? '');
    $usr = mysqli_real_escape_string($conn, $admin);
    $nm  = mysqli_real_escape_string($conn, $name);
    mysqli_query($conn,"INSERT INTO admin_logs (user,action,detail,ip) VALUES ('$usr','DELETE','Deleted from $table: $nm','$ip')");
    header("Location: dashboard.php?page=$back&msg=".urlencode("\"$name\" deleted successfully."));
    exit;
} else {
    header("Location: dashboard.php?page=$back&msg=".urlencode("Delete failed: ".mysqli_error($conn)));
    exit;
}
?>
