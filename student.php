<?php

$student = [
    "name" => "MD ALI HAIDER",
    "id" => "23-50011-1",
    "dept" => "Computer Science",
    "cgpa" => 3.75
];

echo "Student Name: " . $student["name"] . "<br><br>";
echo "<b>Student Information:</b><br>";

foreach ($student as $key => $value) {
    echo "$key: $value <br>";
}

$student["semester"] = "Fall 2026-27";
$student["cgpa"] = 3.85;

echo "<br><b>Updated Student Information:</b><br>";

foreach ($student as $key => $value) {
    echo "$key: $value <br>";
}

?>
