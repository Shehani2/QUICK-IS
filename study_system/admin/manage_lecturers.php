<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['admin_id'])) header("Location: login.php");

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department_id = $_POST['department_id'];
    $conn->query("INSERT INTO lecturers (name, email, department_id) VALUES ('$name', '$email', $department_id)");
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM lecturers WHERE id = $id");
}
$departments = $conn->query("SELECT * FROM departments");
$lecturers = $conn->query("SELECT l.*, d.department_name FROM lecturers l LEFT JOIN departments d ON l.department_id = d.id");
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-4">
    <h3>Manage Lecturers</h3>
    <form method="POST" class="mb-4">
        <input type="text" name="name" placeholder="Lecturer Name" class="form-control mb-2" required>
        <input type="email" name="email" placeholder="Lecturer Email" class="form-control mb-2" required>
        <select name="department_id" class="form-control mb-2" required>
            <option value="">Select Department</option>
            <?php while ($d = $departments->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>"><?= $d['department_name'] ?></option>
            <?php endwhile; ?>
        </select>
        <button class="btn btn-success" name="add">Add Lecturer</button>
    </form>
    <table class="table table-bordered">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Action</th></tr></thead>
        <tbody>
            <?php while ($l = $lecturers->fetch_assoc()): ?>
                <tr>
                    <td><?= $l['id'] ?></td>
                    <td><?= $l['name'] ?></td>
                    <td><?= $l['email'] ?></td>
                    <td><?= $l['department_name'] ?></td>
                    <td><a href="?delete=<?= $l['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include('../includes/footer.php'); ?>
