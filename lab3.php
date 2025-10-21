<?php
header('Content-Type: application/json');

$userProfile = [
    "id" => 23151338,
    "name" => "Christian",
    "email" => "christian@gmail.com",
    "status" => "active"
];

echo json_encode($userProfile);
?>