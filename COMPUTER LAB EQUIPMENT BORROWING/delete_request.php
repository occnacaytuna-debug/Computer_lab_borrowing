<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int) ($_POST["id"] ?? 0);

    if ($id > 0) {
        // Prepared DELETE: only the selected record is removed
        $stmt = $conn->prepare("DELETE FROM borrow_requests WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    $conn->close();

    header("Location: borrowing_log.php?msg=" . urlencode("Record deleted."));
    exit;
}

header("Location: borrowing_log.php");
exit;