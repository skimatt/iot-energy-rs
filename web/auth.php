<?php
session_start();
include "koneksi.php";

$user = $_POST['user'];
$pass = $_POST['pass'];

$q = mysqli_query($conn,
  "SELECT * FROM users 
   WHERE username='$user' 
   AND password=MD5('$pass')"
);

if(mysqli_num_rows($q) > 0){
  $_SESSION['login'] = true;
  $_SESSION['user'] = $user;
  header("Location: dashboard.php");
  exit;
}else{
  header("Location: login.php?error=1");
  exit;
}
