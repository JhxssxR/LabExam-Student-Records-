<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include 'DATABASE.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Records</h1>
    <p style="text-align:center;">
        Logged in as <strong><?= htmlspecialchars($_SESSION['user']) ?></strong> |
        <a href="logout.php" class="btn" style="background:#dc3545;">Logout</a>
    </p>
    <div style="text-align:center;">
        <a href="create.php" class="btn">Add Student +</a>
    </div>

    <div class="card-container">
        <?php
        $stmt = $pdo->query("SELECT * FROM students");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $id     = htmlspecialchars($row['id']);
            $name   = !empty($row['Name'])   ? htmlspecialchars($row['Name'])   : '<em>No name</em>';
            $email  = !empty($row['Email'])  ? htmlspecialchars($row['Email'])  : '<em>No email</em>';
            $course = !empty($row['Course']) ? htmlspecialchars($row['Course']) : '<em>No course</em>';

            echo "<div class='card'>
                    <h2>Student #{$id}</h2>
                    <p><strong>Name:</strong> {$name}</p>
                    <p><strong>Email:</strong> {$email}</p>
                    <p><strong>Course:</strong> {$course}</p>
                    <div class='actions'>
                        <a href='update.php?id={$id}' class='btn'>Edit</a>
                        <a href='delete.php?id={$id}' class='btn' style='background:#dc3545;' onclick='return confirm(\"Delete this student?\")'>Delete</a>
                    </div>
                  </div>";
        }
        ?>
    </div>
</body>
</html>
