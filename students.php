
<?php

require_once "config/database.php";

$message = "";

// UPDATE: Modify student information
if (isset($_POST['update_student'])) {
    $id = $_POST['student_id'];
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

        $message = "Student updated successfully!";
    } else {
        $message = "Please enter a valid name and email.";
    }
}

// DELETE: Remove a student
if (isset($_POST['delete_student'])) {
    $id = $_POST['student_id'];

    $sql = "DELETE FROM students WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    $message = "Student deleted successfully!";
}

// Add a new student
if (isset($_POST['add_student'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    if ($full_name !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $sql = "INSERT INTO students (full_name, email)
                VALUES (:full_name, :email)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':full_name' => $full_name,
            ':email' => $email
        ]);

        $message = "Student added successfully!";

    } else {

        $message = "Please enter a valid name and email.";

    }
}

// Get all students
$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Students Management</title>

    <link rel="stylesheet"
          href="assets/css/style.css">

</head>

<body>

<div class="main">

    <h1>Students Management</h1>

    <p class="subtitle">
        Add and manage university students
    </p>

    <br>

    <?php if ($message !== ""): ?>

        <p><?php echo htmlspecialchars($message); ?></p>

    <?php endif; ?>


    <!-- Add Student Form -->

    <section class="table-container">

        <h2>Add New Student</h2>

        <br>

        <form method="POST">

            <label>Full Name</label>

            <input
                type="text"
                name="full_name"
                placeholder="Enter student name"
                required
            >

            <br><br>

            <label>Email</label>

            <input
                type="email"
                name="email"
                placeholder="Enter student email"
                required
            >

            <br><br>

            <button type="submit" name="add_student">
                Add Student
            </button>

        </form>

    </section>

    <br><br>


    <!-- Students List -->

    <section class="table-container">

        <h2>Students List</h2>

        <br>

        <table>

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($students as $student): ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($student['id']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($student['full_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($student['email'] ?? ''); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($student['created_at']); ?>
                        </td>

                        <td>
    <a href="edit_student.php?id=<?php echo $student['id']; ?>">
        Edit
    </a>

    <form method="POST" style="display:inline;">
        <input type="hidden" name="student_id"
               value="<?php echo $student['id']; ?>">

        <button type="submit" name="delete_student"
                onclick="return confirm('Are you sure you want to delete this student?');">
            Delete
        </button>
    </form>
</td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </section>

    <br>

    <a href="index.php">Back to Dashboard</a>

</div>

</body>
</html>
