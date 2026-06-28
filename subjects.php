<?php
include 'config/database.php';
if(isset($_POST['add'])){
mysqli_query($conn,"INSERT INTO subjects(subject_name,teacher) VALUES('{$_POST['subject']}','{$_POST['teacher']}')");
}
?>
<h2>Subjects</h2>
<form method='post'>
<input name='subject' placeholder='Subject'>
<input name='teacher' placeholder='Teacher'>
<button name='add'>Add</button>
</form>