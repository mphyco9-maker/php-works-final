
<!DOCTYPE html>
<html>
<head>
    <title>Student Result</title>
</head>
<body>

<?php

$name = "MD Ali Haider";
$id = "23-50011-1";
$department = "Computer Science and Engineering";

echo "<h2>Student Information</h2>";
echo "<h3>Name: $name</h3>";
echo "<h3>ID: $id</h3>";
echo "<h3>Department: $department</h3>";


$marks = [
    "PHP" => 85,
    "Database" => 78,
    "Networking" => 65,
    "Web Design" => 72,
    "Programming" => 90
];


echo "<h2>Course Marks</h2>";

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Course Name</th><th>Marks</th></tr>";

foreach ($marks as $course => $mark) {
    echo "<tr>";
    echo "<td>$course</td>";
    echo "<td>$mark</td>";
    echo "</tr>";
}

echo "</table>";


function average(array $marks): float {
    return array_sum($marks) / count($marks);
}

$avg = average($marks);

echo "<h3>Average Marks: " . number_format($avg, 2) . "</h3>";


if ($avg >= 80) {
    $grade = "A+";
} elseif ($avg >= 70) {
    $grade = "A";
} elseif ($avg >= 60) {
    $grade = "B";
} elseif ($avg >= 50) {
    $grade = "C";
} else {
    $grade = "F";
}

echo "<h3>Grade: $grade</h3>";

?>

</body>
</html>