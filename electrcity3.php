<!DOCTYPE html>

<html>

<head>

    <title>Electricity Bill</title>

</head>

<body>

 

<h2>Electricity Bill Calculator</h2>

 

<form method="post">

    Enter Consumer Name:

    <input type="text" name="name" required><br><br>

 

    Enter Units Consumed:

    <input type="number" name="units" min="0" required><br><br>

 

    <input type="submit" name="submit" value="Calculate Bill">

</form>

 

<?php

if(isset($_POST['submit']))

{

    $name = htmlspecialchars($_POST['name']);

    $units = (float)$_POST['units'];

    $bill = 0;

 

    if($units <= 100)

    {

        $bill = $units * 3;

    }

    else if($units <= 200)

    {

        $bill = (100 * 3) + (($units - 100) * 5);

    }

    else if($units <= 300)

    {

        $bill = (100 * 3) + (100 * 5) + (($units - 200) * 7);

    }

    else

    {

        $bill = (100 * 3) + (100 * 5) +

                (100 * 7) + (($units - 300) * 10);

    }

 

    echo "<h3>Electricity Bill Details</h3>";

    echo "Consumer Name: $name <br>";

    echo "Units Consumed: $units <br>";

    echo "Total Electricity Bill: Rs. " . number_format($bill, 2);

}

?>

 

</body>

</html>
