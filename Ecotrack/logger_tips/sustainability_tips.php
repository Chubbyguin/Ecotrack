<head>
    <title>Sustainability Tips</title>
    <link rel="stylesheet" href="sustainability_tips.css">
    <script type ="text/JavaScript" src="../resources/jquery-3.1.1.min.js"></script>
    <script type="text/JavaScript" src="tips_controller.js"></script>
    <meta charset="UTF-8">
</head>

<h1>Your Sustainability Tips</h1>

<div class = "total-tip-container"></div>

<!-- <div class="tip-container">
    <h1>First Tip: Fuel Efficiency</h1>
    <h2>Maintain your vehicle regularly to ensure it runs efficiently and emits less pollution.</h2>
    <p>Regular maintenance, such as changing oil, replacing air filters, and checking tire pressure, helps your car operate at its best. An efficiently running vehicle burns less fuel, which reduces harmful emissions and saves money on gas.</p>
    <br>
    <div class="image">
        <img src="tips-images/fuelefficiency.jpg" width="400" height="300">
    </div>
    <div class="more_information_container"></div>
</div> -->

<!-- "subject": "fuel_efficiency",
"tip": "Maintain your vehicle regularly to ensure it runs efficiently and emits less pollution.",
"description": "Regular maintenance, such as changing oil, replacing air filters, and checking tire pressure, helps your car operate at its best. An efficiently running vehicle burns less fuel, which reduces harmful emissions and saves money on gas.",
"links": ["Link1", "Link2"] -->

<?php
@ $db = new mysqli('localhost', 'root', 'Marvin0101@', 'ecotrack');
$query = "SELECT category_scores FROM users WHERE username = 'johndoe'";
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