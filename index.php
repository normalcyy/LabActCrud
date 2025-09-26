<?php
include 'db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get total students
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM students");
$totalRow = $totalResult->fetch_assoc();
$totalStudents = $totalRow['total'];

// Get 5 most recent students
$recentResult = $conn->query("SELECT * FROM students ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --color-primary: #19183B;
            --color-secondary: #708993;
            --color-accent: #A1C2BD;
            --color-bg: #E7F2EF;
            --gradient-primary: linear-gradient(135deg, #19183B 0%, #708993 100%);
            --gradient-secondary: linear-gradient(135deg, #A1C2BD 0%, #E7F2EF 100%);
            --gradient-success: linear-gradient(135deg, #708993 0%, #A1C2BD 100%);
            --gradient-warning: linear-gradient(135deg, #E7F2EF 0%, #A1C2BD 100%);
            --shadow-soft: 0 10px 30px rgba(25, 24, 59, 0.08);
            --shadow-hover: 0 15px 40px rgba(25, 24, 59, 0.13);
        }

        body {
            background: var(--color-bg);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero-section {
            background: var(--gradient-primary);
            border-radius: 20px;
            color: white;
            padding: 3rem 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.07);
            border-radius: 50%;
            transform: translate(50%, -50%);
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 50%;
            transform: translate(-50%, 50%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-soft);
            border: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-primary);
        }

        .stats-card.success::before {
            background: var(--gradient-success);
        }

        .stats-card.warning::before {
            background: var(--gradient-warning);
        }

        .stats-number {
            font-size: 3rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .stats-card.success .stats-number {
            background: var(--gradient-success);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stats-card.warning .stats-number {
            background: var(--gradient-warning);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stats-icon {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            background: var(--gradient-primary);
        }

        .stats-card.success .stats-icon {
            background: var(--gradient-success);
        }

        .stats-card.warning .stats-icon {
            background: var(--gradient-warning);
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

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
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
                            <a class="nav-link active" href="index.php">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="select.php">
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

        <!-- Hero Section -->
        <div class="hero-section fade-in">
            <div class="hero-content">
                <h1 class="display-4 fw-bold mb-3">Welcome to Student Management</h1>
                <p class="lead mb-0">Manage your student database with style and efficiency</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card stats-card fade-in">
                    <div class="stats-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-number pulse"><?= $totalStudents ?></div>
                    <h6 class="text-muted mb-0">Total Students</h6>
                    <small class="text-success"><i class="fas fa-arrow-up"></i> Active Records</small>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card stats-card success fade-in" style="animation-delay: 0.2s;">
                    <div class="stats-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stats-number">
                        <?php 
                        $courseCount = $conn->query("SELECT COUNT(DISTINCT course) as count FROM students");
                        $courseCountRow = $courseCount->fetch_assoc();
                        echo $courseCountRow['count'] ?: '0';
                        ?>
                    </div>
                    <h6 class="text-muted mb-0">Courses Offered</h6>
                    <small class="text-primary"><i class="fas fa-layer-group"></i> Programs</small>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Students Table -->
            <div class="col-lg-12 mb-4">
                <div class="card modern-table fade-in">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-history"></i> Recently Added Students
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($recentResult && $recentResult->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="px-4 py-3">ID</th>
                                            <th class="py-3">Name</th>
                                            <th class="py-3">Email</th>
                                            <th class="py-3">Course</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = $recentResult->fetch_assoc()): ?>
                                            <tr>
                                                <td class="px-4 py-3">
                                                    <span class="badge bg-primary"><?= $row['id'] ?></span>
                                                </td>
                                                <td class="py-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                                            <?= strtoupper(substr($row['name'], 0, 2)) ?>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0"><?= htmlspecialchars($row['name']) ?></h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-3">
                                                    <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="text-decoration-none">
                                                        <?= htmlspecialchars($row['email']) ?>
                                                    </a>
                                                </td>
                                                <td class="py-3">
                                                    <span class="course-badge"><?= htmlspecialchars($row['course']) ?></span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fas fa-user-graduate"></i>
                                <h5>No Students Yet</h5>
                                <p class="text-muted">Start by adding your first student!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add smooth animations on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all fade-in elements
        document.querySelectorAll('.fade-in').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'all 0.8s ease';
            observer.observe(el);
        });

        // Add number counting animation
        function animateNumber(element, start, end, duration) {
            let startTime = null;
            const step = (timestamp) => {
                if (!startTime) startTime = timestamp;
                const progress = Math.min((timestamp - startTime) / duration, 1);
                const current = Math.floor(progress * (end - start) + start);
                element.textContent = current;
                if (progress < 1) {
                    requestAnimationFrame(step);
                }
            };
            requestAnimationFrame(step);
        }

        // Animate numbers on page load
        window.addEventListener('load', () => {
            document.querySelectorAll('.stats-number').forEach((el, index) => {
                const finalNumber = parseInt(el.textContent) || 0;
                setTimeout(() => {
                    animateNumber(el, 0, finalNumber, 2000);
                }, index * 200);
            });
        });
    </script>
</body>
</html>