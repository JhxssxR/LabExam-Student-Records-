<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include 'DATABASE.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = trim($_POST['id']);
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $course = trim($_POST['course']);

    if ($id === '' || $name === '' || $email === '' || $course === '') {
        $error = "All fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO students (id, Name, Email, Course) VALUES (?, ?, ?, ?)");
            $stmt->execute([$id, $name, $email, $course]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error: ID must be unique.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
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
        <h1>Add Student</h1>
        <form method="POST">
            <input type="number" name="id" placeholder="ID" required>
            <input type="text" name="name" placeholder="Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="course" placeholder="Course" required>
            <button type="submit">Save</button>
        </form>
        <?php if ($error): ?>
            <p class="error-msg"><?= $error ?></p>
        <?php endif; ?>
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
