<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id          = (int) ($_POST["id"] ?? 0);
    $student_id  = trim($_POST["student-id"] ?? "");
    $equipment   = trim($_POST["equipment-name"] ?? "");
    $quantity_input = $_POST["quantity"] ?? "";
    $quantity = is_string($quantity_input)
        ? filter_var($quantity_input, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
        : false;
    $borrow_date = trim($_POST["borrow-date"] ?? "");

    if ($id <= 0) {
        header("Location: borrowing_log.php");
        exit;
    }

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
        header("Location: edit_request.php?id=$id&error=" . urlencode($error));
        exit;
    }

    $quantity = (int) $quantity;

    // Prepared UPDATE: only the selected record changes
    $stmt = $conn->prepare(
        "UPDATE borrow_requests
         SET student_id = ?, equipment = ?, quantity = ?, borrow_date = ?
         WHERE id = ?"
    );
    $stmt->bind_param("ssisi", $student_id, $equipment, $quantity, $borrow_date, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: borrowing_log.php?msg=" . urlencode("Record updated."));
    exit;
}

header("Location: borrowing_log.php");
exit;