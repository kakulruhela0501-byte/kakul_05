<?php
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registration.html");
    exit;
}

$fields = ["name","email","phone","age","gender","workshop","experience","date"];
$data = [];
$errors = [];

foreach ($fields as $field) {
    $data[$field] = clean($_POST[$field] ?? "");
    if ($data[$field] === "") {
        $errors[] = ucfirst($field) . " is required.";
    }
}

if (!filter_var($_POST["email"] ?? "", FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match('/^[0-9]{10}$/', $_POST["phone"] ?? "")) {
    $errors[] = "Please enter a valid 10-digit mobile number.";
}

$age = filter_var($_POST["age"] ?? "", FILTER_VALIDATE_INT);
if ($age === false || $age < 10 || $age > 100) {
    $errors[] = "Age must be between 10 and 100.";
}

$allowedWorkshops = ["Introduction to Astronomy","Solar System Exploration","Stargazing Workshop"];
if (!in_array($_POST["workshop"] ?? "", $allowedWorkshops, true)) {
    $errors[] = "Please select a valid workshop.";
}

$allowedExperience = ["Beginner","Intermediate","Advanced"];
if (!in_array($_POST["experience"] ?? "", $allowedExperience, true)) {
    $errors[] = "Please select a valid experience level.";
}

if (!isset($_POST["consent"])) {
    $errors[] = "Please confirm your information.";
}

$interests = $_POST["interests"] ?? [];
$allowedInterests = ["Planets","Stars and Galaxies","Space Missions","Telescopes and Stargazing"];
if (!is_array($interests)) {
    $interests = [];
}
$interests = array_values(array_intersect($interests, $allowedInterests));
if (count($interests) === 0) {
    $errors[] = "Please select at least one area of interest.";
}

if ($errors) {
    http_response_code(400);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="css/style.css"><title>Registration Error</title></head><body><section class="section"><h1>Please correct these details</h1><ul>';
    foreach ($errors as $error) {
        echo '<li>' . clean($error) . '</li>';
    }
    echo '</ul><a class="btn" href="registration.html">Return to Form</a></section></body></html>';
    exit;
}

$data["interests"] = $interests;
$data["requirements"] = clean($_POST["requirements"] ?? "None");

session_start();
$_SESSION["registration"] = $data;

header("Location: confirmation.php");
exit;
?>