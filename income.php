
<!DOCTYPE html>
<html>
<head>
    <title>Income Tax Calculator</title>
</head>
<body>

<h2>Income Tax Calculator</h2>

<form method="post">

    Annual Income:
    <input type="number" name="income">

    <br><br>

    <input type="submit" value="Calculate">

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $income = $_POST['income'];

    if ($income <= 250000)
    {
        $tax = 0;
    }
    elseif ($income <= 500000)
    {
        $tax = $income * 5 / 100;
    }
    elseif ($income <= 1000000)
    {
        $tax = $income * 20 / 100;
    }
    else
    {
        $tax = $income * 30 / 100;
    }

    echo "Annual Income: ₹" . $income . "<br>";
    echo "Calculated Tax: ₹" . $tax;
}

?>

</body>
</html>