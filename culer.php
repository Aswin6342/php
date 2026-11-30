<html>
<body>
<form method=get" action="">
Name:<input name="name">
<button type="submit">send</button>
</form>
<?php
$name=$_GET['name']?? 'guest';
echo "Hola culer  " .htmlspecialchars($name);
?>
</body>
</html>