<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$notes = $conn->query("SELECT n.*, s.subject_name 
                       FROM notes n 
                       LEFT JOIN subjects s ON n.subject_id = s.id");
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-4">
    <h3>Study Notes</h3>
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Title</th><th>Subject</th><th>Uploaded On</th><th>Download</th></tr>
        </thead>
        <tbody>
            <?php while ($n = $notes->fetch_assoc()): ?>
                <tr>
                    <td><?= $n['id'] ?></td>
                    <td><?= $n['title'] ?></td>
                    <td><?= $n['subject_name'] ?></td>
                    <td><?= $n['uploaded_at'] ?></td>
                    <td><a href="../assets/uploads/<?= $n['file_path'] ?>" class="btn btn-primary btn-sm" download>Download</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include('../includes/footer.php'); ?>
