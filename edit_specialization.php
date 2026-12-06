
<?php
require_once "config/database.php";

if (!isset($_GET['id'])) {
    die("Specialization ID is missing.");
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare(
    "SELECT * FROM specializations WHERE id = :id"
);
$stmt->execute([':id' => $id]);

$specialization = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$specialization) {
    die("Specialization not found.");
}

$error = "";

if (isset($_POST['update_specialization'])) {

    $code = trim($_POST['code']);
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($code !== "" && $name !== "") {

        try {
            $sql = "UPDATE specializations
                    SET code = :code,
                        name = :name,
                        description = :description
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':code' => $code,
                ':name' => $name,
                ':description' => $description,
                ':id' => $id
            ]);

            header("Location: specializations.php");
            exit;

        } catch (PDOException $e) {
            $error = "Code already exists or invalid data.";
        }

    } else {
        $error = "Code and name are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Specialization</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main">

    <h1>Edit Specialization</h1>

    <?php if ($error !== ""): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <section class="table-container">

        <form method="POST">

            <label>Specialization Code</label>
            <input type="text" name="code"
                value="<?php echo htmlspecialchars($specialization['code']); ?>"
                required>

            <br><br>

            <label>Specialization Name</label>
            <input type="text" name="name"
                value="<?php echo htmlspecialchars($specialization['name']); ?>"
                required>

            <br><br>

            <label>Description</label>
            <input type="text" name="description"
                value="<?php echo htmlspecialchars($specialization['description'] ?? ''); ?>">

            <br><br>

            <button type="submit" name="update_specialization">
                Save Changes
            </button>

        </form>

    </section>

    <br>
    <a href="specializations.php">Back to Specializations</a>

</div>

</body>
</html>
