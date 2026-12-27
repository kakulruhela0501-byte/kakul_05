
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $phone = htmlspecialchars(trim($_POST["phone"]));
    $age = (int) $_POST["age"];
    $workshop = htmlspecialchars($_POST["workshop"]);
    $level = htmlspecialchars($_POST["level"]);
    $date = htmlspecialchars($_POST["date"]);
    $reason = htmlspecialchars(trim($_POST["reason"]));

    if (
        empty($name) || empty($email) || empty($phone) ||
        empty($workshop) || empty($level) || empty($date) ||
        empty($reason) || $age < 10 || $age > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone)
    ) {
        die("Invalid form data. Please go back and check your entries.");
    }

    $_SESSION["registration"] = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "age" => $age,
        "workshop" => $workshop,
        "level" => $level,
        "date" => $date,
        "reason" => $reason
    ];

    header("Location: confirmation.php");
    exit();

} else {
    header("Location: index.html");
    exit();
}
?>
