<!DOCTYPE html>
<html>
<head>
    <title>Calculation App</title>
</head>

<body>

<h1>Calculation App</h1>

<form action="index.php" method="post">

    Input 1:
    <input type="text" name="input1"
    value="<?php if(isset($input1)) echo $input1; ?>">
    <br><br>

    Input 2:
    <input type="text" name="input2"
    value="<?php if(isset($input2)) echo $input2; ?>">
    <br><br>

    <input type="submit" name="area" value="Calculate Area">

    <input type="submit" name="perimeter" value="Calculate Perimeter">

    <input type="submit" name="average" value="Calculate Average">

    <input type="submit" name="bmi" value="Calculate BMI">

    <input type="submit" name="minute" value="Calculate Total Minutes">

    <input type="submit" name="max" value="Find Max Value">

</form>

<br><br>

<h2>
    Result:
    <?php
        if(isset($result))
        {
            echo $result;
        }
    ?>
</h2>

</body>
</html>