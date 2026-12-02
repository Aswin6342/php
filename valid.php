
<!DOCTYPE html>
<html>
<head>
    <title>PHP Form Validation</title>
</head>
<body>

<h2>Registration Form</h2>

<form method="POST" action="">

    Name:
    <input type="text" name="name">
    <br><br>

    Email:
    <input type="text" name="email">
    <br><br>

    Mobile:
    <input type="text" name="mobile">
    <br><br>

    Password:
    <input type="password" name="password">
    <br><br>

    <input type="submit" name="submit" value="Register">

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    $valid = true;

    if ($name == "")
    {
        echo "Name is required<br>";
        $valid = false;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $name))
    {
        echo "Enter a valid name<br>";
        $valid = false;
    }

    if ($email == "")
    {
        echo "Email is required<br>";
        $valid = false;
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        echo "Enter a valid email<br>";
        $valid = false;
    }

    if ($mobile == "")
    {
        echo "Mobile number is required<br>";
        $valid = false;
    }
    elseif (!preg_match("/^[0-9]{10}$/", $mobile))
    {
        echo "Enter a valid 10 digit mobile number<br>";
        $valid = false;
    }

    if ($password == "")
    {
        echo "Password is required<br>";
        $valid = false;
    }
    elseif (!preg_match("/^[a-zA-Z0-9@$#]{6}$/", $password))
    {
        echo "Password must contain 6 characters<br>";
        $valid = false;
    }

    if ($valid == true)
    {
        echo "<h3>Registration Successful!</h3>";
    }
}

?>

</body>
</html>