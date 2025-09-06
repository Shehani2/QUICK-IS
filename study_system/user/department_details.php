<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$departments = $conn->query("SELECT * FROM departments");
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-4">
    <h3>Department Details</h3>
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Description</th></tr>
        </thead>
        <tbody>
            <?php while ($d = $departments->fetch_assoc()): ?>
                <tr>
                    <td><?= $d['id'] ?></td>
                    <td><?= $d['department_name'] ?></td>
                    <td><?= $d['description'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include('../includes/footer.php'); ?>
