<?php
session_start();

if (!isset($_SESSION["registration"])) {
    header("Location: registration.html");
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
<title>Registration Confirmed | COSMOS</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header">
<a href="index.html" class="logo">COS<span>MOS.</span></a>
<nav><a href="index.html">Home</a><a href="explore.html">Explore Space</a><a href="workshops.html">Workshops</a></nav>
</header>
<section class="section">
<div class="card">
<h1>Registration Successful!</h1>
<p>Thank you, <?=h($d["name"])?>. Your astronomy workshop registration has been received.</p>
<h2>Your Submitted Details</h2>
<div class="table-wrap"><table>
<?php
$labels = [
"name"=>"Full Name",
"email"=>"Email Address",
"phone"=>"Mobile Number",
"age"=>"Age",
"gender"=>"Gender",
"workshop"=>"Selected Workshop",
"experience"=>"Experience Level",
"date"=>"Preferred Date",
"requirements"=>"Additional Requirements"
];

foreach ($labels as $key=>$label) {
    echo "<tr><th>" . h($label) . "</th><td>" . h($d[$key]) . "</td></tr>";
}
?>
<tr><th>Areas of Interest</th><td><?=h(implode(", ", $d["interests"]))?></td></tr>
</table></div>
<a class="btn" href="index.html">Back to Home</a>
</div>
</section>
<footer class="footer"><h2>COS<span>MOS.</span></h2><p>Explore the universe. Discover the extraordinary.</p></footer>
</body></html>