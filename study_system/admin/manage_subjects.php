<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['admin_id'])) header("Location: login.php");

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $department_id = $_POST['department_id'];
    $conn->query("INSERT INTO subjects (subject_name, department_id) VALUES ('$name', $department_id)");
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM subjects WHERE id = $id");
}
$departments = $conn->query("SELECT * FROM departments");
$subjects = $conn->query("SELECT s.*, d.department_name FROM subjects s LEFT JOIN departments d ON s.department_id = d.id");
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-4">
    <h3>Manage Subjects</h3>
    <form method="POST" class="mb-4">
        <input type="text" name="name" placeholder="Subject Name" class="form-control mb-2" required>
        <select name="department_id" class="form-control mb-2" required>
            <option value="">Select Department</option>
            <?php while ($d = $departments->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>"><?= $d['department_name'] ?></option>
            <?php endwhile; ?>
        </select>
        <button class="btn btn-success" name="add">Add Subject</button>
    </form>
    <table class="table table-bordered">
        <thead><tr><th>ID</th><th>Subject</th><th>Depatment_id</th><th>Subject_code</th><th>credit</th><th>year</th><th>semester</th><</tr></thead>
        <tbody>
            <?php while ($s = $subjects->fetch_assoc()): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><?= $s['subject_name'] ?></td>
                    <td><?= $s['department_id'] ?></td>
                    <td><?= $s['course_code'] ?></td>
                    <td><?= $s['credit'] ?></td>
                    <td><?= $s['year'] ?></td>
                    <td><?= $s['semester'] ?></td>
                    <td><a href="?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include('../includes/footer.php'); ?>
