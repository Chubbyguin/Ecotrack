<?php
$first_name = "Joe";
$bad_categories = [];
$bad_subjects = [];

$data = [
    "first_name" => $first_name,
    "bad_categories" => $bad_categories,
    "bad_subjects" => $bad_subjects
];

header('Content-Type: application/json');
echo json_encode($data)
?>