<?php
session_start();

if (!isset($_SESSION["registration"])) {
    header("Location: consultation.html");
    exit;
}

$d = $_SESSION["registration"];

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Registration Confirmed | FitLife</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header">
<a class="logo" href="index.html">FIT<span>LIFE.</span></a>
<nav><a href="index.html">Home</a><a href="services.html">Services</a></nav>
</header>
<section class="section">
<div class="card">
<h1>Registration Successful!</h1>
<p>Thank you, <?=h($d["name"])?>. Your fitness consultation request has been received.</p>
<h2>Your Submitted Details</h2>
<div class="table-wrap"><table>
<?php
$labels = [
"name"=>"Full Name",
"email"=>"Email",
"phone"=>"Phone",
"age"=>"Age",
"gender"=>"Gender",
"goal"=>"Fitness Goal",
"weight"=>"Weight (kg)",
"height"=>"Height (cm)",
"date"=>"Consultation Date",
"requirements"=>"Additional Requirements"
];

foreach ($labels as $key=>$label) {
    echo "<tr><th>" . h($label) . "</th><td>" . h($d[$key]) . "</td></tr>";
}
?>
</table></div>
<a class="btn" href="index.html">Back to Home</a>
</div>
</section>
<footer class="footer">
<h2>FIT<span>LIFE.</span></h2>
<p>Thank you for choosing FitLife.</p>
</footer>
</body>
</html>