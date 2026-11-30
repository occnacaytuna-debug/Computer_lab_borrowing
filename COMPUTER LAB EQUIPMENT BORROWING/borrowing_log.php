<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrowing Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eef2ff 0%, #f8f9fa 100%); min-height: 100vh; }
        .card { border: none; border-radius: 1rem; }
        .log-table thead th {
            background: #f1f3f5;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
            padding: 1rem;
        }
        .log-table tbody td { vertical-align: middle; padding: .9rem 1rem; }
        .log-table tbody tr:hover { background-color: #f8f9ff; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="borrowing_log.php">
                <i class="bi bi-box-seam me-2"></i>Equipment Lending
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Borrowing Log</h2>
                <p class="text-muted mb-0">All equipment borrow requests.</p>
            </div>
            <!-- Add button above the table -->
            <a href="borrow.php" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Add
            </a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <div class="card shadow-lg">
            <div class="table-responsive">
                <table class="table log-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Equipment Name</th>
                            <th class="text-center">Quantity</th>
                            <th>Borrow Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $result = $conn->query("SELECT * FROM borrow_requests ORDER BY id ASC");

                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $id = (int) $row["id"];
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row["student_id"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($row["equipment"]) . "</td>";
                                    echo "<td class='text-center'>" . (int) $row["quantity"] . "</td>";
                                    echo "<td>" . htmlspecialchars($row["borrow_date"]) . "</td>";
                                    echo "<td class='text-center'>";
                                    // Edit button -> edit_request.php?id=...
                                    echo "<a href='edit_request.php?id=$id' class='btn btn-sm btn-outline-primary me-1'>
                                            <i class='bi bi-pencil-square me-1'></i>Edit</a>";
                                    // Delete button -> confirm, then POST id to delete_request.php
                                    echo "<form action='delete_request.php' method='POST' class='d-inline'
                                                onsubmit=\"return confirm('Are you sure you want to delete this record?');\">
                                            <input type='hidden' name='id' value='$id'>
                                            <button type='submit' class='btn btn-sm btn-outline-danger'>
                                                <i class='bi bi-trash me-1'></i>Delete</button>
                                          </form>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center py-5 text-muted'>No records found</td></tr>";
                            }

                            $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>