<head>
    <title>Sustainability Tips</title>
    <link rel="stylesheet" href="sustainability_tips.css">
    <script type ="text/JavaScript" src="../resources/jquery-3.1.1.min.js"></script>
    <script type="text/JavaScript" src="tips_controller.js"></script>
    <meta charset="UTF-8">
</head>

<h1>Your Sustainability Tips</h1>

<div class= "no-tip-container"></div>

<div class = "total-tip-container">
    <div class="tip-container-1"></div>
    <div class="tip-container-2"></div>
    <div class="tip-container-3"></div>
</div>

<?php
session_start();
@$db = new mysqli('varugrrpi.eastus.cloudapp.azure.com', 'root', 'Marvin0101@', 'ecotrack');
$emailSel = $_SESSION['email'];
$query = 'SELECT category_scores FROM users WHERE email="' . $emailSel . '"';
$result = $db->query($query);

if ($result === false) {
    // Query failed - check for database errors
    die("Query error: " . $db->error);
}

if ($result->num_rows === 0) {
    // No matching record found
    die("No user found with that username");
}

$record = $result->fetch_assoc();

$badSubjects = [];
$categoryScores = json_decode($record['category_scores'], true);

// Iterate through the categories and subjects
$allLowScores = [];
foreach ($categoryScores as $category => $subjects) {
    foreach ($subjects as $subject => $score) {
        if ($score < 0) {
            $allLowScores[$subject] = $score;
        }
    }
}

asort($allLowScores);
$lowestScores = array_slice($allLowScores, 0, 3, true);

foreach($lowestScores as $subject => $score){
    $badSubjects[] = $subject; 
}

echo "<script>
    const badSubjects = " . json_encode($badSubjects) . ";
</script>";
?>