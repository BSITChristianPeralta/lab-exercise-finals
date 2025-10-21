<?php
$student = [
    "name" => "Christian",
    "age" => 21,
    "course" => "IT"
];

$jsonString = json_encode($student);

echo $jsonString;
?>