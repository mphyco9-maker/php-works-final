<!DOCTYPE html>
<html>
<head>
    <title>Even and Odd Numbers</title>
</head>
<body>

<h2>Number and Type</h2>

<?php
$evenNumbers = [];

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Number</th><th>Type</th></tr>";

for ($i = 1; $i <= 10; $i++) {

    if ($i % 2 == 0) {
        $type = "Even";
        $evenNumbers[] = $i;
    } else {
        $type = "Odd";
    }

    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>$type</td>";
    echo "</tr>";
}

echo "</table>";

$total = 0;

foreach ($evenNumbers as $number) {
    $total += $number;
}

echo "<h3>Total of Even Numbers: $total</h3>";
?>

</body>
</html>