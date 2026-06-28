<?php
include 'config/database.php';
if(isset($_POST['add'])){
mysqli_query($conn,"INSERT INTO assignments(title,deadline,status) VALUES('{$_POST['title']}','{$_POST['deadline']}','Pending')");
}
?>
<h2>Assignments</h2>
<form method='post'>
<input name='title'>
<input type='date' name='deadline'>
<button name='add'>Save</button>
</form>