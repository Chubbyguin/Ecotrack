<?php
header('Content-Type: application/json');

@$db = new mysqli('localhost', 'root', '', 'boom');
// WE CANT CONNECT TO THIS IN WEB SERVER BECAUSE OF THIS ^^^^^^ DB!!!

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