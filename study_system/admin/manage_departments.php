<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['admin_id'])) header("Location: login.php");

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $conn->query("INSERT INTO departments (department_name, description) VALUES ('$name', '$desc')");
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM departments WHERE id = $id");
}
$departments = $conn->query("SELECT * FROM departments");
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-4">
    <h3>Manage Departments</h3>
    <form method="POST" class="mb-4">
        <input type="text" name="name" placeholder="Department Name" required class="form-control mb-2">
        <textarea name="description" placeholder="Description" class="form-control mb-2"></textarea>
        <button class="btn btn-success" name="add">Add Department</button>
    </form>
    <table class="table table-bordered">
        <thead><tr><th>ID</th><th>Name</th><th>Description</th><th>Action</th></tr></thead>
        <tbody>
            <?php while ($row = $departments->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['department_name'] ?></td>
                    <td><?= $row['description'] ?></td>
                    <td><a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include('../includes/footer.php'); ?>
