<?php
$name = $_POST['name'] ?: 'Guest';
$age = (int) ($_POST['age'] ?? 0);
echo "Hello, " .$name;
echo '<a href="sup.HTML"><br>Enter another name</a>';
?>
