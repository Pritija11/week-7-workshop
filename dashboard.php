<?php
session_start();


if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}


$theme = $_COOKIE['theme'] ?? 'light';  // default is light mode


$background = $theme === 'dark' ? '#222' : '#fff';
$color      = $theme === 'dark' ? '#fff' : '#000';


if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body style="background-color: <?= $background ?>; color: <?= $color ?>;">

<h2>Welcome, <?= $_SESSION['full_name'] ?></h2>
<p>You are logged in as <?= $_SESSION['student_id'] ?></p>

<nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="preference.php">Change Theme</a>
</nav>

<br><br>

<form method="POST">
    <button name="logout">Logout</button>
</form>

</body>
</html>
