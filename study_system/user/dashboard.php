<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include('../config/db.php');

// Fetch summary counts
$departments = $conn->query("SELECT COUNT(*) AS total FROM departments")->fetch_assoc()['total'];
$lecturers   = $conn->query("SELECT COUNT(*) AS total FROM lecturers")->fetch_assoc()['total'];
$subjects    = $conn->query("SELECT COUNT(*) AS total FROM subjects")->fetch_assoc()['total'];
$notes       = $conn->query("SELECT COUNT(*) AS total FROM notes")->fetch_assoc()['total'];
$papers      = $conn->query("SELECT COUNT(*) AS total FROM past_papers")->fetch_assoc()['total'];
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-5 ">
    <h2 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Departments</h5>
                    <p class="card-text fs-4"><?= $departments ?></p>
                    <a href="department_details.php" class="btn btn-light btn-sm">View Departments</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Lecturers</h5>
                    <p class="card-text fs-4"><?= $lecturers ?></p>
                    <a href="lecturer_details.php" class="btn btn-light btn-sm">View Lecturers</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Subjects</h5>
                    <p class="card-text fs-4"><?= $subjects ?></p>
                    <a href="subject_details.php" class="btn btn-light btn-sm">View Subjects</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Study Notes</h5>
                    <p class="card-text fs-4"><?= $notes ?></p>
                    <a href="view_notes.php" class="btn btn-light btn-sm">View Notes</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-white bg-dark">
                <div class="card-body">
                    <h5 class="card-title">Past Papers</h5>
                    <p class="card-text fs-4"><?= $papers ?></p>
                    <a href="view_papers.php" class="btn btn-light btn-sm">View Past Papers</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
