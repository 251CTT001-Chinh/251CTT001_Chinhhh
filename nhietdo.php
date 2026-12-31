<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $celsius= 37;
        $Fahrenheit = $celsius *9/5 + 32;
        $kelvin = $celsius + 273.15;
        echo "Celsius: ". $celsius . "<br>";
        echo "Fahrenheit: " . $Fahrenheit . "<br>";
        echo "Kelvin: " . $kelvin . "<br>";
?>
</body>
</html>
