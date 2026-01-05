<?php
require_once "db.php";
session_start();

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password   = $_POST['password'];

    $stmt = $pdo->prepare(
        "SELECT * FROM wrshp_students WHERE student_id = :student_id"
    );
    $stmt->execute([
        ':student_id' => $student_id
    ]);

    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['password_hash'])) {
        $_SESSION['logged_in']  = true;
        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['full_name']  = $student['full_name'];

        header("Location: dashboard.php");
        exit;
    } else {
        echo "<p style='color:red;'>Invalid Student ID or Password</p>";
    }
}
?>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>
