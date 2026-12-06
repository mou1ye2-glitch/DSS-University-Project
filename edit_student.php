
<?php
require_once "config/database.php";

if (!isset($_GET['id'])) {
    die("Student ID is missing.");
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

$error = "";

if (isset($_POST['update_student'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    if ($full_name !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $sql = "UPDATE students
                SET full_name = :full_name, email = :email
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':full_name' => $full_name,
            ':email' => $email,
            ':id' => $id
        ]);

        header("Location: students.php");
        exit;

    } else {
        $error = "Please enter a valid name and email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="main">

    <h1>Edit Student</h1>
    <p class="subtitle">Update student information</p>

    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <section class="table-container">

        <form method="POST">

            <label>Full Name</label>

            <input
                type="text"
                name="full_name"
                value="<?php echo htmlspecialchars($student['full_name']); ?>"
                required
            >

            <br><br>

            <label>Email</label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($student['email']); ?>"
                required
            >

            <br><br>

            <button type="submit" name="update_student">
                Save Changes
            </button>

        </form>

    </section>

    <br>

    <a href="students.php">Back to Students</a>

</div>

</body>
</html>
