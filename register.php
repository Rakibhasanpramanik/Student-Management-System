<?php
include 'config/database.php';
if(isset($_POST['register'])){
mysqli_query($conn,"INSERT INTO students(name,email,password,student_id,department,semester)
VALUES('{$_POST['name']}','{$_POST['email']}','{$_POST['password']}','{$_POST['student_id']}','{$_POST['department']}','{$_POST['semester']}')");
echo 'Registration Successful';
}
?>
<form method='post'>
<input name='name' placeholder='Name'>
<input name='email' placeholder='Email'>
<input name='password' placeholder='Password'>
<input name='student_id' placeholder='Student ID'>
<input name='department' placeholder='Department'>
<input name='semester' placeholder='Semester'>
<button name='register'>Register</button>
</form>