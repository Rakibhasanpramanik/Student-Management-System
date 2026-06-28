<?php
include 'config/database.php';
if(isset($_POST['add'])){
mysqli_query($conn,"INSERT INTO notes(title,description) VALUES('{$_POST['title']}','{$_POST['description']}')");
}
?>
<h2>Notes</h2>
<form method='post'>
<input name='title'>
<textarea name='description'></textarea>
<button name='add'>Save</button>
</form>