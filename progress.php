<?php
include 'config/database.php';
if(isset($_POST['add'])){
mysqli_query($conn,"INSERT INTO progress(study_hour,completed_task) VALUES('{$_POST['hour']}','{$_POST['task']}')");
}
?>
<h2>Progress</h2>
<form method='post'>
<input name='hour' placeholder='Study Hour'>
<input name='task' placeholder='Completed Task'>
<button name='add'>Save</button>
</form>