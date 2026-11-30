<?php

$mark = 85;

if ($mark >= 80) {
    $grade = "A+";
} elseif ($mark >= 70) {
    $grade = "A";
} elseif ($mark >= 60) {
    $grade = "B";
} elseif ($mark >= 50) {
    $grade = "C";
} else {
    $grade = "F";
}

echo "Mark: $mark <br>";
echo "Grade: $grade";

?>
