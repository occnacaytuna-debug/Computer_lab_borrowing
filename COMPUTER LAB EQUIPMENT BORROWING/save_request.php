<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id  = trim($_POST["student-id"] ?? "");
    $equipment   = trim($_POST["equipment-name"] ?? "");
    $quantity_input = $_POST["quantity"] ?? "";
    $quantity = is_string($quantity_input)
        ? filter_var($quantity_input, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
        : false;
    $borrow_date = trim($_POST["borrow-date"] ?? "");

    // Validation
    $d = DateTime::createFromFormat('Y-m-d', $borrow_date);
    $validDate = $d && $d->format('Y-m-d') === $borrow_date;

    $error = "";
    if ($student_id === "" || $equipment === "" || $quantity_input === "" || $borrow_date === "") {
        $error = "All fields are required.";
    } elseif ($quantity === false) {
        $error = "Quantity must be a positive whole number.";
    } elseif (!$validDate) {
        $error = "Please enter a valid borrow date.";
    } elseif (mb_strlen($student_id) > 20 || mb_strlen($equipment) > 100) {
        $error = "Student ID (max 20) or Equipment Name (max 100) is too long.";
    }

    if ($error !== "") {
        header("Location: borrow.php?error=" . urlencode($error));
        exit;
    }

    $quantity = (int) $quantity;

    $stmt = $conn->prepare(
        "INSERT INTO borrow_requests (student_id, equipment, quantity, borrow_date)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssis", $student_id, $equipment, $quantity, $borrow_date);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: borrowing_log.php");
    exit;
}

// If someone opens this page directly without submitting the form
header("Location: borrow.php");
exit;