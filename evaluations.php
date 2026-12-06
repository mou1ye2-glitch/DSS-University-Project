
<?php
require_once "config/database.php";

$message = "";
$error = "";

// GET STUDENTS
$students = $pdo->query(
    "SELECT * FROM students ORDER BY full_name"
)->fetchAll(PDO::FETCH_ASSOC);

// GET SPECIALIZATIONS
$specializations = $pdo->query(
    "SELECT * FROM specializations ORDER BY id"
)->fetchAll(PDO::FETCH_ASSOC);

// GET CRITERIA
$criteria = $pdo->query(
    "SELECT * FROM criteria ORDER BY id"
)->fetchAll(PDO::FETCH_ASSOC);

// SAVE EVALUATION
if (isset($_POST['save_evaluation'])) {

    $student_id = (int) ($_POST['student_id'] ?? 0);
    $specialization_id = (int) ($_POST['specialization_id'] ?? 0);
    $scores = $_POST['scores'] ?? [];

    $studentIds = array_column($students, 'id');
    $specializationIds = array_column($specializations, 'id');
    $criterionIds = array_column($criteria, 'id');

    if (
        !in_array($student_id, $studentIds) ||
        !in_array($specialization_id, $specializationIds) ||
        count($scores) !== count($criteria)
    ) {
        $error = "Please select a valid student and specialization.";
    } else {

        $valid = true;

        foreach ($criteria as $criterion) {
            $id = $criterion['id'];
            $score = $scores[$id] ?? null;

            if (
                !in_array((string)$id, array_map('strval', array_keys($scores))) ||
                !is_numeric($score) ||
                $score < 1 ||
                $score > 10
            ) {
                $valid = false;
                break;
            }
        }

        if (!$valid) {
            $error = "Every criterion score must be between 1 and 10.";
        } else {

            try {
                $pdo->beginTransaction();

                $sql = "INSERT INTO evaluations
                        (student_id, specialization_id, criterion_id, score)
                        VALUES (:student_id, :specialization_id, :criterion_id, :score)
                        ON DUPLICATE KEY UPDATE score = VALUES(score)";

                $stmt = $pdo->prepare($sql);

                foreach ($criteria as $criterion) {
                    $id = $criterion['id'];

                    $stmt->execute([
                        ':student_id' => $student_id,
                        ':specialization_id' => $specialization_id,
                        ':criterion_id' => $id,
                        ':score' => $scores[$id]
                    ]);
                }

                $pdo->commit();

                $message = "Evaluation saved successfully!";

            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = "Error saving evaluation.";
            }
        }
    }
}

// GET SAVED EVALUATIONS
$sql = "SELECT
            students.full_name,
            specializations.name AS specialization_name,
            criteria.name AS criterion_name,
            evaluations.score
        FROM evaluations
        INNER JOIN students
            ON evaluations.student_id = students.id
        INNER JOIN specializations
            ON evaluations.specialization_id = specializations.id
        INNER JOIN criteria
            ON evaluations.criterion_id = criteria.id
        ORDER BY students.full_name, specializations.name, criteria.id";

$evaluations = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluations Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="main">

    <h1>Evaluations Management</h1>
    <p class="subtitle">Evaluate university specializations</p>

    <br>

    <?php if ($message !== ""): ?>
        <p style="color:green;">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <?php if (count($students) === 0): ?>

        <p>Please add a student before creating evaluations.</p>

    <?php elseif (count($specializations) === 0 || count($criteria) === 0): ?>

        <p>Specializations or criteria are missing.</p>

    <?php else: ?>

    <section class="table-container">

        <h2>New Evaluation</h2>

        <br>

        <form method="POST">

            <label>Select Student</label>

            <select name="student_id" required>
                <option value="">Choose a student</option>

                <?php foreach ($students as $student): ?>
                    <option value="<?php echo $student['id']; ?>">
                        <?php echo htmlspecialchars($student['full_name']); ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <br><br>

            <label>Select Specialization</label>

            <select name="specialization_id" required>
                <option value="">Choose a specialization</option>

                <?php foreach ($specializations as $specialization): ?>
                    <option value="<?php echo $specialization['id']; ?>">
                        <?php echo htmlspecialchars($specialization['name']); ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <br><br>

            <h3>Enter Scores (1 to 10)</h3>

            <?php foreach ($criteria as $criterion): ?>

                <label>
                    <?php echo htmlspecialchars($criterion['name']); ?>
                    (<?php echo htmlspecialchars($criterion['criterion_type']); ?>)
                </label>

                <input
                    type="number"
                    name="scores[<?php echo $criterion['id']; ?>]"
                    min="1"
                    max="10"
                    step="0.1"
                    required
                >

                <br><br>

            <?php endforeach; ?>

            <button type="submit" name="save_evaluation">
                Save Evaluation
            </button>

        </form>

    </section>

    <?php endif; ?>

    <br><br>

    <section class="table-container">

        <h2>Saved Evaluations</h2>

        <br>

        <table>

            <thead>
                <tr>
                    <th>Student</th>
                    <th>Specialization</th>
                    <th>Criterion</th>
                    <th>Score</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($evaluations as $evaluation): ?>

                <tr>
                    <td><?php echo htmlspecialchars($evaluation['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($evaluation['specialization_name']); ?></td>
                    <td><?php echo htmlspecialchars($evaluation['criterion_name']); ?></td>
                    <td><?php echo htmlspecialchars($evaluation['score']); ?>/10</td>
                </tr>

                <?php endforeach; ?>

                <?php if (count($evaluations) === 0): ?>
                    <tr>
                        <td colspan="4">No evaluations available yet.</td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </section>

    <br>

    <a href="index.php">Back to Dashboard</a>

</div>

</body>
</html>
