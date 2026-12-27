<?php
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: consultation.html");
    exit;
}

$fields = ["name","email","phone","age","gender","goal","weight","height","date"];
$data = [];
$errors = [];

foreach ($fields as $field) {
    $data[$field] = clean($_POST[$field] ?? "");
    if ($data[$field] === "") {
        $errors[] = ucfirst($field) . " is required.";
    }
}

if (!filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}

if (!preg_match('/^[0-9]{10}$/', $_POST["phone"] ?? "")) {
    $errors[] = "Enter a valid 10-digit phone number.";
}

$age = filter_var($_POST["age"] ?? "", FILTER_VALIDATE_INT);
if ($age === false || $age < 16 || $age > 100) {
    $errors[] = "Age must be between 16 and 100.";
}

if (!isset($_POST["consent"])) {
    $errors[] = "Please confirm your information.";
}

if ($errors) {
    http_response_code(400);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="css/style.css"><title>Registration Error</title></head><body><section class="section"><h1>Please correct these details</h1><ul>';

    foreach ($errors as $error) {
        echo '<li>' . clean($error) . '</li>';
    }

    echo '</ul><a class="btn" href="consultation.html">Return to Form</a></section></body></html>';
    exit;
}

$data["requirements"] = clean($_POST["requirements"] ?? "None");
session_start();
$_SESSION["registration"] = $data;

header("Location: confirmation.php");
exit;
?>