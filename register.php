<?php
require_once "db.php";

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $full_name  = $_POST['full_name'];
    $password   = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare(
        "INSERT INTO wrshp_students (student_id, full_name, password_hash)
         VALUES (:student_id, :full_name, :password_hash)"
    );

    $stmt->execute([
        ':student_id'    => $student_id,
        ':full_name'     => $full_name,
        ':password_hash' => $password
    ]);

    header("Location: login.php");
    exit;
}
?>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br><br>
    Full Name: <input type="text" name="full_name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>
