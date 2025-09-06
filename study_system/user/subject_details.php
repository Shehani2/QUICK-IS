<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id'])) header("Location: login.php");


$departments = $conn->query("SELECT * FROM departments");
$subjects = $conn->query("SELECT s.*, d.department_name FROM subjects s LEFT JOIN departments d ON s.department_id = d.id");
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-4">
    
    <table class="table table-bordered">
        <thead><tr><th>Subject</th><th>Depatment_id</th><th>Subject_code</th><th>credit</th><th>year</th><th>semester</th></tr></thead>
        <tbody>
            <?php while ($s = $subjects->fetch_assoc()): ?>
                <tr>
                    <!-- <td><?= $s['id'] ?></td> -->
                    <td><?= $s['subject_name'] ?></td>
                    <td><?= $s['department_id'] ?></td>
                    <td><?= $s['course_code'] ?></td>
                    <td><?= $s['credit'] ?></td>
                    <td><?= $s['year'] ?></td>
                    <td><?= $s['semester'] ?></td>
                    <!-- <td><a href="?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td> -->
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include('../includes/footer.php'); ?>
