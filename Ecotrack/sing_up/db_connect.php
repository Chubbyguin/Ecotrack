<?php
$dbOk = false;

// Create connection 
@$db = new mysqli('localhost', 'root', 'Alesio1016--', 'EcoTrack'); 

if ($db->connect_error) {
    echo 'Could not connect to the database. Error: ' . $db->connect_errno;
    die();
} else {
    $dbOk = true;
}
?>