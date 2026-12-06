
<?php
require_once "config/database.php";

// Get students
$students = $pdo->query(
    "SELECT * FROM students ORDER BY full_name"
)->fetchAll(PDO::FETCH_ASSOC);

$selectedStudent = isset($_GET['student_id'])
    ? (int) $_GET['student_id']
    : 0;

$results = [];
$error = "";

// Check selected student
$studentIds = array_column($students, 'id');

if ($selectedStudent > 0 && !in_array($selectedStudent, $studentIds)) {
    $error = "Invalid student selected.";
}

// Calculate WSM
if ($selectedStudent > 0 && $error === "") {

    // Get criteria and weights
    $criteria = $pdo->query(
        "SELECT * FROM criteria ORDER BY id"
    )->fetchAll(PDO::FETCH_ASSOC);

    // Get specializations
    $specializations = $pdo->query(
        "SELECT * FROM specializations ORDER BY id"
    )->fetchAll(PDO::FETCH_ASSOC);

    // Get evaluations of selected student
    $stmt = $pdo->prepare(
        "SELECT specialization_id, criterion_id, score
         FROM evaluations
         WHERE student_id = :student_id"
    );

    $stmt->execute([':student_id' => $selectedStudent]);

    $evaluations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Organize scores
    $scores = [];

    foreach ($evaluations as $evaluation) {
        $scores[$evaluation['specialization_id']]
               [$evaluation['criterion_id']] =
               (float) $evaluation['score'];
    }

    // Check that every specialization has all scores
    $complete = true;

    foreach ($specializations as $specialization) {
        foreach ($criteria as $criterion) {

            if (!isset(
                $scores[$specialization['id']][$criterion['id']]
            )) {
                $complete = false;
            }
        }
    }

    if (!$complete) {

        $error = "Incomplete evaluations. Please evaluate all criteria for all four specializations.";

    } elseif (abs(array_sum(array_column($criteria, 'weight')) - 1.0) > 0.00001) {

        $error = "Criteria weights must have a total of 1.00.";

    } else {

        // Calculate minimum and maximum for each criterion
        $limits = [];

        foreach ($criteria as $criterion) {

            $values = [];

            foreach ($specializations as $specialization) {
                $values[] = $scores[$specialization['id']][$criterion['id']];
            }

            $limits[$criterion['id']] = [
                'min' => min($values),
                'max' => max($values)
            ];
        }

        // Calculate normalized scores and WSM
        foreach ($specializations as $specialization) {

            $totalScore = 0;

            foreach ($criteria as $criterion) {

                $rawScore = $scores[$specialization['id']]
                                  [$criterion['id']];

                if ($criterion['criterion_type'] === 'maximize') {

                    $max = $limits[$criterion['id']]['max'];

                    $normalized = $rawScore / $max;

                } else {

                    $min = $limits[$criterion['id']]['min'];

                    $normalized = $min / $rawScore;
                }

                $weight = (float) $criterion['weight'];

                $totalScore += $normalized * $weight;
            }

            $results[] = [
                'name' => $specialization['name'],
                'code' => $specialization['code'],
                'score' => $totalScore
            ];
        }

        // Sort from highest score to lowest
        usort($results, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Assign ranks
        foreach ($results as $index => &$result) {
            $result['rank'] = $index + 1;
        }

        unset($result);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WSM Results</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="main">

    <h1>WSM Results</h1>
    <p class="subtitle">
        University Specialization Ranking
    </p>

    <br>

    <section class="table-container">

        <h2>Select Student</h2>

        <br>

        <form method="GET">

            <label>Choose a student</label>

            <select name="student_id" required>

                <option value="">Select Student</option>

                <?php foreach ($students as $student): ?>

                    <option
                        value="<?php echo $student['id']; ?>"
                        <?php echo $selectedStudent == $student['id'] ? 'selected' : ''; ?>
                    >
                        <?php echo htmlspecialchars($student['full_name']); ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <br><br>

            <button type="submit">
                Calculate Results
            </button>

        </form>

    </section>

    <br><br>

    <?php if ($error !== ""): ?>

        <p style="color:red; font-weight:bold;">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>

    <?php if (count($results) > 0): ?>

        <section class="table-container">

            <h2>Specialization Ranking</h2>

            <br>

            <table>

                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Code</th>
                        <th>Specialization</th>
                        <th>Final Score</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($results as $result): ?>

                        <tr>

                            <td>
                                <?php echo $result['rank']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($result['code']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($result['name']); ?>
                            </td>

                            <td>
                                <?php echo number_format($result['score'], 4); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <br>

            <h2>Visual Comparison</h2>

            <canvas id="resultsChart"></canvas>                        

            <h2>Recommended Specialization</h2>

            <h3 style="color:green;">
                <?php echo htmlspecialchars($results[0]['name']); ?>
            </h3>

            <p>
                Final Score:
                <?php echo number_format($results[0]['score'], 4); ?>
            </p>

        </section>

    <?php endif; ?>

    <br>

    <a href="index.php">Back to Dashboard</a>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php if (count($results) > 0): ?>
<script>
const labels = <?php
    echo json_encode(array_column($results, 'name'));
?>;

const scores = <?php
    echo json_encode(array_column($results, 'score'));
?>;

const ctx = document.getElementById('resultsChart');

new Chart(ctx, {
    type: 'bar',

    data: {
        labels: labels,
        datasets: [{
            label: 'Final WSM Score',
            data: scores,
            borderWidth: 1
        }]
    },

    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                max: 1
            }
        }
    }
});
</script>
<?php endif; ?>
</body>
</html>
