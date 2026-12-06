
<?php
require_once "config/database.php";

$message = "";
$error = "";

// UPDATE CRITERIA WEIGHTS
if (isset($_POST['update_weights'])) {

    $weights = $_POST['weights'] ?? [];

    if (count($weights) !== 6) {
        $error = "All six criteria weights are required.";
    } else {

        $total = 0;
        $valid = true;

        foreach ($weights as $weight) {
            if (!is_numeric($weight) || $weight < 0 || $weight > 1) {
                $valid = false;
                break;
            }

            $total += (float) $weight;
        }

        if (!$valid) {
            $error = "Weights must be numbers between 0 and 1.";
        } elseif (abs($total - 1.0) > 0.00001) {
            $error = "The total of all weights must equal 1.00.";
        } else {

            try {
                $pdo->beginTransaction();

                $sql = "UPDATE criteria
                        SET weight = :weight
                        WHERE id = :id";

                $stmt = $pdo->prepare($sql);

                foreach ($weights as $id => $weight) {
                    $stmt->execute([
                        ':weight' => $weight,
                        ':id' => $id
                    ]);
                }

                $pdo->commit();

                $message = "Criteria weights updated successfully!";

            } catch (PDOException $e) {
                $pdo->rollBack();
                $error = "An error occurred while updating weights.";
            }
        }
    }
}

// DISPLAY CRITERIA
$stmt = $pdo->query("SELECT * FROM criteria ORDER BY id ASC");
$criteria = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalWeight = 0;

foreach ($criteria as $criterion) {
    $totalWeight += (float) $criterion['weight'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criteria Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="main">

    <h1>Criteria Management</h1>
    <p class="subtitle">Manage decision criteria and their weights</p>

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

    <section class="table-container">

        <h2>Update Criteria Weights</h2>

        <p>All weights must have a total equal to 1.00.</p>

        <br>

        <form method="POST">

            <table>

                <thead>
                    <tr>
                        <th>Criterion</th>
                        <th>Type</th>
                        <th>Weight</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($criteria as $criterion): ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($criterion['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($criterion['criterion_type']); ?>
                        </td>

                        <td>
                            <input
                                type="number"
                                name="weights[<?php echo $criterion['id']; ?>]"
                                value="<?php echo htmlspecialchars($criterion['weight']); ?>"
                                min="0"
                                max="1"
                                step="0.01"
                                required
                            >
                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <br>

            <button type="submit" name="update_weights">
                Save Weights
            </button>

        </form>

    </section>

    <br>

    <section class="table-container">

        <h2>Current Total Weight</h2>

        <h1><?php echo number_format($totalWeight, 2); ?></h1>

        <?php if (abs($totalWeight - 1.0) < 0.00001): ?>

            <p style="color:green; font-weight:bold;">
                Valid weights: Total = 1.00
            </p>

        <?php else: ?>

            <p style="color:red; font-weight:bold;">
                Warning: Total weights must equal 1.00
            </p>

        <?php endif; ?>

    </section>

    <br>

    <a href="index.php">Back to Dashboard</a>

</div>

</body>
</html>
