<?php
session_start();
include 'config/database.php';
if(isset($_POST['login'])){
$r=mysqli_query($conn,"SELECT * FROM students WHERE email='{$_POST['email']}' AND password='{$_POST['password']}'");
if(mysqli_num_rows($r)){
$_SESSION['user']=1;
header('location:dashboard.php');
}else echo 'Invalid Login';
}
?>
<form method='post'>
<input name='email' placeholder='Email'>
<input name='password' placeholder='Password'>
<button name='login'>Login</button>
</form>