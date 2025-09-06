<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$lecturers = $conn->query("SELECT l.*, d.department_name 
                           FROM lecturers l 
                           LEFT JOIN departments d ON l.department_id = d.id");
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-4">
    <h3>Lecturer Details</h3>
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th></tr>
        </thead>
        <tbody>
            <?php while ($l = $lecturers->fetch_assoc()): ?>
                <tr>
                    <td><?= $l['id'] ?></td>
                    <td><?= $l['name'] ?></td>
                    <td><?= $l['email'] ?></td>
                    <td><?= $l['department_name'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include('../includes/footer.php'); ?>
