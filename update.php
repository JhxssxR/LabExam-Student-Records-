<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include 'DATABASE.php';

$error = '';
$id = isset($_GET['id']) ? $_GET['id'] : null;
$student = null;

// Fetch student data if ID is provided
if ($id !== null) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        $error = "Student not found.";
    }
} else {
    $error = "No student ID provided.";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $course = trim($_POST['course']);

    if ($name === '' || $email === '' || $course === '') {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("UPDATE students SET Name = ?, Email = ?, Course = ? WHERE id = ?");
        $stmt->execute([$name, $email, $course, $id]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-wrapper {
            max-width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .form-wrapper h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-wrapper form input {
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-wrapper form button {
            width: 100%;
            padding: 10px;
            background: #0077cc;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }
        .form-wrapper .error-msg {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
        .form-wrapper .logout {
            text-align: center;
            margin-top: 20px;
        }
        .form-wrapper .logout a {
            background: #dc3545;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="form-wrapper">
        <h1>Edit Student</h1>
        <?php if ($error): ?>
            <p class="error-msg"><?= $error ?></p>
        <?php elseif ($student): ?>
            <form method="POST">
                <input type="text" name="name" value="<?= htmlspecialchars($student['Name']) ?>" placeholder="Name" required>
                <input type="email" name="email" value="<?= htmlspecialchars($student['Email']) ?>" placeholder="Email" required>
                <input type="text" name="course" value="<?= htmlspecialchars($student['Course']) ?>" placeholder="Course" required>
                <button type="submit">Update</button>
            </form>
        <?php endif; ?>
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
