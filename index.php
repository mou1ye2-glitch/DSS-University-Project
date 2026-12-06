
<?php

require_once "config/database.php";

// Get specializations
$stmt = $pdo->query("SELECT * FROM specializations");
$specializations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get total students
$stmt = $pdo->query("SELECT COUNT(*) FROM students");
$totalStudents = $stmt->fetchColumn();

// Get total criteria
$stmt = $pdo->query("SELECT COUNT(*) FROM criteria");
$totalCriteria = $stmt->fetchColumn();

$totalSpecializations = count($specializations);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>DSS Dashboard</title>

    <link rel="stylesheet"
          href="assets/css/style.css">
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <!-- Logo -->
<div class="brand-logo">
    <div class="logo-icon">
        🎓
    </div>
    <div class="logo-text">
        <h2>DSS</h2>
        <span>Decision Support System</span>
    </div>
</div>

        <div class="logo">DSS System</div>

        <a href="index.php" class="active">
            Dashboard
        </a>

        <a href="students.php">Students</a>

       <a href="specializations.php">Specializations</a>

        <a href="criteria.php">Criteria</a>

        <a href="evaluations.php">Evaluations</a>

        <a href="results.php">Results</a>

    </aside>


    <!-- Main Content -->
    <main class="main">

        <div class="header">

            <div>
                <h1>Dashboard</h1>

                <p class="subtitle">
                    University Specialization Selection
                </p>
            </div>

        </div>


        <!-- Statistics Cards -->
        <section class="cards">

            <div class="card">

                <h3>Total Students</h3>

                <p>
                    <?php echo $totalStudents; ?>
                </p>

            </div>


            <div class="card">

                <h3>Specializations</h3>

                <p>
                    <?php echo $totalSpecializations; ?>
                </p>

            </div>


            <div class="card">

                <h3>Decision Criteria</h3>

                <p>
                    <?php echo $totalCriteria; ?>
                </p>

            </div>

        </section>


        <!-- Specializations Table -->
        <section class="table-container">

            <h2>Available Specializations</h2>

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Description</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($specializations as $specialization): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars(
                                    $specialization['id']
                                ); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(
                                    $specialization['code']
                                ); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(
                                    $specialization['name']
                                ); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(
                                    $specialization['description']
                                ); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </section>

    </main>

</div>

</body>
</html>
