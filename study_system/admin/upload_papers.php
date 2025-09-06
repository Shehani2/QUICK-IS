<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['admin_id'])) header("Location: login.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $subject_id = $_POST['subject_id'];
    $admin_id = $_SESSION['admin_id'];

    $file = $_FILES['paper_file'];
    $filename = basename($file['name']);
    $target = "../assets/uploads/" . $filename;

    if (move_uploaded_file($file['tmp_name'], $target)) {
        $conn->query("INSERT INTO past_papers (title, file_path, subject_id, uploaded_by) 
                      VALUES ('$title', '$filename', $subject_id, $admin_id)");
        $message = "Past paper uploaded successfully!";
    } else {
        $error = "Upload failed!";
    }
}

$subjects = $conn->query("SELECT * FROM subjects");
?>

<?php include('../includes/header.php'); ?>


<div class="container mt-4">
    <h3>Upload Past Papers</h3>
    <?php if (isset($message)) echo "<div class='alert alert-success'>$message</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Paper Title" class="form-control mb-2" required>
        <select name="subject_id" class="form-control mb-2" required>
            <option value="">Select Subject</option>
            <?php while ($s = $subjects->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>"><?= $s['subject_name'] ?></option>
            <?php endwhile; ?>
        </select>
        <input type="file" name="paper_file" class="form-control mb-2" required>
        <button class="btn btn-primary">Upload</button>
    </form>
</div>
<?php include('../includes/footer.php'); ?>
