<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$papers = $conn->query("SELECT p.*, s.subject_name 
                        FROM past_papers p 
                        LEFT JOIN subjects s ON p.subject_id = s.id");
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-4">
    <h3>Past Papers</h3>
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Title</th><th>Subject</th><th>Uploaded On</th><th>Download</th></tr>
        </thead>
        <tbody>
            <?php while ($p = $papers->fetch_assoc()): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['title'] ?></td>
                    <td><?= $p['subject_name'] ?></td>
                    <td><?= $p['uploaded_at'] ?></td>
                    <td><a href="../assets/uploads/<?= $p['file_path'] ?>" class="btn btn-primary btn-sm" download>Download</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include('../includes/footer.php'); ?>
