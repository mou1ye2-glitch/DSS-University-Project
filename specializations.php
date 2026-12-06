
<?php
require_once "config/database.php";

$message = "";


// DELETE SPECIALIZATION
if (isset($_POST['delete_specialization'])) {

    $id = (int) $_POST['specialization_id'];

    $stmt = $pdo->prepare(
        "DELETE FROM specializations WHERE id = :id"
    );

    $stmt->execute([':id' => $id]);

    $message = "Specialization deleted successfully!";
}

// ADD SPECIALIZATION
if (isset($_POST['add_specialization'])) {

    $code = trim($_POST['code']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($code !== "" && $name !== "") {

        try {
            $sql = "INSERT INTO specializations
                    (code, name, description)
                    VALUES (:code, :name, :description)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':code' => $code,
                ':name' => $name,
                ':description' => $description
            ]);

            $message = "Specialization added successfully!";

        } catch (PDOException $e) {
            $message = "Error: Code already exists or invalid data.";
        }

    } else {
        $message = "Please enter the code and name.";
    }
}

// DISPLAY SPECIALIZATIONS
$stmt = $pdo->query("SELECT * FROM specializations ORDER BY id ASC");
$specializations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Specializations Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="main">

    <h1>Specializations Management</h1>
    <p class="subtitle">Add and manage university specializations</p>

    <br>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <section class="table-container">

        <h2>Add New Specialization</h2>

        <br>

        <form method="POST">

            <label>Specialization Code</label>
            <input type="text" name="code"
                   placeholder="Example: P5" required>

            <br><br>

            <label>Specialization Name</label>
            <input type="text" name="name"
                   placeholder="Enter specialization name" required>

            <br><br>

            <label>Description</label>
            <input type="text" name="description"
                   placeholder="Enter description">

            <br><br>

            <button type="submit" name="add_specialization">
                Add Specialization
            </button>

        </form>

    </section>

    <br><br>

    <section class="table-container">

        <h2>Available Specializations</h2>

        <br>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($specializations as $specialization): ?>

                <tr>
                    <td><?php echo htmlspecialchars($specialization['id']); ?></td>

                    <td><?php echo htmlspecialchars($specialization['code']); ?></td>

                    <td><?php echo htmlspecialchars($specialization['name']); ?></td>

                    <td><?php echo htmlspecialchars($specialization['description'] ?? ''); ?></td>
                    <td>
    <a href="edit_specialization.php?id=<?php echo $specialization['id']; ?>">
        Edit
    </a>

    <form method="POST" style="display:inline;">
        <input type="hidden" name="specialization_id"
               value="<?php echo $specialization['id']; ?>">

        <button type="submit" name="delete_specialization"
                onclick="return confirm('Are you sure you want to delete this specialization?');">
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
