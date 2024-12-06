<?php
header('Content-Type: application/json');

$questionsArr = $_POST['questionsArr']; 
$responseMap = $_POST['responseMap'];

if($questionsArr && $responseMap){
    echo json_encode([
        "status" => "success",
        "message" => "Data received",
        "questions" => $questionsArr,
        "responses" => $responseMap
    ]);
}
else {
    echo json_encode([
        "status" => "error",
        "message" => "Missing data"
    ]);
}
?>