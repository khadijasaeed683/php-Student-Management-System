<?php
require_once 'config.php';
$title = 'Add Student';
require 'header.php';
?>
<h1>Add Student</h1>
<form action="store.php" method="post">
  <label>Name: <input type="text" name="name" required></label><br>
  <label>Email: <input type="email" name="email" required></label><br>
  <button type="submit">Save</button>
</form>
<?php require 'footer.php'; ?>