
<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill</title>
</head>
<body>

<h2>Electricity Bill Calculation</h2>

<table border="1" >
  <tr>
  <th>Units</th>
  <th>Bill Calculation</th>
  </tr>

 <tr>
  <td>Below 100</td>
  <td>Rs. 1.5/unit</td>
 </tr>
   <tr>
        <td>101 - 200</td>
   <td>first100*1.5+bunit*2.5</td>
 </tr>

 <tr>
 <td>150 - 200</td>
 <td>200 + 50 * 0.50 + bunit * 0.75</td> </tr>

<tr>
 <td>Above 200</td>
  <td>200 + 50 * 0.50 + 50 * 0.75 + bunits  * 1.00</td>
 </tr>
</table>

<br>

<form method="post" action="">

Name: <input type="text" name="name"><br><br>

Units: <input type="number" name="units"><br><br>
<button type="submit">Calculate</button>

</form>
<?php
if($_SERVER['REQUEST_METHOD']=='POST')
{
$name = $_POST['name'];
$units = (int)$_POST['units'];
 echo "<br>Name: ".$name;
if($units <=100)
{
 $bill = $units*1.50;
}

elseif($units <=200)
 {
   $bill = 100*1.5 + ($units - 100) * 2.5;
  }

  elseif($units <= 300)
  {
   $bill = 100*1.5 + 100*2.5 + 
($units - 200) * 4;
  }

else
  {
$bill =  100*1.5+ 100 * 2.50 + 
                100 * 4 + 
                ($units - 300) * 5.00;
    }

 echo "<br>Units: ".$units;
 echo "<br>Electricity Bill: Rs. ".$bill;
}

?>

</body>
</html>
