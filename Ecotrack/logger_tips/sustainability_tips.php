<head>
    <title>Sustainability Tips</title>
    <link rel="stylesheet" href="sustainability_tips.css">
    <script type ="text/JavaScript" src="../resources/jquery-3.1.1.min.js"></script>
    <meta charset="UTF-8">
</head>

<h1>Your Sustainability Tips</h1>

<div class="tip-container">
    <h1>First Tip: Fuel Efficiency</h1>
    <h2>Maintain your vehicle regularly to ensure it runs efficiently and emits less pollution.</h2>
    <p>Regular maintenance, such as changing oil, replacing air filters, and checking tire pressure, helps your car operate at its best. An efficiently running vehicle burns less fuel, which reduces harmful emissions and saves money on gas.</p>
    <br>
    <div class="image">
        <img src="tips-images/fuelefficiency.jpg" width="400" height="300">
    </div>
    <p id="more_info">Need more information? We've got you covered:</p>
    <a href="https://climateactionaccelerator.org/solutions/maintain-and-keep-vehicles-longer/">Maintain and Keep Vehicles Longer: Climate Action Accelerator</a>
    <br>
    <a href="https://ieeexplore.ieee.org/abstract/document/6553994">CO2 emissions reduction from proper vehicle maintenance and management system: Institute of Electrical and Electronics Engineers</a>
</div>

<!-- "subject": "fuel_efficiency",
"tip": "Maintain your vehicle regularly to ensure it runs efficiently and emits less pollution.",
"description": "Regular maintenance, such as changing oil, replacing air filters, and checking tire pressure, helps your car operate at its best. An efficiently running vehicle burns less fuel, which reduces harmful emissions and saves money on gas.",
"links": ["Link1", "Link2"] -->

<?php
@ $db = new mysqli('localhost', 'root', '', 'boom');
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
foreach ($categoryScores as $category => $subjects) {
    foreach ($subjects as $subject => $score) {
        if ($score == 0) {
            $badSubjects[] = $subject;
        }
    }
}

$firstElement = $badSubjects[0];
echo $firstElement;
?>