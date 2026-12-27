
<?php
session_start();

if (!isset($_SESSION["registration"])) {
    header("Location: index.html");
    exit();
}

$data = $_SESSION["registration"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Registration Successful!</h1>

    <p>Your Astronomy Workshop registration has been received.</p>

    <h2>Participant Details</h2>

    <p><strong>Name:</strong> <?= $data["name"] ?></p>
    <p><strong>Email:</strong> <?= $data["email"] ?></p>
    <p><strong>Phone:</strong> <?= $data["phone"] ?></p>
    <p><strong>Age:</strong> <?= $data["age"] ?></p>
    <p><strong>Workshop:</strong> <?= $data["workshop"] ?></p>
    <p><strong>Experience Level:</strong> <?= $data["level"] ?></p>
    <p><strong>Preferred Date:</strong> <?= $data["date"] ?></p>
    <p><strong>Reason:</strong> <?= $data["reason"] ?></p>

    <button onclick="window.location.href='index.html'">
        Register Another Participant
    </button>

</div>

</body>
</html>
