<?php
$dbOk = false;

// Create connection 
@$db = new mysqli('lamb3rpi.eastus.cloudapp.azure.com', 'root', 'BRla11500', 'EcoTrack'); 

if ($db->connect_error) {
    echo 'Could not connect to the database. Error: ' . $db->connect_errno;
    die();
} else {
    $dbOk = true;
}
?>