<?php
$first_name = "Ryan";

$data = [
    "first_name" => $first_name,
];

header('Content-Type: application/json');
echo json_encode($data)
?>