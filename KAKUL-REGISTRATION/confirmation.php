cat > confirmation.php <<'EOF'
<?php
session_start();

if (!isset($_SESSION["registration"])) {
    header("Location: index.html");
    exit;
}

$data = $_SESSION["registration"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Registration Successful!</h1>
    <h2>FitLife Consultation Details</h2>

    <p><b>Name:</b> <?= htmlspecialchars($data["name"]) ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($data["email"]) ?></p>
    <p><b>Phone:</b> <?= htmlspecialchars($data["phone"]) ?></p>
    <p><b>Age:</b> <?= htmlspecialchars((string)$data["age"]) ?></p>
    <p><b>Fitness Goal:</b> <?= htmlspecialchars($data["goal"]) ?></p>
    <p><b>Consultation Date:</b> <?= htmlspecialchars($data["date"]) ?></p>
    <p><b>Additional Details:</b> <?= htmlspecialchars($data["details"]) ?></p>

    <a href="index.html">Register Another Person</a>
</div>

</body>
</html>
EOF