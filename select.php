<?php
include 'db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$result = $conn->query("SELECT * FROM students");
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM students");
$totalRow = $totalResult->fetch_assoc();
$totalStudents = $totalRow['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --color-primary: #19183B;
            --color-secondary: #708993;
            --color-accent: #A1C2BD;
            --color-bg: #E7F2EF;
            --gradient-primary: linear-gradient(135deg, #19183B 0%, #708993 100%);
            --gradient-success: linear-gradient(135deg, #708993 0%, #A1C2BD 100%);
            --shadow-soft: 0 10px 30px rgba(25, 24, 59, 0.08);
            --shadow-hover: 0 15px 40px rgba(25, 24, 59, 0.13);
        }
        body {
            background: var(--color-bg);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-modern {
            background: white !important;
            box-shadow: var(--shadow-soft);
            border-radius: 20px;
            padding: 1rem 0;
        }
        .navbar-modern .navbar-brand {
            color: var(--color-primary) !important;
            font-weight: 800;
            font-size: 1.5rem;
        }
        .navbar-modern .nav-link {
            color: var(--color-secondary) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            border-radius: 10px;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
        }
        .navbar-modern .nav-link:hover,
        .navbar-modern .nav-link.active {
            color: white !important;
            background: var(--gradient-primary);
        }
        .modern-table {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            border: none;
        }
        .modern-table .card-header {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
            font-weight: 600;
        }
        .table-hover tbody tr:hover {
            background-color: var(--color-accent);
            transform: scale(1.01);
            transition: all 0.2s ease;
        }
        .course-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 600;
            margin: 0.2rem;
            background: var(--gradient-success);
            color: white;
            border: none;
        }
        .btn-modern {
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-primary-modern {
            background: var(--gradient-primary);
            color: white;
        }
        .btn-primary-modern:hover {
            color: white;
            opacity: 0.9;
        }
        .btn-success-modern {
            background: var(--gradient-success);
            color: white;
        }
        .btn-success-modern:hover {
            color: white;
            opacity: 0.9;
        }
        .btn-danger {
            background: #dc3545;
            color: #fff;
            border: none;
        }
        .btn-danger:hover {
            opacity: 0.9;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--color-secondary);
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
    </style>
</head>
<body>
<div class="container-fluid mt-4 px-4">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-modern mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Student Lab
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="select.php">
                            <i class="fas fa-users"></i> View Students
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="insert.php">
                            <i class="fas fa-user-plus"></i> Add Student
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-bold mb-1" style="color:var(--color-primary)">All Students</h2>
        <p class="text-muted mb-2">Total Students: <b><?= $totalStudents ?></b></p>
        <a href="insert.php" class="btn btn-modern btn-success-modern mb-3">
            <i class="fas fa-user-plus me-2"></i> Add Student
        </a>
    </div>

    <!-- Students Table -->
    <div class="card modern-table fade-in">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-users"></i> Students List</h5>
        </div>
        <div class="card-body p-0">
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td>
                                        <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="text-decoration-none">
                                            <?= htmlspecialchars($row['email']) ?>
                                        </a>
                                    </td>
                                    <td><span class="course-badge"><?= htmlspecialchars($row['course']) ?></span></td>
                                    <td>
                                        <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-modern btn-primary-modern btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-modern btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $row['id'] ?>">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-user-graduate"></i>
                    <h5>No Students Found</h5>
                    <p class="text-muted">Add your first student to get started!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this student?
      </div>
      <div class="modal-footer">
        <form id="deleteForm" method="get" action="delete.php">
          <input type="hidden" name="id" id="deleteId">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');
        var input = deleteModal.querySelector('#deleteId');
        input.value = id;
    });
});
</script>
</body>
</html>