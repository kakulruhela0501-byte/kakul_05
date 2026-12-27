cat > process.php <<'EOF'
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $age = filter_var($_POST["age"] ?? "", FILTER_VALIDATE_INT);
    $goal = trim($_POST["goal"] ?? "");
    $date = trim($_POST["date"] ?? "");
    $details = trim($_POST["details"] ?? "");

    if (
        strlen($name) < 3 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone) ||
        $age === false || $age < 10 || $age > 100 ||
        empty($goal) || empty($date)
    ) {
        die("Invalid details. Please go back and try again.");
    }

    $_SESSION["registration"] = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "age" => $age,
        "goal" => $goal,
        "date" => $date,
        "details" => $details
    ];

    header("Location: confirmation.php");
    exit;
}
?>
EOF