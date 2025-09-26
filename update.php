<?php
include 'db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result ? $result->fetch_assoc() : null;

if (!$row) {
    echo "<div class='alert alert-danger mt-3'>Student not found.</div>";
    echo "<a href='select.php' class='btn btn-secondary mt-3'>Back</a>";
    exit();
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, course=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $course, $id);

    if ($stmt->execute()) {
        header("Location: select.php");
        exit();
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Student</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Paste your style block from index.php here */
        :root { --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* ...etc... */ }
        /* ...rest of your style block... */
    </style>
</head>
<body>
<div class="container-fluid mt-4 px-4">
    <!-- Modern Navigation -->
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
                        <a class="nav-link" href="select.php">
                            <i class="fas fa-users"></i> View Students
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="insert.php">
                            <i class="fas fa-user-plus"></i> Add Student
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="card modern-table fade-in" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Student</h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Name:</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Course:</label>
                    <input type="text" name="course" value="<?= htmlspecialchars($row['course']) ?>" class="form-control" required>
                </div>
                <button type="submit" name="update" class="btn btn-modern btn-success-modern">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="select.php" class="btn btn-modern btn-primary-modern ms-2">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>