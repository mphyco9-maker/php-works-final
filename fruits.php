<?php
$fruits = ["Mango", "Banana", "Apple"];

echo "First fruit: " . $fruits[0] . "<br>";
echo "Number of fruits: " . count($fruits) . "<br>";

$fruits[] = "Orange";

echo "Last fruit: " . $fruits[3] . "<br>";

$fruits[1] = "Guava";

echo "<pre>";
var_dump($fruits);
echo "</pre>";
?>
