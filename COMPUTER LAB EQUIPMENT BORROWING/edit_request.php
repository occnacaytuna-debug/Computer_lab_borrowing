<?php
require 'config.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: borrowing_log.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, student_id, equipment, quantity, borrow_date FROM borrow_requests WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

if (!$row) {
    header("Location: borrowing_log.php?msg=" . urlencode("Record not found."));
    exit;
}

$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Request</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(135deg, #eef2ff 0%, #f8f9fa 100%); min-height: 100vh; }
    .card { border: none; border-radius: 1rem; }
    .form-control, .input-group-text { border-radius: .5rem; }
    .input-group-text { background: #f1f3f5; }
    .icon-badge { width: 56px; height: 56px; }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-semibold" href="borrowing_log.php">
        <i class="bi bi-box-seam me-2"></i>Equipment Lending
      </a>
      <a href="borrowing_log.php" class="btn btn-light btn-sm">
        <i class="bi bi-list-ul me-1"></i>View Log
      </a>
    </div>
  </nav>

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card shadow-lg">
          <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
              <div class="icon-badge rounded-circle bg-warning bg-opacity-25 text-warning d-inline-flex align-items-center justify-content-center mb-3">
                <i class="bi bi-pencil-square fs-3"></i>
              </div>
              <h2 class="fw-bold mb-1">Edit Request</h2>
              <p class="text-muted mb-0">Update the details of this borrow request.</p>
            </div>

            <?php if ($error !== ''): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="update_request.php" method="POST">
              <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

              <div class="mb-3">
                <label for="student_id" class="form-label fw-semibold">Student ID</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                  <input type="text" class="form-control" name="student-id" id="student_id"
                         maxlength="20" value="<?= htmlspecialchars($row['student_id']) ?>" required>
                </div>
              </div>

              <div class="mb-3">
                <label for="equipment-name" class="form-label fw-semibold">Equipment Name</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-tools"></i></span>
                  <input type="text" class="form-control" name="equipment-name" id="equipment-name"
                         maxlength="100" value="<?= htmlspecialchars($row['equipment']) ?>" required>
                </div>
              </div>

              <div class="row g-3 mb-4">
                <div class="col-sm-5">
                  <label for="quantity" class="form-label fw-semibold">Quantity</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-123"></i></span>
                    <input type="number" class="form-control" name="quantity" id="quantity" min="1"
                           value="<?= (int) $row['quantity'] ?>" required>
                  </div>
                </div>
                <div class="col-sm-7">
                  <label for="borrow-date" class="form-label fw-semibold">Borrow Date</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                    <input type="date" class="form-control" name="borrow-date" id="borrow-date"
                           value="<?= htmlspecialchars($row['borrow_date']) ?>" required>
                  </div>
                </div>
              </div>

              <div class="d-flex gap-2">
                <a href="borrowing_log.php" class="btn btn-outline-secondary btn-lg w-50">Cancel</a>
                <button type="submit" class="btn btn-primary btn-lg w-50 fw-semibold">
                  <i class="bi bi-save me-2"></i>Save
                </button>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>