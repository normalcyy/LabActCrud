<?php
include 'db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $course);

    if ($stmt->execute()) {
        header("Location: select.php");
        exit();
    } else {
        $error = "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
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
            max-width: 500px;
            margin: 0 auto;
        }
        .modern-table .card-header {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
            font-weight: 600;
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

    <div class="card modern-table fade-in">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-user-plus"></i> Add Student</h5>
        </div>
        <div class="card-body">
            <?php if (isset($error)) echo $error; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Name:</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email:</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Course:</label>
                    <input type="text" name="course" class="form-control" required>
                </div>
                <button type="submit" name="submit" class="btn btn-modern btn-success-modern">
                    <i class="fas fa-plus"></i> Add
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