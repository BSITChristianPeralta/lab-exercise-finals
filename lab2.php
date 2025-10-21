<?php
$jsonString = '{"name":"Christian","age":21,"email":"Christian@gmail.com"}';

$object = json_decode($jsonString);

$array = json_decode($jsonString, true);

echo "Object: " . $object->name . "<br>";
echo "Array: " . $array['email'];
?>